@extends('layouts.app')

@section('title', 'تعديل منتج - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="border:none;border-radius:20px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.04);">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width:50px;height:50px;background:rgba(192,57,43,0.06);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                        ✏️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color:#2d2d2d;">تعديل المنتج</h4>
                        <p style="color:#aaa;font-size:14px;">تعديل بيانات: {{ $product->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">اسم المنتج</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="مثال: تمثال رمسيس الثاني" value="{{ old('name', $product->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">التصنيف</label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="تماثيل" {{ old('category', $product->category) == 'تماثيل' ? 'selected' : '' }}>🏺 تماثيل</option>
                                <option value="برديات" {{ old('category', $product->category) == 'برديات' ? 'selected' : '' }}>📜 برديات</option>
                                <option value="مشغولات فضية" {{ old('category', $product->category) == 'مشغولات فضية' ? 'selected' : '' }}>💍 مشغولات فضية</option>
                                <option value="حرف يدوية" {{ old('category', $product->category) == 'حرف يدوية' ? 'selected' : '' }}>🧺 حرف يدوية</option>
                                <option value="سبح ومجوهرات" {{ old('category', $product->category) == 'سبح ومجوهرات' ? 'selected' : '' }}>📿 سبح ومجوهرات</option>
                                <option value="تحف" {{ old('category', $product->category) == 'تحف' ? 'selected' : '' }}>🏛️ تحف</option>
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">الوصف</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="وصف المنتج">{{ old('description', $product->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">
                                <i class="fas fa-image me-1" style="color:#c0392b;"></i> الصورة
                            </label>
                            @if($product->image_url)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image_url) }}" 
                                         style="max-width:150px;max-height:100px;border-radius:12px;border:1px solid #ddd;">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted" style="color:#888;font-size:12px;">
                                اتركه فارغاً للإبقاء على الصورة الحالية
                            </small>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">السعر ($)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" 
                                   placeholder="0.00" step="0.01" value="{{ old('price', $product->price) }}" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">المخزون</label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" 
                                   placeholder="عدد القطع" value="{{ old('stock', $product->stock) }}" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">بلد المنشأ</label>
                            <input type="text" name="origin" class="form-control @error('origin') is-invalid @enderror" 
                                   placeholder="مصر" value="{{ old('origin', $product->origin) }}">
                            @error('origin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">المادة</label>
                            <input type="text" name="material" class="form-control" placeholder="برونز، حجر، خشب..." value="{{ old('material', $product->material) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">العصر</label>
                            <input type="text" name="era" class="form-control" placeholder="فرعوني، إسلامي..." value="{{ old('era', $product->era) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الأبعاد</label>
                            <input type="text" name="dimensions" class="form-control" placeholder="مثال: 20×15×10 سم" value="{{ old('dimensions', $product->dimensions) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الوزن</label>
                            <input type="text" name="weight" class="form-control" placeholder="مثال: 2.5 كجم" value="{{ old('weight', $product->weight) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">التقييم</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="{{ old('rating', $product->rating) }}">
                        </div>

                        <div class="col-md-6">
                            <div class="mt-4">
                                <div class="form-check">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" 
                                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive" style="color:#777;">
                                        ✅ نشط (ظهور في الموقع)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> تحديث المنتج
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection