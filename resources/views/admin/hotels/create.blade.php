@extends('layouts.app')

@section('title', 'إضافة فندق - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="border:none;border-radius:20px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.04);">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width:50px;height:50px;background:rgba(192,57,43,0.06);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                        🏨
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color:#2d2d2d;">إضافة فندق جديد</h4>
                        <p style="color:#aaa;font-size:14px;">أدخل بيانات الفندق</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.hotels.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">اسم الفندق</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="مثال: فندق مينا هاوس" value="{{ old('name') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الموقع</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                                   placeholder="مثال: الجيزة" value="{{ old('location') }}" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">الوصف</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="وصف الفندق">{{ old('description') }}</textarea>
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
                            <label class="form-label fw-bold" style="color:#555;">السعر لليلة ($)</label>
                            <input type="number" name="price_per_night" class="form-control @error('price_per_night') is-invalid @enderror" 
                                   step="0.01" placeholder="0.00" value="{{ old('price_per_night') }}" required>
                            @error('price_per_night') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">عدد النجوم</label>
                            <select name="stars" class="form-control @error('stars') is-invalid @enderror" required>
                                <option value="1">1 ⭐</option>
                                <option value="2">2 ⭐⭐</option>
                                <option value="3" selected>3 ⭐⭐⭐</option>
                                <option value="4">4 ⭐⭐⭐⭐</option>
                                <option value="5">5 ⭐⭐⭐⭐⭐</option>
                            </select>
                            @error('stars') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">الغرف المتاحة</label>
                            <input type="number" name="rooms_available" class="form-control @error('rooms_available') is-invalid @enderror" 
                                   value="{{ old('rooms_available', 10) }}" required>
                            @error('rooms_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">وسائل الراحة</label>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_wifi" value="1" class="form-check-input" id="wifi" checked>
                                        <label class="form-check-label" for="wifi">📶 WiFi</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_parking" value="1" class="form-check-input" id="parking" checked>
                                        <label class="form-check-label" for="parking">🅿️ موقف</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_restaurant" value="1" class="form-check-input" id="restaurant" checked>
                                        <label class="form-check-label" for="restaurant">🍽️ مطعم</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_pool" value="1" class="form-check-input" id="pool">
                                        <label class="form-check-label" for="pool">🏊 مسبح</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_gym" value="1" class="form-check-input" id="gym">
                                        <label class="form-check-label" for="gym">💪 نادي رياضي</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" checked>
                                        <label class="form-check-label" for="active">✅ نشط</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> حفظ الفندق
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection