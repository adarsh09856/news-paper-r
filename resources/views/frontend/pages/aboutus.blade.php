@extends('frontend.master')

@section('title', 'About Druk Gi Khabar — Bhutan Bilingual Newspaper')

@section('main_content')
@php $lang = session('druk_locale', 'dz'); @endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="About Us" data-dz="ང་བཅས་ཀྱི་སྐོར།">{{ $lang === 'dz' ? 'ང་བཅས་ཀྱི་སྐོར།' : 'About Us' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:clamp(1.25rem,3vw,2rem);">
            <div class="druk-kicker" data-en="ABOUT OUR NEWSPAPER" data-dz="ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།">{{ $lang === 'dz' ? 'ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།' : 'ABOUT OUR NEWSPAPER' }}</div>
            <h2 class="druk-sec-title">{{ newsroomSetting('about_headline', 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།') }}</h2>
            <div class="druk-sec-dz">{{ newsroomSetting('tagline_dz', 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།') }}</div>

            <figure style="margin:1.5rem 0;border-radius:0.5rem;overflow:hidden;border:1px solid var(--line);background:#F4EFE4;">
                <img src="{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}" alt="Tashichho Dzong in Thimphu" fetchpriority="high" loading="eager" style="width:100%;height:auto;max-height:520px;object-fit:contain;object-position:center;margin-inline:auto;">
            </figure>

            <div class="druk-prose-rich">
                <p>{{ newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.') }}</p>
                <blockquote>
                    {{ newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”') }}
                </blockquote>
                <p>{{ newsroomSetting('about_mission', 'With correspondents reporting across Thimphu, Paro, Punakha, Bumthang, Trashigang, Haa, Phuentsholing and Gelephu, Druk Gi Khabar delivers verified daily dispatches in English and Dzongkha, alongside civic investigations, festival calendars and digital e-Paper editions.') }}</p>
                <p>{{ newsroomSetting('about_bureaus_note', 'Independent bilingual journalism anchored in community accountability, cultural stewardship and accessible digital archives for readers inside Bhutan and abroad.') }}</p>
            </div>
        </article>

        @include('frontend.partials._editorial_sidebar')
    </div>
</main>
@endsection
