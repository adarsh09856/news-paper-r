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
    @php $sideRates = liveCurrencyRates(); @endphp
    <div class="druk-rate-box">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.45rem;">
            <strong style="font-size:0.78rem;letter-spacing:0.12em;color:var(--maroon);text-transform:uppercase;" data-en="NGULTRUM & VALLEYS" data-dz="དངུལ་ཀྲམ་དང་གནམ་གཤིས།">{{ $lang === 'dz' ? 'དངུལ་ཀྲམ་དང་གནམ་གཤིས།' : 'NGULTRUM & VALLEYS' }}</strong>
            <span class="font-dz" style="font-size:0.76rem;color:var(--gold-ink);" data-no-translate>དངུལ་ཀྲམ།</span>
        </div>
        <div class="druk-rate-row"><span>{{ $sideRates['usd_label'] }}</span><strong data-no-translate>{{ $sideRates['usd'] }}</strong></div>
        <div class="druk-rate-row">
            <span @if($sideRates['inr_label'] === '1 INR ⇄ BTN (Pegged)') data-en="1 INR ⇄ BTN (Pegged)" data-dz="༡ INR ⇄ BTN (བརྟན་འཇགས།)" @endif>{{ ($lang === 'dz' && $sideRates['inr_label'] === '1 INR ⇄ BTN (Pegged)') ? '༡ INR ⇄ BTN (བརྟན་འཇགས།)' : $sideRates['inr_label'] }}</span>
            <strong data-no-translate>{{ $sideRates['inr'] }}</strong>
        </div>
        <div class="druk-rate-row"><span>{{ $sideRates['eur_label'] }}</span><strong data-no-translate>{{ $sideRates['eur'] }}</strong></div>
        <div class="druk-rate-row"><span data-en="☀ Thimphu / Paro" data-dz="☀ ཐིམ་ཕུག / སྤ་རོ།">{{ $lang === 'dz' ? '☀ ཐིམ་ཕུག / སྤ་རོ།' : '☀ Thimphu / Paro' }}</span><strong data-no-translate>{{ newsroomSetting('weather_thimphu', '8°C') }} • {{ newsroomSetting('weather_paro', '9°C') }}</strong></div>
    </div>

    {{-- 3. Live Reader Poll --}}
    @if(newsroomFeature('enable_reader_polls', true) && $sidePoll && $sidePoll->options->isNotEmpty())
        @php $sideTotalVotes = max(1, (int) $sidePoll->options->sum('votes_count')); @endphp
        <div class="druk-poll-box">
            <div style="font-size:0.7rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);" data-en="{{ $sidePoll->kicker ?: 'READER POLL' }}" data-dz="ལྷག་མིའི་འདྲི་བ།">{{ $lang === 'dz' ? 'ལྷག་མིའི་འདྲི་བ།' : ($sidePoll->kicker ?: 'READER POLL') }}</div>
            <h3 class="font-display" style="font-size:1.1rem;margin:0.35rem 0 0.65rem;" data-voice-translate data-en="{{ $sidePoll->question }}" data-dz="{{ $sidePoll->dzongkha_question ?: $sidePoll->question }}">{{ $lang === 'dz' && !empty($sidePoll->dzongkha_question) ? $sidePoll->dzongkha_question : $sidePoll->question }}</h3>
            @foreach($sidePoll->options as $opt)
                @php
                    $pct = round(($opt->votes_count / $sideTotalVotes) * 100);
                    $optDz = !empty($opt->dzongkha_label) ? trim((string) $opt->dzongkha_label) : '';
                    $hasOptDz = $optDz !== '' && preg_match('/[\x{0F00}-\x{0FFF}]/u', $optDz);
                @endphp
                <div>
                    <button type="button" class="druk-poll-opt" data-poll-id="{{ $sidePoll->id }}" data-poll-option="{{ $opt->id }}">
                        <span data-voice-translate data-en="{{ $opt->label }}" data-dz="{{ $hasOptDz ? $optDz : $opt->label }}">{{ ($hasOptDz && $lang === 'dz') ? $optDz : $opt->label }}</span>
                        <span data-poll-pct style="font-size:0.74rem;font-weight:800;">{{ $pct }}%</span>
                    </button>
                    <div class="druk-poll-bar"><div class="druk-poll-bar-fill" data-poll-bar="{{ $opt->id }}" style="width:{{ $pct }}%;"></div></div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- 4. Print & Digital e-Paper Card --}}
    @if(newsroomFeature('enable_epaper_section', true) && $sideEpaper)
        @php $sideUnlocked = hasActiveEpaperAccess($sideEpaper); @endphp
        <div class="druk-panel-maroon">
            <div style="font-size:0.68rem;color:var(--gold-light);font-weight:800;letter-spacing:0.16em;" data-en="PRINT EDITION • PDF" data-dz="དཔར་སྐྲུན་དང་ PDF">{{ $lang === 'dz' ? 'དཔར་སྐྲུན་དང་ PDF' : 'PRINT EDITION • PDF' }}</div>
            <h3 class="font-display" style="font-size:1.3rem;margin:0.35rem 0;color:#FFFFFF;" data-en="{{ $sideEpaper->title }}" data-dz="{{ $sideEpaper->dzongkha_title ?: $sideEpaper->title }}">{{ $lang === 'dz' && !empty($sideEpaper->dzongkha_title) ? $sideEpaper->dzongkha_title : $sideEpaper->title }}</h3>
            <p style="font-size:0.82rem;color:rgba(255,255,255,0.8);margin:0 0 0.85rem;"
               data-en="{{ $sideEpaper->pages_count }} pages • {{ $sideEpaper->language_label }}"
               data-dz="ཤོག་ལེབ་ {{ $sideEpaper->pages_count }} • རྫོང་ཁ་དང་ཨིང་སྐད།">
                {{ $lang === 'dz' ? ('ཤོག་ལེབ་ ' . $sideEpaper->pages_count . ' • རྫོང་ཁ་དང་ཨིང་སྐད།') : ($sideEpaper->pages_count . ' pages • ' . $sideEpaper->language_label) }}
            </p>
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                @if($sideUnlocked)
                    <a href="{{ route('epaper.read', $sideEpaper->id) }}" class="druk-btn-gold" data-en="Read PDF" data-dz="ལྷག་ནི།">{{ $lang === 'dz' ? 'ལྷག་ནི།' : 'Read PDF' }}</a>
                    <a href="{{ route('epaper.download', $sideEpaper->id) }}" class="druk-cta-outline" style="font-size:0.75rem;padding:0.45rem 0.75rem;" data-en="Download ↓" data-dz="ཕབ་ལེན། ↓">{{ $lang === 'dz' ? 'ཕབ་ལེན། ↓' : 'Download ↓' }}</a>
                @else
                    <a href="{{ route('epaper.subscribe', ['edition' => $sideEpaper->id]) }}" class="druk-btn-gold" data-en="🔒 Subscribe to Read PDF" data-dz="🔒 ལྷག་དོན་མངགས་ཉོ་འབད།">{{ $lang === 'dz' ? '🔒 ལྷག་དོན་མངགས་ཉོ་འབད།' : '🔒 Subscribe to Read PDF' }}</a>
                @endif
                <a href="{{ route('home') }}#epaper" class="druk-cta-outline" style="font-size:0.75rem;padding:0.45rem 0.75rem;" data-en="All Editions" data-dz="ཚགས་པར་ཆ་ཚང་།">{{ $lang === 'dz' ? 'ཚགས་པར་ཆ་ཚང་།' : 'All Editions' }}</a>
            </div>
        </div>
    @endif
</aside>
@endif
