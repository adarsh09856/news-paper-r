@php
    $navCatLimit = max(4, min(16, (int) newsroomSetting('nav_category_limit', 10)));
    $navCategories = newscategories()->reject(fn($c) => in_array(strtolower(trim((string) $c->slug)), ['home', 'contact-us', 'གདོང་ཤོག།'], true));
    $latestEpaper = bhutanEpapers()->first();
    $isHome = request()->routeIs('home') || request()->routeIs('home-one') || request()->routeIs('home-two');
    $lang = session('druk_locale', 'dz');
    $showGallery = newsroomFeature('nav_show_gallery', true);
    $showArchive = newsroomFeature('nav_show_archive', true);
    $showAboutUs = newsroomFeature('nav_show_aboutus', true);
    $showContact = newsroomFeature('nav_show_contact', true);
    $showLive = newsroomFeature('nav_show_live', true);
    $showEpaperBtn = newsroomFeature('nav_show_epaper', true);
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
               @if($isHome) aria-current="page" @endif
               data-en="Home"
               data-dz="མདུན་ཤོག">
                {{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}
            </a>

            @foreach($navCategories->take($navCatLimit) as $navCat)
                @php
                    $catSlug = strtolower(trim($navCat->slug));
                    $catHref = Route::has($catSlug) ? route($catSlug, [$navCat->name]) : route('desk.category', [$catSlug]);
                    $isCurrent = request()->segment(1) === $catSlug || request()->segment(2) === $catSlug || request()->routeIs($catSlug);
                @endphp
                <a href="{{ $catHref }}"
                   class="druk-nav-link {{ $isCurrent ? 'is-active' : '' }}"
                   @if($isCurrent) aria-current="page" @endif
                   data-en="{{ $navCat->name }}"
                   data-dz="{{ $navCat->dzongkha_name ?: $navCat->name }}">
                    {{ $lang === 'dz' && $navCat->dzongkha_name ? $navCat->dzongkha_name : $navCat->name }}
                </a>
            @endforeach

            @if($showGallery)
                <a href="{{ route('photogallery') }}"
                   class="druk-nav-link {{ request()->routeIs('photogallery*') ? 'is-active' : '' }}"
                   @if(request()->routeIs('photogallery*')) aria-current="page" @endif
                   data-en="Gallery"
                   data-dz="པར་རིས།">
                    {{ $lang === 'dz' ? 'པར་རིས།' : 'Gallery' }}
                </a>
            @endif
            @if($showArchive)
                <a href="{{ route('home') }}#archive" class="druk-nav-link" data-en="Archive" data-dz="མཛོད་ཁང་།">
                    {{ $lang === 'dz' ? 'མཛོད་ཁང་།' : 'Archive' }}
                </a>
            @endif
            @if($showAboutUs)
                <a href="{{ route('aboutus') }}"
                   class="druk-nav-link {{ request()->routeIs('aboutus') ? 'is-active' : '' }}"
                   @if(request()->routeIs('aboutus')) aria-current="page" @endif
                   data-en="About Us"
                   data-dz="ང་བཅས་ཀྱི་སྐོར།">
                    {{ $lang === 'dz' ? 'ང་བཅས་ཀྱི་སྐོར།' : 'About Us' }}
                </a>
            @endif
            @if($showContact)
                <a href="{{ route('contactus') }}"
                   class="druk-nav-link {{ request()->routeIs('contactus') ? 'is-active' : '' }}"
                   @if(request()->routeIs('contactus')) aria-current="page" @endif
                   data-en="Contact"
                   data-dz="འབྲེལ་བ།">
                    {{ $lang === 'dz' ? 'འབྲེལ་བ།' : 'Contact' }}
                </a>
            @endif
            @foreach(customPages()->where('show_in_menu', true) as $cPage)
                <a href="{{ route('custom.page', $cPage->slug) }}"
                   class="druk-nav-link {{ request()->is('page/' . $cPage->slug) ? 'is-active' : '' }}"
                   data-en="{{ $cPage->title }}"
                   data-dz="{{ $cPage->dzongkha_title ?: $cPage->title }}">
                    {{ ($lang === 'dz' && !empty($cPage->dzongkha_title)) ? $cPage->dzongkha_title : $cPage->title }}
                </a>
            @endforeach
        </div>

        <div class="druk-nav-right">
            @if($showLive)
                <span class="druk-live-pill">
                    <span class="druk-dot-red live-dot" aria-hidden="true"></span>
                    <span data-en="LIVE" data-dz="ཐད་སྟོན།">{{ $lang === 'dz' ? 'ཐད་སྟོན།' : 'LIVE' }}</span>
                </span>
            @endif

            @if($showEpaperBtn)
                @if($latestEpaper && hasActiveEpaperAccess($latestEpaper))
                    <a href="{{ route('epaper.read', $latestEpaper->id) }}"
                       class="druk-btn-white"
                       data-en="e-Paper"
                       data-dz="གློག་རིག་ཚགས་པར།">
                        {{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར།' : 'e-Paper' }}
                    </a>
                @elseif($latestEpaper)
                    <button type="button"
                            class="druk-btn-white"
                            data-open-dialog="druk-epaper-gate-dialog"
                            data-gate-title="{{ $latestEpaper->title }}"
                            data-gate-edition="{{ $latestEpaper->id }}"
                            data-en="🔒 e-Paper"
                            data-dz="🔒 གློག་རིག་ཚགས་པར།">
                        {{ $lang === 'dz' ? '🔒 གློག་རིག་ཚགས་པར།' : '🔒 e-Paper' }}
                    </button>
                @else
                    <a href="{{ route('epaper.subscribe') }}" class="druk-btn-white" data-en="e-Paper" data-dz="གློག་རིག་ཚགས་པར།">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར།' : 'e-Paper' }}</a>
                @endif
            @endif
        </div>
    </div>

    <div id="druk-mobile-drawer" popover="auto" aria-label="Mobile navigation drawer">
        <div class="druk-mobile-grid">
            <a href="{{ route('home') }}" class="druk-mobile-link" @if($isHome) aria-current="page" @endif>
                <span data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</span><span class="font-dz" style="font-size:0.78rem;opacity:0.8;">མདུན་ཤོག</span>
            </a>
            @foreach($navCategories->take($navCatLimit) as $navCat)
                @php
                    $catSlug = strtolower(trim($navCat->slug));
                    $catHref = Route::has($catSlug) ? route($catSlug, [$navCat->name]) : route('desk.category', [$catSlug]);
                @endphp
                <a href="{{ $catHref }}"
                   class="druk-mobile-link"
                   @if(request()->segment(1) === $catSlug || request()->segment(2) === $catSlug) aria-current="page" @endif>
                    <span data-en="{{ $navCat->name }}" data-dz="{{ $navCat->dzongkha_name ?: $navCat->name }}">{{ $lang === 'dz' && $navCat->dzongkha_name ? $navCat->dzongkha_name : $navCat->name }}</span>
                    @if($navCat->dzongkha_name)
                        <span class="font-dz" style="font-size:0.75rem;opacity:0.8;">{{ $navCat->dzongkha_name }}</span>
                    @endif
                </a>
            @endforeach
            @if($showGallery)
                <a href="{{ route('photogallery') }}" class="druk-mobile-link" data-en="Photo Gallery" data-dz="པར་རིས།">{{ $lang === 'dz' ? 'པར་རིས།' : 'Photo Gallery' }}</a>
            @endif
            @if($showArchive)
                <a href="{{ route('home') }}#archive" class="druk-mobile-link" data-en="Archive" data-dz="མཛོད་ཁང་།">{{ $lang === 'dz' ? 'མཛོད་ཁང་།' : 'Archive' }}</a>
            @endif
            @if($showAboutUs)
                <a href="{{ route('aboutus') }}" class="druk-mobile-link" data-en="About Us" data-dz="ང་བཅས་ཀྱི་སྐོར།">{{ $lang === 'dz' ? 'ང་བཅས་ཀྱི་སྐོར།' : 'About Us' }}</a>
            @endif
            @if($showContact)
                <a href="{{ route('contactus') }}" class="druk-mobile-link" data-en="Contact Desk" data-dz="འབྲེལ་བ།">{{ $lang === 'dz' ? 'འབྲེལ་བ།' : 'Contact Desk' }}</a>
            @endif
            @foreach(customPages()->where('show_in_menu', true) as $cPage)
                <a href="{{ route('custom.page', $cPage->slug) }}" class="druk-mobile-link" data-en="{{ $cPage->title }}" data-dz="{{ $cPage->dzongkha_title ?: $cPage->title }}">
                    {{ ($lang === 'dz' && !empty($cPage->dzongkha_title)) ? $cPage->dzongkha_title : $cPage->title }}
                </a>
            @endforeach
            <a href="{{ route('signin') }}" class="druk-mobile-link" data-en="Reader Portal" data-dz="ཀློག་མཁན་ཁང་།">{{ $lang === 'dz' ? 'ཀློག་མཁན་ཁང་།' : 'Reader Portal' }}</a>
            @if(Auth::check())
                <a href="{{ route('admin.dashboard') }}" class="druk-mobile-link" data-en="Admin Console" data-dz="བཀོད་ཁྱབ།">{{ $lang === 'dz' ? 'བཀོད་ཁྱབ།' : 'Admin Console' }}</a>
            @endif
        </div>
    </div>
</nav>
