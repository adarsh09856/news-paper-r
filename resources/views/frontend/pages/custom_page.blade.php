@extends('frontend.master')

@section('title', ($page->title ?? 'Page') . ' — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $pTitleDz = !empty($page->dzongkha_title) ? $page->dzongkha_title : $page->title;
    $pKickerEn = !empty($page->kicker) ? $page->kicker : 'GYALCHI SARSHOG PAGE';
    $pKickerDz = !empty($page->dzongkha_kicker) ? $page->dzongkha_kicker : 'རྒྱལ་སྤྱི་གསར་ཤོག་ཤོག་ལེབ།';
    $hasDualContent = !empty($page->dzongkha_content) && trim(strip_tags((string) $page->dzongkha_content)) !== trim(strip_tags((string) $page->content));
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="{{ $page->title }}" data-dz="{{ $pTitleDz }}">{{ $lang === 'dz' ? $pTitleDz : $page->title }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:clamp(1.25rem,3vw,2rem);">
            <div class="druk-kicker" data-en="{{ $pKickerEn }}" data-dz="{{ $pKickerDz }}">{{ $lang === 'dz' ? $pKickerDz : $pKickerEn }}</div>
            <h1 class="druk-sec-title" data-voice-translate data-en="{{ $page->title }}" data-dz="{{ $pTitleDz }}">{{ $lang === 'dz' ? $pTitleDz : $page->title }}</h1>

            @if(!empty($page->image))
                <figure style="margin:1.35rem 0;border-radius:0.65rem;overflow:hidden;border:1px solid var(--line);">
                    <img src="{{ asset($page->image) }}" alt="{{ $page->title }}" fetchpriority="high" loading="eager" style="display:block;width:100%;height:auto;border-radius:0.65rem;">
                </figure>
            @endif

            <div id="druk-article-body" class="druk-prose-rich">
                @if($hasDualContent)
                    <div data-article-lang="dz" class="font-dz" {{ $lang === 'en' ? 'hidden' : '' }}>
                        {!! nl2br(e(strip_tags((string) $page->dzongkha_content))) !!}
                    </div>
                    <div data-article-lang="en" {{ $lang !== 'en' ? 'hidden' : '' }}>
                        {!! nl2br(e(strip_tags((string) $page->content))) !!}
                    </div>
                @else
                    <div data-voice-translate>{!! nl2br(e(strip_tags((string) $page->content))) !!}</div>
                @endif
            </div>
        </article>

        @include('frontend.partials._editorial_sidebar')
    </div>
</main>
@endsection
