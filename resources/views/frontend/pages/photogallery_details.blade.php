@extends('frontend.master')

@section('title', (optional($photogallery)->title ?: 'Photo Story') . ' — Gyalchi Sarshog')

@section('main_content')
@php $lang = session('druk_locale', 'dz'); @endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('photogallery') }}" style="color:var(--maroon);font-weight:700;" data-en="Photo Gallery" data-dz="པར་རིས།">{{ $lang === 'dz' ? 'པར་རིས།' : 'Photo Gallery' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-voice-translate>{{ optional($photogallery)->title ?: ($lang === 'dz' ? 'པར་རིས་ལོ་རྒྱུས།' : 'Photo Details') }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    @if($photogallery)
        <div class="druk-article-layout">
            <article class="druk-panel-white" style="padding:1.75rem;">
                <span class="druk-badge-gold" data-en="PHOTO ESSAY" data-dz="པར་རིས་ལོ་རྒྱུས།">{{ $lang === 'dz' ? 'པར་རིས་ལོ་རྒྱུས།' : 'PHOTO ESSAY' }}</span>
                <h2 class="font-display" style="font-size:clamp(1.7rem,3.4vw,2.5rem);margin:0.65rem 0;" data-voice-translate>{{ $photogallery->title }}</h2>
                <div style="font-size:0.82rem;color:var(--muted);margin-bottom:1rem;">
                    ✍ {{ $photogallery->reporter_name }} • {{ optional($photogallery->created_at)->format('d M Y') }}
                </div>
                <img src="{{ asset($photogallery->image) }}" alt="{{ $photogallery->title }}" fetchpriority="high" loading="eager" style="display:block;width:100%;height:auto;border-radius:0.65rem;margin-bottom:1rem;">
                <p class="druk-prose" style="font-size:1.02rem;line-height:1.7;" data-voice-translate>{{ $photogallery->description }}</p>
            </article>

            <aside>
                <div class="druk-sidebar-box">
                    <div class="druk-sidebar-top">
                        <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);" data-en="MORE PHOTOS" data-dz="པར་གཞན།">{{ $lang === 'dz' ? 'པར་གཞན།' : 'MORE PHOTOS' }}</span>
                        <span class="font-dz" style="font-size:0.74rem;color:var(--muted);" data-no-translate>པར་གཞན།</span>
                    </div>
                    @foreach($relatedphotogallery as $rel)
                        <a href="{{ route('photogallery.details', ['id' => $rel->id, 'slug' => \Illuminate\Support\Str::slug($rel->title)]) }}" class="druk-update-item">
                            <span class="druk-update-time" data-en="PHOTO" data-dz="པར།">{{ $lang === 'dz' ? 'པར།' : 'PHOTO' }}</span>
                            <span class="druk-update-headline" data-voice-translate>{{ $rel->title }}</span>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    @else
        <div class="druk-panel-white" style="margin-block:2rem;text-align:center;padding:3rem;">
            <p data-en="This photo essay is currently unavailable." data-dz="པར་རིས་འདི་ད་ལྟོ་ཐོབ་མི་ཚུགས།">{{ $lang === 'dz' ? 'པར་རིས་འདི་ད་ལྟོ་ཐོབ་མི་ཚུགས།' : 'This photo essay is currently unavailable.' }}</p>
            <a href="{{ route('photogallery') }}" class="druk-btn-maroon" data-en="Back to Gallery" data-dz="པར་རིས་ཁང་ནང་ལོག">{{ $lang === 'dz' ? 'པར་རིས་ཁང་ནང་ལོག' : 'Back to Gallery' }}</a>
        </div>
    @endif
</main>
@endsection
