@extends('layouts.app')

@section('title', 'إدارة المنتجات - CyberHeritage')

@section('content')
<style>
    .admin-products {
        padding: 20px 0 40px;
        background: #f8f6f4;
        min-height: 80vh;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }
    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #2d2d2d;
    }
    .page-header h2 i {
        color: #c0392b;
    }
    .page-header p {
        color: #999;
        margin: 0;
    }
    .table-wrapper {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .table-wrapper table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table-wrapper thead th {
        padding: 12px 10px;
        text-align: right;
        border-bottom: 2px solid rgba(0,0,0,0.04);
        font-weight: 700;
        color: #888;
        font-size: 12px;
        text-transform: uppercase;
    }
    .table-wrapper tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        color: #555;
        vertical-align: middle;
    }
    .table-wrapper tbody tr:hover {
        background: rgba(192,57,43,0.02);
    }
    .table-wrapper .img-thumb {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
    }
    .badge-stock {
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-stock.in-stock { background: rgba(39,174,96,0.08); color: #27ae60; }
    .badge-stock.low-stock { background: rgba(243,156,18,0.08); color: #f39c12; }
    .badge-stock.out-of-stock { background: rgba(231,76,60,0.08); color: #e74c3c; }

    .btn-action {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .btn-action.edit {
        background: rgba(52,152,219,0.08);
        color: #3498db;
    }
    .btn-action.edit:hover {
        background: #3498db;
        color: #fff;
    }
    .btn-action.delete {
        background: rgba(231,76,60,0.08);
        color: #e74c3c;
    }
    .btn-action.delete:hover {
        background: #e74c3c;
        color: #fff;
    }
</style>

<div class="admin-products">
    <div class="container">
        <div class="page-header">
            <div>
                <h2><i class="fas fa-shopping-bag me-2"></i> إدارة المنتجات</h2>
                <p>إضافة وتعديل وحذف منتجات المتجر</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-cyber">
                <i class="fas fa-plus me-2"></i> إضافة منتج
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-wrapper">
            @if($products->count() > 0)
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الصورة</th>
                                <th>الاسم</th>
                                <th>التصنيف</th>
                                <th>السعر</th>
                                <th>المخزون</th>
                                <th>الحالة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>#{{ $product->id }}</td>
                                <td>
                                    @if($product->image_url)
                                        <img src="{{ asset('storage/' . $product->image_url) }}" 
                                             class="img-thumb" 
                                             alt="{{ $product->name }}"
                                             onerror="this.src='https://via.placeholder.com/50x50?text={{ urlencode(substr($product->name, 0, 2)) }}'">
                                    @else
                                        <span style="color:#aaa;font-size:12px;">لا توجد</span>
                                    @endif
                                </td>
                                <td style="font-weight:600;">{{ $product->name }}</td>
                                <td>
                                    @if($product->category == 'تماثيل') 🏺
                                    @elseif($product->category == 'برديات') 📜
                                    @elseif($product->category == 'مشغولات فضية') 💍
                                    @elseif($product->category == 'حرف يدوية') 🧺
                                    @elseif($product->category == 'سبح ومجوهرات') 📿
                                    @else 🛍️
                                    @endif
                                    {{ $product->category }}
                                </td>
                                <td style="font-weight:700;color:#c0392b;">${{ number_format($product->price, 2) }}</td>
                                <td>
                                    <span class="badge-stock {{ $product->stock > 10 ? 'in-stock' : ($product->stock > 0 ? 'low-stock' : 'out-of-stock') }}">
                                        {{ $product->stock > 10 ? '✅ متوفر' : ($product->stock > 0 ? '⚠️ محدود' : '❌ غير متوفر') }}
                                        ({{ $product->stock }})
                                    </span>
                                </td>
                                <td>
                                    <span class="btn-action {{ $product->is_active ? 'active' : 'inactive' }}"
                                          style="{{ $product->is_active ? 'background:rgba(39,174,96,0.08);color:#27ae60;' : 'background:rgba(231,76,60,0.08);color:#e74c3c;' }} padding:4px 14px;border-radius:50px;font-size:11px;font-weight:600;">
                                        {{ $product->is_active ? '✅ نشط' : '❌ غير نشط' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-action edit" style="padding:6px 14px;border-radius:50px;background:rgba(52,152,219,0.08);color:#3498db;text-decoration:none;font-size:12px;font-weight:600;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action delete" style="padding:6px 14px;border-radius:50px;background:rgba(231,76,60,0.08);color:#e74c3c;border:none;font-size:12px;font-weight:600;cursor:pointer;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5" style="color:#aaa;">
                    <div style="font-size:56px;opacity:0.2;margin-bottom:10px;">🛍️</div>
                    <p>لا توجد منتجات</p>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-cyber btn-sm mt-2">
                        <i class="fas fa-plus me-2"></i> إضافة منتج
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection