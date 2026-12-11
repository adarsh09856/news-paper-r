@extends('frontend.master')

@section('meta_content')
    @php $siteSeo = seooptimization(); @endphp
    <meta name="keywords" content="{{ optional($siteSeo)->keywords ?: 'Druk Gi Khabar, Bhutan News, Dzongkha, Thimphu' }}">
    <meta name="title" content="{{ optional($siteSeo)->meta_title ?: 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།' }}">
    <meta name="description" content="{{ optional($siteSeo)->meta_description ?: 'Druk Gi Khabar — A bilingual Bhutanese national newspaper portal reporting across all twenty dzongkhags.' }}">
    <meta property="og:image" content="{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}">
@endsection

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $articleUrl = function ($item) {
        $slug = !empty($item->news_categoryslug) ? strtolower(trim($item->news_categoryslug)) : 'national-news';
        if (Route::has($slug . '.details')) {
            return route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)]);
        }
        $firstCat = newscategories()->first();
        if ($firstCat && Route::has(strtolower(trim($firstCat->slug)) . '.details')) {
            return route(strtolower(trim($firstCat->slug)) . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)]);
        }
        return url('/');
    };

    $catRoute = function ($slug, $name) {
        $s = strtolower(trim((string) $slug));
        if ($s !== '' && Route::has($s)) {
            return route($s, [$name]);
        }
        if ($s !== '' && Route::has('desk.category')) {
            return route('desk.category', [$s]);
        }
        return url('/#desks-showcase');
    };

    $isEnglishItem = function ($item) {
        $catName = strtolower((string) ($item->news_category ?? ''));
        $catSlug = strtolower((string) ($item->news_categoryslug ?? ''));
        return str_contains($catName, 'english') || str_contains($catSlug, 'english');
    };

    $subCount = max(2, min(8, (int) newsroomSetting('home_subtiles_count', 4)));
    $wireCount = max(3, min(14, (int) newsroomSetting('home_wire_count', 6)));
    $updCount = max(2, min(10, (int) newsroomSetting('home_updates_count', 3)));
    $popCount = max(3, min(10, (int) newsroomSetting('home_popular_count', 5)));
    $todayCount = max(4, min(30, (int) newsroomSetting('home_today_count', 15)));
    $videoCount = max(2, min(8, (int) newsroomSetting('home_video_grid_count', 4)));
    $epaperCount = max(1, min(10, (int) newsroomSetting('home_epaper_count', 4)));
    $deskStackLimit = max(1, min(7, ((int) ($deskItemLimit ?? 5)) - 1));

    $heroLead = $latestnews->first();
    $heroSubTiles = $latestnews->slice(1, $subCount);
    $wireStories = $latestnews->slice(1 + $subCount, $wireCount);

    $todaySlugsRaw = trim((string) newsroomSetting('home_today_filter_slugs', 'special-news,national-news,world-news,english-news'));
    $todayFilterSlugs = array_values(array_filter(array_map('strtolower', array_map('trim', explode(',', $todaySlugsRaw)))));
    if (empty($todayFilterSlugs)) {
        $todayFilterSlugs = ['special-news', 'national-news', 'world-news', 'english-news'];
    }
    $todayFilterCats = $newscategories->filter(function ($c) use ($todayFilterSlugs) {
        return in_array(strtolower(trim($c->slug)), $todayFilterSlugs, true);
    })->sortBy(function ($c) use ($todayFilterSlugs) {
        return array_search(strtolower(trim($c->slug)), $todayFilterSlugs, true);
    })->values();
    if ($todayFilterCats->isEmpty()) {
        $todayFilterCats = $newscategories->filter(fn($c) => stripos($c->name, 'opinion') === false)->take(4)->values();
    }

    // Include edition-balanced feed across all 5 dated issues so every edition date is accessible on homepage
    $todayStories = ($editionFeedStories ?? collect())->isNotEmpty()
        ? $editionFeedStories->values()
        : $latestnews->take($todayCount);
    foreach ([$latestspecial ?? collect(), $latestnewsnational ?? collect(), $latestnewsworld ?? collect(), $latestnewsenglish ?? collect()] as $catFeed) {
        foreach ($catFeed->take(4) as $cf) {
            if (! $todayStories->contains('id', $cf->id)) {
                $todayStories->push($cf);
            }
        }
    }

    $activePollOptions = optional($activePoll)->options ?? collect();
    $totalPollVotes = max(1, (int) $activePollOptions->sum('votes_count'));

    $catByName = function (string $name, string $fallbackSlug, string $fallbackDz) use ($newscategories) {
        $found = $newscategories->first(function ($c) use ($name) {
            return strcasecmp(trim($c->name), trim($name)) === 0
                || strcasecmp(trim($c->slug), \Illuminate\Support\Str::slug($name)) === 0;
        });
        return [
            'name' => $found->name ?? $name,
            'dz' => $found && !empty($found->dzongkha_name) ? $found->dzongkha_name : $fallbackDz,
            'slug' => $found->slug ?? $fallbackSlug,
        ];
    };

    $d1Meta = $catByName($desk1Name ?? 'Special News', 'special-news', 'ཁྱད་འཕགས་གནས་ཚུལ།');
    $d2Meta = $catByName($desk2Name ?? 'National News', 'national-news', 'རྒྱལ་ཡོངས་གནས་ཚུལ།');
    $d3Meta = $catByName($desk3Name ?? 'World News', 'world-news', 'འཛམ་གླིང་གནས་ཚུལ།');
    $d4Meta = $catByName($desk4Name ?? 'News in English', 'english-news', 'News in English');

    $opinionMeta = $catByName('Opinion', 'opinion-news', 'བསམ་འཆར།');
    $opinionList = $latestnewsopinion ?? collect();

    $heavySpreads = [
        [
            'pair' => [
                [
                    'id' => 'desk-1',
                    'kicker_en' => strtoupper($d1Meta['name']),
                    'kicker_dz' => $d1Meta['dz'],
                    'title_en' => $d1Meta['name'],
                    'title_dz' => $d1Meta['dz'],
                    'items' => $latestspecial ?? collect(),
                    'fallback' => 'public/uploads/images/bhutan/hero-dzong.webp',
                    'url' => $catRoute($d1Meta['slug'], $d1Meta['name']),
                    'force_en' => str_contains(strtolower($d1Meta['name']), 'english'),
                ],
                [
                    'id' => 'desk-2',
                    'kicker_en' => 'LATEST • ' . strtoupper($d2Meta['name']),
                    'kicker_dz' => 'གསར་ཤོས། • ' . $d2Meta['dz'],
                    'title_en' => $d2Meta['name'],
                    'title_dz' => $d2Meta['dz'],
                    'items' => $latestnewsnational ?? collect(),
                    'fallback' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                    'url' => $catRoute($d2Meta['slug'], $d2Meta['name']),
                    'force_en' => str_contains(strtolower($d2Meta['name']), 'english'),
                ],
            ],
        ],
        [
            'pair' => [
                [
                    'id' => 'desk-3',
                    'kicker_en' => strtoupper($d3Meta['name']),
                    'kicker_dz' => $d3Meta['dz'],
                    'title_en' => $d3Meta['name'],
                    'title_dz' => $d3Meta['dz'],
                    'items' => $latestnewsworld ?? collect(),
                    'fallback' => 'public/uploads/images/bhutan/rice-terraces.webp',
                    'url' => $catRoute($d3Meta['slug'], $d3Meta['name']),
                    'force_en' => str_contains(strtolower($d3Meta['name']), 'english'),
                ],
                [
                    'id' => 'desk-4',
                    'kicker_en' => strtoupper($d4Meta['name']),
                    'kicker_dz' => 'NEWS IN ENGLISH',
                    'title_en' => $d4Meta['name'],
                    'title_dz' => 'News in English',
                    'items' => $latestnewsenglish ?? collect(),
                    'fallback' => 'public/uploads/images/bhutan/mask-dance.webp',
                    'url' => $catRoute($d4Meta['slug'], $d4Meta['name']),
                    'force_en' => true,
                ],
            ],
        ],
    ];

    if (!empty($desk5Name) || !empty($desk6Name)) {
        $optPair = [];
        if (!empty($desk5Name)) {
            $d5Meta = $catByName($desk5Name, \Illuminate\Support\Str::slug($desk5Name), $desk5Name);
            $optPair[] = [
                'id' => 'desk-5',
                'kicker_en' => strtoupper($d5Meta['name']),
                'kicker_dz' => $d5Meta['dz'],
                'title_en' => $d5Meta['name'],
                'title_dz' => $d5Meta['dz'],
                'items' => $latestdesk5 ?? collect(),
                'fallback' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'url' => $catRoute($d5Meta['slug'], $d5Meta['name']),
                'force_en' => str_contains(strtolower($d5Meta['name']), 'english'),
            ];
        }
        if (!empty($desk6Name)) {
            $d6Meta = $catByName($desk6Name, \Illuminate\Support\Str::slug($desk6Name), $desk6Name);
            $optPair[] = [
                'id' => 'desk-6',
                'kicker_en' => strtoupper($d6Meta['name']),
                'kicker_dz' => $d6Meta['dz'],
                'title_en' => $d6Meta['name'],
                'title_dz' => $d6Meta['dz'],
                'items' => $latestdesk6 ?? collect(),
                'fallback' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'url' => $catRoute($d6Meta['slug'], $d6Meta['name']),
                'force_en' => str_contains(strtolower($d6Meta['name']), 'english'),
            ];
        }
        if (!empty($optPair)) {
            $heavySpreads[] = ['pair' => $optPair];
        }
    }

    $leadVideo = $latestVideoGalleries->first();
    $fourVideos = $latestVideoGalleries->take($videoCount);
    $opinionKickerEn = newsroomSetting('opinion_kicker_en', 'Opinion Message');
    $opinionKickerDz = newsroomSetting('opinion_kicker_dz', 'བསམ་འཆར་གནས་འཕྲིན།');
    $editorTitleEn = newsroomSetting('editor_title', 'A paper that listens first');
    $editorTitleDz = newsroomSetting('editor_title_dz', 'ཐོག་མར་ཉན་ཤེས་མི་གསར་ཤོག་ཅིག');
    $editorQuoteEn = newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”');
    $editorQuoteDz = newsroomSetting('editor_quote_dz', '“གསར་འགྱུར་བཟང་པོ་དེ་ རྒྱལ་ས་ལྟེ་བ་རྐྱངམ་གཅིག་མེན་པར་ གཡུས་ཚན་དང་སློབ་ཁང་ ཚོང་འདུས་ཚུ་ལས་ འགོ་བཙུགསཔ་ཨིན།”');
    $editorRoleEn = newsroomSetting('editor_role', 'Editor-in-Chief');
    $editorRoleDz = newsroomSetting('editor_role_dz', 'རྩོམ་སྒྲིག་འགོ་འཛིན།');
    $editorBodyEn = newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice across all twenty dzongkhags.');
    $editorBodyDz = newsroomSetting('editor_body_dz', 'ང་བཅས་ཀྱི་ཁས་བླངས་དེ་འཇམ་ཏོང་ཏོ་ཨིན། གནས་ཚུལ་གསལ་ཏོག་ཏོ་དང་ ལམ་སྲོལ་ལུ་གུས་བཀུར་ དེ་ལས་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་གྱི་ ཀློག་པ་པོ་ཚུ་གི་བསམ་འཆར་ལུ་ གོ་སྐབས་སྤྲོད་ནི་དེ་ཨིན།');
@endphp

<main class="druk-container">
@foreach(homeSectionOrder() as $sectionKey)
    @if($sectionKey === 'hero_command' && newsroomFeature('enable_hero_command', true))
    {{-- 1. HERO LEAD (COMPACT TITLE INSIDE IMAGE BOTTOM + 1-TO-1 CLICKABLE PHOTO & LINKS) --}}
    <section id="top-stories" class="druk-command-grid" aria-label="Top national stories and live wire">
        <div>
            @if($heroLead)
                @php
                    $heroImg = asset(primaryArticleImage($heroLead->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                    $heroHref = $articleUrl($heroLead);
                    $heroCatUrl = $catRoute($heroLead->news_categoryslug, $heroLead->news_category ?: 'Special News');
                    $heroEnOnly = $isEnglishItem($heroLead);
                @endphp
                <article class="druk-hero-lead">
                    <img src="{{ $heroImg }}" alt="{{ $heroLead->title }}" fetchpriority="high" loading="eager" width="800" height="500">
                    <div class="druk-hero-scrim" aria-hidden="true"></div>
                    <a href="{{ $heroHref }}" class="druk-hero-cover-link" aria-label="{{ $heroLead->title }}"></a>
                    <div class="druk-hero-content">
                        <span class="druk-badge-gold">
                            <span data-en="{{ strtoupper($heroLead->news_category ?: 'SPECIAL NEWS') }}" data-dz="{{ $heroEnOnly ? strtoupper($heroLead->news_category) : ($heroLead->news_category_dz ?: strtoupper($heroLead->news_category ?: 'SPECIAL NEWS')) }}">
                                {{ ($lang === 'dz' && !$heroEnOnly) ? ($heroLead->news_category_dz ?: $heroLead->news_category) : strtoupper($heroLead->news_category ?: 'SPECIAL NEWS') }}
                            </span>
                            • {{ $heroLead->location ?: 'Thimphu' }} • {{ $heroLead->date ? date('d M', strtotime($heroLead->date)) : 'TODAY' }}
                        </span>
                        <h2 class="druk-hero-title">
                            <a href="{{ $heroHref }}" data-en="{{ $heroLead->title }}" data-dz="{{ $heroEnOnly ? $heroLead->title : ($heroLead->dzongkha_title ?: $heroLead->title) }}">
                                {{ ($lang === 'dz' && !$heroEnOnly && !empty($heroLead->dzongkha_title)) ? $heroLead->dzongkha_title : $heroLead->title }}
                            </a>
                        </h2>
                        <div class="druk-hero-cta">
                            @php
                                $heroReadEn = newsroomSetting('label_hero_read_en', 'Read the story');
                                $heroReadDz = newsroomSetting('label_hero_read_dz', 'གསར་འགྱུར་ཆ་ཚང་ལྷག');
                            @endphp
                            <a href="{{ $heroHref }}" class="druk-cta-solid" data-en="{{ $heroReadEn }}" data-dz="{{ $heroReadDz }}">{{ $lang === 'dz' ? $heroReadDz : $heroReadEn }}</a>
                            <a href="{{ $heroCatUrl }}" class="druk-cta-outline" data-en="More in {{ $heroLead->news_category ?: 'Special News' }}" data-dz="{{ $heroLead->news_category_dz ?: 'ཁྱད་འཕགས་གནས་ཚུལ།' }} གནས་ཚུལ་གཞན།">{{ $lang === 'dz' ? (($heroLead->news_category_dz ?: 'ཁྱད་འཕགས་གནས་ཚུལ།') . ' གནས་ཚུལ་གཞན།') : ('More in ' . ($heroLead->news_category ?: 'Special News')) }}</a>
                        </div>
                    </div>
                </article>
            @endif

            <div class="druk-lead-subgrid">
                @foreach($heroSubTiles as $subItem)
                    @php
                        $subImg = asset(primaryArticleImage($subItem->image, 'public/uploads/images/bhutan/mask-dance.webp'));
                        $subEnOnly = $isEnglishItem($subItem);
                    @endphp
                    <a href="{{ $articleUrl($subItem) }}" class="druk-subtile">
                        <div class="druk-subtile-img">
                            <img src="{{ $subImg }}" alt="{{ $subItem->title }}" loading="eager">
                        </div>
                        <div style="min-width:0;">
                            <div style="font-size:0.62rem;font-weight:900;color:var(--maroon);text-transform:uppercase;line-height:1.25;" data-en="{{ strtoupper($subItem->news_category ?: 'NEWS') }} • {{ $subItem->location ?: 'Bhutan' }}" data-dz="{{ $subEnOnly ? strtoupper($subItem->news_category) : ($subItem->news_category_dz ?: $subItem->news_category) }} • {{ $subItem->location ?: 'འབྲུག' }}">
                                {{ ($lang === 'dz' && !$subEnOnly) ? ($subItem->news_category_dz ?: $subItem->news_category) : strtoupper($subItem->news_category ?: 'NEWS') }} • {{ $subItem->location ?: 'Bhutan' }}
                            </div>
                            <h3 class="font-display" style="font-size:0.84rem;line-height:1.3;margin:0.2rem 0 0;" data-en="{{ $subItem->title }}" data-dz="{{ $subEnOnly ? $subItem->title : ($subItem->dzongkha_title ?: $subItem->title) }}">
                                {{ ($lang === 'dz' && !$subEnOnly && !empty($subItem->dzongkha_title)) ? $subItem->dzongkha_title : $subItem->title }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Middle Column: THE LATEST NEWS WIRE (6 stories) --}}
        @php
            $wireTitleEn = newsroomSetting('label_wire_en', 'THE LATEST NEWS WIRE');
            $wireTitleDz = newsroomSetting('label_wire_dz', 'གསར་ཤོས་ཐད་སྟོན་གནས་ཚུལ།');
            $updatesEn = newsroomSetting('label_updates_en', 'LATEST UPDATES');
            $updatesDz = newsroomSetting('label_updates_dz', 'གསར་ཤོས་གནས་ཚུལ།');
            $marketsEn = newsroomSetting('label_markets_en', 'MARKETS & RATES');
            $marketsDz = newsroomSetting('label_markets_dz', 'དངུལ་ཀྲམ་ཚད་གཞི།');
            $liveRates = liveCurrencyRates();
        @endphp
        <section class="druk-wire-box" aria-label="The latest live newsroom wire">
            <div class="druk-wire-head">
                <div style="display:flex;align-items:center;gap:0.45rem;">
                    <span class="druk-dot-red live-dot" aria-hidden="true"></span>
                    <strong style="font-size:0.78rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="{{ $wireTitleEn }}" data-dz="{{ $wireTitleDz }}">{{ $lang === 'dz' ? $wireTitleDz : $wireTitleEn }}</strong>
                </div>
                <span class="font-dz" style="font-size:0.76rem;color:var(--gold-ink);" data-no-translate>གསར་ཤོས།</span>
            </div>

            <div class="druk-wire-list">
                @foreach($wireStories as $wItem)
                    @php
                        $wImg = asset(primaryArticleImage($wItem->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                        $wEnOnly = $isEnglishItem($wItem);
                    @endphp
                    <a href="{{ $articleUrl($wItem) }}" class="druk-wire-item">
                        <div class="druk-wire-thumb">
                            <img src="{{ $wImg }}" alt="{{ $wItem->title }}" loading="lazy" decoding="async">
                        </div>
                        <div style="min-width:0;">
                            <div class="druk-wire-meta-row">
                                <span class="druk-wire-tag" data-en="{{ $wItem->news_category ?: 'Desk' }}" data-dz="{{ $wEnOnly ? $wItem->news_category : ($wItem->news_category_dz ?: ($wItem->news_category ?: 'Desk')) }}">
                                    {{ ($lang === 'dz' && !$wEnOnly) ? ($wItem->news_category_dz ?: $wItem->news_category) : ($wItem->news_category ?: 'Desk') }}
                                </span>
                                <span style="font-size:0.66rem;color:var(--muted);">{{ $wItem->date ? date('d M', strtotime($wItem->date)) : 'NOW' }} • {{ $wItem->location ?: 'Thimphu' }}</span>
                            </div>
                            <strong class="druk-wire-title" data-en="{{ $wItem->title }}" data-dz="{{ $wEnOnly ? $wItem->title : ($wItem->dzongkha_title ?: $wItem->title) }}">
                                {{ ($lang === 'dz' && !$wEnOnly && !empty($wItem->dzongkha_title)) ? $wItem->dzongkha_title : $wItem->title }}
                            </strong>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Right Column: Latest (3) / Most Read Tabs + Automatic Currency Card --}}
        <div class="druk-command-sidebar" style="display:flex;flex-direction:column;gap:1rem;">
            <aside class="druk-sidebar-box" data-tabs-root aria-label="Newsroom updates">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);" data-en="{{ $updatesEn }}" data-dz="{{ $updatesDz }}">{{ $lang === 'dz' ? $updatesDz : $updatesEn }}</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);" data-no-translate>གསར་ཤོས།</span>
                </div>

                <div class="druk-tab-row" role="tablist" aria-label="Updates tabs">
                    <button type="button" class="druk-tab-btn is-active" role="tab" aria-selected="true" data-tab-target="latest" data-en="Latest" data-dz="གསར་ཤོས།">{{ $lang === 'dz' ? 'གསར་ཤོས།' : 'Latest' }}</button>
                    <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="popular" data-en="Most Read" data-dz="ཀློག་མང་ཤོས།">{{ $lang === 'dz' ? 'ཀློག་མང་ཤོས།' : 'Most Read' }}</button>
                </div>

                <div class="druk-tab-panel" data-tab-panel="latest" role="tabpanel">
                    @foreach($latestnews->slice(1 + $subCount + $wireCount, $updCount) as $upd)
                        @php $uEnOnly = $isEnglishItem($upd); @endphp
                        <a href="{{ $articleUrl($upd) }}" class="druk-update-item">
                            <span class="druk-update-time">{{ $upd->date ? date('d M', strtotime($upd->date)) : 'NOW' }}</span>
                            <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($upd->title, 62) }}" data-dz="{{ $uEnOnly ? \Illuminate\Support\Str::limit($upd->title, 62) : \Illuminate\Support\Str::limit($upd->dzongkha_title ?: $upd->title, 62) }}">
                                {{ ($lang === 'dz' && !$uEnOnly && !empty($upd->dzongkha_title)) ? \Illuminate\Support\Str::limit($upd->dzongkha_title, 62) : \Illuminate\Support\Str::limit($upd->title, 62) }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="druk-tab-panel" data-tab-panel="popular" role="tabpanel" hidden>
                    @foreach($popularsnews->take($popCount) as $pop)
                        @php $pEnOnly = $isEnglishItem($pop); @endphp
                        <a href="{{ $articleUrl($pop) }}" class="druk-update-item">
                            <span class="druk-update-time" data-en="{{ number_format((int) $pop->viewers) }} reads" data-dz="{{ number_format((int) $pop->viewers) }} ཀློག་གྲངས།">{{ $lang === 'dz' ? (number_format((int) $pop->viewers) . ' ཀློག་གྲངས།') : (number_format((int) $pop->viewers) . ' reads') }}</span>
                            <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($pop->title, 62) }}" data-dz="{{ $pEnOnly ? \Illuminate\Support\Str::limit($pop->title, 62) : \Illuminate\Support\Str::limit($pop->dzongkha_title ?: $pop->title, 62) }}">
                                {{ ($lang === 'dz' && !$pEnOnly && !empty($pop->dzongkha_title)) ? \Illuminate\Support\Str::limit($pop->dzongkha_title, 62) : \Illuminate\Support\Str::limit($pop->title, 62) }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <a href="#archive" class="druk-sidebar-cta" data-en="View all updates" data-dz="གནས་ཚུལ་ཆ་ཚང་ལྟ་བ།">{{ $lang === 'dz' ? 'གནས་ཚུལ་ཆ་ཚང་ལྟ་བ།' : 'View all updates' }}</a>
            </aside>

            @if(newsroomFeature('enable_markets_box', true))
            <section id="druk-markets-card" class="druk-rate-box druk-rate-card-wire" aria-label="Bhutan Ngultrum automatic exchange rates">
                <div class="druk-rate-head">
                    <div style="display:flex;align-items:center;gap:0.4rem;">
                        <strong style="font-size:0.75rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="{{ $marketsEn }}" data-dz="{{ $marketsDz }}">{{ $lang === 'dz' ? $marketsDz : $marketsEn }}</strong>
                    </div>
                    <span class="druk-rate-badge" data-en="{{ $liveRates['auto'] ? 'AUTO FX' : 'RATES' }}" data-dz="དངུལ་ཀྲམ།">
                        {{ $lang === 'dz' ? 'དངུལ་ཀྲམ།' : ($liveRates['auto'] ? 'AUTO FX' : 'RATES') }}
                    </span>
                </div>
                <div class="druk-rate-row">
                    <span>{{ $liveRates['usd_label'] }}</span>
                    <strong data-rate-val="usd" data-no-translate>{{ $liveRates['usd'] }}</strong>
                </div>
                <div class="druk-rate-row">
                    <span @if($liveRates['inr_label'] === '1 INR ⇄ BTN (Pegged)') data-en="1 INR ⇄ BTN (Pegged)" data-dz="༡ INR ⇄ BTN (བརྟན་འཇགས།)" @endif>{{ ($lang === 'dz' && $liveRates['inr_label'] === '1 INR ⇄ BTN (Pegged)') ? '༡ INR ⇄ BTN (བརྟན་འཇགས།)' : $liveRates['inr_label'] }}</span>
                    <strong data-rate-val="inr" data-no-translate>{{ $liveRates['inr'] }}</strong>
                </div>
                <div class="druk-rate-row">
                    <span>{{ $liveRates['eur_label'] }}</span>
                    <strong data-rate-val="eur" data-no-translate>{{ $liveRates['eur'] }}</strong>
                </div>
                <div class="druk-rate-foot">
                    <span data-en="{{ $liveRates['auto'] ? 'Auto-updated live BTN rates' : 'Official newsroom rates' }}" data-dz="རང་བཞིན་དངུལ་ཀྲམ་ཚད་གཞི་གསརཔ།">{{ $lang === 'dz' ? 'རང་བཞིན་དངུལ་ཀྲམ་ཚད་གཞི་གསརཔ།' : ($liveRates['auto'] ? 'Auto-updated live BTN rates' : 'Official newsroom rates') }}</span>
                    @if(!empty($liveRates['synced_at']))
                        <span data-rate-time data-no-translate>{{ $liveRates['synced_at'] }}</span>
                    @endif
                </div>
            </section>
            @endif
        </div>
    </section>

    @elseif($sectionKey === 'advertisers' && newsroomFeature('enable_visual_stories', true))
    {{-- 2. LANDSCAPE ADVERTISERS CAROUSEL (ADMIN-CONTROLLED) --}}
    <section id="advertisers-carousel" data-carousel style="padding-bottom:2rem;" aria-label="Featured landscape advertisers carousel">
        <div class="druk-section-head" style="margin-bottom:0.85rem;">
            <div>
                @php
                    $advTitleEn = newsroomSetting('label_advertisers_title_en', 'Advertise');
                    $advTitleDz = newsroomSetting('label_advertisers_title_dz', 'ཚོང་བསྒྲགས།');
                @endphp
                <h2 class="druk-sec-title" style="font-size:clamp(1.25rem,2.2vw,1.6rem);" data-en="{{ $advTitleEn }}" data-dz="{{ $advTitleDz }}">{{ $lang === 'dz' ? $advTitleDz : $advTitleEn }}</h2>
            </div>
            <div style="display:flex;align-items:center;gap:0.65rem;">
                <a href="{{ route('advertisements.index') }}" class="druk-head-action" data-en="All Advertisements →" data-dz="ཚོང་བསྒྲགས་ཆ་ཚང་། →">
                    {{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་ཆ་ཚང་། →' : 'All Advertisements →' }}
                </a>
                <span data-carousel-status class="visually-hidden"></span>
                <button type="button" class="druk-carousel-btn" data-carousel-dir="prev" aria-label="Scroll advertisers left">‹</button>
                <button type="button" class="druk-carousel-btn" data-carousel-dir="next" aria-label="Scroll advertisers right">›</button>
            </div>
        </div>

        <div class="druk-carousel-track" data-carousel-track="advertisers">
            @forelse(($landscapeAdsList ?? collect()) as $adItem)
                @php
                    $adImg = asset($adItem->landscape_image ?: 'public/uploads/images/bhutan/hero-dzong.webp');
                    $adHref = route('advertisements.show', $adItem->id);
                @endphp
                <a href="{{ $adHref }}" class="druk-ad-slide">
                    <div class="druk-ad-slide-media">
                        <img src="{{ $adImg }}" alt="{{ $adItem->title ?: 'Partner advertisement' }}" loading="lazy" decoding="async">
                    </div>
                    <div class="druk-ad-slide-body">
                        <span class="druk-badge-gold" style="font-size:0.56rem;padding:0.14rem 0.42rem;" data-en="SPONSOR • VIEW" data-dz="ཚོང་བསྒྲགས་ལྟ་བ།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས་ལྟ་བ།' : 'SPONSOR • VIEW' }}</span>
                        @if(!empty($adItem->title) || !empty($adItem->dzongkha_title))
                            <p style="font-size:0.8rem;font-weight:800;line-height:1.28;margin:0;"
                               data-en="{{ $adItem->title ?: $adItem->dzongkha_title }}"
                               data-dz="{{ $adItem->dzongkha_title ?: $adItem->title }}">
                                {{ $lang === 'dz' && !empty($adItem->dzongkha_title) ? $adItem->dzongkha_title : ($adItem->title ?: $adItem->dzongkha_title) }}
                            </p>
                        @endif
                    </div>
                </a>
            @empty
                <a href="{{ route('advertisements.index') }}" class="druk-ad-slide">
                    <div class="druk-ad-slide-media">
                        <img src="{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}" alt="Advertise with Gyalchi Sarshog" loading="lazy" decoding="async">
                    </div>
                    <div class="druk-ad-slide-body">
                        <span class="druk-badge-gold" style="font-size:0.56rem;" data-en="ADVERTISE" data-dz="ཚོང་བསྒྲགས།">{{ $lang === 'dz' ? 'ཚོང་བསྒྲགས།' : 'ADVERTISE' }}</span>
                        <p style="font-size:0.82rem;font-weight:800;margin:0;" data-en="Showcase your brand across Bhutan" data-dz="འབྲུག་ཡུལ་ནང་ཚོང་བསྒྲགས་འཇོག་གནང་།">{{ $lang === 'dz' ? 'འབྲུག་ཡུལ་ནང་ཚོང་བསྒྲགས་འཇོག་གནང་།' : 'Showcase your brand across Bhutan' }}</p>
                    </div>
                </a>
            @endforelse
        </div>
    </section>
    @elseif($sectionKey === 'today_news' && newsroomFeature('enable_today_news', true))
    {{-- 3. TODAY'S NEWS (FILTERED BY ADMIN CATEGORIES INCLUDING EMPTY CATEGORIES) --}}
    <section id="today-news" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;">
        <div class="druk-section-head">
            <div>
                @php
                    $todayTitleEn = newsroomSetting('label_today_title_en', 'Today’s News');
                    $todayTitleDz = newsroomSetting('label_today_title_dz', 'དེ་རིང་གི་གནས་ཚུལ།');
                    $allStoriesEn = newsroomSetting('label_all_stories_en', 'All stories →');
                    $allStoriesDz = newsroomSetting('label_all_stories_dz', 'གསར་འགྱུར་ཆ་ཚང་། →');
                    $allEditionsEn = newsroomSetting('label_all_editions_en', 'All 5 Editions');
                    $allEditionsDz = newsroomSetting('label_all_editions_dz', 'པར་སྐྲུན་ཚང་མ།');
                    $allCatsEn = newsroomSetting('label_all_categories_en', 'All Desks');
                    $allCatsDz = newsroomSetting('label_all_categories_dz', 'སྡེ་ཚན་ཚང་མ།');
                    $dzDigits = ['0'=>'༠','1'=>'༡','2'=>'༢','3'=>'༣','4'=>'༤','5'=>'༥','6'=>'༦','7'=>'༧','8'=>'༨','9'=>'༩'];
                    $toDzDate = function ($dateStr) use ($dzDigits) {
                        $ts = strtotime((string) $dateStr);
                        if (!$ts) return (string) $dateStr;
                        $m = strtr(date('n', $ts), $dzDigits);
                        $d = strtr(date('j', $ts), $dzDigits);
                        return 'སྤྱི་ཟླ་ ' . $m . ' ཚེས་ ' . $d;
                    };
                @endphp
                <h2 class="druk-sec-title" data-en="{{ $todayTitleEn }}" data-dz="{{ $todayTitleDz }}">{{ $lang === 'dz' ? $todayTitleDz : $todayTitleEn }}</h2>
            </div>
            <a href="{{ route('search') }}" class="druk-head-action" data-en="{{ $allStoriesEn }}" data-dz="{{ $allStoriesDz }}">{{ $lang === 'dz' ? $allStoriesDz : $allStoriesEn }}</a>
        </div>

        @if(newsroomFeature('enable_edition_pills', true) && ($editionDates ?? collect())->isNotEmpty())
        <div class="druk-pills-row" role="group" aria-label="Filter stories by dated newspaper edition" style="margin-bottom:0.55rem;">
            <button type="button" class="druk-pill is-active" data-filter-date="All" aria-pressed="true" data-en="{{ $allEditionsEn }}" data-dz="{{ $allEditionsDz }}">{{ $lang === 'dz' ? $allEditionsDz : $allEditionsEn }}</button>
            @foreach($editionDates as $edDate)
                @php
                    $edTs = strtotime((string) $edDate);
                    $edEn = $edTs ? date('d M', $edTs) : $edDate;
                    $edDz = $toDzDate($edDate);
                @endphp
                <button type="button"
                        class="druk-pill"
                        data-filter-date="{{ $edDate }}"
                        aria-pressed="false"
                        data-en="{{ $edEn }}"
                        data-dz="{{ $edDz }}">
                    {{ $lang === 'dz' ? $edDz : $edEn }}
                </button>
            @endforeach
        </div>
        @endif

        <div class="druk-pills-row" role="group" aria-label="Filter stories by category">
            <button type="button" class="druk-pill is-active" data-filter-cat="All" aria-pressed="true" data-en="{{ $allCatsEn }}" data-dz="{{ $allCatsDz }}">{{ $lang === 'dz' ? $allCatsDz : $allCatsEn }}</button>
            @foreach($todayFilterCats as $tCat)
                <button type="button"
                        class="druk-pill"
                        data-filter-cat="{{ $tCat->name }}"
                        aria-pressed="false"
                        data-en="{{ $tCat->name }}"
                        data-dz="{{ $tCat->dzongkha_name ?: $tCat->name }}">
                    {{ $lang === 'dz' && !empty($tCat->dzongkha_name) ? $tCat->dzongkha_name : $tCat->name }}
                </button>
            @endforeach
        </div>

        <div id="druk-today-grid" class="druk-grid-cards" data-today-limit="{{ $todayCount }}">
            @foreach($todayStories as $story)
                @php
                    $cardImg = asset(primaryArticleImage($story->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                    $storyHref = $articleUrl($story);
                    $storyEnOnly = $isEnglishItem($story);
                @endphp
                <article class="druk-card"
                         data-story-card
                         data-story-cat="{{ $story->news_category }}"
                         data-story-date="{{ $story->date }}"
                         data-story-title="{{ $story->title }}"
                         data-search-text="{{ $story->title }} {{ $story->dzongkha_title }} {{ $story->news_category }} {{ $story->location }} {{ $story->date }}">
                    <div class="druk-card-media">
                        <a href="{{ $storyHref }}">
                            <img src="{{ $cardImg }}" alt="{{ $story->title }}" loading="lazy" decoding="async">
                        </a>
                        <span class="druk-card-cat" data-en="{{ strtoupper($story->news_category ?: 'NEWS') }}" data-dz="{{ $storyEnOnly ? strtoupper($story->news_category) : ($story->news_category_dz ?: strtoupper($story->news_category ?: 'NEWS')) }}">
                            {{ ($lang === 'dz' && !$storyEnOnly) ? ($story->news_category_dz ?: $story->news_category) : strtoupper($story->news_category ?: 'NEWS') }}
                        </span>
                        <button type="button"
                                class="druk-bookmark-btn"
                                data-bookmark-id="{{ $story->id }}"
                                data-bookmark-title="{{ $story->title }}"
                                data-bookmark-url="{{ $storyHref }}"
                                aria-label="Save story {{ $story->title }}"
                                aria-pressed="false"
                                title="Save story to reading list">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        </button>
                    </div>
                    <div class="druk-card-body">
                        <div class="druk-card-meta">
                            <span>🕒 {{ $story->date ? date('d M Y', strtotime($story->date)) : 'Today' }}</span>
                            <span>• {{ $story->location ?: 'Thimphu' }}</span>
                        </div>
                        <h3 class="druk-card-title">
                            <a href="{{ $storyHref }}" data-en="{{ $story->title }}" data-dz="{{ $storyEnOnly ? $story->title : ($story->dzongkha_title ?: $story->title) }}">
                                {{ ($lang === 'dz' && !$storyEnOnly && !empty($story->dzongkha_title)) ? $story->dzongkha_title : $story->title }}
                            </a>
                        </h3>
                        <p class="druk-card-excerpt" data-en="{{ \Illuminate\Support\Str::limit($story->summary, 105) }}" data-dz="{{ $storyEnOnly ? \Illuminate\Support\Str::limit($story->summary, 105) : \Illuminate\Support\Str::limit($story->dzongkha_summary ?: $story->summary, 105) }}">
                            {{ ($lang === 'dz' && !$storyEnOnly && !empty($story->dzongkha_summary)) ? \Illuminate\Support\Str::limit($story->dzongkha_summary, 105) : \Illuminate\Support\Str::limit($story->summary, 105) }}
                        </p>
                        <a href="{{ $storyHref }}" class="druk-card-link" data-en="READ STORY →" data-dz="གསར་འགྱུར་ལྷག →">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལྷག →' : 'READ STORY →' }}</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div style="margin-top:1.15rem;text-align:center;">
            <button type="button"
                    id="druk-today-show-all"
                    class="druk-btn-outline"
                    style="padding:0.55rem 1.25rem;border:1px solid var(--maroon);color:var(--maroon);background:transparent;border-radius:9999px;font-weight:800;font-size:0.8rem;cursor:pointer;"
                    hidden
                    data-en="Show All {{ $todayStories->count() }} Dated Stories ↓"
                    data-dz="གསར་འགྱུར་ཚང་མ་ ({{ $todayStories->count() }}) ལྟ་བ། ↓">
                {{ $lang === 'dz' ? ('གསར་འགྱུར་ཚང་མ་ (' . $todayStories->count() . ') ལྟ་བ། ↓') : ('Show All ' . $todayStories->count() . ' Dated Stories ↓') }}
            </button>
        </div>
        <div id="druk-today-empty" class="druk-status-msg" hidden data-en="No stories match this edition and category combination." data-dz="སྡེ་ཚན་འདི་ནང་ གསར་འགྱུར་མིན་འདུག">No stories match this edition and category combination.</div>
    </section>

    @elseif($sectionKey === 'desks' && newsroomFeature('enable_desks_showcase', true))
    {{-- 4. CATEGORY DESK SPREADS (2x2 OR 2x3 DYNAMIC GRID) --}}
    <div id="desks-showcase" class="druk-deferred-band">
        @foreach($heavySpreads as $row)
            <section class="druk-broadsheet-2" style="padding-bottom:2rem;border-top:2px solid var(--line);padding-top:1.75rem;" aria-label="Newspaper category desks">
                @foreach($row['pair'] as $desk)
                    @php
                        $lead = $desk['items']->first();
                        $stack = $desk['items']->slice(1, $deskStackLimit);
                        $forceEn = !empty($desk['force_en']);
                    @endphp
                    <div id="{{ $desk['id'] }}" class="druk-panel-white druk-desk-container">
                        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:0.75rem;margin-bottom:1rem;padding-bottom:0.65rem;border-bottom:2px solid var(--maroon);">
                            <div>
                                <h2 class="font-display" style="font-size:clamp(1.15rem,1.8vw,1.42rem);margin:0;" data-en="{{ $desk['title_en'] }}" data-dz="{{ $desk['title_dz'] }}">
                                    {{ ($lang === 'dz' && !$forceEn) ? $desk['title_dz'] : $desk['title_en'] }}
                                </h2>
                            </div>
                            <a href="{{ $desk['url'] }}" style="font-size:0.75rem;font-weight:800;color:var(--maroon);white-space:nowrap;" data-en="All →" data-dz="ཆ་ཚང་། →">{{ $lang === 'dz' ? 'ཆ་ཚང་། →' : 'All →' }}</a>
                        </div>

                        @if($lead)
                            @php $leadEnOnly = $forceEn || $isEnglishItem($lead); @endphp
                            <article class="druk-desk-lead">
                                <a href="{{ $articleUrl($lead) }}" class="druk-desk-lead-img">
                                    <img src="{{ asset(primaryArticleImage($lead->image, $desk['fallback'])) }}" alt="{{ $lead->title }}" loading="lazy" decoding="async">
                                </a>
                                <div style="min-width:0;">
                                    <span class="druk-badge-gold">{{ $lead->location ?: 'Bhutan' }} • {{ $lead->date ? date('d M', strtotime($lead->date)) : 'Today' }}</span>
                                    <h3 class="font-display" style="font-size:1.05rem;line-height:1.28;margin:0.45rem 0 0;">
                                        <a href="{{ $articleUrl($lead) }}" data-en="{{ $lead->title }}" data-dz="{{ $leadEnOnly ? $lead->title : ($lead->dzongkha_title ?: $lead->title) }}">
                                            {{ ($lang === 'dz' && !$leadEnOnly && !empty($lead->dzongkha_title)) ? $lead->dzongkha_title : $lead->title }}
                                        </a>
                                    </h3>
                                    <p style="font-size:0.82rem;color:var(--muted);margin:0.35rem 0 0;" data-en="{{ \Illuminate\Support\Str::limit($lead->summary, 105) }}" data-dz="{{ $leadEnOnly ? \Illuminate\Support\Str::limit($lead->summary, 105) : \Illuminate\Support\Str::limit($lead->dzongkha_summary ?: $lead->summary, 105) }}">
                                        {{ ($lang === 'dz' && !$leadEnOnly && !empty($lead->dzongkha_summary)) ? \Illuminate\Support\Str::limit($lead->dzongkha_summary, 105) : \Illuminate\Support\Str::limit($lead->summary, 105) }}
                                    </p>
                                </div>
                            </article>

                            <div class="druk-bullet-list">
                                @foreach($stack as $item)
                                    @php $itEnOnly = $forceEn || $isEnglishItem($item); @endphp
                                    <a href="{{ $articleUrl($item) }}" class="druk-bullet-item">
                                        <div class="druk-bullet-thumb">
                                            <img src="{{ asset(primaryArticleImage($item->image, $desk['fallback'])) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                                        </div>
                                        <div style="min-width:0;">
                                            <div style="font-size:0.66rem;font-weight:800;color:var(--maroon);">{{ $item->location ?: 'Bhutan' }} • {{ $item->date ? date('d M', strtotime($item->date)) : '' }}</div>
                                            <strong style="font-family:var(--font-display);font-size:0.86rem;line-height:1.28;display:block;margin-top:0.15rem;" data-en="{{ \Illuminate\Support\Str::limit($item->title, 66) }}" data-dz="{{ $itEnOnly ? \Illuminate\Support\Str::limit($item->title, 66) : \Illuminate\Support\Str::limit($item->dzongkha_title ?: $item->title, 66) }}">
                                                {{ ($lang === 'dz' && !$itEnOnly && !empty($item->dzongkha_title)) ? \Illuminate\Support\Str::limit($item->dzongkha_title, 66) : \Illuminate\Support\Str::limit($item->title, 66) }}
                                            </strong>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div style="padding:1.75rem 1rem;text-align:center;border:1px dashed var(--line);border-radius:0.45rem;color:var(--muted);font-size:0.86rem;">
                                <span data-en="No published stories in {{ $desk['title_en'] }} yet." data-dz="{{ $desk['title_dz'] }} སྡེ་ཚན་ནང་ གསར་འགྱུར་སྤེལ་མེད།">
                                    {{ $lang === 'dz' ? ($desk['title_dz'] . ' སྡེ་ཚན་ནང་ གསར་འགྱུར་སྤེལ་མེད།') : ('No published stories in ' . $desk['title_en'] . ' yet.') }}
                                </span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </section>
        @endforeach
    </div>

    @elseif($sectionKey === 'opinion_poll' && newsroomFeature('enable_opinion_poll', false))
    {{-- 5. OPINION MESSAGE (LEFT) + READER POLL IN FORMER EVENTS SLOT & VALLEY WEATHER (RIGHT) --}}
    <section id="opinion-poll-section" class="druk-grid-2 druk-deferred-band" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;">
        {{-- Left Column: Opinion Message + Opinion Columns --}}
        <div class="druk-panel-white">
            <div class="druk-section-head" style="margin-bottom:1rem;">
                <div>
                    <div class="druk-kicker" data-en="{{ $opinionKickerEn }}" data-dz="{{ $opinionKickerDz }}">{{ $lang === 'dz' ? $opinionKickerDz : strtoupper($opinionKickerEn) }}</div>
                    <h2 class="druk-sec-title" style="font-size:clamp(1.2rem,2.1vw,1.58rem);" data-en="{{ $editorTitleEn }}" data-dz="{{ $editorTitleDz }}">
                        {{ $lang === 'dz' ? $editorTitleDz : $editorTitleEn }}
                    </h2>
                </div>
                <a href="{{ $catRoute($opinionMeta['slug'], $opinionMeta['name']) }}" style="font-size:0.74rem;font-weight:800;color:var(--maroon);white-space:nowrap;" data-en="All Opinion →" data-dz="བསམ་འཆར་ཆ་ཚང་། →">{{ $lang === 'dz' ? 'བསམ་འཆར་ཆ་ཚང་། →' : 'All Opinion →' }}</a>
            </div>

            <div style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap;padding-bottom:1.1rem;border-bottom:1px solid var(--line);">
                <div class="druk-avatar-monogram" aria-hidden="true">{{ newsroomSetting('editor_initial', 'D') }}</div>
                <div style="flex:1 1 220px;min-width:0;">
                    <p class="font-display" style="font-size:1rem;font-style:italic;line-height:1.52;margin:0;" data-en="{{ $editorQuoteEn }}" data-dz="{{ $editorQuoteDz }}">
                        {{ $lang === 'dz' ? $editorQuoteDz : $editorQuoteEn }}
                    </p>
                    <p style="font-size:0.84rem;font-weight:800;margin:0.65rem 0 0;">
                        <span data-voice-translate>{{ newsroomSetting('editor_name', 'Dorji Wangchuk') }}</span>
                        <span style="font-weight:400;color:var(--muted);">• <span data-en="{{ $editorRoleEn }}" data-dz="{{ $editorRoleDz }}">{{ $lang === 'dz' ? $editorRoleDz : $editorRoleEn }}</span></span>
                    </p>
                    <p class="druk-prose" style="font-size:0.84rem;color:var(--muted);margin:0.4rem 0 0;" data-en="{{ $editorBodyEn }}" data-dz="{{ $editorBodyDz }}">
                        {{ $lang === 'dz' ? $editorBodyDz : $editorBodyEn }}
                    </p>
                    <button type="button" data-open-dialog="druk-editor-dialog" class="druk-btn-maroon" style="margin-top:0.8rem;font-size:0.75rem;min-height:36px;padding:0.42rem 0.9rem;" data-en="Read Opinion Message" data-dz="བསམ་འཆར་གནས་འཕྲིན་ཆ་ཚང་ལྟ་བ།">
                        {{ $lang === 'dz' ? 'བསམ་འཆར་གནས་འཕྲིན་ཆ་ཚང་ལྟ་བ།' : 'Read Opinion Message' }}
                    </button>
                </div>
            </div>

            @if($opinionList->isNotEmpty())
                <div style="display:grid;gap:0.65rem;margin-top:1rem;">
                    @foreach($opinionList->take(3) as $opItem)
                        <a href="{{ $articleUrl($opItem) }}" class="druk-opinion-card">
                            <div style="font-size:0.66rem;font-weight:800;color:var(--maroon);">✍ {{ $opItem->reporter_name ?: 'Editorial Desk' }} • {{ $opItem->location ?: 'Bhutan' }}</div>
                            <h4 class="font-display" style="font-size:0.95rem;margin:0.18rem 0 0;line-height:1.28;" data-en="{{ $opItem->title }}" data-dz="{{ $opItem->dzongkha_title ?: $opItem->title }}">
                                {{ $lang === 'dz' && !empty($opItem->dzongkha_title) ? $opItem->dzongkha_title : $opItem->title }}
                            </h4>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right Column: Reader Poll + Valley Weather --}}
        <div style="display:flex;flex-direction:column;gap:1.25rem;">
            @if(newsroomFeature('enable_reader_polls', true) && $activePoll)
                <div class="druk-poll-box" style="flex:1;">
                    <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);">
                        <span data-en="{{ $activePoll->kicker ?: 'READER POLL' }}" data-dz="ཀློག་མཁན་འདྲི་བ།">{{ $lang === 'dz' ? 'ཀློག་མཁན་འདྲི་བ།' : ($activePoll->kicker ?: 'READER POLL') }}</span> • <span class="font-dz">འདེམས་ཤོག</span>
                    </div>
                    <h3 class="font-display" style="font-size:1.2rem;margin:0.45rem 0 0.85rem;line-height:1.3;" data-en="{{ $activePoll->question }}" data-dz="{{ $activePoll->dzongkha_question ?: $activePoll->question }}">
                        {{ $lang === 'dz' && !empty($activePoll->dzongkha_question) ? $activePoll->dzongkha_question : $activePoll->question }}
                    </h3>

                    <div>
                        @foreach($activePollOptions as $opt)
                            @php
                                $pct = round(($opt->votes_count / $totalPollVotes) * 100);
                                $optDz = !empty($opt->dzongkha_label) ? trim((string) $opt->dzongkha_label) : '';
                                $hasOptDz = $optDz !== '' && preg_match('/[\x{0F00}-\x{0FFF}]/u', $optDz);
                            @endphp
                            <div>
                                <button type="button" class="druk-poll-opt" data-poll-id="{{ $activePoll->id }}" data-poll-option="{{ $opt->id }}">
                                    <span data-voice-translate data-en="{{ $opt->label }}" data-dz="{{ $hasOptDz ? $optDz : $opt->label }}">{{ $hasOptDz && $lang === 'dz' ? $optDz : $opt->label }}</span>
                                    <span data-poll-pct style="font-size:0.76rem;font-weight:800;opacity:0.85;">{{ $pct }}% ({{ $opt->votes_count }})</span>
                                </button>
                                <div class="druk-poll-bar"><div class="druk-poll-bar-fill" data-poll-bar="{{ $opt->id }}" style="width:{{ $pct }}%;"></div></div>
                            </div>
                        @endforeach
                    </div>

                    <p id="druk-poll-status" role="status" aria-live="polite" style="font-size:0.78rem;color:var(--muted);margin:0.85rem 0 0;" data-en="Choose an option above to cast your live vote ({{ $activePollOptions->sum('votes_count') }} total votes)." data-dz="འདེམས་ཁ་ཅིག་གུ་ཨེབ་སྟེ་ ཚོགས་རྒྱན་བཙུགས་གནང་། ({{ $activePollOptions->sum('votes_count') }} ཚོགས་རྒྱན།)">
                        {{ $lang === 'dz' ? ('འདེམས་ཁ་ཅིག་གུ་ཨེབ་སྟེ་ ཚོགས་རྒྱན་བཙུགས་གནང་། (' . $activePollOptions->sum('votes_count') . ' ཚོགས་རྒྱན།)') : ('Choose an option above to cast your live vote (' . $activePollOptions->sum('votes_count') . ' total votes).') }}
                    </p>
                </div>
            @endif

            @if(newsroomFeature('enable_valley_weather', true))
            @php
                $wTitleEn = newsroomSetting('label_weather_title_en', 'Weather today across the valleys');
                $wTitleDz = newsroomSetting('label_weather_title_dz', 'དེ་རིང་འབྲུག་ལུང་གཤོང་གི་གནམ་གཤིས།');
            @endphp
            <div class="druk-weather-card">
                <div class="druk-weather-icon" aria-hidden="true">☀</div>
                <div style="min-width:0;flex:1;">
                    <strong style="font-size:0.95rem;display:block;" data-en="{{ $wTitleEn }}" data-dz="{{ $wTitleDz }}">{{ $lang === 'dz' ? $wTitleDz : $wTitleEn }}</strong>
                    <p style="font-size:0.84rem;color:var(--muted);margin:0.2rem 0 0;"
                       data-en="Thimphu {{ newsroomSetting('weather_thimphu', '8°C') }} • {{ newsroomSetting('weather_condition', 'Clear') }} • Paro {{ newsroomSetting('weather_paro', '9°C') }} • Punakha {{ newsroomSetting('weather_punakha', '14°C') }} • Bumthang {{ newsroomSetting('weather_bumthang', '5°C') }}"
                       data-dz="ཐིམ་ཕུག་ {{ newsroomSetting('weather_thimphu', '8°C') }} • སྤ་རོ་ {{ newsroomSetting('weather_paro', '9°C') }} • སྤུ་ན་ཁ་ {{ newsroomSetting('weather_punakha', '14°C') }} • བུམ་ཐང་ {{ newsroomSetting('weather_bumthang', '5°C') }}">
                        @if($lang === 'dz')
                            ཐིམ་ཕུག་ {{ newsroomSetting('weather_thimphu', '8°C') }} • སྤ་རོ་ {{ newsroomSetting('weather_paro', '9°C') }} • སྤུ་ན་ཁ་ {{ newsroomSetting('weather_punakha', '14°C') }} • བུམ་ཐང་ {{ newsroomSetting('weather_bumthang', '5°C') }}
                        @else
                            Thimphu {{ newsroomSetting('weather_thimphu', '8°C') }} • {{ newsroomSetting('weather_condition', 'Clear') }} •
                            Paro {{ newsroomSetting('weather_paro', '9°C') }} •
                            Punakha {{ newsroomSetting('weather_punakha', '14°C') }} •
                            Bumthang {{ newsroomSetting('weather_bumthang', '5°C') }}
                        @endif
                    </p>
                </div>
                <span class="font-display" style="font-size:1.7rem;font-weight:800;color:var(--maroon);flex-shrink:0;">
                    {{ str_replace('C', '', newsroomSetting('weather_thimphu', '8°C')) }}
                </span>
            </div>
            @endif
        </div>
    </section>

    @elseif($sectionKey === 'video_cinema' && newsroomFeature('enable_live_video', true))
    {{-- 6. DARK LIVE VIDEO STAGE + 4 VIDEOS REPLACING SOCIAL FEED --}}
    <section id="cinema-gallery" class="druk-cinema-section druk-deferred-band" aria-label="Live broadcast and four featured videos">
        <div class="druk-cinema-header">
            <div>
                @php
                    $vidKickerEn = newsroomSetting('label_video_kicker_en', 'LIVE • VIDEO');
                    $vidKickerDz = newsroomSetting('label_video_kicker_dz', 'ཐད་སྟོན་གློག་བརྙན།');
                    $vidTitleEn = newsroomSetting('label_video_title_en', 'Watch Bhutan, as the day unfolds');
                    $vidTitleDz = newsroomSetting('label_video_title_dz', 'འབྲུག་ཡུལ་ཐད་སྟོན་བརྙན་འཕྲིན་ལྟ་བ།');
                @endphp
                <div style="display:flex;align-items:center;gap:0.45rem;color:#F87171;font-weight:900;font-size:0.72rem;letter-spacing:0.14em;">
                    <span class="druk-dot-red live-dot" style="background:#EF4444;" aria-hidden="true"></span>
                    <span data-en="{{ $vidKickerEn }}" data-dz="{{ $vidKickerDz }}">{{ $lang === 'dz' ? $vidKickerDz : $vidKickerEn }}</span>
                </div>
                <h2 class="font-display" style="font-size:clamp(1.35rem,2.6vw,1.95rem);margin:0.4rem 0 0;color:#FFFFFF;" data-en="{{ $vidTitleEn }}" data-dz="{{ $vidTitleDz }}">
                    {{ $lang === 'dz' ? $vidTitleDz : $vidTitleEn }}
                </h2>
            </div>
            <span class="font-dz" style="font-size:0.78rem;background:rgba(255,255,255,0.12);padding:0.42rem 0.85rem;border-radius:9999px;height:fit-content;">
                གསོན་པོའི་བརྙན།
            </span>
        </div>

        <div class="druk-cinema-grid">
            <div class="druk-live-stage">
                <img src="{{ asset(optional($leadVideo)->image ?: 'public/uploads/images/bhutan/thimphu-dusk.webp') }}" alt="{{ optional($leadVideo)->title ?: 'Thimphu at dusk live newsroom feed' }}" loading="lazy" decoding="async">
                <div style="position:relative;text-align:center;padding:1.5rem;">
                    <button type="button"
                            id="druk-live-play-btn"
                            data-playing="0"
                            @if($leadVideo)
                                data-open-dialog="druk-video-dialog"
                                data-video-title="{{ $leadVideo->title }}"
                                data-video-desc="{{ $leadVideo->description }}"
                                data-video-src="{{ $leadVideo->video }}"
                                data-video-option="{{ $leadVideo->video_option }}"
                            @endif
                            class="druk-play-circle"
                            aria-label="Play featured broadcast video">▶</button>
                    <p id="druk-live-title" data-voice-translate data-default-title="{{ optional($leadVideo)->title ?: 'Thimphu at Dusk • Live Video Feed' }}" style="margin:0.85rem 0 0;font-weight:800;font-size:1.02rem;color:#FFFFFF;">
                        {{ optional($leadVideo)->title ?: 'Thimphu at Dusk • Live Video Feed' }}
                    </p>
                    <p id="druk-live-sub" data-voice-translate style="margin:0.25rem 0 0;font-size:0.78rem;color:rgba(255,255,255,0.78);">
                        {{ \Illuminate\Support\Str::limit(optional($leadVideo)->description ?: 'Tap play to watch today’s featured broadcast.', 90) }}
                    </p>
                </div>
                <span style="position:absolute;top:0.8rem;left:0.8rem;background:#DC2626;padding:0.22rem 0.55rem;font-size:0.65rem;font-weight:900;border-radius:0.2rem;" data-en="● LIVE" data-dz="● ཐད་སྟོན།">{{ $lang === 'dz' ? '● ཐད་སྟོན།' : '● LIVE' }}</span>
            </div>

            <div class="druk-social-panel">
                @php
                    $vidBadgeEn = newsroomSetting('label_video_badge_en', 'FEATURED VIDEOS');
                    $vidBadgeDz = newsroomSetting('label_video_badge_dz', 'བརྙན་འཕྲིན་བཞི།');
                @endphp
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;font-weight:800;margin-bottom:0.85rem;">
                    <span style="color:var(--gold-light);font-size:0.78rem;letter-spacing:0.12em;" data-en="{{ $vidBadgeEn }}" data-dz="{{ $vidBadgeDz }}">{{ $lang === 'dz' ? $vidBadgeDz : $vidBadgeEn }}</span>
                    <span style="font-size:0.7rem;color:rgba(255,255,255,0.68);" data-en="Tap to watch" data-dz="ལྟ་བར་ཨེབས།">{{ $lang === 'dz' ? 'ལྟ་བར་ཨེབས།' : 'Tap to watch' }}</span>
                </div>
                <div class="druk-video-grid-4">
                    @foreach($fourVideos as $vid)
                        <button type="button"
                                class="druk-video-mini-card"
                                data-open-dialog="druk-video-dialog"
                                data-video-title="{{ $vid->title }}"
                                data-video-desc="{{ $vid->description }}"
                                data-video-src="{{ $vid->video }}"
                                data-video-option="{{ $vid->video_option }}">
                            <div class="druk-video-mini-thumb">
                                <img src="{{ asset($vid->image ?: 'public/uploads/images/bhutan/rice-terraces.webp') }}" alt="{{ $vid->title }}" loading="lazy" decoding="async">
                                <span style="position:absolute;top:0.4rem;left:0.4rem;background:#DC2626;color:#FFFFFF;padding:0.12rem 0.4rem;font-size:0.58rem;font-weight:900;border-radius:0.18rem;" data-en="▶ VIDEO" data-dz="▶ བརྙན་འཕྲིན།">{{ $lang === 'dz' ? '▶ བརྙན་འཕྲིན།' : '▶ VIDEO' }}</span>
                            </div>
                            <div style="padding:0.55rem 0.65rem;">
                                <p data-voice-translate style="font-size:0.78rem;font-weight:700;line-height:1.3;margin:0;color:#FFFFFF;">{{ \Illuminate\Support\Str::limit($vid->title, 54) }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @elseif($sectionKey === 'epaper' && newsroomFeature('enable_epaper_section', true) && $bhutanEpapersList->isNotEmpty())
    {{-- 7. E-PAPER PDF PUBLICATIONS --}}
    <section id="epaper" class="druk-deferred-band" style="padding-bottom:2.25rem;">
        <div class="druk-section-head">
            <div>
                @php
                    $epKickerEn = newsroomSetting('label_epaper_kicker_en', 'PDF PUBLICATIONS');
                    $epKickerDz = newsroomSetting('label_epaper_kicker_dz', 'པི་ཌི་ཨེཕ་པར་སྐྲུན།');
                    $epTitleEn = newsroomSetting('label_epaper_title_en', 'e-Paper');
                    $epTitleDz = newsroomSetting('label_epaper_title_dz', 'གློག་རིག་ཚགས་པར།');
                @endphp
                <div class="druk-kicker" data-en="{{ $epKickerEn }}" data-dz="{{ $epKickerDz }}">{{ $lang === 'dz' ? $epKickerDz : $epKickerEn }}</div>
                <h2 class="druk-sec-title" data-en="{{ $epTitleEn }}" data-dz="{{ $epTitleDz }}">{{ $lang === 'dz' ? $epTitleDz : $epTitleEn }}</h2>
            </div>
            <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                @if(newsroomFeature('epaper_require_subscription', true))
                    @if(hasActiveEpaperAccess())
                        <a href="{{ route('epaper.subscribe') }}" class="druk-badge-gold" style="background:#059669;color:#FFFFFF;" data-en="✓ SUBSCRIBER UNLOCKED" data-dz="✓ མངགས་ཉོ་ཁ་ཕྱེ་ཡོད།">
                            {{ $lang === 'dz' ? '✓ མངགས་ཉོ་ཁ་ཕྱེ་ཡོད།' : '✓ SUBSCRIBER UNLOCKED' }}
                        </a>
                    @else
                        <a href="{{ route('epaper.subscribe') }}" class="druk-btn-gold" style="min-height:34px;padding:0.35rem 0.85rem;font-size:0.74rem;" data-en="🔒 Subscribe ({{ newsroomSetting('epaper_plan_price', 'Nu. 500/Yr') }})" data-dz="🔒 མངགས་ཉོ་འབད། ({{ newsroomSetting('epaper_plan_price', 'Nu. 500/Yr') }})">
                            {{ $lang === 'dz' ? ('🔒 མངགས་ཉོ་འབད། (' . newsroomSetting('epaper_plan_price', 'Nu. 500/Yr') . ')') : ('🔒 Subscribe (' . newsroomSetting('epaper_plan_price', 'Nu. 500/Yr') . ')') }}
                        </a>
                    @endif
                @endif
                <span class="druk-head-action" data-en="{{ $bhutanEpapersList->count() }} Editions Available" data-dz="པར་སྐྲུན་ {{ $bhutanEpapersList->count() }} ཐོབ་ཚུགས།">{{ $lang === 'dz' ? ('པར་སྐྲུན་ ' . $bhutanEpapersList->count() . ' ཐོབ་ཚུགས།') : ($bhutanEpapersList->count() . ' Editions Available') }}</span>
            </div>
        </div>

        <div class="druk-grid-4">
            @foreach($bhutanEpapersList->take($epaperCount) as $idx => $epaper)
                @php $epUnlocked = hasActiveEpaperAccess($epaper); @endphp
                <article class="druk-card">
                    <div class="druk-epaper-cover">
                        @if(!empty($epaper->cover_image))
                            <img src="{{ asset($epaper->cover_image) }}" alt="{{ $epaper->title }}" loading="lazy" decoding="async">
                            <div style="position:absolute;inset:0;z-index:2;background:linear-gradient(to top,rgba(26,18,14,0.92) 8%,rgba(26,18,14,0.28) 48%,transparent 100%);padding:0.9rem;display:flex;flex-direction:column;justify-content:flex-end;">
                                <span style="font-size:0.64rem;letter-spacing:0.12em;color:var(--gold-light);font-weight:900;">
                                    {{ optional($epaper->edition_date)->format('d M Y') }} • {{ $epaper->pages_count }}P
                                    @if(!$epUnlocked)
                                        • <span data-en="🔒 PAID" data-dz="🔒 དངུལ་སྤྲོད།">{{ $lang === 'dz' ? '🔒 དངུལ་སྤྲོད།' : '🔒 PAID' }}</span>
                                    @elseif(!empty($epaper->is_free))
                                        • <span data-en="FREE" data-dz="རིན་མེད།">{{ $lang === 'dz' ? 'རིན་མེད།' : 'FREE' }}</span>
                                    @endif
                                </span>
                                <div class="font-display" style="font-size:0.92rem;color:#FFFFFF;font-weight:800;line-height:1.25;margin-top:0.2rem;"
                                     data-en="{{ $epaper->title }}"
                                     data-dz="{{ $epaper->dzongkha_title ?: $epaper->title }}">
                                    {{ ($lang === 'dz' && !empty($epaper->dzongkha_title)) ? $epaper->dzongkha_title : $epaper->title }}
                                </div>
                            </div>
                        @else
                            <div style="padding:1rem;height:100%;display:flex;flex-direction:column;justify-content:space-between;background:var(--paper);">
                                <span style="font-size:0.65rem;letter-spacing:0.12em;color:var(--maroon);font-weight:900;">
                                    GYALCHI SARSHOG • {{ optional($epaper->edition_date)->format('d M Y') }}
                                </span>
                                <div class="font-display" style="font-size:1.05rem;color:var(--maroon-deep);font-weight:800;">{{ $epaper->title }}</div>
                                <div style="display:flex;justify-content:space-between;font-size:0.72rem;font-weight:700;color:var(--muted);">
                                    <span>{{ $epaper->pages_count }} pages</span>
                                    <span>{{ $epUnlocked ? ($epaper->downloads_count . ' reads') : '🔒 Paid Only' }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div style="padding:0.85rem;display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;">
                        @if($epUnlocked)
                            <a href="{{ route('epaper.read', $epaper->id) }}"
                               class="druk-btn-maroon"
                               style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;"
                               data-en="Read PDF"
                               data-dz="ལྷག་ནི།">
                                {{ $lang === 'dz' ? 'ལྷག་ནི།' : 'Read PDF' }}
                            </a>
                            <a href="{{ route('epaper.download', $epaper->id) }}" class="druk-btn-gold" style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;text-align:center;" data-en="Download PDF" data-dz="ཕབ་ལེན།">{{ $lang === 'dz' ? 'ཕབ་ལེན།' : 'Download PDF' }}</a>
                        @else
                            <button type="button"
                                    class="druk-btn-maroon"
                                    style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;"
                                    data-open-dialog="druk-epaper-gate-dialog"
                                    data-gate-title="{{ $epaper->title }}"
                                    data-gate-edition="{{ $epaper->id }}"
                                    data-en="🔒 Read PDF"
                                    data-dz="🔒 ལྷག་ནི།">
                                {{ $lang === 'dz' ? '🔒 ལྷག་ནི།' : '🔒 Read PDF' }}
                            </button>
                            <button type="button"
                                    class="druk-btn-gold"
                                    style="min-height:38px;padding:0.4rem 0.6rem;font-size:0.74rem;"
                                    data-open-dialog="druk-epaper-gate-dialog"
                                    data-gate-title="{{ $epaper->title }}"
                                    data-gate-edition="{{ $epaper->id }}"
                                    data-en="🔒 Download"
                                    data-dz="🔒 ཕབ་ལེན།">
                                {{ $lang === 'dz' ? '🔒 ཕབ་ལེན།' : '🔒 Download' }}
                            </button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @elseif($sectionKey === 'archive' && newsroomFeature('enable_archive_section', true))
    {{-- 8. INTERACTIVE ARCHIVE SEARCH --}}
    <section id="archive" class="druk-panel-white druk-deferred-band" style="margin-bottom:2.25rem;" aria-label="Archive search">
        @php
            $arcKickerEn = newsroomSetting('label_archive_kicker_en', 'PAST EDITIONS');
            $arcKickerDz = newsroomSetting('label_archive_kicker_dz', 'ཚགས་པར་མཛོད་ཁང་།');
            $arcTitleEn = newsroomSetting('label_archive_title_en', 'Explore Archive');
            $arcTitleDz = newsroomSetting('label_archive_title_dz', 'མཛོད་ཁང་འཚོལ་ཞིབ།');
            $arcMonths = array_values(array_filter(array_map('trim', explode(',', newsroomSetting('archive_months', 'December,November,October')))));
            $arcYears = array_values(array_filter(array_map('trim', explode(',', newsroomSetting('archive_years', '2026,2025')))));
            $rawQuick = trim((string) newsroomSetting('archive_quick_dates', 'auto'));
            if ($rawQuick === '' || strtolower($rawQuick) === 'auto') {
                $quickDatesList = ($archiveEditionDates ?? collect())->map(fn($d) => \Carbon\Carbon::parse($d))->values();
            } else {
                $quickDatesList = collect(explode(',', $rawQuick))->map(fn($d) => trim($d))->filter()->map(fn($d) => \Carbon\Carbon::parse($d))->values();
            }
            $defaultDay = $quickDatesList->isNotEmpty() ? (int) $quickDatesList->first()->format('j') : 6;
        @endphp
        <div class="druk-section-head" style="margin-bottom:1rem;">
            <div>
                <div class="druk-kicker" data-en="{{ $arcKickerEn }}" data-dz="{{ $arcKickerDz }}">{{ $lang === 'dz' ? $arcKickerDz : $arcKickerEn }}</div>
                <h2 class="druk-sec-title" data-en="{{ $arcTitleEn }}" data-dz="{{ $arcTitleDz }}">{{ $lang === 'dz' ? $arcTitleDz : $arcTitleEn }}</h2>
            </div>
        </div>

        <form id="druk-archive-form" action="{{ route('archive.search') }}" method="GET" style="display:grid;gap:0.75rem;grid-template-columns:repeat(auto-fit,minmax(min(100%,180px),1fr));">
            <div>
                <label for="archive-day" style="font-size:0.72rem;font-weight:800;color:var(--muted);display:block;margin-bottom:0.3rem;" data-en="DAY" data-dz="ཚེས་གྲངས།">{{ $lang === 'dz' ? 'ཚེས་གྲངས།' : 'DAY' }}</label>
                <select id="archive-day" name="day" class="druk-input">
                    <option value="">All Days</option>
                    @for($d = 1; $d <= 31; $d++)
                        <option value="{{ $d }}" {{ $d === $defaultDay ? 'selected' : '' }}>{{ str_pad((string)$d, 2, '0', STR_PAD_LEFT) }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="archive-month" style="font-size:0.72rem;font-weight:800;color:var(--muted);display:block;margin-bottom:0.3rem;" data-en="MONTH" data-dz="ཟླ་བ།">{{ $lang === 'dz' ? 'ཟླ་བ།' : 'MONTH' }}</label>
                <select id="archive-month" name="month" class="druk-input">
                    @foreach($arcMonths as $mIdx => $mName)
                        <option value="{{ $mName }}" {{ $mIdx === 0 ? 'selected' : '' }}>{{ $mName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="archive-year" style="font-size:0.72rem;font-weight:800;color:var(--muted);display:block;margin-bottom:0.3rem;" data-en="YEAR" data-dz="སྤྱི་ལོ།">{{ $lang === 'dz' ? 'སྤྱི་ལོ།' : 'YEAR' }}</label>
                <select id="archive-year" name="year" class="druk-input">
                    @foreach($arcYears as $yIdx => $yVal)
                        <option value="{{ $yVal }}" {{ $yIdx === 0 ? 'selected' : '' }}>{{ $yVal }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;align-items:flex-end;">
                @php
                    $arcBtnEn = newsroomSetting('label_archive_btn_en', 'Search Archive');
                    $arcBtnDz = newsroomSetting('label_archive_btn_dz', 'མཛོད་ཁང་འཚོལ་ཞིབ།');
                @endphp
                <button type="submit" class="druk-btn-maroon" style="width:100%;" data-en="{{ $arcBtnEn }}" data-dz="{{ $arcBtnDz }}">{{ $lang === 'dz' ? $arcBtnDz : $arcBtnEn }}</button>
            </div>
        </form>

        <div class="druk-date-chips" role="group" aria-label="Quick edition dates">
            @foreach($quickDatesList as $qIdx => $qDate)
                <button type="button"
                        class="druk-date-chip {{ $qIdx === 0 ? 'is-active' : '' }}"
                        data-archive-day="{{ $qDate->format('j') }}"
                        data-archive-month="{{ $qDate->format('F') }}"
                        data-archive-year="{{ $qDate->format('Y') }}">
                    <span style="display:block;font-size:0.62rem;font-weight:800;">{{ strtoupper($qDate->format('M')) }}</span>
                    <strong>{{ $qDate->format('d') }}</strong>
                </button>
            @endforeach
        </div>

        <div id="druk-archive-results" aria-live="polite" hidden style="margin-top:1rem;"></div>

        <div class="druk-grid-3" style="margin-top:1.25rem;">
            @foreach($latestnews->take(3) as $arcItem)
                @php $arcEnOnly = $isEnglishItem($arcItem); @endphp
                <a href="{{ $articleUrl($arcItem) }}" style="border:1px solid var(--line);border-radius:0.35rem;padding:0.85rem;font-size:0.84rem;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;background:var(--surface);">
                    <span>{{ $arcItem->date ? date('d M', strtotime($arcItem->date)) : 'Recent' }} — <span data-en="{{ \Illuminate\Support\Str::limit($arcItem->title, 44) }}" data-dz="{{ $arcEnOnly ? \Illuminate\Support\Str::limit($arcItem->title, 44) : \Illuminate\Support\Str::limit($arcItem->dzongkha_title ?: $arcItem->title, 44) }}">{{ ($lang === 'dz' && !$arcEnOnly && !empty($arcItem->dzongkha_title)) ? \Illuminate\Support\Str::limit($arcItem->dzongkha_title, 44) : \Illuminate\Support\Str::limit($arcItem->title, 44) }}</span></span>
                    <span style="color:var(--maroon);font-weight:800;">→</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif
@endforeach
</main>

{{-- Opinion / Editor Full Message <dialog> --}}
<dialog id="druk-editor-dialog" class="druk-dialog" aria-labelledby="druk-editor-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;">
                <span data-en="{{ strtoupper($opinionKickerEn) }}" data-dz="{{ $opinionKickerDz }}">{{ $lang === 'dz' ? $opinionKickerDz : strtoupper($opinionKickerEn) }}</span> • <span class="font-dz">{{ $opinionKickerDz }}</span>
            </div>
            <h3 id="druk-editor-dialog-title" class="font-display" style="margin:0.2rem 0 0;font-size:1.25rem;" data-en="{{ $editorTitleEn }}" data-dz="{{ $editorTitleDz }}">
                {{ $lang === 'dz' ? $editorTitleDz : $editorTitleEn }}
            </h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close modal">✕</button>
    </div>
    <div class="druk-dialog-body druk-prose">
        <p style="font-size:1.05rem;font-style:italic;font-family:var(--font-display);margin-top:0;" data-en="{{ $editorQuoteEn }}" data-dz="{{ $editorQuoteDz }}">
            {{ $lang === 'dz' ? $editorQuoteDz : $editorQuoteEn }}
        </p>
        <p data-en="{{ $editorBodyEn }}" data-dz="{{ $editorBodyDz }}">{{ $lang === 'dz' ? $editorBodyDz : $editorBodyEn }}</p>
        <p style="font-weight:800;margin-bottom:0;">
            — {{ newsroomSetting('editor_name', 'Dorji Wangchuk') }}, {{ newsroomSetting('editor_role', 'Editor-in-Chief') }}
        </p>
    </div>
</dialog>

{{-- Video Cinema Preview <dialog> --}}
<dialog id="druk-video-dialog" class="druk-dialog" aria-labelledby="druk-video-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;" data-en="GYALCHI VIDEO" data-dz="གསོན་པོའི་བརྙན།">{{ $lang === 'dz' ? 'གསོན་པོའི་བརྙན།' : 'GYALCHI VIDEO' }}</div>
            <h3 id="druk-video-dialog-title" class="font-display" data-video-modal-title style="margin:0.2rem 0 0;font-size:1.2rem;" data-en="Broadcast Story" data-dz="བརྙན་འཕྲིན་གནས་ཚུལ།">{{ $lang === 'dz' ? 'བརྙན་འཕྲིན་གནས་ཚུལ།' : 'Broadcast Story' }}</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close video modal">✕</button>
    </div>
    <div class="druk-dialog-body">
        <div data-video-modal-stage style="border-radius:0.45rem;overflow:hidden;background:#000000;aspect-ratio:16/9;"></div>
        <p data-video-modal-desc class="druk-prose" style="margin:0.9rem 0 0;font-size:0.92rem;color:var(--muted);"></p>
    </div>
</dialog>
@endsection
