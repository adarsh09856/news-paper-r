@extends('frontend.master')

@section('title', ($ad->title ?: 'Advertisement') . ' — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $imgUrl = asset($ad->landscape_image ?: 'public/uploads/images/bhutan/hero-dzong.webp');
    $hasExternalUrl = !empty($ad->target_url) && str_starts_with(trim($ad->target_url), 'http');
@endphp

<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('advertisements.index') }}" style="color:var(--maroon);font-weight:700;" data-en="Advertisements" data-dz="ཚོང་བསྒྲགས།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས།' : 'Advertisements' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ \Illuminate\Support\Str::limit($ad->title ?: 'Advertisement', 50) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <article class="druk-panel-white" style="padding:clamp(1.15rem,2.5vw,2rem);max-width:980px;margin-inline:auto;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.75rem;margin-bottom:0.85rem;">
            <span class="druk-badge-gold" data-en="SPONSORED ADVERTISEMENT & NOTICE" data-dz="ཚོང་བསྒྲགས་དང་ཁྲོམ་བསྒྲགས།">
                {{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་དང་ཁྲོམ་བསྒྲགས།' : 'SPONSORED ADVERTISEMENT & NOTICE' }}
            </span>
            <span style="font-size:0.8rem;color:var(--muted);">
                🕒 {{ optional($ad->updated_at ?? $ad->created_at)->format('d M Y') }}
            </span>
        </div>

        <h1 class="font-display" style="font-size:clamp(1.25rem,2.2vw,1.78rem);line-height:1.3;margin:0 0 1.25rem;color:var(--maroon-deep);"
            data-en="{{ $ad->title ?: 'Partner Advertisement' }}"
            data-dz="{{ $ad->dzongkha_title ?: ($ad->title ?: 'ཚོང་བསྒྲགས།') }}">
            {{ $lang === 'dz' && !empty($ad->dzongkha_title) ? $ad->dzongkha_title : ($ad->title ?: 'Partner Advertisement') }}
        </h1>

        <figure style="margin:0 0 1.5rem;border:1px solid var(--line);border-radius:0.55rem;overflow:hidden;background:#1B1210;">
            <img src="{{ $imgUrl }}"
                 alt="{{ $ad->title ?: 'Advertisement Banner' }}"
                 style="width:100%;height:auto;max-height:760px;object-fit:contain;object-position:center;margin-inline:auto;">
        </figure>

        @if(!empty($ad->description) || !empty($ad->dzongkha_description))
            <div class="druk-prose-rich" style="margin-bottom:1.25rem;"
                 data-en="{{ $ad->description ?: $ad->dzongkha_description }}"
                 data-dz="{{ $ad->dzongkha_description ?: $ad->description }}">
                {!! $lang === 'dz' && !empty($ad->dzongkha_description) ? nl2br(e($ad->dzongkha_description)) : nl2br(e($ad->description ?: $ad->dzongkha_description)) !!}
            </div>
        @endif

        @if(!empty($ad->contact_info))
            <div style="background:var(--paper);border:1px solid var(--line);border-radius:0.4rem;padding:0.85rem 1rem;margin-bottom:1.25rem;font-size:0.9rem;">
                <strong style="color:var(--maroon);" data-en="Contact / Reference:" data-dz="འབྲེལ་བ་འཐབ་ས།">{{ $lang === 'dz' ? 'འབྲེལ་བ་འཐབ་ས།' : 'Contact / Reference:' }}</strong>
                <span>{{ $ad->contact_info }}</span>
            </div>
        @endif

        <div style="display:flex;flex-wrap:wrap;gap:0.75rem;padding-top:1rem;border-top:1px solid var(--line);">
            <a href="{{ route('advertisements.index') }}" class="druk-pill" data-en="← All Advertisements" data-dz="← ཚོང་བསྒྲགས་ཆ་ཚང་།">
                {{ $lang === 'dz' ? '← ཚོང་བསྒྲགས་ཆ་ཚང་།' : '← All Advertisements' }}
            </a>
            @if($hasExternalUrl)
                <a href="{{ $ad->target_url }}" target="_blank" rel="noopener noreferrer" class="druk-btn-gold" data-en="Open Sponsor Link ↗" data-dz="དྲྭ་ཚིགས་ཁ་ཕྱེ། ↗">
                    {{ $lang === 'dz' ? 'དྲྭ་ཚིགས་ཁ་ཕྱེ། ↗' : 'Open Sponsor Link ↗' }}
                </a>
            @endif
            <a href="{{ route('contactus') }}" class="druk-btn-maroon" data-en="Enquire / Place Advertisement" data-dz="ཚོང་བསྒྲགས་འཇོག་ནི།">
                {{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་འཇོག་ནི།' : 'Enquire / Place Advertisement' }}
            </a>
        </div>
    </article>

    @if($otherAds->isNotEmpty())
        <section style="margin-top:2.25rem;max-width:980px;margin-inline:auto;">
            <div class="druk-kicker" data-en="MORE PARTNER NOTICES" data-dz="ཚོང་བསྒྲགས་གཞན།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་གཞན།' : 'MORE PARTNER NOTICES' }}</div>
            <h2 class="druk-sec-title" style="font-size:1.35rem;margin-bottom:1rem;" data-en="Other Active Advertisements" data-dz="གཞན་ཚོང་བསྒྲགས་དང་འབོད་བརྡ།">
                {{ $lang === 'dz' ? 'གཞན་ཚོང་བསྒྲགས་དང་འབོད་བརྡ།' : 'Other Active Advertisements' }}
            </h2>
            <div class="druk-grid-cards">
                @foreach($otherAds as $oAd)
                    <a href="{{ route('advertisements.show', $oAd->id) }}" class="druk-card">
                        <div class="druk-card-media" style="background:#1B1210;">
                            <img src="{{ asset($oAd->landscape_image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $oAd->title }}" style="object-fit:contain;background:#1B1210;">
                        </div>
                        <div class="druk-card-body">
                            <strong class="font-display" style="font-size:0.94rem;color:var(--ink);" data-en="{{ $oAd->title }}" data-dz="{{ $oAd->dzongkha_title ?: $oAd->title }}">
                                {{ $lang === 'dz' && !empty($oAd->dzongkha_title) ? $oAd->dzongkha_title : $oAd->title }}
                            </strong>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
