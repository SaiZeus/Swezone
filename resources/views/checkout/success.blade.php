@extends('layouts.master')

@section('title', 'Payment Confirmed - Order ' . $order->order_number)

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&display=swap" rel="stylesheet">

<style>
.suc {
    --suc-bg: #0f0720;
    --suc-surface: #1a0d33;
    --suc-surface-2: #231245;
    --suc-ink: #f6f0ff;
    --suc-muted: #a99bc9;
    --suc-line: rgba(255, 255, 255, .10);
    --suc-purple: #8b5cf6;
    --suc-purple-deep: #6d28d9;
    --suc-pink: #ec4899;
    --suc-pink-soft: #f9a8d4;
    --suc-green: #34d399;
    --suc-display: 'Bricolage Grotesque', system-ui, -apple-system, 'Segoe UI', sans-serif;
    position: relative;
    color: var(--suc-ink);
    background: var(--suc-bg);
}

/* ---------- Hero ---------- */
.suc-hero {
    position: relative;
    overflow: hidden;
    padding: clamp(1.5rem, 3.5vw, 2.5rem) 0 clamp(4rem, 8vw, 6rem);
    background:
        radial-gradient(60% 90% at 88% 20%, rgba(236, 72, 153, .38), transparent 70%),
        radial-gradient(55% 90% at 8% 0%, rgba(139, 92, 246, .45), transparent 70%),
        linear-gradient(160deg, #1b0a3a, #0f0720);
    color: #fff;
}
.suc-hero .container { position: relative; z-index: 2; }
.suc-orb { position: absolute; border-radius: 50%; filter: blur(70px); opacity: .5; pointer-events: none; z-index: 1; }
.suc-orb--a { width: 260px; height: 260px; top: -80px; left: -60px; background: #8b5cf6; }
.suc-orb--b { width: 300px; height: 300px; right: -90px; bottom: -120px; background: #ec4899; }

.suc-steps { display: flex; flex-wrap: wrap; gap: .6rem; margin: 0 0 2rem; padding: 0; list-style: none; }
.suc-steps li {
    display: inline-flex; align-items: center; gap: .6rem;
    padding: .4rem 1rem .4rem .4rem;
    border: 1px solid rgba(255, 255, 255, .16);
    border-radius: 999px;
    background: rgba(255, 255, 255, .06);
    backdrop-filter: blur(8px);
    color: rgba(255, 255, 255, .88);
    font-size: .9rem; font-weight: 600;
}
.suc-steps__n {
    display: grid; place-items: center;
    width: 1.8rem; height: 1.8rem; border-radius: 50%;
    background: linear-gradient(135deg, var(--suc-purple), var(--suc-pink));
    color: #fff; font-size: .7rem;
}

.suc-hero__row { display: flex; align-items: center; gap: clamp(1rem, 3vw, 1.75rem); }
.suc-check {
    position: relative;
    display: grid; flex: none; place-items: center;
    width: clamp(4.25rem, 10vw, 5.5rem); height: clamp(4.25rem, 10vw, 5.5rem);
    border-radius: 50%;
    background: linear-gradient(135deg, var(--suc-purple), var(--suc-pink));
    box-shadow: 0 0 0 10px rgba(236, 72, 153, .18), 0 0 50px rgba(236, 72, 153, .45);
    animation: suc-glow 2.8s ease-in-out infinite;
}
.suc-check svg { width: 58%; height: 58%; }
.suc-check path { stroke-dasharray: 48; stroke-dashoffset: 48; animation: suc-draw .6s .35s ease-out forwards; }
@keyframes suc-draw { to { stroke-dashoffset: 0; } }
@keyframes suc-glow {
    0%, 100% { box-shadow: 0 0 0 10px rgba(236, 72, 153, .18), 0 0 40px rgba(236, 72, 153, .35); }
    50%      { box-shadow: 0 0 0 16px rgba(236, 72, 153, .08), 0 0 64px rgba(139, 92, 246, .55); }
}

.suc-title {
    margin: 0 0 .6rem;
    font-family: var(--suc-display);
    font-size: clamp(2.2rem, 5.5vw, 3.8rem);
    font-weight: 800; line-height: 1.04; letter-spacing: -.025em;
    background: linear-gradient(90deg, #fff 20%, var(--suc-pink-soft) 70%, #c4b5fd);
    -webkit-background-clip: text; background-clip: text; color: transparent;
}
.suc-lead { max-width: 52ch; margin: 0; color: rgba(255, 255, 255, .82); font-size: 1.0625rem; line-height: 1.65; }

/* ---------- Main ---------- */
.suc-main {
    position: relative; z-index: 3;
    margin-top: -2rem;
    padding: clamp(2rem, 5vw, 3rem) 0 clamp(3.5rem, 8vw, 6rem);
    border-radius: 32px 32px 0 0;
    background: var(--suc-bg);
    box-shadow: 0 -20px 60px rgba(139, 92, 246, .12);
}
.suc-grid {
    display: grid; grid-template-columns: minmax(0, 440px) minmax(0, 1fr);
    gap: 1.75rem; align-items: start;
    max-width: 960px; margin-inline: auto;
}
.suc-label { margin: 0; color: var(--suc-muted); font-size: .9rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }

/* ---------- Receipt ticket ---------- */
.suc-ticket {
    position: relative; overflow: hidden;
    border: 1px solid var(--suc-line);
    border-radius: 24px;
    background:
        radial-gradient(120% 60% at 50% 0%, rgba(139, 92, 246, .22), transparent 70%),
        var(--suc-surface);
    box-shadow: 0 24px 60px rgba(0, 0, 0, .45), 0 0 0 1px rgba(236, 72, 153, .06);
    animation: suc-drop .8s cubic-bezier(.2, .9, .25, 1.05) both;
}
.suc-ticket::before {
    content: ''; position: absolute; inset: 0 0 auto 0; height: 4px;
    background: linear-gradient(90deg, var(--suc-purple), var(--suc-pink));
}
@keyframes suc-drop { from { opacity: 0; transform: translateY(-24px); } to { opacity: 1; transform: translateY(0); } }

.suc-ticket__top { padding: 1.9rem 1.75rem 1.5rem; text-align: center; }
.suc-logo-wrap {
    display: inline-flex; align-items: center; justify-content: center;
    margin-bottom: 1.25rem; padding: .5rem 1.1rem;
    border-radius: 16px; background: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .25);
}
.suc-logo { display: block; width: auto; max-width: 200px; height: 64px; object-fit: contain; }

.suc-paid {
    display: flex; width: fit-content; align-items: center; gap: .5rem;
    margin: 0 auto 1.25rem; padding: .4rem .95rem;
    border: 1px solid rgba(52, 211, 153, .35);
    border-radius: 999px;
    background: rgba(52, 211, 153, .12);
    color: var(--suc-green); font-size: .9rem; font-weight: 700;
}
.suc-paid i { font-size: .75rem; }

.suc-amount {
    margin: .2rem 0 1.5rem;
    font-family: var(--suc-display);
    font-size: clamp(2.1rem, 6vw, 2.8rem);
    font-weight: 800; line-height: 1.1; letter-spacing: -.025em;
    font-variant-numeric: tabular-nums; overflow-wrap: anywhere;
    background: linear-gradient(90deg, #fff, var(--suc-pink-soft));
    -webkit-background-clip: text; background-clip: text; color: transparent;
}
.suc-amount small { color: var(--suc-pink-soft); -webkit-text-fill-color: var(--suc-pink-soft); font-size: 1rem; font-weight: 700; letter-spacing: 0; }

.suc-rows { display: grid; gap: .75rem; margin: 0; text-align: left; }
.suc-rows > div {
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    padding: .8rem 1rem;
    border: 1px solid var(--suc-line);
    border-radius: 14px;
    background: rgba(255, 255, 255, .04);
}
.suc-rows dt { margin: 0; color: var(--suc-muted); font-size: .9rem; font-weight: 600; }
.suc-rows dd { display: flex; align-items: center; gap: .5rem; margin: 0; color: var(--suc-ink); font-weight: 700; text-align: right; overflow-wrap: anywhere; }
.suc-order { font-variant-numeric: tabular-nums; }
.suc-discount { color: var(--suc-green) !important; }

.suc-copy {
    display: inline-grid; place-items: center;
    width: 1.9rem; height: 1.9rem; flex: none;
    border: 1px solid var(--suc-line); border-radius: 8px;
    background: rgba(255, 255, 255, .06);
    color: var(--suc-pink-soft); font-size: .8rem; cursor: pointer;
    transition: background-color .2s ease, color .2s ease;
}
.suc-copy:hover { background: rgba(236, 72, 153, .22); color: #fff; }
.suc-copy.is-copied { background: rgba(52, 211, 153, .2); color: var(--suc-green); border-color: rgba(52, 211, 153, .4); }

/* Perforation: notch colour matches the page background */
.suc-ticket__perf { position: relative; height: 0; margin: 0 26px; border-top: 2px dashed rgba(236, 72, 153, .35); }
.suc-ticket__perf::before, .suc-ticket__perf::after {
    content: ''; position: absolute; top: -14px; width: 26px; height: 26px;
    border: 1px solid var(--suc-line); border-radius: 50%; background: var(--suc-bg);
}
.suc-ticket__perf::before { left: -39px; clip-path: inset(0 0 0 50%); }
.suc-ticket__perf::after { right: -39px; clip-path: inset(0 50% 0 0); }

.suc-ticket__stub { display: grid; gap: .75rem; padding: 1.5rem 1.75rem 1.75rem; }
.suc-note { margin: .25rem 0 0; color: var(--suc-muted); font-size: .875rem; line-height: 1.55; text-align: center; }
.suc-error { margin: 0; padding: .8rem 1rem; border: 1px solid rgba(251, 113, 133, .35); border-radius: 14px; background: rgba(251, 113, 133, .12); color: #fecdd3; font-size: .9rem; line-height: 1.5; }
.suc-error[hidden] { display: none; }

/* ---------- Buttons ---------- */
.suc-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
    width: 100%; min-height: 3.25rem; padding: .8rem 1.4rem;
    border: 1.5px solid transparent; border-radius: 999px; background: transparent;
    font-size: 1rem; font-weight: 700; line-height: 1;
    text-decoration: none !important; cursor: pointer;
    transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease, color .2s ease, border-color .2s ease;
}
.suc-btn:focus-visible, .suc-mini:focus-visible, .suc-copy:focus-visible { outline: 3px solid var(--suc-pink); outline-offset: 3px; }
.suc-btn--primary {
    background: linear-gradient(135deg, var(--suc-purple-deep), var(--suc-pink));
    color: #fff !important;
    box-shadow: 0 12px 30px rgba(236, 72, 153, .35);
}
.suc-btn--primary:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 16px 38px rgba(236, 72, 153, .5); }
.suc-btn--primary:disabled { background: #2d1f4a; color: #8d82a8 !important; box-shadow: none; cursor: progress; }
.suc-btn--outline { border-color: rgba(236, 72, 153, .55); color: var(--suc-pink-soft) !important; }
.suc-btn--outline:hover { background: rgba(236, 72, 153, .14); border-color: var(--suc-pink); color: #fff !important; }

/* ---------- Side cards ---------- */
.suc-side { display: grid; gap: 1.25rem; }
.suc-card {
    padding: clamp(1.25rem, 3vw, 1.75rem);
    border: 1px solid var(--suc-line); border-radius: 22px;
    background: var(--suc-surface);
    box-shadow: 0 16px 40px rgba(0, 0, 0, .35);
}
.suc-h { margin: 0 0 1.1rem; color: #fff; font-family: var(--suc-display); font-size: 1.3rem; font-weight: 800; line-height: 1.2; letter-spacing: -.015em; }

.suc-people { display: grid; gap: .75rem; margin: 0; padding: 0; list-style: none; }
.suc-people li {
    display: flex; align-items: center; gap: .85rem;
    padding: .75rem .9rem;
    border: 1px solid var(--suc-line); border-radius: 16px;
    background: rgba(255, 255, 255, .03);
    transition: border-color .2s ease, background-color .2s ease;
}
.suc-people li:hover { border-color: rgba(236, 72, 153, .4); background: rgba(236, 72, 153, .06); }
.suc-people__icon {
    display: grid; flex: none; place-items: center;
    width: 2.5rem; height: 2.5rem; border-radius: 12px;
    background: linear-gradient(135deg, rgba(139, 92, 246, .35), rgba(236, 72, 153, .3));
    color: #fff;
}
.suc-people__text { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.suc-people__name { color: var(--suc-ink); font-weight: 700; overflow-wrap: anywhere; }
.suc-people__code { color: var(--suc-muted); font-size: .875rem; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }

.suc-mini {
    display: inline-flex; align-items: center; gap: .45rem; flex: none;
    min-height: 2.5rem; padding: .5rem .95rem;
    border: 1.5px solid rgba(236, 72, 153, .55); border-radius: 999px; background: transparent;
    color: var(--suc-pink-soft); font-size: .9rem; font-weight: 700; line-height: 1; cursor: pointer;
    transition: background-color .2s ease, color .2s ease, border-color .2s ease;
}
.suc-mini i { font-size: .8rem; }
.suc-mini:hover:not(:disabled) { background: linear-gradient(135deg, var(--suc-purple-deep), var(--suc-pink)); border-color: transparent; color: #fff; }
.suc-mini:disabled { opacity: .55; cursor: progress; }

.suc-how { display: grid; gap: 1rem; margin: 0; padding: 0; list-style: none; }
.suc-how li { display: flex; align-items: flex-start; gap: .85rem; color: var(--suc-muted); line-height: 1.6; }
.suc-how__n {
    display: grid; flex: none; place-items: center;
    width: 1.8rem; height: 1.8rem; border-radius: 50%;
    background: linear-gradient(135deg, var(--suc-purple), var(--suc-pink));
    color: #fff; font-size: .8rem; font-weight: 700;
}

/* ---------- Responsive ---------- */
@media (max-width: 860px) { .suc-grid { grid-template-columns: minmax(0, 1fr); max-width: 480px; } }
@media (max-width: 575px) {
    .suc-hero__row { flex-direction: column; align-items: flex-start; }
    .suc-people li { flex-wrap: wrap; }
    .suc-mini { width: 100%; justify-content: center; }
}
@media (max-width: 420px) { .suc-ticket__top, .suc-ticket__stub { padding-inline: 1.15rem; } }
@media (prefers-reduced-motion: reduce) {
    .suc *, .suc *::before, .suc *::after { animation: none !important; transition: none !important; }
    .suc-check path { stroke-dashoffset: 0; }
}
</style>

@php
    $attendeeTotal = $order->attendees->count();
@endphp

<div class="suc">

    {{-- HERO --}}
    <header class="suc-hero">
        <span class="suc-orb suc-orb--a" aria-hidden="true"></span>
        <span class="suc-orb suc-orb--b" aria-hidden="true"></span>

        <div class="container">
            <ol class="suc-steps" aria-label="Registration progress">
                <li class="is-done"><span class="suc-steps__n"><i class="fas fa-check"></i></span>Tickets</li>
                <li class="is-done"><span class="suc-steps__n"><i class="fas fa-check"></i></span>Participant details</li>
                <li class="is-done"><span class="suc-steps__n"><i class="fas fa-check"></i></span>Waiver</li>
                <li class="is-done"><span class="suc-steps__n"><i class="fas fa-check"></i></span>Payment</li>
            </ol>

            <div class="suc-hero__row">
                <span class="suc-check" aria-hidden="true">
                    <svg viewBox="0 0 52 52" width="52" height="52">
                        <path d="M14 27 L23 36 L39 17" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div>
                    <h1 class="suc-title">Congratulations!</h1>
                    <p class="suc-lead">
                        Your payment has been successfully completed.
                        {{ $attendeeTotal === 1 ? 'Your ticket is' : 'Your tickets are' }} ready to download.
                    </p>
                </div>
            </div>
        </div>
    </header>

    {{-- MAIN RECEIPT --}}
    <main class="suc-main" id="receipt-capture-area">
        <div class="container">
            <div class="suc-grid">

                <section class="suc-ticket" aria-label="Swezon payment receipt">
                    <div class="suc-ticket__top">
                        {{-- Keep the original Swezon logo --}}
                        <span class="suc-logo-wrap">
                            <img src="{{ asset('assets/img/logo/Swezon_Logo1.1V.png') }}" alt="Swezon" class="suc-logo">
                        </span>

                        <span class="suc-paid">
                            <i class="fas fa-check" aria-hidden="true"></i>
                            Payment confirmed
                        </span>

                        <p class="suc-label">Total paid</p>
                        <p class="suc-amount">
                            {{ number_format($order->total_amount, 2) }} <small>MMK</small>
                        </p>

                        <dl class="suc-rows">
                            <div>
                                <dt>Order number</dt>
                                <dd class="suc-order">
                                    <span id="order-number-text">#{{ $order->order_number }}</span>
                                    <button type="button" class="suc-copy" id="copy-order-btn"
                                            data-copy="{{ $order->order_number }}"
                                            aria-label="Copy order number">
                                        <i class="far fa-copy" aria-hidden="true"></i>
                                    </button>
                                </dd>
                            </div>
                            <div>
                                <dt>Number of attendees</dt>
                                <dd>{{ $attendeeTotal }} {{ $attendeeTotal === 1 ? 'Attendee' : 'Attendees' }}</dd>
                            </div>

                            {{-- Group Buy details, when applicable --}}
                            @if(method_exists($order, 'isGroupBuy') && $order->isGroupBuy())
                                <div>
                                    <dt>Group buy applied</dt>
                                    <dd>{{ $order->group_buy_name ?: (($order->group_buy_quantity ?? $attendeeTotal) . '-ticket group') }}</dd>
                                </div>
                                <div>
                                    <dt>Group discount</dt>
                                    <dd class="suc-discount">- {{ number_format($order->group_buy_discount ?? 0, 2) }} MMK</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <div class="suc-ticket__perf" aria-hidden="true"></div>

                    <div class="suc-ticket__stub">
                        <button type="button" id="download-receipt-btn" class="suc-btn suc-btn--primary">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            <span>{{ $attendeeTotal > 1 ? 'Download All Tickets (ZIP)' : 'Download Ticket' }}</span>
                        </button>

                        <p class="suc-error" id="download-error" role="alert" hidden>
                            We couldn't prepare your ticket. Please try again. If the problem continues, contact the organiser with your order number.
                        </p>

                        <a href="{{ route('home') }}" class="suc-btn suc-btn--outline">
                            <i class="fas fa-home" aria-hidden="true"></i>
                            <span>Return to Home</span>
                        </a>

                        <p class="suc-note">
                            Each ticket has its own QR code for check-in. Keep it safe and show it when asked.
                        </p>
                    </div>
                </section>

                <aside class="suc-side">
                    <section class="suc-card" aria-labelledby="suc-tickets-title">
                        <h2 class="suc-h" id="suc-tickets-title">
                            {{ $attendeeTotal === 1 ? 'Your Ticket' : 'Your Tickets' }}
                        </h2>

                        <ul class="suc-people">
                            @foreach($order->attendees as $index => $attendee)
                                <li>
                                    <span class="suc-people__icon" aria-hidden="true"><i class="fas fa-ticket-alt"></i></span>
                                    <span class="suc-people__text">
                                        <span class="suc-people__name">{{ $attendee->full_name }}</span>
                                        @if(filled($attendee->ticket_code))
                                            <span class="suc-people__code">{{ $attendee->ticket_code }}</span>
                                        @endif
                                    </span>

                                    @if($attendeeTotal > 1)
                                        <button type="button"
                                            class="suc-mini"
                                            data-ticket-index="{{ $index }}"
                                            aria-label="Download ticket for {{ $attendee->full_name }}">
                                            <i class="fas fa-download" aria-hidden="true"></i>
                                            <span>Download</span>
                                        </button>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="suc-card" aria-labelledby="suc-next-title">
                        <h2 class="suc-h" id="suc-next-title">What to do next</h2>
                        <ol class="suc-how">
                            <li><span class="suc-how__n">1</span><span>Download {{ $attendeeTotal === 1 ? 'your ticket' : 'your tickets' }} and save {{ $attendeeTotal === 1 ? 'it' : 'them' }} on your phone.</span></li>
                            <li><span class="suc-how__n">2</span><span>Bring {{ $attendeeTotal === 1 ? 'it' : 'them' }} to the event, on your phone or printed.</span></li>
                            <li><span class="suc-how__n">3</span><span>Show the QR code at check-in.</span></li>
                        </ol>
                    </section>
                </aside>

            </div>
        </div>
    </main>
</div>

{{--
    TICKET RENDER STAGE
    These nodes are only used to build the PDFs. They are pushed far off-screen
    with inline !important styles (and the ticket CSS sits right here), so they
    stay hidden even if the stylesheet stack loads late or a theme rule collides.
--}}
<style>
    #ticket-nodes-wrapper .ticket-wrapper { position:relative; width:1600px; height:517px; overflow:hidden; background:#fff; margin:0; padding:0; }
    #ticket-nodes-wrapper .ticket-bg { position:absolute; left:0; top:0; width:1600px; height:517px; max-width:none; object-fit:fill; }
    #ticket-nodes-wrapper .ticket-element { position:absolute; display:flex; align-items:center; justify-content:center; box-sizing:border-box; padding:4px; overflow:hidden; text-align:center; white-space:nowrap; transform-origin:center center; }
    #ticket-nodes-wrapper .ticket-element-text { display:block; width:100%; overflow:hidden; white-space:nowrap; line-height:1.2; }
    #ticket-nodes-wrapper .ticket-element-qr { padding:0; background:#fff; }
    #ticket-nodes-wrapper .ticket-element-qr img { display:block; width:100%; height:100%; max-width:none; object-fit:fill; }
</style>

<div class="hidden-ticket-container" id="ticket-nodes-wrapper" aria-hidden="true"
     style="position:absolute !important; left:-99999px !important; top:0 !important; width:1600px !important; pointer-events:none !important; z-index:-1 !important;">
    @foreach($order->attendees as $index => $attendee)
        @php
            $attendee->loadMissing('ticketCategory.event');

            $category = $attendee->ticketCategory;
            $ticketEvent = $category->event ?? $order->event;

            $design = $category->ticket_design ?? [];
            $design = is_array($design) ? $design : [];
            $elements = is_array($design['elements'] ?? null) ? $design['elements'] : [];

            $ticketBgBase64 = null;
            $background = $design['background'] ?? null;

            if (is_string($background) && $background !== '') {
                try {
                    if (preg_match('~^https?://~i', $background)) {
                        $imageData = @file_get_contents($background, false, stream_context_create([
                            'http' => ['timeout' => 5],
                        ]));
                    } else {
                        $backgroundPath = ltrim($background, '/');
                        if (str_starts_with($backgroundPath, 'storage/')) {
                            $backgroundPath = substr($backgroundPath, strlen('storage/'));
                        }

                        $imageData = \Illuminate\Support\Facades\Storage::disk('public')->exists($backgroundPath)
                            ? \Illuminate\Support\Facades\Storage::disk('public')->get($backgroundPath)
                            : null;
                    }

                    if (!empty($imageData)) {
                        $mime = 'image/jpeg';
                        if (function_exists('finfo_open')) {
                            $finfo = finfo_open(FILEINFO_MIME_TYPE);
                            if ($finfo) {
                                $detectedMime = finfo_buffer($finfo, $imageData);
                                finfo_close($finfo);
                                if (in_array($detectedMime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
                                    $mime = $detectedMime;
                                }
                            }
                        }
                        $ticketBgBase64 = 'data:' . $mime . ';base64,' . base64_encode($imageData);
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Could not load ticket background on Swezon success page.', [
                        'attendee_id' => $attendee->id,
                        'background' => $background,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            if (empty($attendee->verification_token)) {
                $attendee->verification_token = \Illuminate\Support\Str::random(64);
                $attendee->save();
            }

            $verificationUrl = route('ticket.verify', ['token' => $attendee->verification_token]);
            $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=310x310&data=' . urlencode($verificationUrl);
            $qrContext = stream_context_create(['http' => ['timeout' => 5]]);
            $qrImageData = @file_get_contents($qrApiUrl, false, $qrContext);
            $qrBase64 = $qrImageData ? 'data:image/png;base64,' . base64_encode($qrImageData) : null;

            $elementValues = [
                'attendee_name' => $attendee->full_name ?? '',
                'phone' => $attendee->phone ?? '',
                'ticket_number' => $attendee->ticket_code ?? '',
                'bib_number' => $attendee->bib_number ?? '',
                'event_name' => $ticketEvent->title ?? '',
            ];
        @endphp

        <div class="ticket-wrapper" id="render-ticket-node-{{ $index }}">
            @if($ticketBgBase64)
                <img src="{{ $ticketBgBase64 }}" class="ticket-bg" alt="">
            @endif

            @foreach($elements as $element)
                @php
                    $type = $element['type'] ?? '';
                    $x = max(0, min(1600, (float) ($element['x'] ?? 0)));
                    $y = max(0, min(517, (float) ($element['y'] ?? 0)));
                    $width = max(1, min(1600, (float) ($element['width'] ?? 100)));
                    $height = max(1, min(517, (float) ($element['height'] ?? 40)));
                    $fontSize = max(6, min(120, (float) ($element['fontSize'] ?? 24)));
                    $rotation = max(-360, min(360, (float) ($element['rotation'] ?? 0)));
                    $color = $element['color'] ?? '#222222';

                    if (!is_string($color) || !preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
                        $color = '#222222';
                    }

                    $elementStyle = sprintf(
                        'left:%.2fpx;top:%.2fpx;width:%.2fpx;height:%.2fpx;font-size:%.2fpx;color:%s;transform:rotate(%.2fdeg);',
                        $x, $y, $width, $height, $fontSize, $color, $rotation
                    );

                    $elementClass = 'ticket-element';
                    if ($type === 'qr') {
                        $elementClass .= ' ticket-element-qr';
                    } elseif ($type === 'ticket_number') {
                        $elementClass .= ' ticket-number';
                    }
                @endphp

                <div class="{{ $elementClass }}" style="{{ $elementStyle }}">
                    @if($type === 'qr')
                        @if($qrBase64)
                            <img src="{{ $qrBase64 }}" alt="">
                        @endif
                    @elseif(array_key_exists($type, $elementValues))
                        <span class="ticket-element-text">{{ $elementValues[$type] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endforeach
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.2/jszip.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Safety net: keep the ticket render stage off-screen whatever the theme does.
    const stage = document.getElementById('ticket-nodes-wrapper');
    if (stage) {
        stage.style.setProperty('position', 'absolute', 'important');
        stage.style.setProperty('left', '-99999px', 'important');
        stage.style.setProperty('top', '0', 'important');
        stage.style.setProperty('pointer-events', 'none', 'important');
        stage.style.setProperty('z-index', '-1', 'important');
        stage.setAttribute('aria-hidden', 'true');
    }

    // Copy order number
    const copyBtn = document.getElementById('copy-order-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const value = copyBtn.getAttribute('data-copy') || '';
            const done = function () {
                const icon = copyBtn.querySelector('i');
                copyBtn.classList.add('is-copied');
                if (icon) icon.className = 'fas fa-check';
                setTimeout(function () {
                    copyBtn.classList.remove('is-copied');
                    if (icon) icon.className = 'far fa-copy';
                }, 1600);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(value).then(done).catch(function () {});
            } else {
                const ta = document.createElement('textarea');
                ta.value = value;
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); done(); } catch (e) {}
                ta.remove();
            }
        });
    }

    const downloadBtn = document.getElementById('download-receipt-btn');
    if (!downloadBtn) return;

    const errorBox = document.getElementById('download-error');
    const miniButtons = document.querySelectorAll('[data-ticket-index]');
    const attendeeCount = {{ $attendeeTotal }};

    const attendees = @json(
        $order->attendees
            ->map(fn ($a) => [
                'full_name' => $a->full_name,
                'ticket_code' => $a->ticket_code,
            ])
            ->values()
    );

    let busy = false;

    function setBusy(state) {
        busy = state;
        downloadBtn.disabled = state;
        downloadBtn.setAttribute('aria-busy', state ? 'true' : 'false');
        miniButtons.forEach(btn => btn.disabled = state);
    }

    function showError(show) {
        if (errorBox) errorBox.hidden = !show;
    }

    async function buildPdf(index) {
        const ticketNode = document.getElementById('render-ticket-node-' + index);
        if (!ticketNode) throw new Error('Ticket node not found: ' + index);

        // Wait for ticket background and QR images to finish loading before capture.
        const images = Array.from(ticketNode.querySelectorAll('img'));
        await Promise.all(images.map(img => {
            if (img.complete && img.naturalWidth > 0) return Promise.resolve();
            return new Promise(resolve => {
                img.addEventListener('load', resolve, { once: true });
                img.addEventListener('error', resolve, { once: true });
                setTimeout(resolve, 6000);
            });
        }));

        const canvas = await html2canvas(ticketNode, {
            scale: 2,
            useCORS: true,
            allowTaint: false,
            backgroundColor: '#ffffff',
            width: 1600,
            height: 517,
            windowWidth: 1600
        });

        const imgData = canvas.toDataURL('image/jpeg', 0.95);
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'landscape',
            unit: 'px',
            format: [canvas.width, canvas.height]
        });

        pdf.addImage(imgData, 'JPEG', 0, 0, canvas.width, canvas.height);

        const numberEl = ticketNode.querySelector('.ticket-number');
        const ticketNumText =
            (numberEl ? numberEl.textContent.trim() : '') ||
            (attendees[index] && attendees[index].ticket_code) ||
            ('Ticket' + (index + 1));

        const rawName = attendees[index] && attendees[index].full_name
            ? attendees[index].full_name
            : 'Attendee_' + (index + 1);
        const sanitizedName = rawName.replace(/[^a-zA-Z0-9_-]/g, '_');

        return {
            pdf: pdf,
            filename: 'Ticket_' + ticketNumText.replace(/[^a-zA-Z0-9_-]/g, '_') + '_' + sanitizedName + '.pdf'
        };
    }

    // Individual ticket downloads
    miniButtons.forEach(function (btn) {
        btn.addEventListener('click', async function () {
            if (busy) return;

            const index = parseInt(btn.getAttribute('data-ticket-index'), 10);
            const originalHtml = btn.innerHTML;

            showError(false);
            setBusy(true);
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Preparing…</span>';

            try {
                const result = await buildPdf(index);
                result.pdf.save(result.filename);
            } catch (err) {
                console.error('Ticket download failed:', err);
                showError(true);
            } finally {
                btn.innerHTML = originalHtml;
                setBusy(false);
            }
        });
    });

    // Main download: one PDF or ZIP containing all attendee tickets
    downloadBtn.addEventListener('click', async function () {
        if (busy) return;

        const originalHtml = downloadBtn.innerHTML;
        showError(false);
        setBusy(true);

        try {
            if (attendeeCount === 1) {
                downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Generating ticket PDF…</span>';
                const result = await buildPdf(0);
                result.pdf.save(result.filename);
            } else {
                const zip = new JSZip();
                const usedNames = {};

                for (let i = 0; i < attendeeCount; i++) {
                    downloadBtn.innerHTML =
                        '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i>' +
                        '<span>Packing PDF (' + (i + 1) + '/' + attendeeCount + ')…</span>';

                    const result = await buildPdf(i);
                    let filename = result.filename;

                    if (usedNames[filename]) {
                        filename = filename.replace(/\.pdf$/, '_' + (i + 1) + '.pdf');
                    }
                    usedNames[filename] = true;
                    zip.file(filename, result.pdf.output('blob'));
                }

                downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>Compiling ZIP…</span>';
                const content = await zip.generateAsync({ type: 'blob' });
                const objectUrl = URL.createObjectURL(content);
                const link = document.createElement('a');
                link.href = objectUrl;
                link.download = 'Swezon_Tickets_{{ $order->order_number }}.zip';
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
            }
        } catch (err) {
            console.error('Ticket download failed:', err);
            showError(true);
        } finally {
            downloadBtn.innerHTML = originalHtml;
            setBusy(false);
        }
    });
});
</script>
@endpush

@endsection