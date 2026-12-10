@extends('frontend.master')

@section('title', (optional($photogallery)->title ?: 'Photo Story') . ' — Druk Gi Khabar')

@section('main_content')
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('photogallery') }}" style="color:var(--maroon);font-weight:700;">Photo Gallery</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ optional($photogallery)->title ?: 'Photo Details' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    @if($photogallery)
        <div class="druk-article-layout">
            <article class="druk-panel-white" style="padding:1.75rem;">
                <span class="druk-badge-gold">PHOTO ESSAY • པར་རིས།</span>
                <h2 class="font-display" style="font-size:clamp(1.7rem,3.4vw,2.5rem);margin:0.65rem 0;">{{ $photogallery->title }}</h2>
                <div style="font-size:0.82rem;color:var(--muted);margin-bottom:1rem;">
                    ✍ {{ $photogallery->reporter_name }} • {{ optional($photogallery->created_at)->format('d M Y') }}
                </div>
                <img src="{{ asset($photogallery->image) }}" alt="{{ $photogallery->title }}" fetchpriority="high" loading="eager" style="width:100%;max-height:540px;object-fit:contain;object-position:center;background:#F4EFE4;border-radius:0.45rem;margin-bottom:1rem;">
                <p class="druk-prose" style="font-size:1.02rem;line-height:1.7;">{{ $photogallery->description }}</p>
            </article>

            <aside>
                <div class="druk-sidebar-box">
                    <div class="druk-sidebar-top">
                        <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">MORE PHOTOS</span>
                        <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">པར་གཞན།</span>
                    </div>
                    @foreach($relatedphotogallery as $rel)
                        <a href="{{ route('photogallery.details', ['id' => $rel->id, 'slug' => \Illuminate\Support\Str::slug($rel->title)]) }}" class="druk-update-item">
                            <span class="druk-update-time">PHOTO</span>
                            <span class="druk-update-headline">{{ $rel->title }}</span>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    @else
        <div class="druk-panel-white" style="margin-block:2rem;text-align:center;padding:3rem;">
            <p>This photo essay is currently unavailable.</p>
            <a href="{{ route('photogallery') }}" class="druk-btn-maroon">Back to Gallery</a>
        </div>
    @endif
</main>
@endsection
