@extends('admin.master')

@section('css_content')
<link href="https://fonts.googleapis.com/css2?family=Jomolhari&family=Noto+Serif+Tibetan:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    .druk-dz-input { font-family: 'Jomolhari', 'Noto Serif Tibetan', serif; font-size: 1.02rem; line-height: 1.75; }
    .druk-section-row { display:flex; align-items:center; justify-content:space-between; gap:0.75rem; padding:0.6rem 0.75rem; border:1px solid #E4D8BE; border-radius:0.4rem; background:#FFFDF6; margin-bottom:0.5rem; }
</style>
@endsection

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <div class="druk-glass-maroon p-4 mb-2">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <span class="badge badge-warning mb-1">100% DYNAMIC HOMEPAGE CRUD</span>
                        <h1 class="m-0" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.75rem;color:#FFFFFF;">
                            Homepage &amp; Navigation Builder
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.82);font-size:0.86rem;">
                            Control every homepage section order, visibility, pinned lead article, item counts, navigation chrome, archive chips, markets, weather, and bilingual headings.
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-warning font-weight-bold">
                            <i class="fas fa-external-link-alt mr-1"></i> Preview Live Homepage
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('admin.newsroom.homepage.update') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- 1. Section Visibility & Display Order --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-sort mr-2"></i>Section Visibility &amp; Display Order</h3>
                            </div>
                            <div class="card-body">
                                <p class="small text-muted">Toggle any band on/off and set its numeric display position (lowest number appears first).</p>
                                @php
                                    $sectionMeta = [
                                        'hero_command' => ['enable_hero_command', '1. Hero Lead, Sub-Tiles, News Wire & Latest/Markets'],
                                        'advertisers'  => ['enable_visual_stories', '2. Landscape Advertisers Carousel'],
                                        'today_news'   => ['enable_today_news', '3. Today’s News Grid & Category Filter Pills'],
                                        'desks'        => ['enable_desks_showcase', '4. Multi-Desk Category Spreads (2x2 / 2x3 Grid)'],
                                        'opinion_poll' => ['enable_opinion_poll', '5. Opinion Message, Reader Poll & Valley Weather'],
                                        'video_cinema' => ['enable_live_video', '6. Dark Live Video & 4-Video Showcase'],
                                        'epaper'       => ['enable_epaper_section', '7. e-Paper PDF Editions Showcase'],
                                        'archive'      => ['enable_archive_section', '8. Explore Archive Search & Edition Chips'],
                                    ];
                                    $orderRanks = array_flip($sectionOrder);
                                @endphp
                                @foreach($sectionMeta as $sKey => [$flagKey, $sTitle])
                                    <div class="druk-section-row">
                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" id="hp_{{ $flagKey }}" name="{{ $flagKey }}" value="1"
                                                   {{ (($settingsMap[$flagKey] ?? ($sKey === 'opinion_poll' ? '0' : '1')) === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_{{ $flagKey }}">{{ $sTitle }}</label>
                                        </div>
                                        <div style="width:82px;flex-shrink:0;">
                                            <input type="number" min="1" max="20" class="form-control form-control-sm text-center"
                                                   name="section_order[{{ $sKey }}]"
                                                   value="{{ ($orderRanks[$sKey] ?? 0) + 1 }}"
                                                   title="Display order">
                                        </div>
                                    </div>
                                @endforeach

                                <hr>
                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_breaking" name="enable_breaking_ticker" value="1" {{ (($settingsMap['enable_breaking_ticker'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_breaking">Breaking News Ticker Bar</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_markets" name="enable_markets_box" value="1" {{ (($settingsMap['enable_markets_box'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_markets">Markets &amp; Currency Rates Box</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_polls" name="enable_reader_polls" value="1" {{ (($settingsMap['enable_reader_polls'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_polls">Reader Poll Box</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_weather" name="enable_valley_weather" value="1" {{ (($settingsMap['enable_valley_weather'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_weather">Valley Weather Card</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_edition_pills" name="enable_edition_pills" value="1" {{ (($settingsMap['enable_edition_pills'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_edition_pills">5-Edition Date Filter Pills</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_rate_auto" name="rate_auto_sync" value="1" {{ (($settingsMap['rate_auto_sync'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_rate_auto">Auto Live Currency FX Rates</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_footer_fb" name="enable_footer_facebook" value="1" {{ (($settingsMap['enable_footer_facebook'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_footer_fb">Footer Facebook Feed Card</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="hp_newsletter" name="enable_newsletter" value="1" {{ (($settingsMap['enable_newsletter'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_newsletter">Newsletter Signup Box</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Hero Lead Pin, Navigation Chrome & Item Limits --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-thumbtack mr-2"></i>Hero Selection, Menu Chrome &amp; Item Limits</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="home_pinned_hero_id">Pin Specific Lead Hero Story (or keep Automatic Latest)</label>
                                    <select id="home_pinned_hero_id" name="home_pinned_hero_id" class="form-control">
                                        <option value="">-- Automatic (Latest Special / National Article) --</option>
                                        @foreach($activeArticles as $artOpt)
                                            <option value="{{ $artOpt->id }}" {{ (string) ($settingsMap['home_pinned_hero_id'] ?? '') === (string) $artOpt->id ? 'selected' : '' }}>
                                                [{{ $artOpt->date }}] {{ \Illuminate\Support\Str::limit($artOpt->title, 75) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-4 form-group">
                                        <label>Sub-Tiles</label>
                                        <input type="number" min="2" max="8" name="home_subtiles_count" class="form-control" value="{{ $settingsMap['home_subtiles_count'] ?? '4' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Wire Stories</label>
                                        <input type="number" min="3" max="14" name="home_wire_count" class="form-control" value="{{ $settingsMap['home_wire_count'] ?? '6' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Updates List</label>
                                        <input type="number" min="2" max="10" name="home_updates_count" class="form-control" value="{{ $settingsMap['home_updates_count'] ?? '3' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Most Read</label>
                                        <input type="number" min="3" max="10" name="home_popular_count" class="form-control" value="{{ $settingsMap['home_popular_count'] ?? '5' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Today's News Grid</label>
                                        <input type="number" min="4" max="30" name="home_today_count" class="form-control" value="{{ $settingsMap['home_today_count'] ?? '15' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Dated Editions Shown</label>
                                        <input type="number" min="1" max="10" name="home_edition_dates_count" class="form-control" value="{{ $settingsMap['home_edition_dates_count'] ?? '5' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Max Stories / Edition</label>
                                        <input type="number" min="4" max="25" name="home_per_edition_count" class="form-control" value="{{ $settingsMap['home_per_edition_count'] ?? '12' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Per Desk Stories</label>
                                        <input type="number" min="2" max="8" name="home_desk_items_count" class="form-control" value="{{ $settingsMap['home_desk_items_count'] ?? '5' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Video Cards</label>
                                        <input type="number" min="2" max="8" name="home_video_grid_count" class="form-control" value="{{ $settingsMap['home_video_grid_count'] ?? '4' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>e-Paper Cards</label>
                                        <input type="number" min="1" max="10" name="home_epaper_count" class="form-control" value="{{ $settingsMap['home_epaper_count'] ?? '4' }}">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Top Menu Cats</label>
                                        <input type="number" min="4" max="16" name="nav_category_limit" class="form-control" value="{{ $settingsMap['nav_category_limit'] ?? '10' }}">
                                    </div>
                                </div>

                                <hr>
                                <label class="d-block font-weight-bold mb-2">Top Navigation Bar Links</label>
                                <div class="d-flex flex-wrap" style="gap:0.75rem 1.25rem;">
                                    @foreach(['nav_show_aboutus' => 'About Us Link', 'nav_show_gallery' => 'Gallery Link', 'nav_show_archive' => 'Archive Link', 'nav_show_contact' => 'Contact Link', 'nav_show_live' => 'LIVE Pill', 'nav_show_epaper' => 'e-Paper Button'] as $nKey => $nLabel)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="hp_{{ $nKey }}" name="{{ $nKey }}" value="1" {{ (($settingsMap[$nKey] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="hp_{{ $nKey }}">{{ $nLabel }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Today's News Tabs & Dynamic Desk Mapping --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-th-large mr-2"></i>Today’s News Pills &amp; Category Desks (1–6)</h3>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="today_filter_slugs_submitted" value="1">
                                @php
                                    $selectedTodaySlugs = array_filter(array_map('trim', explode(',', $settingsMap['home_today_filter_slugs'] ?? 'special-news,national-news,world-news,english-news')));
                                @endphp
                                <label class="font-weight-bold d-block">Today’s News Interactive Filter Pills</label>
                                <div class="d-flex flex-wrap mb-3" style="gap:0.5rem 1rem;">
                                    @foreach($categoriesList as $catOpt)
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="tcat_{{ $catOpt->id }}" name="today_filter_slugs[]" value="{{ $catOpt->slug }}"
                                                   {{ in_array($catOpt->slug, $selectedTodaySlugs, true) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="tcat_{{ $catOpt->id }}">{{ $catOpt->name }}</label>
                                        </div>
                                    @endforeach
                                </div>

                                <hr>
                                @php
                                    $deskSlots = [
                                        'home_desk_1_cat' => ['Desk 1 (Row 1 Left)', 'Special News', false],
                                        'home_desk_2_cat' => ['Desk 2 (Row 1 Right)', 'National News', false],
                                        'home_desk_3_cat' => ['Desk 3 (Row 2 Left)', 'World News', false],
                                        'home_desk_4_cat' => ['Desk 4 (Row 2 Right)', 'News in English', false],
                                        'home_desk_5_cat' => ['Desk 5 (Optional Row 3 Left)', '', true],
                                        'home_desk_6_cat' => ['Desk 6 (Optional Row 3 Right)', '', true],
                                    ];
                                @endphp
                                <div class="row">
                                    @foreach($deskSlots as $dKey => [$dTitle, $dDef, $optional])
                                        <div class="col-md-6 form-group">
                                            <label>{{ $dTitle }}</label>
                                            <select name="{{ $dKey }}" class="form-control">
                                                @if($optional)
                                                    <option value="">-- Hidden / None --</option>
                                                @endif
                                                @foreach($categoriesList as $catOpt)
                                                    <option value="{{ $catOpt->name }}" {{ ($settingsMap[$dKey] ?? $dDef) === $catOpt->name ? 'selected' : '' }}>
                                                        {{ $catOpt->name }} @if($catOpt->dzongkha_name) ({{ $catOpt->dzongkha_name }}) @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Archive Controls, Markets Labels & Masthead Badge --}}
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-archive mr-2"></i>Archive Filters, Masthead Date &amp; Markets Labels</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Archive Quick Edition Dates (YYYY-MM-DD CSV or "auto")</label>
                                        <input type="text" name="archive_quick_dates" class="form-control" value="{{ $settingsMap['archive_quick_dates'] ?? 'auto' }}" placeholder="auto">
                                        <small class="text-muted">Use <code>auto</code> to pull your latest published dates automatically.</small>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Custom Masthead Date (leave blank for Today)</label>
                                        <input type="text" name="masthead_date_override" class="form-control" value="{{ $settingsMap['masthead_date_override'] ?? '' }}" placeholder="e.g. Sunday, 06 December 2026">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Archive Months (CSV)</label>
                                        <input type="text" name="archive_months" class="form-control" value="{{ $settingsMap['archive_months'] ?? 'December,November,October' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Archive Years (CSV)</label>
                                        <input type="text" name="archive_years" class="form-control" value="{{ $settingsMap['archive_years'] ?? '2026,2025' }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>USD Row Label</label>
                                        <input type="text" name="rate_usd_label" class="form-control" value="{{ $settingsMap['rate_usd_label'] ?? '1 USD ⇄ BTN' }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>INR Row Label</label>
                                        <input type="text" name="rate_inr_label" class="form-control" value="{{ $settingsMap['rate_inr_label'] ?? '1 INR ⇄ BTN (Pegged)' }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>EUR Row Label</label>
                                        <input type="text" name="rate_eur_label" class="form-control" value="{{ $settingsMap['rate_eur_label'] ?? '1 EUR ⇄ BTN' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Masthead Language Badge (English)</label>
                                        <input type="text" name="masthead_lang_badge_en" class="form-control" value="{{ $settingsMap['masthead_lang_badge_en'] ?? 'Dzongkha & English' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Masthead Language Badge (Dzongkha)</label>
                                        <input type="text" name="masthead_lang_badge_dz" class="form-control druk-dz-input" value="{{ $settingsMap['masthead_lang_badge_dz'] ?? 'རྫོང་ཁ་དང་ཨིང་སྐད།' }}">
                                    </div>
                                    <div class="col-12"><hr class="my-2"><strong class="small text-uppercase" style="color:#7A1C1C;">Footer Column 4 — Facebook Feed &amp; Newsletter</strong></div>
                                    <div class="col-md-6 form-group">
                                        <label>Footer Right Column Mode</label>
                                        <select name="footer_col4_mode" class="form-control">
                                            <option value="facebook" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'facebook' ? 'selected' : '' }}>Facebook Feed Card Only (Recommended)</option>
                                            <option value="both" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'both' ? 'selected' : '' }}>Facebook Feed + Morning Newsletter</option>
                                            <option value="newsletter" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'newsletter' ? 'selected' : '' }}>Morning Newsletter Only</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Feed Posts Count (2–5)</label>
                                        <input type="number" min="2" max="5" name="footer_fb_posts_count" class="form-control" value="{{ $settingsMap['footer_fb_posts_count'] ?? '3' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Feed Page Name</label>
                                        <input type="text" name="footer_fb_page_name" class="form-control" value="{{ $settingsMap['footer_fb_page_name'] ?? 'Gyalchi Sarshog Weekly' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Handle</label>
                                        <input type="text" name="footer_fb_handle" class="form-control" value="{{ $settingsMap['footer_fb_handle'] ?? '@gyalchisarshog' }}">
                                    </div>
                                    <div class="col-md-8 form-group">
                                        <label>Official Facebook Page URL</label>
                                        <input type="url" name="footer_fb_page_url" class="form-control" value="{{ $settingsMap['footer_fb_page_url'] ?? 'https://www.facebook.com/gyalchisarshog' }}" placeholder="https://www.facebook.com/yourpage">
                                    </div>
                                    <div class="col-md-4 form-group d-flex align-items-end">
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="hp_fb_embed" name="footer_fb_embed_enabled" value="1" {{ (($settingsMap['footer_fb_embed_enabled'] ?? '0') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="hp_fb_embed">Embed Live FB Plugin Iframe</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Heading (English)</label>
                                        <input type="text" name="footer_fb_title_en" class="form-control" value="{{ $settingsMap['footer_fb_title_en'] ?? 'Follow Us on Facebook' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Heading (Dzongkha)</label>
                                        <input type="text" name="footer_fb_title_dz" class="form-control druk-dz-input" value="{{ $settingsMap['footer_fb_title_dz'] ?? 'ཕེསི་བུག་ཐད་སྟོན།' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 5. All Homepage Bilingual Section Kickers & Headings --}}
                    <div class="col-12 mb-4">
                        <div class="card druk-glass-card">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-language mr-2"></i>Complete Bilingual Headings &amp; Footer Text (English &amp; Dzongkha)</h3>
                            </div>
                            <div class="card-body">
                                @php
                                    $labelPairs = [
                                        ['label_breaking_en', 'label_breaking_dz', 'Breaking Ticker Badge', 'BREAKING', 'གསར་འགྱུར་གལ་ཆེན།'],
                                        ['label_hero_read_en', 'label_hero_read_dz', 'Hero Lead Read Button', 'Read the story', 'གསར་འགྱུར་ཆ་ཚང་ལྷག'],
                                        ['label_wire_en', 'label_wire_dz', 'News Wire Heading', 'THE LATEST NEWS WIRE', 'གསར་ཤོས་ཐད་སྟོན་གནས་ཚུལ།'],
                                        ['label_updates_en', 'label_updates_dz', 'Right Updates Sidebar Heading', 'LATEST UPDATES', 'གསར་ཤོས་གནས་ཚུལ།'],
                                        ['label_markets_en', 'label_markets_dz', 'Markets Box Heading', 'MARKETS & RATES', 'དངུལ་ཀྲམ་ཚད་གཞི།'],
                                        ['label_advertisers_kicker_en', 'label_advertisers_kicker_dz', 'Advertisers Kicker', 'ADVERTISERS • SWIPE', 'ཚོང་བསྒྲགས། • གཡོ་སྟོན།'],
                                        ['label_advertisers_title_en', 'label_advertisers_title_dz', 'Advertisers Title', 'Advertise', 'ཚོང་བསྒྲགས།'],
                                        ['label_today_kicker_en', 'label_today_kicker_dz', 'Today’s News Kicker', 'EVERYDAY POST', 'ཉིན་ལྟར་གནས་ཚུལ།'],
                                        ['label_today_title_en', 'label_today_title_dz', 'Today’s News Title', 'Today’s News', 'དེ་རིང་གི་གནས་ཚུལ།'],
                                        ['label_all_stories_en', 'label_all_stories_dz', 'All Stories Link', 'All stories →', 'གསར་འགྱུར་ཆ་ཚང་། →'],
                                        ['label_all_editions_en', 'label_all_editions_dz', 'All Editions Filter Pill', 'All 5 Editions', 'པར་སྐྲུན་ཚང་མ།'],
                                        ['label_all_categories_en', 'label_all_categories_dz', 'All Desks Filter Pill', 'All Desks', 'སྡེ་ཚན་ཚང་མ།'],
                                        ['label_weather_title_en', 'label_weather_title_dz', 'Valley Weather Title', 'Weather today across the valleys', 'དེ་རིང་འབྲུག་ལུང་གཤོང་གི་གནམ་གཤིས།'],
                                        ['label_video_kicker_en', 'label_video_kicker_dz', 'Video Section Kicker', 'LIVE • VIDEO', 'ཐད་སྟོན་གློག་བརྙན།'],
                                        ['label_video_title_en', 'label_video_title_dz', 'Video Section Title', 'Watch Bhutan, as the day unfolds', 'འབྲུག་གི་གནས་སྟངས་ཐད་སྟོན་གཟིགས།'],
                                        ['label_video_badge_en', 'label_video_badge_dz', 'Featured Videos Badge', 'FEATURED VIDEOS', 'བརྙན་འཕྲིན་བཞི།'],
                                        ['label_epaper_kicker_en', 'label_epaper_kicker_dz', 'e-Paper Kicker', 'PDF PUBLICATIONS', 'པི་ཌི་ཨེཕ་པར་སྐྲུན།'],
                                        ['label_epaper_title_en', 'label_epaper_title_dz', 'e-Paper Title', 'e-Paper', 'གློག་རིག་ཚགས་པར།'],
                                        ['label_archive_kicker_en', 'label_archive_kicker_dz', 'Archive Kicker', 'PAST EDITIONS', 'ཚགས་པར་མཛོད་ཁང་།'],
                                        ['label_archive_title_en', 'label_archive_title_dz', 'Archive Title', 'Explore Archive', 'མཛོད་ཁང་འཚོལ་ཞིབ།'],
                                        ['label_archive_btn_en', 'label_archive_btn_dz', 'Archive Search Button', 'Search Archive', 'མཛོད་ཁང་འཚོལ་ཞིབ།'],
                                        ['footer_newsletter_title_en', 'footer_newsletter_title_dz', 'Footer Newsletter Heading', 'Morning Newsletter', 'དྲོ་པའི་གསར་འཕྲིན།'],
                                    ];
                                @endphp
                                <div class="row">
                                    @foreach($labelPairs as [$enK, $dzK, $lbl, $defEn, $defDz])
                                        <div class="col-md-6 form-group">
                                            <label>{{ $lbl }} (English / Dzongkha)</label>
                                            <div class="input-group">
                                                <input type="text" name="{{ $enK }}" class="form-control" value="{{ $settingsMap[$enK] ?? $defEn }}" placeholder="English">
                                                <input type="text" name="{{ $dzK }}" class="form-control druk-dz-input" value="{{ $settingsMap[$dzK] ?? $defDz }}" placeholder="རྫོང་ཁ།">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="row mt-2">
                                    <div class="col-md-6 form-group">
                                        <label>Footer Newspaper Description (Dzongkha)</label>
                                        <textarea name="footer_desc_dz" rows="2" class="form-control druk-dz-input">{{ $settingsMap['footer_desc_dz'] ?? 'འབྲུག་རྒྱལ་ཁབ་ཀྱི་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་ལས་ དྲང་བདེན་དང་ལམ་སྲོལ་ གསལ་ཏོག་ཏོ་སྦེ་གནས་ཚུལ་སྤེལ་མི་ སྐད་གཉིས་ཚགས་པར།' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Footer Newsletter Summary (English &amp; Dzongkha)</label>
                                        <input type="text" name="footer_newsletter_desc_en" class="form-control mb-2" value="{{ $settingsMap['footer_newsletter_desc_en'] ?? 'A short bilingual briefing, every weekday morning from Thimphu.' }}">
                                        <input type="text" name="footer_newsletter_desc_dz" class="form-control druk-dz-input" value="{{ $settingsMap['footer_newsletter_desc_dz'] ?? 'ཐིམ་ཕུག་ལས་ བདུན་ཕྲག་ཨ་རྟག་ར་ དྲོ་པ་སྐད་གཉིས་གནས་ཚུལ་མདོར་བསྡུས།' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right pb-4">
                    <button type="submit" class="btn btn-druk px-4 py-2 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Save Complete Homepage &amp; Chrome Settings
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
