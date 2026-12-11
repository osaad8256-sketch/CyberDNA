<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attraction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AttractionController extends Controller
{
    /**
     * عرض كل الوجهات
     */
    public function index()
    {
        $attractions = Attraction::latest()->paginate(10);
        return view('admin.attractions.index', compact('attractions'));
    }

    /**
     * صفحة إضافة وجهة جديدة
     */
    public function create()
    {
        return view('admin.attractions.create');
    }

    /**
     * حفظ وجهة جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price' => 'required|numeric|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'type' => 'required|string',
            'category' => 'nullable|string',
            'has_wheelchair_access' => 'required|boolean',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/attractions', 'public');
        }

        Attraction::create([
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'image_url' => $imagePath,
            'price' => $request->price,
            'rating' => $request->rating ?? 4.5,
            'type' => $request->type,
            'category' => $request->category ?? 'تاريخي',
            'has_wheelchair_access' => $request->boolean('has_wheelchair_access'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.attractions')
            ->with('success', '✅ تمت إضافة الوجهة بنجاح');
    }

    /**
     * صفحة تعديل وجهة
     */
    public function edit(Attraction $attraction)
    {
        return view('admin.attractions.edit', compact('attraction'));
    }

    /**
     * تحديث وجهة
     */
    public function update(Request $request, Attraction $attraction)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price' => 'required|numeric|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'type' => 'required|string',
            'category' => 'nullable|string',
            'has_wheelchair_access' => 'required|boolean',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'price' => $request->price,
            'rating' => $request->rating ?? 4.5,
            'type' => $request->type,
            'category' => $request->category ?? 'تاريخي',
            'has_wheelchair_access' => $request->boolean('has_wheelchair_access'),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            if ($attraction->image_url && Storage::disk('public')->exists($attraction->image_url)) {
                Storage::disk('public')->delete($attraction->image_url);
            }

            // تخزين الصورة الجديدة
            $data['image_url'] = $request->file('image')->store('uploads/attractions', 'public');
        }

        $attraction->update($data);

        return redirect()
            ->route('admin.attractions')
            ->with('success', '✅ تم تعديل الوجهة بنجاح');
    }

    /**
     * حذف وجهة
     */
    public function destroy(Attraction $attraction)
    {
        if ($attraction->image_url && Storage::disk('public')->exists($attraction->image_url)) {
            Storage::disk('public')->delete($attraction->image_url);
        }

        $attraction->delete();

        return redirect()
            ->route('admin.attractions')
            ->with('success', '✅ تم حذف الوجهة بنجاح');
    }
}
