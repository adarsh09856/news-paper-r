@extends('frontend.master')

@section('title', ($newscategorysingle->name ?? 'News') . ' — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $articleUrl = function ($item, $fallbackSlug = null) {
        $slug = !empty($item->news_categoryslug) ? strtolower($item->news_categoryslug) : ($fallbackSlug ? strtolower($fallbackSlug) : 'national-news');
        if (Route::has($slug . '.details')) {
            return route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)]);
        }
        return url('/');
    };
@endphp

<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="{{ $newscategorysingle->name }}" data-dz="{{ $newscategorysingle->dzongkha_name ?: $newscategorysingle->name }}">{{ $lang === 'dz' && !empty($newscategorysingle->dzongkha_name) ? $newscategorysingle->dzongkha_name : $newscategorysingle->name }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <div>
            <div class="druk-section-head">
                <div>
                    <div class="druk-kicker" data-en="NEWSROOM DESK" data-dz="གསར་འགྱུར་སྡེ་ཚན།">{{ $lang === 'dz' ? 'གསར་འགྱུར་སྡེ་ཚན།' : 'NEWSROOM DESK' }}</div>
                    <h2 class="druk-sec-title" data-en="{{ $newscategorysingle->name }}" data-dz="{{ $newscategorysingle->dzongkha_name ?: $newscategorysingle->name }}">{{ $lang === 'dz' && !empty($newscategorysingle->dzongkha_name) ? $newscategorysingle->dzongkha_name : $newscategorysingle->name }}</h2>
                    @if(!empty($newscategorysingle->dzongkha_name))
                        <div class="druk-sec-dz">{{ $newscategorysingle->dzongkha_name }}</div>
                    @endif
                </div>
            </div>

            @if(strtolower((string) $newscategorysingle->slug) === 'announcement')
                @php $deskAds = landscapeAds(); @endphp
                @if($deskAds->isNotEmpty())
                    <section style="margin-bottom:1.75rem;padding-bottom:1.5rem;border-bottom:2px solid var(--line);" aria-label="Featured partner advertisements">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
                            <strong style="font-size:0.85rem;color:var(--maroon);letter-spacing:0.08em;" data-en="PARTNER ADVERTISEMENTS & BANNERS" data-dz="ཚོང་བསྒྲགས་དང་འབོད་བརྡ།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་དང་འབོད་བརྡ།' : 'PARTNER ADVERTISEMENTS & BANNERS' }}</strong>
                            <a href="{{ route('advertisements.index') }}" class="druk-head-action" data-en="Open Ads Directory →" data-dz="ཚོང་བསྒྲགས་ངོས་ལྟ་བ། →">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་ངོས་ལྟ་བ། →' : 'Open Ads Directory →' }}</a>
                        </div>
                        <div class="druk-grid-cards">
                            @foreach($deskAds as $dAd)
                                <a href="{{ route('advertisements.show', $dAd->id) }}" class="druk-card">
                                    <div class="druk-card-media">
                                        <img src="{{ asset($dAd->landscape_image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $dAd->title }}" @if($loop->index >= 2) loading="lazy" @endif decoding="async">
                                    </div>
                                    <div class="druk-card-body">
                                        <span class="druk-badge-gold" style="margin-bottom:0.4rem;" data-en="SPONSOR • OPEN" data-dz="ཁ་ཕྱེ་ལྟ་བ།">{{ $lang === 'dz' ? 'ཁ་ཕྱེ་ལྟ་བ།' : 'SPONSOR • OPEN' }}</span>
                                        <h3 class="druk-card-title" data-en="{{ $dAd->title }}" data-dz="{{ $dAd->dzongkha_title ?: $dAd->title }}">
                                            {{ $lang === 'dz' && !empty($dAd->dzongkha_title) ? $dAd->dzongkha_title : $dAd->title }}
                                        </h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif

            <div class="druk-grid-cards">
                @forelse($allnews as $news)
                    @php
                        $imgUrl = asset(primaryArticleImage($news->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                        $storyHref = $articleUrl($news, $newscategorysingle->slug);
                        $catEnOnly = str_contains(strtolower((string) ($news->news_category ?? $newscategorysingle->name ?? '')), 'english') || str_contains(strtolower((string) $newscategorysingle->slug), 'english');
                    @endphp
                    <article class="druk-card">
                        <div class="druk-card-media">
                            <a href="{{ $storyHref }}">
                                <img src="{{ $imgUrl }}" alt="{{ $news->title }}" @if($loop->index >= 2) loading="lazy" @endif decoding="async" width="460" height="288">
                            </a>
                            <span class="druk-card-cat" data-en="{{ strtoupper($news->news_category ?: $newscategorysingle->name) }}" data-dz="{{ $news->news_category_dz ?: ($newscategorysingle->dzongkha_name ?: strtoupper($news->news_category ?: $newscategorysingle->name)) }}">{{ $lang === 'dz' && ($news->news_category_dz ?: $newscategorysingle->dzongkha_name) ? ($news->news_category_dz ?: $newscategorysingle->dzongkha_name) : strtoupper($news->news_category ?: $newscategorysingle->name) }}</span>
                            <button type="button"
                                    class="druk-bookmark-btn"
                                    data-bookmark-id="{{ $news->id }}"
                                    data-bookmark-title="{{ $news->title }}"
                                    data-bookmark-url="{{ $storyHref }}"
                                    aria-label="Save story {{ $news->title }}"
                                    aria-pressed="false"
                                    title="Save story to reading list">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                            </button>
                        </div>
                        <div class="druk-card-body">
                            <div class="druk-card-meta">
                                <span>🕒 {{ $news->date ? date('d M Y', strtotime($news->date)) : 'Recent' }}</span>
                                <span>• {{ $news->location ?: 'Thimphu' }}</span>
                                <span>• {{ $news->reporter_name }}</span>
                            </div>
                            <h3 class="druk-card-title">
                                <a href="{{ $storyHref }}" data-en="{{ $news->title }}" data-dz="{{ $news->dzongkha_title ?: $news->title }}">{{ $lang === 'dz' && !empty($news->dzongkha_title) ? $news->dzongkha_title : $news->title }}</a>
                            </h3>
                            @if(!empty($news->dzongkha_title))
                                <p class="druk-card-dz">{{ $news->dzongkha_title }}</p>
                            @endif
                            <p class="druk-card-excerpt" data-en="{{ \Illuminate\Support\Str::limit($news->summary, 125) }}" data-dz="{{ \Illuminate\Support\Str::limit($news->dzongkha_summary ?: $news->summary, 125) }}">{{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($news->dzongkha_summary) ? $news->dzongkha_summary : $news->summary, 125) }}</p>
            <div style="margin-top:0.5rem;">
                <a href="{{ $storyHref }}" class="druk-card-link" data-en="READ STORY →" data-dz="གསར་འགྱུར་ལྷག →">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལྷག →' : 'READ STORY →' }}</a>
            </div>
                        </div>
                    </article>
                @empty
                    <div class="druk-panel-white" style="grid-column:1/-1;text-align:center;padding:2.5rem;">
                        <p style="margin:0;color:var(--muted);" data-en="No published stories in {{ $newscategorysingle->name }} yet." data-dz="{{ $newscategorysingle->dzongkha_name ?: $newscategorysingle->name }} སྡེ་ཚན་ནང་ གསར་འགྱུར་སྤེལ་མེད།">
                            {{ $lang === 'dz' ? (($newscategorysingle->dzongkha_name ?: $newscategorysingle->name) . ' སྡེ་ཚན་ནང་ གསར་འགྱུར་སྤེལ་མེད།') : ('No published stories in ' . $newscategorysingle->name . ' yet.') }}
                        </p>
                    </div>
                @endforelse
            </div>

            @if(method_exists($allnews, 'links'))
                <div style="margin-top:2rem;">
                    {{ $allnews->links() }}
                </div>
            @endif
        </div>

        @include('frontend.partials._editorial_sidebar', [
            'sidebarTrending' => $popularallnews,
            'sidebarLatest' => $recentallnews,
            'sidebarPoll' => $activePoll ?? activePoll(),
            'sidebarEpaper' => isset($bhutanEpapersList) ? $bhutanEpapersList->first() : bhutanEpapers()->first(),
            'sidebarAd' => $adSlot ?? advertisement(),
        ])
    </div>
</main>
@endsection
