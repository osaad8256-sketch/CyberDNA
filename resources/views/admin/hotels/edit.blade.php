@extends('layouts.app')

@section('title', 'تعديل الفندق - CyberHeritage')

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
                        <h4 class="fw-bold mb-0" style="color:#2d2d2d;">تعديل الفندق</h4>
                        <p style="color:#aaa;font-size:14px;">تعديل بيانات: {{ $hotel->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.hotels.update', $hotel) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">اسم الفندق</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="مثال: فندق مينا هاوس" value="{{ old('name', $hotel->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color:#555;">الموقع</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                                   placeholder="مثال: الجيزة" value="{{ old('location', $hotel->location) }}" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">الوصف</label>
                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="وصف الفندق">{{ old('description', $hotel->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">
                                <i class="fas fa-image me-1" style="color:#c0392b;"></i> الصورة
                            </label>
                            @if($hotel->image_url)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $hotel->image_url) }}" 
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
                            <label class="form-label fw-bold" style="color:#555;">السعر لليلة ($)</label>
                            <input type="number" name="price_per_night" class="form-control @error('price_per_night') is-invalid @enderror" 
                                   step="0.01" value="{{ old('price_per_night', $hotel->price_per_night) }}" required>
                            @error('price_per_night') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">عدد النجوم</label>
                            <select name="stars" class="form-control @error('stars') is-invalid @enderror" required>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old('stars', $hotel->stars) == $i ? 'selected' : '' }}>{{ $i }} ⭐</option>
                                @endfor
                            </select>
                            @error('stars') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold" style="color:#555;">الغرف المتاحة</label>
                            <input type="number" name="rooms_available" class="form-control @error('rooms_available') is-invalid @enderror" 
                                   value="{{ old('rooms_available', $hotel->rooms_available) }}" required>
                            @error('rooms_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold" style="color:#555;">وسائل الراحة</label>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_wifi" value="1" class="form-check-input" id="wifi" {{ old('has_wifi', $hotel->has_wifi) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="wifi">📶 WiFi</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_parking" value="1" class="form-check-input" id="parking" {{ old('has_parking', $hotel->has_parking) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="parking">🅿️ موقف</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_restaurant" value="1" class="form-check-input" id="restaurant" {{ old('has_restaurant', $hotel->has_restaurant) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="restaurant">🍽️ مطعم</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_pool" value="1" class="form-check-input" id="pool" {{ old('has_pool', $hotel->has_pool) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="pool">🏊 مسبح</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="has_gym" value="1" class="form-check-input" id="gym" {{ old('has_gym', $hotel->has_gym) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="gym">💪 نادي رياضي</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active" {{ old('is_active', $hotel->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">✅ نشط</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> تحديث الفندق
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection