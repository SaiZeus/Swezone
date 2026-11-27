@extends('layouts.master')

@section('title', 'Race Guide - ' . $event->title)

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    /* =========================================================
       THEME TOKENS - dark purple / pink (same as event + waiver)
       ========================================================= */
    .race-guide-section {
        --bg: #0d0716;
        --bg-2: #150b24;
        --surface: #1b1030;
        --surface-2: #251544;
        --field: #130a22;
        --line: rgba(216, 180, 254, .14);
        --line-strong: rgba(216, 180, 254, .28);
        --text: #f6eeff;
        --muted: #b4a1d3;
        --pink: #ff5fa8;
        --pink-soft: #ff8cc6;
        --purple: #9b5cff;
        --purple-soft: #c4a1ff;
        --ok: #5eead4;
        --grad: linear-gradient(135deg, #9b5cff 0%, #ff5fa8 100%);

        position: relative;
        min-height: 100vh;
        color-scheme: dark;
        font-family: 'DM Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--text);
        background:
            radial-gradient(900px 500px at 8% -5%, rgba(155, 92, 255, .22), transparent 60%),
            radial-gradient(800px 480px at 100% 8%, rgba(255, 95, 168, .14), transparent 60%),
            linear-gradient(180deg, var(--bg) 0%, var(--bg-2) 100%);
    }

    .race-guide-section h3 { font-family: 'Sora', 'DM Sans', sans-serif; color: var(--text); letter-spacing: -.01em; }
    .race-guide-section :focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }

    /* Progress */
    .flow-steps {
        display: flex; align-items: center; gap: 10px;
        margin: 0 0 20px; padding: 0; list-style: none;
        font-size: .82rem; color: var(--muted);
    }

    .flow-steps li { display: flex; align-items: center; gap: 8px; white-space: nowrap; }

    .flow-steps li .dot {
        width: 26px; height: 26px;
        display: grid; place-items: center;
        border-radius: 50%;
        border: 1px solid var(--line-strong);
        font-size: .75rem; font-weight: 700;
    }

    .flow-steps li.done .dot { background: rgba(94, 234, 212, .14); border-color: transparent; color: var(--ok); }
    .flow-steps li.current { color: var(--text); font-weight: 700; }
    .flow-steps li.current .dot { background: var(--grad); border-color: transparent; color: #fff; }
    .flow-steps .bar { flex: 1; height: 1px; min-width: 14px; background: var(--line-strong); }

    /* Card */
    .race-guide-card {
        background: linear-gradient(180deg, rgba(37, 21, 68, .72), rgba(27, 16, 48, .9));
        border: 1px solid var(--line);
        border-radius: 22px !important;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .45);
        padding: 32px;
    }

    .race-guide-header {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 16px;
        margin-bottom: 20px;
    }

    .race-guide-title { display: flex; align-items: center; gap: 14px; min-width: 0; }

    .race-guide-title > i {
        flex: 0 0 50px;
        width: 50px; height: 50px;
        display: grid; place-items: center;
        border-radius: 14px;
        background: rgba(155, 92, 255, .18);
        color: var(--pink-soft);
        font-size: 1.4rem;
    }

    .race-guide-title h3 { margin: 0; font-size: clamp(1.3rem, 2.5vw, 1.7rem); font-weight: 800; text-wrap: balance; }
    .race-guide-title p { margin: 2px 0 0; color: var(--muted) !important; font-size: .9rem; overflow-wrap: anywhere; }

    /* Language tabs */
    .guide-tabs {
        display: inline-flex; gap: 4px;
        padding: 4px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: rgba(19, 10, 34, .72);
    }

    .guide-tabs .btn-tab {
        border: 0;
        background: transparent;
        color: var(--muted);
        font-weight: 700;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: .85rem;
        transition: background .2s ease, color .2s ease;
    }

    .guide-tabs .btn-tab:hover:not(.active) { color: var(--text); background: rgba(155, 92, 255, .14); }

    .guide-tabs .btn-tab.active {
        background: var(--grad);
        color: #fff;
        box-shadow: 0 6px 18px rgba(255, 95, 168, .28);
    }

    /* Viewer */
    .pdf-viewer-wrap {
        width: 100%;
        height: 620px;
        border: 1px solid var(--line-strong);
        border-radius: 16px;
        overflow: hidden;
        background: var(--field);
    }

    .pdf-viewer-wrap iframe { width: 100%; height: 100%; border: 0; background: #fff; }

    .viewer-note {
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px 16px;
        margin: 12px 2px 0;
        color: var(--muted);
        font-size: .82rem;
    }

    .viewer-note a {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 7px 14px;
        border: 1px solid var(--line-strong);
        border-radius: 10px;
        color: var(--text);
        font-weight: 700;
        text-decoration: none;
        transition: border-color .15s ease, background .15s ease;
    }

    .viewer-note a i { color: var(--pink-soft); }
    .viewer-note a:hover { border-color: var(--pink); background: rgba(255, 95, 168, .08); color: var(--text); }

    /* Agreement */
    .accept-checkbox-card {
        margin-top: 24px;
        padding: 18px 20px;
        border: 1px solid var(--line-strong);
        border-radius: 16px;
        background: rgba(155, 92, 255, .1);
        transition: border-color .2s ease, background .2s ease;
    }

    .accept-checkbox-card:has(input:checked) { border-color: var(--pink); background: rgba(255, 95, 168, .1); }

    .accept-checkbox-card .form-check { display: flex; align-items: flex-start; gap: 12px; padding: 0; flex: 1 1 340px; }

    .accept-checkbox-card .form-check-input {
        flex: 0 0 22px;
        width: 22px; height: 22px;
        margin: 2px 0 0;
        float: none;
        border: 1px solid var(--line-strong);
        border-radius: 6px;
        background-color: var(--field);
        cursor: pointer;
    }

    .accept-checkbox-card .form-check-input:checked { background-color: var(--pink); border-color: var(--pink); }
    .accept-checkbox-card .form-check-input:focus { box-shadow: 0 0 0 3px rgba(255, 95, 168, .25); }

    .accept-checkbox-card label { color: var(--text); font-size: .9rem; line-height: 1.5; cursor: pointer; }

    .accept-btn {
        min-height: 50px;
        padding: 10px 26px;
        border: 0;
        border-radius: 14px;
        background: var(--grad) !important;
        box-shadow: 0 10px 30px rgba(255, 95, 168, .3);
        color: #fff !important;
        font-size: .95rem; font-weight: 700;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .accept-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 14px 36px rgba(255, 95, 168, .42); }

    .accept-btn:disabled {
        background: var(--surface-2) !important;
        color: var(--muted) !important;
        box-shadow: none !important;
        opacity: .7;
        cursor: not-allowed;
        transform: none !important;
    }

    @media (max-width: 767.98px) {
        .race-guide-section { padding-top: 24px !important; padding-bottom: 40px !important; }
        .race-guide-card { padding: 20px 16px; border-radius: 18px !important; }
        .pdf-viewer-wrap { height: 460px; }
        .guide-tabs { width: 100%; }
        .guide-tabs .btn-tab { flex: 1; }
        .accept-btn { width: 100%; }
        .flow-steps { font-size: .76rem; gap: 6px; }
        .flow-steps li .label-text { display: none; }
        .flow-steps li.current .label-text { display: inline; }
    }

    @media (prefers-reduced-motion: reduce) {
        .race-guide-section * { transition: none !important; }
    }
</style>

@php
    $hasEn = !empty($event->english_race_guide);
    $hasMm = !empty($event->burmese_race_guide);
    $firstGuideUrl = $hasEn
        ? asset('storage/' . $event->english_race_guide)
        : ($hasMm ? asset('storage/' . $event->burmese_race_guide) : null);
@endphp

<section class="race-guide-section pt-60 pb-60">
    <div class="container" style="max-width: 960px;">

        {{-- PROGRESS --}}
        <ol class="flow-steps" aria-label="Booking progress">
            <li class="done"><span class="dot"><i class="fas fa-check" style="font-size:.65rem"></i></span><span class="label-text">Details</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li class="done"><span class="dot"><i class="fas fa-check" style="font-size:.65rem"></i></span><span class="label-text">Waiver</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li class="current" aria-current="step"><span class="dot">3</span><span class="label-text">Race guide</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li><span class="dot">4</span><span class="label-text">Payment</span></li>
        </ol>

        <div class="race-guide-card">
            <div class="race-guide-header">
                <div class="race-guide-title">
                    <i class="fas fa-book-open"></i>
                    <div>
                        <h3>Official event race guide</h3>
                        <p class="mb-0">{{ $event->title }}</p>
                    </div>
                </div>

                @if($hasEn && $hasMm)
                    <div class="guide-tabs" role="group" aria-label="Guide language">
                        <button type="button" class="btn-tab active" id="tab-en" onclick="switchGuide('en')" aria-pressed="true">
                            <i class="fas fa-globe me-1"></i> English
                        </button>
                        <button type="button" class="btn-tab" id="tab-mm" onclick="switchGuide('mm')" aria-pressed="false">
                            <i class="fas fa-language me-1"></i> Burmese
                        </button>
                    </div>
                @endif
            </div>

            <div class="pdf-viewer-wrap">
                @if($hasEn)
                    <iframe id="pdf-frame-en" title="Race guide (English)" src="{{ asset('storage/' . $event->english_race_guide) }}#toolbar=0&view=FitH"></iframe>
                @endif

                @if($hasMm)
                    <iframe id="pdf-frame-mm" title="Race guide (Burmese)" src="{{ asset('storage/' . $event->burmese_race_guide) }}#toolbar=0&view=FitH" style="{{ $hasEn ? 'display: none;' : '' }}"></iframe>
                @endif
            </div>

            @if($firstGuideUrl)
                <div class="viewer-note">
                    <span>Guide not showing on your phone? Open it in a new tab.</span>
                    <a href="{{ $firstGuideUrl }}" target="_blank" rel="noopener" id="guide-open-link">
                        <i class="fas fa-external-link-alt"></i> Open full guide
                    </a>
                </div>
            @endif

            {{-- FORM DIRECTLY POSTS TO CHECKOUT PROCESS --}}
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="promo_code" value="{{ $promoCode }}">

                {{-- GROUP BUY: keep the chosen deal --}}
                @if(!empty($groupBuyId))
                    <input type="hidden" name="group_buy_id" value="{{ $groupBuyId }}">
                @endif

                @foreach($attendees as $index => $attendee)
                    @foreach($attendee as $key => $value)
                        <input type="hidden" name="attendees[{{ $index }}][{{ $key }}]" value="{{ $value }}">
                    @endforeach
                @endforeach

                <div class="accept-checkbox-card d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" id="check-read-guide" onchange="toggleSubmitBtn()">
                        <label class="form-check-label font-weight-bold" for="check-read-guide">
                            I have read, understood, and agree to follow all instructions in the Official Race Guide.
                        </label>
                    </div>

                    <button type="submit" class="btn accept-btn" id="btn-proceed" disabled>
                        Proceed to payment <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
const guideUrls = {
    en: @json($hasEn ? asset('storage/' . $event->english_race_guide) : null),
    mm: @json($hasMm ? asset('storage/' . $event->burmese_race_guide) : null)
};

function switchGuide(lang) {
    const frameEn = document.getElementById('pdf-frame-en');
    const frameMm = document.getElementById('pdf-frame-mm');
    const tabEn = document.getElementById('tab-en');
    const tabMm = document.getElementById('tab-mm');
    const openLink = document.getElementById('guide-open-link');

    if (lang === 'en') {
        if (frameEn) frameEn.style.display = 'block';
        if (frameMm) frameMm.style.display = 'none';
        if (tabEn) { tabEn.classList.add('active'); tabEn.setAttribute('aria-pressed', 'true'); }
        if (tabMm) { tabMm.classList.remove('active'); tabMm.setAttribute('aria-pressed', 'false'); }
    } else {
        if (frameEn) frameEn.style.display = 'none';
        if (frameMm) frameMm.style.display = 'block';
        if (tabEn) { tabEn.classList.remove('active'); tabEn.setAttribute('aria-pressed', 'false'); }
        if (tabMm) { tabMm.classList.add('active'); tabMm.setAttribute('aria-pressed', 'true'); }
    }

    if (openLink && guideUrls[lang]) {
        openLink.href = guideUrls[lang];
    }
}

function toggleSubmitBtn() {
    const checkbox = document.getElementById('check-read-guide');
    const btn = document.getElementById('btn-proceed');
    if (checkbox && btn) {
        btn.disabled = !checkbox.checked;
    }
}
</script>
@endpush

@endsection