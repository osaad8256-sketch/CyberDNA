@extends('layouts.app')

@section('title', 'إدارة الفنادق - CyberHeritage')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #2d2d2d;">
                <i class="fas fa-hotel me-2" style="color: #c0392b;"></i>
                إدارة الفنادق
            </h2>
            <p style="color: #aaa;">إضافة وتعديل وحذف الفنادق</p>
        </div>
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-cyber">
            <i class="fas fa-plus me-2"></i> إضافة فندق
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card" style="border:none;border-radius:20px;padding:20px;box-shadow:0 4px 20px rgba(0,0,0,0.04);border:1px solid rgba(0,0,0,0.04);">
        <div class="table-responsive">
            <table class="table" style="color: #555;">
                <thead>
                    <tr style="border-bottom: 2px solid rgba(0,0,0,0.04);">
                        <th style="padding: 12px 8px;">#</th>
                        <th style="padding: 12px 8px;">الصورة</th>
                        <th style="padding: 12px 8px;">الاسم</th>
                        <th style="padding: 12px 8px;">الموقع</th>
                        <th style="padding: 12px 8px;">السعر</th>
                        <th style="padding: 12px 8px;">النجوم</th>
                        <th style="padding: 12px 8px;">الغرف</th>
                        <th style="padding: 12px 8px;">الحالة</th>
                        <th style="padding: 12px 8px;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hotels as $hotel)
                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                        <td style="padding: 12px 8px;">#{{ $hotel->id }}</td>
                        <td style="padding: 12px 8px;">
                            @if($hotel->image_url)
                                <img src="{{ asset('storage/' . $hotel->image_url) }}"
                                     style="width: 50px; height: 50px; border-radius: 12px; object-fit: cover;"
                                     alt="{{ $hotel->name }}"
                                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                            @else
                                <span style="color: #aaa; font-size: 12px;">لا توجد</span>
                            @endif
                        </td>
                        <td style="padding: 12px 8px; font-weight: 600;">{{ $hotel->name }}</td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $hotel->location }}</td>
                        <td style="padding: 12px 8px; font-weight: 700; color: #c0392b;">${{ $hotel->price_per_night }}</td>
                        <td style="padding: 12px 8px; color: #f39c12;">{{ $hotel->getStarsDisplay() }}</td>
                        <td style="padding: 12px 8px;">{{ $hotel->rooms_available }}</td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px; border-color: {{ $hotel->is_active ? 'rgba(39,174,96,0.2)' : 'rgba(231,76,60,0.2)' }};">
                                {{ $hotel->is_active ? '✅ نشط' : '❌ غير نشط' }}
                            </span>
                        </td>
                        <td style="padding: 12px 8px;">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-cyber-outline btn-cyber-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.hotels.destroy', $hotel) }}"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا الفندق؟')">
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
                            لا توجد فنادق حالياً
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $hotels->links() ?? '' }}
        </div>
    </div>
</div>
@endsection