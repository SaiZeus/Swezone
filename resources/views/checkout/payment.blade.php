@extends('layouts.master')

@section('title', 'MMQR Payment - Order #' . $order->order_number)

@section('content')

@php
    $amount = number_format($order->total_amount, 2);

    $qrPayload = !empty($mmqrData['qr_code_info'])
        ? $mmqrData['qr_code_info']
        : 'MMQR_ORDER_' . $order->order_number;
@endphp

<style>
    .mmqr-page {
        --bg-0: #0b0616;
        --bg-1: #150a2b;
        --bg-2: #1f1040;
        --card: rgba(255, 255, 255, 0.05);
        --card-border: rgba(255, 255, 255, 0.10);
        --purple: #8b5cf6;
        --purple-deep: #6d28d9;
        --pink: #ec4899;
        --pink-soft: #f9a8d4;
        --text: #f5f0ff;
        --muted: #a79bc4;
        --success: #34d399;
        --danger: #fb7185;

        position: relative;
        min-height: 85vh;
        padding: 56px 16px 72px;
        color: var(--text);
        font-family: 'Inter', 'Segoe UI', Calibri, system-ui, -apple-system, sans-serif;
        background:
            radial-gradient(900px 500px at 15% -10%, rgba(139, 92, 246, 0.35), transparent 60%),
            radial-gradient(700px 500px at 95% 10%, rgba(236, 72, 153, 0.28), transparent 60%),
            linear-gradient(180deg, var(--bg-1), var(--bg-0));
        overflow: hidden;
    }

    .mmqr-page *, .mmqr-page *::before, .mmqr-page *::after { box-sizing: border-box; }
    .mmqr-page [hidden] { display: none !important; }

    .mmqr-wrap {
        position: relative;
        z-index: 1;
        max-width: 440px;
        margin: 0 auto;
    }

    /* ---------- Header ---------- */
    .mmqr-brand {
        text-align: center;
        margin-bottom: 22px;
    }
    .mmqr-brand .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        font-size: 12px;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--pink-soft);
        background: rgba(236, 72, 153, 0.12);
        border: 1px solid rgba(236, 72, 153, 0.3);
        border-radius: 999px;
    }
    .mmqr-brand h1 {
        margin: 14px 0 4px;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -.01em;
        background: linear-gradient(90deg, #fff, var(--pink-soft) 60%, #c4b5fd);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .mmqr-brand p { margin: 0; color: var(--muted); font-size: 14px; }

    /* ---------- Cards ---------- */
    .mmqr-card {
        background: var(--card);
        border: 1px solid var(--card-border);
        border-radius: 22px;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
    }

    /* ---------- Amount ---------- */
    .mmqr-amount-card {
        padding: 22px 24px;
        margin-bottom: 18px;
        text-align: center;
        background:
            linear-gradient(135deg, rgba(139, 92, 246, 0.28), rgba(236, 72, 153, 0.22)),
            var(--card);
    }
    .mmqr-amount-card .label {
        font-size: 12px;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .mmqr-amount {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 8px;
        margin: 6px 0 12px;
    }
    .mmqr-amount .value { font-size: 40px; font-weight: 800; letter-spacing: -.02em; }
    .mmqr-amount .cur { font-size: 15px; font-weight: 700; color: var(--pink-soft); }
    .mmqr-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        font-size: 12.5px;
        color: var(--muted);
    }
    .mmqr-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .mmqr-chip strong { color: var(--text); font-weight: 600; }

    /* ---------- QR ticket ---------- */
    .mmqr-ticket {
        position: relative;
        margin-bottom: 18px;
        overflow: hidden;
        border-radius: 22px;
        background: #fff;
        color: #1a1033;
        box-shadow: 0 24px 70px rgba(139, 92, 246, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.1);
    }
    .mmqr-ticket::before {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 5px;
        background: linear-gradient(90deg, var(--purple), var(--pink));
        z-index: 2;
    }
    .mmqr-ticket-head { padding: 0; line-height: 0; }
    .mmqr-ticket-head img { width: 100%; height: auto; display: block; }

    .mmqr-ticket-body { padding: 18px 24px 8px; text-align: center; }
    .mmqr-ticket-body .tag {
        display: inline-block;
        margin-bottom: 4px;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: .08em;
        color: #1a1033;
    }
    .mmqr-ticket-body .hint { font-size: 12.5px; color: #6b5f86; margin-bottom: 12px; }

    .mmqr-qr-box {
        position: relative;
        width: 252px;
        max-width: 100%;
        margin: 0 auto;
        padding: 12px;
        border-radius: 18px;
        background: #fff;
        border: 2px dashed #d8c8ff;
    }
    .mmqr-qr-box img {
        display: block;
        width: 100%;
        height: auto;
        border-radius: 8px;
        transition: filter .4s ease, opacity .4s ease;
    }
    .mmqr-qr-box .corner {
        position: absolute;
        width: 22px;
        height: 22px;
        border: 3px solid var(--pink);
    }
    .mmqr-qr-box .corner.tl { top: -2px; left: -2px; border-right: 0; border-bottom: 0; border-top-left-radius: 14px; }
    .mmqr-qr-box .corner.tr { top: -2px; right: -2px; border-left: 0; border-bottom: 0; border-top-right-radius: 14px; }
    .mmqr-qr-box .corner.bl { bottom: -2px; left: -2px; border-right: 0; border-top: 0; border-bottom-left-radius: 14px; }
    .mmqr-qr-box .corner.br { bottom: -2px; right: -2px; border-left: 0; border-top: 0; border-bottom-right-radius: 14px; }

    .mmqr-qr-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-align: center;
        border-radius: 16px;
        background: rgba(21, 10, 43, 0.82);
        color: #fff;
    }
    .mmqr-qr-overlay .big { font-size: 22px; font-weight: 800; color: var(--danger); letter-spacing: .04em; }
    .mmqr-qr-overlay .small { font-size: 13px; color: #d9cffb; }

    .mmqr-ticket-foot {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 24px 18px;
        font-size: 12px;
        color: #6b5f86;
    }
    .mmqr-ticket-foot img { width: 54px; height: auto; }

    /* ---------- Timer ---------- */
    .mmqr-timer-card {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .mmqr-ring { position: relative; width: 84px; height: 84px; flex: 0 0 84px; }
    .mmqr-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
    .mmqr-ring .track { fill: none; stroke: rgba(255, 255, 255, 0.10); stroke-width: 8; }
    .mmqr-ring .bar {
        fill: none;
        stroke: url(#mmqrGrad);
        stroke-width: 8;
        stroke-linecap: round;
        stroke-dasharray: 289.03;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 1s linear;
    }
    .mmqr-ring.is-low .bar { stroke: var(--danger); }
    .mmqr-ring .time {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }
    .mmqr-timer-text .title { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
    .mmqr-timer-text .sub { font-size: 12.5px; color: var(--muted); line-height: 1.5; }

    .mmqr-progress {
        height: 5px;
        margin-top: 10px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.10);
        overflow: hidden;
    }
    .mmqr-progress > div {
        height: 100%;
        width: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, var(--purple), var(--pink));
        transition: width 1s linear;
    }
    .mmqr-progress.is-low > div { background: var(--danger); }

    /* ---------- Status ---------- */
    .mmqr-status {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 16px;
        margin-bottom: 18px;
        font-size: 13.5px;
        color: var(--pink-soft);
        background: rgba(139, 92, 246, 0.14);
        border: 1px solid rgba(139, 92, 246, 0.30);
        border-radius: 14px;
    }
    .mmqr-status.is-success { color: var(--success); background: rgba(52, 211, 153, 0.12); border-color: rgba(52, 211, 153, 0.35); }
    .mmqr-status.is-expired { color: var(--danger); background: rgba(251, 113, 133, 0.12); border-color: rgba(251, 113, 133, 0.35); }

    .mmqr-pulse {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 0 0 rgba(236, 72, 153, 0.6);
        animation: mmqr-pulse 1.6s infinite;
        flex: 0 0 10px;
    }
    @keyframes mmqr-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(236, 72, 153, 0.55); }
        70%  { box-shadow: 0 0 0 12px rgba(236, 72, 153, 0); }
        100% { box-shadow: 0 0 0 0 rgba(236, 72, 153, 0); }
    }

    /* ---------- Order details ---------- */
    .mmqr-details { padding: 22px 24px; margin-bottom: 18px; }
    .mmqr-details h2 {
        margin: 0 0 14px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .02em;
    }
    .mmqr-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 9px 0;
        font-size: 14px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.10);
    }
    .mmqr-row:last-of-type { border-bottom: 0; }
    .mmqr-row .k { color: var(--muted); }
    .mmqr-row .v { font-weight: 600; text-align: right; word-break: break-word; }
    .mmqr-row .v.discount { color: var(--success); }
    .mmqr-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 12px;
        padding: 14px 16px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.25), rgba(236, 72, 153, 0.22));
        border: 1px solid rgba(236, 72, 153, 0.25);
    }
    .mmqr-total .k { font-size: 14px; color: var(--text); font-weight: 600; }
    .mmqr-total .v { font-size: 19px; font-weight: 800; color: #fff; }

    /* ---------- Steps ---------- */
    .mmqr-steps { padding: 22px 24px; margin-bottom: 18px; }
    .mmqr-steps h2 { margin: 0 0 14px; font-size: 15px; font-weight: 700; }
    .mmqr-steps ol { list-style: none; margin: 0; padding: 0; counter-reset: step; }
    .mmqr-steps li {
        position: relative;
        padding: 6px 0 6px 40px;
        font-size: 13.5px;
        color: var(--muted);
        counter-increment: step;
    }
    .mmqr-steps li::before {
        content: counter(step);
        position: absolute;
        left: 0;
        top: 4px;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--purple), var(--pink));
    }

    /* ---------- Expired ---------- */
    .mmqr-expired {
        padding: 22px 24px;
        text-align: center;
        background: rgba(251, 113, 133, 0.10);
        border: 1px solid rgba(251, 113, 133, 0.35);
        border-radius: 20px;
    }
    .mmqr-expired strong { display: block; margin-bottom: 6px; font-size: 16px; color: var(--danger); }
    .mmqr-expired p { margin: 0 0 16px; font-size: 13.5px; color: #e8d9ff; line-height: 1.55; }
    .mmqr-btn {
        display: inline-block;
        padding: 12px 26px;
        font-size: 14px;
        font-weight: 700;
        color: #fff !important;
        text-decoration: none !important;
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--purple-deep), var(--pink));
        box-shadow: 0 10px 30px rgba(236, 72, 153, 0.35);
        cursor: pointer;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .mmqr-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 36px rgba(236, 72, 153, 0.5); }
    .mmqr-btn:disabled { opacity: .6; cursor: progress; transform: none; }

    /* Local-only test box */
    .mmqr-local {
        margin-bottom: 18px;
        padding: 14px 16px;
        text-align: center;
        border: 1px dashed rgba(249, 168, 212, 0.5);
        border-radius: 16px;
        background: rgba(236, 72, 153, 0.07);
    }
    .mmqr-local small { display: block; margin-bottom: 10px; color: var(--muted); font-size: 12px; }

    .mmqr-secure {
        margin-top: 8px;
        text-align: center;
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 480px) {
        .mmqr-page { padding: 36px 14px 56px; }
        .mmqr-amount .value { font-size: 34px; }
        .mmqr-timer-card { padding: 16px; gap: 14px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .mmqr-pulse { animation: none; }
        .mmqr-ring .bar, .mmqr-progress > div { transition: none; }
    }
</style>

<section class="mmqr-page">
    <div class="mmqr-wrap">

        {{-- HEADER --}}
        <header class="mmqr-brand">
            <span class="eyebrow">&#128274; Secure Checkout</span>
            <h1>CB Bank E-commerce</h1>
            <p>Scan the MMQR code to complete your payment</p>
        </header>

        {{-- AMOUNT --}}
        <div class="mmqr-card mmqr-amount-card">
            <div class="label">Amount Due</div>
            <div class="mmqr-amount">
                <span class="value">{{ $amount }}</span>
                <span class="cur">MMK</span>
            </div>
            <div class="mmqr-meta">
                <span class="mmqr-chip">Merchant <strong>Swezon Group</strong></span>
                <span class="mmqr-chip">Order <strong>{{ $order->order_number }}</strong></span>
            </div>
        </div>

        {{-- QR TICKET --}}
        <div class="mmqr-ticket">
            <div class="mmqr-ticket-head">
                <img src="{{ asset('assets/img/cb/Logo_1080px.png') }}" alt="MyanmarPay Header" />
            </div>

            <div class="mmqr-ticket-body">
                <span class="tag">MMQR</span>
                <div class="hint">Open your banking app and scan this code</div>

                <div class="mmqr-qr-box">
                    <span class="corner tl"></span>
                    <span class="corner tr"></span>
                    <span class="corner bl"></span>
                    <span class="corner br"></span>

                    <img
                        id="imgQR"
                        src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($qrPayload) }}"
                        alt="MMQR Code"
                    />

                    <div id="qr-expired-overlay" class="mmqr-qr-overlay" hidden>
                        <span class="big">QR EXPIRED</span>
                        <span class="small">Please start a new payment.</span>
                    </div>
                </div>
            </div>

            <div class="mmqr-ticket-foot">
                <img src="{{ asset('assets/img/cb/logo.png') }}" alt="CB Bank Logo" />
                <span>Powered by CB Bank</span>
            </div>
        </div>

        {{-- TIMER --}}
        <div class="mmqr-card mmqr-timer-card">
            <div class="mmqr-ring" id="timer_ring">
                <svg viewBox="0 0 100 100" aria-hidden="true">
                    <defs>
                        <linearGradient id="mmqrGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#8b5cf6" />
                            <stop offset="100%" stop-color="#ec4899" />
                        </linearGradient>
                    </defs>
                    <circle class="track" cx="50" cy="50" r="46" />
                    <circle class="bar" id="timer_ring_bar" cx="50" cy="50" r="46" />
                </svg>
                <div class="time" id="timer_display">03:00</div>
            </div>

            <div class="mmqr-timer-text" style="flex:1;">
                <div class="title">QR expires in 3 minutes</div>
                <div class="sub">Complete the payment before the timer ends.</div>
                <div class="mmqr-progress" id="timer_progress_wrap">
                    <div id="timer_progress"></div>
                </div>
            </div>
        </div>

        {{-- PAYMENT STATUS --}}
        <div id="payment-status-box" class="mmqr-status" role="status" aria-live="polite">
            <span id="payment-spinner" class="mmqr-pulse"></span>
            <span id="payment-status">Waiting for payment confirmation...</span>
        </div>

        {{--
            LOCAL ONLY: simulates a successful MMQR payment.
            This is a POST form to checkout.complete (a plain link only opens the
            success page and never marks the order paid or creates attendees).
            It is not rendered unless APP_ENV=local.
        --}}
        @if(app()->environment('local'))
            <form method="POST" action="{{ route('checkout.complete', $order) }}" class="mmqr-local" id="local-complete-form">
                @csrf
                <small>Local testing only. The bank is not contacted.</small>
                <button type="submit" class="mmqr-btn" id="local-complete-btn" style="min-width:200px;">
                    Done (Local test only)
                </button>
            </form>
        @endif

        {{-- EXPIRED MESSAGE --}}
        <div id="expired-message" class="mmqr-expired" hidden style="margin-bottom:18px;">
            <strong>Payment Session Expired</strong>
            <p>
                Your MMQR payment session has expired.
                Please return to the event page and place your order again.
            </p>
            <a href="{{ url('/') }}#events-section" class="mmqr-btn">Back to Events</a>
        </div>

        {{-- ORDER DETAILS --}}
        <div class="mmqr-card mmqr-details">
            <h2>Order Details</h2>

            <div class="mmqr-row">
                <span class="k">Merchant</span>
                <span class="v">Swezon Group</span>
            </div>

            <div class="mmqr-row">
                <span class="k">Order Reference</span>
                <span class="v">{{ $order->order_number }}</span>
            </div>

            @if($order->isGroupBuy())
                <div class="mmqr-row">
                    <span class="k">Group Buy</span>
                    <span class="v">{{ $order->group_buy_name ?: $order->group_buy_quantity . '-ticket group' }}</span>
                </div>

                <div class="mmqr-row">
                    <span class="k">Group Quantity</span>
                    <span class="v">{{ $order->group_buy_quantity }} tickets</span>
                </div>

                <div class="mmqr-row">
                    <span class="k">Group Discount</span>
                    <span class="v discount">- {{ number_format($order->group_buy_discount, 2) }} MMK</span>
                </div>
            @endif

            <div class="mmqr-total">
                <span class="k">Total</span>
                <span class="v">{{ $amount }} MMK</span>
            </div>
        </div>

        {{-- HOW TO PAY --}}
        <div class="mmqr-card mmqr-steps">
            <h2>How to pay</h2>
            <ol>
                <li>Open your mobile banking app that supports MMQR.</li>
                <li>Choose <strong style="color:#fff;">Scan QR</strong> and point your camera at the code above.</li>
                <li>Check the merchant and amount, then confirm the payment.</li>
                <li>Stay on this page &mdash; you'll be redirected automatically.</li>
            </ol>
        </div>

        <div class="mmqr-secure">&#128737; Payments are processed securely by CB Bank</div>

    </div>
