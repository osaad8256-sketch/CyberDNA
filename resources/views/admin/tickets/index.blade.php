@extends('layouts.app')

@section('title', 'إدارة التذاكر - CyberDNA')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #2d2d2d;">
                <i class="fas fa-ticket-alt me-2" style="color: #c0392b;"></i>
                إدارة التذاكر
            </h2>
            <p style="color: #aaa;">عرض وإدارة جميع التذاكر</p>
        </div>
    </div>

    <div class="card-cyber">
        <div class="table-responsive">
            <table class="table" style="color: #555;">
                <thead>
                    <tr style="border-bottom: 2px solid rgba(0,0,0,0.04);">
                        <th style="padding: 12px 8px;">#</th>
                        <th style="padding: 12px 8px;">المستخدم</th>
                        <th style="padding: 12px 8px;">الوجهة</th>
                        <th style="padding: 12px 8px;">التاريخ</th>
                        <th style="padding: 12px 8px;">السعر</th>
                        <th style="padding: 12px 8px;">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                        <td style="padding: 12px 8px;">#{{ $ticket->id }}</td>
                        <td style="padding: 12px 8px; font-weight: 600;">{{ $ticket->user->name ?? 'غير معروف' }}</td>
                        <td style="padding: 12px 8px;">{{ $ticket->attraction->name ?? 'غير معروف' }}</td>
                        <td style="padding: 12px 8px; color: #aaa;">{{ $ticket->visit_date }}</td>
                        <td style="padding: 12px 8px; font-weight: 700; color: #c0392b;">${{ $ticket->total_price }}</td>
                        <td style="padding: 12px 8px;">
                            <span class="badge-cyber" style="font-size: 10px; padding: 4px 14px; border-color: {{ $ticket->status == 'confirmed' ? 'rgba(39,174,96,0.2)' : ($ticket->status == 'cancelled' ? 'rgba(231,76,60,0.2)' : 'rgba(243,156,18,0.2)') }};">
                                {{ $ticket->status == 'confirmed' ? '✅ مؤكد' : ($ticket->status == 'cancelled' ? '❌ ملغي' : '⏳ قيد الانتظار') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $tickets->links() }}
        </div>
    </div>
</div>
@endsection
