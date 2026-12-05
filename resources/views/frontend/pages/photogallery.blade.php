@extends('frontend.master')

@section('title', 'Photo Gallery — Druk Gi Khabar')

@section('main_content')
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Photo Gallery</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:2rem 3rem;">
    <div class="druk-section-head">
        <div>
            <div class="druk-kicker">VISUAL STORIES</div>
            <h2 class="druk-sec-title">Photo Gallery</h2>
            <div class="druk-sec-dz">པར་རིས་དང་ལོ་རྒྱུས།</div>
        </div>
    </div>

    <div class="druk-grid-3">
        @foreach($photogalleries as $photo)
            <article class="druk-card">
                <div class="druk-card-media">
                    <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}">
                        <img src="{{ asset($photo->image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $photo->title }}" loading="lazy" width="440" height="250">
                    </a>
                    <span class="druk-card-cat">GALLERY</span>
                </div>
                <div class="druk-card-body">
                    <div class="druk-card-meta">
                        <span>✍ {{ $photo->reporter_name }}</span>
                        <span>• {{ optional($photo->created_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="druk-card-title">
                        <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}">{{ $photo->title }}</a>
                    </h3>
                    <p class="druk-card-excerpt">{{ \Illuminate\Support\Str::limit($photo->description, 100) }}</p>
                    <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}" class="druk-card-link">VIEW PHOTO STORY →</a>
                </div>
            </article>
        @endforeach
    </div>

    @if(method_exists($photogalleries, 'links'))
        <div style="margin-top:2rem;">{{ $photogalleries->links() }}</div>
    @endif
</main>
@endsection
