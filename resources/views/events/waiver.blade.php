@extends('layouts.master')

@section('title', 'Event Consent & Waiver - ' . $event->title)

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    /* =========================================================
       THEME TOKENS - dark purple / pink (same as event page)
       ========================================================= */
    .waiver-section {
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

    .waiver-section .container { max-width: 820px; }

    .waiver-section h1,
    .waiver-section h2,
    .waiver-section h3,
    .waiver-section h6 {
        font-family: 'Sora', 'DM Sans', sans-serif;
        color: var(--text);
        letter-spacing: -.01em;
    }

    .waiver-section :focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }

    /* =========================================================
       PROGRESS (a real sequence: details -> waiver -> payment)
       ========================================================= */
    .flow-steps {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 20px;
        padding: 0;
        list-style: none;
        font-size: .82rem;
        color: var(--muted);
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
    .flow-steps .bar { flex: 1; height: 1px; min-width: 16px; background: var(--line-strong); }

    /* =========================================================
       MAIN CARD
       ========================================================= */
    .waiver-card {
        background: linear-gradient(180deg, rgba(37, 21, 68, .72), rgba(27, 16, 48, .9));
        border: 1px solid var(--line);
        border-radius: 22px !important;
        padding: 32px;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .45);
    }

    .waiver-card h2 {
        margin: 0 0 6px;
        font-size: clamp(1.45rem, 3vw, 2rem);
        line-height: 1.15;
        font-weight: 800;
        text-wrap: balance;
    }

    .event-line { margin: 0 0 24px; color: var(--muted); font-size: .92rem; }
    .event-line strong { color: var(--pink-soft); font-weight: 700; }

    .block-title {
        display: flex; align-items: center; gap: 10px;
        margin: 0 0 12px;
        font-size: .98rem; font-weight: 700;
    }

    .block-title i { color: var(--pink-soft); }

    /* =========================================================
       PARTICIPANTS SUMMARY
       ========================================================= */
    .people-box {
        margin-bottom: 24px;
        padding: 16px 18px;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: rgba(19, 10, 34, .72);
    }

    .people-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 0; padding: 0; list-style: none; }

    .people-list li {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 12px 6px 6px;
        border: 1px solid var(--line);
        border-radius: 999px;
        background: rgba(155, 92, 255, .1);
        font-size: .84rem; font-weight: 500;
    }

    .people-list .avatar {
        width: 24px; height: 24px;
        display: grid; place-items: center;
        border-radius: 50%;
        background: var(--grad);
        color: #fff;
        font-size: .72rem; font-weight: 700;
    }

    /* =========================================================
       PDF DOWNLOADS
       ========================================================= */
    .pdf-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border: 1px solid var(--line-strong);
        border-radius: 14px;
        background: rgba(19, 10, 34, .72);
        color: var(--text);
        font-size: .86rem;
        font-weight: 500;
        text-decoration: none;
        transition: border-color .2s ease, background .2s ease;
    }

    .pdf-btn i { color: var(--pink); font-size: 1.25rem; }
    .pdf-btn span small { display: block; color: var(--muted); font-size: .72rem; }
    .pdf-btn:hover { border-color: var(--pink); background: rgba(255, 95, 168, .08); color: var(--text); }

    /* =========================================================
       TERMS
       ========================================================= */
    .rules-box {
        padding: 18px 20px;
        max-height: 240px;
        overflow-y: auto;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: rgba(19, 10, 34, .72);
        scrollbar-width: thin;
        scrollbar-color: var(--purple) transparent;
    }

    .rules-box h6 { margin: 0 0 10px; font-size: .95rem; font-weight: 700; }
    .rules-box ol { margin: 0; padding-left: 1.1rem; color: #d9c9f2; font-size: .9rem; line-height: 1.75; }
    .rules-box li + li { margin-top: 6px; }
    .rules-box ::marker { color: var(--pink-soft); font-weight: 700; }

    /* =========================================================
       AGREEMENT
       ========================================================= */
    .waiver-checkbox-box {
        padding: 16px 18px;
        border: 1px solid var(--line-strong);
        border-radius: 14px;
        background: rgba(155, 92, 255, .1);
        transition: border-color .2s ease, background .2s ease;
    }

    .waiver-checkbox-box:has(input:checked) {
        border-color: var(--pink);
        background: rgba(255, 95, 168, .1);
    }

    .waiver-checkbox-box .form-check { display: flex; align-items: flex-start; gap: 12px; padding: 0; }

    .waiver-checkbox-box .form-check-input {
        flex: 0 0 22px;
        width: 22px; height: 22px;
        margin: 2px 0 0;
        float: none;
        border: 1px solid var(--line-strong);
        border-radius: 6px;
        background-color: var(--field);
        cursor: pointer;
    }

    .waiver-checkbox-box .form-check-input:checked {
        background-color: var(--pink);
        border-color: var(--pink);
    }

    .waiver-checkbox-box .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(255, 95, 168, .25);
    }

    .waiver-checkbox-box label {
        color: var(--text);
        font-size: .9rem;
        line-height: 1.5;
        cursor: pointer;
    }

    /* =========================================================
       BUTTONS
       ========================================================= */
    .payment-btn {
        min-height: 50px;
        border: 0;
        border-radius: 14px;
        background: var(--grad) !important;
        box-shadow: 0 10px 30px rgba(255, 95, 168, .3);
        font-size: .95rem;
        font-weight: 700;
        color: #fff !important;
        transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
    }

    .payment-btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 14px 36px rgba(255, 95, 168, .42); }

    .payment-btn:disabled {
        background: var(--surface-2) !important;
        color: var(--muted) !important;
        box-shadow: none !important;
        opacity: .7;
        cursor: not-allowed;
        transform: none !important;
    }

    .btn-back-outline {
        min-height: 50px;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid var(--line-strong);
        border-radius: 14px;
        background: transparent;
        color: var(--text);
        font-size: .95rem; font-weight: 700;
        text-decoration: none;
        transition: border-color .15s ease, background .15s ease;
    }

    .btn-back-outline:hover { border-color: var(--pink); background: rgba(255, 95, 168, .08); color: var(--text); }

    .consent-hint { margin: 10px 0 0; color: var(--muted); font-size: .8rem; text-align: center; }

    /* =========================================================
       ERRORS
       ========================================================= */
    .waiver-section .alert-danger {
        border: 1px solid rgba(255, 107, 139, .4);
        border-radius: 14px !important;
        background: rgba(255, 107, 139, .1);
        color: #ffd3de;
    }

    .waiver-section .alert-danger h6 { color: var(--danger); }

    @media (max-width: 767.98px) {
        .waiver-section { padding-top: 24px !important; padding-bottom: 40px !important; }
        .waiver-card { padding: 20px 16px; border-radius: 18px !important; }
        .flow-steps { font-size: .76rem; gap: 6px; }
        .flow-steps li .label-text { display: none; }
        .flow-steps li.current .label-text { display: inline; }
    }

    @media (prefers-reduced-motion: reduce) {
        .waiver-section * { transition: none !important; }
    }
