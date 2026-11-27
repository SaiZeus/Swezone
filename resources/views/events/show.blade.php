@extends('layouts.master')

@section('title', $event->title)

@section('content')

@php
    // Group Buy deals supplied by EventController@show.
    $groupBuys = collect($groupBuys ?? []);
    $categoryNames = $event->ticketCategories->pluck('name', 'id');
    $formatMoney = fn ($amount) => rtrim(rtrim(number_format((float) $amount, 2), '0'), '.');
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    /* =========================================================
       THEME TOKENS - dark purple / pink
       ========================================================= */
    .event-details-section {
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
        --danger: #ff6b8b;
        --grad: linear-gradient(135deg, #9b5cff 0%, #ff5fa8 100%);
        --radius: 18px;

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

    .event-details-section .container { max-width: 1140px; }

    .event-details-section h1,
    .event-details-section h2,
    .event-details-section h3,
    .event-details-section h4,
    .event-details-section h5 {
        font-family: 'Sora', 'DM Sans', sans-serif;
        color: var(--text);
        letter-spacing: -.01em;
    }

    .event-details-section a { color: var(--pink-soft); }
    .event-details-section .text-muted { color: var(--muted) !important; }

    .event-details-section :focus-visible {
        outline: 2px solid var(--pink);
        outline-offset: 2px;
    }

    /* Shared surface */
    .panel {
        background: linear-gradient(180deg, rgba(37, 21, 68, .72), rgba(27, 16, 48, .88));
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 24px;
        box-shadow: 0 18px 50px rgba(0, 0, 0, .35);
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 16px;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .panel-title .ico {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: rgba(155, 92, 255, .18);
        color: var(--pink-soft);
        font-size: .9rem;
    }

    .panel-sub { margin: -10px 0 16px; color: var(--muted); font-size: .85rem; }

    /* =========================================================
       HERO
       ========================================================= */
    .event-hero {
        position: relative;
        width: 100%;
        aspect-ratio: 21 / 9;
        min-height: 260px;
        max-height: 480px;
        overflow: hidden;
        border-radius: 24px;
        border: 1px solid var(--line);
        box-shadow: 0 24px 70px rgba(0, 0, 0, .5), 0 0 0 1px rgba(255, 95, 168, .06);
        background: var(--surface);
    }

    .event-hero img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .event-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg, rgba(13, 7, 22, .05) 25%, rgba(13, 7, 22, .92) 100%),
            linear-gradient(120deg, rgba(155, 92, 255, .25), transparent 55%);
    }

    .event-hero-body {
        position: absolute;
        left: 0; right: 0; bottom: 0;
        z-index: 2;
        padding: 28px 32px;
    }

    .event-title {
        margin: 12px 0 0;
        font-size: clamp(1.6rem, 3.6vw, 2.8rem);
        line-height: 1.1;
        font-weight: 800;
        max-width: 18ch;
        text-wrap: balance;
        text-shadow: 0 4px 24px rgba(0, 0, 0, .5);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        background: rgba(13, 7, 22, .65);
        border: 1px solid var(--line-strong);
        backdrop-filter: blur(8px);
        color: var(--text);
    }

    .status-pill::before {
        content: "";
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--muted);
    }

    .status-live { border-color: rgba(255, 95, 168, .6); }
    .status-live::before { background: var(--pink); animation: pulse 1.8s infinite; }
    .status-upcoming::before { background: var(--purple-soft); }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 95, 168, .6); }
        70% { box-shadow: 0 0 0 9px rgba(255, 95, 168, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 95, 168, 0); }
    }

    /* =========================================================
       QUICK FACTS
       ========================================================= */
    .event-facts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px;
        margin-top: 18px;
    }

    .fact {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: rgba(27, 16, 48, .7);
        min-width: 0;
    }

    .fact .ico {
        width: 38px; height: 38px; flex: 0 0 38px;
        display: grid; place-items: center;
        border-radius: 11px;
        background: rgba(255, 95, 168, .14);
        color: var(--pink-soft);
    }

    .fact small { display: block; color: var(--muted); font-size: .72rem; }
    .fact span { display: block; font-weight: 700; font-size: .9rem; overflow-wrap: anywhere; }
    .fact a { text-decoration: none; color: var(--text); }

    /* =========================================================
       DESCRIPTION
       ========================================================= */
    .event-description p {
        margin: 0;
        color: #d9c9f2;
        line-height: 1.75;
        font-size: .95rem;
        max-width: 72ch;
        white-space: pre-line;
    }

    /* =========================================================
       WHAT'S INCLUDED
       ========================================================= */
    .event-item-card {
        height: 100%;
        padding: 10px;
        text-align: center;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: rgba(19, 10, 34, .7);
    }

    .event-item-image-button {
        position: relative;
        display: block;
        width: 100%;
        height: 140px;
        margin: 0 0 10px;
        padding: 0;
        border: 0;
        border-radius: 10px;
        overflow: hidden;
        background: var(--surface-2);
        cursor: zoom-in;
    }

    .event-item-image-button img {
        width: 100%; height: 100%;
        object-fit: cover; display: block;
        transition: transform .3s ease;
    }

    .event-item-image-button:hover img { transform: scale(1.06); }

    .event-item-image-button::after {
        content: "\f00e";
        font-family: "Font Awesome 5 Free";
        font-weight: 900;
        position: absolute; right: 8px; bottom: 8px;
        width: 28px; height: 28px;
        display: grid; place-items: center;
        border-radius: 50%;
        background: var(--grad);
        color: #fff;
        font-size: .7rem;
        opacity: 0;
        transition: opacity .2s ease;
    }

    .event-item-image-button:hover::after,
    .event-item-image-button:focus-visible::after { opacity: 1; }

    .event-item-placeholder {
        height: 140px;
        margin-bottom: 10px;
        display: grid; place-items: center;
        border-radius: 10px;
        background: var(--surface-2);
        color: var(--purple-soft);
        font-size: 1.4rem;
    }

    .event-item-card h6 {
        margin: 0;
        font-size: .85rem;
        line-height: 1.4;
        font-weight: 700;
        color: var(--text) !important;
    }

    /* =========================================================
       MAP
       ========================================================= */
    #event-details-map {
        width: 100%;
        height: 340px;
        border: 1px solid var(--line);
        border-radius: 14px;
        overflow: hidden;
        background: var(--field);
    }

    /* Darken OSM tiles to match the theme */
    #event-details-map .leaflet-tile-pane {
        filter: invert(1) hue-rotate(255deg) brightness(.9) contrast(.95) saturate(.8);
    }

    .event-map-address {
        display: flex; align-items: center; gap: 10px;
        margin-top: 12px; padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: rgba(19, 10, 34, .7);
        color: #d9c9f2;
        font-size: .85rem;
    }

    .event-map-address i { color: var(--pink); }

    .leaflet-container { font-family: inherit; z-index: 1; }
    .leaflet-popup-content-wrapper { border-radius: 12px; background: var(--surface); color: var(--text); }
    .leaflet-popup-tip { background: var(--surface); }
    .leaflet-popup-content { margin: 12px 14px; font-size: .85rem; font-weight: 700; }

    /* =========================================================
       BOOKING ASIDE (sticky on desktop)
       ========================================================= */
    @media (min-width: 992px) {
        .booking-aside { position: sticky; top: 90px; }
    }

    .ticket-head {
        display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;
        margin-bottom: 16px;
    }

    .ticket-head h3 { margin: 0; font-size: 1.2rem; font-weight: 800; }
    .ticket-head p { margin: 4px 0 0; color: var(--muted); font-size: .82rem; }

    .ticket-tag {
        flex-shrink: 0;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 700;
        color: #fff;
        background: var(--grad);
    }

    .ticket-list { display: grid; gap: 10px; }

    .ticket-row {
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding: 14px 16px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: rgba(19, 10, 34, .72);
        transition: border-color .2s ease, background .2s ease;
    }

    .ticket-row.has-qty { border-color: var(--pink); background: rgba(255, 95, 168, .07); }
    .ticket-row.is-soldout { opacity: .55; }
    .ticket-category-locked { opacity: .4; }

    .ticket-info { min-width: 0; }
    .ticket-info strong { display: block; font-size: .98rem; font-weight: 700; color: var(--text); overflow-wrap: anywhere; }
    .ticket-price { display: block; margin-top: 2px; color: var(--pink-soft); font-weight: 700; font-size: .9rem; }

    .ticket-badge {
        display: inline-block;
        margin-top: 6px;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 700;
    }

    .ticket-badge.left { background: rgba(94, 234, 212, .12); color: var(--ok); }
    .ticket-badge.out { background: rgba(255, 107, 139, .14); color: var(--danger); }

    .stepper { display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0; }

    .stepper .btn-minus,
    .stepper .btn-plus {
        width: 40px; height: 40px;
        padding: 0;
        display: inline-grid; place-items: center;
        border-radius: 12px;
        border: 1px solid var(--line-strong);
        background: var(--surface-2);
        color: var(--text);
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1;
        transition: background .15s ease, border-color .15s ease, transform .1s ease;
    }

    .stepper .btn-plus { background: var(--grad); border-color: transparent; color: #fff; }
    .stepper .btn-minus:hover:not(:disabled) { border-color: var(--pink); }
    .stepper .btn-plus:hover:not(:disabled) { filter: brightness(1.1); }
    .stepper .btn-minus:active:not(:disabled),
    .stepper .btn-plus:active:not(:disabled) { transform: scale(.94); }
    .stepper .btn-minus:disabled,
    .stepper .btn-plus:disabled { opacity: .35; cursor: not-allowed; }

    .stepper .ticket-qty {
        width: 44px !important; height: 40px !important;
        min-height: 40px !important;
        padding: 0 !important;
        text-align: center;
        border: 0 !important;
        background: transparent !important;
        color: var(--text) !important;
        font-weight: 800;
        font-size: 1.05rem;
        box-shadow: none !important;
        -moz-appearance: textfield;
    }

    .stepper .ticket-qty::-webkit-outer-spin-button,
    .stepper .ticket-qty::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

    /* =========================================================
       GROUP BUY
       ========================================================= */
    .group-buy-panel {
        margin-top: 16px;
        padding: 18px;
        border: 1px dashed var(--line-strong);
        border-radius: 16px;
        background: rgba(155, 92, 255, .08);
    }

    .group-buy-panel h4 { margin: 0 0 4px; font-size: 1rem; font-weight: 700; }
    .group-buy-panel h4 i { color: var(--pink-soft); }
    .group-buy-panel .group-buy-help { margin: 0 0 14px; color: var(--muted); font-size: .82rem; }
    .group-buy-list { display: grid; gap: 10px; }

    .group-buy-deal {
        display: flex; flex-direction: column; gap: 4px; width: 100%;
        padding: 14px; text-align: left;
        border: 1px solid var(--line-strong);
        border-radius: 12px;
        background: rgba(19, 10, 34, .8);
        color: var(--text);
        cursor: pointer;
        transition: border-color .18s ease, background .18s ease;
    }

    .group-buy-deal:hover:not(:disabled) { border-color: var(--purple-soft); }
    .group-buy-deal.active { border-color: var(--pink); background: rgba(255, 95, 168, .1); }
    .group-buy-deal:disabled { opacity: .45; cursor: not-allowed; }
    .group-buy-deal strong { color: var(--text); font-size: .92rem; }
    .group-buy-deal .deal-save { color: var(--pink-soft); font-weight: 800; font-size: .88rem; }
    .group-buy-deal small { color: var(--muted); font-size: .76rem; }

    .group-buy-deal .deal-state {
        align-self: flex-start; margin-top: 4px;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(155, 92, 255, .22);
        color: var(--purple-soft);
        font-size: .7rem; font-weight: 700;
    }

    .group-buy-deal.active .deal-state { background: var(--grad); color: #fff; }

    .group-buy-status { margin: 12px 0 0; color: var(--purple-soft); font-size: .84rem; font-weight: 700; }
    .group-buy-status.ready { color: var(--ok); }

    .group-buy-clear {
        margin-top: 10px; padding: 7px 14px;
        border: 1px solid var(--line-strong);
        border-radius: 10px;
        background: transparent;
        color: var(--muted);
        font-size: .78rem; font-weight: 700;
    }

    .group-buy-clear:hover { color: var(--text); border-color: var(--pink); }

    /* =========================================================
       ALERTS
       ========================================================= */
    .state-card {
        text-align: center;
        padding: 28px 22px;
        border-radius: var(--radius);
        border: 1px solid var(--line);
        background: linear-gradient(180deg, rgba(37, 21, 68, .72), rgba(27, 16, 48, .88));
    }

    .state-card .ico {
        width: 52px; height: 52px; margin: 0 auto 12px;
        display: grid; place-items: center;
        border-radius: 16px;
        background: rgba(155, 92, 255, .18);
        color: var(--pink-soft);
        font-size: 1.2rem;
    }

    .state-card h4 { margin: 0 0 6px; font-size: 1.1rem; font-weight: 800; }
    .state-card p { margin: 0; color: var(--muted); font-size: .88rem; }
    .state-card.is-danger .ico { background: rgba(255, 107, 139, .15); color: var(--danger); }

    /* =========================================================
       ATTENDEE FORM
       ========================================================= */
    .attendee-panel h3.form-heading { margin: 0 0 4px; font-size: 1.3rem; font-weight: 800; }
    .attendee-panel .form-sub { margin: 0 0 20px; color: var(--muted); font-size: .88rem; }

    .attendee-card {
        position: relative;
        margin-bottom: 18px;
        padding: 22px 22px 14px !important;
        border: 1px solid var(--line) !important;
        border-radius: 16px !important;
        background: rgba(19, 10, 34, .72) !important;
        color: var(--text);
        overflow: hidden;
    }

    .attendee-card::before {
        content: "";
        position: absolute; top: 0; left: 0;
        width: 4px; height: 100%;
        background: var(--grad);
    }

    .attendee-card h5 {
        display: flex; align-items: center; gap: 10px;
        margin: 0 0 18px !important;
        font-size: 1rem; font-weight: 700;
        color: var(--text) !important;
    }

    .attendee-card h5::before {
        content: "\2713";
        display: inline-grid; place-items: center;
        width: 26px; height: 26px; flex: 0 0 26px;
        border-radius: 50%;
        background: var(--grad);
        color: #fff;
        font-size: .75rem; font-weight: 900;
    }

    .attendee-section { margin-bottom: 18px; }

    .attendee-section-title {
        display: flex; align-items: center; gap: 10px;
        margin: 0 0 12px; padding: 9px 12px;
        border-radius: 12px;
        background: rgba(155, 92, 255, .1);
        border: 1px solid var(--line);
        color: var(--text);
        font-size: .88rem; font-weight: 700;
    }

    .attendee-section-title i {
        width: 28px; height: 28px;
        display: inline-grid; place-items: center;
        border-radius: 8px;
        background: rgba(255, 95, 168, .14);
        color: var(--pink-soft);
        font-size: .8rem;
    }

    .attendee-card .form-label,
    .checkout-summary .form-label {
        margin-bottom: 6px;
        color: var(--muted);
        font-size: .8rem; font-weight: 500;
    }

    .required-star { color: var(--pink); font-weight: 900; }

    .attendee-card .form-control:not(textarea),
    .attendee-card .form-select,
    .checkout-summary .form-control:not(textarea) {
        height: 46px !important; min-height: 46px !important; max-height: 46px !important;
        padding: 8px 14px !important;
        border: 1px solid var(--line-strong);
        border-radius: 11px;
        background-color: var(--field);
        color: var(--text);
        font-size: .92rem;
        box-shadow: none;
    }

    .attendee-card textarea.form-control {
        height: 84px !important; min-height: 84px !important; max-height: 140px !important;
        padding: 10px 14px !important;
        resize: vertical;
        border: 1px solid var(--line-strong);
        border-radius: 11px;
        background-color: var(--field);
        color: var(--text);
    }

    .attendee-card .form-control::placeholder,
    .attendee-card textarea::placeholder { color: rgba(180, 161, 211, .55); }

    .attendee-card .form-control:focus,
    .attendee-card .form-select:focus,
    .checkout-summary .form-control:focus {
        border-color: var(--pink);
        background-color: var(--field);
        color: var(--text);
        box-shadow: 0 0 0 3px rgba(255, 95, 168, .2);
        outline: none;
    }

    .attendee-card .form-select option { background: var(--surface); color: var(--text); }

    .attendee-card .form-select:not([multiple]),
    .checkout-summary .form-select:not([multiple]) {
        background-image:
            linear-gradient(45deg, transparent 50%, var(--pink-soft) 50%),
            linear-gradient(135deg, var(--pink-soft) 50%, transparent 50%);
        background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%;
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        padding-right: 34px !important;
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
    }

    .attendee-card input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(.8) sepia(1) saturate(4) hue-rotate(270deg); cursor: pointer; }

    /* Promo (hidden by default, kept for logic) */
    .promo-input-wrap {
        display: flex; align-items: center;
        height: 46px;
        border: 1px solid var(--line-strong);
        border-radius: 11px;
        overflow: hidden;
        background: var(--field);
    }

    .promo-input-wrap .form-control { border: 0 !important; box-shadow: none !important; }

    .btn-apply-promo {
        height: 46px !important;
        padding: 0 16px !important;
        border: 0 !important;
        background: var(--grad) !important;
        color: #fff !important;
        font-size: .8rem !important; font-weight: 700 !important;
        white-space: nowrap;
    }

    /* =========================================================
       CHECKOUT SUMMARY
       ========================================================= */
    .checkout-summary {
        margin-top: 20px !important;
        padding: 20px 24px !important;
        border: 1px solid var(--line-strong) !important;
        border-radius: 16px !important;
        background: linear-gradient(135deg, rgba(155, 92, 255, .16), rgba(255, 95, 168, .1)) !important;
        color: var(--text);
    }

    .summary-line {
        display: flex; justify-content: space-between; align-items: center; gap: 12px;
        margin-bottom: 8px;
        color: var(--muted);
        font-size: .92rem;
    }

    .summary-line .text-muted { color: var(--muted) !important; }
    .summary-line .fw-bold { color: var(--text); }
    .summary-line.text-success { color: var(--ok) !important; }

    .summary-line.total-line {
        margin-top: 12px; padding-top: 14px;
        border-top: 1px dashed var(--line-strong);
        color: var(--text);
    }

    .summary-line .h4, .summary-line .h6 { color: var(--text) !important; }
    .summary-line .h4 { font-family: 'Sora', sans-serif; font-weight: 800; }

    .payment-btn {
        min-height: 52px;
        border: 0;
        border-radius: 14px;
        background: var(--grad) !important;
        box-shadow: 0 10px 30px rgba(255, 95, 168, .3);
        font-size: 1rem; font-weight: 700;
        color: #fff !important;
        transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
    }

    .payment-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 14px 36px rgba(255, 95, 168, .42); }
    .payment-btn:disabled { opacity: .45; cursor: not-allowed; }

    /* =========================================================
       FLOATING CART BAR
       ========================================================= */
    .cart-bar {
        position: fixed;
        left: 12px; right: 12px;
        bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        z-index: 1040;
        display: none;
        align-items: center; justify-content: space-between; gap: 14px;
        max-width: 640px;
        margin: 0 auto;
        padding: 12px 14px 12px 18px;
        border: 1px solid var(--line-strong);
        border-radius: 18px;
        background: rgba(21, 11, 36, .92);
        backdrop-filter: blur(14px);
        box-shadow: 0 18px 50px rgba(0, 0, 0, .55);
        color: var(--text);
    }

    .cart-bar.show { display: flex; animation: barIn .25s ease; }
    @keyframes barIn { from { transform: translateY(16px); opacity: 0; } to { transform: none; opacity: 1; } }

    .cart-bar small { display: block; color: var(--muted); font-size: .75rem; }
    .cart-bar strong { font-family: 'Sora', sans-serif; font-size: 1.05rem; }

    .cart-bar button {
        padding: 11px 20px;
        border: 0;
        border-radius: 12px;
        background: var(--grad);
        color: #fff;
        font-weight: 700; font-size: .9rem;
        white-space: nowrap;
    }

    /* =========================================================
       IMAGE POPUP
       ========================================================= */
    .event-image-modal {
        position: fixed; inset: 0; z-index: 99999;
        display: none; align-items: center; justify-content: center;
        padding: 25px;
        background: rgba(8, 3, 15, .92);
        backdrop-filter: blur(6px);
    }

    .event-image-modal.active { display: flex; }

    .event-image-modal-content {
        position: relative;
        max-width: min(950px, 95vw); max-height: 92vh;
        display: flex; flex-direction: column; align-items: center;
    }

    .event-image-modal img {
        display: block;
        max-width: 100%; max-height: 82vh;
        width: auto; height: auto;
        object-fit: contain;
        border-radius: 14px;
        border: 1px solid var(--line-strong);
        box-shadow: 0 20px 70px rgba(0, 0, 0, .6);
        background: var(--surface);
    }

    .event-image-modal-title { margin-top: 12px; color: var(--text); font-size: .95rem; font-weight: 700; text-align: center; }

    .event-image-modal-close {
        position: absolute; top: -14px; right: -14px; z-index: 2;
        width: 38px; height: 38px;
        display: grid; place-items: center;
        border: 0; border-radius: 50%;
        background: var(--grad);
        color: #fff;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .4);
    }

    /* =========================================================
       RESPONSIVE
       ========================================================= */
    @media (max-width: 767.98px) {
        .event-details-section { padding-top: 20px !important; padding-bottom: 110px !important; }
        .event-hero { aspect-ratio: 4 / 3; min-height: 230px; border-radius: 18px; }
        .event-hero-body { padding: 18px; }
        .panel, .attendee-panel { padding: 16px; border-radius: 16px; }
        #event-details-map { height: 250px; }
        .event-item-image-button, .event-item-placeholder { height: 115px; }
        .attendee-card { padding: 16px 16px 8px !important; }
        .checkout-summary { padding: 16px !important; }
        .ticket-row { padding: 12px; }
        .event-image-modal { padding: 15px; }
        .event-image-modal-close { top: -8px; right: -8px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .event-details-section *, .cart-bar { animation: none !important; transition: none !important; }
    }
</style>

{{-- Leaflet CSS --}}
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    crossorigin=""
>

<section class="event-details-section pt-60 pb-60">

    <div class="container">

        {{-- =========================================================
             HERO
             ========================================================= --}}
        <header class="event-hero">
            <img
                src="{{ $event->image ? asset('storage/' . $event->image) : asset('assets/img/about/img06.jpg') }}"
                alt="{{ $event->title }}"
            >

            <div class="event-hero-body">
                <span class="status-pill status-{{ $event->status }}">
                    {{ ucfirst($event->status) }}
                </span>

                <h1 class="event-title">{{ $event->title }}</h1>
            </div>
        </header>


        {{-- QUICK FACTS --}}
        <div class="event-facts">

            <div class="fact">
                <div class="ico"><i class="far fa-calendar-alt"></i></div>
                <div>
                    <small>Date &amp; time</small>
                    <span>{{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y - h:i A') }}</span>
                </div>
            </div>

            <div class="fact">
                <div class="ico"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <small>Location</small>
                    <span>{{ $event->location }}</span>
                </div>
            </div>

            @if($event->creator_name)
                <div class="fact">
                    <div class="ico"><i class="far fa-user-circle"></i></div>
                    <div>
                        <small>Organized by</small>
                        <span>{{ $event->creator_name }}</span>
                    </div>
                </div>
            @endif

            @if($event->creator_phone)
                <div class="fact">
                    <div class="ico"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <small>Contact</small>
                        <span>{{ $event->creator_phone }}</span>
                    </div>
                </div>
            @endif

            @if($event->creator_email)
                <div class="fact">
                    <div class="ico"><i class="far fa-envelope"></i></div>
                    <div>
                        <small>Email</small>
                        <span>
                            <a href="mailto:{{ $event->creator_email }}">{{ $event->creator_email }}</a>
                        </span>
                    </div>
                </div>
            @endif

        </div>


        <div class="row g-4 mt-1">

            {{-- =====================================================
                 LEFT: DESCRIPTION / INCLUDED / MAP
                 ===================================================== --}}
            <div class="col-lg-7">

                <div class="panel event-description">
                    <h4 class="panel-title">
                        <span class="ico"><i class="fas fa-align-left"></i></span>
                        About this event
                    </h4>

                    <p>{{ $event->description }}</p>
                </div>


                @if($event->items && $event->items->count() > 0)

                    <div class="panel mt-4">

                        <h3 class="panel-title">
                            <span class="ico"><i class="fas fa-gift"></i></span>
                            What's included with your entry
                        </h3>

                        <div class="row g-3">

                            @foreach($event->items as $item)

                                <div class="col-6 col-md-4">

                                    <div class="event-item-card">

                                        @if($item->image)

                                            <button
                                                type="button"
                                                class="event-item-image-button"
                                                data-image="{{ asset('storage/' . $item->image) }}"
                                                data-title="{{ $item->title ?? 'Event Perk' }}"
                                                aria-label="View {{ $item->title ?? 'Event Perk' }}"
                                            >
                                                <img
                                                    src="{{ asset('storage/' . $item->image) }}"
                                                    alt="{{ $item->title ?? 'Event Perk' }}"
                                                    loading="lazy"
                                                >
                                            </button>

                                        @else

                                            <div class="event-item-placeholder">
                                                <i class="fas fa-box"></i>
                                            </div>

                                        @endif

                                        <h6>{{ $item->title ?? 'Event Perk' }}</h6>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif


                @if($event->latitude && $event->longitude)

                    <div class="panel mt-4 event-map-panel">

                        <h3 class="panel-title">
                            <span class="ico"><i class="fas fa-location-dot"></i></span>
                            Event location
                        </h3>

                        <div id="event-details-map"></div>

                        <div class="event-map-address">
                            <i class="fas fa-location-dot"></i>
                            <span>{{ $event->location }}</span>
                        </div>

                    </div>

                @endif

            </div>


            {{-- =====================================================
                 RIGHT: BOOKING (sticky on desktop)
                 ===================================================== --}}
            <div class="col-lg-5">

                <aside class="booking-aside" id="tickets">

                    @if($event->status === 'live')

                        @if(($isEventSoldOut ?? false))

                            <div class="state-card is-danger">
                                <div class="ico"><i class="fas fa-exclamation-circle"></i></div>
                                <h4>Event sold out</h4>
                                <p>
                                    This event has reached its maximum capacity.
                                    Ticket registration is closed.
                                </p>
                            </div>

                        @else

                            <div class="panel ticket-panel">

                                <div class="ticket-head">
                                    <div>
                                        <h3>Select your tickets</h3>
                                        <p>Tap + to choose how many you need.</p>
                                    </div>

                                    <span class="ticket-tag">Instant booking</span>
                                </div>

                                <div class="ticket-list">

                                    @foreach($event->ticketCategories as $category)

                                        @php
                                            $categoryRemaining = $category->capacity !== null
                                                ? max(0, $category->capacity - $category->tickets_sold)
                                                : null;

                                            $eventRemainingForCategory = $overallTicketsRemaining !== null
                                                ? $overallTicketsRemaining
                                                : null;

                                            if ($categoryRemaining !== null && $eventRemainingForCategory !== null) {
                                                $categoryMax = min($categoryRemaining, $eventRemainingForCategory);
                                            } elseif ($categoryRemaining !== null) {
                                                $categoryMax = $categoryRemaining;
                                            } elseif ($eventRemainingForCategory !== null) {
                                                $categoryMax = $eventRemainingForCategory;
                                            } else {
                                                $categoryMax = 999;
                                            }

                                            $isCategorySoldOut = $categoryMax <= 0;
                                        @endphp

                                        <div class="ticket-row {{ $isCategorySoldOut ? 'is-soldout' : '' }}">

                                            <div class="ticket-info">

                                                <strong>{{ $category->name }}</strong>

                                                <span class="ticket-price">
                                                    {{ number_format($category->local_price) }} MMK
                                                </span>

                                                @if($isCategorySoldOut)
                                                    <span class="ticket-badge out">Sold out</span>
                                                @elseif($categoryRemaining !== null)
                                                    <span class="ticket-badge left">{{ $categoryRemaining }} left</span>
                                                @endif

                                            </div>

                                            <div class="stepper">

                                                <button
                                                    class="btn btn-minus"
                                                    type="button"
                                                    data-id="{{ $category->id }}"
                                                    aria-label="Remove one {{ $category->name }} ticket"
                                                >
                                                    &minus;
                                                </button>

                                                <input
                                                    type="number"
                                                    class="form-control text-center ticket-qty"
                                                    id="qty-{{ $category->id }}"
                                                    data-id="{{ $category->id }}"
                                                    data-name="{{ $category->name }}"
                                                    data-local-price="{{ $category->local_price }}"
                                                    data-foreign-price="{{ $category->foreign_price ?? '' }}"
                                                    data-max="{{ $categoryMax }}"
                                                    data-event-max="{{ $overallTicketsRemaining !== null ? $overallTicketsRemaining : 999 }}"
                                                    value="0"
                                                    min="0"
                                                    readonly
                                                    aria-label="{{ $category->name }} quantity"
                                                >

                                                <button
                                                    class="btn btn-plus"
                                                    type="button"
                                                    data-id="{{ $category->id }}"
                                                    aria-label="Add one {{ $category->name }} ticket"
                                                    @if($isCategorySoldOut) disabled @endif
                                                >
                                                    +
                                                </button>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>


                            {{-- GROUP BUY: optional fixed-discount deals --}}
                            @if($groupBuys->isNotEmpty())
                                <div class="group-buy-panel" id="group-buy-panel">
                                    <h4><i class="fas fa-users me-2"></i>Buying as a group?</h4>
                                    <p class="group-buy-help">Choose a group deal to save. You can also skip this and buy regular tickets.</p>
                                    <div class="group-buy-list">
                                        @foreach($groupBuys as $deal)
                                            @php
                                                $dealQty = (int) $deal['quantity'];
                                                $dealName = filled($deal['name']) ? $deal['name'] : $dealQty . '-ticket group';
                                                if (($deal['ticket_scope'] ?? '') === 'selected_categories') {
                                                    $scopeNames = collect($deal['allowed_ticket_category_ids'] ?? [])->map(fn ($id) => $categoryNames[$id] ?? null)->filter()->implode(', ');
                                                    $scopeText = 'Mix of: ' . $scopeNames;
                                                } else {
                                                    $scopeText = 'All the same ticket type';
                                                }
                                            @endphp
                                            <button type="button" class="group-buy-deal" data-deal-id="{{ $deal['id'] }}" aria-pressed="false">
                                                <strong>{{ $dealName }}</strong>
                                                <span class="deal-save">Save {{ $formatMoney($deal['discount_amount']) }} MMK</span>
                                                <small>Buy {{ $dealQty }} tickets &middot; {{ $scopeText }}</small>
                                                <span class="deal-state">Select</span>
                                            </button>
                                        @endforeach
                                    </div>
                                    <p class="group-buy-status" id="group-buy-status" role="status" aria-live="polite" hidden></p>
                                    <button type="button" class="group-buy-clear" id="group-buy-clear" hidden>Remove group deal</button>
                                </div>
                            @endif

                        @endif

                    @elseif($event->status === 'upcoming')

                        <div class="state-card">
                            <div class="ico"><i class="fas fa-clock"></i></div>
                            <h4>Registration opening soon</h4>
                            <p>
                                Ticket registration for this event isn't open yet.
                                Please check back once the event is live.
                            </p>
                        </div>

                    @else

                        <div class="state-card">
                            <div class="ico"><i class="fas fa-flag-checkered"></i></div>
                            <h4>Event concluded</h4>
                            <p>
                                This event has already ended.
                                Ticket registration is closed.
                            </p>
                        </div>

                    @endif

                </aside>

            </div>

        </div>


        {{-- =========================================================
             CHECKOUT / ATTENDEE SECTION
             ========================================================= --}}
        @if($event->status === 'live' && !($isEventSoldOut ?? false))

            <div
                class="row mt-4"
                id="checkout-section"
                style="display: none;"
            >

                <div class="col-lg-12">

                    <div class="panel attendee-panel">

                        <form
                            action="{{ route('events.waiver', $event) }}"
                            method="POST"
                            id="checkout-form"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="event_id"
                                id="event_id"
                                value="{{ $event->id }}"
                            >

                            <input type="hidden" name="group_buy_id" id="group_buy_id" value="" disabled>

                            <h3 class="form-heading">Participant details</h3>
                            <p class="form-sub">Fill in one card per ticket. Fields marked <span class="required-star">*</span> are required.</p>

                            <div id="attendee-forms-container"></div>


                            <div class="card checkout-summary">

                                <div class="row align-items-center g-3">

                                    <div class="col-md-6"></div>

                                    <div class="col-md-6 text-md-end">

                                        <div class="summary-line">
                                            <span class="text-muted">Subtotal</span>
                                            <span class="fw-bold">
                                                <span id="subtotal-amount">0</span> MMK
                                            </span>
                                        </div>

                                        <div
                                            class="summary-line text-success"
                                            id="discount-row"
                                            style="display: none;"
                                        >
                                            <span id="discount-label">Total Discount:</span>
                                            <span class="fw-bold">
                                                - <span id="discount-amount">0</span> MMK
                                            </span>
                                        </div>

                                        <div class="summary-line total-line">
                                            <span class="h6 font-weight-bold mb-0">Total amount</span>

                                            <span class="h4 font-weight-bold mb-0">
                                                <span id="grand-total">0</span> MMK
                                            </span>
                                        </div>

                                        <button
                                            type="submit"
                                            class="btn btn-primary payment-btn w-100 mt-2"
                                        >
                                            Continue to waiver
                                            <i class="fas fa-arrow-right ms-1"></i>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>


            {{-- FLOATING CART BAR --}}
            <div class="cart-bar" id="cart-bar" role="status" aria-live="polite">
                <div>
                    <small id="cart-bar-count">0 tickets</small>
                    <strong><span id="cart-bar-total">0</span> MMK</strong>
                </div>

                <button type="button" id="cart-bar-btn">Fill in details</button>
            </div>

        @endif


        {{-- =========================================================
             EVENT ITEM IMAGE POPUP
             ========================================================= --}}
        <div
            id="event-image-modal"
            class="event-image-modal"
            aria-hidden="true"
        >

            <div class="event-image-modal-content">

                <button
                    type="button"
                    class="event-image-modal-close"
                    id="event-image-modal-close"
                    aria-label="Close image"
                >
                    <i class="fas fa-times"></i>
                </button>

                <img id="event-modal-image" src="" alt="">

                <div id="event-modal-title" class="event-image-modal-title"></div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     LEAFLET JS
     ========================================================= --}}

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    crossorigin=""
></script>


@push('scripts')

<script>

const districtOptions = {
  "1": ["၀မန","ကပတ","ကမတ","ခပန","ခလဖ","ဆဒန","ဆပရ","ဆဘန","တဆလ","တနန","ဒဖယ","နမန","ပတအ","ပနဒ","ပဝန","ဖကန","ဗမန","မကတ","မကန","မခဘ","မစန","မညန","မမန","မလန","ရှကန","ရှဗယ","လဂျန","ဟပန","အဂျယ"],
  "2": ["ဒမဆ","ဖဆန","ဖရဆ","ဘလခ","မစန","ရတန","ရသန","လကန"],
  "3": ["ကကရ","ကဆက","ကဒတ","ကဒန","ကမမ","စကလ","ပကန","ဖပန","ဘဂလ","ဘသဆ","ဘအန","မဝတ","ရသန","လဘန","လသန","ဝလမ","သတက","သတန"],
  "4": ["ကခန","ကပလ","ဆမန","တဇန","တတန","ထတလ","ပလဝ","ဖလန","မတန","မတပ","ရခဒ","ရဇန","ဟခန"],
  "5": ["ကနန","ကဘလ","ကမန","ကလတ","ကလထ","ကလန","ကလဝ","ကသန","ခတန","ခပန","ခဥတ","ခဥန","ငဇန","စကန","ဆလက","တဆန","တမန","ထခန","ဒပယ","နယန","ပလန","ပလဘ","ဖပန","ဗမန","ဘတလ","မကန","မမတ","မမန","မရန","မလန","ယမပ","ရဘန","ရဥန","လရန","လဟန","ဝလန","ဝသန","ဟမလ","အတန","အရတ"],
  "6": ["ကစန","ကရရ","ကလအ","ကသန","ခမန","တသရ","ထဝန","ပလတ","ပလန","ဘပန","မတန","မမန","ရဖြန","လလန","သရခ"],
  "7": ["ကကန","ကတခ","ကပက","ကဝန","ဇကန","ညလပ","တငန","ထတပ","ဒဥန","နတလ","ပခတ","ပခန","ပတဆ","ပတတ","ပတန","ပနက","ပမန","ဖမန","မညန","မလန","ရကန","ရတန","ရတရှ","လပတ","ဝမန","သကန","သဆန","သနပ","သဝတ","အတန","အဖန"],
  "8": ["ကထန","ကမန","ခမန","ဂဂန","ငဖန","စတရ","စလန","ဆပဝ","ဆဖန","ဆမန","တတက","ထလန","နမန","ပခက","ပဖြန","ပမန","မကန","မတန","မထန","မဘန","မမန","မလန","မသန","ရစက","ရနခ","သရန","အလန"],
  "9": ["ကဆန","ကပတ","ခမစ","ခအစ","ငဇန","ငသရ","စကတ","စကန","ဇဗသ","ဇယသ","ညဥန","တကတ","တကန","တတဥ","တသန","ဒခသ","နထက","ပကခ","ပဗသ","ပဘန","ပမန","ပသက","ပဥလ","မကန","မခန","မတရ","မထလ","မမန","မရတ","မရမ","မနမ","မနတ","မလန","မသန","မဟမ","ရမသ","လဝန","ဝတန","သစန","သပက","အမစ","အမရ","ဥတသ"],
  "10": ["ကထန","ကမရ","ခဆန","ခဇန","ပမန","ဘလန","မဒန","မလမ","ရမန","လမန","သထန","သဖြရ"],
  "11": ["ကတန","ကတလ","ကဖန","ဂမန","စတန","တကန","တပဝ","ပဏတ","ပတန","ဘသတ","မတန","မပတ","မပန","မအတ","မအန","မဥန","ရဗန","ရသတ","သတန","အမန"],
  "12": ["ကကက","ကခက","ကတတ","ကတန","ကမတ","ကမန","ကမရ","ခရန","စခန","ဆကခ","ဆကန","တကန","တတထ","တတန","တမန","ထတပ","ဒဂဆ","ဒဂတ","ဒဂန","ဒဂမ","ဒဂရ","ဒပန","ဒလန","ပဇတ","ပဘတ","ဗတထ","ဗဟန","မဂတ","မဂဒ","မဘန","မရက","ရကန","ရပသ","လကန","လမတ","လမန","လသန","လသယ","သကတ","သခန","သဃက","သလန","အစန","အလန","ဥကတ","ဥကန","ဥကမ"],
  "13": ["ကခန","ကတတ","ကတန","ကတလ","ကမဆ","ကမန","ကရန","ကလတ","ကလဒ","ကလန","ကလဖ","ကသန","ကဟန","ခမန","ခရဟ","ခလန","ဆဆန","ဆဖန","ညရန","တကန","တခလ","တမည","တယန","တလန","နကန","နခတ","နခန","နခန","နခဝ","နဆန","နတန","နတယ","နဖန","နဖန","နမတ","နဝန","ပခန","ပဆန","ပတယ","ပပက","ပယန","ပလတ","ပလန","ပဝန","ဖခန","မကန","မကန","မခန","မငန","မဆတ","မဆန","မတတ","မတန","မတန","မနန","မပန","မပန","မဖန","မဖန","မဗတ","မဘန","မမဆ","မမတ","မမတ","မမန","မမန","မယန","မယန","မရတ","မရန","မလန","မဟရ","ယလန","ရငန","ရစန","ရဖန","လကတ","လခတ","လခန","လရန","လလန","လဟန","သနန","သပန","ဟတန","ဟပတ","ဟပန","အခန","အတန"],
  "14": ["ကကထ","ကကန","ကခန","ကပန","ကလန","ငဆန","ငပတ","ငရက","ငသခ","ငသယ","ဇလန","ညတန","ဒဒရ","ဒနဖြ","ပစလ","ပတန","ပသန","ဖပန","ဘကလ","မမက","မမန","မအန","မအပ","ရကန","ရသယ","လပတ","လမန","ဝခမ","သပန","ဟကကျ","ဟသတ","အဂပ","အမတ","အမန"]
};

const countriesList = [
    "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Ivory Coast", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russian Federation", "Rwanda", "St Kitts & Nevis", "St Lucia", "Saint Vincent & the Grenadines", "Samoa", "San Marino", "Sao Tome & Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Sudan", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad & Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Vatican City", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
];

const enabledFields = {!! \Illuminate\Support\Js::from($event->enabled_fields ?? [
    'viber',
    'father_name',
    'blood_type',
    'tshirt_size',
    'has_medical_condition',
    'itra',
    'experience',
    'address'
]) !!};

const eventTshirtSizes = {!! \Illuminate\Support\Js::from($event->tshirt_sizes ?? ['S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL']) !!};

const enableBibNumber = {!! \Illuminate\Support\Js::from((bool) ($event->enable_bib_number ?? true)) !!};


/*
=========================================================
EVENT LOCATION MAP
=========================================================
*/

document.addEventListener('DOMContentLoaded', function () {

    const mapElement = document.getElementById('event-details-map');

    if (
        mapElement &&
        typeof L !== 'undefined' &&
        @json($event->latitude) !== null &&
        @json($event->longitude) !== null
    ) {

        const eventLatitude = parseFloat(@json($event->latitude));
        const eventLongitude = parseFloat(@json($event->longitude));

        if (Number.isFinite(eventLatitude) && Number.isFinite(eventLongitude)) {

            const eventMap = L.map(mapElement).setView([eventLatitude, eventLongitude], 16);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors'
            }).addTo(eventMap);

            const eventMarker = L.marker([eventLatitude, eventLongitude]).addTo(eventMap);

            eventMarker.bindPopup(`
                <strong>{{ addslashes($event->title) }}</strong><br>
                {{ addslashes($event->location) }}
            `);

            setTimeout(function () { eventMap.invalidateSize(); }, 300);

        }

    }

});


