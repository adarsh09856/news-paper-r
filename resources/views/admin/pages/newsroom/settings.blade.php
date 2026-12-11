@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Masthead, Weather &amp; Editorial Controls</h1>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-druk-gold">Preview Live Homepage</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('admin.newsroom.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Masthead Identity &amp; Banner</h3></div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Header Banner Logo Image (Official Graphic)</label>
                                    @if(!empty($settingsMap['masthead_banner_image']))
                                        <div class="mb-2 p-2 border rounded bg-light text-center">
                                            <img src="{{ asset($settingsMap['masthead_banner_image']) }}" alt="Masthead Banner" style="max-height:78px;width:auto;max-width:100%;object-fit:contain;">
                                        </div>
                                    @endif
                                    <input type="file" name="masthead_banner_image" accept="image/*" class="form-control mb-2">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="masthead_use_image_banner" name="masthead_use_image_banner" value="1" {{ (($settingsMap['masthead_use_image_banner'] ?? '1') === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="masthead_use_image_banner">Use Full-Width Graphic Header Logo (replaces text masthead)</label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Dzongkha Masthead Title</label>
                                    <input type="text" name="masthead_dz" class="form-control" value="{{ $settingsMap['masthead_dz'] ?? 'འབྲུག་གི་གནས་ཚུལ།' }}">
                                </div>
                                <div class="form-group">
                                    <label>English Masthead Title</label>
                                    <input type="text" name="masthead_en" class="form-control" value="{{ $settingsMap['masthead_en'] ?? 'DRUK GI KHABAR' }}">
                                </div>
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>Location Stamp</label>
                                        <input type="text" name="masthead_location" class="form-control" value="{{ $settingsMap['masthead_location'] ?? 'THIMPHU • BHUTAN' }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Edition Volume / Issue</label>
                                        <input type="text" name="edition_volume" class="form-control" value="{{ $settingsMap['edition_volume'] ?? 'Vol. 12 • Issue 214' }}">
                                    </div>
                                    <div class="col-md-4 form-group">
                                        <label>Glance Conservation Stat</label>
                                        <input type="text" name="glance_forest_stat" class="form-control" value="{{ $settingsMap['glance_forest_stat'] ?? '60%+ Forest' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>English Tagline</label>
                                    <input type="text" name="tagline_en" class="form-control" value="{{ $settingsMap['tagline_en'] ?? 'Truth • Culture • Gross National Happiness' }}">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Dzongkha Tagline</label>
                                    <input type="text" name="tagline_dz" class="form-control" value="{{ $settingsMap['tagline_dz'] ?? 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Bhutan Valley Weather Widget</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Thimphu Temp</label>
                                        <input type="text" name="weather_thimphu" class="form-control" value="{{ $settingsMap['weather_thimphu'] ?? '8°C' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Paro Temp</label>
                                        <input type="text" name="weather_paro" class="form-control" value="{{ $settingsMap['weather_paro'] ?? '9°C' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Punakha Temp</label>
                                        <input type="text" name="weather_punakha" class="form-control" value="{{ $settingsMap['weather_punakha'] ?? '14°C' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Bumthang Temp</label>
                                        <input type="text" name="weather_bumthang" class="form-control" value="{{ $settingsMap['weather_bumthang'] ?? '5°C' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Weather Condition</label>
                                        <input type="text" name="weather_condition" class="form-control" value="{{ $settingsMap['weather_condition'] ?? 'Clear morning' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Sunrise Note</label>
                                        <input type="text" name="sunrise_time" class="form-control" value="{{ $settingsMap['sunrise_time'] ?? 'Sunrise 6:42 AM' }}">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label>USD / BTN</label>
                                        <input type="text" name="rate_usd" class="form-control" value="{{ $settingsMap['rate_usd'] ?? 'Nu. 92.84' }}">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label>INR / BTN</label>
                                        <input type="text" name="rate_inr" class="form-control" value="{{ $settingsMap['rate_inr'] ?? 'Nu. 1.00' }}">
                                    </div>
                                    <div class="col-md-4 form-group mb-2">
                                        <label>EUR / BTN</label>
                                        <input type="text" name="rate_eur" class="form-control" value="{{ $settingsMap['rate_eur'] ?? 'Nu. 100.32' }}">
                                    </div>
                                    <div class="col-12 d-flex flex-wrap align-items-center justify-content-between pt-2 border-top">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="rate_auto_sync" name="rate_auto_sync" value="1" {{ (($settingsMap['rate_auto_sync'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="rate_auto_sync">
                                                Automatic Live FX Sync (USD/EUR → BTN)
                                                @if(!empty($settingsMap['rate_last_synced_at']))
                                                    <small class="text-muted font-weight-normal ml-1">Last: {{ $settingsMap['rate_last_synced_at'] }}</small>
                                                @endif
                                            </label>
                                        </div>
                                        <button type="submit" form="sync-live-rates-form" class="btn btn-xs btn-druk-gold font-weight-bold mt-2 mt-sm-0">
                                            <i class="fas fa-sync-alt mr-1"></i> Sync Live FX Now
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Opinion Message Section (Bilingual Dzongkha &amp; English)</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>Author / Columnist Name</label>
                                        <input type="text" name="editor_name" class="form-control" value="{{ $settingsMap['editor_name'] ?? 'Dorji Wangchuk' }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Role (English)</label>
                                        <input type="text" name="editor_role" class="form-control" value="{{ $settingsMap['editor_role'] ?? 'Editor-in-Chief' }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Role (Dzongkha)</label>
                                        <input type="text" name="editor_role_dz" class="form-control" value="{{ $settingsMap['editor_role_dz'] ?? 'རྩོམ་སྒྲིག་འགོ་འཛིན།' }}">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label>Initial</label>
                                        <input type="text" name="editor_initial" maxlength="2" class="form-control" value="{{ $settingsMap['editor_initial'] ?? 'D' }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Opinion Kicker (English)</label>
                                        <input type="text" name="opinion_kicker_en" class="form-control" value="{{ $settingsMap['opinion_kicker_en'] ?? 'OPINION MESSAGE' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Opinion Kicker (Dzongkha)</label>
                                        <input type="text" name="opinion_kicker_dz" class="form-control" value="{{ $settingsMap['opinion_kicker_dz'] ?? 'བསམ་འཆར་འཕྲིན་ཡིག།' }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Heading (Dzongkha)</label>
                                        <input type="text" name="editor_title_dz" class="form-control" value="{{ $settingsMap['editor_title_dz'] ?? 'ཀློག་མཁན་གྱི་བསམ་ཚུལ་དང་ དཔྱད་བརྗོད་གལ་ཆེན།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Heading (English)</label>
                                        <input type="text" name="editor_title" class="form-control" value="{{ $settingsMap['editor_title'] ?? 'A paper that listens first' }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Quote (Dzongkha)</label>
                                        <textarea name="editor_quote_dz" rows="2" class="form-control">{{ $settingsMap['editor_quote_dz'] ?? '“གསར་འགྱུར་བཟང་པོ་ཟེར་མི་འདི་ གྲོང་གསེབ་དང་སློབ་གྲྭ་ ཚོང་ཁྲོམ་ཚུ་ལས་འགོ་བཙུགསཔ་ཨིན།”' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Quote (English)</label>
                                        <textarea name="editor_quote" rows="2" class="form-control">{{ $settingsMap['editor_quote'] ?? '' }}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Body Message (Dzongkha)</label>
                                        <textarea name="editor_body_dz" rows="2" class="form-control">{{ $settingsMap['editor_body_dz'] ?? 'ང་བཅས་ཀྱི་དམིགས་ཡུལ་དེ་ དྲང་བདེན་དང་ལམ་སྲོལ་ གསལ་ཏོག་ཏོ་སྦེ་སྤེལ་ནི་དེ་ཨིན།' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Body Message (English)</label>
                                        <textarea name="editor_body" rows="2" class="form-control">{{ $settingsMap['editor_body'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Homepage 4 Category Desks Mapping</h3></div>
                            <div class="card-body">
                                <p class="text-muted small">Choose which Admin News Category powers each of the 4 Homepage 2-Column Desk spreads dynamically.</p>
                                @php
                                    $deskDefaults = [
                                        'home_desk_1_cat' => ['Row 1 Left Desk (Special News)', 'Special News'],
                                        'home_desk_2_cat' => ['Row 1 Right Desk (National News Latest)', 'National News'],
                                        'home_desk_3_cat' => ['Row 2 Left Desk (World News)', 'World News'],
                                        'home_desk_4_cat' => ['Row 2 Right Desk (News in English)', 'News in English'],
                                    ];
                                @endphp
                                <div class="row">
                                    @foreach($deskDefaults as $dKey => [$dLabel, $dDef])
                                        <div class="col-md-6 form-group">
                                            <label>{{ $dLabel }}</label>
                                            <select name="{{ $dKey }}" class="form-control">
                                                @foreach($categoriesList ?? [] as $catOpt)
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

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Article &amp; Post View Controls</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Key Takeaways Heading</label>
                                        <input type="text" name="article_takeaways_label" class="form-control" value="{{ $settingsMap['article_takeaways_label'] ?? 'Key Takeaways • གནད་དོན་གཙོ་བོ།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Share Strip Heading</label>
                                        <input type="text" name="article_share_label" class="form-control" value="{{ $settingsMap['article_share_label'] ?? 'Share this dispatch' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>End-of-Article Briefing Title</label>
                                    <input type="text" name="article_newsletter_title" class="form-control" value="{{ $settingsMap['article_newsletter_title'] ?? 'Stay ahead of every Bhutanese valley.' }}">
                                </div>
                                <div class="form-group mb-0">
                                    <label>End-of-Article Briefing Copy</label>
                                    <textarea name="article_newsletter_desc" rows="2" class="form-control">{{ $settingsMap['article_newsletter_desc'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">About Page &amp; Editorial Charter</h3></div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>About Page Main Heading</label>
                                    <input type="text" name="about_headline" class="form-control" value="{{ $settingsMap['about_headline'] ?? 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།' }}">
                                </div>
                                <div class="form-group">
                                    <label>About Page Mission Paragraph</label>
                                    <textarea name="about_mission" rows="2" class="form-control">{{ $settingsMap['about_mission'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group mb-0">
                                    <label>Editorial Independence &amp; Bureaus Charter</label>
                                    <textarea name="about_bureaus_note" rows="2" class="form-control">{{ $settingsMap['about_bureaus_note'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right pb-4">
                    <button type="submit" class="btn btn-druk px-4 py-2">
                        <i class="fas fa-save mr-1"></i> Save All Newsroom Controls
                    </button>
                </div>
            </form>
            <form id="sync-live-rates-form" action="{{ route('admin.newsroom.rates.sync') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </section>
</div>
@endsection
