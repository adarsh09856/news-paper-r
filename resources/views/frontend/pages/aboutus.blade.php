@extends('frontend.master')

@section('title', 'About Druk Gi Khabar — Bhutan Bilingual Newspaper')

@section('main_content')
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">About Us</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <article class="druk-panel-white" style="padding:2rem;">
        <div class="druk-kicker">ABOUT OUR NEWSPAPER</div>
        <h2 class="druk-sec-title">Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།</h2>
        <div class="druk-sec-dz">བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།</div>

        <figure style="margin:1.5rem 0;border-radius:0.5rem;overflow:hidden;border:1px solid var(--line);">
            <img src="{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}" alt="Tashichho Dzong in Thimphu" fetchpriority="high" loading="eager" style="width:100%;max-height:420px;object-fit:cover;">
        </figure>

        <div class="druk-prose" style="font-size:1.02rem;line-height:1.75;">
            <p>{{ newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.') }}</p>
            <blockquote style="margin:1.5rem 0;border-left:4px solid var(--gold);background:var(--paper);padding:1rem 1.25rem;font-family:var(--font-display);font-style:italic;font-size:1.15rem;">
                {{ newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”') }}
            </blockquote>
            <p>With correspondents reporting from Thimphu, Paro, Punakha, Bumthang and neighboring dzongkhags, Druk Gi Khabar delivers verified daily dispatches in English and Dzongkha, alongside festival guides, agricultural reports, and digital e-Paper editions.</p>
        </div>
    </article>
</main>
@endsection
