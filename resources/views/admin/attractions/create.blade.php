@extends('layouts.app')

@section('title', 'إضافة وجهة جديدة - CyberHeritage')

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

            {{-- بطاقة الإضافة --}}
            <div class="card-cyber">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div style="width: 50px; height: 50px; background: rgba(192, 57, 43, 0.06); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        🏛️
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color: #2d2d2d;">إضافة وجهة جديدة</h4>
                        <p style="color: #aaa; font-size: 14px;">أدخل بيانات الوجهة السياحية</p>
                    </div>
                </div>

                {{-- ===== الفورم مع enctype ===== --}}
                <form method="POST" action="{{ route('admin.attractions.store') }}" class="form-cyber" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        {{-- الاسم --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color: #555;">اسم الوجهة</label>
                            <input type="text" name="name" class="form-control" placeholder="مثال: المتحف المصري" required>
                        </div>

                        {{-- الموقع --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold" style="color: #555;">الموقع</label>
                            <input type="text" name="location" class="form-control" placeholder="مثال: القاهرة" required>
                        </div>

                        {{-- الوصف --}}
                        <div class="col-12">
                            <label class="form-label fw-bold" style="color: #555;">الوصف</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="وصف الوجهة السياحية..." required></textarea>
                        </div>

                        {{-- ===== الصورة ===== --}}
                        <div class="col-12">
                            <label class="form-label fw-bold" style="color: #555;">
                                <i class="fas fa-image me-1" style="color: #c0392b;"></i> الصورة
                            </label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted" style="color: #888; font-size: 12px;">
                                الصيغ المدعومة: JPG, PNG, GIF, WEBP (حد أقصى 5 ميجابايت)
                            </small>
                        </div>

                        {{-- السعر --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">السعر ($)</label>
                            <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>

                        {{-- التقييم --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">التقييم</label>
                            <input type="number" name="rating" class="form-control" placeholder="4.5" step="0.1" min="0" max="5">
                        </div>

                        {{-- النوع --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">النوع</label>
                            <select name="type" class="form-control" required>
                                <option value="">اختر النوع</option>
                                <option value="متحف">🏛️ متحف</option>
                                <option value="أهرامات">🔺 أهرامات</option>
                                <option value="معبد">🏛️ معبد</option>
                                <option value="قلعة">🏰 قلعة</option>
                                <option value="مدينة أثرية">🏙️ مدينة أثرية</option>
                                <option value="مدينة سياحية">🌴 مدينة سياحية</option>
                            </select>
                        </div>

                        {{-- التصنيف --}}
                        <div class="col-md-3">
                            <label class="form-label fw-bold" style="color: #555;">التصنيف</label>
                            <select name="category" class="form-control">
                                <option value="تاريخي">🏛️ تاريخي</option>
                                <option value="طبيعي">🌿 طبيعي</option>
                                <option value="ثقافي">🎭 ثقافي</option>
                                <option value="ترفيهي">🎢 ترفيهي</option>
                            </select>
                        </div>

                        {{-- خيارات إضافية --}}
                        <div class="col-12">
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input type="checkbox" name="has_wheelchair_access" class="form-check-input" id="wheelchair">
                                    <label class="form-check-label" for="wheelchair" style="color: #777;">
                                        ♿ مناسب لذوي الاحتياجات الخاصة
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" checked>
                                    <label class="form-check-label" for="isActive" style="color: #777;">
                                        ✅ نشط (ظهور في الموقع)
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-cyber w-100 py-3">
                                <i class="fas fa-save me-2"></i> حفظ الوجهة
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
