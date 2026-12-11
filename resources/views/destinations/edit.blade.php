@extends('layouts.app')

@section('title', 'تعديل الوجهة - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-cyber">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width: 50px; height: 50px; background: rgba(192, 57, 43, 0.06); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        ✏️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color: #2d2d2d;">تعديل الوجهة</h4>
                        <p style="color: #aaa; font-size: 14px;">تعديل بيانات الوجهة: {{ $destination->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" class="form-cyber">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-flag me-1" style="color: #c0392b;"></i> اسم الوجهة
                            </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   placeholder="مثال: المتحف المصري" value="{{ old('name', $destination->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt me-1" style="color: #c0392b;"></i> الموقع
                            </label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                                   placeholder="مثال: القاهرة" value="{{ old('location', $destination->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-align-left me-1" style="color: #c0392b;"></i> الوصف
                            </label>
                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                      placeholder="وصف الوجهة السياحية..." required>{{ old('description', $destination->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                <i class="fas fa-image me-1" style="color: #c0392b;"></i> رابط الصورة
                            </label>
                            <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror"
                                   placeholder="https://example.com/image.jpg" value="{{ old('image_url', $destination->image_url) }}" required>
                            <small style="color: #aaa; font-size: 12px;">استخدم صور من Unsplash أو أي مصدر مجاني</small>
                            @error('image_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="fas fa-dollar-sign me-1" style="color: #c0392b;"></i> السعر ($)
                            </label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                   placeholder="0.00" step="0.01" value="{{ old('price', $destination->price) }}" required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="fas fa-star me-1" style="color: #c0392b;"></i> التقييم
                            </label>
                            <input type="number" name="rating" class="form-control @error('rating') is-invalid @enderror"
                                   placeholder="4.5" step="0.1" min="0" max="5" value="{{ old('rating', $destination->rating) }}">
                            @error('rating')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                <i class="fas fa-tag me-1" style="color: #c0392b;"></i> النوع
                            </label>
                            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">اختر النوع</option>
                                <option value="متحف" {{ old('type', $destination->type) == 'متحف' ? 'selected' : '' }}>🏛️ متحف</option>
                                <option value="أهرامات" {{ old('type', $destination->type) == 'أهرامات' ? 'selected' : '' }}>🔺 أهرامات</option>
                                <option value="معبد" {{ old('type', $destination->type) == 'معبد' ? 'selected' : '' }}>🏛️ معبد</option>
                                <option value="قلعة" {{ old('type', $destination->type) == 'قلعة' ? 'selected' : '' }}>🏰 قلعة</option>
                                <option value="مدينة أثرية" {{ old('type', $destination->type) == 'مدينة أثرية' ? 'selected' : '' }}>🏙️ مدينة أثرية</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive"
                                       {{ old('is_active', $destination->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive" style="color: #777;">
                                    فعال (ظهور في الموقع)
                                </label>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> تحديث الوجهة
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
