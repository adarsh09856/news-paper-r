@php
    $mastheadDz = newsroomSetting('masthead_dz', 'འབྲུག་གི་གནས་ཚུལ།');
    $mastheadEn = newsroomSetting('masthead_en', 'DRUK GI KHABAR');
    $taglineEn = newsroomSetting('tagline_en', 'Truth • Culture • Gross National Happiness');
    $taglineDz = newsroomSetting('tagline_dz', 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།');
    $mastheadLocation = newsroomSetting('masthead_location', 'THIMPHU • BHUTAN');
    $editionVolume = newsroomSetting('edition_volume', 'Vol. 12 • Issue 214');
    $sunriseTime = newsroomSetting('sunrise_time', 'Sunrise 6:42 AM');
    $weatherThimphu = newsroomSetting('weather_thimphu', '8°C');
    $weatherCondition = newsroomSetting('weather_condition', 'Clear morning');
@endphp
<header class="druk-masthead">
    <div class="pattern" aria-hidden="true"></div>
    <div class="druk-container druk-masthead-inner">
        <div class="druk-masthead-side-left">
            <span style="font-weight:800;color:var(--maroon);">{{ $mastheadLocation }}</span>
            <span>{{ \Carbon\Carbon::now()->format('l, d F Y') }}</span>
            <span>{{ $editionVolume }}</span>
        </div>

        <div class="druk-masthead-center">
            <div class="druk-masthead-est">
                <span class="rule" aria-hidden="true"></span>
                <span>EST. • {{ $mastheadLocation }}</span>
                <span class="rule" aria-hidden="true"></span>
            </div>

            <a href="{{ route('home') }}" style="display:inline-block;">
                <p class="druk-masthead-dz">{{ $mastheadDz }}</p>
                <h1 class="druk-masthead-en">{{ $mastheadEn }}</h1>
            </a>

            <p class="druk-masthead-tagline">
                {{ $taglineEn }}
                <span style="color:var(--gold);margin-inline:0.3rem;">•</span>
                <span class="font-dz">{{ $taglineDz }}</span>
            </p>
        </div>

        <div class="druk-masthead-side-right">
            <span style="font-weight:800;color:var(--maroon);">☀ {{ $weatherThimphu }} • {{ $weatherCondition }}</span>
            <span>{{ $sunriseTime }}</span>
            <span>Dzongkha &amp; English</span>
        </div>
    </div>
    <div class="pattern-thin" aria-hidden="true"></div>
</header>
