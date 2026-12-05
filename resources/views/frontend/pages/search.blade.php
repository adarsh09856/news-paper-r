@extends('frontend.master')

@section('title', 'Search Stories — Druk Gi Khabar')

@section('main_content')
@php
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
            <li aria-current="page">Search</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <div>
            <div class="druk-section-head">
                <div>
                    <div class="druk-kicker">NEWSROOM ARCHIVE</div>
                    <h2 class="druk-sec-title">
                        {{ request('search') ? 'Results for “' . request('search') . '”' : 'All Dispatches' }}
                    </h2>
                    <div class="druk-sec-dz">གནས་ཚུལ་འཚོལ་ཞིབ།</div>
                </div>
            </div>

            <div class="druk-panel-white" style="margin-bottom:1.5rem;">
                <search>
                    <form action="{{ route('search') }}" method="GET" style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                        <label for="page-search-input" class="visually-hidden">Search articles</label>
                        <input type="search" id="page-search-input" name="search" value="{{ request('search') }}" class="druk-input" style="flex:1;min-width:220px;" placeholder="Search Bhutan headlines, dzongkhags, culture...">
                        <button type="submit" class="druk-btn-maroon">Search Archive</button>
                    </form>
                </search>
            </div>

            <div class="druk-grid-2">
                @forelse($searchnews as $item)
                    <article class="druk-card">
                        <div class="druk-card-media">
                            <a href="{{ $articleUrl($item) }}">
                                <img src="{{ asset(primaryArticleImage($item->image, 'public/uploads/images/bhutan/hero-dzong.webp')) }}" alt="{{ $item->title }}" loading="lazy">
                            </a>
                            <span class="druk-card-cat">{{ strtoupper($item->news_category ?: 'NEWS') }}</span>
                        </div>
                        <div class="druk-card-body">
                            <div class="druk-card-meta">
                                <span>🕒 {{ $item->date ? date('d M Y', strtotime($item->date)) : 'Recent' }}</span>
                                <span>• {{ $item->reporter_name }}</span>
                            </div>
                            <h3 class="druk-card-title">
                                <a href="{{ $articleUrl($item) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="druk-card-excerpt">{{ \Illuminate\Support\Str::limit($item->summary, 115) }}</p>
                            <a href="{{ $articleUrl($item) }}" class="druk-card-link">READ STORY →</a>
                        </div>
                    </article>
                @empty
                    <div class="druk-panel-white" style="grid-column:1/-1;text-align:center;padding:2.5rem;">
                        <p style="margin:0;color:var(--muted);">No articles matched your query. Try another Bhutanese district, festival, or topic.</p>
                    </div>
                @endforelse
            </div>

            @if(method_exists($searchnews, 'links'))
                <div style="margin-top:2rem;">{{ $searchnews->links() }}</div>
            @endif
        </div>

        <aside style="display:flex;flex-direction:column;gap:1.5rem;">
            <div class="druk-sidebar-box">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">MOST READ</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">ཀློག་མང་ཤོས།</span>
                </div>
                @foreach($popularsnews as $pop)
                    <a href="{{ $articleUrl($pop) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ $pop->date ? date('d M', strtotime($pop->date)) : 'TOP' }}</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($pop->title, 65) }}</span>
                    </a>
                @endforeach
            </div>
        </aside>
    </div>
</main>
@endsection
