@extends('frontend.master')

@section('title', 'About Gyalchi Sarshog — Bhutan Bilingual Newspaper')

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
            @php
                $aboutKickerEn = newsroomSetting('about_kicker_en', 'ABOUT OUR NEWSPAPER');
                $aboutKickerDz = newsroomSetting('about_kicker_dz', 'ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།');
                $aboutTitleEn = newsroomSetting('about_headline', 'Gyalchi Sarshog • རྒྱལ་སྤྱི་གསར་ཤོག།');
                $aboutTitleDz = newsroomSetting('about_headline_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག • ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།');
                $aboutImg = newsroomSetting('about_lead_image', 'public/uploads/images/bhutan/hero-dzong.webp');
                $aboutBodyEn = newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.');
                $aboutBodyDz = newsroomSetting('editor_body_dz', 'ང་བཅས་ཀྱི་ཁས་བླངས་དེ་འཇམ་ཏོང་ཏོ་ཨིན། གནས་ཚུལ་གསལ་ཏོག་ཏོ་དང་ ལམ་སྲོལ་ལུ་གུས་བཀུར་ དེ་ལས་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་གྱི་ ཀློག་པ་པོ་ཚུ་གི་བསམ་འཆར་ལུ་ གོ་སྐབས་སྤྲོད་ནི་དེ་ཨིན།');
                $aboutQuoteEn = newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”');
                $aboutQuoteDz = newsroomSetting('editor_quote_dz', '“གསར་འགྱུར་བཟང་པོ་དེ་ རྒྱལ་ས་ལྟེ་བ་རྐྱངམ་གཅིག་མེན་པར་ གཡུས་ཚན་དང་སློབ་ཁང་ ཚོང་འདུས་ཚུ་ལས་ འགོ་བཙུགསཔ་ཨིན།”');
                $aboutMissionEn = newsroomSetting('about_mission', 'With correspondents reporting across Thimphu, Paro, Punakha, Bumthang, Trashigang, Haa, Phuentsholing and Gelephu, Druk Gi Khabar delivers verified daily dispatches in English and Dzongkha, alongside civic investigations, festival calendars and digital e-Paper editions.');
                $aboutMissionDz = newsroomSetting('about_mission_dz', '');
                $aboutNoteEn = newsroomSetting('about_bureaus_note', 'Independent bilingual journalism anchored in community accountability, cultural stewardship and accessible digital archives for readers inside Bhutan and abroad.');
                $aboutNoteDz = newsroomSetting('about_bureaus_note_dz', '');
            @endphp
            <div class="druk-kicker" data-en="{{ $aboutKickerEn }}" data-dz="{{ $aboutKickerDz }}">{{ $lang === 'dz' ? $aboutKickerDz : $aboutKickerEn }}</div>
            <h2 class="druk-sec-title" data-en="{{ $aboutTitleEn }}" data-dz="{{ $aboutTitleDz }}">{{ $lang === 'dz' ? $aboutTitleDz : $aboutTitleEn }}</h2>
            <div class="druk-sec-dz" data-no-translate>{{ newsroomSetting('tagline_dz', 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།') }}</div>

            <figure style="margin:1.5rem 0;border-radius:0.65rem;overflow:hidden;border:1px solid var(--line);">
                <img src="{{ asset($aboutImg ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $aboutTitleEn }}" fetchpriority="high" loading="eager" style="display:block;width:100%;height:auto;border-radius:0.65rem;">
            </figure>

            <div class="druk-prose-rich">
                <p data-en="{{ $aboutBodyEn }}" data-dz="{{ $aboutBodyDz }}">{{ $lang === 'dz' ? $aboutBodyDz : $aboutBodyEn }}</p>
                <blockquote data-en="{{ $aboutQuoteEn }}" data-dz="{{ $aboutQuoteDz }}">
                    {{ $lang === 'dz' ? $aboutQuoteDz : $aboutQuoteEn }}
                </blockquote>
                <p data-voice-translate data-en="{{ $aboutMissionEn }}" data-dz="{{ $aboutMissionDz ?: $aboutMissionEn }}">
                    {{ ($lang === 'dz' && !empty($aboutMissionDz)) ? $aboutMissionDz : $aboutMissionEn }}
                </p>
                <p data-voice-translate data-en="{{ $aboutNoteEn }}" data-dz="{{ $aboutNoteDz ?: $aboutNoteEn }}">
                    {{ ($lang === 'dz' && !empty($aboutNoteDz)) ? $aboutNoteDz : $aboutNoteEn }}
                </p>
            </div>
        </article>

        @include('frontend.partials._editorial_sidebar')
    </div>
</main>
@endsection
