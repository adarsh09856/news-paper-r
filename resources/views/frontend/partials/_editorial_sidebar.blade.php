@php
    $lang = session('druk_locale', 'dz');
    $sideUrl = function ($item) {
        $slug = !empty($item->news_categoryslug) ? strtolower($item->news_categoryslug) : 'national-news';
        return Route::has($slug . '.details')
            ? route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)])
            : url('/');
    };
    $trendingList = $sidebarTrending ?? popularsnews()->take(5);
    $wireList = $sidebarLatest ?? breakingnews()->take(5);
    $sidePoll = $sidebarPoll ?? activePoll();
    $sideEpaper = $sidebarEpaper ?? bhutanEpapers()->first();
    $sideAd = $sidebarAd ?? advertisement();
@endphp

@if(newsroomFeature('enable_article_sidebar_widgets', true))
<aside style="display:flex;flex-direction:column;gap:1.35rem;" aria-label="Newsroom sidebar">
    {{-- 1. Trending & Latest Tabs --}}
    <div class="druk-sidebar-box" data-tabs-root>
        <div class="druk-sidebar-top">
            <span style="font-size:0.68rem;font-weight:900;letter-spacing:0.16em;color:var(--maroon);" data-en="NEWSROOM WIRE" data-dz="གསར་འགྱུར་ལས་ཁུངས།">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལས་ཁུངས།' : 'NEWSROOM WIRE' }}</span>
            <span class="font-dz" style="font-size:0.74rem;color:var(--muted);">གསར་ཤོས།</span>
        </div>

        <div class="druk-tab-row" role="tablist" aria-label="Sidebar story feeds">
            <button type="button" class="druk-tab-btn is-active" role="tab" aria-selected="true" data-tab-target="side-trending" data-en="Trending" data-dz="ཀློག་མང་ཤོས།">{{ $lang === 'dz' ? 'ཀློག་མང་ཤོས།' : 'Trending' }}</button>
            <button type="button" class="druk-tab-btn" role="tab" aria-selected="false" data-tab-target="side-latest" data-en="Latest Wire" data-dz="གསར་ཤོས།">{{ $lang === 'dz' ? 'གསར་ཤོས།' : 'Latest Wire' }}</button>
        </div>

        <div class="druk-tab-panel" data-tab-panel="side-trending" role="tabpanel">
            @foreach($trendingList as $pop)
                <a href="{{ $sideUrl($pop) }}" class="druk-update-item">
                    <span class="druk-update-time">{{ isset($pop->viewers) ? number_format((int) $pop->viewers) : ($pop->date ? date('d M', strtotime($pop->date)) : 'TOP') }}</span>
                    <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($pop->title, 65) }}" data-dz="{{ \Illuminate\Support\Str::limit($pop->dzongkha_title ?: $pop->title, 65) }}">
                        {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($pop->dzongkha_title) ? $pop->dzongkha_title : $pop->title, 65) }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="druk-tab-panel" data-tab-panel="side-latest" role="tabpanel" hidden>
            @foreach($wireList as $latestItem)
                <a href="{{ $sideUrl($latestItem) }}" class="druk-update-item">
                    <span class="druk-update-time">{{ $latestItem->date ? date('d M', strtotime($latestItem->date)) : 'NOW' }}</span>
                    <span class="druk-update-headline" data-en="{{ \Illuminate\Support\Str::limit($latestItem->title, 65) }}" data-dz="{{ \Illuminate\Support\Str::limit($latestItem->dzongkha_title ?: $latestItem->title, 65) }}">
                        {{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($latestItem->dzongkha_title) ? $latestItem->dzongkha_title : $latestItem->title, 65) }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- 2. Dynamic Ngultrum Markets & Weather --}}
    <div class="druk-rate-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.45rem;">
            <strong style="font-size:0.78rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="NGULTRUM & VALLEYS" data-dz="དངུལ་ཀྲམ་དང་གནམ་གཤིས།">NGULTRUM &amp; VALLEYS</strong>
            <span class="font-dz" style="font-size:0.76rem;color:var(--gold-ink);">དངུལ་ཀྲམ།</span>
        </div>
        <div class="druk-rate-row"><span>{{ newsroomSetting('rate_usd_label', '1 USD ⇄ BTN') }}</span><strong>{{ newsroomSetting('rate_usd', 'Nu. 84.40') }}</strong></div>
        <div class="druk-rate-row"><span>{{ newsroomSetting('rate_inr_label', '1 INR ⇄ BTN') }}</span><strong>{{ newsroomSetting('rate_inr', 'Nu. 1.00') }}</strong></div>
        <div class="druk-rate-row"><span>{{ newsroomSetting('rate_eur_label', '1 EUR ⇄ BTN') }}</span><strong>{{ newsroomSetting('rate_eur', 'Nu. 89.20') }}</strong></div>
        <div class="druk-rate-row"><span>☀ Thimphu / Paro</span><strong>{{ newsroomSetting('weather_thimphu', '8°C') }} • {{ newsroomSetting('weather_paro', '9°C') }}</strong></div>
    </div>

    {{-- 3. Live Reader Poll --}}
    @if(newsroomFeature('enable_reader_polls', true) && $sidePoll && $sidePoll->options->isNotEmpty())
        @php $sideTotalVotes = max(1, (int) $sidePoll->options->sum('votes_count')); @endphp
        <div class="druk-poll-box">
            <div style="font-size:0.7rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);" data-en="{{ $sidePoll->kicker ?: 'READER POLL' }}" data-dz="ཀློག་མི་དྲི་བ།">{{ $lang === 'dz' ? 'ཀློག་མི་དྲི་བ།' : ($sidePoll->kicker ?: 'READER POLL') }}</div>
            <h3 class="font-display" style="font-size:1.1rem;margin:0.35rem 0 0.65rem;" data-en="{{ $sidePoll->question }}" data-dz="{{ $sidePoll->dzongkha_question ?: $sidePoll->question }}">{{ $lang === 'dz' && !empty($sidePoll->dzongkha_question) ? $sidePoll->dzongkha_question : $sidePoll->question }}</h3>
            @foreach($sidePoll->options as $opt)
                @php $pct = round(($opt->votes_count / $sideTotalVotes) * 100); @endphp
                <div>
                    <button type="button" class="druk-poll-opt" data-poll-id="{{ $sidePoll->id }}" data-poll-option="{{ $opt->id }}">
                        <span data-en="{{ $opt->label }}" data-dz="{{ $opt->dzongkha_label ?: $opt->label }}">{{ ($lang === 'dz' && !empty($opt->dzongkha_label)) ? $opt->dzongkha_label : $opt->label }}</span>
                        <span data-poll-pct style="font-size:0.74rem;font-weight:800;">{{ $pct }}%</span>
                    </button>
                    <div class="druk-poll-bar"><div class="druk-poll-bar-fill" data-poll-bar="{{ $opt->id }}" style="width:{{ $pct }}%;"></div></div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 4. Admin Dynamic Sponsor Ad Slot --}}
    @if(newsroomFeature('enable_article_ads', true))
        @if($sideAd && !empty($sideAd->sidebar_ads))
            <div class="druk-panel-white" style="padding:0.9rem;">
                <div class="druk-ad-label" style="margin-bottom:0.5rem;" data-en="— ADVERTISEMENT —" data-dz="— ཚོང་བསྒྲགས། —">— ADVERTISEMENT —</div>
                <div style="border-radius:0.35rem;overflow:hidden;">{!! $sideAd->sidebar_ads !!}</div>
            </div>
        @else
            <div class="druk-sponsor-sand" style="min-height:140px;">
                <span style="font-size:0.64rem;letter-spacing:0.22em;color:var(--maroon);font-weight:800;">ADVERTISEMENT</span>
                <h3 class="font-display" style="font-size:1.25rem;margin:0.35rem 0;">{{ newsroomSetting('top_sponsor_title', 'Fly with the colours of home.') }}</h3>
                <a href="{{ route('contactus') }}" class="druk-btn-maroon" style="width:fit-content;min-height:36px;font-size:0.74rem;" data-en="Advertise Here" data-dz="ཚོང་བསྒྲགས་འཇོག">Advertise Here</a>
            </div>
        @endif
    @endif

    {{-- 5. Print & Digital e-Paper Card --}}
    @if(newsroomFeature('enable_epaper_section', true) && $sideEpaper)
        <div class="druk-panel-maroon">
            <div style="font-size:0.68rem;color:var(--gold-light);font-weight:800;letter-spacing:0.16em;">PRINT EDITION • PDF</div>
            <h3 class="font-display" style="font-size:1.3rem;margin:0.35rem 0;color:#FFFFFF;" data-en="{{ $sideEpaper->title }}" data-dz="{{ $sideEpaper->dzongkha_title ?: $sideEpaper->title }}">{{ $lang === 'dz' && !empty($sideEpaper->dzongkha_title) ? $sideEpaper->dzongkha_title : $sideEpaper->title }}</h3>
            <p style="font-size:0.82rem;color:rgba(255,255,255,0.8);margin:0 0 0.85rem;">{{ $sideEpaper->pages_count }} pages • {{ $sideEpaper->language_label }}</p>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                <a href="{{ route('epaper.download', $sideEpaper->id) }}" target="_blank" rel="noopener noreferrer" class="druk-btn-gold" data-en="Download PDF ↓" data-dz="PDF ཕབ་ལེན། ↓">{{ $lang === 'dz' ? 'PDF ཕབ་ལེན། ↓' : 'Download PDF ↓' }}</a>
                <a href="{{ route('home') }}#epaper" class="druk-cta-outline" style="font-size:0.75rem;padding:0.45rem 0.75rem;" data-en="All Editions" data-dz="ཚགས་པར་ཆ་ཚང་།">{{ $lang === 'dz' ? 'ཚགས་པར་ཆ་ཚང་།' : 'All Editions' }}</a>
            </div>
        </div>
    @endif
</aside>
@endif
