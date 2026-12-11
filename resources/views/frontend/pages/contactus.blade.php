@extends('frontend.master')

@section('title', 'Contact the Newsroom — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $cKickerEn = newsroomSetting('contact_kicker_en', 'THIMPHU DESK & ADVERTISING');
    $cKickerDz = newsroomSetting('contact_kicker_dz', 'ཐིམ་ཕུག་གསར་འགྱུར་ལས་ཁུངས།');
    $cTitleEn = newsroomSetting('contact_title_en', 'Write to Druk Gi Khabar');
    $cTitleDz = newsroomSetting('contact_title_dz', 'གསར་འགྱུར་ལས་ཁུངས་ལུ་འབྲེལ་བ་འཐབ།');
    $cFormTitleEn = newsroomSetting('contact_form_title_en', 'Send a Message or Advertising Inquiry');
    $cFormTitleDz = newsroomSetting('contact_form_title_dz', 'གློག་འཕྲིན་ཡང་ན་ཚོང་བསྒྲགས་འདྲི་བ་གཏང་ནི།');
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="Contact" data-dz="འབྲེལ་བ།">{{ $lang === 'dz' ? 'འབྲེལ་བ།' : 'Contact' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-section-head">
        <div>
            <div class="druk-kicker" data-en="{{ $cKickerEn }}" data-dz="{{ $cKickerDz }}">{{ $lang === 'dz' ? $cKickerDz : $cKickerEn }}</div>
            <h2 class="druk-sec-title" data-en="{{ $cTitleEn }}" data-dz="{{ $cTitleDz }}">{{ $lang === 'dz' ? $cTitleDz : $cTitleEn }}</h2>
            <div class="druk-sec-dz" data-no-translate>{{ $cKickerDz }}</div>
        </div>
    </div>

    @if(session('message'))
        <div class="druk-alert-success" role="status">{{ session('message') }}</div>
    @endif

    <div class="druk-grid-2" style="align-items:start;">
        <div class="druk-panel-maroon">
            <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.16em;color:var(--gold-light);" data-en="EDITORIAL BUREAUS" data-dz="གསར་འགྱུར་ལས་ཁུངས།">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལས་ཁུངས།' : 'EDITORIAL BUREAUS' }}</div>
            <h3 class="font-display" style="font-size:1.6rem;margin:0.4rem 0 1rem;color:#FFFFFF;">
                {{ optional($company)->name ?: newsroomSetting('masthead_en', 'Gyalchi Sarshog') }}
            </h3>
            <p style="font-size:0.9rem;color:rgba(255,255,255,0.8);line-height:1.6;" data-voice-translate data-en="{{ optional($company)->message ?: 'Reach our Thimphu editors for news tips, public announcements, print subscriptions, and national advertising.' }}">
                {{ optional($company)->message ?: 'Reach our Thimphu editors for news tips, public announcements, print subscriptions, and national advertising.' }}
            </p>
            <div style="display:grid;gap:0.85rem;margin-top:1.25rem;font-size:0.88rem;color:rgba(255,255,255,0.88);">
                <div><strong data-en="Address:" data-dz="ཁ་བྱང་།">{{ $lang === 'dz' ? 'ཁ་བྱང་།' : 'Address:' }}</strong> {{ optional($company)->address_line1 ?: 'Norzin Lam, Thimphu, Bhutan' }} {{ optional($company)->address_line2 }}</div>
                <div><strong data-en="Phone:" data-dz="བརྒྱུད་འཕྲིན།">{{ $lang === 'dz' ? 'བརྒྱུད་འཕྲིན།' : 'Phone:' }}</strong> {{ optional($company)->phone ?: '+975 2 000 000' }}</div>
                <div><strong data-en="Email:" data-dz="གློག་འཕྲིན།">{{ $lang === 'dz' ? 'གློག་འཕྲིན།' : 'Email:' }}</strong> {{ optional($company)->email ?: 'newsroom@gyalchisarshog.com' }}</div>
            </div>
        </div>

        <div class="druk-panel-white" style="padding:1.65rem;">
            <h3 class="font-display" style="font-size:1.4rem;margin:0 0 1rem;" data-en="{{ $cFormTitleEn }}" data-dz="{{ $cFormTitleDz }}">{{ $lang === 'dz' ? $cFormTitleDz : $cFormTitleEn }}</h3>
            <form action="{{ route('contactus.store') }}" method="POST" style="display:grid;gap:0.9rem;">
                @csrf
                <div>
                    <label for="contact-name" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Full Name" data-dz="མིང་ཆ་ཚང་།">{{ $lang === 'dz' ? 'མིང་ཆ་ཚང་།' : 'Full Name' }}</label>
                    <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required class="druk-input" data-en-placeholder="Your name" data-dz-placeholder="ཁྱོད་ཀྱི་མིང་།" placeholder="{{ $lang === 'dz' ? 'ཁྱོད་ཀྱི་མིང་།' : 'Your name' }}">
                    @error('name')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact-email" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Email Address" data-dz="གློག་འཕྲིན་ཁ་བྱང་།">{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Email Address' }}</label>
                    <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required class="druk-input" data-en-placeholder="you@example.bt" data-dz-placeholder="you@example.bt" placeholder="you@example.bt">
                    @error('email')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="contact-website" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Organization / Website (optional)" data-dz="ལས་ཁུངས།">{{ $lang === 'dz' ? 'ལས་ཁུངས།' : 'Organization / Website (optional)' }}</label>
                    <input type="text" id="contact-website" name="website" value="{{ old('website') }}" class="druk-input" data-en-placeholder="Organization or website" data-dz-placeholder="ལས་ཁུངས་ཡང་ན་དྲྭ་ཚིགས།" placeholder="{{ $lang === 'dz' ? 'ལས་ཁུངས་ཡང་ན་དྲྭ་ཚིགས།' : 'Organization or website' }}">
                </div>
                <div>
                    <label for="contact-message" style="font-size:0.8rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Message" data-dz="ལོ་རྒྱུས།">{{ $lang === 'dz' ? 'ལོ་རྒྱུས།' : 'Message' }}</label>
                    <textarea id="contact-message" name="message" required class="druk-input" style="min-height:120px;padding-top:0.65rem;" data-en-placeholder="How can our newsroom assist you?" data-dz-placeholder="ག་ཅི་དོན་ལུ་འབྲེལ་བ་འཐབ་ནི།" placeholder="{{ $lang === 'dz' ? 'ག་ཅི་དོན་ལུ་འབྲེལ་བ་འཐབ་ནི།' : 'How can our newsroom assist you?' }}">{{ old('message') }}</textarea>
                    @error('message')<span style="color:#DC2626;font-size:0.78rem;">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="druk-btn-maroon" data-en="Send Message" data-dz="གློག་འཕྲིན་གཏང་ནི།">{{ $lang === 'dz' ? 'གློག་འཕྲིན་གཏང་ནི།' : 'Send Message' }}</button>
            </form>
        </div>
    </div>
</main>
@endsection