/*
=========================================================
EVENT ITEM IMAGE POPUP
=========================================================
*/

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('event-image-modal');
    const modalImage = document.getElementById('event-modal-image');
    const modalTitle = document.getElementById('event-modal-title');
    const closeButton = document.getElementById('event-image-modal-close');

    if (!modal || !modalImage) {
        return;
    }

    document.querySelectorAll('.event-item-image-button').forEach(function (button) {

        button.addEventListener('click', function () {

            const title = this.getAttribute('data-title') || '';

            modalImage.src = this.getAttribute('data-image');
            modalImage.alt = title;
            modalTitle.textContent = title;

            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

        });

    });

    function closeImageModal() {
        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        modalImage.src = '';
        document.body.style.overflow = '';
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeImageModal);
    }

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeImageModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeImageModal();
        }
    });

});


/*
=========================================================
ATTENDEE / TICKET SYSTEM
=========================================================
*/

document.addEventListener('DOMContentLoaded', function () {

    const qtyInputs = document.querySelectorAll('.ticket-qty');
    const container = document.getElementById('attendee-forms-container');
    const checkoutSection = document.getElementById('checkout-section');
    const checkoutForm = document.getElementById('checkout-form');
    const subtotalEl = document.getElementById('subtotal-amount');
    const discountEl = document.getElementById('discount-amount');
    const grandTotalEl = document.getElementById('grand-total');
    const discountRow = document.getElementById('discount-row');
    const discountLabel = document.getElementById('discount-label');

    // Floating cart bar
    const cartBar = document.getElementById('cart-bar');
    const cartBarCount = document.getElementById('cart-bar-count');
    const cartBarTotal = document.getElementById('cart-bar-total');
    const cartBarBtn = document.getElementById('cart-bar-btn');
    let summaryVisible = false;

    /*
    Applied promo code cache per attendee index
    */

    let appliedPromos = {};

    // GROUP BUY: deal restrictions are also revalidated by the server.
    const groupBuyDeals = {!! \Illuminate\Support\Js::from($groupBuys->values()->all()) !!};
    const dealButtons = document.querySelectorAll('.group-buy-deal');
    const dealStatus = document.getElementById('group-buy-status');
    const dealClear = document.getElementById('group-buy-clear');
    const groupBuyInput = document.getElementById('group_buy_id');
    const submitButton = checkoutForm ? checkoutForm.querySelector('[type="submit"]') : null;
    let activeDeal = null;

    function dealCategoryAllowed(deal, catId) {
        return deal.ticket_scope !== 'selected_categories' ||
            (deal.allowed_ticket_category_ids || []).map(Number).includes(Number(catId));
    }

    function dealCapacity(deal) {
        const eligible = Array.from(qtyInputs).filter(input => dealCategoryAllowed(deal, input.dataset.id));
        if (!eligible.length) return 0;
        const maxes = eligible.map(input => parseInt(input.dataset.max || 0, 10));
        const eventMax = Math.min(...eligible.map(input => parseInt(input.dataset.eventMax || 999, 10)));
        const possible = deal.ticket_scope === 'same_category' ? Math.max(...maxes) : maxes.reduce((a, b) => a + b, 0);
        return Math.min(possible, eventMax);
    }

    function dealLocksCategory(catId) {
        if (!activeDeal) return false;
        if (!dealCategoryAllowed(activeDeal, catId)) return true;
        if (activeDeal.ticket_scope === 'same_category') {
            return Array.from(qtyInputs).some(input => input.dataset.id !== String(catId) && Number(input.value || 0) > 0);
        }
        return false;
    }

    function dealBlocksAdd(catId) {
        return !!activeDeal && (getTotalSelectedTickets() >= Number(activeDeal.quantity) || dealLocksCategory(catId));
    }

    function selectionFitsDeal(deal) {
        let total = 0, used = 0, valid = true;
        qtyInputs.forEach(input => {
            const qty = Number(input.value || 0);
            if (!qty) return;
            total += qty; used++;
            if (!dealCategoryAllowed(deal, input.dataset.id)) valid = false;
        });
        if (total > Number(deal.quantity)) valid = false;
        if (deal.ticket_scope === 'same_category' && used > 1) valid = false;
        return valid;
    }

    function updateDealUI() {
        dealButtons.forEach(button => {
            const deal = groupBuyDeals.find(item => String(item.id) === button.dataset.dealId);
            if (!deal) return;
            const selected = !!activeDeal && String(activeDeal.id) === String(deal.id);
            const available = dealCapacity(deal) >= Number(deal.quantity);
            button.classList.toggle('active', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            button.disabled = !available && !selected;
            const state = button.querySelector('.deal-state');
            if (state) state.textContent = selected ? 'Selected' : (available ? 'Select' : 'Not enough tickets left');
        });

        document.querySelectorAll('.ticket-row').forEach(row => {
            const input = row.querySelector('.ticket-qty');
            if (!input) return;
            row.classList.toggle('ticket-category-locked', dealLocksCategory(input.dataset.id));
            row.classList.toggle('has-qty', Number(input.value || 0) > 0);
        });

        if (dealClear) dealClear.hidden = !activeDeal;
        if (!dealStatus) return;
        if (!activeDeal) {
            dealStatus.hidden = true; dealStatus.textContent = ''; dealStatus.classList.remove('ready'); return;
        }
        const total = getTotalSelectedTickets(), need = Number(activeDeal.quantity);
        let message;
        if (total === 0) message = activeDeal.ticket_scope === 'same_category'
            ? `Choose ${need} tickets of the same type.`
            : `Choose ${need} tickets from the eligible categories.`;
        else if (total < need) message = `${total} of ${need} tickets selected. Add ${need - total} more.`;
        else message = `Group ready. You save ${new Intl.NumberFormat().format(activeDeal.discount_amount)} MMK.`;
        dealStatus.textContent = message; dealStatus.hidden = false;
        dealStatus.classList.toggle('ready', total === need);
    }

    function updateSubmitState() {
        if (submitButton) submitButton.disabled = !!activeDeal && getTotalSelectedTickets() !== Number(activeDeal.quantity);
    }

    /*
    Floating cart bar: shows ticket count + total, hides when the
    checkout summary is already on screen.
    */
    function updateCartBar() {
        if (!cartBar) return;
        const count = getTotalSelectedTickets();
        if (cartBarCount) cartBarCount.textContent = count + (count === 1 ? ' ticket' : ' tickets');
        if (cartBarTotal && grandTotalEl) cartBarTotal.textContent = grandTotalEl.textContent;
        cartBar.classList.toggle('show', count > 0 && !summaryVisible);
    }

    if (cartBarBtn) {
        cartBarBtn.addEventListener('click', () => {
            if (checkoutSection) checkoutSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    const summaryEl = document.querySelector('.checkout-summary');
    if (summaryEl && 'IntersectionObserver' in window) {
        new IntersectionObserver(entries => {
            summaryVisible = entries[0].isIntersecting;
            updateCartBar();
        }).observe(summaryEl);
    }

    function setDeal(deal) {
        activeDeal = deal;
        appliedPromos = {};
        if (groupBuyInput) { groupBuyInput.disabled = !deal; groupBuyInput.value = deal ? deal.id : ''; }
        if (deal && !selectionFitsDeal(deal)) {
            qtyInputs.forEach(input => input.value = 0);
            renderForms();
        } else {
            // Clear promo state and promo inputs when switching to group pricing.
            if (container) container.querySelectorAll('.promo-input').forEach(input => input.value = '');
            calculateTotals();
        }
        updateButtonStates(); updateDealUI(); updateSubmitState();
    }

    dealButtons.forEach(button => button.addEventListener('click', function () {
        const deal = groupBuyDeals.find(item => String(item.id) === button.dataset.dealId);
        if (deal) setDeal(activeDeal && String(activeDeal.id) === String(deal.id) ? null : deal);
    }));
    if (dealClear) dealClear.addEventListener('click', () => setDeal(null));

    function getTotalSelectedTickets() {
        let total = 0;
        qtyInputs.forEach(input => { total += parseInt(input.value || 0); });
        return total;
    }

    function updateButtonStates() {

        const totalSelectedTickets = getTotalSelectedTickets();

        document.querySelectorAll('.btn-plus').forEach(button => {

            const input = document.getElementById('qty-' + button.getAttribute('data-id'));
            if (!input) return;

            const categoryMax = parseInt(input.getAttribute('data-max') || 999);
            const eventMax = parseInt(input.getAttribute('data-event-max') || 999);
            const currentVal = parseInt(input.value || 0);

            // Category capacity + overall event capacity
            button.disabled = currentVal >= categoryMax || totalSelectedTickets >= eventMax;

        });

        document.querySelectorAll('.btn-minus').forEach(button => {
            const input = document.getElementById('qty-' + button.getAttribute('data-id'));
            if (!input) return;
            button.disabled = parseInt(input.value || 0) <= 0;
        });

        // Apply group-deal selection limits after the normal stock limits.
        document.querySelectorAll('.btn-plus').forEach(button => {
            if (dealBlocksAdd(button.getAttribute('data-id'))) button.disabled = true;
        });

        updateDealUI();
        updateSubmitState();
        updateCartBar();

    }


    /*
    =========================================================
    PLUS / MINUS BUTTONS
    =========================================================
    */

    document.querySelectorAll('.btn-plus').forEach(button => {

        button.addEventListener('click', () => {

            const id = button.getAttribute('data-id');
            const input = document.getElementById('qty-' + id);
            if (!input) return;

            const categoryMax = parseInt(input.getAttribute('data-max') || 999);
            const eventMax = parseInt(input.getAttribute('data-event-max') || 999);
            const currentVal = parseInt(input.value || 0);

            if (dealBlocksAdd(id)) return;

            if (currentVal < categoryMax && getTotalSelectedTickets() < eventMax) {
                input.value = currentVal + 1;
                renderForms();
                updateButtonStates();
            }

        });

    });

    document.querySelectorAll('.btn-minus').forEach(button => {

        button.addEventListener('click', () => {

            const input = document.getElementById('qty-' + button.getAttribute('data-id'));

            if (input && parseInt(input.value) > 0) {
                input.value = parseInt(input.value) - 1;
                renderForms();
                updateButtonStates();
            }

        });

    });


    /*
    =========================================================
    CONTAINER EVENTS
    =========================================================
    */

    if (container) {

        container.addEventListener('click', function (e) {

            if (e.target && e.target.classList.contains('btn-apply-attendee-promo')) {
                applyAttendeePromo(e.target.getAttribute('data-index'));
            }

        });

        container.addEventListener('change', function (e) {

            const t = e.target;
            if (!t) return;
            const index = t.getAttribute('data-index');

            if (t.classList.contains('nationality-select')) {
                toggleNationality(index, t.value);
                calculateTotals();
            }

            if (t.classList.contains('nrc-state-select')) {
                updateDistricts(index, t.value);
            }

            if (t.classList.contains('medical-select')) {
                toggleMedical(index, t.value);
            }

            if (t.classList.contains('itra-select')) {
                toggleITRA(index, t.value);
            }

        });

    }


    /*
    =========================================================
    FORM SUBMIT
    =========================================================
    */

    if (checkoutForm) {

        checkoutForm.addEventListener('submit', function (e) {

            if (activeDeal && getTotalSelectedTickets() !== Number(activeDeal.quantity)) {
                e.preventDefault();
                if (dealStatus) { dealStatus.hidden = false; dealStatus.textContent = 'Please select exactly ' + activeDeal.quantity + ' tickets to use this group deal.'; }
                return;
            }

            const cards = container.querySelectorAll('.attendee-card');

            cards.forEach((card, index) => {

                /*
                1. Build NRC / Passport
                */

                const nationalitySelect = card.querySelector('.nationality-select');
                let combinedValue = '';

                if (nationalitySelect && nationalitySelect.value === 'Foreigner') {

                    const passportInput = card.querySelector(`input[name="attendees[${index}][passport_number]"]`);
                    combinedValue = passportInput ? passportInput.value : '';

                } else {

                    const state = card.querySelector(`select[name="attendees[${index}][nrc_state]"]`)?.value || '';
                    const district = card.querySelector(`select[name="attendees[${index}][nrc_district]"]`)?.value || '';
                    const naing = card.querySelector(`select[name="attendees[${index}][nrc_naing]"]`)?.value || '';
                    const number = card.querySelector(`input[name="attendees[${index}][nrc_number]"]`)?.value || '';

                    if (state && district && naing && number) {
                        combinedValue = `${state}/${district}(${naing})${number}`;
                    }

                }

                let hiddenNrcInput = card.querySelector(`input[name="attendees[${index}][nrc_passport]"]`);

                if (!hiddenNrcInput) {
                    hiddenNrcInput = document.createElement('input');
                    hiddenNrcInput.type = 'hidden';
                    hiddenNrcInput.name = `attendees[${index}][nrc_passport]`;
                    card.appendChild(hiddenNrcInput);
                }

                hiddenNrcInput.value = combinedValue;

                /*
                2. Attach Promo Code ID
                */

                let hiddenPromoId = card.querySelector(`input[name="attendees[${index}][promo_code_id]"]`);

                if (appliedPromos[index] && appliedPromos[index].promo_code_id) {

                    if (!hiddenPromoId) {
                        hiddenPromoId = document.createElement('input');
                        hiddenPromoId.type = 'hidden';
                        hiddenPromoId.name = `attendees[${index}][promo_code_id]`;
                        card.appendChild(hiddenPromoId);
                    }

                    hiddenPromoId.value = appliedPromos[index].promo_code_id;

                } else if (hiddenPromoId) {

                    hiddenPromoId.remove();

                }

            });

        });

    }


    /*
    =========================================================
    PROMO CODE
    =========================================================
    */

    function applyAttendeePromo(index) {

        const promoInput = document.getElementById(`promo_code_${index}`);
        const msgBox = document.getElementById(`promo_msg_${index}`);
        const btn = document.querySelector(`.btn-apply-attendee-promo[data-index="${index}"]`);
        const catIdInput = document.querySelector(`input[name="attendees[${index}][ticket_category_id]"]`);

        if (activeDeal) {
            if (msgBox) { msgBox.textContent = 'Promo codes cannot be used with a group buy.'; msgBox.className = 'mt-1 text-danger small'; }
            return;
        }

        const code = promoInput.value.trim().toUpperCase();
        const eventId = document.getElementById('event_id').value;
        const categoryId = catIdInput ? catIdInput.value : '';

        if (!code) {
            delete appliedPromos[index];
            msgBox.textContent = 'Promo code removed.';
            msgBox.className = 'mt-1 text-muted small';
            calculateTotals();
            return;
        }

        /*
        Prevent duplicate promo codes
        */

        for (const idx in appliedPromos) {

            if (idx != index && appliedPromos[idx].code === code) {

                msgBox.textContent = 'This promo code has already been applied to another ticket on this page.';
                msgBox.className = 'mt-1 text-danger small';
                delete appliedPromos[index];
                calculateTotals();
                return;

            }

        }

        btn.disabled = true;
        btn.textContent = '...';

        fetch(`/api/check-promo?code=${encodeURIComponent(code)}&event_id=${eventId}&ticket_category_id=${categoryId}`)

        .then(res => res.json())

        .then(data => {

            btn.disabled = false;
            btn.textContent = 'Apply';

            if (data.valid) {

                appliedPromos[index] = {
                    code: code,
                    ticket_category_id: categoryId,
                    promo_code_id: data.promo_code_id,
                    discount_type: data.discount_type,
                    discount_value: parseFloat(data.discount_value)
                };

                msgBox.textContent = `Applied! (${
                    data.discount_type === 'percentage'
                        ? data.discount_value + '%'
                        : new Intl.NumberFormat().format(data.discount_value) + ' MMK'
                } off)`;

                msgBox.className = 'mt-1 text-success small fw-bold';

            } else {

                delete appliedPromos[index];
                msgBox.textContent = data.message || 'Invalid promo code.';
                msgBox.className = 'mt-1 text-danger small';

            }

            calculateTotals();

        })

        .catch(() => {

            btn.disabled = false;
            btn.textContent = 'Apply';
            delete appliedPromos[index];
            msgBox.textContent = 'Failed to check promo code.';
            msgBox.className = 'mt-1 text-danger small';
            calculateTotals();

        });

    }


    /*
    =========================================================
    NRC DISTRICTS
    =========================================================
    */

    window.updateDistricts = function (index, stateVal) {

        const districtSelect = document.getElementById('nrc_district_' + index);
        if (!districtSelect) return;

        districtSelect.innerHTML = '<option value="">District</option>';

        if (districtOptions[stateVal]) {
            districtOptions[stateVal].forEach(dist => {
                const opt = document.createElement('option');
                opt.value = dist;
                opt.textContent = dist;
                districtSelect.appendChild(opt);
            });
        }

    };


    /*
    =========================================================
    NATIONALITY
    =========================================================
    */

    window.toggleNationality = function (index, value) {

        const nrcBox = document.getElementById('nrc-box-' + index);
        const passportBox = document.getElementById('passport-box-' + index);

        if (!nrcBox || !passportBox) return;

        const nrcInputs = nrcBox.querySelectorAll('select, input');
        const passportInputs = passportBox.querySelectorAll('select, input');

        if (value === 'Foreigner') {

            nrcBox.style.display = 'none';
            passportBox.style.display = 'flex';

            nrcInputs.forEach(i => {
                i.removeAttribute('required');
                i.disabled = true;
            });

            passportInputs.forEach(i => {
                i.disabled = false;
                if (i.name.includes('[passport_number]')) {
                    i.setAttribute('required', 'required');
                }
            });

        } else {

            nrcBox.style.display = 'flex';
            passportBox.style.display = 'none';

            passportInputs.forEach(i => {
                i.removeAttribute('required');
                i.disabled = true;
            });

            nrcInputs.forEach(i => {
                i.disabled = false;
                i.setAttribute('required', 'required');
            });

        }

    };


    /*
    =========================================================
    MEDICAL
    =========================================================
    */

    window.toggleMedical = function (index, value) {

        const detailsBox = document.getElementById('medical-details-box-' + index);
        const textarea = detailsBox ? detailsBox.querySelector('textarea') : null;

        if (!detailsBox || !textarea) return;

        if (value === 'yes') {
            detailsBox.style.display = 'block';
            textarea.setAttribute('required', 'required');
        } else {
            detailsBox.style.display = 'none';
            textarea.removeAttribute('required');
            textarea.value = '';
        }

    };


    /*
    =========================================================
    ITRA
    =========================================================
    */

    window.toggleITRA = function (index, value) {

        const detailsBox = document.getElementById('itra-details-box-' + index);
        const input = detailsBox ? detailsBox.querySelector('input') : null;

        if (!detailsBox || !input) return;

        if (value === 'yes') {
            detailsBox.style.display = 'block';
            input.setAttribute('required', 'required');
        } else {
            detailsBox.style.display = 'none';
            input.removeAttribute('required');
            input.value = '';
        }

    };


    /*
    =========================================================
    CALCULATE TOTALS
    =========================================================
    */

    function calculateTotals() {

        if (!container) return;

        let subtotal = 0;
        let totalDiscount = 0;

        const cards = container.querySelectorAll('.attendee-card');

        cards.forEach((card, index) => {

            const select = card.querySelector('.nationality-select');

            const localPrice = parseFloat(select.getAttribute('data-local'));
            const foreignPriceAttr = select.getAttribute('data-foreign');
            const foreignPrice = foreignPriceAttr !== '' ? parseFloat(foreignPriceAttr) : localPrice;

            const itemPrice = select.value === 'Foreigner' ? foreignPrice : localPrice;

            subtotal += itemPrice;

            if (appliedPromos[index]) {

                const promo = appliedPromos[index];
                let itemDiscount = 0;

                if (promo.discount_type === 'percentage') {
                    itemDiscount = (itemPrice * promo.discount_value) / 100;
                } else {
                    itemDiscount = promo.discount_value;
                }

                if (itemDiscount > itemPrice) {
                    itemDiscount = itemPrice;
                }

                totalDiscount += itemDiscount;

                let hiddenPromoId = card.querySelector(`input[name="attendees[${index}][promo_code_id]"]`);

                if (!hiddenPromoId) {
                    hiddenPromoId = document.createElement('input');
                    hiddenPromoId.type = 'hidden';
                    hiddenPromoId.name = `attendees[${index}][promo_code_id]`;
                    card.appendChild(hiddenPromoId);
                }

                hiddenPromoId.value = promo.promo_code_id;

            } else {

                const hiddenPromoId = card.querySelector(`input[name="attendees[${index}][promo_code_id]"]`);
                if (hiddenPromoId) hiddenPromoId.remove();

            }

        });

        // Group Buy discount applies once the exact group quantity is selected.
        let groupDiscount = 0;
        if (activeDeal && cards.length === Number(activeDeal.quantity)) {
            groupDiscount = Math.min(Number(activeDeal.discount_amount || 0), subtotal);
        }

        const shownDiscount = totalDiscount + groupDiscount;
        const grandTotal = Math.max(0, subtotal - shownDiscount);

        if (subtotalEl) subtotalEl.textContent = new Intl.NumberFormat().format(subtotal);
        if (grandTotalEl) grandTotalEl.textContent = new Intl.NumberFormat().format(grandTotal);

        if (discountLabel) {
            discountLabel.textContent = activeDeal ? 'Group Buy Discount:' : 'Total Discount:';
        }

        if (discountEl && discountRow) {

            if (shownDiscount > 0) {
                discountEl.textContent = new Intl.NumberFormat().format(shownDiscount);
                discountRow.style.display = 'flex';
            } else {
                discountRow.style.display = 'none';
            }

        }

        updateDealUI();
        updateSubmitState();
        updateCartBar();

    }


    /*
    =========================================================
    ENABLED FIELDS
    =========================================================
    */

    function isFieldEnabled(fieldKey) {
        return Array.isArray(enabledFields) && enabledFields.includes(fieldKey);
    }


    /*
    =========================================================
    KEEP TYPED DATA WHEN TICKETS CHANGE
    =========================================================
    */

    const SKIP_KEYS = ['ticket_category_id', 'nrc_passport', 'promo_code_id'];

    function snapshotCards() {

        const snaps = [];

        container.querySelectorAll('.attendee-card').forEach((card, idx) => {

            const catInput = card.querySelector(`input[name="attendees[${idx}][ticket_category_id]"]`);
            const prefix = `attendees[${idx}][`;
            const values = {};

            card.querySelectorAll('input[name], select[name], textarea[name]').forEach(el => {
                if (!el.name.startsWith(prefix)) return;
                const key = el.name.slice(prefix.length, -1);
                if (SKIP_KEYS.includes(key)) return;
                values[key] = el.value;
            });

            snaps.push({
                catId: catInput ? catInput.value : null,
                promo: appliedPromos[idx] || null,
                values: values
            });

        });

        return snaps;
    }

    function restoreCard(card, idx, values) {

        const setVal = key => {
            const el = card.querySelector(`[name="attendees[${idx}][${key}]"]`);
            if (el && values[key] !== undefined) el.value = values[key];
        };

        if (values.nationality) {
            setVal('nationality');
            window.toggleNationality(idx, values.nationality);
        }

        if (values.nrc_state) {
            setVal('nrc_state');
            window.updateDistricts(idx, values.nrc_state);
        }

        Object.keys(values).forEach(key => {
            if (key !== 'nationality' && key !== 'nrc_state') setVal(key);
        });

        if (values.has_medical_condition !== undefined) {
            const details = card.querySelector(`textarea[name="attendees[${idx}][medical_details]"]`);
            window.toggleMedical(idx, values.has_medical_condition);
            if (details && values.has_medical_condition === 'yes') details.value = values.medical_details || '';
        }

        if (values.itra !== undefined) {
            const details = card.querySelector(`input[name="attendees[${idx}][itra_details]"]`);
            window.toggleITRA(idx, values.itra);
            if (details && values.itra === 'yes') details.value = values.itra_details || '';
        }

    }


    /*
    =========================================================
    RENDER ATTENDEE FORMS
    =========================================================
    */

    function renderForms() {

        if (!container) return;

        // Remember what was typed (and promos), grouped by ticket category
        const snapsByCat = {};

        snapshotCards().forEach(snap => {
            (snapsByCat[snap.catId] = snapsByCat[snap.catId] || []).push(snap);
        });

        container.innerHTML = '';
        appliedPromos = {};

        const star = '<span class="required-star">*</span>';

        let formIndex = 0;

        qtyInputs.forEach(input => {

            const qty = parseInt(input.value);
            const catId = input.getAttribute('data-id');
            const catName = input.getAttribute('data-name');
            const localPrice = parseFloat(input.getAttribute('data-local-price'));
            const rawForeignPrice = input.getAttribute('data-foreign-price');

            const isForeignAvailable =
                rawForeignPrice !== '' &&
                rawForeignPrice !== null &&
                rawForeignPrice !== 'N/A';

            for (let i = 0; i < qty; i++) {

                const i_ = formIndex;

                const snap = snapsByCat[catId] ? snapsByCat[catId].shift() : null;
                const savedPromo = snap ? snap.promo : null;

                if (savedPromo) {
                    appliedPromos[i_] = savedPromo;
                }

                const card = document.createElement('div');
                card.className = 'card attendee-card';

                // Small helpers keep the template readable
                const colField = (cls, label, control, required) => `
                    <div class="${cls}">
                        <label class="form-label">${label} ${required ? star : ''}</label>
                        ${control}
                    </div>`;

                const phoneInput = (name, required) => `
                    <input type="tel" inputmode="numeric" name="attendees[${i_}][${name}]"
                        class="form-control" placeholder="09xxxxxxxxx"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" ${required ? 'required' : ''}>`;

                const selectField = (name, optionsHtml, extra = '', required = true) => `
                    <select name="attendees[${i_}][${name}]" class="form-select ${extra}" ${required ? 'required' : ''}>
                        ${optionsHtml}
                    </select>`;

                const yesNo = `<option value="no">No</option><option value="yes">Yes</option>`;

                let fieldsHTML = `

                    <h5>Participant #${i_ + 1} &middot; ${catName}</h5>

                    <input type="hidden" name="attendees[${i_}][ticket_category_id]" value="${catId}">

                    <div class="row g-2">

                        <!-- 1. Contact Information -->
                        <div class="attendee-section">

                            <div class="attendee-section-title">
                                <i class="fas fa-address-book"></i>
                                <span>Contact information</span>
                            </div>

                            <div class="row g-2">

                                ${colField('col-md-6', 'Email address',
                                    `<input type="email" name="attendees[${i_}][email]" class="form-control" placeholder="you@example.com" required>`, true)}

                                ${colField('col-md-6', 'Phone number', phoneInput('phone', true), true)}

                                ${isFieldEnabled('viber')
                                    ? colField('col-md-6', 'Viber number', phoneInput('viber', false), false)
                                    : ''}

                                ${colField('col-md-6', 'Emergency contact number', phoneInput('emergency_contact', true), true)}

                            </div>

                        </div>


                        <!-- 2. Required Information -->
                        <div class="attendee-section">

                            <div class="attendee-section-title">
                                <i class="fas fa-user"></i>
                                <span>Personal information</span>
                            </div>

                            <div class="row g-2">

                                ${colField('col-md-4', 'Full name',
                                    `<input type="text" name="attendees[${i_}][full_name]" class="form-control" required>`, true)}

                                <div class="col-md-4">
                                    <label class="form-label">Nationality ${star}</label>
                                    <select
                                        name="attendees[${i_}][nationality]"
                                        class="form-select nationality-select"
                                        data-index="${i_}"
                                        data-local="${localPrice}"
                                        data-foreign="${isForeignAvailable ? rawForeignPrice : ''}"
                                        required
                                    >
                                        <option value="">Select nationality</option>
                                        <option value="Myanmar">Local (Myanmar)</option>
                                        <option value="Foreigner" ${!isForeignAvailable ? 'disabled' : ''}>
                                            ${isForeignAvailable ? 'Foreigner' : 'Foreigner (N/A)'}
                                        </option>
                                    </select>
                                </div>

                                <!-- Promo Code (hidden, logic kept) -->
                                <div class="col-md-4" style="display: none;">

                                    <label class="form-label">Promo Code (Optional)</label>

                                    <div class="promo-input-wrap">
                                        <input type="text" id="promo_code_${i_}" class="form-control promo-input"
                                            placeholder="ENTER CODE" value="${savedPromo ? savedPromo.code : ''}">
                                        <button class="btn btn-apply-promo btn-apply-attendee-promo" type="button" data-index="${i_}">Apply</button>
                                    </div>

                                    <div id="promo_msg_${i_}" class="${savedPromo ? 'mt-1 text-success small fw-bold' : ''}">
                                        ${savedPromo
                                            ? `Applied! (${savedPromo.discount_type === 'percentage'
                                                ? savedPromo.discount_value + '%'
                                                : new Intl.NumberFormat().format(savedPromo.discount_value) + ' MMK'} off)`
                                            : ''}
                                    </div>

                                </div>


                                <!-- NRC -->
                                <div class="col-md-8" id="nrc-box-${i_}">

                                    <label class="form-label">NRC number</label>

                                    <div class="row g-1">

                                        <div class="col-3">
                                            <select name="attendees[${i_}][nrc_state]" class="form-select nrc-state-select" data-index="${i_}">
                                                <option value="">State</option>
                                                <option value="1">၁/</option>
                                                <option value="2">၂/</option>
                                                <option value="3">၃/</option>
                                                <option value="4">၄/</option>
                                                <option value="5">၅/</option>
                                                <option value="6">၆/</option>
                                                <option value="7">၇/</option>
                                                <option value="8">၈/</option>
                                                <option value="9">၉/</option>
                                                <option value="10">၁၀/</option>
                                                <option value="11">၁၁/</option>
                                                <option value="12">၁၂/</option>
                                                <option value="13">၁၃/</option>
                                                <option value="14">၁၄/</option>
                                            </select>
                                        </div>

                                        <div class="col-3">
                                            <select name="attendees[${i_}][nrc_district]" id="nrc_district_${i_}" class="form-select">
                                                <option value="">District</option>
                                            </select>
                                        </div>

                                        <div class="col-3">
                                            <select name="attendees[${i_}][nrc_naing]" class="form-select">
                                                <option value="">Type</option>
                                                <option value="နိုင်">နိုင်</option>
                                                <option value="ဧည့်">ဧည့်</option>
                                                <option value="စ">စ</option>
                                                <option value="ပြု">ပြု</option>
                                                <option value="သ">သ</option>
                                                <option value="သီ">သီ</option>
                                            </select>
                                        </div>

                                        <div class="col-3">
                                            <input
                                                name="attendees[${i_}][nrc_number]"
                                                type="text"
                                                inputmode="numeric"
                                                placeholder="123456"
                                                maxlength="6"
                                                pattern="\\d{6}"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"
                                                class="form-control"
                                            >
                                        </div>

                                    </div>

                                </div>


                                <!-- Passport -->
                                <div class="col-md-8 row g-1" id="passport-box-${i_}" style="display: none;">

                                    ${colField('col-md-6', 'Passport number',
                                        `<input type="text" name="attendees[${i_}][passport_number]" class="form-control" placeholder="Passport No.">`, false)}

                                    ${colField('col-md-6', 'Country',
                                        selectField('country',
                                            `<option value="">Select country</option>` +
                                            countriesList.map(c => `<option value="${c}">${c}</option>`).join(''),
                                            '', false), false)}

                                </div>


                                ${colField('col-md-6', 'Gender',
                                    selectField('gender',
                                        `<option value="">Select gender</option>
                                         <option value="male">Male</option>
                                         <option value="female">Female</option>
                                         <option value="other">Other</option>`), true)}

                                ${colField('col-md-6', 'Date of birth',
                                    `<input type="date" name="attendees[${i_}][date_of_birth]" class="form-control" required>`, true)}

                                ${isFieldEnabled('father_name')
                                    ? colField('col-md-6', 'Father name (optional)',
                                        `<input type="text" name="attendees[${i_}][father_name]" class="form-control" placeholder="Father's full name">`, false)
                                    : ''}

                                ${isFieldEnabled('address')
                                    ? colField('col-md-6', 'Address',
                                        `<input type="text" name="attendees[${i_}][address]" class="form-control" placeholder="Full address...">`, false)
                                    : ''}

                            </div>

                        </div>


                        <!-- 3. Participate Information -->
                        <div class="col-12">

                            <div class="attendee-section">

                                <div class="attendee-section-title">
                                    <i class="fas fa-running"></i>
                                    <span>Participation details</span>
                                </div>

                                <div class="row g-2">

                                    ${enableBibNumber
                                        ? colField('col-md-4', 'BIB name (max 10 chars)',
                                            `<input type="text" name="attendees[${i_}][bib_name]" maxlength="10" class="form-control" placeholder="Runner Name" required>`, true)
                                        : ''}

                                    ${isFieldEnabled('blood_type')
                                        ? colField('col-md-4', 'Blood type',
                                            selectField('blood_type',
                                                `<option value="">Select blood type</option>` +
                                                ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'].map(b => `<option value="${b}">${b}</option>`).join('')), true)
                                        : ''}

                                    ${isFieldEnabled('tshirt_size')
                                        ? colField('col-md-4', 'T-shirt size',
                                            selectField('tshirt_size',
                                                `<option value="">Select size</option>` +
                                                eventTshirtSizes.map(size => `<option value="${size}">${size}</option>`).join('')), true)
                                        : ''}

                                    ${isFieldEnabled('experience')
                                        ? colField('col-md-6', 'Running / event experience',
                                            selectField('experience',
                                                `<option value="">Select</option>
                                                 <option value="none">None</option>
                                                 <option value="10KM">10KM</option>
                                                 <option value="21KM">21KM</option>
                                                 <option value="42KM">42KM</option>
                                                 <option value="ULTRA">ULTRA</option>
                                                 <option value="TRIATHLON">TRIATHLON</option>`), true)
                                        : ''}

                                    ${isFieldEnabled('has_medical_condition')
                                        ? `<div class="col-md-3">
                                               <label class="form-label">Existing medical conditions? ${star}</label>
                                               <select name="attendees[${i_}][has_medical_condition]" class="form-select medical-select" data-index="${i_}" required>
                                                   ${yesNo}
                                               </select>
                                           </div>`
                                        : ''}

                                    ${isFieldEnabled('itra')
                                        ? `<div class="col-md-3">
                                               <label class="form-label">ITRA? ${star}</label>
                                               <select name="attendees[${i_}][itra]" class="form-select itra-select" data-index="${i_}" required>
                                                   ${yesNo}
                                               </select>
                                           </div>`
                                        : ''}

                                    ${isFieldEnabled('has_medical_condition')
                                        ? `<div class="col-md-6" id="medical-details-box-${i_}" style="display: none;">
                                               <label class="form-label">Medical condition details ${star}</label>
                                               <textarea name="attendees[${i_}][medical_details]" class="form-control"
                                                   placeholder="Specify medical conditions or allergies..."></textarea>
                                           </div>`
                                        : ''}

                                    ${isFieldEnabled('itra')
                                        ? `<div class="col-md-6" id="itra-details-box-${i_}" style="display: none;">
                                               <label class="form-label">ITRA details ${star}</label>
                                               <input type="text" name="attendees[${i_}][itra_details]" class="form-control" placeholder="Enter ITRA details">
                                           </div>`
                                        : ''}

                                </div>

                            </div>

                        </div>

                    </div>

                `;

                card.innerHTML = fieldsHTML;
                container.appendChild(card);

                // Default unselected nationality / NRC type
                const nationalitySelectElem = card.querySelector('.nationality-select');
                const naingSelectElem = card.querySelector(`select[name="attendees[${i_}][nrc_naing]"]`);

                if (nationalitySelectElem) nationalitySelectElem.value = '';
                if (naingSelectElem) naingSelectElem.value = '';

                // Put back anything the person already typed
                if (snap) restoreCard(card, i_, snap.values);

                formIndex++;

            }

        });


        /*
        Show / hide checkout
        */

        if (checkoutSection) {

            if (formIndex > 0) {
                checkoutSection.style.display = 'block';
                calculateTotals();
            } else {
                checkoutSection.style.display = 'none';
            }

        }

    }


    updateButtonStates();
    updateDealUI();
    updateSubmitState();

});

</script>

@endpush

@endsection