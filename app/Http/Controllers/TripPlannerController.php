<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use Illuminate\Http\Request;

class TripPlannerController extends Controller
{
    public function index()
    {
        return view('trip-planner.index');
    }

    public function plan(Request $request)
    {
        // ===== التحقق من البيانات =====
        $request->validate([
            'location' => 'required|string',
            'days' => 'required|integer|min:1|max:14',
            'budget' => 'required|numeric|min:0',
            'interests' => 'required|array',
            'travelers' => 'required|integer|min:1|max:20',
            'accessible' => 'nullable|boolean',
        ]);

        $travelers = $request->travelers;

        // ===== معالجة أسماء المدن =====
        $location = trim($request->location);

        $locationMap = [
            'القاهره' => 'القاهرة',
            'القاهرة' => 'القاهرة',
            'قاهره' => 'القاهرة',
            'الاقصر' => 'الأقصر',
            'اقصر' => 'الأقصر',
            'اسوان' => 'أسوان',
            'الاسكندرية' => 'الإسكندرية',
            'اسكندرية' => 'الإسكندرية',
            'اسكندريه' => 'الإسكندرية',
            'شرم الشيخ' => 'شرم الشيخ',
            'شرم' => 'شرم الشيخ',
            'الغردقة' => 'الغردقة',
            'غردقة' => 'الغردقة',
        ];

        $normalizedLocation = $locationMap[$location] ?? $location;

        // ===== جلب الوجهات (بدون تكرار) =====
        $attractions = Attraction::where('is_active', true)
            ->where(function($query) use ($location, $normalizedLocation) {
                $query->where('location', 'like', '%' . $normalizedLocation . '%')
                      ->orWhere('location', 'like', '%' . $location . '%');
            })
            ->when($request->accessible, function ($query) {
                return $query->where('has_wheelchair_access', true);
            })
            ->distinct() // ✅ منع التكرار
            ->get();

        // ===== تصفية حسب الاهتمامات =====
        $filtered = $attractions->filter(function($item) use ($request) {
            return in_array($item->category, $request->interests);
        });

        // ===== لو مفيش نتائج، جيب كل الوجهات في الموقع =====
        if ($filtered->isEmpty()) {
            $filtered = $attractions;
        }

        // ===== لو مفيش نتائج خالص، جيب كل الوجهات المتاحة =====
        if ($filtered->isEmpty()) {
            $filtered = Attraction::where('is_active', true)
                ->when($request->accessible, function ($query) {
                    return $query->where('has_wheelchair_access', true);
                })
                ->distinct()
                ->get();
        }

        // ===== ✅ ترتيب الوجهات عشوائياً وتوزيعها =====
        $shuffled = $filtered->shuffle();
        $total = $shuffled->count();

        // ===== توزيع الوجهات على الأيام =====
        $days = [];

        if ($total > 0) {
            // ===== عدد الوجهات في اليوم =====
            $perDay = ceil($total / $request->days);
            if ($perDay < 1) $perDay = 1;

            // ===== تقسيم الوجهات =====
            $chunks = $shuffled->chunk($perDay);

            foreach ($chunks as $day => $attractionsChunk) {
                $days[] = [
                    'day' => $day + 1,
                    'attractions' => $attractionsChunk,
                ];
            }
        }

        // ===== ✅ حساب التكلفة الإجمالية بشكل صحيح =====
        $totalPrice = $filtered->sum('price');
        $totalCost = $totalPrice * $travelers;

        // ===== تكاليف الإقامة والأكل والمواصلات =====
        $hotelCost = ($request->budget * 0.3) * $travelers;
        $foodCost = ($request->budget * 0.2) * $travelers;
        $transportCost = ($request->budget * 0.1) * $travelers;

        // ===== عدد الأماكن المناسبة =====
        $accessibleCount = $filtered->where('has_wheelchair_access', true)->count();

        // ===== إرجاع النتائج =====
        return view('trip-planner.index', [
            'days' => $days,
            'totalCost' => $totalCost,
            'hotelCost' => $hotelCost,
            'foodCost' => $foodCost,
            'transportCost' => $transportCost,
            'request' => $request,
            'accessibleCount' => $accessibleCount,
            'hasResults' => count($days) > 0,
            'location' => $location,
            'budget' => $request->budget,
            'daysCount' => $request->days,
            'travelers' => $travelers,
            'totalAttractions' => $total,
        ]);
    }
}
