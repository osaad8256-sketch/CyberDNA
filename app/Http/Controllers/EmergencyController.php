<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmergencyController extends Controller
{
    /**
     * عرض صفحة الطوارئ
     */
    public function index()
    {
        return view('emergency.index');
    }

    /**
     * البحث عن أقرب سفارة
     */
    public function findEmbassy(Request $request)
    {
        $request->validate([
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $country = $request->country;
        $lat = $request->latitude ?? 30.0444;
        $lng = $request->longitude ?? 31.2357;

        $query = urlencode("سفارة $country في القاهرة");
        $url = "https://nominatim.openstreetmap.org/search?q={$query}&format=json&limit=5";

        try {
            $response = Http::get($url);
            $results = $response->json();

            if (!empty($results)) {
                $embassies = [];
                foreach ($results as $result) {
                    $embassies[] = [
                        'name' => $result['display_name'],
                        'lat' => $result['lat'],
                        'lng' => $result['lon'],
                        'address' => $result['display_name'],
                    ];
                }
                return response()->json([
                    'success' => true,
                    'embassies' => $embassies,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => '❌ لم يتم العثور على سفارة ' . $country,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ حدث خطأ في البحث: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * ✅ البحث عن أقرب مستشفى (معدل)
     */
    public function findHospital(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;

        // ===== البحث في نطاق 50 كيلو متر =====
        $hospitals = $this->searchHospitals($lat, $lng, 50000);

        // ===== لو مفيش، وسع البحث لـ 100 كيلو =====
        if (empty($hospitals)) {
            $hospitals = $this->searchHospitals($lat, $lng, 100000);
        }

        // ===== لو لسه مفيش، جرب 200 كيلو =====
        if (empty($hospitals)) {
            $hospitals = $this->searchHospitals($lat, $lng, 200000);
        }

        // ===== لو مفيش، رد برسالة =====
        if (empty($hospitals)) {
            return response()->json([
                'success' => false,
                'message' => '❌ لا توجد مستشفيات قريبة من موقعك. أقرب المدن التي بها مستشفيات: القاهرة، الإسكندرية، الأقصر، أسوان.',
                'hospitals' => [],
            ]);
        }

        // ===== ترتيب حسب المسافة =====
        usort($hospitals, function ($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        // ===== أخذ أقرب 10 مستشفيات =====
        $hospitals = array_slice($hospitals, 0, 10);

        return response()->json([
            'success' => true,
            'hospitals' => $hospitals,
            'message' => '✅ تم العثور على ' . count($hospitals) . ' مستشفى قريب منك',
        ]);
    }

    /**
     * ✅ البحث عن المستشفيات
     */
    private function searchHospitals($lat, $lng, $radius = 50000)
    {
        try {
            $query = "[out:json];(";
            $query .= "node[\"amenity\"=\"hospital\"](around:{$radius},{$lat},{$lng});";
            $query .= "way[\"amenity\"=\"hospital\"](around:{$radius},{$lat},{$lng});";
            $query .= "relation[\"amenity\"=\"hospital\"](around:{$radius},{$lat},{$lng});";
            $query .= ");out body;";

            $url = "https://overpass-api.de/api/interpreter?data=" . urlencode($query);

            $response = Http::timeout(30)->get($url);
            $data = $response->json();

            $hospitals = [];

            if (isset($data['elements'])) {
                foreach ($data['elements'] as $element) {
                    $lat2 = $element['lat'] ?? null;
                    $lng2 = $element['lon'] ?? null;

                    if ($lat2 && $lng2) {
                        $name = $element['tags']['name'] ?? null;
                        if (!$name) continue;

                        $distance = $this->calculateDistance($lat, $lng, $lat2, $lng2);
                        $address = $element['tags']['addr:street'] ?? '';
                        $city = $element['tags']['addr:city'] ?? '';
                        $phone = $element['tags']['phone'] ?? '';

                        if ($address && $city) {
                            $address = $address . '، ' . $city;
                        } elseif ($city) {
                            $address = $city;
                        }

                        $hospitals[] = [
                            'name' => $name,
                            'lat' => $lat2,
                            'lng' => $lng2,
                            'address' => $address ?: 'العنوان غير متوفر',
                            'phone' => $phone ?: 'رقم الهاتف غير متوفر',
                            'distance' => round($distance, 2),
                            'distance_text' => $this->formatDistance($distance),
                        ];
                    }
                }
            }

            return $hospitals;

        } catch (\Exception $e) {
            return $this->getFallbackHospitals($lat, $lng);
        }
    }

    /**
     * ✅ بيانات وهمية
     */
    private function getFallbackHospitals($lat, $lng)
    {
        $cairoHospitals = [
            ['name' => '🏥 مستشفى القاهرة الجامعي', 'address' => 'القاهرة، مصر'],
            ['name' => '🏥 مستشفى عين شمس الجامعي', 'address' => 'القاهرة، مصر'],
            ['name' => '🏥 مستشفى المعادي العسكري', 'address' => 'المعادي، القاهرة'],
            ['name' => '🏥 مستشفى 57357', 'address' => 'مدينة نصر، القاهرة'],
            ['name' => '🏥 مستشفى النيل بدراوي', 'address' => 'الزمالك، القاهرة'],
        ];

        $fallback = [];

        foreach ($cairoHospitals as $index => $hospital) {
            $offsetLat = (rand(0, 200) / 1000) * (rand(0, 1) ? 1 : -1);
            $offsetLng = (rand(0, 200) / 1000) * (rand(0, 1) ? 1 : -1);

            $hLat = 30.0444 + $offsetLat;
            $hLng = 31.2357 + $offsetLng;

            $distance = $this->calculateDistance($lat, $lng, $hLat, $hLng);

            $fallback[] = [
                'name' => $hospital['name'],
                'lat' => $hLat,
                'lng' => $hLng,
                'address' => $hospital['address'],
                'phone' => '02-2' . rand(1000000, 9999999),
                'distance' => round($distance, 2),
                'distance_text' => $this->formatDistance($distance),
            ];
        }

        return $fallback;
    }

    /**
     * ✅ حساب المسافة
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * ✅ تنسيق المسافة
     */
    private function formatDistance($distance)
    {
        if ($distance < 1) {
            return round($distance * 1000) . ' متر';
        }
        return number_format($distance, 1) . ' كم';
    }

    /**
     * ✅ حفظ موقع المستخدم (جديد)
     */
    public function saveLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
        ]);

        session([
            'user_latitude' => $request->latitude,
            'user_longitude' => $request->longitude,
            'user_location_accuracy' => $request->accuracy ?? 0,
        ]);

        if (auth()->check()) {
            $user = auth()->user();
            $user->last_login_lat = $request->latitude;
            $user->last_login_lng = $request->longitude;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ الموقع بنجاح',
        ]);
    }
}
