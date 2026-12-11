@extends('layouts.app')

@section('title', __('messages.ticket_my') . ' - CyberHeritage')

@section('content')
<style>
    .tickets-page {
        background: #f5f0eb;
        padding: 20px 0 40px;
        min-height: 80vh;
    }

    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .page-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d2d2d;
        margin-bottom: 4px;
    }
    .page-header p {
        color: #999;
        font-size: 15px;
        margin: 0;
    }

    .ticket-item {
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.02);
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .ticket-item:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        border-color: rgba(192,57,43,0.06);
        transform: translateY(-2px);
    }
    .ticket-item .icon-box {
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: rgba(192,57,43,0.04);
        border: 1px solid rgba(192,57,43,0.06);
    }
    .ticket-item .info {
        flex: 1;
    }
    .ticket-item .info .name {
        font-weight: 700;
        font-size: 16px;
        color: #2d2d2d;
        margin: 0;
    }
    .ticket-item .info .location {
        color: #aaa;
        font-size: 13px;
        margin: 0;
    }
    .ticket-item .info .date {
        color: #888;
        font-size: 12px;
        margin: 0;
    }
    .ticket-item .price {
        font-weight: 700;
        color: #c0392b;
        font-size: 18px;
        white-space: nowrap;
    }
    .ticket-item .status {
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .ticket-item .status.confirmed {
        background: rgba(39,174,96,0.08);
        color: #27ae60;
        border: 1px solid rgba(39,174,96,0.1);
    }
    .ticket-item .status.pending {
        background: rgba(243,156,18,0.08);
        color: #f39c12;
        border: 1px solid rgba(243,156,18,0.1);
    }
    .ticket-item .status.cancelled {
        background: rgba(231,76,60,0.08);
        color: #e74c3c;
        border: 1px solid rgba(231,76,60,0.1);
    }
    .ticket-item .btn-view {
        background: transparent;
        color: #c0392b;
        border: 2px solid #c0392b;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
    }
    .ticket-item .btn-view:hover {
        background: #c0392b;
        color: #fff;
        transform: scale(1.05);
    }

    .empty-state {
        text-align: center;
        padding: 60px 0;
        color: #aaa;
    }
    .empty-state .icon {
        font-size: 56px;
        opacity: 0.2;
        margin-bottom: 12px;
    }
    .empty-state .btn-primary {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        margin-top: 12px;
    }
    .empty-state .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 30px rgba(192,57,43,0.25);
    }

    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 30px;
    }
    .pagination-wrap .pagination {
        gap: 4px;
    }
    .pagination-wrap .pagination .page-link {
        border: none;
        border-radius: 50px;
        color: #888;
        font-weight: 600;
        padding: 8px 16px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .pagination-wrap .pagination .page-link:hover {
        background: rgba(192,57,43,0.04);
        color: #c0392b;
    }
    .pagination-wrap .pagination .active .page-link {
        background: #c0392b;
        color: #fff;
        box-shadow: 0 4px 20px rgba(192,57,43,0.12);
    }
    .pagination-wrap .pagination .disabled .page-link {
        color: #ddd;
    }

    @media (max-width: 768px) {
        .page-header h2 { font-size: 26px; }
        .ticket-item { flex-wrap: wrap; padding: 14px; }
        .ticket-item .icon-box { width: 40px; height: 40px; font-size: 18px; }
        .ticket-item .price { font-size: 16px; }
        .ticket-item .btn-view { font-size: 12px; padding: 4px 14px; }
    }
    @media (max-width: 576px) {
        .page-header h2 { font-size: 22px; }
        .ticket-item { flex-direction: column; align-items: stretch; text-align: center; }
        .ticket-item .icon-box { margin: 0 auto; }
        .ticket-item .price { font-size: 16px; }
    }
</style>

<div class="tickets-page">
    <div class="container">

        <div class="page-header" data-aos="fade-up">
            <h2>🎫 {{ __('messages.ticket_my') }}</h2>
            <p>{{ __('messages.ticket_my_subtitle') }}</p>
        </div>

        <div id="ticketsList">
            @forelse($tickets as $ticket)
            <div class="ticket-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 30 }}">

                <div class="icon-box">
                    🎟️
                </div>

                <div class="info">
                    <div class="name">{{ $ticket->attraction->name ?? __('messages.ticket_unknown') }}</div>
                    <div class="location">
                        <i class="fas fa-map-marker-alt" style="color: #c0392b;"></i>
                        {{ $ticket->attraction->location ?? __('messages.ticket_unknown') }}
                    </div>
                    <div class="date">
                        <i class="fas fa-calendar-alt" style="color: #f39c12;"></i>
                        {{ \Carbon\Carbon::parse($ticket->visit_date)->format('Y-m-d') }}
                        @if($ticket->visit_time)
                            <i class="fas fa-clock ms-2" style="color: #f39c12;"></i>
                            {{ $ticket->visit_time }}
                        @endif
                    </div>
                </div>

                <div class="price">${{ $ticket->total_price }}</div>

                <div>
                    <span class="status {{ $ticket->status }}">
                        {{ $ticket->status == 'confirmed' ? '✅ ' . __('messages.ticket_status_confirmed') : ($ticket->status == 'cancelled' ? '❌ ' . __('messages.ticket_status_cancelled') : '⏳ ' . __('messages.ticket_status_pending')) }}
                    </span>
                </div>

                <a href="{{ route('tickets.show', $ticket) }}" class="btn-view">
                    <i class="fas fa-eye me-1"></i> {{ __('messages.ticket_view') }}
                </a>

            </div>
            @empty
            <div class="empty-state">
                <div class="icon">🎫</div>
                <p style="margin: 0;">{{ __('messages.ticket_empty') }}</p>
                <p style="font-size: 14px; color: #ccc;">{{ __('messages.ticket_empty_sub') }}</p>
                <a href="{{ route('attractions') }}" class="btn-primary">
                    <i class="fas fa-landmark me-2"></i> {{ __('messages.ticket_explore') }}
                </a>
            </div>
            @endforelse
        </div>

        @if($tickets->hasPages())
        <div class="pagination-wrap" data-aos="fade-up" data-aos-delay="200">
            {{ $tickets->links() }}
        </div>
        @endif

    </div>
</div>
@endsection