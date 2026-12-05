@extends('frontend.master')

@section('meta_content')
    @php $leadImg = asset(primaryArticleImage($getnews->image, 'public/uploads/images/bhutan/hero-dzong.webp')); @endphp
    <meta name="keywords" content="{{ $getnews->meta_keyword }}">
    <meta name="title" content="{{ $getnews->title }}">
    <meta name="description" content="{{ $getnews->meta_description }}">
    <meta name="author" content="{{ $getnews->reporter_name }}">
    <meta property="og:title" content="{{ $getnews->title }}">
    <meta property="og:description" content="{{ $getnews->meta_description }}">
    <meta property="og:image" content="{{ $leadImg }}">
@endsection

@section('title', $getnews->title . ' — Druk Gi Khabar')

@section('main_content')
@php
    $catSlug = strtolower($getnews->news_categoryslug ?: 'national-news');
    $catUrl = Route::has($catSlug) ? route($catSlug, [$getnews->news_category]) : route('home');
    $leadImg = asset(primaryArticleImage($getnews->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
    $articleUrl = function ($item) {
        $slug = !empty($item->news_categoryslug) ? strtolower($item->news_categoryslug) : 'national-news';
        return Route::has($slug . '.details')
            ? route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)])
            : url('/');
    };
@endphp

