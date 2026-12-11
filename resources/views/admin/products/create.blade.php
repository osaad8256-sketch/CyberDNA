@extends('layouts.app')

@section('title', 'إضافة منتج - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="border:none;border-radius:20px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.04);">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width:50px;height:50px;background:rgba(192,57,43,0.06);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                        🛍️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color:#2d2d2d;">إضافة منتج جديد</h4>
                        <p style="color:#aaa;font-size:14px;">أدخل بيانات المنتج</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">اسم المنتج</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="مثال: تمثال رمسيس الثاني" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">التصنيف</label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="">اختر التصنيف</option>
                                <option value="تماثيل">🏺 تماثيل</option>
                                <option value="برديات">📜 برديات</option>
                                <option value="مشغولات فضية">💍 مشغولات فضية</option>
                                <option value="حرف يدوية">🧺 حرف يدوية</option>
                                <option value="سبح ومجوهرات">📿 سبح ومجوهرات</option>
                                <option value="تحف">🏛️ تحف</option>
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">الوصف</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="وصف المنتج">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">
                                <i class="fas fa-image me-1" style="color:#c0392b;"></i> الصورة
                            </label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted" style="color:#888;font-size:12px;">
                                الصيغ المدعومة: JPG, PNG, WEBP (حد أقصى 5 ميجابايت)
                            </small>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">السعر ($)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" 
                                   placeholder="0.00" step="0.01" value="{{ old('price') }}" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">المخزون</label>
                            <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" 
                                   placeholder="عدد القطع" value="{{ old('stock', 10) }}" required>
                            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">بلد المنشأ</label>
                            <input type="text" name="origin" class="form-control @error('origin') is-invalid @enderror" 
                                   placeholder="مصر" value="{{ old('origin', 'مصر') }}">
                            @error('origin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">المادة</label>
                            <input type="text" name="material" class="form-control" placeholder="برونز، حجر، خشب..." value="{{ old('material') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">العصر</label>
                            <input type="text" name="era" class="form-control" placeholder="فرعوني، إسلامي..." value="{{ old('era') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الأبعاد</label>
                            <input type="text" name="dimensions" class="form-control" placeholder="مثال: 20×15×10 سم" value="{{ old('dimensions') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الوزن</label>
                            <input type="text" name="weight" class="form-control" placeholder="مثال: 2.5 كجم" value="{{ old('weight') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">التقييم</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="{{ old('rating', 4.5) }}">
                        </div>

                        <div class="col-md-6">
                            <div class="mt-4">
                                <div class="form-check">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" checked>
                                    <label class="form-check-label" for="isActive" style="color:#777;">
                                        ✅ نشط (ظهور في الموقع)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> حفظ المنتج
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection