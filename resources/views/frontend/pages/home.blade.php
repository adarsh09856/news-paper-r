@extends('frontend.master')

@section('meta_content')
    @php $siteSeo = seooptimization(); $siteSettings = settings(); @endphp
    <meta name="keywords" content="{{ optional($siteSeo)->keywords ?: 'Druk Gi Khabar, Bhutan News, Dzongkha, Thimphu' }}">
    <meta name="title" content="{{ optional($siteSeo)->meta_title ?: 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།' }}">
    <meta name="description" content="{{ optional($siteSeo)->meta_description ?: 'A bilingual Bhutanese newspaper reporting with care, culture and clarity.' }}">
    <meta property="og:image" content="{{ asset('public/uploads/images/bhutan/hero-dzong.webp') }}">
@endsection

@section('main_content')
@php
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

    $heroLead = $latestnews->first();
    $heroSide = $latestnews->slice(1, 2);
    $todayStories = $latestnews->take(9);
    $todayCats = $todayStories->pluck('news_category')->filter()->unique()->values();
    $firstLeadId = optional($heroLead)->id;
    $activePollOptions = optional($activePoll)->options ?? collect();
    $totalPollVotes = max(1, (int) $activePollOptions->sum('votes_count'));
@endphp

<main class="druk-container">
    {{-- 1. HERO GRID + SIDEBAR UPDATES TABS --}}
    <section class="druk-hero-section" aria-label="Lead stories and latest updates">
        @if($heroLead)
            @php
                $heroImg = asset(primaryArticleImage($heroLead->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                $heroCatSlug = !empty($heroLead->news_categoryslug) ? strtolower($heroLead->news_categoryslug) : null;
                $heroCatUrl = ($heroCatSlug && Route::has($heroCatSlug)) ? route($heroCatSlug, [$heroLead->news_category]) : url('/#national');
            @endphp
            <article class="druk-hero-lead">
                <img src="{{ $heroImg }}"
                     alt="{{ $heroLead->title }}"
                     fetchpriority="high"
                     loading="eager"
                     width="800"
                     height="520">
                <div class="druk-hero-scrim" aria-hidden="true"></div>
                <div class="druk-hero-content">
                    <span class="druk-badge-gold">
                        {{ strtoupper($heroLead->news_category ?: 'NATIONAL') }} • {{ $heroLead->date ? date('d M', strtotime($heroLead->date)) : 'TODAY' }}
                    </span>
                    <h2 class="druk-hero-title">
                        <a href="{{ $articleUrl($heroLead) }}">{{ $heroLead->title }}</a>
                    </h2>
                    @if(!empty($heroLead->dzongkha_title))
                        <p class="druk-hero-dz">{{ $heroLead->dzongkha_title }}</p>
                    @endif
                    <p class="druk-hero-summary">{{ \Illuminate\Support\Str::limit($heroLead->summary, 155) }}</p>
                    <div class="druk-hero-cta">
                        <a href="{{ $articleUrl($heroLead) }}" class="druk-cta-solid">Read the story</a>
                        <a href="{{ $heroCatUrl }}" class="druk-cta-outline">More from {{ $heroLead->location ?: 'Thimphu' }}</a>
                    </div>
                </div>
            </article>
        @endif

        <div class="druk-hero-stack">
            @foreach($heroSide as $idx => $sideItem)
                @php
                    $fallbackSide = $idx === 0 ? 'public/uploads/images/bhutan/mask-dance.webp' : 'public/uploads/images/bhutan/rice-terraces.webp';
                    $sideImg = asset(primaryArticleImage($sideItem->image, $fallbackSide));
                @endphp
                <article class="druk-hero-subcard">
                    <img src="{{ $sideImg }}" alt="{{ $sideItem->title }}" loading="eager" width="480" height="320">
                    <div class="druk-hero-scrim" aria-hidden="true"></div>
                    <div class="druk-hero-subcard-body">
                        <span style="font-size:0.65rem;font-weight:900;letter-spacing:0.12em;color:var(--gold-light);text-transform:uppercase;">
                            {{ strtoupper($sideItem->news_category ?: 'FEATURED') }}
                        </span>
                        <h3 class="druk-hero-subcard-title">
                            <a href="{{ $articleUrl($sideItem) }}">{{ $sideItem->title }}</a>
                        </h3>
                        <span style="font-size:0.75rem;color:rgba(255,255,255,0.75);">
                            {{ $sideItem->date ? date('d M', strtotime($sideItem->date)) : 'Today' }} • {{ $sideItem->location ?: 'Bhutan' }}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        <aside class="druk-sidebar-box" data-tabs-root aria-label="Newsroom updates">
            <div class="druk-sidebar-top">
                <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);">LATEST UPDATES</span>
                <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">གསར་བརྗེ།</span>
            </div>

            <div class="druk-tab-row" role="tablist" aria-label="Updates tabs">
                <button type="button" class="druk-tab-btn is-active" role="tab" aria-selected="true" data-tab-target="latest">Latest</button>
                <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="popular">Most Read</button>
                <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="comments">Comments</button>
            </div>

            <div class="druk-tab-panel" data-tab-panel="latest" role="tabpanel">
                @foreach($latestnews->take(4) as $upd)
                    <a href="{{ $articleUrl($upd) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ $upd->date ? date('d M', strtotime($upd->date)) : 'NOW' }}</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($upd->title, 66) }}</span>
                    </a>
                @endforeach
            </div>

            <div class="druk-tab-panel" data-tab-panel="popular" role="tabpanel" hidden>
                @foreach($popularsnews->take(4) as $pop)
                    <a href="{{ $articleUrl($pop) }}" class="druk-update-item">
                        <span class="druk-update-time">{{ number_format((int) $pop->viewers) }} reads</span>
                        <span class="druk-update-headline">{{ \Illuminate\Support\Str::limit($pop->title, 66) }}</span>
                    </a>
                @endforeach
            </div>

            <div class="druk-tab-panel" data-tab-panel="comments" role="tabpanel" hidden>
                @forelse($recentComments->take(4) as $cmt)
                    <div class="druk-update-item">
                        <span class="druk-update-time">{{ $cmt->name }}</span>
                        <span class="druk-update-headline">“{{ \Illuminate\Support\Str::limit($cmt->comment, 60) }}”</span>
                    </div>
                @empty
                    <div class="druk-update-item">
                        <span class="druk-update-time">Readers</span>
                        <span class="druk-update-headline">Join the conversation on today’s articles below.</span>
                    </div>
                @endforelse
            </div>

            <a href="#archive" class="druk-sidebar-cta">View all updates</a>
        </aside>
    </section>

    {{-- 2. TOP BHUTAN SPONSOR CALLOUT --}}
    <section aria-label="Advertisement" style="margin-bottom:2rem;">
        <div class="druk-ad-label">— ADVERTISEMENT —</div>
        <div class="druk-sponsor-top">
            <div>
                <div style="font-size:0.75rem;font-weight:800;color:var(--maroon);letter-spacing:0.14em;text-transform:uppercase;">
                    {{ newsroomSetting('top_sponsor_kicker', 'BHUTAN • JOURNEY • TRUST') }}
                </div>
                <h3 class="font-display" style="font-size:1.5rem;margin:0.25rem 0 0;">
                    {{ newsroomSetting('top_sponsor_title', 'Fly with the colours of home.') }}
                </h3>
                <p style="font-size:0.88rem;color:var(--muted);margin:0.25rem 0 0;">
                    {{ newsroomSetting('top_sponsor_subtitle', 'A premium placement for a Bhutanese brand. 300 × 250 • Thimphu') }}
                </p>
            </div>
            <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="flex-shrink:0;">Advertise Here</a>
        </div>
    </section>

    {{-- 3. TODAY'S NEWS WITH DYNAMIC CATEGORY FILTERING & BOOKMARKS --}}
    <section id="national" style="padding-bottom:2.5rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker">EVERYDAY POST</div>
                <h2 class="druk-sec-title">Today’s News</h2>
                <div class="druk-sec-dz">དེ་རིང་གི་གནས་ཚུལ།</div>
            </div>
            <a href="{{ route('search') }}" class="druk-head-action">All stories →</a>
        </div>

        <div class="druk-pills-row" role="group" aria-label="Filter stories by category">
            <button type="button" class="druk-pill is-active" data-filter-cat="All" aria-pressed="true">All</button>
            @foreach($todayCats as $tCat)
                <button type="button" class="druk-pill" data-filter-cat="{{ $tCat }}" aria-pressed="false">{{ $tCat }}</button>
            @endforeach
        </div>

        <div class="druk-grid-3">
            @foreach($todayStories->take(6) as $idx => $story)
                @php
                    $cardImg = asset(primaryArticleImage($story->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
                @endphp
                <article class="druk-card"
                         data-story-card
                         data-story-cat="{{ $story->news_category }}"
                         data-story-title="{{ $story->title }}"
                         data-search-text="{{ $story->title }} {{ $story->dzongkha_title }} {{ $story->news_category }} {{ $story->location }}">
                    <div class="druk-card-media">
                        <a href="{{ $articleUrl($story) }}">
                            <img src="{{ $cardImg }}" alt="{{ $story->title }}" loading="lazy" width="420" height="240">
                        </a>
                        <span class="druk-card-cat">{{ strtoupper($story->news_category ?: 'NEWS') }}</span>
                        <button type="button"
                                class="druk-bookmark-btn"
                                data-bookmark-id="{{ $story->id }}"
                                aria-label="Save story {{ $story->title }}"
                                aria-pressed="false"
                                title="Save story for offline reading list">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        </button>
                    </div>
                    <div class="druk-card-body">
                        <div class="druk-card-meta">
                            <span>🕒 {{ $story->date ? date('d M Y', strtotime($story->date)) : 'Today' }}</span>
                            <span>• {{ $story->location ?: 'Thimphu' }}</span>
                        </div>
                        <h3 class="druk-card-title">
                            <a href="{{ $articleUrl($story) }}">{{ $story->title }}</a>
                        </h3>
                        @if(!empty($story->dzongkha_title))
                            <p class="druk-card-dz">{{ $story->dzongkha_title }}</p>
                        @endif
                        <p class="druk-card-excerpt">{{ \Illuminate\Support\Str::limit($story->summary, 115) }}</p>
                        <a href="{{ $articleUrl($story) }}" class="druk-card-link">READ STORY →</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div id="druk-today-empty" class="druk-status-msg" hidden>No stories matched this category in today’s featured lineup.</div>
    </section>

    {{-- 4. EDITORIAL LETTER + REPORTERS PANEL + EVENTS + POLL + VALLEY WEATHER --}}
    <section class="druk-grid-2" style="padding-bottom:2.5rem;">
        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            {{-- Editor's Message --}}
            <div class="druk-panel-white">
                <div class="druk-section-head" style="margin-bottom:1rem;">
                    <div>
                        <div class="druk-kicker">EDITOR’S MESSAGE</div>
                        <h2 class="druk-sec-title" style="font-size:clamp(1.4rem,2.4vw,1.9rem);">
                            {{ newsroomSetting('editor_title', 'A paper that listens first') }}
                        </h2>
                        <div class="druk-sec-dz">རྩོམ་སྒྲིག་པའི་འཕྲིན།</div>
                    </div>
                </div>

                <div style="display:flex;gap:1rem;align-items:flex-start;">
                    <div class="druk-avatar-monogram" aria-hidden="true">{{ newsroomSetting('editor_initial', 'D') }}</div>
                    <div style="min-width:0;">
                        <p class="font-display" style="font-size:1.08rem;font-style:italic;line-height:1.5;margin:0;">
                            {{ newsroomSetting('editor_quote', '“Good journalism begins in the village, the classroom and the market — not only in the capital.”') }}
                        </p>
                        <p style="font-size:0.86rem;font-weight:800;margin:0.75rem 0 0;">
                            {{ newsroomSetting('editor_name', 'Dorji Wangchuk') }}
                            <span style="font-weight:400;color:var(--muted);">• {{ newsroomSetting('editor_role', 'Editor-in-Chief') }}</span>
                        </p>
                        <p class="druk-prose" style="font-size:0.86rem;color:var(--muted);margin:0.45rem 0 0;">
                            {{ newsroomSetting('editor_body', 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.') }}
                        </p>
                        <button type="button" data-open-dialog="druk-editor-dialog" class="druk-btn-maroon" style="margin-top:0.85rem;font-size:0.75rem;min-height:38px;padding:0.45rem 0.9rem;">
                            Read full message
                        </button>
                    </div>
                </div>
            </div>

            {{-- Reporters Across Bhutan & Real News Tip Intake --}}
            <div class="druk-panel-maroon">
                <div style="display:flex;align-items:center;gap:0.45rem;color:var(--gold-light);font-size:0.72rem;font-weight:900;letter-spacing:0.14em;">
                    <span>👥 REPORT PANEL • གསར་འགོད་པ།</span>
                </div>
                <h3 class="font-display" style="font-size:1.55rem;margin:0.45rem 0 0;color:#FFFFFF;">Reporters across Bhutan</h3>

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
                        <strong style="font-size:0.9rem;color:var(--maroon);">Submit a news tip to the newsroom</strong>
                        <p style="font-size:0.76rem;color:var(--muted);margin:0.2rem 0 0.7rem;">Delivered directly to our editors in Thimphu for verification and reporter assignment.</p>

                        <form id="druk-tip-form" action="{{ route('news.tip.store') }}" method="POST">
                            @csrf
                            <div class="druk-tip-inputs">
                                <div>
                                    <label for="tip-sender" class="visually-hidden">Your name</label>
                                    <input type="text" id="tip-sender" name="sender_name" class="druk-input" placeholder="Your name (optional)">
                                </div>
                                <div>
                                    <label for="tip-location" class="visually-hidden">Dzongkhag or Location</label>
                                    <input type="text" id="tip-location" name="location" class="druk-input" placeholder="Dzongkhag (e.g. Paro)">
                                </div>
                            </div>
                            <div style="margin-top:0.5rem;">
                                <label for="tip-content" class="visually-hidden">What happened, where and when?</label>
                                <textarea id="tip-content" name="tip_content" required minlength="8" class="druk-input" style="min-height:78px;padding-top:0.55rem;" placeholder="What happened, where and when?"></textarea>
                            </div>
                            <button type="submit" class="druk-btn-maroon" style="margin-top:0.6rem;min-height:40px;font-size:0.78rem;padding:0.45rem 1rem;">
                                Send tip to editors
                            </button>
                            <div id="druk-tip-status" role="status" aria-live="polite" hidden></div>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:1.5rem;">
            {{-- Upcoming Events --}}
            <div class="druk-panel-white">
                <div class="druk-section-head" style="margin-bottom:1rem;">
                    <div>
                        <div class="druk-kicker">UPCOMING EVENTS</div>
                        <h2 class="druk-sec-title" style="font-size:clamp(1.4rem,2.4vw,1.9rem);">Mark the season</h2>
                        <div class="druk-sec-dz">འབྱུང་འགྱུར་གྱི་དུས་ཆེན།</div>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @foreach($bhutanEventsList as $ev)
                        <div class="druk-event-row">
                            <div class="druk-cal-tile">
                                <div class="druk-cal-month">{{ $ev->month_label }}</div>
                                <div class="druk-cal-day">{{ $ev->day_label }}</div>
                            </div>
                            <div>
                                <h3 class="font-display" style="font-size:1.08rem;margin:0;line-height:1.25;">{{ $ev->title }}</h3>
                                <div style="font-size:0.76rem;color:var(--maroon);font-weight:700;margin-top:0.2rem;">📍 {{ $ev->location }}</div>
                                <p style="font-size:0.84rem;color:var(--muted);margin:0.25rem 0 0;">{{ $ev->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Live Reader Poll --}}
            @if(newsroomFeature('enable_reader_polls', true) && $activePoll)
                <div class="druk-poll-box">
                    <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);">
                        {{ $activePoll->kicker ?: 'READER POLL' }} • <span class="font-dz">{{ $activePoll->dzongkha_question ?: 'འདྲི་བ།' }}</span>
                    </div>
                    <h3 class="font-display" style="font-size:1.25rem;margin:0.45rem 0 0.75rem;">{{ $activePoll->question }}</h3>

                    <div>
                        @foreach($activePollOptions as $opt)
                            @php
                                $pct = round(($opt->votes_count / $totalPollVotes) * 100);
                            @endphp
                            <div>
                                <button type="button"
                                        class="druk-poll-opt"
                                        data-poll-id="{{ $activePoll->id }}"
                                        data-poll-option="{{ $opt->id }}">
                                    <span>{{ $opt->label }}</span>
                                    <span data-poll-pct style="font-size:0.76rem;font-weight:800;opacity:0.85;">{{ $pct }}% ({{ $opt->votes_count }})</span>
                                </button>
                                <div class="druk-poll-bar">
                                    <div class="druk-poll-bar-fill" data-poll-bar="{{ $opt->id }}" style="width:{{ $pct }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p id="druk-poll-status" role="status" aria-live="polite" style="font-size:0.78rem;color:var(--muted);margin:0.8rem 0 0;">
                        Choose an option above to cast your live vote ({{ $activePollOptions->sum('votes_count') }} total votes).
                    </p>
                </div>
            @endif

            {{-- Valley Weather Today --}}
            <div class="druk-weather-card">
                <div class="druk-weather-icon" aria-hidden="true">☀</div>
                <div style="min-width:0;flex:1;">
                    <strong style="font-size:0.95rem;display:block;">Weather today across the valleys</strong>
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

    {{-- 5. BLOG ESSAYS & LIVE READER COMMENT THREAD --}}
    <section style="padding-bottom:2.5rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker">BLOG &amp; READERS</div>
                <h2 class="druk-sec-title">Voices, questions &amp; answers</h2>
                <div class="druk-sec-dz">ཀློག་པ་པོའི་སྐད་ཆ།</div>
            </div>
        </div>

        <div class="druk-grid-3" style="margin-bottom:1.5rem;">
            @foreach($latestBlogs as $blog)
                @php
                    $blogImg = asset(primaryArticleImage($blog->image, 'public/uploads/images/bhutan/mask-dance.webp'));
                @endphp
                <article class="druk-card">
                    <div class="druk-card-media" style="height:11rem;">
                        <a href="{{ route('blog.details', ['id' => $blog->id, 'slug' => \Illuminate\Support\Str::slug($blog->title)]) }}">
                            <img src="{{ $blogImg }}" alt="{{ $blog->title }}" loading="lazy" width="400" height="200">
                        </a>
                    </div>
                    <div class="druk-card-body">
                        <span style="font-size:0.65rem;font-weight:900;letter-spacing:0.12em;color:var(--maroon);">BLOG • <span class="font-dz">རྩོམ།</span></span>
                        <h3 class="druk-card-title" style="font-size:1.12rem;">
                            <a href="{{ route('blog.details', ['id' => $blog->id, 'slug' => \Illuminate\Support\Str::slug($blog->title)]) }}">{{ $blog->title }}</a>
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
                    <span style="color:var(--maroon);">💬 Reader comment thread</span>
                    <span style="font-size:0.8rem;font-weight:400;color:var(--muted);">• Share your perspective on today’s coverage</span>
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
                            <div style="flex:1;">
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

                    @if($recentComments->take(3)->whereNotNull('editor_reply')->isEmpty())
                        <div style="margin-left:2rem;border-left:4px solid var(--gold);background:var(--paper);padding:0.75rem 1rem;">
                            <strong style="font-size:0.82rem;color:var(--maroon);">Editor’s reply</strong>
                            <p style="font-size:0.84rem;margin:0.25rem 0 0;">Thank you to every reader writing in from across Bhutan’s valleys. Letters and reflections are reviewed daily for our print edition.</p>
                        </div>
                    @endif
                </div>

                @if($firstLeadId)
                    <form action="{{ route('news.comment', $firstLeadId) }}" method="POST" style="margin-top:1.25rem;border-top:1px solid var(--line);padding-top:1rem;">
                        @csrf
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;margin-bottom:0.6rem;">
                            <div>
                                <label for="home-comment-name" class="visually-hidden">Your Name</label>
                                <input type="text" id="home-comment-name" name="name" required class="druk-input" placeholder="Your Name (e.g. Sonam • Thimphu)">
                            </div>
                            <div>
                                <label for="home-comment-email" class="visually-hidden">Your Email</label>
                                <input type="email" id="home-comment-email" name="email" required class="druk-input" placeholder="Your Email">
                            </div>
                        </div>
                        <label for="home-comment-body" style="font-size:0.78rem;font-weight:800;display:block;margin-bottom:0.35rem;">Post a reader comment</label>
                        <textarea id="home-comment-body" name="comment" required class="druk-input" style="min-height:74px;padding-top:0.55rem;" placeholder="Share a thoughtful comment…"></textarea>
                        <button type="submit" class="druk-btn-maroon" style="margin-top:0.65rem;min-height:40px;font-size:0.78rem;">Submit Comment</button>
                    </form>
                @endif
            </div>
        @endif
    </section>

    {{-- 6. DARK LIVE VIDEO / SOCIAL FEED / PHOTO GALLERY --}}
    @if(newsroomFeature('enable_live_video', true))
    <section class="druk-cinema-section" aria-label="Live broadcast and photo gallery">
        <div class="druk-cinema-header">
            <div>
                <div style="display:flex;align-items:center;gap:0.45rem;color:#F87171;font-weight:900;font-size:0.72rem;letter-spacing:0.14em;">
                    <span class="druk-dot-red live-dot" style="background:#EF4444;" aria-hidden="true"></span>
                    <span>LIVE • VIDEO</span>
                </div>
                <h2 class="font-display" style="font-size:clamp(1.6rem,3.4vw,2.45rem);margin:0.4rem 0 0;color:#FFFFFF;">
                    Watch Bhutan, as the day unfolds
                </h2>
                <p style="font-size:0.86rem;color:rgba(255,255,255,0.72);margin:0.35rem 0 0;">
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
                    @foreach($latestnews->take(2) as $wireItem)
                        <div style="border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:0.75rem;">
                            <strong style="font-size:0.86rem;">Druk Gi Khabar</strong>
                            <span style="font-size:0.72rem;color:rgba(255,255,255,0.55);margin-left:0.4rem;">{{ $wireItem->location ?: 'Thimphu' }}</span>
                            <p style="font-size:0.84rem;color:rgba(255,255,255,0.84);margin:0.35rem 0 0;">
                                <a href="{{ $articleUrl($wireItem) }}">{{ $wireItem->title }}</a>
                            </p>
                            <div style="display:flex;gap:1rem;font-size:0.74rem;color:rgba(255,255,255,0.62);margin-top:0.45rem;">
                                <span>👍 {{ number_format((int) $wireItem->viewers) }}</span>
                                <span>💬 Live</span>
                                <a href="{{ $articleUrl($wireItem) }}" style="color:var(--gold-light);">Read →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="druk-grid-3" style="padding:0 1.65rem 1.5rem;">
            @foreach($latestVideoGalleries->take(3) as $vid)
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
                        <p style="font-size:0.86rem;font-weight:700;margin:0.35rem 0 0;color:#FFFFFF;">{{ $vid->title }}</p>
                    </div>
                </button>
            @endforeach
        </div>

        <div style="padding:0 1.65rem 1.65rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                <span style="font-size:0.74rem;letter-spacing:0.16em;color:var(--gold-light);font-weight:800;">PHOTO GALLERY • <span class="font-dz">པར་རིས།</span></span>
                <a href="{{ route('photogallery') }}" style="font-size:0.76rem;color:var(--gold-light);text-decoration:underline;">View all photos →</a>
            </div>
            <div class="druk-gallery-4">
                @foreach($latestphotogalleries->take(4) as $photo)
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

    {{-- 7. TODAY'S E-PAPER --}}
    @if(newsroomFeature('enable_epaper_section', true) && $bhutanEpapersList->isNotEmpty())
    <section id="epaper" style="padding-bottom:2.5rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker">PDF PUBLICATIONS</div>
                <h2 class="druk-sec-title">Today’s e-Paper</h2>
                <div class="druk-sec-dz">དེ་རིང་གི་ཚགས་པར།</div>
            </div>
            <span class="druk-head-action">{{ $bhutanEpapersList->count() }} Editions Available</span>
        </div>

        <div class="druk-grid-3">
            @foreach($bhutanEpapersList as $idx => $epaper)
                <article class="druk-card">
                    <div class="druk-epaper-cover">
                        <span style="font-size:0.65rem;letter-spacing:0.12em;color:var(--maroon);font-weight:900;">
                            DRUK GI KHABAR • {{ optional($epaper->edition_date)->format('d M Y') }}
                        </span>
                        <div class="font-dz" style="font-size:1.45rem;color:var(--maroon);margin-top:0.9rem;font-weight:700;">
                            {{ $epaper->dzongkha_title ?: 'འབྲུག་གི་གནས་ཚུལ།' }}
                        </div>
                        <strong class="font-display" style="font-size:1.2rem;">DRUK GI KHABAR</strong>
                        <div style="margin-top:0.9rem;height:8px;width:100%;background:var(--maroon);"></div>
                        <div style="margin-top:0.45rem;height:7px;width:75%;background:var(--gold);"></div>
                        <div style="margin-top:0.45rem;height:7px;width:85%;background:#D8C9A8;"></div>
                        <div style="margin-top:auto;font-size:0.75rem;color:var(--muted);">
                            {{ $epaper->pages_count }} pages • {{ $epaper->language_label }}
                        </div>
                        <span class="druk-badge-gold" style="position:absolute;top:0.75rem;right:0.75rem;">
                            {{ $epaper->edition_label ?: ($idx === 0 ? 'TODAY' : 'ARCHIVE') }}
                        </span>
                    </div>

                    <div style="padding:1rem 1.1rem;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
                        <div>
                            <strong style="font-size:0.9rem;display:block;">{{ $epaper->title }}</strong>
                            <span style="font-size:0.74rem;color:var(--muted);">{{ $epaper->pages_count }} pages • {{ $epaper->downloads_count }} reads</span>
                        </div>
                        <button type="button"
                                class="druk-btn-maroon"
                                style="min-height:38px;padding:0.42rem 0.85rem;font-size:0.75rem;"
                                data-open-dialog="druk-epaper-dialog"
                                data-epaper-title="{{ $epaper->title }}"
                                data-epaper-dz="{{ $epaper->dzongkha_title ?: 'འབྲུག་གི་གནས་ཚུལ།' }}"
                                data-epaper-meta="{{ optional($epaper->edition_date)->format('d F Y') }} • {{ $epaper->pages_count }} pages • {{ $epaper->language_label }}"
                                data-epaper-summary="{{ $epaper->summary }}"
                                data-epaper-url="{{ route('epaper.download', $epaper->id) }}">
                            View Edition
                        </button>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- 8. INTERACTIVE ARCHIVE SEARCH --}}
    <section id="archive" class="druk-panel-white" style="margin-bottom:2.5rem;padding:1.65rem;">
        <div class="druk-section-head">
            <div>
                <div class="druk-kicker">ARCHIVE</div>
                <h2 class="druk-sec-title">Find a previous edition</h2>
                <div class="druk-sec-dz">སྔོན་གྱི་གནས་ཚུལ།</div>
            </div>
        </div>

        <form id="druk-archive-form" action="{{ route('archive.search') }}" method="GET" class="druk-archive-grid">
            <div>
                <label for="archive-day" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;">Day</label>
                <select id="archive-day" name="day" class="druk-input">
                    @for($d = 30; $d >= 1; $d--)
                        <option value="{{ $d }}" {{ $d === 30 ? 'selected' : '' }}>{{ $d }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label for="archive-month" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;">Month</label>
                <select id="archive-month" name="month" class="druk-input">
                    @foreach(['November', 'October', 'September', 'August', 'December'] as $mName)
                        <option value="{{ $mName }}">{{ $mName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="archive-year" style="font-size:0.76rem;font-weight:800;display:block;margin-bottom:0.3rem;">Year</label>
                <select id="archive-year" name="year" class="druk-input">
                    @foreach(['2026', '2025', '2024', '2023', '2022'] as $yr)
                        <option value="{{ $yr }}">{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;align-items:flex-end;">
                <button type="submit" class="druk-btn-maroon" style="width:100%;">Search Archive</button>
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
                    <span>{{ $arcItem->date ? date('d M', strtotime($arcItem->date)) : 'Recent' }} — {{ \Illuminate\Support\Str::limit($arcItem->title, 44) }}</span>
                    <span style="color:var(--maroon);font-weight:800;">→</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 9. DUAL BOTTOM SPONSOR CALLOUTS --}}
    <section class="druk-grid-2" style="margin-bottom:2.5rem;" aria-label="Featured sponsors">
        <div class="druk-sponsor-navy">
            <span style="font-size:0.64rem;letter-spacing:0.24em;opacity:0.75;">ADVERTISEMENT</span>
            <h3 class="font-display" style="font-size:1.55rem;margin:0.4rem 0 0;color:#FFFFFF;">
                {{ newsroomSetting('bottom_sponsor_1_title', 'Banking that grows with Bhutan.') }}
            </h3>
            <p style="font-size:0.88rem;color:rgba(255,255,255,0.75);margin:0.4rem 0 0;">
                {{ newsroomSetting('bottom_sponsor_1_desc', 'A calm, trusted space for a national financial brand.') }}
            </p>
            <a href="{{ route('contactus') }}" class="druk-cta-solid" style="width:fit-content;margin-top:1rem;font-size:0.75rem;">Advertise Here</a>
        </div>

        <div class="druk-sponsor-sand">
            <span style="font-size:0.64rem;letter-spacing:0.24em;color:var(--maroon);font-weight:800;">ADVERTISEMENT</span>
            <h3 class="font-display" style="font-size:1.55rem;margin:0.4rem 0 0;color:var(--ink);">
                {{ newsroomSetting('bottom_sponsor_2_title', 'Taste the highlands.') }}
            </h3>
            <p style="font-size:0.88rem;color:var(--muted);margin:0.4rem 0 0;">
                {{ newsroomSetting('bottom_sponsor_2_desc', 'A bright placement for Bhutanese food, craft and travel.') }}
            </p>
            <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="width:fit-content;margin-top:1rem;min-height:38px;font-size:0.75rem;padding:0.5rem 1rem;">Advertise Here</a>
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
        <p>From Tashichho Dzong in Thimphu to community halls in Bumthang, Paro, Punakha and Trongsa, Druk Gi Khabar exists to document Bhutan’s civic milestones, seasonal rhythms and everyday voices with clarity in both Dzongkha and English.</p>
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
