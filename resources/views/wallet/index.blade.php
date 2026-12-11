@extends('layouts.app')

@section('title', __('messages.wallet_title') . ' - CyberHeritage')

@section('content')
<style>
    .wallet-page {
        background: #f8f9fc;
        padding: 20px 0 40px;
        min-height: 80vh;
    }
    .wallet-card {
        background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
        border-radius: 24px;
        padding: 30px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .wallet-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(192,57,43,0.08);
        border-radius: 50%;
    }
    .wallet-card::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(243,156,18,0.05);
        border-radius: 50%;
    }
    .wallet-card .balance {
        font-size: 48px;
        font-weight: 900;
        color: #f39c12;
    }
    .wallet-card .currency {
        font-size: 18px;
        color: rgba(255,255,255,0.3);
    }
    .wallet-card .label {
        color: rgba(255,255,255,0.3);
        font-size: 14px;
    }
    .wallet-card .actions {
        position: relative;
        z-index: 1;
        margin-top: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .wallet-card .actions .btn {
        border-radius: 50px;
        padding: 8px 24px;
        font-weight: 600;
        font-size: 14px;
    }

    .stat-box {
        background: #fff;
        border-radius: 16px;
        padding: 15px;
        text-align: center;
        border: 1px solid #eee;
        transition: all 0.3s ease;
    }
    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.04);
    }

    .transaction-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }
    .transaction-item:hover {
        background: #f8f9fc;
    }
    .transaction-item .icon {
        font-size: 20px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        border-radius: 12px;
        flex-shrink: 0;
    }
    .transaction-item .info { flex: 1; margin: 0 12px; }
    .transaction-item .info .name { font-weight: 600; color: #2d2d2d; font-size: 14px; }
    .transaction-item .info .desc { font-size: 12px; color: #aaa; }
    .transaction-item .amount { font-weight: 700; font-size: 16px; }
    .transaction-item .amount.deposit { color: #27ae60; }
    .transaction-item .amount.payment { color: #c0392b; }
    .transaction-item .amount.refund { color: #f39c12; }

    .empty-state { text-align: center; padding: 40px 0; color: #aaa; }
    .empty-state .icon { font-size: 48px; opacity: 0.3; margin-bottom: 10px; }

    .btn-quick-add {
        background: linear-gradient(135deg, #f39c12, #e67e22);
        color: #fff !important;
        border: none;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-quick-add:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(243,156,18,0.3);
        color: #fff !important;
    }

    .btn-deposit {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: #fff !important;
        border: none;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-deposit:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 25px rgba(39,174,96,0.3);
        color: #fff !important;
    }

    @media (max-width: 768px) {
        .wallet-card .balance { font-size: 32px; }
        .wallet-card { padding: 20px; }
        .stat-box { padding: 12px; }
        .stat-box .number { font-size: 18px; }
    }
</style>

<div class="wallet-page">
    <div class="container">

        <div class="row">
            <div class="col-lg-8 mx-auto">

                <!-- ===== بطاقة المحفظة ===== -->
                <div class="wallet-card">
                    <div class="label">💳 {{ __('messages.wallet_balance') }}</div>
                    <div>
                        <span class="balance">{{ number_format($wallet->balance, 2) }}</span>
                        <span class="currency">{{ $wallet->currency }}</span>
                    </div>

                    <div class="actions">
                        <button onclick="openDepositModal()" class="btn btn-deposit">
                            <i class="fas fa-plus me-2"></i> {{ __('messages.wallet_deposit') }}
                        </button>
                        <button onclick="quickAddBalance()" class="btn btn-quick-add">
                            <i class="fas fa-bolt me-2"></i> {{ __('messages.wallet_quick_add') }}
                        </button>
                        <a href="{{ route('attractions') }}" class="btn" style="background:rgba(255,255,255,0.05);color:#fff;border:1px solid rgba(255,255,255,0.1);">
                            <i class="fas fa-ticket-alt me-2"></i> {{ __('messages.wallet_book_ticket') }}
                        </a>
                    </div>
                </div>

                <!-- ===== الإحصائيات ===== -->
                <div class="row g-3 mt-3">
                    <div class="col-md-4 col-6">
                        <div class="stat-box">
                            <div style="color:#aaa;font-size:12px;">{{ __('messages.wallet_total_deposits') }}</div>
                            <div class="number" style="font-weight:700;color:#27ae60;font-size:22px;">
                                ${{ number_format($totalDeposits, 2) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="stat-box">
                            <div style="color:#aaa;font-size:12px;">{{ __('messages.wallet_total_payments') }}</div>
                            <div class="number" style="font-weight:700;color:#c0392b;font-size:22px;">
                                ${{ number_format($totalPayments, 2) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="stat-box">
                            <div style="color:#aaa;font-size:12px;">{{ __('messages.wallet_transactions_count') }}</div>
                            <div class="number" style="font-weight:700;color:#2d2d2d;font-size:22px;">
                                {{ $transactions->total() }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== آخر المعاملات ===== -->
                <div class="mt-4" style="background:#fff;border-radius:20px;padding:20px;box-shadow:0 2px 16px rgba(0,0,0,0.04);border:1px solid #eee;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold" style="color:#2d2d2d;margin:0;">
                            📋 {{ __('messages.wallet_recent_transactions') }}
                        </h5>
                        <span style="color:#aaa;font-size:13px;">
                            {{ $transactions->total() }} {{ __('messages.wallet_transaction_unit') }}
                        </span>
                    </div>

                    @if($transactions->count() > 0)
                        @foreach($transactions as $transaction)
                        <div class="transaction-item">
                            <div class="icon">{{ $transaction->getTypeIcon() }}</div>
                            <div class="info">
                                <div class="name">{{ $transaction->description }}</div>
                                <div class="desc">
                                    {{ $transaction->created_at->diffForHumans() }}
                                    <span style="margin:0 6px;">•</span>
                                    <span style="color:#aaa;">{{ $transaction->reference }}</span>
                                </div>
                            </div>
                            <div class="amount {{ $transaction->type }}">
                                {{ $transaction->getAmountFormatted() }}
                            </div>
                        </div>
                        @endforeach

                        <div class="mt-3">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="icon">💳</div>
                            <p style="margin:0;">{{ __('messages.wallet_no_transactions') }}</p>
                            <p style="font-size:13px;color:#ccc;">{{ __('messages.wallet_no_transactions_sub') }}</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>
</div>

<!-- ===== مودال الإيداع ===== -->
<div class="modal fade" id="depositModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;">
            <div class="modal-header" style="border-bottom:none;padding:20px 25px 0;">
                <h5 class="modal-title fw-bold">💰 {{ __('messages.wallet_deposit_modal_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px 25px;">
                <p style="color:#888;font-size:14px;">{{ __('messages.wallet_deposit_modal_desc') }}</p>
                <form action="{{ route('wallet.deposit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color:#555;">{{ __('messages.wallet_deposit_modal_amount') }}</label>
                        <input type="number" name="amount" class="form-control"
                               style="border-radius:12px;padding:12px 16px;border:2px solid #eee;"
                               placeholder="{{ __('messages.wallet_deposit_modal_placeholder') }}" min="10" max="1000" required>
                    </div>
                    <button type="submit" class="btn btn-deposit w-100 py-2">
                        <i class="fas fa-plus me-2"></i> {{ __('messages.wallet_deposit_modal_submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openDepositModal() {
    var modal = new bootstrap.Modal(document.getElementById('depositModal'));
    modal.show();
}

function quickAddBalance() {
    if (confirm('{{ __('messages.wallet_quick_confirm') }}')) {
        window.location.href = '{{ route("wallet.quick-add") }}';
    }
}
</script>
@endsection