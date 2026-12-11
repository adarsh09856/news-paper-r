@extends('frontend.master')

@section('title', 'Search Archive — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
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
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="Search Archive" data-dz="གནས་ཚུལ་འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'གནས་ཚུལ་འཚོལ་ཞིབ།' : 'Search Archive' }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <div>
            <div class="druk-section-head">
                <div>
                    <div class="druk-kicker" data-en="NEWSROOM ARCHIVE" data-dz="མཛོད་ཁང་འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'མཛོད་ཁང་འཚོལ་ཞིབ།' : 'NEWSROOM ARCHIVE' }}</div>
                    <h2 class="druk-sec-title"
                        data-en="{{ request('search') ? 'Results for “' . request('search') . '”' : 'All Dispatches' }}"
                        data-dz="{{ request('search') ? '“' . request('search') . '” འཚོལ་ཞིབ་གྲུབ་འབྲས།' : 'གནས་ཚུལ་ཆ་ཚང་།' }}">
                        {{ $lang === 'dz'
                            ? (request('search') ? '“' . request('search') . '” འཚོལ་ཞིབ་གྲུབ་འབྲས།' : 'གནས་ཚུལ་ཆ་ཚང་།')
                            : (request('search') ? 'Results for “' . request('search') . '”' : 'All Dispatches') }}
                    </h2>
                    <div class="druk-sec-dz" data-no-translate>གནས་ཚུལ་འཚོལ་ཞིབ།</div>
                </div>
            </div>

            <div class="druk-panel-white" style="margin-bottom:1.5rem;">
                <search>
                    <form action="{{ route('search') }}" method="GET" style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                        <label for="page-search-input" class="visually-hidden" data-en="Search articles" data-dz="གསར་འགྱུར་འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'གསར་འགྱུར་འཚོལ་ཞིབ།' : 'Search articles' }}</label>
                        <input type="search" id="page-search-input" name="search" value="{{ request('search') }}" class="druk-input" style="flex:1 1 200px;min-width:0;" data-en-placeholder="Search headlines, Dzongkha titles, or districts (e.g. Paro, Punakha)..." data-dz-placeholder="གསར་འགྱུར་དང་རྫོང་ཁག་འཚོལ་ཞིབ།..." placeholder="{{ $lang === 'dz' ? 'གསར་འགྱུར་དང་རྫོང་ཁག་འཚོལ་ཞིབ།...' : 'Search headlines, Dzongkha titles, or districts (e.g. Paro, Punakha)...' }}">
                        <button type="submit" class="druk-btn-maroon" data-en="Search Archive" data-dz="འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'འཚོལ་ཞིབ།' : 'Search Archive' }}</button>
                    </form>
                </search>
            </div>

            <div class="druk-grid-cards">
                @forelse($searchnews as $item)
                    @php $itemHref = $articleUrl($item); @endphp
                    <article class="druk-card">
                        <div class="druk-card-media">
                            <a href="{{ $itemHref }}">
                                <img src="{{ asset(primaryArticleImage($item->image, 'public/uploads/images/bhutan/hero-dzong.webp')) }}" alt="{{ $item->title }}" loading="lazy" width="460" height="260">
                            </a>
                            <span class="druk-card-cat" data-en="{{ strtoupper($item->news_category ?: 'NEWS') }}" data-dz="{{ $item->news_category_dz ?: strtoupper($item->news_category ?: 'NEWS') }}">{{ $lang === 'dz' ? ($item->news_category_dz ?: strtoupper($item->news_category ?: 'NEWS')) : strtoupper($item->news_category ?: 'NEWS') }}</span>
                            <button type="button"
                                    class="druk-bookmark-btn"
                                    data-bookmark-id="{{ $item->id }}"
                                    data-bookmark-title="{{ $item->title }}"
                                    data-bookmark-url="{{ $itemHref }}"
                                    aria-label="Save story {{ $item->title }}"
                                    aria-pressed="false"
                                    title="Save story to reading list">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                            </button>
                        </div>
                        <div class="druk-card-body">
                            <div class="druk-card-meta">
                                <span>🕒 {{ $item->date ? date('d M Y', strtotime($item->date)) : 'Recent' }}</span>
                                <span>• {{ $item->location ?: 'Bhutan' }}</span>
                                <span>• {{ $item->reporter_name }}</span>
                            </div>
                            <h3 class="druk-card-title">
                                <a href="{{ $itemHref }}" data-en="{{ $item->title }}" data-dz="{{ $item->dzongkha_title ?: $item->title }}">{{ $lang === 'dz' && !empty($item->dzongkha_title) ? $item->dzongkha_title : $item->title }}</a>
                            </h3>
                            @if(!empty($item->dzongkha_title))
                                <p class="druk-card-dz">{{ $item->dzongkha_title }}</p>
                            @endif
                            <p class="druk-card-excerpt" data-voice-translate data-en="{{ \Illuminate\Support\Str::limit($item->summary, 115) }}" data-dz="{{ \Illuminate\Support\Str::limit($item->dzongkha_summary ?: $item->summary, 115) }}">{{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($item->dzongkha_summary) ? $item->dzongkha_summary : $item->summary, 115) }}</p>
                            <a href="{{ $itemHref }}" class="druk-card-link" data-en="READ STORY →" data-dz="གསར་འགྱུར་ལྷག →">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལྷག →' : 'READ STORY →' }}</a>
                        </div>
                    </article>
                @empty
                    <div class="druk-panel-white" style="grid-column:1/-1;text-align:center;padding:2.5rem;">
                        <p style="margin:0;color:var(--muted);" data-en="No articles matched your query. Try another Bhutanese district, festival, or topic." data-dz="ཁྱེད་ཀྱིས་འཚོལ་ཞིབ་འབད་མི་ གནས་ཚུལ་མིན་འདུག">{{ $lang === 'dz' ? 'ཁྱེད་ཀྱིས་འཚོལ་ཞིབ་འབད་མི་ གནས་ཚུལ་མིན་འདུག' : 'No articles matched your query. Try another Bhutanese district, festival, or topic.' }}</p>
                    </div>
                @endforelse
            </div>

            @if(method_exists($searchnews, 'links'))
                <div style="margin-top:2rem;">{{ $searchnews->links() }}</div>
            @endif
        </div>

        @include('frontend.partials._editorial_sidebar', [
            'sidebarTrending' => $popularsnews,
            'sidebarLatest' => $recentnews,
        ])
    </div>
</main>
@endsection
