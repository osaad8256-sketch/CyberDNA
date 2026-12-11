<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * عرض جميع المنتجات
     */
    public function index()
    {
        $products = Product::latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    /**
     * صفحة إضافة منتج جديد
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * حفظ منتج جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'origin' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('uploads/products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_url' => $imagePath,
            'price' => $request->price,
            'category' => $request->category,
            'origin' => $request->origin ?? 'مصر',
            'stock' => $request->stock,
            'rating' => $request->rating ?? 4.5,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.products')
            ->with('success', '✅ تم إضافة المنتج بنجاح');
    }

    /**
     * صفحة تعديل منتج
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * تحديث منتج
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,jfif,webp|max:5120',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'origin' => 'nullable|string|max:100',
            'stock' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
            'origin' => $request->origin ?? 'مصر',
            'stock' => $request->stock,
            'rating' => $request->rating ?? 4.5,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
                Storage::disk('public')->delete($product->image_url);
            }
            $data['image_url'] = $request->file('image')->store('uploads/products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products')
            ->with('success', '✅ تم تحديث المنتج بنجاح');
    }

    /**
     * حذف منتج
     */
    public function destroy(Product $product)
    {
        if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
            Storage::disk('public')->delete($product->image_url);
        }

        $product->delete();

        return redirect()
            ->route('admin.products')
            ->with('success', '✅ تم حذف المنتج بنجاح');
    }

    /**
     * ✅ تقارير المنتجات والمبيعات
     */
    public function reports()
    {
        $products = Product::withCount('orderItems')->get();
        $orders = Order::with('user', 'items')->latest()->take(20)->get();
        
        $totalProducts = $products->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_price');
        $totalCustomers = Order::distinct('user_id')->count('user_id');

        return view('admin.products.reports', compact(
            'products', 'orders', 'totalProducts', 
            'totalOrders', 'totalRevenue', 'totalCustomers'
        ));
    }
}