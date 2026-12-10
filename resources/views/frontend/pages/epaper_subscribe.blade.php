@extends('frontend.master')

@section('title', 'Paid e-Paper Subscription — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $planPrice = newsroomSetting('epaper_plan_price', 'Nu. 500 / Year');
    $planNameEn = newsroomSetting('epaper_plan_name_en', 'Annual Digital e-Paper Subscription');
    $planNameDz = newsroomSetting('epaper_plan_name_dz', 'ལོ་བསྟར་གློག་རིག་ཚགས་པར་མངགས་ཉོ།');
    $payInfoEn = newsroomSetting('epaper_payment_instructions_en', 'Pay Nu. 500 via Bank of Bhutan A/C 100915334 (mBoB / Bank Transfer) and submit your transaction reference below for instant activation.');
    $payInfoDz = newsroomSetting('epaper_payment_instructions_dz', 'འབྲུག་དངུལ་ཁང་རྩིས་ཨང་ 100915334 ཐོག་དངུལ་ཀྲམ་ ༥༠༠ བསྐྱལ་ཞིན་ན་ འོག་གི་འབྱོར་ཨང་བཙུགས་ཏེ་མངགས་ཉོ་འབད་གནང་།');
@endphp

<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="Paid e-Paper Subscription" data-dz="གློག་རིག་ཚགས་པར་མངགས་ཉོ།">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར་མངགས་ཉོ།' : 'Paid e-Paper Subscription' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    @if(session('epaper_error'))
        <div style="background:#FEF2F2;border:1px solid #FCA5A5;color:#991B1B;padding:0.9rem 1.1rem;border-radius:0.45rem;margin-bottom:1.25rem;font-weight:700;">
            🔒 {{ session('epaper_error') }}
        </div>
    @endif
    @if(session('epaper_success'))
        <div class="druk-alert-success" style="margin-bottom:1.25rem;">
            ✓ {{ session('epaper_success') }}
        </div>
    @endif

    @if($hasAccess)
        <div class="druk-panel-white" style="margin-bottom:1.5rem;border:2px solid #059669;background:#ECFDF5;">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;">
                <div>
                    <span class="druk-badge-gold" style="background:#059669;color:#FFFFFF;" data-en="ACTIVE PAID SUBSCRIPTION" data-dz="མངགས་ཉོ་ཆོག་ཐམ་ཡོདཔ།">
                        {{ $lang === 'dz' ? 'མངགས་ཉོ་ཆོག་ཐམ་ཡོདཔ།' : 'ACTIVE PAID SUBSCRIPTION' }}
                    </span>
                    <h2 class="font-display" style="margin:0.4rem 0 0;font-size:1.35rem;color:#065F46;">
                        {{ $activeSub ? ($activeSub->subscriber_name . ' (' . $activeSub->email . ')') : 'Subscriber / Editorial Access Unlocked' }}
                    </h2>
                    @if($activeSub && $activeSub->expires_at)
                        <p style="margin:0.25rem 0 0;font-size:0.85rem;color:#047857;">
                            Valid through: <strong>{{ $activeSub->expires_at->format('d M Y') }}</strong> • All PDF Read &amp; Download editions unlocked.
                        </p>
                    @endif
                </div>
                <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                    <a href="{{ route('home') }}#epaper" class="druk-btn-maroon" data-en="Browse e-Paper Archive →" data-dz="གློག་རིག་ཚགས་པར་ལྟ་བ། →">
                        {{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར་ལྟ་བ། →' : 'Browse e-Paper Archive →' }}
                    </a>
                    @if(session('druk_epaper_subscriber_email'))
                        <form action="{{ route('epaper.subscriber.signout') }}" method="POST">
                            @csrf
                            <button type="submit" class="druk-pill" data-en="Sign Out Subscriber" data-dz="ཕྱིར་འཐོན།">Sign Out Subscriber</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="druk-grid-2" style="gap:1.5rem;margin-bottom:2rem;">
            {{-- Left: Verify Existing Paid Subscriber --}}
            <section class="druk-panel-white">
                <div class="druk-kicker" data-en="EXISTING PAID SUBSCRIBER" data-dz="མངགས་ཉོ་ཟིན་པའི་ཀློག་མི།">
                    {{ $lang === 'dz' ? 'མངགས་ཉོ་ཟིན་པའི་ཀློག་མི།' : 'EXISTING PAID SUBSCRIBER' }}
                </div>
                <h1 class="druk-sec-title" style="font-size:1.45rem;" data-en="Unlock Read &amp; Download Access" data-dz="ཀློག་ནི་དང་ཕབ་ལེན་ཁ་ཕྱེ།">
                    {{ $lang === 'dz' ? 'ཀློག་ནི་དང་ཕབ་ལེན་ཁ་ཕྱེ།' : 'Unlock Read & Download Access' }}
                </h1>
                <p style="font-size:0.88rem;color:var(--muted);margin:0.5rem 0 1.15rem;" data-en="Enter your approved subscription email and phone number to read and download every PDF edition." data-dz="ཁྱེད་ཀྱི་མངགས་ཉོ་གློག་འཕྲིན་ཁ་བྱང་དང་བརྒྱུད་འཕྲིན་ཨང་བཙུགས་ཏེ་PDF ལྷག་ནི་དང་ཕབ་ལེན་འབད།">
                    {{ $lang === 'dz' ? 'ཁྱེད་ཀྱི་མངགས་ཉོ་གློག་འཕྲིན་ཁ་བྱང་དང་བརྒྱུད་འཕྲིན་ཨང་བཙུགས་ཏེ་PDF ལྷག་ནི་དང་ཕབ་ལེན་འབད།' : 'Enter your approved subscription email and phone number to read and download every PDF edition.' }}
                </p>
                <form action="{{ route('epaper.subscriber.access') }}" method="POST" style="display:grid;gap:0.85rem;">
                    @csrf
                    <div>
                        <label for="sub_verify_email" style="font-size:0.78rem;font-weight:800;display:block;margin-bottom:0.25rem;" data-en="Subscribed Email Address" data-dz="གློག་འཕྲིན་ཁ་བྱང་།">{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Subscribed Email Address' }}</label>
                        <input id="sub_verify_email" type="email" name="email" required class="druk-input" placeholder="reader@example.com">
                    </div>
                    <div>
                        <label for="sub_verify_phone" style="font-size:0.78rem;font-weight:800;display:block;margin-bottom:0.25rem;" data-en="Registered Phone (if provided)" data-dz="བརྒྱུད་འཕྲིན་ཨང་།">{{ $lang === 'dz' ? 'བརྒྱུད་འཕྲིན་ཨང་།' : 'Registered Phone (if provided)' }}</label>
                        <input id="sub_verify_phone" type="text" name="phone" class="druk-input" placeholder="+975 ...">
                    </div>
                    <button type="submit" class="druk-btn-maroon" data-en="Verify &amp; Unlock e-Paper →" data-dz="ངོ་སྤྲོད་དང་ཁ་ཕྱེ། →">
                        {{ $lang === 'dz' ? 'ངོ་སྤྲོད་དང་ཁ་ཕྱེ། →' : 'Verify & Unlock e-Paper →' }}
                    </button>
                </form>
            </section>

            {{-- Right: Subscribe / Payment Submission Form --}}
            <section class="druk-panel-white" style="border-top:4px solid var(--gold);">
                <div class="druk-kicker" data-en="NEW PAID SUBSCRIPTION" data-dz="མངགས་ཉོ་གསརཔ།">
                    {{ $lang === 'dz' ? 'མངགས་ཉོ་གསརཔ།' : 'NEW PAID SUBSCRIPTION' }}
                </div>
                <h2 class="druk-sec-title" style="font-size:1.45rem;" data-en="{{ $planNameEn }}" data-dz="{{ $planNameDz }}">
                    {{ $lang === 'dz' ? $planNameDz : $planNameEn }}
                </h2>
                <div style="display:inline-block;background:var(--maroon);color:#FFFFFF;font-weight:900;padding:0.3rem 0.75rem;border-radius:0.3rem;font-size:0.9rem;margin-top:0.5rem;">
                    {{ $planPrice }}
                </div>
                <p style="font-size:0.86rem;color:var(--ink);background:var(--paper);border:1px solid var(--line);border-radius:0.35rem;padding:0.75rem;margin:0.85rem 0;"
                   data-en="{{ $payInfoEn }}"
                   data-dz="{{ $payInfoDz }}">
                    {{ $lang === 'dz' ? $payInfoDz : $payInfoEn }}
                </p>

                <form action="{{ route('epaper.subscribe.store') }}" method="POST" style="display:grid;gap:0.75rem;">
                    @csrf
                    <div style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label for="sub_name" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;">Full Name</label>
                            <input id="sub_name" type="text" name="subscriber_name" required class="druk-input" placeholder="Sonam Dorji">
                        </div>
                        <div>
                            <label for="sub_email" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;">Email Address</label>
                            <input id="sub_email" type="email" name="email" required class="druk-input" placeholder="name@example.com">
                        </div>
                    </div>
                    <div style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label for="sub_phone" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;">Mobile Phone</label>
                            <input id="sub_phone" type="text" name="phone" required class="druk-input" placeholder="17xxxxxx">
                        </div>
                        <div>
                            <label for="sub_method" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;">Payment Method</label>
                            <select id="sub_method" name="payment_method" class="druk-input">
                                <option value="BoB mBoB">BoB mBoB (A/C 100915334)</option>
                                <option value="BNB / TBank / Dk">BNB / TBank / Dk Transfer</option>
                                <option value="Thimphu Office Cash">Thimphu Office Payment</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="sub_ref" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;">Payment Journal / Transaction Reference</label>
                        <input id="sub_ref" type="text" name="payment_reference" required class="druk-input" placeholder="e.g. JR-2026-981234">
                    </div>
                    <button type="submit" class="druk-btn-gold" data-en="Submit Paid Subscription Request" data-dz="མངགས་ཉོ་ཞུ་ཡིག་ཕུལ།">
                        {{ $lang === 'dz' ? 'མངགས་ཉོ་ཞུ་ཡིག་ཕུལ།' : 'Submit Paid Subscription Request' }}
                    </button>
                </form>
            </section>
        </div>
    @endif

    {{-- Editions Catalog --}}
    <section>
        <div class="druk-kicker" data-en="ALL PUBLISHED EDITIONS" data-dz="པར་སྐྲུན་ཟིན་པའི་ཚགས་པར་ཁག">
            {{ $lang === 'dz' ? 'པར་སྐྲུན་ཟིན་པའི་ཚགས་པར་ཁག' : 'ALL PUBLISHED EDITIONS' }}
        </div>
        <h2 class="druk-sec-title" style="margin-bottom:1rem;" data-en="Digital e-Paper Archive" data-dz="གློག་རིག་ཚགས་པར་མཛོད།">
            {{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར་མཛོད།' : 'Digital e-Paper Archive' }}
        </h2>
        <div class="druk-grid-4">
            @foreach($epapers as $epaper)
                @php $epOpen = hasActiveEpaperAccess($epaper); @endphp
                <article class="druk-card">
                    <div class="druk-epaper-cover" style="height:14.5rem;padding:0;overflow:hidden;position:relative;background:#1B1210;">
                        @if(!empty($epaper->cover_image))
                            <img src="{{ asset($epaper->cover_image) }}" alt="{{ $epaper->title }}" loading="lazy" style="width:100%;height:100%;object-fit:contain;object-position:center;background:#1B1210;">
                        @endif
                        <div style="position:absolute;top:0.5rem;right:0.5rem;">
                            @if($epOpen)
                                <span class="druk-badge-gold" style="background:#059669;color:#FFFFFF;">{{ !empty($epaper->is_free) ? 'FREE' : 'UNLOCKED' }}</span>
                            @else
                                <span class="druk-badge-gold">🔒 SUBSCRIBERS</span>
                            @endif
                        </div>
                    </div>
                    <div class="druk-card-body">
                        <div class="druk-card-meta">
                            <span>{{ optional($epaper->edition_date)->format('d M Y') }}</span>
                            <span>• {{ $epaper->pages_count }}P</span>
                        </div>
                        <h3 class="druk-card-title" data-en="{{ $epaper->title }}" data-dz="{{ $epaper->dzongkha_title ?: $epaper->title }}">
                            {{ $lang === 'dz' && !empty($epaper->dzongkha_title) ? $epaper->dzongkha_title : $epaper->title }}
                        </h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;margin-top:0.65rem;">
                            @if($epOpen)
                                <a href="{{ route('epaper.read', $epaper->id) }}" class="druk-btn-maroon" style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="Read PDF" data-dz="ལྷག་ནི།">Read PDF</a>
                                <a href="{{ route('epaper.download', $epaper->id) }}" class="druk-btn-gold" style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="Download PDF" data-dz="ཕབ་ལེན།">Download PDF</a>
                            @else
                                <a href="#sub_name" class="druk-btn-maroon" style="grid-column:1/-1;min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="🔒 Subscribe to Read & Download" data-dz="🔒 ལྷག་དང་ཕབ་ལེན་དོན་ལུ་མངགས་ཉོ་འབད།">
                                    {{ $lang === 'dz' ? '🔒 ལྷག་དང་ཕབ་ལེན་དོན་ལུ་མངགས་ཉོ་འབད།' : '🔒 Subscribe to Read & Download' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</main>
@endsection
