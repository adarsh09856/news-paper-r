<!DOCTYPE html>
<html lang="{{ session('druk_locale', 'dz') }}" data-druk-lang="{{ session('druk_locale', 'dz') }}">
<head>
    @php
        $siteSettings = settings();
        $siteSeo = seooptimization();
        $siteAnalytics = googleanalytics();
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @hasSection('meta_content')
        @yield('meta_content')
    @else
        <meta name="keywords" content="{{ optional($siteSeo)->keywords ?: 'Gyalchi Sarshog, Bhutan News, Thimphu, Dzongkha' }}">
        <meta name="description" content="{{ optional($siteSeo)->meta_description ?: 'Gyalchi Sarshog — A bilingual Bhutanese newspaper reporting with care, culture and clarity.' }}">
        <meta name="author" content="{{ optional($siteSeo)->author ?: 'Gyalchi Sarshog Editorial' }}">
    @endif

    <title>@yield('title', optional($siteSettings)->title ?: 'Gyalchi Sarshog • རྒྱལ་སྤྱི་གསར་ཤོག།')</title>
    <link rel="icon" type="image/png" href="{{ asset(optional($siteSettings)->favicon ?: 'public/uploads/images/bhutan/hero-dzong.webp') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600..900;1,9..144,600&family=Inter:wght@400;500;600;700;800&family=Jomolhari&family=Noto+Serif+Tibetan:wght@400;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600..900;1,9..144,600&family=Inter:wght@400;500;600;700;800&family=Jomolhari&family=Noto+Serif+Tibetan:wght@400;600;700&display=swap" rel="stylesheet"></noscript>

    @php
        $cssFile = base_path('public/frontend/css/druk-bhutan.css');
        $cssVer = file_exists($cssFile) ? filemtime($cssFile) : '20261205b';
    @endphp
    <link rel="stylesheet" href="{{ asset('public/frontend/css/druk-bhutan.css') }}?v={{ $cssVer }}">
    @stack('styles')

    @foreach($siteAnalytics ?? [] as $gaItem)
        @if(!empty($gaItem->google_analytics))
            {!! $gaItem->google_analytics !!}
        @endif
    @endforeach
</head>
<body class="druk-body">
    @php
        $bannerNotice = trim((string) newsroomSetting('maintenance_banner', ''));
    @endphp
    @if($bannerNotice !== '')
        <div class="druk-announce-bar" role="region" aria-label="Newsroom announcement">
            <span>◆ {{ $bannerNotice }}</span>
        </div>
    @endif

    @include('frontend.layouts._topheader')
    @include('frontend.layouts._header')
    @include('frontend.layouts._menu')

    @if(newsroomFeature('enable_breaking_ticker', true))
        @include('frontend.layouts._breakingnews')
    @endif

    <div class="druk-main-wrap">
        @yield('main_content')
    </div>

    @include('frontend.layouts._footer')

    <script>
        window.DRUK_CONFIG = {
            localeUrl: @json(route('locale.switch')),
            translateUrl: @json(route('locale.translate')),
            autoTranslate: @json(newsroomFeature('enable_auto_translate', true)),
            pollVoteUrl: @json(route('poll.vote')),
            archiveUrl: @json(route('archive.search')),
            subscribeUrl: @json(route('subscribe.post')),
            notificationsUrl: @json(route('notifications.feed')),
            notificationsReadUrl: @json(route('notifications.read')),
            visitorStatsUrl: @json(route('visitors.stats')),
            visitorPingUrl: @json(route('visitors.ping'))
        };
    </script>
    @php
        $jsFile = base_path('public/frontend/js/druk-bhutan.js');
        $jsVer = file_exists($jsFile) ? filemtime($jsFile) : '20261205b';
    @endphp
    <script src="{{ asset('public/frontend/js/druk-bhutan.js') }}?v={{ $jsVer }}" defer></script>
    @stack('scripts')
</body>
</html>
