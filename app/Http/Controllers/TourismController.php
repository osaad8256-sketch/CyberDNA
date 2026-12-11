<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\Product;
use Illuminate\Http\Request;

class TourismController extends Controller
{
    public function home()
    {
        $attractions = Attraction::where('is_active', true)->latest()->take(6)->get();

        if ($attractions->isEmpty()) {
            $attractions = $this->getDefaultAttractions();
        }

        $products = Product::where('is_active', true)->latest()->take(4)->get();

        return view('home', compact('attractions', 'products'));
    }

    public function attractions()
    {
        // ✅ جلب كل الوجهات (من غير Pagination)
        $attractions = Attraction::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get(); // get() بدلاً من paginate()

        return view('attractions.index', compact('attractions'));
    }

    public function attractionShow($id)
    {
        $attraction = Attraction::findOrFail($id);
        return view('attractions.show', compact('attraction'));
    }

    public function aiGuide()
    {
        return view('ai-guide');
    }

    public function itinerary()
    {
        return view('itinerary');
    }

    public function products()
    {
        $products = Product::where('is_active', true)->latest()->paginate(12);
        return view('products.index', compact('products'));
    }

    public function accessibility()
    {
        $accessibleAttractions = Attraction::where('is_active', true)
            ->where('has_wheelchair_access', true)
            ->get();
        return view('accessibility', compact('accessibleAttractions'));
    }

    private function getDefaultAttractions()
    {
        return collect([
            (object) [
                'id' => 1,
                'name' => 'المتحف المصري',
                'location' => 'القاهرة',
                'description' => 'أكبر متحف أثري في العالم يضم كنوز توت عنخ آمون ومومياوات الفراعنة',
                'image_url' => 'https://images.unsplash.com/photo-1572252009286-2682f3cc49f4?w=400',
                'price' => 50,
                'rating' => 4.8,
                'type' => 'متحف',
                'has_wheelchair_access' => true,
            ],
            (object) [
                'id' => 2,
                'name' => 'أهرامات الجيزة',
                'location' => 'الجيزة',
                'description' => 'إحدى عجائب الدنيا السبع وأقدم المعالم الأثرية في العالم',
                'image_url' => 'https://images.unsplash.com/photo-1503177119275-0aa32b3a9368?w=400',
                'price' => 120,
                'rating' => 4.9,
                'type' => 'أهرامات',
                'has_wheelchair_access' => false,
            ],
            (object) [
                'id' => 3,
                'name' => 'معبد الكرنك',
                'location' => 'الأقصر',
                'description' => 'أكبر مجمع معابد في العالم القديم يعود للعصر الفرعوني',
                'image_url' => 'https://images.unsplash.com/photo-1566569273877-6db50bd5a6ed?w=400',
                'price' => 80,
                'rating' => 4.7,
                'type' => 'معبد',
                'has_wheelchair_access' => true,
            ],
            (object) [
                'id' => 4,
                'name' => 'وادي الملوك',
                'location' => 'الأقصر',
                'description' => 'مقابر الفراعنة العظماء في قلب الجبال الصخرية',
                'image_url' => 'https://images.unsplash.com/photo-1595865310592-2e77070bb43c?w=400',
                'price' => 90,
                'rating' => 4.6,
                'type' => 'مدينة أثرية',
                'has_wheelchair_access' => false,
            ],
            (object) [
                'id' => 5,
                'name' => 'قلعة صلاح الدين',
                'location' => 'القاهرة',
                'description' => 'قلعة تاريخية تعود للعصر الإسلامي على جبل المقطم',
                'image_url' => 'https://images.unsplash.com/photo-1566305977571-5666677c6e6a?w=400',
                'price' => 60,
                'rating' => 4.5,
                'type' => 'قلعة',
                'has_wheelchair_access' => true,
            ],
            (object) [
                'id' => 6,
                'name' => 'معبد أبو سمبل',
                'location' => 'أسوان',
                'description' => 'معبد فرعوني منحوت في الصخر للملك رمسيس الثاني',
                'image_url' => 'https://images.unsplash.com/photo-1595865310592-2e77070bb43c?w=400',
                'price' => 100,
                'rating' => 4.8,
                'type' => 'معبد',
                'has_wheelchair_access' => false,
            ],
        ]);
    }
}
