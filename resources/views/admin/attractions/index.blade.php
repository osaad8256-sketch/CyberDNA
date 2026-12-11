@extends('layouts.app')

@section('title', 'إدارة الوجهات - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #2d2d2d;">
                <i class="fas fa-landmark me-2" style="color: #c0392b;"></i>
                إدارة الوجهات
            </h2>
            <p style="color: #aaa;">إضافة وتعديل وحذف الوجهات السياحية</p>
        </div>
        <a href="{{ route('admin.attractions.create') }}" class="btn btn-cyber">
            <i class="fas fa-plus me-2"></i> إضافة وجهة جديدة        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-cyber alert-cyber-success mb-3">
            <i class="fas fa-check-circle me-2" style="color: #27ae60;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-cyber alert-cyber-danger mb-3">
            <i class="fas fa-exclamation-circle me-2" style="color: #e74c3c;"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="card-cyber">
        <div class="table-responsive">
            <table class="table" style="color: #555;">
                <thead>
                    <tr style="border-bottom: 2px solid rgba(0,0,0,0.04);">
                        <th style="padding: 12px 8px;">#</th>
                        <th style="padding: 12px 8px;">الصورة</th>
                        <th style="padding: 12px 8px;">الاسم</th>
                        <th style="padding: 12px 8px;">الموقع</th>
                        <th style="padding: 12px 8px;">السعر</th>
                        <th style="padding: 12px 8px;">التقييم</th>
                        <th style="padding: 12px 8px;">النوع</th>
                        <th style="padding: 12px 8px;">الحالة</th>
                        <th style="padding: 12px 8px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attractions ?? [] as $attraction)
                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                        <td style="padding: 12px 8px;">#{{ $attraction->id }}</td>
                        <td style="padding: 12px 8px;">
                            @if($attraction->image_url)
                                <img
                                    src="{{ asset('storage/' . $attraction->image_url) }}"
                                    style="width: 50px; height: 50px; border-radius: 12px; object-fit: cover;"
                                    alt="{{ $attraction->name }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';"
                                    loading="lazy"
                                >
                            @else
                                <span style="color: #aaa; font-size: 12px;">لا توجد</span>
                            @endif
                        </td>
                        <td style="padding: 12px 8px; font-weight: 600;">{{ $attraction->name }}</td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $attraction->location }}</td>
                        <td style="padding: 12px 8px; font-weight: 700; color: #c0392b;">${{ $attraction->price }}</td>
                        <td style="padding: 12px 8px; color: #f39c12;">
                            <i class="fas fa-star"></i> {{ $attraction->rating }}
                        </td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 12px;">
                                {{ $attraction->type }}
                            </span>
                        </td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px; border-color: {{ $attraction->is_active ? 'rgba(39,174,96,0.2)' : 'rgba(231,76,60,0.2)' }};">
                                {{ $attraction->is_active ? '✅ نشط' : '❌ غير نشط' }}
                            </span>
                        </td>
                        <td style="padding: 12px 8px;">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.attractions.edit', $attraction) }}" class="btn btn-cyber-outline btn-cyber-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.attractions.destroy', $attraction) }}"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذه الوجهة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-cyber-outline btn-cyber-sm" style="border-color: #e74c3c; color: #e74c3c !important;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4" style="color: #aaa;">
                            لا توجد وجهات حالياً
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $attractions->links() ?? '' }}
        </div>
    </div>
</div>
@endsection
