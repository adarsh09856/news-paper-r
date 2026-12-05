@php
    $navCategories = newscategories();
    $latestEpaper = bhutanEpapers()->first();
    $isHome = request()->routeIs('home') || request()->routeIs('home-one') || request()->routeIs('home-two');
@endphp
<nav class="druk-nav" aria-label="Main navigation">
    <div class="druk-container druk-nav-inner">
        <button type="button"
                id="druk-nav-toggle"
                class="druk-nav-toggle"
                popovertarget="druk-mobile-drawer"
                aria-label="Open navigation menu"
                aria-controls="druk-mobile-drawer">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6"/>
                <line x1="4" y1="12" x2="20" y2="12"/>
                <line x1="4" y1="18" x2="20" y2="18"/>
            </svg>
        </button>

        <div class="druk-nav-links">
            <a href="{{ route('home') }}"
               class="druk-nav-link {{ $isHome ? 'is-active' : '' }}"
               @if($isHome) aria-current="page" @endif>
                Home
            </a>

            @foreach($navCategories->take(8) as $navCat)
                @php
                    $catSlug = strtolower($navCat->slug);
                    $isCurrent = request()->segment(1) === $catSlug || request()->routeIs($catSlug);
                @endphp
                @if(Route::has($catSlug))
                    <a href="{{ route($catSlug, [$navCat->name]) }}"
                       class="druk-nav-link {{ $isCurrent ? 'is-active' : '' }}"
                       @if($isCurrent) aria-current="page" @endif
                       data-en="{{ $navCat->name }}"
                       data-dz="{{ $navCat->dzongkha_name ?: $navCat->name }}">
                        {{ session('druk_locale') === 'dz' && $navCat->dzongkha_name ? $navCat->dzongkha_name : $navCat->name }}
                    </a>
                @endif
            @endforeach

            <a href="{{ route('photogallery') }}"
               class="druk-nav-link {{ request()->routeIs('photogallery*') ? 'is-active' : '' }}"
               @if(request()->routeIs('photogallery*')) aria-current="page" @endif>
                Gallery
            </a>
            <a href="{{ route('home') }}#archive" class="druk-nav-link">Archive</a>
            <a href="{{ route('contactus') }}"
               class="druk-nav-link {{ request()->routeIs('contactus') ? 'is-active' : '' }}"
               @if(request()->routeIs('contactus')) aria-current="page" @endif>
                Contact
            </a>
        </div>

        <div class="druk-nav-right">
            <span class="druk-live-pill">
                <span class="druk-dot-red live-dot" aria-hidden="true"></span>
                <span>LIVE</span>
            </span>

            @if($latestEpaper)
                <button type="button"
                        class="druk-btn-white"
                        data-open-dialog="druk-epaper-dialog"
                        data-epaper-title="{{ $latestEpaper->title }}"
                        data-epaper-dz="{{ $latestEpaper->dzongkha_title ?: 'འབྲུག་གི་གནས་ཚུལ།' }}"
                        data-epaper-meta="{{ optional($latestEpaper->edition_date)->format('d F Y') }} • {{ $latestEpaper->pages_count }} pages • {{ $latestEpaper->language_label }}"
                        data-epaper-summary="{{ $latestEpaper->summary }}"
                        data-epaper-url="{{ route('epaper.download', $latestEpaper->id) }}">
                    Today’s e-Paper
                </button>
            @else
                <a href="{{ route('home') }}#epaper" class="druk-btn-white">Today’s e-Paper</a>
            @endif
        </div>
    </div>

    <div id="druk-mobile-drawer" popover="auto" aria-label="Mobile navigation drawer">
        <div class="druk-mobile-grid">
            <a href="{{ route('home') }}" class="druk-mobile-link" @if($isHome) aria-current="page" @endif>
                <span>Home</span><span class="font-dz" style="font-size:0.78rem;opacity:0.8;">མདུན་ཤོག</span>
            </a>
            @foreach($navCategories->take(8) as $navCat)
                @php $catSlug = strtolower($navCat->slug); @endphp
                @if(Route::has($catSlug))
                    <a href="{{ route($catSlug, [$navCat->name]) }}"
                       class="druk-mobile-link"
                       @if(request()->segment(1) === $catSlug) aria-current="page" @endif>
                        <span>{{ $navCat->name }}</span>
                        @if($navCat->dzongkha_name)
                            <span class="font-dz" style="font-size:0.75rem;opacity:0.8;">{{ $navCat->dzongkha_name }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
            <a href="{{ route('photogallery') }}" class="druk-mobile-link">Photo Gallery</a>
            <a href="{{ route('home') }}#archive" class="druk-mobile-link">Archive</a>
            <a href="{{ route('contactus') }}" class="druk-mobile-link">Contact Desk</a>
            <a href="{{ route('signin') }}" class="druk-mobile-link">Reader Portal</a>
        </div>
    </div>
</nav>
