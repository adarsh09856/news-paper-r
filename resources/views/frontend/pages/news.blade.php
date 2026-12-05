@extends('frontend.master')

@section('title', ($newscategorysingle->name ?? 'News') . ' — Druk Gi Khabar')

@section('main_content')
@php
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
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;">Home</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ $newscategorysingle->name }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <div>
            <div class="druk-section-head">
                <div>
                    <div class="druk-kicker" data-en="CATEGORY ARCHIVE" data-dz="སྡེ་ཚན་མཛོད་ཁང་།">CATEGORY ARCHIVE</div>
                    <h2 class="druk-sec-title" data-en="{{ $newscategorysingle->name }}" data-dz="{{ $newscategorysingle->dzongkha_name ?: $newscategorysingle->name }}">{{ session('druk_locale') === 'dz' && !empty($newscategorysingle->dzongkha_name) ? $newscategorysingle->dzongkha_name : $newscategorysingle->name }}</h2>
                    @if(!empty($newscategorysingle->dzongkha_name))
                        <div class="druk-sec-dz">{{ $newscategorysingle->dzongkha_name }}</div>
                    @endif
                </div>
            </div>

            <div class="druk-grid-2">
                @forelse($allnews as $news)
                    @php
                        $imgUrl = asset(primaryArticleImage($news->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                    @endphp
                    <article class="druk-card">
                        <div class="druk-card-media">
                            <a href="{{ $articleUrl($news, $newscategorysingle->slug) }}">
                                <img src="{{ $imgUrl }}" alt="{{ $news->title }}" loading="lazy" width="460" height="260">
                            </a>
                            <span class="druk-card-cat">{{ strtoupper($news->news_category ?: $newscategorysingle->name) }}</span>
                        </div>
                        <div class="druk-card-body">
                            <div class="druk-card-meta">
                                <span>🕒 {{ $news->date ? date('d M Y', strtotime($news->date)) : 'Recent' }}</span>
                                <span>• {{ $news->location ?: 'Thimphu' }}</span>
                                <span>• {{ $news->reporter_name }}</span>
                            </div>
                            <h3 class="druk-card-title">
                                <a href="{{ $articleUrl($news, $newscategorysingle->slug) }}" data-en="{{ $news->title }}" data-dz="{{ $news->dzongkha_title ?: $news->title }}">{{ session('druk_locale') === 'dz' && !empty($news->dzongkha_title) ? $news->dzongkha_title : $news->title }}</a>
                            </h3>
                            @if(!empty($news->dzongkha_title))
                                <p class="druk-card-dz">{{ $news->dzongkha_title }}</p>
                            @endif
                            <p class="druk-card-excerpt" data-en="{{ \Illuminate\Support\Str::limit($news->summary, 125) }}" data-dz="{{ \Illuminate\Support\Str::limit($news->dzongkha_summary ?: $news->summary, 125) }}">{{ \Illuminate\Support\Str::limit($news->summary, 125) }}</p>
                            <a href="{{ $articleUrl($news, $newscategorysingle->slug) }}" class="druk-card-link" data-en="READ STORY →" data-dz="ལོ་རྒྱུས་ཀློག་པ། →">READ STORY →</a>
                        </div>
                    </article>
                @empty
                    <div class="druk-panel-white" style="grid-column:1/-1;text-align:center;padding:2.5rem;">
                        <p style="margin:0;color:var(--muted);">No published stories in {{ $newscategorysingle->name }} yet.</p>
                    </div>
                @endforelse
            </div>

            @if(method_exists($allnews, 'links'))
                <div style="margin-top:2rem;">
                    {{ $allnews->links() }}
                </div>
            @endif
        </div>

        <aside style="display:flex;flex-direction:column;gap:1.5rem;" aria-label="Category sidebar">
            <div class="druk-sidebar-box">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">MOST READ IN {{ strtoupper($newscategorysingle->name) }}</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">ཀློག་མང་ཤོས།</span>
                </div>
                @forelse($popularallnews as $pop)
                    <a href="{{ $articleUrl($pop, $newscategorysingle->slug) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ $pop->date ? date('d M', strtotime($pop->date)) : 'POP' }}</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($pop->title, 65) }}</span>
                    </a>
                @empty
                    <div class="druk-update-item"><span class="druk-update-headline">Fresh reports arriving from Bhutan bureaus.</span></div>
                @endforelse
            </div>

            <div class="druk-sidebar-box">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">RECENT REPORTS</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">གསར་པ།</span>
                </div>
                @foreach($recentallnews as $rec)
                    <a href="{{ $articleUrl($rec, $newscategorysingle->slug) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ $rec->date ? date('d M', strtotime($rec->date)) : 'NEW' }}</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($rec->title, 65) }}</span>
                    </a>
                @endforeach
            </div>

            <div class="druk-sponsor-sand" style="min-height:150px;">
                <span style="font-size:0.64rem;letter-spacing:0.22em;color:var(--maroon);font-weight:800;">ADVERTISEMENT</span>
                <h3 class="font-display" style="font-size:1.3rem;margin:0.35rem 0;">{{ newsroomSetting('top_sponsor_title', 'Fly with the colours of home.') }}</h3>
                <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="width:fit-content;min-height:36px;font-size:0.74rem;">Advertise Here</a>
            </div>
        </aside>
    </div>
</main>
@endsection