</section>

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const orderId = @json($order->reference);
    const successUrl = @json(route('checkout.success', $order));
    const statusUrl = '/api/check-order-status/' + encodeURIComponent(orderId);

    const DURATION = 180000;
    const LOW_THRESHOLD = 30000;
    const RING_LENGTH = 289.03; // 2 * PI * r (r = 46)
    const endAt = Date.now() + DURATION;

    const timerDisplay = document.getElementById('timer_display');
    const timerRing = document.getElementById('timer_ring');
    const timerRingBar = document.getElementById('timer_ring_bar');
    const progress = document.getElementById('timer_progress');
    const progressWrap = document.getElementById('timer_progress_wrap');
    const paymentStatus = document.getElementById('payment-status');
    const statusBox = document.getElementById('payment-status-box');
    const spinner = document.getElementById('payment-spinner');
    const qrImage = document.getElementById('imgQR');
    const expiredOverlay = document.getElementById('qr-expired-overlay');
    const expiredMessage = document.getElementById('expired-message');

    // Local test form: stop the timer and polling when it is submitted,
    // and block double-clicks so the order is only completed once.
    const localForm = document.getElementById('local-complete-form');
    const localBtn = document.getElementById('local-complete-btn');

    let finished = false;
    let inFlight = false;
    let countdownInterval = null;
    let pollingInterval = null;

    function pad(number) {
        return number < 10 ? '0' + number : String(number);
    }

    function stopTimers() {
        clearInterval(countdownInterval);
        clearInterval(pollingInterval);
    }

    if (localForm) {
        localForm.addEventListener('submit', function () {
            finished = true;
            stopTimers();
            if (localBtn) {
                localBtn.disabled = true;
                localBtn.textContent = 'Completing...';
            }
        });
    }

    // PAYMENT SUCCESS
    function paymentReceived() {

        if (finished) return;

        finished = true;

        stopTimers();

        if (paymentStatus) {
            paymentStatus.textContent = 'Payment received! Redirecting...';
        }

        if (statusBox) {
            statusBox.classList.add('is-success');
        }

        if (spinner) {
            spinner.style.display = 'none';
        }

        window.location.href = successUrl;
    }

    // PAYMENT EXPIRED
    function expirePayment() {

        if (finished) return;

        stopTimers();

        // Check one final time before showing expiration.
        checkPaymentStatus().then(function () {

            if (finished) return;

            finished = true;

            if (timerDisplay) {
                timerDisplay.textContent = '00:00';
            }

            if (timerRing) {
                timerRing.classList.add('is-low');
            }

            if (timerRingBar) {
                timerRingBar.style.strokeDashoffset = RING_LENGTH;
            }

            if (progress) {
                progress.style.width = '0%';
            }

            if (qrImage) {
                qrImage.style.filter = 'blur(6px) grayscale(1)';
                qrImage.style.opacity = '0.35';
            }

            if (expiredOverlay) {
                expiredOverlay.hidden = false;
            }

            if (paymentStatus) {
                paymentStatus.textContent = 'This payment session has expired.';
            }

            if (statusBox) {
                statusBox.classList.add('is-expired');
            }

            if (spinner) {
                spinner.style.display = 'none';
            }

            if (expiredMessage) {
                expiredMessage.hidden = false;
            }

        });
    }

    // COUNTDOWN
    function updateCountdown() {

        const remaining = Math.max(0, endAt - Date.now());
        const totalSeconds = Math.ceil(remaining / 1000);

        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;

        if (timerDisplay) {
            timerDisplay.textContent = pad(minutes) + ':' + pad(seconds);
        }

        const ratio = remaining / DURATION;

        if (progress) {
            progress.style.width = (ratio * 100) + '%';
        }

        if (timerRingBar) {
            timerRingBar.style.strokeDashoffset = RING_LENGTH * (1 - ratio);
        }

        if (remaining <= LOW_THRESHOLD) {
            if (timerRing) timerRing.classList.add('is-low');
            if (progressWrap) progressWrap.classList.add('is-low');
        }

        if (remaining <= 0) {
            expirePayment();
        }
    }

    // CHECK PAYMENT STATUS
    function checkPaymentStatus() {

        if (finished || inFlight) {
            return Promise.resolve();
        }

        inFlight = true;

        return fetch(statusUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            return response.json();
        })
        .then(function (data) {

            if (data && data.status === 'paid') {
                paymentReceived();
            }

        })
        .catch(function (error) {

            console.error('Payment status polling error:', error);

        })
        .finally(function () {

            inFlight = false;

        });
    }

    // INITIALIZE
    updateCountdown();

    countdownInterval = setInterval(updateCountdown, 1000);

    pollingInterval = setInterval(checkPaymentStatus, 3000);

    // Check immediately when customer returns from banking app.
    document.addEventListener('visibilitychange', function () {

        if (document.visibilityState === 'visible') {
            checkPaymentStatus();
        }

    });

    // Check again when browser restores the page from cache.
    window.addEventListener('pageshow', function () {

        if (!finished) {
            checkPaymentStatus();
            updateCountdown();
        }

    });

});
</script>

@endpush

@endsection