</style>

<section class="waiver-section pt-60 pb-60">
    <div class="container">

        {{-- PROGRESS --}}
        <ol class="flow-steps" aria-label="Booking progress">
            <li class="done"><span class="dot"><i class="fas fa-check" style="font-size:.65rem"></i></span><span class="label-text">Details</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li class="current" aria-current="step"><span class="dot">2</span><span class="label-text">Waiver</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li><span class="dot">3</span><span class="label-text">Race guide</span></li>
            <li class="bar" aria-hidden="true"></li>
            <li><span class="dot">4</span><span class="label-text">Payment</span></li>
        </ol>

        <div class="waiver-card">

            @if ($errors->any())
                <div class="alert alert-danger mb-4 p-3 rounded-3" role="alert">
                    <h6 class="font-weight-bold mb-2"><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following issues:</h6>
                    <ul class="mb-0 ps-3 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2>Participant terms, waiver &amp; consent</h2>
            <p class="event-line">Event: <strong>{{ $event->title }}</strong></p>

            {{-- WHO IS REGISTERING --}}
            @if(!empty($attendees))
                <div class="people-box">
                    <h3 class="block-title" style="font-size:.95rem">
                        <i class="fas fa-users"></i>
                        {{ count($attendees) }} {{ count($attendees) === 1 ? 'participant' : 'participants' }} registering
                    </h3>

                    <ul class="people-list">
                        @foreach($attendees as $index => $attendee)
                            @php $personName = trim($attendee['full_name'] ?? '') ?: 'Participant ' . ($index + 1); @endphp
                            <li>
                                <span class="avatar">{{ mb_strtoupper(mb_substr($personName, 0, 1)) }}</span>
                                {{ $personName }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- DOWNLOADABLE PDF BUTTONS (WAIVERS & CONSENTS) --}}
            @if($event->english_waiver || $event->burmese_waiver || $event->english_consent || $event->burmese_consent)
                <h3 class="block-title"><i class="far fa-file-pdf"></i> Read the full documents</h3>

                <div class="row g-3 mb-4">
                    @if($event->english_waiver)
                        <div class="col-md-6">
                            <a href="{{ asset('storage/' . $event->english_waiver) }}" target="_blank" rel="noopener" class="pdf-btn w-100">
                                <i class="far fa-file-pdf"></i>
                                <span>English waiver <small>PDF</small></span>
                            </a>
                        </div>
                    @endif

                    @if($event->burmese_waiver)
                        <div class="col-md-6">
                            <a href="{{ asset('storage/' . $event->burmese_waiver) }}" target="_blank" rel="noopener" class="pdf-btn w-100">
                                <i class="far fa-file-pdf"></i>
                                <span>Burmese waiver <small>PDF</small></span>
                            </a>
                        </div>
                    @endif

                    @if($event->english_consent)
                        <div class="col-md-6">
                            <a href="{{ asset('storage/' . $event->english_consent) }}" target="_blank" rel="noopener" class="pdf-btn w-100">
                                <i class="far fa-file-pdf"></i>
                                <span>English consent form <small>PDF</small></span>
                            </a>
                        </div>
                    @endif

                    @if($event->burmese_consent)
                        <div class="col-md-6">
                            <a href="{{ asset('storage/' . $event->burmese_consent) }}" target="_blank" rel="noopener" class="pdf-btn w-100">
                                <i class="far fa-file-pdf"></i>
                                <span>Burmese consent form <small>PDF</small></span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <h3 class="block-title"><i class="fas fa-gavel"></i> Terms &amp; conditions summary</h3>

            <div class="rules-box mb-4" tabindex="0" role="region" aria-label="Terms and conditions summary">
                <ol>
                    <li>Participants must comply with event guidelines and follow marshal instructions at all times.</li>
                    <li>Registrations are non-refundable and non-transferable under any circumstances.</li>
                    <li>By agreeing below, you release event organizers from liability regarding injury or property loss during participation, and grant consent for media and data processing terms where applicable.</li>
                </ol>
            </div>

            <form action="{{ route('events.waiver.accept', $event) }}" method="POST">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <input type="hidden" name="promo_code" value="{{ $promoCode }}">

                {{-- GROUP BUY: keep the chosen deal --}}
                @if(!empty($groupBuyId))
                    <input type="hidden" name="group_buy_id" value="{{ $groupBuyId }}">
                @endif


                @foreach($attendees as $index => $attendee)
                    <input type="hidden" name="attendees[{{ $index }}][ticket_category_id]" value="{{ $attendee['ticket_category_id'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][full_name]" value="{{ $attendee['full_name'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][promo_code_id]" value="{{ $attendee['promo_code_id'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][father_name]" value="{{ $attendee['father_name'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][email]" value="{{ $attendee['email'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][phone]" value="{{ $attendee['phone'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][viber]" value="{{ $attendee['viber'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][emergency_contact]" value="{{ $attendee['emergency_contact'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][nrc_passport]" value="{{ $attendee['nrc_passport'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][nationality]" value="{{ $attendee['nationality'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][country]" value="{{ $attendee['country'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][gender]" value="{{ $attendee['gender'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][date_of_birth]" value="{{ $attendee['date_of_birth'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][bib_name]" value="{{ $attendee['bib_name'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][tshirt_size]" value="{{ $attendee['tshirt_size'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][blood_type]" value="{{ $attendee['blood_type'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][has_medical_condition]" value="{{ !empty($attendee['has_medical_condition']) ? $attendee['has_medical_condition'] : 'no' }}">
                    <input type="hidden" name="attendees[{{ $index }}][medical_details]" value="{{ $attendee['medical_details'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][itra]" value="{{ !empty($attendee['itra']) ? $attendee['itra'] : 'no' }}">
                    <input type="hidden" name="attendees[{{ $index }}][itra_details]" value="{{ $attendee['itra_details'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][address]" value="{{ $attendee['address'] ?? '' }}">
                    <input type="hidden" name="attendees[{{ $index }}][experience]" value="{{ $attendee['experience'] ?? '' }}">
                @endforeach

                <div class="waiver-checkbox-box mb-4">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="agree_waiver" id="agree_waiver" required>
                        <label class="form-check-label font-weight-bold" for="agree_waiver">
                            I have read, understood, and agree to all event rules, safety terms, waivers, and optional consent forms in English / Burmese.
                        </label>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('events.show', $event) }}" class="btn btn-back-outline w-100">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </a>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn payment-btn w-100" id="btn-proceed" disabled>
                            Agree and proceed <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </div>

                <p class="consent-hint" id="consent-hint">Tick the box above to continue.</p>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const agreeCheckbox = document.getElementById('agree_waiver');
    const proceedBtn = document.getElementById('btn-proceed');
    const hint = document.getElementById('consent-hint');

    if (agreeCheckbox && proceedBtn) {
        const sync = function () {
            proceedBtn.disabled = !agreeCheckbox.checked;
            if (hint) hint.hidden = agreeCheckbox.checked;
        };

        agreeCheckbox.addEventListener('change', sync);
        sync();
    }
});
</script>
@endpush
@endsection