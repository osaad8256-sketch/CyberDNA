@extends('layouts.app')

@section('title', 'تعديل الوجهة - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- عرض رسائل النجاح والخطأ --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- بطاقة التعديل --}}
            <div class="card-cyber">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width: 50px; height: 50px; background: rgba(192, 57, 43, 0.06); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        ✏️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color: #2d2d2d;">تعديل الوجهة</h4>
                        <p style="color: #aaa; font-size: 14px;">تعديل بيانات: {{ $attraction->name }}</p>
                    </div>
                </div>

                {{-- ===== الفورم مع enctype ===== --}}
                <form method="POST" action="{{ route('admin.attractions.update', $attraction) }}" class="form-cyber" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- الاسم --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color: #555;">اسم الوجهة</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $attraction->name) }}" required>
                            @error('name')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الموقع --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color: #555;">الموقع</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $attraction->location) }}" required>
                            @error('location')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الوصف --}}
                        <div class="col-12">
                            <label class="form-label fw-bold" style="color: #555;">الوصف</label>
                            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $attraction->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الصورة --}}
                        <div class="col-12">
                            <label class="form-label fw-bold" style="color: #555;">
                                <i class="fas fa-image me-1" style="color: #c0392b;"></i> الصورة الحالية
                            </label>

                            @if($attraction->image_url)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $attraction->image_url) }}"
                                         style="max-width: 200px; max-height: 150px; border-radius: 12px; border: 1px solid #ddd;">
                                </div>
                            @endif

                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted" style="color: #888; font-size: 12px;">
                                اتركه فارغاً للإبقاء على الصورة الحالية
                            </small>
                            @error('image')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- السعر --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">السعر ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" value="{{ old('price', $attraction->price) }}" required>
                            @error('price')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- التقييم --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">التقييم</label>
                            <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="{{ old('rating', $attraction->rating) }}">
                            @error('rating')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- النوع --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">النوع</label>
                            <select name="type" class="form-control" required>
                                <option value="متحف" {{ old('type', $attraction->type) == 'متحف' ? 'selected' : '' }}>🏛️ متحف</option>
                                <option value="أهرامات" {{ old('type', $attraction->type) == 'أهرامات' ? 'selected' : '' }}>🔺 أهرامات</option>
                                <option value="معبد" {{ old('type', $attraction->type) == 'معبد' ? 'selected' : '' }}>🏛️ معبد</option>
                                <option value="قلعة" {{ old('type', $attraction->type) == 'قلعة' ? 'selected' : '' }}>🏰 قلعة</option>
                                <option value="مدينة أثرية" {{ old('type', $attraction->type) == 'مدينة أثرية' ? 'selected' : '' }}>🏙️ مدينة أثرية</option>
                                <option value="مدينة سياحية" {{ old('type', $attraction->type) == 'مدينة سياحية' ? 'selected' : '' }}>🌴 مدينة سياحية</option>
                            </select>
                            @error('type')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- التصنيف --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">التصنيف</label>
                            <select name="category" class="form-control">
                                <option value="تاريخي" {{ old('category', $attraction->category) == 'تاريخي' ? 'selected' : '' }}>🏛️ تاريخي</option>
                                <option value="طبيعي" {{ old('category', $attraction->category) == 'طبيعي' ? 'selected' : '' }}>🌿 طبيعي</option>
                                <option value="ثقافي" {{ old('category', $attraction->category) == 'ثقافي' ? 'selected' : '' }}>🎭 ثقافي</option>
                                <option value="ترفيهي" {{ old('category', $attraction->category) == 'ترفيهي' ? 'selected' : '' }}>🎢 ترفيهي</option>
                            </select>
                            @error('category')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Checkbox مع hidden --}}
                        <div class="col-12">
                            <div class="d-flex gap-4">
                                {{-- has_wheelchair_access --}}
                                <div class="form-check">
                                    <input type="hidden" name="has_wheelchair_access" value="0">
                                    <input type="checkbox"
                                           name="has_wheelchair_access"
                                           value="1"
                                           class="form-check-input"
                                           id="wheelchair"
                                           {{ old('has_wheelchair_access', $attraction->has_wheelchair_access) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="wheelchair" style="color: #777;">
                                        ♿ مناسب لذوي الاحتياجات الخاصة
                                    </label>
                                </div>

                                {{-- is_active --}}
                                <div class="form-check">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox"
                                           name="is_active"
                                           value="1"
                                           class="form-check-input"
                                           id="isActive"
                                           {{ old('is_active', $attraction->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive" style="color: #777;">
                                        ✅ نشط
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- زر التحديث --}}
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
