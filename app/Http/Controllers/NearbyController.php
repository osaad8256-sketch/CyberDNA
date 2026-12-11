<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NearbyController extends Controller
{
    public function index()
    {
        return view('nearby.index');
    }

    public function find(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;
        $radius = $request->radius ?? 10000;

        $places = $this->getNearbyPlaces($lat, $lng, $radius);

        return response()->json([
            'success' => true,
            'places' => $places,
        ]);
    }

    private function getNearbyPlaces($lat, $lng, $radius = 10000)
    {
        // ===== 1. المعالم السياحية =====
        $attractions = $this->queryOSM($lat, $lng, 'tourism', null, $radius);

        // ===== 2. المطاعم =====
        $restaurants = $this->queryOSM($lat, $lng, 'amenity', 'restaurant', $radius);

        // ===== 3. الفنادق =====
        $hotels = $this->queryOSM($lat, $lng, 'tourism', 'hotel', $radius);

        // ===== 4. المستشفيات =====
        $hospitals = $this->queryOSM($lat, $lng, 'amenity', 'hospital', $radius);

        // ===== 5. الصيدليات =====
        $pharmacies = $this->queryOSM($lat, $lng, 'amenity', 'pharmacy', $radius);

        // ===== 6. البنوك =====
        $banks = $this->queryOSM($lat, $lng, 'amenity', 'bank', $radius);

        // ===== 7. محطات الوقود =====
        $fuel = $this->queryOSM($lat, $lng, 'amenity', 'fuel', $radius);

        // ===== دمج الكل =====
        $allPlaces = array_merge(
            $attractions,
            $restaurants,
            $hotels,
            $hospitals,
            $pharmacies,
            $banks,
            $fuel
        );

        // ===== ✅ إزالة التكرار بناءً على الاسم + الإحداثيات =====
        $uniquePlaces = [];
        $seen = [];

        foreach ($allPlaces as $place) {
            // ===== إنشاء مفتاح فريد =====
            $key = $place['name'] . '|' . round($place['lat'], 5) . '|' . round($place['lng'], 5);

            if (!in_array($key, $seen)) {
                $seen[] = $key;
                $uniquePlaces[] = $place;
            }
        }

        // ===== ترتيب حسب المسافة (الأقرب أولاً) =====
        usort($uniquePlaces, function ($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        // ===== أخذ أقرب 50 مكان =====
        return array_slice($uniquePlaces, 0, 50);
    }

    private function queryOSM($lat, $lng, $key, $value = null, $radius = 10000)
    {
        $query = "[out:json];(";

        if ($value) {
            $query .= "node[\"{$key}\"=\"{$value}\"](around:{$radius},{$lat},{$lng});";
            $query .= "way[\"{$key}\"=\"{$value}\"](around:{$radius},{$lat},{$lng});";
            $query .= "relation[\"{$key}\"=\"{$value}\"](around:{$radius},{$lat},{$lng});";
        } else {
            $query .= "node[\"{$key}\"](around:{$radius},{$lat},{$lng});";
            $query .= "way[\"{$key}\"](around:{$radius},{$lat},{$lng});";
            $query .= "relation[\"{$key}\"](around:{$radius},{$lat},{$lng});";
        }

        $query .= ");out body;";

        try {
            $response = Http::timeout(15)->get('https://overpass-api.de/api/interpreter', [
                'data' => $query
            ]);

            $data = $response->json();
            $places = [];

            if (isset($data['elements'])) {
                foreach ($data['elements'] as $element) {
                    $lat2 = $element['lat'] ?? null;
                    $lng2 = $element['lon'] ?? null;

                    if ($lat2 && $lng2) {
                        $distance = $this->calculateDistance($lat, $lng, $lat2, $lng2);

                        // ===== تجاوز الأماكن بدون اسم =====
                        $name = $element['tags']['name'] ?? null;
                        if (!$name) continue;

                        // ===== تجاوز الأماكن البعيدة جداً =====
                        if ($distance > ($radius / 1000)) continue;

                        $type = $element['tags'][$key] ?? 'معلم';
                        $displayType = $this->getDisplayType($key, $value, $element);

                        $places[] = [
                            'name' => $name,
                            'lat' => $lat2,
                            'lng' => $lng2,
                            'type' => $displayType,
                            'distance' => round($distance, 2),
                            'distance_text' => $this->formatDistance($distance),
                            'address' => $element['tags']['addr:street'] ?? $element['tags']['addr:city'] ?? '',
                            'rating' => $element['tags']['rating'] ?? '⭐ 4.0',
                        ];
                    }
                }
            }

            return $places;

        } catch (\Exception $e) {
            return $this->getFallbackPlaces($lat, $lng);
        }
    }

    private function getDisplayType($key, $value, $element)
    {
        if ($key === 'tourism') {
            if ($value === 'hotel') return 'فندق';
            if (isset($element['tags']['tourism']) && $element['tags']['tourism'] === 'museum') return 'متحف';
            if (isset($element['tags']['tourism']) && $element['tags']['tourism'] === 'attraction') return 'معلم سياحي';
            return 'معلم سياحي';
        }
        if ($key === 'amenity') {
            if ($value === 'restaurant') return 'مطعم';
            if ($value === 'hospital') return 'مستشفى';
            if ($value === 'pharmacy') return 'صيدلية';
            if ($value === 'bank') return 'بنك';
            if ($value === 'fuel') return 'محطة وقود';
            if ($value === 'cafe') return 'مقهى';
            if ($value === 'fast_food') return 'وجبات سريعة';
            return 'خدمة';
        }
        return $value ?? 'معلم';
    }

    private function getFallbackPlaces($lat, $lng)
    {
        // ===== بيانات وهمية في حالة فشل الـ API =====
        return [
            [
                'name' => '📍 موقعك الحالي',
                'lat' => $lat,
                'lng' => $lng,
                'type' => 'أنت هنا',
                'distance' => 0,
                'distance_text' => '0 متر',
                'address' => '',
                'rating' => '⭐ 5.0',
            ],
            [
                'name' => '🏛️ المتحف المصري',
                'lat' => $lat + 0.005,
                'lng' => $lng + 0.005,
                'type' => 'متحف',
                'distance' => 0.5,
                'distance_text' => '500 متر',
                'address' => 'القاهرة',
                'rating' => '⭐ 4.8',
            ],
            [
                'name' => '🍽️ مطعم النيل',
                'lat' => $lat - 0.003,
                'lng' => $lng + 0.008,
                'type' => 'مطعم',
                'distance' => 0.8,
                'distance_text' => '800 متر',
                'address' => 'القاهرة',
                'rating' => '⭐ 4.5',
            ],
            [
                'name' => '🏨 فندق مينا هاوس',
                'lat' => $lat + 0.008,
                'lng' => $lng - 0.004,
                'type' => 'فندق',
                'distance' => 1.2,
                'distance_text' => '1.2 كم',
                'address' => 'الجيزة',
                'rating' => '⭐ 4.9',
            ],
        ];
    }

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

    private function formatDistance($distance)
    {
        if ($distance < 1) {
            return round($distance * 1000) . ' متر';
        }
        return number_format($distance, 1) . ' كم';
    }
}