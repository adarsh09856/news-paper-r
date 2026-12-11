@extends('frontend.master')

@section('title', 'Photo Gallery — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $gKickerEn = newsroomSetting('gallery_kicker_en', 'VISUAL STORIES');
    $gKickerDz = newsroomSetting('gallery_kicker_dz', 'པར་རིས་ལོ་རྒྱུས།');
    $gTitleEn = newsroomSetting('gallery_title_en', 'Photo Gallery');
    $gTitleDz = newsroomSetting('gallery_title_dz', 'པར་རིས་དང་ལོ་རྒྱུས།');
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="{{ $gTitleEn }}" data-dz="{{ $gTitleDz }}">{{ $lang === 'dz' ? $gTitleDz : $gTitleEn }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-section-head">
        <div>
            <div class="druk-kicker" data-en="{{ $gKickerEn }}" data-dz="{{ $gKickerDz }}">{{ $lang === 'dz' ? $gKickerDz : $gKickerEn }}</div>
            <h2 class="druk-sec-title" data-en="{{ $gTitleEn }}" data-dz="{{ $gTitleDz }}">{{ $lang === 'dz' ? $gTitleDz : $gTitleEn }}</h2>
            <div class="druk-sec-dz" data-no-translate>{{ $gTitleDz }}</div>
        </div>
    </div>

    <div class="druk-grid-3">
        @foreach($photogalleries as $photo)
            <article class="druk-card">
                <div class="druk-card-media">
                    <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}">
                        <img src="{{ asset($photo->image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $photo->title }}" loading="lazy" width="440" height="250">
                    </a>
                    <span class="druk-card-cat" data-en="GALLERY" data-dz="པར་རིས།">{{ $lang === 'dz' ? 'པར་རིས།' : 'GALLERY' }}</span>
                </div>
                <div class="druk-card-body">
                    <div class="druk-card-meta">
                        <span>✍ {{ $photo->reporter_name }}</span>
                        <span>• {{ optional($photo->created_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="druk-card-title">
                        <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}" data-voice-translate>{{ $photo->title }}</a>
                    </h3>
                    <p class="druk-card-excerpt" data-voice-translate>{{ \Illuminate\Support\Str::limit($photo->description, 100) }}</p>
                    <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}" class="druk-card-link" data-en="VIEW PHOTO STORY →" data-dz="པར་རིས་ལྟ་བ། →">{{ $lang === 'dz' ? 'པར་རིས་ལྟ་བ། →' : 'VIEW PHOTO STORY →' }}</a>
                </div>
            </article>
        @endforeach
    </div>

    @if(method_exists($photogalleries, 'links'))
        <div style="margin-top:2rem;">{{ $photogalleries->links() }}</div>
    @endif
</main>
@endsection
