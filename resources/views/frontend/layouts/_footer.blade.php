@php
    $footerCompany = companies();
    $footerCategories = newscategories()->take(8);
    $lang = session('druk_locale', 'en');
@endphp
<footer class="druk-footer">
    <div class="pattern-thin" aria-hidden="true"></div>
    <div class="druk-container druk-footer-grid">
        <div>
            <div class="font-dz" style="font-size:1.55rem;color:var(--gold-light);font-weight:700;">
                {{ newsroomSetting('masthead_dz', 'འབྲུག་གི་གནས་ཚུལ།') }}
            </div>
            <div class="font-display" style="letter-spacing:0.15em;font-weight:900;font-size:1.05rem;margin-top:0.2rem;">
                {{ newsroomSetting('masthead_en', 'DRUK GI KHABAR') }}
            </div>
            <p style="font-size:0.86rem;color:rgba(255,255,255,0.72);margin-top:0.75rem;line-height:1.6;"
               data-en="{{ optional($footerCompany)->message ?: 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.' }}"
               data-dz="འབྲུག་རྒྱལ་ཡོངས་ཀྱི་ཐིམ་ཕུག་དང་རྫོང་ཁག་ཉི་ཤུའི་གནས་ཚུལ་དྲང་པོ་དང་གསལ་པོར་བཤད་པའི་སྐད་གཉིས་ཚགས་པར།">
                {{ optional($footerCompany)->message ?: 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.' }}
            </p>
            <div style="display:flex;gap:0.5rem;margin-top:1rem;">
                @foreach(socials() as $soc)
                    <a href="{{ $soc->url ?: '#' }}" target="_blank" rel="noopener noreferrer" class="druk-social-circle" aria-label="Social channel">
                        <span style="font-size:0.78rem;font-weight:700;">◆</span>
                    </a>
                @endforeach
                @if(socials()->isEmpty())
                    <a href="{{ route('contactus') }}" class="druk-social-circle" aria-label="Facebook">FB</a>
                    <a href="{{ route('contactus') }}" class="druk-social-circle" aria-label="YouTube">YT</a>
                    <a href="{{ route('contactus') }}" class="druk-social-circle" aria-label="Instagram">IG</a>
                    <a href="{{ route('contactus') }}" class="druk-social-circle" aria-label="X">X</a>
                @endif
            </div>
        </div>

        <div>
            <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="Newspaper Desks" data-dz="གསར་འགྱུར་སྡེ་ཚན།">Newspaper Desks</h4>
            <ul style="list-style:none;padding:0;margin:0.85rem 0 0;font-size:0.86rem;color:rgba(255,255,255,0.74);display:grid;gap:0.45rem;grid-template-columns:1fr 1fr;">
                @foreach($footerCategories as $fCat)
                    @php $fSlug = strtolower($fCat->slug); @endphp
                    @if(Route::has($fSlug))
                        <li>
                            <a href="{{ route($fSlug, [$fCat->name]) }}"
                               data-en="{{ $fCat->name }}"
                               data-dz="{{ $fCat->dzongkha_name ?: $fCat->name }}">
                                {{ $lang === 'dz' && $fCat->dzongkha_name ? $fCat->dzongkha_name : $fCat->name }}
                            </a>
                        </li>
                    @endif
                @endforeach
                <li><a href="{{ route('photogallery') }}" data-en="Photo Gallery" data-dz="པར་རིས།">Photo Gallery</a></li>
                <li><a href="{{ route('aboutus') }}" data-en="About Us" data-dz="ང་ཚོའི་སྐོར།">About Us</a></li>
            </ul>
        </div>

        <div>
            <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="Newsroom Bureaus" data-dz="འབྲེལ་བ་འཐབ་ས།">Newsroom Bureaus</h4>
            <ul style="list-style:none;padding:0;margin:0.85rem 0 0;font-size:0.86rem;color:rgba(255,255,255,0.74);display:grid;gap:0.6rem;">
                <li>📍 {{ optional($footerCompany)->address_line1 ?: 'Norzin Lam, Thimphu, Bhutan' }}</li>
                <li>✉ {{ optional($footerCompany)->email ?: 'newsroom@drukgikhabar.bt' }}</li>
                <li>☎ {{ optional($footerCompany)->phone ?: '+975 2 000 000' }}</li>
                <li><a href="{{ route('contactus') }}" style="color:var(--gold-light);text-decoration:underline;" data-en="Write to the Newsroom →" data-dz="གསར་འགྱུར་ལས་ཁུངས་ལུ་འབྲི། →">Write to the Newsroom →</a></li>
                <li><a href="{{ route('login') }}" style="color:rgba(255,255,255,0.78);" data-en="Staff &amp; Super Admin Portal →" data-dz="འཛིན་སྐྱོང་དང་ལས་བྱེད་སྒོ་སྟེགས། →">Staff &amp; Super Admin Portal →</a></li>
            </ul>
        </div>

        <div id="newsletter">
            <h4 style="font-weight:700;color:#FFFFFF;font-size:0.9rem;margin:0;" data-en="Morning Newsletter" data-dz="སྔ་དྲོའི་གསར་འཕྲིན།">Morning Newsletter</h4>
            <p style="font-size:0.86rem;color:rgba(255,255,255,0.74);margin:0.65rem 0 0;" data-en="A short bilingual briefing, every weekday morning from Thimphu." data-dz="ཐིམ་ཕུག་ནས་ཞོགས་པའི་སྐད་གཉིས་གནས་ཚུལ་མདོར་བསྡུས།">A short bilingual briefing, every weekday morning from Thimphu.</p>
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
                    <button type="submit" style="background:var(--gold);color:#1A120E;border:0;padding-inline:0.95rem;font-weight:800;font-size:0.85rem;border-radius:0 0.25rem 0.25rem 0;cursor:pointer;" data-en="Join" data-dz="ཞུགས།">Join</button>
                </form>
                <div id="druk-newsletter-status" role="status" aria-live="polite" hidden style="font-size:0.78rem;margin-top:0.5rem;"></div>
            @else
                <p style="font-size:0.78rem;color:rgba(255,255,255,0.5);margin-top:0.5rem;">Newsletter signups are paused by newsroom administration.</p>
            @endif
        </div>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,0.1);">
        <div class="druk-container" style="padding-block:1rem;display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.5rem;font-size:0.76rem;color:rgba(255,255,255,0.6);">
            @php
                $copyText = trim((string) (optional($footerCompany)->copyright ?: 'Druk Gi Khabar • Thimphu, Bhutan'));
                $copyText = preg_replace('/^(©\s*)?\d{4}\s*/u', '', $copyText);
            @endphp
            <span>© {{ date('Y') }} {{ $copyText }}</span>
            <span>{{ newsroomSetting('tagline_en', 'Truth • Culture • Gross National Happiness') }}</span>
        </div>
    </div>
</footer>

<button type="button" class="druk-back-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" data-en="Back to top ↑" data-dz="ཡར་སྟེང་ལོག ↑">Back to top ↑</button>

{{-- Global Saved Reading List <dialog> --}}
<dialog id="druk-saved-dialog" class="druk-dialog" aria-labelledby="druk-saved-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;">READER BOOKMARKS • ཉར་ཚགས།</div>
            <h3 id="druk-saved-dialog-title" class="font-display" style="margin:0.2rem 0 0;font-size:1.3rem;" data-en="Saved Stories" data-dz="ཉར་ཚགས་གནས་ཚུལ།">Saved Stories</h3>
        </div>
        <button type="button" data-close-dialog style="background:rgba(255,255,255,0.15);color:#FFFFFF;border:0;width:36px;height:36px;border-radius:999px;cursor:pointer;font-size:1.1rem;" aria-label="Close saved stories">✕</button>
    </div>
    <div id="druk-saved-list" class="druk-dialog-body"></div>
</dialog>

{{-- Global e-Paper Modal Dialog --}}
<dialog id="druk-epaper-dialog" class="druk-dialog" aria-labelledby="druk-epaper-dialog-title">
    <div class="druk-dialog-head">
        <div>
            <div style="font-size:0.68rem;letter-spacing:0.2em;color:var(--gold-light);font-weight:800;">DRUK GI KHABAR • E-PAPER EDITION</div>
            <h3 id="druk-epaper-dialog-title" class="font-display" data-modal-title style="margin:0.2rem 0 0;font-size:1.35rem;">Edition Preview</h3>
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
            <button type="button" data-close-dialog class="druk-pill" data-en="Close" data-dz="སྒོ་རྒྱག">Close</button>
            <a href="#" data-modal-download class="druk-btn-maroon" target="_blank" rel="noopener noreferrer" data-en="Download PDF Edition" data-dz="PDF ཕབ་ལེན།">Download PDF Edition</a>
        </div>
    </div>
</dialog>
