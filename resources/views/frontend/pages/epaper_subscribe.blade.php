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
    $qrImgUrl = asset(newsroomSetting('epaper_payment_qr', 'public/uploads/images/gyalchi/default-payment-qr.svg'));
    $bankAccount = newsroomSetting('epaper_bank_account', 'Bank of Bhutan • A/C: 100915334 • Gyalchi Sarshog');
    $qrCapEn = newsroomSetting('epaper_qr_caption_en', 'Scan QR with BoB mBoB / BNB mPay / TBank / DK Bank, upload payment screenshot & enter Transaction ID below.');
    $qrCapDz = newsroomSetting('epaper_qr_caption_dz', 'འབྲུག་དངུལ་ཁང་ mBoB / mPay QR འདི་སྐེན་འབད་དེ་ དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་བཙུགས་གནང་།');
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
    @if($errors->any())
        <div style="background:#FEF2F2;border:1px solid #FCA5A5;color:#991B1B;padding:0.9rem 1.1rem;border-radius:0.45rem;margin-bottom:1.25rem;font-size:0.86rem;">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(!$hasAccess && !empty($latestSubRecord) && $latestSubRecord->status !== 'active')
        <div class="druk-panel-white" style="margin-bottom:1.25rem;border-left:4px solid {{ $latestSubRecord->status === 'rejected' ? '#DC2626' : '#D97706' }};">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.85rem;">
                <div style="min-width:0;flex:1 1 240px;">
                    <span class="druk-badge-gold" style="{{ $latestSubRecord->status === 'rejected' ? 'background:#FEE2E2;color:#991B1B;' : 'background:#FEF3C7;color:#92400E;' }}"
                          data-en="{{ $latestSubRecord->status === 'rejected' ? '✗ VERIFICATION REJECTED' : '⏳ PENDING ADMIN VERIFICATION' }}"
                          data-dz="{{ $latestSubRecord->status === 'rejected' ? '✗ དཔྱད་ཞིབ་ངོས་ལེན་མ་འབྱུང་།' : '⏳ བདག་སྐྱོང་དཔྱད་ཞིབ་བསྒུག་བཞིན་པ།' }}">
                        {{ $latestSubRecord->status === 'rejected'
                            ? ($lang === 'dz' ? '✗ དཔྱད་ཞིབ་ངོས་ལེན་མ་འབྱུང་།' : '✗ VERIFICATION REJECTED')
                            : ($lang === 'dz' ? '⏳ བདག་སྐྱོང་དཔྱད་ཞིབ་བསྒུག་བཞིན་པ།' : '⏳ PENDING ADMIN VERIFICATION') }}
                    </span>
                    <div style="font-size:0.9rem;font-weight:700;margin-top:0.35rem;color:var(--ink);">
                        {{ $latestSubRecord->subscriber_name }} ({{ $latestSubRecord->email }}) • TXN: {{ $latestSubRecord->payment_reference }}
                    </div>
                    @php
                        $statusMsgEn = $latestSubRecord->status === 'rejected'
                            ? ($latestSubRecord->admin_notes ?: 'Payment proof could not be verified. Please upload a clear payment screenshot and valid Transaction ID below.')
                            : 'Your QR payment screenshot & Transaction ID are queued for verification. Once Admin activates your account, verify your email on the left to read & download.';
                        $statusMsgDz = $latestSubRecord->status === 'rejected'
                            ? 'དངུལ་སྤྲོད་བདེན་དཔང་ངོས་ལེན་མ་ཚུགས། འོག་ལུ་དངུལ་སྤྲོད་དཔར་གསལ་ཏོག་ཏོ་དང་འབྱོར་ཨང་ཡང་དག་བཙུགས་གནང་།'
                            : 'ཁྱེད་ཀྱི་ QR དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་དེ་ བདག་སྐྱོང་གིས་བརྟག་དཔྱད་འབད་བའི་བསྒང་ཡོད། ཆོག་ཐམ་ཐོབ་པའི་ཤུལ་ གཡོན་ཕྱོགས་ལས་གློག་འཕྲིན་ངོ་སྤྲོད་འབད་གནང་།';
                    @endphp
                    <p style="margin:0.2rem 0 0;font-size:0.82rem;color:var(--muted);" data-en="{{ $statusMsgEn }}" data-dz="{{ $statusMsgDz }}">
                        {{ $lang === 'dz' ? $statusMsgDz : $statusMsgEn }}
                    </p>
                </div>
                @if(!empty($latestSubRecord->payment_screenshot))
                    <a href="{{ asset($latestSubRecord->payment_screenshot) }}" target="_blank" rel="noopener noreferrer" style="flex-shrink:0;">
                        <img src="{{ asset($latestSubRecord->payment_screenshot) }}" alt="Uploaded payment proof" style="width:74px;height:74px;object-fit:cover;border-radius:0.4rem;border:1px solid var(--line);">
                    </a>
                @endif
            </div>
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
                        <p style="margin:0.25rem 0 0;font-size:0.85rem;color:#047857;"
                           data-en="Valid through: {{ $activeSub->expires_at->format('d M Y') }} • All PDF Read & Download editions unlocked."
                           data-dz="དུས་ཡུན་ཚད། {{ $activeSub->expires_at->format('d M Y') }} • PDF ལྷག་ནི་དང་ཕབ་ལེན་ཆ་ཚང་ཁ་ཕྱེ་ཡོད།">
                            {{ $lang === 'dz'
                                ? ('དུས་ཡུན་ཚད། ' . $activeSub->expires_at->format('d M Y') . ' • PDF ལྷག་ནི་དང་ཕབ་ལེན་ཆ་ཚང་ཁ་ཕྱེ་ཡོད།')
                                : ('Valid through: ' . $activeSub->expires_at->format('d M Y') . ' • All PDF Read & Download editions unlocked.') }}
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
                            <button type="submit" class="druk-pill" data-en="Sign Out Subscriber" data-dz="ཕྱིར་འཐོན།">{{ $lang === 'dz' ? 'ཕྱིར་འཐོན།' : 'Sign Out Subscriber' }}</button>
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
                <div class="druk-qr-card">
                    <div class="druk-qr-frame">
                        <img src="{{ $qrImgUrl }}" alt="Scan and Pay QR Code for {{ $bankAccount }}">
                    </div>
                    <div style="flex:1 1 190px;min-width:0;">
                        <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.1em;color:var(--maroon);text-transform:uppercase;" data-en="SCAN &amp; PAY VIA QR" data-dz="QR སྐེན་འབད་དེ་དངུལ་སྤྲོད།">
                            {{ $lang === 'dz' ? 'QR སྐེན་འབད་དེ་དངུལ་སྤྲོད།' : 'SCAN & PAY VIA QR' }}
                        </div>
                        <div style="font-size:0.86rem;font-weight:800;color:var(--ink);margin-top:0.2rem;">{{ $bankAccount }}</div>
                        <p style="font-size:0.8rem;color:var(--muted);margin:0.3rem 0 0;" data-en="{{ $qrCapEn }}" data-dz="{{ $qrCapDz }}">
                            {{ $lang === 'dz' ? $qrCapDz : $qrCapEn }}
                        </p>
                    </div>
                </div>

                <p style="font-size:0.84rem;color:var(--ink);background:var(--paper);border:1px solid var(--line);border-radius:0.35rem;padding:0.7rem;margin:0.75rem 0;"
                   data-en="{{ $payInfoEn }}"
                   data-dz="{{ $payInfoDz }}">
                    {{ $lang === 'dz' ? $payInfoDz : $payInfoEn }}
                </p>

                <form action="{{ route('epaper.subscribe.store') }}" method="POST" enctype="multipart/form-data" style="display:grid;gap:0.75rem;">
                    @csrf
                    <div style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label for="sub_name" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Full Name" data-dz="མིང་ཆ་ཚང་།">{{ $lang === 'dz' ? 'མིང་ཆ་ཚང་།' : 'Full Name' }}</label>
                            <input id="sub_name" type="text" name="subscriber_name" required value="{{ old('subscriber_name') }}" class="druk-input" placeholder="Sonam Dorji">
                        </div>
                        <div>
                            <label for="sub_email" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Email Address" data-dz="གློག་འཕྲིན་ཁ་བྱང་།">{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Email Address' }}</label>
                            <input id="sub_email" type="email" name="email" required value="{{ old('email') }}" class="druk-input" placeholder="name@example.com">
                        </div>
                    </div>
                    <div style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                        <div>
                            <label for="sub_phone" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Mobile Phone" data-dz="བརྒྱུད་འཕྲིན་ཨང་།">{{ $lang === 'dz' ? 'བརྒྱུད་འཕྲིན་ཨང་།' : 'Mobile Phone' }}</label>
                            <input id="sub_phone" type="text" name="phone" required value="{{ old('phone') }}" class="druk-input" placeholder="17xxxxxx">
                        </div>
                        <div>
                            <label for="sub_method" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Payment Method" data-dz="དངུལ་སྤྲོད་ཐབས་ལམ།">{{ $lang === 'dz' ? 'དངུལ་སྤྲོད་ཐབས་ལམ།' : 'Payment Method' }}</label>
                            <select id="sub_method" name="payment_method" class="druk-input">
                                <option value="BoB mBoB QR">BoB mBoB QR</option>
                                <option value="BNB mPay QR">BNB / mPay QR</option>
                                <option value="TBank / DK QR">TBank / DK / Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="sub_ref" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Transaction ID / Journal Number *" data-dz="འབྱོར་ཨང་ / Transaction ID *">{{ $lang === 'dz' ? 'འབྱོར་ཨང་ / Transaction ID *' : 'Transaction ID / Journal Number *' }}</label>
                        <input id="sub_ref" type="text" name="payment_reference" required value="{{ old('payment_reference') }}" class="druk-input" placeholder="e.g. JR-2026-981234">
                    </div>
                    <div>
                        <label for="sub_ss" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.2rem;" data-en="Upload Payment Screenshot (SS) *" data-dz="དངུལ་སྤྲོད་པར་ (Screenshot) *">{{ $lang === 'dz' ? 'དངུལ་སྤྲོད་པར་ (Screenshot) *' : 'Upload Payment Screenshot (SS) *' }}</label>
                        <input id="sub_ss" type="file" name="payment_screenshot" required accept="image/*" class="druk-input" style="padding:0.45rem;" onchange="var f=this.files&&this.files[0];var w=document.getElementById('druk-ss-preview-wrap');if(f&&w){w.innerHTML='<img src=&quot;'+URL.createObjectURL(f)+'&quot; alt=&quot;Payment screenshot preview&quot; style=&quot;max-height:140px;width:auto;border-radius:0.4rem;border:1px solid var(--line);&quot;>';w.hidden=false;}">
                        <div id="druk-ss-preview-wrap" hidden style="margin-top:0.5rem;"></div>
                    </div>
                    <button type="submit" class="druk-btn-gold" data-en="Submit QR Payment Proof &amp; Transaction ID" data-dz="དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་ཕུལ།">
                        {{ $lang === 'dz' ? 'དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་ཕུལ།' : 'Submit QR Payment Proof & Transaction ID' }}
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
                    <div class="druk-epaper-cover">
                        @if(!empty($epaper->cover_image))
                            <img src="{{ asset($epaper->cover_image) }}" alt="{{ $epaper->title }}" decoding="async">
                        @endif
                        <div style="position:absolute;top:0.5rem;right:0.5rem;z-index:2;">
                            @if($epOpen)
                                <span class="druk-badge-gold" style="background:#059669;color:#FFFFFF;" data-en="{{ !empty($epaper->is_free) ? 'FREE' : 'UNLOCKED' }}" data-dz="{{ !empty($epaper->is_free) ? 'རིན་མེད།' : 'ཁ་ཕྱེ་ཡོད།' }}">{{ $lang === 'dz' ? (!empty($epaper->is_free) ? 'རིན་མེད།' : 'ཁ་ཕྱེ་ཡོད།') : (!empty($epaper->is_free) ? 'FREE' : 'UNLOCKED') }}</span>
                            @else
                                <span class="druk-badge-gold" data-en="🔒 SUBSCRIBERS" data-dz="🔒 མངགས་ཉོ་བ།">{{ $lang === 'dz' ? '🔒 མངགས་ཉོ་བ།' : '🔒 SUBSCRIBERS' }}</span>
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
                                <a href="{{ route('epaper.read', $epaper->id) }}" class="druk-btn-maroon" style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="Read PDF" data-dz="ལྷག་ནི།">{{ $lang === 'dz' ? 'ལྷག་ནི།' : 'Read PDF' }}</a>
                                <a href="{{ route('epaper.download', $epaper->id) }}" class="druk-btn-gold" style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="Download PDF" data-dz="ཕབ་ལེན།">{{ $lang === 'dz' ? 'ཕབ་ལེན།' : 'Download PDF' }}</a>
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
