@extends('frontend.master')

@section('title', $blog->title . ' — Druk Gi Khabar Blog')

@section('main_content')
@php
    $blogImg = asset(primaryArticleImage($blog->image, 'public/uploads/images/bhutan/mask-dance.webp'));
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li><span>Essays &amp; Voices</span></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:1.75rem;">
            <span class="druk-badge-gold">{{ strtoupper($blog->category_name ?: 'ESSAY') }} • རྩོམ།</span>
            <h2 class="font-display" style="font-size:clamp(1.75rem,3.6vw,2.6rem);line-height:1.08;margin:0.65rem 0 0;">
                {{ $blog->title }}
            </h2>
            <div style="display:flex;flex-wrap:wrap;gap:1rem;font-size:0.82rem;color:var(--muted);padding-block:0.85rem;margin-block:0.85rem;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
                <span>✍ {{ $blog->author_name ?: 'Druk Editorial' }} ({{ $blog->author_location ?: 'Thimphu' }})</span>
                <span>🕒 {{ $blog->date ? date('d M Y', strtotime($blog->date)) : 'Featured Essay' }}</span>
            </div>

            <figure style="margin:0 0 1.25rem;border-radius:0.5rem;overflow:hidden;border:1px solid var(--line);">
                <img src="{{ $blogImg }}" alt="{{ $blog->title }}" fetchpriority="high" loading="eager" style="width:100%;max-height:420px;object-fit:cover;">
            </figure>

            <div class="druk-prose" style="font-size:1.02rem;line-height:1.75;">
                {!! $blog->description !!}
            </div>
        </article>

        <aside style="display:flex;flex-direction:column;gap:1.5rem;">
            <div class="druk-sidebar-box">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">MORE ESSAYS</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">རྩོམ་སྒྲིག</span>
                </div>
                @foreach($relatedBlogs as $relBlog)
                    <a href="{{ route('blog.details', ['id' => $relBlog->id, 'slug' => \Illuminate\Support\Str::slug($relBlog->title)]) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ $relBlog->date ? date('d M', strtotime($relBlog->date)) : 'READ' }}</span>
                        <span class="druk-update-headline">{{ $relBlog->title }}</span>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>
</main>
@endsection
