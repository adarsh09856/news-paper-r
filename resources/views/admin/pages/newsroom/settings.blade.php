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
            <form action="{{ route('admin.newsroom.settings.update') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Masthead Identity &amp; Banner</h3></div>
                            <div class="card-body">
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
                                    <div class="col-md-4 form-group mb-0">
                                        <label>USD / BTN</label>
                                        <input type="text" name="rate_usd" class="form-control" value="{{ $settingsMap['rate_usd'] ?? 'Nu. 84.40' }}">
                                    </div>
                                    <div class="col-md-4 form-group mb-0">
                                        <label>INR / BTN</label>
                                        <input type="text" name="rate_inr" class="form-control" value="{{ $settingsMap['rate_inr'] ?? 'Nu. 1.00 (Pegged)' }}">
                                    </div>
                                    <div class="col-md-4 form-group mb-0">
                                        <label>EUR / BTN</label>
                                        <input type="text" name="rate_eur" class="form-control" value="{{ $settingsMap['rate_eur'] ?? 'Nu. 89.20' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Editor’s Message Section</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <label>Editor Name</label>
                                        <input type="text" name="editor_name" class="form-control" value="{{ $settingsMap['editor_name'] ?? 'Dorji Wangchuk' }}">
                                    </div>
                                    <div class="col-md-5 form-group">
                                        <label>Role Title</label>
                                        <input type="text" name="editor_role" class="form-control" value="{{ $settingsMap['editor_role'] ?? 'Editor-in-Chief' }}">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label>Monogram</label>
                                        <input type="text" name="editor_initial" maxlength="2" class="form-control" value="{{ $settingsMap['editor_initial'] ?? 'D' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Editorial Heading</label>
                                    <input type="text" name="editor_title" class="form-control" value="{{ $settingsMap['editor_title'] ?? 'A paper that listens first' }}">
                                </div>
                                <div class="form-group">
                                    <label>Highlighted Quote</label>
                                    <textarea name="editor_quote" rows="2" class="form-control">{{ $settingsMap['editor_quote'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group mb-0">
                                    <label>Body Promise</label>
                                    <textarea name="editor_body" rows="2" class="form-control">{{ $settingsMap['editor_body'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Bhutan Sponsor Placements</h3></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5 form-group">
                                        <label>Top Callout Kicker</label>
                                        <input type="text" name="top_sponsor_kicker" class="form-control" value="{{ $settingsMap['top_sponsor_kicker'] ?? '' }}">
                                    </div>
                                    <div class="col-md-7 form-group">
                                        <label>Top Callout Headline</label>
                                        <input type="text" name="top_sponsor_title" class="form-control" value="{{ $settingsMap['top_sponsor_title'] ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Top Callout Subtitle</label>
                                    <input type="text" name="top_sponsor_subtitle" class="form-control" value="{{ $settingsMap['top_sponsor_subtitle'] ?? '' }}">
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Bottom Navy Sponsor Title</label>
                                        <input type="text" name="bottom_sponsor_1_title" class="form-control" value="{{ $settingsMap['bottom_sponsor_1_title'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Bottom Navy Sponsor Copy</label>
                                        <input type="text" name="bottom_sponsor_1_desc" class="form-control" value="{{ $settingsMap['bottom_sponsor_1_desc'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Bottom Sand Sponsor Title</label>
                                        <input type="text" name="bottom_sponsor_2_title" class="form-control" value="{{ $settingsMap['bottom_sponsor_2_title'] ?? '' }}">
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Bottom Sand Sponsor Copy</label>
                                        <input type="text" name="bottom_sponsor_2_desc" class="form-control" value="{{ $settingsMap['bottom_sponsor_2_desc'] ?? '' }}">
                                    </div>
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
        </div>
    </section>
</div>
@endsection
