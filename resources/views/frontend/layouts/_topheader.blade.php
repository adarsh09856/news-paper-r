@php
    $lang = session('druk_locale', 'dz');
    $weatherThimphu = newsroomSetting('weather_thimphu', '8°C');
    $displayDate = \Carbon\Carbon::now()->format('l, d M Y');
@endphp
<div class="druk-topbar">
    <div class="druk-container druk-topbar-inner">
        <div class="druk-topbar-meta">
            <span class="hidden-sm">{{ $displayDate }}</span>
            <span aria-hidden="true">•</span>
            <span>☀ <span data-en="Thimphu {{ $weatherThimphu }}" data-dz="ཐིམ་ཕུག་ {{ $weatherThimphu }}">{{ $lang === 'dz' ? 'ཐིམ་ཕུག་ ' . $weatherThimphu : 'Thimphu ' . $weatherThimphu }}</span></span>
            <span class="font-dz" style="opacity: 0.78;">ཐིམ་ཕུག།</span>
        </div>

        <div class="druk-topbar-actions">
            <div class="druk-lang-group" role="group" aria-label="Language toggle">
                <button type="button"
                        class="druk-lang-btn {{ $lang === 'dz' ? 'is-active' : '' }}"
                        data-lang-btn="dz"
                        aria-pressed="{{ $lang === 'dz' ? 'true' : 'false' }}">
                    རྫོང་ཁ། Dzongkha
                </button>
                <button type="button"
                        class="druk-lang-btn {{ $lang !== 'dz' ? 'is-active' : '' }}"
                        data-lang-btn="en"
                        aria-pressed="{{ $lang !== 'dz' ? 'true' : 'false' }}">
                    English
                </button>
            </div>
            <span id="druk-translate-status" class="druk-translate-pill" role="status" aria-live="polite" hidden></span>

            <button type="button"
                    id="druk-search-toggle"
                    class="druk-topbar-btn"
                    aria-expanded="false"
                    aria-controls="druk-search-drawer">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <span data-en="Search" data-dz="འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'འཚོལ་ཞིབ།' : 'Search' }}</span>
            </button>

            <button type="button"
                    class="druk-topbar-btn"
                    data-open-dialog="druk-saved-dialog"
                    aria-label="Open saved stories reading list">
                <span>🔖 <span data-en="Saved" data-dz="ཉར་ཚགས།">{{ $lang === 'dz' ? 'ཉར་ཚགས།' : 'Saved' }}</span> (<span id="druk-saved-count">0</span>)</span>
            </button>

            <button type="button"
                    id="druk-notif-btn"
                    class="druk-topbar-btn"
                    data-open-dialog="druk-notif-dialog"
                    aria-label="Notifications and alerts">
                <span>🔔 <span data-en="Alerts" data-dz="བརྡ་འཕྲིན།">{{ $lang === 'dz' ? 'བརྡ་འཕྲིན།' : 'Alerts' }}</span> (<span id="druk-notif-count">0</span>)</span>
            </button>

            <a href="{{ route('home') }}#epaper" class="druk-btn-gold" data-en="e-Paper" data-dz="གློག་རིག་ཚགས་པར།">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར།' : 'e-Paper' }}</a>
            <a href="#newsletter" class="druk-link-underline" data-en="Subscribe" data-dz="མངགས་ཉོ།">{{ $lang === 'dz' ? 'མངགས་ཉོ།' : 'Subscribe' }}</a>
            @if(Auth::guard('maanuser')->check())
                <a href="{{ route('maanuser.index') }}" class="druk-link-underline" data-en="Reader Portal" data-dz="ཀློག་མི་ཁང་།">{{ $lang === 'dz' ? 'ཀློག་མི་ཁང་།' : 'Reader Portal' }}</a>
            @else
                <a href="{{ route('signin') }}" class="druk-link-underline" data-en="Sign In" data-dz="ནང་འཛུལ།">{{ $lang === 'dz' ? 'ནང་འཛུལ།' : 'Sign In' }}</a>
            @endif
            @if(Auth::check())
                <a href="{{ route('admin.dashboard') }}" class="druk-link-underline" style="color:var(--gold-light);" data-en="Admin Console" data-dz="བཀོད་ཁྱབ་ལྟེ་བ།">{{ $lang === 'dz' ? 'བཀོད་ཁྱབ་ལྟེ་བ།' : 'Admin Console' }}</a>
            @endif
        </div>
    </div>

    <div id="druk-search-drawer" class="druk-search-drawer" hidden>
        <div class="druk-container">
            <search>
                <form action="{{ route('search') }}" method="GET" class="druk-search-form">
                    <label for="druk-top-search" class="visually-hidden">Search headlines, topics or districts</label>
                    <input type="search"
                           id="druk-top-search"
                           name="search"
                           class="druk-search-input"
                           value="{{ request('search') }}"
                           data-en-placeholder="Search headlines, Dzongkha titles, topics or districts..."
                           data-dz-placeholder="གསར་འགྱུར་དང་རྫོང་ཁག་འཚོལ་ཞིབ།..."
                           placeholder="Search headlines, Dzongkha titles, topics or districts...">
                    <button type="submit" class="druk-btn-gold" style="min-height:44px;padding-inline:1rem;" data-en="Search" data-dz="འཚོལ་ཞིབ།">{{ $lang === 'dz' ? 'འཚོལ་ཞིབ།' : 'Search' }}</button>
                    <button type="button" id="druk-search-close" class="druk-topbar-btn" style="background:rgba(255,255,255,0.12);border-radius:0.25rem;min-height:44px;padding-inline:0.8rem;" data-en="Close" data-dz="ཁ་བསྡམས།">{{ $lang === 'dz' ? 'ཁ་བསྡམས།' : 'Close' }}</button>
                </form>
            </search>
            <div id="druk-search-live" role="status" aria-live="polite" style="font-size:0.78rem;color:#F7EBC8;margin-top:0.45rem;"></div>
        </div>
    </div>
</div>
