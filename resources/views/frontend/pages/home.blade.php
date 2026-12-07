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
        $slug = !empty($item->news_categoryslug) ? strtolower($item->news_categoryslug) : 'national-news';
        if (Route::has($slug . '.details')) {
            return route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)]);
        }
        $firstCat = newscategories()->first();
        if ($firstCat && Route::has(strtolower($firstCat->slug) . '.details')) {
            return route(strtolower($firstCat->slug) . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)]);
        }
        return url('/');
    };

    $catRoute = function ($slug, $name) {
        $s = strtolower((string) $slug);
        return Route::has($s) ? route($s, [$name]) : url('/#desks-showcase');
    };

    $heroLead = $latestnews->first();
    $heroSubTiles = $latestnews->slice(1, 4);
    $wireStories = $latestnews->slice(5, 8);
    $visualShorts = $latestnews->take(10);
    $todayStories = $latestnews->take(12);
    $todayCats = $todayStories->pluck('news_category')->filter()->unique()->values();
    $firstLeadId = optional($heroLead)->id;
    $activePollOptions = optional($activePoll)->options ?? collect();
    $totalPollVotes = max(1, (int) $activePollOptions->sum('votes_count'));

    $nationalList = $latestnewsnational;
    $worldList = $latestnewsworld;
    $businessList = $latestnewsbusiness;
    $sportsList = $latestnewssports;
    $cultureList = $latestnewslifestyle;
    $educationList = $latestnewseducation ?? $latestnewstechnology;
    $opinionList = $latestnewsopinion ?? collect();
    $dzongkhagHubList = $latestnewspolitics->concat(
        $latestnews->whereNotIn('id', $latestnewspolitics->pluck('id')->all())->take(10)
    )->unique('id')->values();

    $heavySpreads = [
        [
            'pair' => [
                [
                    'id' => 'desk-national', 'kicker_en' => 'NATIONAL & PARLIAMENT', 'kicker_dz' => 'རྒྱལ་ཡོངས་དང་ཚོགས་འདུ།',
                    'title_en' => 'National Affairs & Civic Policy', 'title_dz' => 'རྒྱལ་ཡོངས་དང་གཞུང་འབྲེལ།',
                    'items' => $nationalList, 'fallback' => 'public/uploads/images/bhutan/hero-dzong.webp',
                    'url' => $catRoute('national-news', 'National'),
                ],
                [
                    'id' => 'desk-world', 'kicker_en' => 'HIMALAYAN WORLD & CLIMATE', 'kicker_dz' => 'ཧི་མ་ལ་ཡ་དང་འཛམ་གླིང་།',
                    'title_en' => 'World, Glaciers & Regional Ties', 'title_dz' => 'འཛམ་གླིང་དང་གནམ་གཤིས།',
                    'items' => $worldList, 'fallback' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                    'url' => $catRoute('world-news', 'World'),
                ],
            ],
        ],
        [
            'pair' => [
                [
                    'id' => 'desk-business', 'kicker_en' => 'ECONOMY, MARKETS & STARTUPS', 'kicker_dz' => 'ཚོང་འབྲེལ་དང་དཔལ་འབྱོར།',
                    'title_en' => 'Business, Trade & Craft', 'title_dz' => 'ཚོང་འབྲེལ་དང་གསར་གཏོད།',
                    'items' => $businessList, 'fallback' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                    'url' => $catRoute('business-news', 'Business'),
                ],
                [
                    'id' => 'desk-sports', 'kicker_en' => 'ARCHERY, FOOTBALL & TRAILS', 'kicker_dz' => 'སྦ་མདའ་དང་རྩེད་རིགས།',
                    'title_en' => 'Sports & Mountain Games', 'title_dz' => 'རྒྱལ་ཡོངས་རྩེད་རིགས།',
                    'items' => $sportsList, 'fallback' => 'public/uploads/images/bhutan/mask-dance.webp',
                    'url' => $catRoute('sports-news', 'Sports'),
                ],
            ],
        ],
    ];
@endphp

<main class="druk-container">
    {{-- QUICK-JUMP TOUCH STRIP (ALL DEVICES) --}}
    <nav class="druk-jump-rail" aria-label="Quick section directory">
        <a href="#top-stories" class="druk-jump-pill" data-en="Top Stories" data-dz="གནས་ཚུལ་གཙོ་བོ།">{{ $lang === 'dz' ? 'གནས་ཚུལ་གཙོ་བོ།' : 'Top Stories' }}</a>
        <a href="#visual-stories" class="druk-jump-pill" data-en="Visual Shorts" data-dz="པར་རིས་མགྱོགས་སྟོན།">{{ $lang === 'dz' ? 'པར་རིས་མགྱོགས་སྟོན།' : 'Visual Shorts' }}</a>
        <a href="#today-news" class="druk-jump-pill" data-en="Today’s Editions" data-dz="དེ་རིང་གི་གནས་ཚུལ།">{{ $lang === 'dz' ? 'དེ་རིང་གི་གནས་ཚུལ།' : 'Today’s Editions' }}</a>
        <a href="#desk-national" class="druk-jump-pill" data-en="National" data-dz="རྒྱལ་ཡོངས།">{{ $lang === 'dz' ? 'རྒྱལ་ཡོངས།' : 'National' }}</a>
        <a href="#desk-world" class="druk-jump-pill" data-en="World" data-dz="འཛམ་གླིང་།">{{ $lang === 'dz' ? 'འཛམ་གླིང་།' : 'World' }}</a>
        <a href="#desk-business" class="druk-jump-pill" data-en="Business" data-dz="ཚོང་འབྲེལ།">{{ $lang === 'dz' ? 'ཚོང་འབྲེལ།' : 'Business' }}</a>
        <a href="#desk-sports" class="druk-jump-pill" data-en="Sports" data-dz="རྩེད་རིགས།">{{ $lang === 'dz' ? 'རྩེད་རིགས།' : 'Sports' }}</a>
        <a href="#dzongkhag-desk" class="druk-jump-pill" data-en="20 Dzongkhags" data-dz="རྫོང་ཁག་ཉི་ཤུ།">{{ $lang === 'dz' ? 'རྫོང་ཁག་ཉི་ཤུ།' : '20 Dzongkhags' }}</a>
        <a href="#cinema-gallery" class="druk-jump-pill" data-en="Videos & Photos" data-dz="བརྙན་འཕྲིན་དང་པར།">{{ $lang === 'dz' ? 'བརྙན་འཕྲིན་དང་པར།' : 'Videos & Photos' }}</a>
        <a href="#epaper" class="druk-jump-pill" data-en="e-Paper PDF" data-dz="གློག་རིག་ཚགས་པར། PDF">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར། PDF' : 'e-Paper PDF' }}</a>
    </nav>

    {{-- 1. BIG STORY 3-COLUMN INDIA-TODAY COMMAND SPREAD --}}
    <section id="top-stories" class="druk-command-grid" aria-label="Top national stories and live wire">
        {{-- Left Column: Big Story Hero + 2x2 Visual Briefs --}}
        <div>
            @if($heroLead)
                @php
                    $heroImg = asset(primaryArticleImage($heroLead->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                    $heroCatUrl = $catRoute($heroLead->news_categoryslug, $heroLead->news_category ?: 'National');
                @endphp
                <article class="druk-hero-lead" style="min-height:390px;">
                    <img src="{{ $heroImg }}" alt="{{ $heroLead->title }}" fetchpriority="high" loading="eager" width="800" height="500">
                    <div class="druk-hero-scrim" aria-hidden="true"></div>
                    <div class="druk-hero-content">
                        <span class="druk-badge-gold">
                            <span data-en="{{ strtoupper($heroLead->news_category ?: 'BIG STORY') }}" data-dz="{{ $heroLead->news_category_dz ?: strtoupper($heroLead->news_category ?: 'NATIONAL') }}">{{ $lang === 'dz' ? ($heroLead->news_category_dz ?: $heroLead->news_category) : strtoupper($heroLead->news_category ?: 'BIG STORY') }}</span>
                            • {{ $heroLead->location ?: 'Thimphu' }} • {{ $heroLead->date ? date('d M', strtotime($heroLead->date)) : 'TODAY' }}
                        </span>
                        <h2 class="druk-hero-title">
                            <a href="{{ $articleUrl($heroLead) }}" data-en="{{ $heroLead->title }}" data-dz="{{ $heroLead->dzongkha_title ?: $heroLead->title }}">
                                {{ $lang === 'dz' && !empty($heroLead->dzongkha_title) ? $heroLead->dzongkha_title : $heroLead->title }}
                            </a>
                        </h2>
                        <p class="druk-hero-summary" data-en="{{ \Illuminate\Support\Str::limit($heroLead->summary, 150) }}" data-dz="{{ \Illuminate\Support\Str::limit($heroLead->dzongkha_summary ?: $heroLead->summary, 150) }}">
                            {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($heroLead->dzongkha_summary) ? $heroLead->dzongkha_summary : $heroLead->summary, 150) }}
                        </p>
                        <div class="druk-hero-cta">
                            <a href="{{ $articleUrl($heroLead) }}" class="druk-cta-solid" data-en="Read the story" data-dz="གསར་འགྱུར་ཆ་ཚང་ལྷག">{{ $lang === 'dz' ? 'གསར་འགྱུར་ཆ་ཚང་ལྷག' : 'Read the story' }}</a>
                            <a href="{{ $heroCatUrl }}" class="druk-cta-outline" data-en="More in {{ $heroLead->news_category ?: 'National' }}" data-dz="{{ $heroLead->news_category_dz ?: 'རྒྱལ་ཡོངས།' }} གནས་ཚུལ་གཞན།">{{ $lang === 'dz' ? (($heroLead->news_category_dz ?: 'རྒྱལ་ཡོངས།') . ' གནས་ཚུལ་གཞན།') : ('More in ' . ($heroLead->news_category ?: 'National')) }}</a>
                        </div>
                    </div>
                </article>
            @endif

            <div class="druk-lead-subgrid">
                @foreach($heroSubTiles as $subItem)
                    @php
                        $subImg = asset(primaryArticleImage($subItem->image, 'public/uploads/images/bhutan/mask-dance.webp'));
                    @endphp
                    <a href="{{ $articleUrl($subItem) }}" class="druk-subtile">
                        <div class="druk-subtile-img">
                            <img src="{{ $subImg }}" alt="{{ $subItem->title }}" loading="eager" width="160" height="120">
                        </div>
                        <div style="min-width:0;">
                            <div style="font-size:0.64rem;font-weight:900;color:var(--maroon);text-transform:uppercase;" data-en="{{ strtoupper($subItem->news_category ?: 'NEWS') }} • {{ $subItem->location ?: 'Bhutan' }}" data-dz="{{ ($subItem->news_category_dz ?: $subItem->news_category) }} • {{ $subItem->location ?: 'འབྲུག' }}">
                                {{ strtoupper($subItem->news_category ?: 'NEWS') }} • {{ $subItem->location ?: 'Bhutan' }}
                            </div>
                            <h3 class="font-display" style="font-size:0.9rem;line-height:1.26;margin:0.18rem 0 0;" data-en="{{ \Illuminate\Support\Str::limit($subItem->title, 72) }}" data-dz="{{ \Illuminate\Support\Str::limit($subItem->dzongkha_title ?: $subItem->title, 72) }}">
                                {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($subItem->dzongkha_title) ? $subItem->dzongkha_title : $subItem->title, 72) }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Middle Column: THE LATEST WIRE (High-Density Bullet Stream) --}}
        <section class="druk-wire-box" aria-label="The latest live newsroom wire">
            <div class="druk-wire-head">
                <div style="display:flex;align-items:center;gap:0.45rem;">
                    <span class="druk-dot-red live-dot" aria-hidden="true"></span>
                    <strong style="font-size:0.78rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="THE LATEST NEWS WIRE" data-dz="གསར་ཤོས་ཐད་སྟོན་གནས་ཚུལ།">{{ $lang === 'dz' ? 'གསར་ཤོས་ཐད་སྟོན་གནས་ཚུལ།' : 'THE LATEST NEWS WIRE' }}</strong>
                </div>
                <span class="font-dz" style="font-size:0.76rem;color:var(--gold-ink);">གསར་ཤོས།</span>
            </div>

            <div class="druk-wire-list">
                @foreach($wireStories as $wItem)
                    <a href="{{ $articleUrl($wItem) }}" class="druk-wire-item">
                        <span class="druk-wire-tag" data-en="{{ $wItem->news_category ?: 'Desk' }}" data-dz="{{ $wItem->news_category_dz ?: ($wItem->news_category ?: 'Desk') }}">{{ $wItem->news_category ?: 'Desk' }}</span>
                        <div style="min-width:0;">
                            <div style="font-size:0.68rem;color:var(--muted);">{{ $wItem->date ? date('d M', strtotime($wItem->date)) : 'NOW' }} • {{ $wItem->location ?: 'Thimphu' }}</div>
                            <strong style="font-size:0.86rem;line-height:1.3;display:block;color:var(--ink);" data-en="{{ \Illuminate\Support\Str::limit($wItem->title, 76) }}" data-dz="{{ \Illuminate\Support\Str::limit($wItem->dzongkha_title ?: $wItem->title, 76) }}">
                                {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($wItem->dzongkha_title) ? $wItem->dzongkha_title : $wItem->title, 76) }}
                            </strong>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Right Column: Sidebar Tabs + Instant Ngultrum / Weather Box --}}
        <div class="druk-command-sidebar" style="display:flex;flex-direction:column;gap:1rem;">
            <aside class="druk-sidebar-box" data-tabs-root aria-label="Newsroom updates" style="flex:1;">
                <div class="druk-sidebar-top">
                    <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);" data-en="LATEST UPDATES" data-dz="གསར་ཤོས་གནས་ཚུལ།">{{ $lang === 'dz' ? 'གསར་ཤོས་གནས་ཚུལ།' : 'LATEST UPDATES' }}</span>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">གསར་ཤོས།</span>
                </div>

                <div class="druk-tab-row" role="tablist" aria-label="Updates tabs">
                    <button type="button" class="druk-tab-btn is-active" role="tab" aria-selected="true" data-tab-target="latest" data-en="Latest" data-dz="གསར་ཤོས།">{{ $lang === 'dz' ? 'གསར་ཤོས།' : 'Latest' }}</button>
                    <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="popular" data-en="Most Read" data-dz="ཀློག་མང་ཤོས།">{{ $lang === 'dz' ? 'ཀློག་མང་ཤོས།' : 'Most Read' }}</button>
                    <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="comments" data-en="Comments" data-dz="བསམ་འཆར།">{{ $lang === 'dz' ? 'བསམ་འཆར།' : 'Comments' }}</button>
                </div>

                <div class="druk-tab-panel" data-tab-panel="latest" role="tabpanel">
                    @foreach($latestnews->slice(13, 5) as $upd)
                        <a href="{{ $articleUrl($upd) }}" class="druk-update-item">
                            <span class="druk-update-time">{{ $upd->date ? date('d M', strtotime($upd->date)) : 'NOW' }}</span>
                            <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($upd->title, 62) }}" data-dz="{{ \Illuminate\Support\Str::limit($upd->dzongkha_title ?: $upd->title, 62) }}">
                                {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($upd->dzongkha_title) ? $upd->dzongkha_title : $upd->title, 62) }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="druk-tab-panel" data-tab-panel="popular" role="tabpanel" hidden>
                    @foreach($popularsnews->take(5) as $pop)
                        <a href="{{ $articleUrl($pop) }}" class="druk-update-item">
                            <span class="druk-update-time">{{ number_format((int) $pop->viewers) }} reads</span>
                            <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($pop->title, 62) }}" data-dz="{{ \Illuminate\Support\Str::limit($pop->dzongkha_title ?: $pop->title, 62) }}">
                                {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($pop->dzongkha_title) ? $pop->dzongkha_title : $pop->title, 62) }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="druk-tab-panel" data-tab-panel="comments" role="tabpanel" hidden>
                    @forelse($recentComments->take(5) as $cmt)
                        <div class="druk-update-item">
                            <span class="druk-update-time">{{ $cmt->name }}</span>
                            <span class="druk-update-headline">“{{ \Illuminate\Support\Str::limit($cmt->comment, 58) }}”</span>
                        </div>
                    @empty
                        <div class="druk-update-item">
                            <span class="druk-update-time">Readers</span>
                            <span class="druk-update-headline">Join the conversation on today’s articles below.</span>
                        </div>
                    @endforelse
                </div>

                <a href="#archive" class="druk-sidebar-cta" data-en="View all updates" data-dz="གནས་ཚུལ་ཆ་ཚང་ལྟ་བ།">View all updates</a>
            </aside>

            {{-- Compact Ngultrum & Weather Desk Right Near Top Fold --}}
            <div class="druk-rate-box" style="padding:0.85rem 1rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;">
                    <strong style="font-size:0.74rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="MARKETS & WEATHER" data-dz="དངུལ་ཀྲམ་དང་གནམ་གཤིས།">MARKETS &amp; WEATHER</strong>
                    <span class="font-dz" style="font-size:0.74rem;color:var(--gold-ink);">དངུལ་ཀྲམ།</span>
                </div>
                <div class="druk-rate-row"><span>1 USD ⇄ BTN</span><strong>{{ newsroomSetting('rate_usd', 'Nu. 84.40') }}</strong></div>
                <div class="druk-rate-row"><span>1 INR ⇄ BTN (Pegged)</span><strong>{{ newsroomSetting('rate_inr', 'Nu. 1.00') }}</strong></div>
                <div class="druk-rate-row"><span>1 EUR ⇄ BTN</span><strong>{{ newsroomSetting('rate_eur', 'Nu. 89.20') }}</strong></div>
            </div>
        </div>
    </section>

    {{-- 2. VISUAL STORIES & SHORTS HORIZONTAL CAROUSEL (INDIA TODAY STYLE) --}}
    @if(newsroomFeature('enable_visual_stories', true))
    <section id="visual-stories" class="druk-carousel-section" role="region" aria-roledescription="carousel" aria-label="Bhutan Visual Stories and Shorts" data-carousel>
        <div class="druk-carousel-head">
            <div>
                <div class="druk-kicker" data-en="VISUAL STORIES • SWIPE" data-dz="པར་རིས་མགྱོགས་སྟོན།">VISUAL STORIES • SWIPE</div>
                <h2 class="druk-sec-title" style="font-size:clamp(1.35rem,2.5vw,1.85rem);" data-en="In Pictures: Dispatches Across Bhutan" data-dz="པར་རིས་ཐོག་འབྲུག་ཡུལ་གནས་ཚུལ།">In Pictures: Dispatches Across Bhutan</h2>
            </div>
            <div class="druk-carousel-nav">
                <button type="button" class="druk-carousel-btn" data-carousel-dir="prev" aria-label="Previous visual story">‹</button>
                <button type="button" class="druk-carousel-btn" data-carousel-dir="next" aria-label="Next visual story">›</button>
            </div>
        </div>

        <div class="druk-carousel-track" data-carousel-track tabindex="0" role="group" aria-label="Visual story slides">
            @foreach($visualShorts->values() as $vIdx => $vSlide)
                @php $vImg = asset(primaryArticleImage($vSlide->image, 'public/uploads/images/bhutan/mask-dance.webp')); @endphp
                <a href="{{ $articleUrl($vSlide) }}"
                   class="druk-short-slide"
                   role="group"
                   aria-roledescription="slide"
                   aria-label="{{ $vIdx + 1 }} of {{ $visualShorts->count() }}">
                    <img src="{{ $vImg }}" alt="{{ $vSlide->title }}" loading="lazy" width="240" height="340">
                    <div class="druk-hero-scrim" aria-hidden="true"></div>
                    <div class="druk-short-body">
                        <span class="druk-badge-gold" style="font-size:0.6rem;padding:0.18rem 0.42rem;">{{ $vSlide->location ?: 'Bhutan' }}</span>
                        <h3 class="font-display" style="font-size:0.96rem;line-height:1.24;margin:0.38rem 0 0;color:#FFFFFF;" data-en="{{ \Illuminate\Support\Str::limit($vSlide->title, 58) }}" data-dz="{{ \Illuminate\Support\Str::limit($vSlide->dzongkha_title ?: $vSlide->title, 58) }}">
                            {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($vSlide->dzongkha_title) ? $vSlide->dzongkha_title : $vSlide->title, 58) }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
        <p class="visually-hidden" role="status" aria-live="polite" data-carousel-status></p>
    </section>
    @endif

    {{-- 3. TOP BHUTAN SPONSOR CALLOUT --}}
    <section aria-label="Advertisement" style="margin-bottom:2rem;">
        <div class="druk-ad-label" data-en="— ADVERTISEMENT —" data-dz="— ཚོང་བསྒྲགས། —">— ADVERTISEMENT —</div>
        <div class="druk-sponsor-top">
            <div style="min-width:0;">
                <div style="font-size:0.75rem;font-weight:800;color:var(--maroon);letter-spacing:0.14em;text-transform:uppercase;">
                    {{ newsroomSetting('top_sponsor_kicker', 'BHUTAN • JOURNEY • TRUST') }}
                </div>
                <h3 class="font-display" style="font-size:1.5rem;margin:0.25rem 0 0;">
                    {{ newsroomSetting('top_sponsor_title', 'Fly with the colours of home.') }}
                </h3>
                <p style="font-size:0.88rem;color:var(--muted);margin:0.25rem 0 0;">
                    {{ newsroomSetting('top_sponsor_subtitle', 'A premium placement for a Bhutanese brand. National Print & Digital Desk • Thimphu') }}
                </p>
            </div>
            <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="flex-shrink:0;" data-en="Advertise Here" data-dz="ཚོང་བསྒྲགས་འཇོག">Advertise Here</a>
        </div>
    </section>

    {{-- 4. TODAY'S NEWS (12 STORIES WITH ALL 8 DESK FILTERS & BOOKMARKS) --}}
    <section id="today-news" style="padding-bottom:2.25rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker" data-en="EVERYDAY POST" data-dz="ཉིན་ལྟར་གནས་ཚུལ།">EVERYDAY POST</div>
                <h2 class="druk-sec-title" data-en="Today’s News" data-dz="དེ་རིང་གི་གནས་ཚུལ།">Today’s News</h2>
                <div class="druk-sec-dz">དེ་རིང་གི་གནས་ཚུལ།</div>
            </div>
            <a href="{{ route('search') }}" class="druk-head-action" data-en="All stories →" data-dz="གསར་འགྱུར་ཆ་ཚང་། →">All stories →</a>
        </div>

        <div class="druk-pills-row" role="group" aria-label="Filter stories by category">
            <button type="button" class="druk-pill is-active" data-filter-cat="All" aria-pressed="true" data-en="All Editions" data-dz="ཚང་མ།">All Editions</button>
            @foreach($todayCats as $tCat)
                @php
                    $tCatDz = optional($todayStories->firstWhere('news_category', $tCat))->news_category_dz ?: $tCat;
                @endphp
                <button type="button" class="druk-pill" data-filter-cat="{{ $tCat }}" aria-pressed="false" data-en="{{ $tCat }}" data-dz="{{ $tCatDz }}">
                    {{ $lang === 'dz' ? $tCatDz : $tCat }}
                </button>
            @endforeach
        </div>

        <div class="druk-grid-cards">
            @foreach($todayStories as $story)
                @php
                    $cardImg = asset(primaryArticleImage($story->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                    $storyHref = $articleUrl($story);
                @endphp
                <article class="druk-card"
                         data-story-card
                         data-story-cat="{{ $story->news_category }}"
                         data-story-title="{{ $story->title }}"
                         data-search-text="{{ $story->title }} {{ $story->dzongkha_title }} {{ $story->news_category }} {{ $story->location }}">
                    <div class="druk-card-media">
                        <a href="{{ $storyHref }}">
                            <img src="{{ $cardImg }}" alt="{{ $story->title }}" loading="lazy" width="420" height="240">
                        </a>
                        <span class="druk-card-cat" data-en="{{ strtoupper($story->news_category ?: 'NEWS') }}" data-dz="{{ $story->news_category_dz ?: strtoupper($story->news_category ?: 'NEWS') }}">
                            {{ strtoupper($story->news_category ?: 'NEWS') }}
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
                            <a href="{{ $storyHref }}" data-en="{{ $story->title }}" data-dz="{{ $story->dzongkha_title ?: $story->title }}">
                                {{ $lang === 'dz' && !empty($story->dzongkha_title) ? $story->dzongkha_title : $story->title }}
                            </a>
                        </h3>
                        @if(!empty($story->dzongkha_title))
                            <p class="druk-card-dz">{{ $story->dzongkha_title }}</p>
                        @endif
                        <p class="druk-card-excerpt" data-en="{{ \Illuminate\Support\Str::limit($story->summary, 115) }}" data-dz="{{ \Illuminate\Support\Str::limit($story->dzongkha_summary ?: $story->summary, 115) }}">
                            {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($story->dzongkha_summary) ? $story->dzongkha_summary : $story->summary, 115) }}
                        </p>
                        <a href="{{ $storyHref }}" class="druk-card-link" data-en="READ STORY →" data-dz="གསར་འགྱུར་ལྷག →">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལྷག →' : 'READ STORY →' }}</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div id="druk-today-empty" class="druk-status-msg" hidden data-en="No stories matched this category in today’s featured lineup." data-dz="སྡེ་ཚན་འདི་ནང་ དེ་རིང་གི་གནས་ཚུལ་མིན་འདུག">No stories matched this category in today’s featured lineup.</div>
    </section>

    {{-- 5. BHUTAN AT A GLANCE DATA RIBBON --}}
    @if(newsroomFeature('enable_glance_strip', true))
    <section class="druk-glance-strip" aria-label="Bhutan civic snapshot">
        <div class="druk-glance-card">
            <div class="druk-kicker" data-en="KINGDOM COVERAGE" data-dz="རྫོང་ཁག་ཁྱབ་ཚད།">KINGDOM COVERAGE</div>
            <div class="druk-glance-val" data-en="20 Dzongkhags" data-dz="རྫོང་ཁག་ ༢༠">20 Dzongkhags</div>
            <div style="font-size:0.76rem;color:var(--muted);margin-top:0.2rem;" data-en="Local bureaus & district correspondents" data-dz="ས་གནས་གསར་འགོད་པ་ཚོགས་པ།">Local bureaus &amp; district correspondents</div>
        </div>
        <div class="druk-glance-card">
            <div class="druk-kicker" data-en="NGULTRUM RATE" data-dz="དངུལ་ཀྲམ་ཚད་གཞི།">NGULTRUM RATE</div>
            <div class="druk-glance-val">{{ newsroomSetting('rate_usd', 'Nu. 84.40') }}</div>
            <div style="font-size:0.76rem;color:var(--muted);margin-top:0.2rem;" data-en="INR pegged 1:1 • EUR {{ newsroomSetting('rate_eur', 'Nu. 89.20') }}" data-dz="རྒྱ་སྒོར་ ༡:༡ དང་ ཡུ་རོབ་ {{ newsroomSetting('rate_eur', 'Nu. 89.20') }}">INR pegged 1:1 • EUR {{ newsroomSetting('rate_eur', 'Nu. 89.20') }}</div>
        </div>
        <div class="druk-glance-card">
            <div class="druk-kicker" data-en="GREEN PLEDGE" data-dz="ནགས་ཚལ་དམ་བཅའ།">GREEN PLEDGE</div>
            <div class="druk-glance-val" data-en="{{ newsroomSetting('glance_forest_stat', '60%+ Forest') }}" data-dz="ནགས་ཚལ་ ༦༠%+">{{ newsroomSetting('glance_forest_stat', '60%+ Forest') }}</div>
            <div style="font-size:0.76rem;color:var(--muted);margin-top:0.2rem;" data-en="Carbon-negative constitutional shield" data-dz="རྩ་ཁྲིམས་ནགས་ཚལ་སྲུང་སྐྱོབ།">Carbon-negative constitutional shield</div>
        </div>
        <div class="druk-glance-card">
            <div class="druk-kicker" data-en="PRINT & PDF" data-dz="ཚགས་པར་པར་སྐྲུན།">PRINT &amp; PDF</div>
            <div class="druk-glance-val" data-en="{{ $bhutanEpapersList->count() }} e-Papers" data-dz="ཚགས་པར་ {{ $bhutanEpapersList->count() }}"> {{ $bhutanEpapersList->count() }} e-Papers</div>
            <div style="font-size:0.76rem;color:var(--muted);margin-top:0.2rem;" data-en="Bilingual daily digital & PDF editions" data-dz="ཉིན་ལྟར་སྐད་གཉིས་PDFཔར་མ།">Bilingual daily digital &amp; PDF editions</div>
        </div>
    </section>
    @endif

    {{-- 6. INDIA-TODAY MULTI-DESK HEAVYWEIGHT SPREADS (ALL 8 NEWS DESKS PACKED) --}}
    <div id="desks-showcase">
        @foreach($heavySpreads as $spread)
            <section class="druk-grid-2" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;">
                @foreach($spread['pair'] as $desk)
                    @php
                        $lead = $desk['items']->first();
                        $stack = $desk['items']->slice(1, 4);
                    @endphp
                    <div id="{{ $desk['id'] }}" class="druk-desk-container">
                        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:0.75rem;margin-bottom:0.9rem;border-bottom:2px solid var(--line);padding-bottom:0.55rem;">
                            <div>
                                <div class="druk-kicker" data-en="{{ $desk['kicker_en'] }}" data-dz="{{ $desk['kicker_dz'] }}">{{ $desk['kicker_en'] }}</div>
                                <h2 class="font-display" style="font-size:clamp(1.25rem,2vw,1.55rem);margin:0.15rem 0 0;" data-en="{{ $desk['title_en'] }}" data-dz="{{ $desk['title_dz'] }}">{{ $desk['title_en'] }}</h2>
                            </div>
                            <a href="{{ $desk['url'] }}" style="font-size:0.75rem;font-weight:800;color:var(--maroon);white-space:nowrap;" data-en="All →" data-dz="ཆ་ཚང་། →">All →</a>
                        </div>

                        @if($lead)
                            <article class="druk-desk-lead">
                                <a href="{{ $articleUrl($lead) }}" class="druk-desk-lead-img">
                                    <img src="{{ asset(primaryArticleImage($lead->image, $desk['fallback'])) }}" alt="{{ $lead->title }}" loading="lazy" width="460" height="280">
                                </a>
                                <div style="min-width:0;">
                                    <span class="druk-badge-gold">{{ $lead->location ?: 'Bhutan' }} • {{ $lead->date ? date('d M', strtotime($lead->date)) : 'Today' }}</span>
                                    <h3 class="font-display" style="font-size:1.18rem;line-height:1.22;margin:0.45rem 0 0;">
                                        <a href="{{ $articleUrl($lead) }}" data-en="{{ $lead->title }}" data-dz="{{ $lead->dzongkha_title ?: $lead->title }}">
                                            {{ $lang === 'dz' && !empty($lead->dzongkha_title) ? $lead->dzongkha_title : $lead->title }}
                                        </a>
                                    </h3>
                                    <p style="font-size:0.83rem;color:var(--muted);margin:0.35rem 0 0;" data-en="{{ \Illuminate\Support\Str::limit($lead->summary, 110) }}" data-dz="{{ \Illuminate\Support\Str::limit($lead->dzongkha_summary ?: $lead->summary, 110) }}">
                                        {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($lead->dzongkha_summary) ? $lead->dzongkha_summary : $lead->summary, 110) }}
                                    </p>
                                </div>
                            </article>
                        @endif

                        <div class="druk-bullet-list">
                            @foreach($stack as $item)
                                <a href="{{ $articleUrl($item) }}" class="druk-bullet-item">
                                    <div class="druk-bullet-thumb">
                                        <img src="{{ asset(primaryArticleImage($item->image, $desk['fallback'])) }}" alt="{{ $item->title }}" loading="lazy" width="120" height="90">
                                    </div>
                                    <div style="min-width:0;">
                                        <div style="font-size:0.66rem;font-weight:800;color:var(--maroon);">{{ $item->location ?: 'Bhutan' }} • {{ $item->date ? date('d M', strtotime($item->date)) : '' }}</div>
                                        <strong style="font-family:var(--font-display);font-size:0.9rem;line-height:1.25;display:block;margin-top:0.15rem;" data-en="{{ \Illuminate\Support\Str::limit($item->title, 68) }}" data-dz="{{ \Illuminate\Support\Str::limit($item->dzongkha_title ?: $item->title, 68) }}">
                                            {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($item->dzongkha_title) ? $item->dzongkha_title : $item->title, 68) }}
                                        </strong>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>
        @endforeach

        {{-- 3-Column Desk Block: Culture | Education | Ranked Most Read --}}
        <section class="druk-broadsheet-3" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;" aria-label="Culture, Education and Top Readership">
            <div class="druk-panel-white">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
                    <div>
                        <div class="druk-kicker" data-en="CULTURE & HERITAGE" data-dz="ལམ་སྲོལ་དང་དུས་ཆེན།">CULTURE &amp; HERITAGE</div>
                        <h3 class="font-display" style="font-size:1.35rem;margin:0.2rem 0 0;" data-en="Culture & Tshechu" data-dz="ལམ་སྲོལ་དང་ཚེས་བཅུ།">Culture &amp; Tshechu</h3>
                    </div>
                    <a href="{{ $catRoute('culture-news', 'Culture') }}" style="font-size:0.74rem;font-weight:800;color:var(--maroon);" data-en="More →" data-dz="གཞན། →">More →</a>
                </div>
                @foreach($cultureList->take(5) as $cItem)
                    <div class="druk-mini-story">
                        <a href="{{ $articleUrl($cItem) }}" class="druk-mini-thumb">
                            <img src="{{ asset(primaryArticleImage($cItem->image, 'public/uploads/images/bhutan/mask-dance.webp')) }}" alt="{{ $cItem->title }}" loading="lazy" width="120" height="90">
                        </a>
                        <div style="min-width:0;">
                            <span style="font-size:0.68rem;font-weight:800;color:var(--maroon);">{{ $cItem->location ?: 'Paro' }}</span>
                            <h4 style="font-family:var(--font-display);font-size:0.94rem;margin:0.15rem 0 0;line-height:1.25;">
                                <a href="{{ $articleUrl($cItem) }}" data-en="{{ $cItem->title }}" data-dz="{{ $cItem->dzongkha_title ?: $cItem->title }}">
                                    {{ $lang === 'dz' && !empty($cItem->dzongkha_title) ? $cItem->dzongkha_title : $cItem->title }}
                                </a>
                            </h4>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="druk-panel-white">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
                    <div>
                        <div class="druk-kicker" data-en="EDUCATION & YOUTH" data-dz="ཤེས་རིག་དང་ན་གཞོན།">EDUCATION &amp; YOUTH</div>
                        <h3 class="font-display" style="font-size:1.35rem;margin:0.2rem 0 0;" data-en="Classrooms & Science" data-dz="སློབ་གྲྭ་དང་ཚན་རིག།">Classrooms &amp; Science</h3>
                    </div>
                    <a href="{{ $catRoute('education-news', 'Education') }}" style="font-size:0.74rem;font-weight:800;color:var(--maroon);" data-en="More →" data-dz="གཞན། →">More →</a>
                </div>
                @foreach($educationList->take(5) as $eItem)
                    <div class="druk-mini-story">
                        <a href="{{ $articleUrl($eItem) }}" class="druk-mini-thumb">
                            <img src="{{ asset(primaryArticleImage($eItem->image, 'public/uploads/images/bhutan/hero-dzong.webp')) }}" alt="{{ $eItem->title }}" loading="lazy" width="120" height="90">
                        </a>
                        <div style="min-width:0;">
                            <span style="font-size:0.68rem;font-weight:800;color:var(--maroon);">{{ $eItem->location ?: 'Thimphu' }}</span>
                            <h4 style="font-family:var(--font-display);font-size:0.94rem;margin:0.15rem 0 0;line-height:1.25;">
                                <a href="{{ $articleUrl($eItem) }}" data-en="{{ $eItem->title }}" data-dz="{{ $eItem->dzongkha_title ?: $eItem->title }}">
                                    {{ $lang === 'dz' && !empty($eItem->dzongkha_title) ? $eItem->dzongkha_title : $eItem->title }}
                                </a>
                            </h4>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="druk-panel-white">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
                    <div>
                        <div class="druk-kicker" data-en="TRENDING NOW" data-dz="ཀློག་མང་ཤོས།">TRENDING NOW</div>
                        <h3 class="font-display" style="font-size:1.35rem;margin:0.2rem 0 0;" data-en="Most Read This Week" data-dz="བདུན་འདིའི་ཀློག་མང་ཤོས།">Most Read This Week</h3>
                    </div>
                    <span class="font-dz" style="color:var(--gold-ink);">མང་ཤོས།</span>
                </div>
                @foreach($popularsnews->take(6) as $rIdx => $rankItem)
                    <a href="{{ $articleUrl($rankItem) }}" class="druk-mini-story" style="align-items:center;">
                        <span style="font-family:var(--font-display);font-size:1.35rem;font-weight:900;color:var(--gold-ink);min-width:2.35rem;white-space:nowrap;flex-shrink:0;">
                            0{{ $rIdx + 1 }}
                        </span>
                        <div style="min-width:0;">
                            <div style="font-size:0.68rem;color:var(--muted);">{{ number_format((int) $rankItem->viewers) }} reads • {{ $rankItem->news_category }}</div>
                            <strong style="font-size:0.88rem;line-height:1.3;display:block;" data-en="{{ $rankItem->title }}" data-dz="{{ $rankItem->dzongkha_title ?: $rankItem->title }}">
                                {{ $lang === 'dz' && !empty($rankItem->dzongkha_title) ? $rankItem->dzongkha_title : $rankItem->title }}
                            </strong>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    {{-- 7. INTERACTIVE 20 DZONGKHAGS HUB & PERSPECTIVES/OPINION --}}
    <section id="dzongkhag-desk" class="druk-broadsheet-split" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;" aria-label="Dzongkhag dispatches and opinion commentary">
        <div class="druk-desk-container">
            <div class="druk-section-head" style="margin-bottom:0.85rem;">
                <div>
                    <div class="druk-kicker" data-en="NATIONAL & REGIONAL BUREAU" data-dz="རྒྱལ་ཡོངས་དང་རྫོང་ཁག་གསར་འགྱུར།">NATIONAL &amp; REGIONAL BUREAU</div>
                    <h2 class="druk-sec-title" style="font-size:clamp(1.35rem,2.4vw,1.8rem);" data-en="Thimphu & the 20 Dzongkhags" data-dz="ཐིམ་ཕུག་དང་རྫོང་ཁག་ཉི་ཤུ།">Thimphu &amp; the 20 Dzongkhags</h2>
                </div>
                <a href="{{ $catRoute('dzongkhag-news', 'Dzongkhag') }}" class="druk-head-action" data-en="Dzongkhag Desk →" data-dz="རྫོང་ཁག་ཆ་ཚང་། →">Dzongkhag Desk →</a>
            </div>

            <div class="druk-pills-row" style="margin-bottom:0.85rem;" role="group" aria-label="Filter by Dzongkhag district">
                @foreach(['All', 'Thimphu', 'Paro', 'Punakha', 'Bumthang', 'Trashigang', 'Trongsa', 'Phuentsholing', 'Haa'] as $dzName)
                    <button type="button" class="druk-pill {{ $dzName === 'All' ? 'is-active' : '' }}" style="padding:0.32rem 0.72rem;font-size:0.75rem;" data-filter-dzongkhag="{{ $dzName }}" aria-pressed="{{ $dzName === 'All' ? 'true' : 'false' }}">
                        {{ $dzName }}
                    </button>
                @endforeach
            </div>

            <div class="druk-bullet-list">
                @foreach($dzongkhagHubList->take(10) as $dzItem)
                    <div class="druk-bullet-item" data-dzongkhag-row="{{ $dzItem->location ?: 'Punakha' }}">
                        <a href="{{ $articleUrl($dzItem) }}" class="druk-bullet-thumb">
                            <img src="{{ asset(primaryArticleImage($dzItem->image, 'public/uploads/images/bhutan/rice-terraces.webp')) }}" alt="{{ $dzItem->title }}" loading="lazy" width="120" height="90">
                        </a>
                        <div style="min-width:0;">
                            <span style="font-size:0.66rem;font-weight:900;color:var(--maroon);text-transform:uppercase;">📍 {{ $dzItem->location ?: 'Bhutan' }} • {{ $dzItem->news_category ?: 'Dzongkhag' }}</span>
                            <h4 style="font-family:var(--font-display);font-size:0.92rem;margin:0.15rem 0 0;line-height:1.25;">
                                <a href="{{ $articleUrl($dzItem) }}" data-en="{{ $dzItem->title }}" data-dz="{{ $dzItem->dzongkha_title ?: $dzItem->title }}">
                                    {{ $lang === 'dz' && !empty($dzItem->dzongkha_title) ? $dzItem->dzongkha_title : $dzItem->title }}
                                </a>
                            </h4>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="druk-panel-white">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <div>
                    <div class="druk-kicker" data-en="OPINION & COLUMNS" data-dz="བསམ་འཆར་ལེའུ།">OPINION &amp; COLUMNS</div>
                    <h2 class="druk-sec-title" style="font-size:1.5rem;" data-en="Perspectives & Commentary" data-dz="མཐོང་ཚུལ་དང་དཔྱད་བརྗོད།">Perspectives &amp; Commentary</h2>
                </div>
                <a href="{{ $catRoute('opinion-news', 'Opinion') }}" style="font-size:0.74rem;font-weight:800;color:var(--maroon);" data-en="All Columns →" data-dz="ཆ་ཚང་། →">All Columns →</a>
            </div>

            <div style="display:grid;gap:0.75rem;">
                @foreach($opinionList->take(6) as $opItem)
                    <a href="{{ $articleUrl($opItem) }}" class="druk-opinion-card">
                        <div style="font-size:0.68rem;font-weight:800;color:var(--maroon);">✍ {{ $opItem->reporter_name ?: 'Editorial Desk' }} • {{ $opItem->location ?: 'Bhutan' }}</div>
                        <h4 class="font-display" style="font-size:1rem;margin:0.2rem 0 0;line-height:1.25;" data-en="{{ $opItem->title }}" data-dz="{{ $opItem->dzongkha_title ?: $opItem->title }}">
                            {{ $lang === 'dz' && !empty($opItem->dzongkha_title) ? $opItem->dzongkha_title : $opItem->title }}
                        </h4>
                        <p style="font-size:0.8rem;color:var(--muted);margin:0.25rem 0 0;" data-en="{{ \Illuminate\Support\Str::limit($opItem->summary, 95) }}" data-dz="{{ \Illuminate\Support\Str::limit($opItem->dzongkha_summary ?: $opItem->summary, 95) }}">
                            {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($opItem->dzongkha_summary) ? $opItem->dzongkha_summary : $opItem->summary, 95) }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. EDITORIAL LETTER, REPORTERS, NEWS TIP INTAKE, EVENTS, POLL & WEATHER --}}
    <section class="druk-grid-2 druk-deferred-band" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;">
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            <div class="druk-panel-white">
                <div class="druk-section-head" style="margin-bottom:1rem;">
                    <div>
                        <div class="druk-kicker" data-en="EDITOR’S MESSAGE" data-dz="རྩོམ་སྒྲིག་པའི་འཕྲིན།">EDITOR’S MESSAGE</div>
                        <h2 class="druk-sec-title" style="font-size:clamp(1.35rem,2.4vw,1.85rem);" data-en="{{ newsroomSetting('editor_title', 'A paper that listens first') }}" data-dz="ཀློག་མཁན་ཚོའི་སྐད་ཆ་ཐོག་མར་ཉན་པའི་ཚགས་པར།">
                            {{ newsroomSetting('editor_title', 'A paper that listens first') }}
                        </h2>
                        <div class="druk-sec-dz">རྩོམ་སྒྲིག་པའི་འཕྲིན།</div>
                    </div>
                </div>

                <div style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap;">
                    <div class="druk-avatar-monogram" aria-hidden="true">{{ newsroomSetting('editor_initial', 'D') }}</div>
                    <div style="flex:1 1 220px;min-width:0;">
                        <p class="font-display" style="font-size:1.05rem;font-style:italic;line-height:1.5;margin:0;">
                            {{ newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”') }}
                        </p>
                        <p style="font-size:0.86rem;font-weight:800;margin:0.75rem 0 0;">
                            {{ newsroomSetting('editor_name', 'Dorji Wangchuk') }}
                            <span style="font-weight:400;color:var(--muted);">• {{ newsroomSetting('editor_role', 'Editor-in-Chief') }}</span>
                        </p>
                        <p class="druk-prose" style="font-size:0.86rem;color:var(--muted);margin:0.45rem 0 0;">
                            {{ newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.') }}
                        </p>
                        <button type="button" data-open-dialog="druk-editor-dialog" class="druk-btn-maroon" style="margin-top:0.85rem;font-size:0.75rem;min-height:38px;padding:0.45rem 0.9rem;" data-en="Read full message" data-dz="འཕྲིན་ཡིག་ཆ་ཚང་ལྟ་བ།">
                            Read full message
                        </button>
                    </div>
                </div>
            </div>

            <div class="druk-panel-maroon">
                <div style="display:flex;align-items:center;gap:0.45rem;color:var(--gold-light);font-size:0.72rem;font-weight:900;letter-spacing:0.14em;">
                    <span>👥 <span data-en="REPORT PANEL" data-dz="གསར་འགོད་ཚོགས་པ།">REPORT PANEL</span> • གསར་འགོད་པ།</span>
                </div>
                <h3 class="font-display" style="font-size:1.55rem;margin:0.45rem 0 0;color:#FFFFFF;" data-en="Reporters across Bhutan" data-dz="འབྲུག་རྒྱལ་ཡོངས་གསར་འགོད་པ།">Reporters across Bhutan</h3>

                <div style="margin-top:0.9rem;">
                    @forelse($bhutanReporters as $rep)
                        <div class="druk-reporter-row">
                            <div>
                                <strong style="font-size:0.88rem;display:block;">{{ $rep->first_name }} {{ $rep->last_name }}</strong>
                                <span style="font-size:0.76rem;color:rgba(255,255,255,0.72);">{{ $rep->beat_title ?: 'District Correspondent' }}</span>
                            </div>
                            <span class="druk-reporter-loc">📍 {{ $rep->bureau_location ?: 'Thimphu' }}</span>
                        </div>
                    @empty
                        <div class="druk-reporter-row">
                            <div><strong>Tashi Dema</strong><div style="font-size:0.76rem;color:rgba(255,255,255,0.72);">National &amp; Parliament</div></div>
                            <span class="druk-reporter-loc">📍 Thimphu</span>
                        </div>
                    @endforelse
                </div>

                @if(newsroomFeature('enable_news_tips', true))
                    <div class="druk-tip-box">
                        <strong style="font-size:0.9rem;color:var(--maroon);" data-en="Submit a news tip to the newsroom" data-dz="གསར་འགྱུར་བརྡ་ལན་གཏོང་བ།">Submit a news tip to the newsroom</strong>
                        <p style="font-size:0.76rem;color:var(--muted);margin:0.2rem 0 0.7rem;" data-en="Delivered directly to our editors in Thimphu for verification and reporter assignment." data-dz="ཐིམ་ཕུག་རྩོམ་སྒྲིག་ལས་ཁུངས་ལུ་ཐད་ཀར་འབྱོར།">Delivered directly to our editors in Thimphu for verification and reporter assignment.</p>

                        <form id="druk-tip-form" action="{{ route('news.tip.store') }}" method="POST">
                            @csrf
                            <div class="druk-tip-inputs">
                                <div>
                                    <label for="tip-sender" class="visually-hidden">Your name</label>
                                    <input type="text" id="tip-sender" name="sender_name" class="druk-input" data-en-placeholder="Your name (optional)" data-dz-placeholder="ཁྱེད་ཀྱི་མིང་།" placeholder="Your name (optional)">
                                </div>
                                <div>
                                    <label for="tip-location" class="visually-hidden">Dzongkhag or Location</label>
                                    <input type="text" id="tip-location" name="location" class="druk-input" data-en-placeholder="Dzongkhag (e.g. Paro)" data-dz-placeholder="རྫོང་ཁག (དཔེར་ན་ སྤ་རོ)" placeholder="Dzongkhag (e.g. Paro)">
                                </div>
                            </div>
                            <div style="margin-top:0.5rem;">
                                <label for="tip-content" class="visually-hidden">What happened, where and when?</label>
                                <textarea id="tip-content" name="tip_content" required minlength="8" class="druk-input" style="min-height:78px;padding-top:0.55rem;" data-en-placeholder="What happened, where and when?" data-dz-placeholder="ག་ར་ག་དེ་སྦེ་དང་ནམ་བྱུང་ཡོད།" placeholder="What happened, where and when?"></textarea>
                            </div>
                            <button type="submit" class="druk-btn-maroon" style="margin-top:0.6rem;min-height:40px;font-size:0.78rem;padding:0.45rem 1rem;" data-en="Send tip to editors" data-dz="གསར་འགྱུར་ལས་ཁུངས་ལུ་གཏོང་།">
                                Send tip to editors
                            </button>
                            <div id="druk-tip-status" role="status" aria-live="polite" hidden></div>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            <div class="druk-panel-white">
                <div class="druk-section-head" style="margin-bottom:1rem;">
                    <div>
                        <div class="druk-kicker" data-en="UPCOMING EVENTS" data-dz="འབྱུང་འགྱུར་དུས་ཆེན།">UPCOMING EVENTS</div>
                        <h2 class="druk-sec-title" style="font-size:clamp(1.35rem,2.4vw,1.85rem);" data-en="Mark the season" data-dz="དུས་ཆེན་ལོ་ཐོ།">Mark the season</h2>
                        <div class="druk-sec-dz">འབྱུང་འགྱུར་གྱི་དུས་ཆེན།</div>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:0.9rem;">
                    @foreach($bhutanEventsList->take(6) as $ev)
                        <div class="druk-event-row">
                            <div class="druk-cal-tile">
                                <div class="druk-cal-month">{{ $ev->month_label }}</div>
                                <div class="druk-cal-day">{{ $ev->day_label }}</div>
                            </div>
                            <div style="min-width:0;">
                                <h3 class="font-display" style="font-size:1.05rem;margin:0;line-height:1.25;" data-en="{{ $ev->title }}" data-dz="{{ $ev->dzongkha_title ?: $ev->title }}">
                                    {{ $lang === 'dz' && !empty($ev->dzongkha_title) ? $ev->dzongkha_title : $ev->title }}
                                </h3>
                                <div style="font-size:0.76rem;color:var(--maroon);font-weight:700;margin-top:0.2rem;">📍 {{ $ev->location }}</div>
                                <p style="font-size:0.82rem;color:var(--muted);margin:0.2rem 0 0;">{{ $ev->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if(newsroomFeature('enable_reader_polls', true) && $activePoll)
                <div class="druk-poll-box">
                    <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);">
                        <span data-en="{{ $activePoll->kicker ?: 'READER POLL' }}" data-dz="ཀློག་མཁན་འདྲི་བ།">{{ $activePoll->kicker ?: 'READER POLL' }}</span> • <span class="font-dz">འདྲི་བ།</span>
                    </div>
                    <h3 class="font-display" style="font-size:1.25rem;margin:0.45rem 0 0.75rem;" data-en="{{ $activePoll->question }}" data-dz="{{ $activePoll->dzongkha_question ?: $activePoll->question }}">
                        {{ $activePoll->question }}
                    </h3>

                    <div>
                        @foreach($activePollOptions as $opt)
                            @php $pct = round(($opt->votes_count / $totalPollVotes) * 100); @endphp
                            <div>
                                <button type="button" class="druk-poll-opt" data-poll-id="{{ $activePoll->id }}" data-poll-option="{{ $opt->id }}">
                                    <span>{{ $opt->label }}</span>
                                    <span data-poll-pct style="font-size:0.76rem;font-weight:800;opacity:0.85;">{{ $pct }}% ({{ $opt->votes_count }})</span>
                                </button>
                                <div class="druk-poll-bar"><div class="druk-poll-bar-fill" data-poll-bar="{{ $opt->id }}" style="width:{{ $pct }}%;"></div></div>
                            </div>
                        @endforeach
                    </div>

                    <p id="druk-poll-status" role="status" aria-live="polite" style="font-size:0.78rem;color:var(--muted);margin:0.8rem 0 0;">
                        Choose an option above to cast your live vote ({{ $activePollOptions->sum('votes_count') }} total votes).
                    </p>
                </div>
            @endif

            <div class="druk-weather-card">
                <div class="druk-weather-icon" aria-hidden="true">☀</div>
                <div style="min-width:0;flex:1;">
                    <strong style="font-size:0.95rem;display:block;" data-en="Weather today across the valleys" data-dz="དེ་རིང་འབྲུག་ལུང་གཤོང་གི་གནམ་གཤིས།">Weather today across the valleys</strong>
                    <p style="font-size:0.84rem;color:var(--muted);margin:0.2rem 0 0;">
                        Thimphu {{ newsroomSetting('weather_thimphu', '8°C') }} • {{ newsroomSetting('weather_condition', 'Clear') }} •
                        Paro {{ newsroomSetting('weather_paro', '9°C') }} •
                        Punakha {{ newsroomSetting('weather_punakha', '14°C') }} •
                        Bumthang {{ newsroomSetting('weather_bumthang', '5°C') }}
                    </p>
                </div>
                <span class="font-display" style="font-size:1.75rem;font-weight:800;color:var(--maroon);flex-shrink:0;">
                    {{ str_replace('C', '', newsroomSetting('weather_thimphu', '8°C')) }}
                </span>
            </div>
        </div>
    </section>

    {{-- 9. BLOG ESSAYS (8 ESSAYS GRID) & LIVE READER COMMENT THREAD --}}
    <section class="druk-deferred-band" style="padding-bottom:2.25rem;border-top:2px solid var(--line);padding-top:1.75rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker" data-en="BLOGS, EXPLAINERS & READERS" data-dz="རྩོམ་སྒྲིག་དང་ཀློག་མཁན།">BLOGS, EXPLAINERS &amp; READERS</div>
                <h2 class="druk-sec-title" data-en="Voices, essays & Q&A" data-dz="བསམ་འཆར་དང་རྩོམ་རིག།">Voices, essays &amp; Q&amp;A</h2>
                <div class="druk-sec-dz">ཀློག་པ་པོའི་སྐད་ཆ།</div>
            </div>
        </div>

        <div class="druk-grid-cards" style="margin-bottom:1.5rem;">
            @foreach($latestBlogs->take(8) as $blog)
                @php $blogImg = asset(primaryArticleImage($blog->image, 'public/uploads/images/bhutan/mask-dance.webp')); @endphp
                <article class="druk-card">
                    <div class="druk-card-media" style="height:10rem;">
                        <a href="{{ route('blog.details', ['id' => $blog->id, 'slug' => \Illuminate\Support\Str::slug($blog->title)]) }}">
                            <img src="{{ $blogImg }}" alt="{{ $blog->title }}" loading="lazy" width="400" height="200">
                        </a>
                    </div>
                    <div class="druk-card-body">
                        <span style="font-size:0.65rem;font-weight:900;letter-spacing:0.12em;color:var(--maroon);" data-en="ESSAY • FEATURE" data-dz="རྩོམ་རིག • དཔྱད་བརྗོད།">{{ $lang === 'dz' ? 'རྩོམ་རིག • དཔྱད་བརྗོད།' : 'ESSAY • FEATURE' }}</span>
                        <h3 class="druk-card-title" style="font-size:1.06rem;">
                            <a href="{{ route('blog.details', ['id' => $blog->id, 'slug' => \Illuminate\Support\Str::slug($blog->title)]) }}"
                               data-en="{{ $blog->title }}"
                               data-dz="{{ $blog->dzongkha_title ?: $blog->title }}">
                                {{ $lang === 'dz' && !empty($blog->dzongkha_title) ? $blog->dzongkha_title : $blog->title }}
                            </a>
                        </h3>
                        <p style="font-size:0.78rem;color:var(--muted);margin:0.45rem 0 0;">
                            By {{ $blog->author_name ?: 'Editorial Desk' }} • {{ $blog->date ? date('d M Y', strtotime($blog->date)) : 'Featured Essay' }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        @if(newsroomFeature('enable_reader_comments', true))
            <div class="druk-panel-white">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.5rem;font-weight:800;">
                    <span style="color:var(--maroon);" data-en="💬 Reader comment thread" data-dz="💬 ཀློག་པ་པོའི་བསམ་འཆར།">💬 Reader comment thread</span>
                    <span style="font-size:0.8rem;font-weight:400;color:var(--muted);" data-en="• Share your perspective on today’s coverage" data-dz="• དེ་རིང་གི་གསར་འགྱུར་ལ་བསམ་འཆར་བཀོད།">• Share your perspective on today’s coverage</span>
                </div>

                <div style="margin-top:1rem;display:grid;gap:1rem;">
                    @if(session('comment_success'))
                        <div class="druk-alert-success" role="status">{{ session('comment_success') }}</div>
                    @endif
                    @foreach($recentComments->take(3) as $cmt)
                        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
                            <span style="width:36px;height:36px;border-radius:9999px;background:var(--gold);color:#1A120E;display:inline-flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">
                                {{ strtoupper(substr($cmt->name, 0, 1)) }}
                            </span>
                            <div style="flex:1;min-width:0;">
                                <strong style="font-size:0.88rem;">{{ $cmt->name }}</strong>
                                <p style="font-size:0.86rem;color:#4A423D;margin:0.2rem 0 0;">{{ $cmt->comment }}</p>
                                @if(!empty($cmt->editor_reply))
                                    <div style="margin-top:0.55rem;border-left:4px solid var(--gold);background:var(--paper);padding:0.6rem 0.85rem;">
                                        <strong style="font-size:0.78rem;color:var(--maroon);">{{ $cmt->replied_by ?: 'Editor’s reply' }}</strong>
                                        <p style="font-size:0.83rem;margin:0.2rem 0 0;">{{ $cmt->editor_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($firstLeadId)
                    <form action="{{ route('news.comment', $firstLeadId) }}" method="POST" style="margin-top:1.25rem;border-top:1px solid var(--line);padding-top:1rem;">
                        @csrf
                        <div class="druk-tip-inputs" style="margin-bottom:0.6rem;">
                            <div>
                                <label for="home-comment-name" class="visually-hidden">Your Name</label>
                                <input type="text" id="home-comment-name" name="name" required class="druk-input" data-en-placeholder="Your Name (e.g. Sonam • Thimphu)" data-dz-placeholder="ཁྱེད་ཀྱི་མིང་། (དཔེར་ན་ བསོད་ནམས།)" placeholder="Your Name (e.g. Sonam • Thimphu)">
                            </div>
                            <div>
                                <label for="home-comment-email" class="visually-hidden">Your Email</label>
                                <input type="email" id="home-comment-email" name="email" required class="druk-input" data-en-placeholder="Your Email" data-dz-placeholder="གློག་འཕྲིན་ཁ་བྱང་།" placeholder="Your Email">
                            </div>
                        </div>
                        <label for="home-comment-body" style="font-size:0.78rem;font-weight:800;display:block;margin-bottom:0.35rem;" data-en="Post a reader comment" data-dz="བསམ་འཆར་གསར་པ་འབྲི།">Post a reader comment</label>
                        <textarea id="home-comment-body" name="comment" required class="druk-input" style="min-height:74px;padding-top:0.55rem;" data-en-placeholder="Share a thoughtful comment…" data-dz-placeholder="ཁྱེད་ཀྱི་བསམ་འཆར་འབྲི..." placeholder="Share a thoughtful comment…"></textarea>
                        <button type="submit" class="druk-btn-maroon" style="margin-top:0.65rem;min-height:40px;font-size:0.78rem;" data-en="Submit Comment" data-dz="བསམ་འཆར་ཕུལ།">Submit Comment</button>
                    </form>
                @endif
            </div>
        @endif
    </section>

    {{-- 10. DARK LIVE VIDEO / SOCIAL FEED / 8 VIDEOS / 8-PHOTO GALLERY --}}
    @if(newsroomFeature('enable_live_video', true))
    <section id="cinema-gallery" class="druk-cinema-section druk-deferred-band" aria-label="Live broadcast and photo gallery">
        <div class="druk-cinema-header">
            <div>
                <div style="display:flex;align-items:center;gap:0.45rem;color:#F87171;font-weight:900;font-size:0.72rem;letter-spacing:0.14em;">
                    <span class="druk-dot-red live-dot" style="background:#EF4444;" aria-hidden="true"></span>
                    <span>LIVE • VIDEO</span>
                </div>
                <h2 class="font-display" style="font-size:clamp(1.5rem,3.4vw,2.4rem);margin:0.4rem 0 0;color:#FFFFFF;" data-en="Watch Bhutan, as the day unfolds" data-dz="འབྲུག་ཡུལ་ཐད་སྟོན་བརྙན་འཕྲིན་ལྟ་བ།">
                    Watch Bhutan, as the day unfolds
                </h2>
                <p style="font-size:0.86rem;color:rgba(255,255,255,0.72);margin:0.35rem 0 0;" data-en="Live moments, festival stories and photo essays from across the country." data-dz="རྒྱལ་ཁབ་མཐའ་དབུས་མེད་པའི་དུས་ཆེན་དང་པར་རིས་ལོ་རྒྱུས།">
                    Live moments, festival stories and photo essays from across the country.
                </p>
            </div>
            <span class="font-dz" style="font-size:0.78rem;background:rgba(255,255,255,0.12);padding:0.45rem 0.9rem;border-radius:9999px;height:fit-content;">
                གསོན་པོའི་བརྙན།
            </span>
        </div>

        <div class="druk-cinema-grid">
            <div class="druk-live-stage">
                <img src="{{ asset('public/uploads/images/bhutan/thimphu-dusk.webp') }}" alt="Thimphu at dusk live newsroom feed" loading="lazy" width="700" height="360">
                <div style="position:relative;text-align:center;padding:1.5rem;">
                    <button type="button" id="druk-live-play-btn" data-playing="0" class="druk-play-circle" aria-label="Toggle live broadcast preview">▶</button>
                    <p id="druk-live-title" data-default-title="Thimphu at Dusk • Live Video Feed" style="margin:0.85rem 0 0;font-weight:800;font-size:1.05rem;">
                        Thimphu at Dusk • Live Video Feed
                    </p>
                    <p id="druk-live-sub" style="margin:0.25rem 0 0;font-size:0.78rem;color:rgba(255,255,255,0.76);">
                        Tap play to preview the live newsroom feed.
                    </p>
                </div>
                <span style="position:absolute;top:0.8rem;left:0.8rem;background:#DC2626;padding:0.22rem 0.55rem;font-size:0.65rem;font-weight:900;border-radius:0.2rem;">● LIVE</span>
            </div>

            <div class="druk-social-panel">
                <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;">
                    <span style="color:#93C5FD;">◆ Social Feed</span>
                    <span style="margin-left:auto;font-size:0.65rem;background:rgba(255,255,255,0.1);padding:0.2rem 0.6rem;border-radius:9999px;">NEWSROOM WIRE</span>
                </div>
                <div style="margin-top:1rem;display:grid;gap:0.85rem;">
                    @foreach($latestnews->take(3) as $wireItem)
                        <div style="border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:0.75rem;">
                            <strong style="font-size:0.86rem;">Druk Gi Khabar</strong>
                            <span style="font-size:0.72rem;color:rgba(255,255,255,0.55);margin-left:0.4rem;">{{ $wireItem->location ?: 'Thimphu' }}</span>
                            <p style="font-size:0.84rem;color:rgba(255,255,255,0.84);margin:0.35rem 0 0;">
                                <a href="{{ $articleUrl($wireItem) }}" data-en="{{ $wireItem->title }}" data-dz="{{ $wireItem->dzongkha_title ?: $wireItem->title }}">
                                    {{ $wireItem->title }}
                                </a>
                            </p>
                            <div style="display:flex;gap:1rem;font-size:0.74rem;color:rgba(255,255,255,0.62);margin-top:0.45rem;">
                                <span>👍 {{ number_format((int) $wireItem->viewers) }}</span>
                                <span>💬 Live</span>
                                <a href="{{ $articleUrl($wireItem) }}" style="color:var(--gold-light);" data-en="Read →" data-dz="ཀློག་པ། →">Read →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="druk-grid-4" style="padding:0 clamp(0.85rem,2.5vw,1.65rem) 1.5rem;">
            @foreach($latestVideoGalleries->take(8) as $vid)
                <button type="button"
                        data-open-dialog="druk-video-dialog"
                        data-video-title="{{ $vid->title }}"
                        data-video-desc="{{ $vid->description }}"
                        data-video-src="{{ $vid->video }}"
                        data-video-option="{{ $vid->video_option }}"
                        style="text-align:left;border:0;padding:0;cursor:pointer;position:relative;border-radius:0.5rem;overflow:hidden;height:10.5rem;background:#221B18;color:#FFFFFF;">
                    <img src="{{ asset($vid->image ?: 'public/uploads/images/bhutan/rice-terraces.webp') }}" alt="{{ $vid->title }}" style="width:100%;height:100%;object-fit:cover;opacity:0.78;" loading="lazy">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.88), transparent);"></div>
                    <div style="position:absolute;bottom:0;left:0;right:0;padding:0.85rem;">
                        <span style="font-size:0.62rem;background:#DC2626;padding:0.15rem 0.45rem;font-weight:800;border-radius:0.15rem;">▶ VIDEO</span>
                        <p style="font-size:0.84rem;font-weight:700;margin:0.35rem 0 0;color:#FFFFFF;">{{ $vid->title }}</p>
                    </div>
                </button>
            @endforeach
        </div>

        <div style="padding:0 clamp(0.85rem,2.5vw,1.65rem) 1.65rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                <span style="font-size:0.74rem;letter-spacing:0.16em;color:var(--gold-light);font-weight:800;">
                    <span data-en="PHOTO GALLERY" data-dz="པར་རིས།">PHOTO GALLERY</span> • <span class="font-dz">པར་རིས།</span>
                </span>
                <a href="{{ route('photogallery') }}" style="font-size:0.76rem;color:var(--gold-light);text-decoration:underline;" data-en="View all photos →" data-dz="པར་རིས་ཆ་ཚང་ལྟ་བ། →">View all photos →</a>
            </div>
            <div class="druk-gallery-4">
                @foreach($latestphotogalleries->take(8) as $photo)
                    <a href="{{ route('photogallery.details', ['id' => $photo->id, 'slug' => \Illuminate\Support\Str::slug($photo->title)]) }}">
                        <figure class="druk-gallery-fig">
                            <img src="{{ asset($photo->image ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}" alt="{{ $photo->title }}" loading="lazy" width="300" height="180">
                            <figcaption>{{ $photo->title }}</figcaption>
                        </figure>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- 11. TODAY'S E-PAPER PDF PUBLICATIONS (4 REAL PDF EDITIONS) --}}
    @if(newsroomFeature('enable_epaper_section', true) && $bhutanEpapersList->isNotEmpty())
    <section id="epaper" class="druk-deferred-band" style="padding-bottom:2.25rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker" data-en="PDF PUBLICATIONS" data-dz="PDF པར་སྐྲུན།">PDF PUBLICATIONS</div>
                <h2 class="druk-sec-title" data-en="Today’s e-Paper" data-dz="དེ་རིང་གི་ཚགས་པར།">Today’s e-Paper</h2>
                <div class="druk-sec-dz">དེ་རིང་གི་ཚགས་པར།</div>
            </div>
            <span class="druk-head-action">{{ $bhutanEpapersList->count() }} Editions Available</span>
        </div>

        <div class="druk-grid-4">
            @foreach($bhutanEpapersList->take(4) as $idx => $epaper)
                <article class="druk-card">
                    <div class="druk-epaper-cover" style="height:14rem;">
                        <span style="font-size:0.65rem;letter-spacing:0.12em;color:var(--maroon);font-weight:900;">
                            DRUK GI KHABAR • {{ optional($epaper->edition_date)->format('d M Y') }}
                        </span>
                        <div class="font-dz" style="font-size:1.35rem;color:var(--maroon);margin-top:0.75rem;font-weight:700;">
                            {{ $epaper->dzongkha_title ?: 'འབྲུག་གི་གནས་ཚུལ།' }}
                        </div>
                        <strong class="font-display" style="font-size:1.1rem;">DRUK GI KHABAR</strong>
                        <div style="margin-top:0.75rem;height:7px;width:100%;background:var(--maroon);"></div>
                        <div style="margin-top:0.4rem;height:6px;width:75%;background:var(--gold);"></div>
                        <div style="margin-top:0.4rem;height:6px;width:85%;background:#D8C9A8;"></div>
                        <div style="margin-top:auto;font-size:0.74rem;color:var(--muted);">
                            {{ $epaper->pages_count }} pages • {{ $epaper->downloads_count }} reads
                        </div>
                        <span class="druk-badge-gold" style="position:absolute;top:0.75rem;right:0.75rem;">
                            {{ $epaper->edition_label ?: ($idx === 0 ? 'TODAY' : 'ARCHIVE') }}
                        </span>
                    </div>

                    <div style="padding:0.9rem;display:flex;flex-direction:column;gap:0.6rem;">
                        <strong style="font-size:0.88rem;display:block;">{{ $epaper->title }}</strong>
                        <div style="display:flex;gap:0.5rem;">
                            <button type="button"
                                    class="druk-btn-maroon"
                                    style="flex:1;min-height:36px;padding:0.4rem 0.6rem;font-size:0.72rem;"
                                    data-open-dialog="druk-epaper-dialog"
                                    data-epaper-title="{{ $epaper->title }}"
                                    data-epaper-dz="{{ $epaper->dzongkha_title ?: 'འབྲུག་གི་གནས་ཚུལ།' }}"
                                    data-epaper-meta="{{ optional($epaper->edition_date)->format('d F Y') }} • {{ $epaper->pages_count }} pages • {{ $epaper->language_label }}"
                                    data-epaper-summary="{{ $epaper->summary }}"
                                    data-epaper-url="{{ route('epaper.download', $epaper->id) }}"
                                    data-en="Preview"
                                    data-dz="སྔོན་ལྟ།">
                                Preview
                            </button>
                            <a href="{{ route('epaper.download', $epaper->id) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="druk-btn-gold"
                               style="min-height:36px;padding:0.4rem 0.7rem;font-size:0.72rem;"
                               data-en="PDF ↓"
                               data-dz="ཕབ་ལེན ↓">
                                PDF ↓
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- 12. INTERACTIVE ARCHIVE SEARCH --}}
    <section id="archive" class="druk-panel-white druk-deferred-band" style="margin-bottom:2.25rem;padding:clamp(1rem,2.5vw,1.65rem);">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker" data-en="ARCHIVE" data-dz="མཛོད་ཁང་།">ARCHIVE</div>
                <h2 class="druk-sec-title" data-en="Find a previous edition" data-dz="སྔོན་གྱི་གནས་ཚུལ་འཚོལ་བ།">Find a previous edition</h2>
                <div class="druk-sec-dz">སྔོན་གྱི་གནས་ཚུལ།</div>
            </div>
        </div>

        <form id="druk-archive-form" action="{{ route('archive.search') }}" method="GET" class="druk-archive-grid">
            <div>
                <label for="archive-day" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Day" data-dz="ཚེས།">Day</label>
                <select id="archive-day" name="day" class="druk-input">
                    @for($d = 30; $d >= 1; $d--)
                        <option value="{{ $d }}" {{ $d === 30 ? 'selected' : '' }}>{{ $d }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="archive-month" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Month" data-dz="ཟླ་བ།">Month</label>
                <select id="archive-month" name="month" class="druk-input">
                    @foreach(['November', 'October', 'September', 'August', 'December'] as $mName)
                        <option value="{{ $mName }}">{{ $mName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="archive-year" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;" data-en="Year" data-dz="ལོ།">Year</label>
                <select id="archive-year" name="year" class="druk-input">
                    @foreach(['2026', '2025', '2024', '2023', '2022'] as $yr)
                        <option value="{{ $yr }}">{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;align-items:flex-end;">
                <button type="submit" class="druk-btn-maroon" style="width:100%;" data-en="Search Archive" data-dz="མཛོད་ཁང་འཚོལ་ཞིབ།">Search Archive</button>
            </div>
        </form>

        <div class="druk-date-chips" role="group" aria-label="Quick November archive editions">
            @foreach(['24', '25', '26', '27', '28', '29', '30'] as $chipDay)
                <button type="button"
                        class="druk-date-chip {{ $chipDay === '30' ? 'is-active' : '' }}"
                        data-archive-day="{{ $chipDay }}"
                        data-archive-month="November"
                        data-archive-year="2026">
                    <span style="display:block;font-size:0.62rem;font-weight:800;">NOV</span>
                    <strong>{{ $chipDay }}</strong>
                </button>
            @endforeach
        </div>

        <div id="druk-archive-results" aria-live="polite" hidden style="margin-top:1rem;"></div>

        <div class="druk-grid-3" style="margin-top:1.25rem;">
            @foreach($latestnews->take(3) as $arcItem)
                <a href="{{ $articleUrl($arcItem) }}" style="border:1px solid var(--line);border-radius:0.35rem;padding:0.85rem;font-size:0.86rem;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;background:var(--surface);">
                    <span>{{ $arcItem->date ? date('d M', strtotime($arcItem->date)) : 'Recent' }} — <span data-en="{{ \Illuminate\Support\Str::limit($arcItem->title, 44) }}" data-dz="{{ \Illuminate\Support\Str::limit($arcItem->dzongkha_title ?: $arcItem->title, 44) }}">{{ \Illuminate\Support\Str::limit($arcItem->title, 44) }}</span></span>
                    <span style="color:var(--maroon);font-weight:800;">→</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 13. DUAL BOTTOM SPONSOR CALLOUTS --}}
    <section class="druk-grid-2 druk-deferred-band" style="margin-bottom:2.25rem;" aria-label="Featured sponsors">
        <div class="druk-sponsor-navy">
            <span style="font-size:0.64rem;letter-spacing:0.24em;opacity:0.75;">ADVERTISEMENT</span>
            <h3 class="font-display" style="font-size:1.55rem;margin:0.4rem 0 0;color:#FFFFFF;">
                {{ newsroomSetting('bottom_sponsor_1_title', 'Banking that grows with Bhutan.') }}
            </h3>
            <p style="font-size:0.88rem;color:rgba(255,255,255,0.75);margin:0.4rem 0 0;">
                {{ newsroomSetting('bottom_sponsor_1_desc', 'A calm, trusted space for a national financial brand.') }}
            </p>
            <a href="{{ route('contactus') }}" class="druk-cta-solid" style="width:fit-content;margin-top:1rem;font-size:0.75rem;" data-en="Advertise Here" data-dz="ཚོང་བསྒྲགས་འཇོག">Advertise Here</a>
        </div>

        <div class="druk-sponsor-sand">
            <span style="font-size:0.64rem;letter-spacing:0.24em;color:var(--maroon);font-weight:800;">ADVERTISEMENT</span>
            <h3 class="font-display" style="font-size:1.55rem;margin:0.4rem 0 0;color:var(--ink);">
                {{ newsroomSetting('bottom_sponsor_2_title', 'Taste the highlands.') }}
            </h3>
            <p style="font-size:0.88rem;color:var(--muted);margin:0.4rem 0 0;">
                {{ newsroomSetting('bottom_sponsor_2_desc', 'A bright placement for Bhutanese food, craft and travel.') }}
            </p>
            <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="width:fit-content;margin-top:1rem;min-height:38px;font-size:0.75rem;padding:0.5rem 1rem;" data-en="Advertise Here" data-dz="ཚོང་བསྒྲགས་འཇོག">Advertise Here</a>
        </div>
    </section>
</main>

{{-- Editor Full Message <dialog> --}}
<dialog id="druk-editor-dialog" class="druk-dialog" aria-labelledby="druk-editor-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;">EDITOR’S LETTER • རྩོམ་སྒྲིག་པའི་འཕྲིན།</div>
            <h3 id="druk-editor-dialog-title" class="font-display" style="margin:0.2rem 0 0;font-size:1.35rem;">
                {{ newsroomSetting('editor_title', 'A paper that listens first') }}
            </h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close modal">✕</button>
    </div>
    <div class="druk-dialog-body druk-prose">
        <p style="font-size:1.08rem;font-style:italic;font-family:var(--font-display);margin-top:0;">
            {{ newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”') }}
        </p>
        <p>{{ newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.') }}</p>
        <p>From Tashichho Dzong in Thimphu to community halls in Bumthang, Paro, Punakha, Trashigang, Haa and Phuentsholing, Druk Gi Khabar exists to document Bhutan’s civic milestones, seasonal rhythms and everyday voices with clarity in both Dzongkha and English.</p>
        <p style="font-weight:800;margin-bottom:0;">
            — {{ newsroomSetting('editor_name', 'Dorji Wangchuk') }}, {{ newsroomSetting('editor_role', 'Editor-in-Chief') }}
        </p>
    </div>
</dialog>

{{-- Video Cinema Preview <dialog> --}}
<dialog id="druk-video-dialog" class="druk-dialog" aria-labelledby="druk-video-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;">DRUK CINEMA • གསོན་པོའི་བརྙན།</div>
            <h3 id="druk-video-dialog-title" class="font-display" data-video-modal-title style="margin:0.2rem 0 0;font-size:1.25rem;">Broadcast Story</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close video modal">✕</button>
    </div>
    <div class="druk-dialog-body">
        <div data-video-modal-stage style="border-radius:0.45rem;overflow:hidden;background:#000000;aspect-ratio:16/9;"></div>
        <p data-video-modal-desc class="druk-prose" style="margin:0.9rem 0 0;font-size:0.92rem;color:var(--muted);"></p>
    </div>
</dialog>
@endsection