<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ $catUrl }}" style="color:var(--maroon);font-weight:700;">{{ $getnews->news_category }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ \Illuminate\Support\Str::limit($getnews->title, 55) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:1.75rem;">
            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;margin-bottom:0.75rem;">
                <span class="druk-badge-gold">{{ strtoupper($getnews->news_category) }}</span>
                @if(!empty($getnews->location))
                    <span style="font-size:0.75rem;font-weight:800;color:var(--maroon);">📍 {{ $getnews->location }}</span>
                @endif
            </div>

            <h2 class="font-display" style="font-size:clamp(1.75rem,3.6vw,2.75rem);line-height:1.08;margin:0;"
                data-en="{{ $getnews->title }}"
                data-dz="{{ $getnews->dzongkha_title ?: $getnews->title }}">
                {{ session('druk_locale') === 'dz' && !empty($getnews->dzongkha_title) ? $getnews->dzongkha_title : $getnews->title }}
            </h2>

            @if(!empty($getnews->dzongkha_title))
                <p class="font-dz" style="color:var(--gold-ink);font-size:1.2rem;margin:0.55rem 0 0;">
                    {{ $getnews->dzongkha_title }}
                </p>
            @endif
            @if(!empty($getnews->dzongkha_summary))
                <p class="font-dz" style="color:var(--muted);font-size:0.95rem;margin:0.35rem 0 0;">
                    {{ $getnews->dzongkha_summary }}
                </p>
            @endif

            <div style="display:flex;flex-wrap:wrap;gap:1rem;font-size:0.82rem;color:var(--muted);padding-block:0.9rem;margin-block:0.9rem;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
                <span>✍ By <strong>{{ $getnews->reporter_name }}</strong></span>
                <span>🕒 {{ $getnews->date ? date('d M Y', strtotime($getnews->date)) : 'Published' }}</span>
                <span>👁 {{ number_format((int) $getnews->viewers) }} reads</span>
            </div>

            <figure style="margin:0 0 1.35rem;border-radius:0.5rem;overflow:hidden;border:1px solid var(--line);">
                <img src="{{ $leadImg }}" alt="{{ $getnews->title }}" fetchpriority="high" loading="eager" style="width:100%;max-height:460px;object-fit:cover;">
                @if(!empty($getnews->summary))
                    <figcaption style="background:var(--paper);padding:0.75rem 1rem;font-size:0.84rem;color:var(--muted);border-top:1px solid var(--line);">
                        {{ $getnews->summary }}
                    </figcaption>
                @endif
            </figure>

            <div class="druk-prose" style="font-size:1.02rem;line-height:1.75;color:var(--ink);">
                {!! $getnews->description !!}
            </div>

            {{-- Related Stories --}}
            @if($relatedgetsnews->isNotEmpty())
                <div style="margin-top:2.25rem;padding-top:1.5rem;border-top:1px solid var(--line);">
                    <div class="druk-kicker">RELATED COVERAGE</div>
                    <h3 class="font-display" style="font-size:1.4rem;margin:0.25rem 0 1rem;">More from {{ $getnews->news_category }}</h3>
                    <div class="druk-grid-3">
                        @foreach($relatedgetsnews as $rel)
                            <a href="{{ $articleUrl($rel) }}" class="druk-card">
                                <div class="druk-card-media" style="height:8.5rem;">
                                    <img src="{{ asset(primaryArticleImage($rel->image, 'public/uploads/images/bhutan/mask-dance.webp')) }}" alt="{{ $rel->title }}" loading="lazy">
                                </div>
                                <div class="druk-card-body" style="padding:0.85rem;">
                                    <strong class="font-display" style="font-size:0.96rem;line-height:1.25;">{{ $rel->title }}</strong>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Reader Comments --}}
            @if(newsroomFeature('enable_reader_comments', true))
                <section style="margin-top:2.25rem;padding-top:1.5rem;border-top:1px solid var(--line);" aria-label="Reader comments">
                    <h3 class="font-display" style="font-size:1.4rem;margin:0 0 1rem;">
                        Reader Voices ({{ $newscomments->total() }})
                    </h3>

                    @if(session('comment_success'))
                        <div class="druk-alert-success" role="status">{{ session('comment_success') }}</div>
                    @endif

                    <div style="display:grid;gap:0.85rem;margin-bottom:1.5rem;">
                        @forelse($newscomments as $comment)
                            <div style="background:var(--paper);border:1px solid var(--line);border-radius:0.4rem;padding:0.9rem 1rem;">
                                <div style="display:flex;justify-content:space-between;font-size:0.78rem;color:var(--muted);">
                                    <strong style="color:var(--maroon);">{{ $comment->name }}</strong>
                                    <span>{{ optional($comment->created_at)->format('d M Y') }}</span>
                                </div>
                                <p style="margin:0.35rem 0 0;font-size:0.9rem;">{{ $comment->comment }}</p>
                                @if(!empty($comment->editor_reply))
                                    <div style="margin-top:0.65rem;border-left:4px solid var(--gold);background:#FFFFFF;padding:0.55rem 0.85rem;">
                                        <strong style="font-size:0.76rem;color:var(--maroon);">{{ $comment->replied_by ?: 'Editor’s reply' }}</strong>
                                        <p style="margin:0.2rem 0 0;font-size:0.85rem;">{{ $comment->editor_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p style="font-size:0.86rem;color:var(--muted);margin:0;">Be the first reader to comment on this report.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('news.comment', $getnews->id) }}" method="POST" style="background:var(--paper);border:1px solid var(--line);border-radius:0.45rem;padding:1.15rem;">
                        @csrf
                        <strong style="display:block;margin-bottom:0.75rem;color:var(--maroon);">Add a comment</strong>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;margin-bottom:0.65rem;">
                            <div>
                                <label for="comment-name" class="visually-hidden">Your Name</label>
                                <input type="text" id="comment-name" name="name" required class="druk-input" placeholder="Your Name">
                            </div>
                            <div>
                                <label for="comment-email" class="visually-hidden">Your Email</label>
                                <input type="email" id="comment-email" name="email" required class="druk-input" placeholder="Your Email">
                            </div>
                        </div>
                        <div style="margin-bottom:0.65rem;">
                            <label for="comment-text" class="visually-hidden">Your Comment</label>
                            <textarea id="comment-text" name="comment" required class="druk-input" style="min-height:86px;padding-top:0.55rem;" placeholder="Share your perspective..."></textarea>
                        </div>
                        <button type="submit" class="druk-btn-maroon">Publish Comment</button>
                    </form>
                </section>
            @endif
        </article>

        <aside style="display:flex;flex-direction:column;gap:1.5rem;" aria-label="Story sidebar">
            <div class="druk-sidebar-box">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">TRENDING DISPATCHES</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">གསར་འགྱུར།</span>
                </div>
                @foreach(popularsnews()->take(5) as $pop)
                    <a href="{{ $articleUrl($pop) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ number_format((int) $pop->viewers) }}</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($pop->title, 62) }}</span>
                    </a>
                @endforeach
            </div>

            @if(newsroomFeature('enable_epaper_section', true))
                @php $topPaper = bhutanEpapers()->first(); @endphp
                @if($topPaper)
                    <div class="druk-panel-maroon">
                        <div style="font-size:0.68rem;color:var(--gold-light);font-weight:800;letter-spacing:0.16em;">PRINT EDITION • PDF</div>
                        <h3 class="font-display" style="font-size:1.35rem;margin:0.35rem 0;color:#FFFFFF;">{{ $topPaper->title }}</h3>
                        <p style="font-size:0.82rem;color:rgba(255,255,255,0.78);margin:0 0 0.85rem;">{{ $topPaper->pages_count }} pages • {{ $topPaper->language_label }}</p>
                        <a href="{{ route('home') }}#epaper" class="druk-btn-gold">Open Today’s e-Paper</a>
                    </div>
                @endif
            @endif
        </aside>
    </div>
</main>
@endsection
