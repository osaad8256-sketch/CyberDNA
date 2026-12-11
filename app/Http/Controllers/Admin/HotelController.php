<?php

namespace App\Http\Controllers\Admin;

use App\Models\Hotel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    /**
     * عرض جميع الفنادق
     */
    public function index()
    {
        $hotels = Hotel::latest()->paginate(15);
        return view('admin.hotels.index', compact('hotels'));
    }

    /**
     * صفحة إضافة فندق جديد
     */
    public function create()
    {
        return view('admin.hotels.create');
    }

    /**
     * حفظ فندق جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price_per_night' => 'required|numeric|min:0',
            'stars' => 'required|integer|min:1|max:5',
            'rooms_available' => 'required|integer|min:0',
            'has_wifi' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'has_restaurant' => 'nullable|boolean',
            'has_pool' => 'nullable|boolean',
            'has_gym' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/hotels', 'public');
        }

        Hotel::create([
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'image_url' => $imagePath,
            'price_per_night' => $request->price_per_night,
            'stars' => $request->stars,
            'rooms_available' => $request->rooms_available,
            'has_wifi' => $request->has('has_wifi'),
            'has_parking' => $request->has('has_parking'),
            'has_restaurant' => $request->has('has_restaurant'),
            'has_pool' => $request->has('has_pool'),
            'has_gym' => $request->has('has_gym'),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('admin.hotels')
            ->with('success', '✅ تم إضافة الفندق بنجاح');
    }

    /**
     * صفحة تعديل فندق
     */
    public function edit(Hotel $hotel)
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    /**
     * تحديث فندق
     */
    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price_per_night' => 'required|numeric|min:0',
            'stars' => 'required|integer|min:1|max:5',
            'rooms_available' => 'required|integer|min:0',
            'has_wifi' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
            'has_restaurant' => 'nullable|boolean',
            'has_pool' => 'nullable|boolean',
            'has_gym' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'price_per_night' => $request->price_per_night,
            'stars' => $request->stars,
            'rooms_available' => $request->rooms_available,
            'has_wifi' => $request->has('has_wifi'),
            'has_parking' => $request->has('has_parking'),
            'has_restaurant' => $request->has('has_restaurant'),
            'has_pool' => $request->has('has_pool'),
            'has_gym' => $request->has('has_gym'),
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($hotel->image_url && Storage::disk('public')->exists($hotel->image_url)) {
                Storage::disk('public')->delete($hotel->image_url);
            }
            $data['image_url'] = $request->file('image')->store('uploads/hotels', 'public');
        }

        $hotel->update($data);

        return redirect()
            ->route('admin.hotels')
            ->with('success', '✅ تم تحديث الفندق بنجاح');
    }

    /**
     * حذف فندق
     */
    public function destroy(Hotel $hotel)
    {
        if ($hotel->image_url && Storage::disk('public')->exists($hotel->image_url)) {
            Storage::disk('public')->delete($hotel->image_url);
        }

        $hotel->delete();

        return redirect()
            ->route('admin.hotels')
            ->with('success', '✅ تم حذف الفندق بنجاح');
    }
}