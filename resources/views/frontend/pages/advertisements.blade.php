@extends('frontend.master')

@section('title', 'Advertisements & Partner Notices — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $adsKickerEn = newsroomSetting('ads_page_kicker_en', 'COMMERCIAL DESK & PUBLIC NOTICES');
    $adsKickerDz = newsroomSetting('ads_page_kicker_dz', 'ཚོང་བསྒྲགས་དང་གཞུང་འབྲེལ་ཁྲོམ་བསྒྲགས།');
    $adsTitleEn = newsroomSetting('ads_page_title_en', 'Featured Advertisements & Tenders');
    $adsTitleDz = newsroomSetting('ads_page_title_dz', 'ཚོང་བསྒྲགས་དང་ཁྲོམ་བསྒྲགས་ཁག');
    $adsCtaEn = newsroomSetting('ads_page_cta_en', 'Book Ad Space');
    $adsCtaDz = newsroomSetting('ads_page_cta_dz', 'ཚོང་བསྒྲགས་འཇོག་ནི།');
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="Advertisements & Tenders" data-dz="ཚོང་བསྒྲགས་དང་འབོད་བརྡ།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་དང་འབོད་བརྡ།' : 'Advertisements & Tenders' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-section-head">
        <div>
            <div class="druk-kicker" data-en="{{ $adsKickerEn }}" data-dz="{{ $adsKickerDz }}">
                {{ $lang === 'dz' ? $adsKickerDz : $adsKickerEn }}
            </div>
            <h1 class="druk-sec-title" data-en="{{ $adsTitleEn }}" data-dz="{{ $adsTitleDz }}">
                {{ $lang === 'dz' ? $adsTitleDz : $adsTitleEn }}
            </h1>
        </div>
        <a href="{{ route('contactus') }}" class="druk-btn-maroon" data-en="{{ $adsCtaEn }}" data-dz="{{ $adsCtaDz }}">
            {{ $lang === 'dz' ? $adsCtaDz : $adsCtaEn }}
        </a>
    </div>

    <div class="druk-grid-cards" style="margin-top:1.25rem;">
        @forelse($ads as $ad)
            <article class="druk-card">
                <a href="{{ route('advertisements.show', $ad->id) }}" class="druk-card-media" style="display:block;">
                    <img src="{{ asset($ad->landscape_image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}"
                         alt="{{ $ad->title ?: 'Partner Advertisement' }}"
                         loading="lazy"
                         decoding="async">
                </a>
                <div class="druk-card-body">
                    <span class="druk-badge-gold" data-en="ADVERTISEMENT" data-dz="ཚོང་བསྒྲགས།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས།' : 'ADVERTISEMENT' }}</span>
                    <h2 class="druk-card-title" style="margin-top:0.55rem;">
                        <a href="{{ route('advertisements.show', $ad->id) }}"
                           data-en="{{ $ad->title ?: 'Partner Advertisement' }}"
                           data-dz="{{ $ad->dzongkha_title ?: ($ad->title ?: 'ཚོང་བསྒྲགས།') }}">
                            {{ $lang === 'dz' && !empty($ad->dzongkha_title) ? $ad->dzongkha_title : ($ad->title ?: 'Partner Advertisement') }}
                        </a>
                    </h2>
                    @if(!empty($ad->description) || !empty($ad->dzongkha_description))
                        <p class="druk-card-excerpt"
                           data-en="{{ \Illuminate\Support\Str::limit(strip_tags((string) $ad->description), 120) }}"
                           data-dz="{{ \Illuminate\Support\Str::limit(strip_tags((string) ($ad->dzongkha_description ?: $ad->description)), 120) }}">
                            {{ $lang === 'dz' && !empty($ad->dzongkha_description)
                                ? \Illuminate\Support\Str::limit(strip_tags($ad->dzongkha_description), 120)
                                : \Illuminate\Support\Str::limit(strip_tags((string) $ad->description), 120) }}
                        </p>
                    @endif
                    <a href="{{ route('advertisements.show', $ad->id) }}" class="druk-card-link" data-en="VIEW FULL NOTICE →" data-dz="ཆ་ཚང་ལྟ་བ། →">
                        {{ $lang === 'dz' ? 'ཆ་ཚང་ལྟ་བ། →' : 'VIEW FULL NOTICE →' }}
                    </a>
                </div>
            </article>
        @empty
            <div class="druk-panel-white" style="grid-column:1/-1;text-align:center;padding:2.5rem;">
                <p style="margin:0;color:var(--muted);" data-en="No active advertisements published yet." data-dz="ད་ལྟོ་ཚོང་བསྒྲགས་སྤེལ་མེད།">No active advertisements published yet.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection
