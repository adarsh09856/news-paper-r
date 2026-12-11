@php
    $footerCompany = companies();
    $footerCategories = newscategories()->take(8);
    $lang = session('druk_locale', 'dz');
@endphp
<footer class="druk-footer">
    <div class="pattern-thin" aria-hidden="true"></div>
    <div class="druk-container druk-footer-grid">
        <div>
            <div class="font-dz" style="font-size:1.55rem;color:var(--gold-light);font-weight:700;">
                {{ newsroomSetting('masthead_dz', 'འབྲུག་གི་གནས་ཚུལ།') }}
            </div>
            <div class="font-display" style="letter-spacing:0.15em;font-weight:900;font-size:1.05rem;margin-top:0.2rem;">
                {{ newsroomSetting('masthead_en', 'GYALCHI SARSHOG') }}
            </div>
            <p style="font-size:0.86rem;color:rgba(255,255,255,0.72);margin-top:0.75rem;line-height:1.75;"
               data-en="{{ optional($footerCompany)->message ?: 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.' }}"
               data-dz="{{ newsroomSetting('footer_desc_dz', 'འབྲུག་རྒྱལ་ཁབ་ཀྱི་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་ལས་ དྲང་བདེན་དང་ལམ་སྲོལ་ གསལ་ཏོག་ཏོ་སྦེ་གནས་ཚུལ་སྤེལ་མི་ སྐད་གཉིས་ཚགས་པར།') }}">
                {{ $lang === 'dz' ? newsroomSetting('footer_desc_dz', 'འབྲུག་རྒྱལ་ཁབ་ཀྱི་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་ལས་ དྲང་བདེན་དང་ལམ་སྲོལ་ གསལ་ཏོག་ཏོ་སྦེ་གནས་ཚུལ་སྤེལ་མི་ སྐད་གཉིས་ཚགས་པར།') : (optional($footerCompany)->message ?: 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.') }}
            </p>
            @php
                $iconSvgs = [
                    'facebook' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>',
                    'twitter'  => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
                    'instagram'=> '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
                    'linkedin' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg>',
                    'youtube'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
                    'default'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                ];
                $labelsMap = [
                    'facebook' => 'Facebook',
                    'twitter' => 'X (Twitter)',
                    'instagram' => 'Instagram',
                    'linkedin' => 'LinkedIn',
                    'youtube' => 'YouTube',
                    'default' => 'Social channel',
                ];
                $rawSocials = socials();
                $socialItems = $rawSocials->isNotEmpty()
                    ? $rawSocials
                    : collect([
                        (object) ['url' => route('contactus'), 'icon_code' => 'facebook'],
                        (object) ['url' => route('contactus'), 'icon_code' => 'twitter'],
                        (object) ['url' => route('contactus'), 'icon_code' => 'instagram'],
                        (object) ['url' => route('contactus'), 'icon_code' => 'youtube'],
                    ]);
            @endphp
            <div style="display:flex;gap:0.5rem;margin-top:1rem;flex-wrap:wrap;">
                @foreach($socialItems as $soc)
                    @php
                        $socKey = strtolower(trim(($soc->icon_code ?? '') . ' ' . ($soc->url ?? '')));
                        $brand = match (true) {
                            str_contains($socKey, 'facebook') => 'facebook',
                            str_contains($socKey, 'twitter') || str_contains($socKey, 'x.com') => 'twitter',
                            str_contains($socKey, 'instagram') => 'instagram',
                            str_contains($socKey, 'linkedin') => 'linkedin',
                            str_contains($socKey, 'youtube') => 'youtube',
                            default => 'default',
                        };
                        $socUrl = trim((string) ($soc->url ?? ''));
                        if ($brand === 'facebook' && ($socUrl === '' || rtrim($socUrl, '/') === 'https://www.facebook.com')) {
                            $socUrl = newsroomSetting('footer_fb_page_url', 'https://www.facebook.com/gyalchisarshog') ?: $socUrl;
                        }
                    @endphp
                    <a href="{{ $socUrl ?: '#' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="druk-social-circle"
                       aria-label="{{ $labelsMap[$brand] }}"
                       title="{{ $labelsMap[$brand] }}">
                        {!! $iconSvgs[$brand] !!}
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="Newspaper Desks" data-dz="གསར་འགྱུར་སྡེ་ཚན།">{{ $lang === 'dz' ? 'གསར་འགྱུར་སྡེ་ཚན།' : 'Newspaper Desks' }}</h4>
            <ul style="list-style:none;padding:0;margin:0.85rem 0 0;font-size:0.86rem;color:rgba(255,255,255,0.74);display:grid;gap:0.5rem 1rem;grid-template-columns:1fr 1fr;">
                @foreach($footerCategories as $fCat)
                    @php
                        $fSlug = strtolower(trim($fCat->slug));
                        $fHref = Route::has($fSlug) ? route($fSlug, [$fCat->name]) : route('desk.category', [$fSlug]);
                    @endphp
                    <li>
                        <a href="{{ $fHref }}"
                           data-en="{{ $fCat->name }}"
                           data-dz="{{ $fCat->dzongkha_name ?: $fCat->name }}">
                            {{ $lang === 'dz' && $fCat->dzongkha_name ? $fCat->dzongkha_name : $fCat->name }}
                        </a>
                    </li>
                @endforeach
                <li><a href="{{ route('aboutus') }}" data-en="About Us" data-dz="ང་བཅས་ཀྱི་སྐོར།">{{ $lang === 'dz' ? 'ང་བཅས་ཀྱི་སྐོར།' : 'About Us' }}</a></li>
                @foreach(customPages()->where('show_in_footer', true) as $fCustomPage)
                    <li>
                        <a href="{{ route('custom.page', $fCustomPage->slug) }}"
                           data-en="{{ $fCustomPage->title }}"
                           data-dz="{{ $fCustomPage->dzongkha_title ?: $fCustomPage->title }}">
                            {{ ($lang === 'dz' && !empty($fCustomPage->dzongkha_title)) ? $fCustomPage->dzongkha_title : $fCustomPage->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="Newsroom Bureaus" data-dz="འབྲེལ་བ་འཐབ་ས།">{{ $lang === 'dz' ? 'འབྲེལ་བ་འཐབ་ས།' : 'Newsroom Bureaus' }}</h4>
            <ul style="list-style:none;padding:0;margin:0.85rem 0 0;font-size:0.86rem;color:rgba(255,255,255,0.74);display:grid;gap:0.6rem;">
                <li>📍 {{ optional($footerCompany)->address_line1 ?: 'Norzin Lam, Thimphu, Bhutan' }}</li>
                <li>✉ {{ optional($footerCompany)->email ?: 'newsroom@drukgikhabar.bt' }}</li>
                <li>☎ {{ optional($footerCompany)->phone ?: '+975 2 000 000' }}</li>
                <li><a href="{{ route('contactus') }}" style="color:var(--gold-light);text-decoration:underline;" data-en="Write to the Newsroom →" data-dz="གསར་འགྱུར་ལས་ཁུངས་ལུ་འབྲི་ནི། →">{{ $lang === 'dz' ? 'གསར་འགྱུར་ལས་ཁུངས་ལུ་འབྲི་ནི། →' : 'Write to the Newsroom →' }}</a></li>
            </ul>
        </div>

        <div id="footer-community">
            @php
                $col4Mode = newsroomSetting('footer_col4_mode', 'facebook');
                $showFacebookFeed = newsroomFeature('enable_footer_facebook', true) && in_array($col4Mode, ['facebook', 'both'], true);
                $showNewsletterBox = in_array($col4Mode, ['newsletter', 'both'], true);
                $fbTitleEn = newsroomSetting('footer_fb_title_en', 'Follow Us on Facebook');
                $fbTitleDz = newsroomSetting('footer_fb_title_dz', 'ཕེསི་བུག་ཐད་སྟོན།');
                $fbPageName = newsroomSetting('footer_fb_page_name', 'Gyalchi Sarshog Weekly');
                $fbHandle = newsroomSetting('footer_fb_handle', '@gyalchisarshog');
                $fbPageUrl = trim((string) newsroomSetting('footer_fb_page_url', ''));
                if ($fbPageUrl === '') {
                    $fbSoc = collect($socialItems ?? [])->first(fn ($s) => str_contains(strtolower(($s->icon_code ?? '') . ($s->url ?? '')), 'facebook'));
                    $fbPageUrl = $fbSoc->url ?? 'https://www.facebook.com/';
                }
                $fbEmbedEnabled = newsroomFeature('footer_fb_embed_enabled', false);
                $fbPostsCount = max(1, min(5, (int) newsroomSetting('footer_fb_posts_count', 3)));
                $fbFeedPosts = facebookFeeds($fbPostsCount);
                $nlTitleEn = newsroomSetting('footer_newsletter_title_en', 'Morning Newsletter');
                $nlTitleDz = newsroomSetting('footer_newsletter_title_dz', 'དྲོ་པའི་གསར་འཕྲིན།');
                $nlDescEn = newsroomSetting('footer_newsletter_desc_en', 'A short bilingual briefing, every weekday morning from Thimphu.');
                $nlDescDz = newsroomSetting('footer_newsletter_desc_dz', 'ཐིམ་ཕུག་ལས་ བདུན་ཕྲག་ཨ་རྟག་ར་ དྲོ་པ་སྐད་གཉིས་གནས་ཚུལ་མདོར་བསྡུས།');
            @endphp

            @if($showFacebookFeed)
                <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0 0 0.65rem;" data-en="{{ $fbTitleEn }}" data-dz="{{ $fbTitleDz }}">
                    {{ $lang === 'dz' ? $fbTitleDz : $fbTitleEn }}
                </h4>
                <div class="druk-fb-card" data-fb-url="{{ $fbPageUrl }}" data-fb-embed="{{ $fbEmbedEnabled ? '1' : '0' }}">
                    <div class="druk-fb-head">
                        <div class="druk-fb-brand">
                            <span class="druk-fb-icon" aria-hidden="true">f</span>
                            <div style="min-width:0;">
                                <strong class="druk-fb-name">{{ $fbPageName }}</strong>
                                <span class="druk-fb-handle">{{ $fbHandle }}</span>
                            </div>
                        </div>
                        <a href="{{ $fbPageUrl }}" target="_blank" rel="noopener noreferrer" class="druk-fb-follow" data-en="Follow ↗" data-dz="རྗེས་འཇུག ↗">
                            {{ $lang === 'dz' ? 'རྗེས་འཇུག ↗' : 'Follow ↗' }}
                        </a>
                    </div>

                    @if($fbEmbedEnabled)
                        <div class="druk-fb-iframe-slot" data-fb-lazy-iframe="https://www.facebook.com/plugins/page.php?href={{ urlencode($fbPageUrl) }}&tabs=timeline&width=320&height=210&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=false">
                            <span class="druk-fb-loading" data-en="Loading Facebook feed…" data-dz="ཕེསི་བུག་གནས་ཚུལ་མངོན་བཞིན་པ།">
                                {{ $lang === 'dz' ? 'ཕེསི་བུག་གནས་ཚུལ་མངོན་བཞིན་པ།' : 'Loading Facebook feed…' }}
                            </span>
                        </div>
                    @endif

                    @if($fbFeedPosts->isNotEmpty())
                        <div class="druk-fb-posts">
                            @foreach($fbFeedPosts as $fbItem)
                                @php
                                    $fbHref = trim((string) ($fbItem->post_url ?? '')) ?: $fbPageUrl;
                                    $fbImgRaw = trim((string) ($fbItem->image ?? ''));
                                    $fbImg = $fbImgRaw !== ''
                                        ? (str_starts_with($fbImgRaw, 'http') ? $fbImgRaw : asset($fbImgRaw))
                                        : '';
                                @endphp
                                <a href="{{ $fbHref }}" target="_blank" rel="noopener noreferrer" class="druk-fb-post">
                                    @if($fbImg !== '')
                                        <img src="{{ $fbImg }}" alt="{{ $fbItem->title }}" width="48" height="36" loading="lazy" decoding="async">
                                    @endif
                                    <div style="min-width:0;flex:1;">
                                        <span class="druk-fb-meta">{{ $fbItem->post_date ? $fbItem->post_date->format('d M') : 'RECENT' }} • Facebook</span>
                                        <p class="druk-fb-title" data-en="{{ \Illuminate\Support\Str::limit($fbItem->title, 62) }}" data-dz="{{ \Illuminate\Support\Str::limit($fbItem->dzongkha_title ?: $fbItem->title, 62) }}">
                                            {{ ($lang === 'dz' && !empty($fbItem->dzongkha_title)) ? \Illuminate\Support\Str::limit($fbItem->dzongkha_title, 62) : \Illuminate\Support\Str::limit($fbItem->title, 62) }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @elseif(!$fbEmbedEnabled)
                        <p style="margin:0;padding:0.55rem 0.65rem;font-size:0.78rem;color:rgba(255,255,255,0.74);background:rgba(0,0,0,0.18);border-radius:0.34rem;line-height:1.45;"
                           data-en="Follow our official Facebook page for daily stories, announcements, and community updates."
                           data-dz="ང་བཅས་ཀྱི་གཞུང་འབྲེལ་ཕེསི་བུག་ཤོག་ལེབ་ལུ་རྗེས་འཇུག་འབད་དེ་ ཉིན་ལྟར་གནས་ཚུལ་གསརཔ་གཟིགས།">
                            {{ $lang === 'dz'
                                ? 'ང་བཅས་ཀྱི་གཞུང་འབྲེལ་ཕེསི་བུག་ཤོག་ལེབ་ལུ་རྗེས་འཇུག་འབད་དེ་ ཉིན་ལྟར་གནས་ཚུལ་གསརཔ་གཟིགས།'
                                : 'Follow our official Facebook page for daily stories, announcements, and community updates.' }}
                        </p>
                    @endif

                    <div class="druk-fb-foot">
                        <a href="{{ $fbPageUrl }}" target="_blank" rel="noopener noreferrer" data-en="Open Page Timeline on Facebook →" data-dz="ཕེསི་བུག་ཤོག་ལེབ་ལྟ་བ། →">
                            {{ $lang === 'dz' ? 'ཕེསི་བུག་ཤོག་ལེབ་ལྟ་བ། →' : 'Open Page Timeline on Facebook →' }}
                        </a>
                    </div>
                </div>
            @endif

            @if($showNewsletterBox)
                <div id="newsletter" style="{{ $showFacebookFeed ? 'margin-top:1.1rem;' : '' }}">
                    <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="{{ $nlTitleEn }}" data-dz="{{ $nlTitleDz }}">{{ $lang === 'dz' ? $nlTitleDz : $nlTitleEn }}</h4>
                    <p style="font-size:0.86rem;color:rgba(255,255,255,0.74);margin:0.65rem 0 0;" data-en="{{ $nlDescEn }}" data-dz="{{ $nlDescDz }}">{{ $lang === 'dz' ? $nlDescDz : $nlDescEn }}</p>
                    @if(newsroomFeature('enable_newsletter', true))
                        <form id="druk-newsletter-form" action="{{ route('subscribe.post') }}" method="POST" style="display:flex;margin-top:0.85rem;">
                            @csrf
                            <label for="newsletter-email" class="visually-hidden">Email address</label>
                            <input type="email"
                                   id="newsletter-email"
                                   name="email"
                                   required
                                   data-en-placeholder="Email address"
                                   data-dz-placeholder="གློག་འཕྲིན་ཁ་བྱང་།"
                                   placeholder="Email address"
                                   style="min-width:0;flex:1;min-height:44px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.22);border-radius:0.25rem 0 0 0.25rem;padding:0.55rem 0.8rem;color:#FFFFFF;font-size:max(1rem, 0.86rem);">
                            <button type="submit" style="background:var(--gold);color:#1A120E;border:0;padding-inline:0.95rem;font-weight:800;font-size:0.85rem;border-radius:0 0.25rem 0.25rem 0;cursor:pointer;" data-en="Join" data-dz="འཛུལ་ཞུགས།">{{ $lang === 'dz' ? 'འཛུལ་ཞུགས།' : 'Join' }}</button>
                        </form>
                        <div id="druk-newsletter-status" role="status" aria-live="polite" hidden style="font-size:0.78rem;margin-top:0.5rem;"></div>
                    @else
                        <p style="font-size:0.78rem;color:rgba(255,255,255,0.5);margin-top:0.5rem;">Newsletter signups are paused by newsroom administration.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @php
        $visitorStats = recordSiteVisit(request(), ! request()->is('admin*'));
    @endphp
    <div class="druk-container druk-visitor-wrap" aria-label="Realtime Readership Counter">
        <div class="druk-visitor-head">
            <span class="druk-visitor-heading">
                <span class="druk-live-dot" aria-hidden="true"></span>
                <span data-en="REAL-TIME READERSHIP COUNTER" data-dz="དུས་མཐུན་ཀློག་མིའི་གྲངས་རྩིས།">{{ $lang === 'dz' ? 'དུས་མཐུན་ཀློག་མིའི་གྲངས་རྩིས།' : 'REAL-TIME READERSHIP COUNTER' }}</span>
            </span>
            <span class="druk-visitor-sub" data-en="Live unique readers across Bhutan &amp; worldwide" data-dz="འབྲུག་དང་འཛམ་གླིང་ནང་གི་ཀློག་མིའི་གྲངས་ཁ།">{{ $lang === 'dz' ? 'འབྲུག་དང་འཛམ་གླིང་ནང་གི་ཀློག་མིའི་གྲངས་ཁ།' : 'Live unique readers across Bhutan & worldwide' }}</span>
        </div>
        <div class="druk-visitor-grid">
            <article class="druk-visitor-card is-live">
                <header class="druk-visitor-label" data-en="Live Online" data-dz="ད་ལྟའི་ཀློག་མི།">{{ $lang === 'dz' ? 'ད་ལྟའི་ཀློག་མི།' : 'Live Online' }}</header>
                <p class="druk-visitor-value" data-visitor-stat="online">{{ number_format($visitorStats['online'] ?? 1) }}</p>
            </article>
            <article class="druk-visitor-card">
                <header class="druk-visitor-label" data-en="Daily Visitors" data-dz="ད་རིས་ཀློག་མི།">{{ $lang === 'dz' ? 'ད་རིས་ཀློག་མི།' : 'Daily Visitors' }}</header>
                <p class="druk-visitor-value" data-visitor-stat="today">{{ number_format($visitorStats['today'] ?? 1) }}</p>
            </article>
            <article class="druk-visitor-card">
                <header class="druk-visitor-label" data-en="Weekly Visitors" data-dz="བདུན་ཕྲག་ཀློག་མི།">{{ $lang === 'dz' ? 'བདུན་ཕྲག་ཀློག་མི།' : 'Weekly Visitors' }}</header>
                <p class="druk-visitor-value" data-visitor-stat="weekly">{{ number_format($visitorStats['weekly'] ?? 1) }}</p>
            </article>
            <article class="druk-visitor-card">
                <header class="druk-visitor-label" data-en="Monthly Visitors" data-dz="ཟླ་རིམ་ཀློག་མི།">{{ $lang === 'dz' ? 'ཟླ་རིམ་ཀློག་མི།' : 'Monthly Visitors' }}</header>
                <p class="druk-visitor-value" data-visitor-stat="monthly">{{ number_format($visitorStats['monthly'] ?? 1) }}</p>
            </article>
        </div>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,0.1);">
        <div class="druk-container" style="padding-block:1rem;display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.5rem;font-size:0.76rem;color:rgba(255,255,255,0.6);">
            @php
                $copyText = trim((string) (optional($footerCompany)->copyright ?: 'Gyalchi Sarshog • Thimphu, Bhutan'));
                $copyText = preg_replace('/^(©\s*)?\d{4}\s*/u', '', $copyText);
                $taglineEnFoot = newsroomSetting('tagline_en', 'Truth • Culture • Gross National Happiness');
                $taglineDzFoot = newsroomSetting('tagline_dz', 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།');
            @endphp
            <span>© {{ date('Y') }} {{ $copyText }}</span>
            <span data-en="{{ $taglineEnFoot }}" data-dz="{{ $taglineDzFoot }}">{{ $lang === 'dz' ? $taglineDzFoot : $taglineEnFoot }}</span>
        </div>
    </div>
</footer>

<button type="button" class="druk-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" data-en="Back to top ↑" data-dz="ཡར་སྟེང་ལོག ↑">{{ $lang === 'dz' ? 'ཡར་སྟེང་ལོག ↑' : 'Back to top ↑' }}</button>

{{-- Global Saved Reading List <dialog> --}}
<dialog id="druk-saved-dialog" class="druk-dialog" aria-labelledby="druk-saved-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;" data-en="READER BOOKMARKS" data-dz="ཉར་ཚགས།">{{ $lang === 'dz' ? 'ཉར་ཚགས།' : 'READER BOOKMARKS' }}</div>
            <h3 id="druk-saved-dialog-title" class="font-display" style="margin:0.2rem 0 0;font-size:1.3rem;" data-en="Saved Stories" data-dz="ཉར་ཚགས་གནས་ཚུལ།">{{ $lang === 'dz' ? 'ཉར་ཚགས་གནས་ཚུལ།' : 'Saved Stories' }}</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close saved stories">✕</button>
    </div>
    <div id="druk-saved-list" class="druk-dialog-body"></div>
</dialog>

{{-- Global Notifications & Subscription Alerts <dialog> --}}
<dialog id="druk-notif-dialog" class="druk-dialog" closedby="any" aria-labelledby="druk-notif-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;" data-en="NEWSROOM ALERTS" data-dz="བརྡ་འཕྲིན།">{{ $lang === 'dz' ? 'བརྡ་འཕྲིན།' : 'NEWSROOM ALERTS' }}</div>
            <h3 id="druk-notif-dialog-title" class="font-display" style="margin:0.2rem 0 0;font-size:1.3rem;" data-en="Notifications &amp; Subscription Status" data-dz="བརྡ་འཕྲིན་དང་མངགས་ཉོ་གནས་སྟངས།">{{ $lang === 'dz' ? 'བརྡ་འཕྲིན་དང་མངགས་ཉོ་གནས་སྟངས།' : 'Notifications & Subscription Status' }}</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close notifications">✕</button>
    </div>
    <div id="druk-notif-list" class="druk-dialog-body"></div>
</dialog>

{{-- Global Paid e-Paper Subscription Gate <dialog> --}}
<dialog id="druk-epaper-gate-dialog" class="druk-dialog" closedby="any" aria-labelledby="druk-epaper-gate-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;" data-en="SUBSCRIBER ACCESS ONLY" data-dz="མངགས་ཉོ་བ་རྐྱང་པ།">{{ $lang === 'dz' ? 'མངགས་ཉོ་བ་རྐྱང་པ།' : 'SUBSCRIBER ACCESS ONLY' }}</div>
            <h1 id="druk-epaper-gate-title" class="font-display" data-gate-title style="margin:0.2rem 0 0;font-size:1.22rem;" data-en="e-Paper Paid Subscription Required" data-dz="གློག་རིག་ཚགས་པར་མངགས་ཉོ་དགོཔ།">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར་མངགས་ཉོ་དགོཔ།' : 'e-Paper Paid Subscription Required' }}</h1>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close subscription gate">✕</button>
    </div>
    <div class="druk-dialog-body">
        <p style="margin:0 0 0.9rem;font-size:0.9rem;color:var(--ink);" data-en="Reading and downloading full Gyalchi Sarshog e-Paper PDFs requires an active Paid Subscription ({{ newsroomSetting('epaper_plan_price', 'Nu. 500 / Year') }})." data-dz="རྒྱལ་སྤྱི་གསར་ཤོག་གློག་རིག་ཚགས་པར་ལྷག་ནི་དང་ཕབ་ལེན་འབད་ནིའི་དོན་ལུ་ དངུལ་ཀྲམ་མངགས་ཉོ་དགོཔ་ཡོད།">
            {{ $lang === 'dz'
                ? 'རྒྱལ་སྤྱི་གསར་ཤོག་གློག་རིག་ཚགས་པར་ལྷག་ནི་དང་ཕབ་ལེན་འབད་ནིའི་དོན་ལུ་ དངུལ་ཀྲམ་མངགས་ཉོ་དགོཔ་ཡོད།'
                : ('Reading and downloading full Gyalchi Sarshog e-Paper PDFs requires an active Paid Subscription (' . newsroomSetting('epaper_plan_price', 'Nu. 500 / Year') . ').') }}
        </p>

        <form action="{{ route('epaper.subscriber.access') }}" method="POST" style="background:var(--paper);border:1px solid var(--line);border-radius:0.45rem;padding:1rem;display:grid;gap:0.65rem;">
            @csrf
            <strong style="font-size:0.84rem;color:var(--maroon);" data-en="Already Paid? Unlock with Subscriber Email" data-dz="མངགས་ཉོ་ཟིན་ཡོད་ན་ གློག་འཕྲིན་ཁ་བྱང་བཙུགས་གནང་།">
                {{ $lang === 'dz' ? 'མངགས་ཉོ་ཟིན་ཡོད་ན་ གློག་འཕྲིན་ཁ་བྱང་བཙུགས་གནང་།' : 'Already Paid? Unlock with Subscriber Email' }}
            </strong>
            <input type="email" name="email" required autofocus class="druk-input" data-en-placeholder="Subscribed Email Address" data-dz-placeholder="གློག་འཕྲིན་ཁ་བྱང་།" placeholder="{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Subscribed Email Address' }}">
            <input type="text" name="phone" class="druk-input" data-en-placeholder="Phone Number (if registered)" data-dz-placeholder="བརྒྱུད་འཕྲིན་ཨང་།" placeholder="{{ $lang === 'dz' ? 'བརྒྱུད་འཕྲིན་ཨང་།' : 'Phone Number (if registered)' }}">
            <button type="submit" class="druk-btn-maroon" data-en="Verify &amp; Unlock Access →" data-dz="ངོ་སྤྲོད་དང་ཁ་ཕྱེ། →">{{ $lang === 'dz' ? 'ངོ་སྤྲོད་དང་ཁ་ཕྱེ། →' : 'Verify & Unlock Access →' }}</button>
        </form>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-top:1.15rem;">
            <a href="{{ route('epaper.subscribe') }}" class="druk-btn-gold" data-en="Buy Annual Plan ({{ newsroomSetting('epaper_plan_price', 'Nu. 500 / Year') }}) →" data-dz="ལོ་བསྟར་མངགས་ཉོ་འབད། →">
                {{ $lang === 'dz' ? 'ལོ་བསྟར་མངགས་ཉོ་འབད། →' : ('Buy Annual Plan (' . newsroomSetting('epaper_plan_price', 'Nu. 500 / Year') . ') →') }}
            </a>
            <button type="button" data-close-dialog class="druk-pill" data-en="Close" data-dz="སྒོ་རྒྱག">{{ $lang === 'dz' ? 'སྒོ་རྒྱག' : 'Close' }}</button>
        </div>
    </div>
</dialog>

{{-- Global e-Paper Modal Dialog (Subscribers / Free Sample) --}}
<dialog id="druk-epaper-dialog" class="druk-dialog" closedby="any" aria-labelledby="druk-epaper-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;" data-en="GYALCHI SARSHOG • E-PAPER EDITION" data-dz="རྒྱལ་སྤྱི་གསར་ཤོག་གློག་རིག་ཚགས་པར།">{{ $lang === 'dz' ? 'རྒྱལ་སྤྱི་གསར་ཤོག་གློག་རིག་ཚགས་པར།' : 'GYALCHI SARSHOG • E-PAPER EDITION' }}</div>
            <h3 id="druk-epaper-dialog-title" class="font-display" data-modal-title style="margin:0.2rem 0 0;font-size:1.35rem;" data-en="Edition Preview" data-dz="ཚགས་པར་སྔོན་ལྟ།">{{ $lang === 'dz' ? 'ཚགས་པར་སྔོན་ལྟ།' : 'Edition Preview' }}</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close modal">✕</button>
    </div>
    <div class="druk-dialog-body">
        <div class="pattern-thin" style="margin-bottom:1rem;border-radius:999px;"></div>
        <div class="font-dz" data-modal-dz style="font-size:1.65rem;color:var(--maroon);font-weight:700;">འབྲུག་གི་གནས་ཚུལ།</div>
        <div data-modal-date style="font-size:0.8rem;font-weight:700;color:var(--muted);margin-top:0.25rem;"></div>
        <div style="margin-top:1rem;border:1px solid var(--line);background:var(--paper);border-radius:0.45rem;padding:1.15rem;">
            <div style="height:8px;width:100%;background:var(--maroon);border-radius:2px;"></div>
            <div style="height:7px;width:76%;background:var(--gold);border-radius:2px;margin-top:0.5rem;"></div>
            <div style="height:6px;width:88%;background:#D8C9A8;border-radius:2px;margin-top:0.5rem;"></div>
            <p data-modal-summary class="druk-prose" style="margin:1rem 0 0;font-size:0.92rem;color:var(--ink);"></p>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:0.75rem;margin-top:1.25rem;">
            <button type="button" data-close-dialog class="druk-pill" data-en="Close" data-dz="སྒོ་རྒྱག">{{ $lang === 'dz' ? 'སྒོ་རྒྱག' : 'Close' }}</button>
            <a href="#" data-modal-download class="druk-btn-maroon" target="_blank" rel="noopener noreferrer" data-en="Download PDF Edition" data-dz="PDF ཕབ་ལེན།">{{ $lang === 'dz' ? 'PDF ཕབ་ལེན།' : 'Download PDF Edition' }}</a>
        </div>
    </div>
</dialog>
