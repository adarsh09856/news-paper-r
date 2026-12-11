@php
    $lang = session('druk_locale', 'dz');
    $useImageBanner = newsroomFeature('masthead_use_image_banner', true);
    $bannerImage = newsroomSetting('masthead_banner_image', 'public/uploads/images/gyalchi/gyalchi-header-banner.jpg');
    $mastheadDz = newsroomSetting('masthead_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག།');
    $mastheadEn = newsroomSetting('masthead_en', 'GYALCHI SARSHOG');
    $taglineEn = newsroomSetting('tagline_en', 'Truth • Culture • Gross National Happiness');
    $taglineDz = newsroomSetting('tagline_dz', 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།');
    $mastheadLocation = newsroomSetting('masthead_location', 'THIMPHU • BHUTAN');
    $editionVolume = newsroomSetting('edition_volume', 'ལོ་ངོ་ ༡༦ པའི་ཐོན་རིམ་ ༤༧ པ། • Vol. 16, Issue 47');
    $sunriseTime = newsroomSetting('sunrise_time', 'Sunrise 6:42 AM');
    $weatherThimphu = newsroomSetting('weather_thimphu', '8°C');
    $weatherCondition = newsroomSetting('weather_condition', 'Clear morning');
    $dateOverride = trim((string) newsroomSetting('masthead_date_override', ''));
    $mastheadDate = $dateOverride !== '' ? $dateOverride : \Carbon\Carbon::now()->format('l, d F Y');
    $langBadgeEn = newsroomSetting('masthead_lang_badge_en', 'Dzongkha & English');
    $langBadgeDz = newsroomSetting('masthead_lang_badge_dz', 'རྫོང་ཁ་དང་ཨིང་སྐད།');
@endphp
<header class="druk-masthead">
    @if($useImageBanner && !empty($bannerImage))
        @php
            $isDefaultBanner = str_contains((string) $bannerImage, 'gyalchi-header-banner.jpg');
            $wideBannerPath = 'public/uploads/images/gyalchi/gyalchi-header-banner-wide.png';
            $wideBannerVer = file_exists(base_path($wideBannerPath)) ? filemtime(base_path($wideBannerPath)) : '2';
            $mobBannerVer = file_exists(base_path($bannerImage)) ? filemtime(base_path($bannerImage)) : '2';
        @endphp
        <div class="druk-masthead-banner">
            <a href="{{ route('home') }}" class="druk-masthead-banner-link" aria-label="{{ $mastheadEn }} — Home">
                @if($isDefaultBanner && file_exists(base_path($wideBannerPath)))
                    @php
                        $wideBannerWebp = 'public/uploads/images/gyalchi/gyalchi-header-banner-wide.webp';
                        $mobBannerWebp = 'public/uploads/images/gyalchi/gyalchi-header-banner.webp';
                    @endphp
                    <picture>
                        @if(file_exists(base_path($wideBannerWebp)))
                            <source media="(min-width: 900px)" srcset="{{ asset($wideBannerWebp) }}?v={{ filemtime(base_path($wideBannerWebp)) }}" type="image/webp">
                        @endif
                        <source media="(min-width: 900px)" srcset="{{ asset($wideBannerPath) }}?v={{ $wideBannerVer }}">
                        @if(file_exists(base_path($mobBannerWebp)))
                            <source srcset="{{ asset($mobBannerWebp) }}?v={{ filemtime(base_path($mobBannerWebp)) }}" type="image/webp">
                        @endif
                        <img src="{{ asset($bannerImage) }}?v={{ $mobBannerVer }}"
                             alt="{{ $mastheadEn }} • {{ $mastheadDz }}"
                             class="druk-masthead-banner-img"
                             fetchpriority="high"
                             width="2558"
                             height="276">
                    </picture>
                @else
                    <img src="{{ asset($bannerImage) }}"
                         alt="{{ $mastheadEn }} • {{ $mastheadDz }}"
                         class="druk-masthead-banner-img"
                         fetchpriority="high"
                         width="1240"
                         height="145">
                @endif
            </a>
        </div>
    @else
        <div class="druk-container druk-masthead-inner">
            <div class="druk-masthead-side-left">
                <span style="font-weight:800;color:var(--maroon);">{{ $mastheadLocation }}</span>
                <span>{{ $mastheadDate }}</span>
                <span>{{ $editionVolume }}</span>
            </div>

            <div class="druk-masthead-center">
                <div class="druk-masthead-est">
                    <span class="rule" aria-hidden="true"></span>
                    <span>EST. • {{ $mastheadLocation }}</span>
                    <span class="rule" aria-hidden="true"></span>
                </div>

                <a href="{{ route('home') }}" style="display:inline-block;">
                    <p class="druk-masthead-dz" data-no-translate>{{ $mastheadDz }}</p>
                    <h1 class="druk-masthead-en">{{ $mastheadEn }}</h1>
                </a>

                <p class="druk-masthead-tagline">
                    {{ $taglineEn }}
                    <span style="color:var(--gold);margin-inline:0.3rem;">•</span>
                    <span class="font-dz" data-no-translate>{{ $taglineDz }}</span>
                </p>
            </div>

            <div class="druk-masthead-side-right">
                <span style="font-weight:800;color:var(--maroon);">☀ {{ $weatherThimphu }} • {{ $weatherCondition }}</span>
                <span>{{ $sunriseTime }}</span>
                <span data-en="{{ $langBadgeEn }}" data-dz="{{ $langBadgeDz }}">{{ $lang === 'dz' ? $langBadgeDz : $langBadgeEn }}</span>
            </div>
        </div>
    @endif
</header>
