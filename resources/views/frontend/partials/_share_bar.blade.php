@if(newsroomFeature('enable_article_share', true))
    @php
        $lang = $lang ?? session('druk_locale', 'dz');
        $shareUrlVal = $shareUrl ?? url()->current();
        $shareTitleVal = $shareTitle ?? 'Gyalchi Sarshog';
    @endphp
    <div class="druk-share-bar">
        <strong style="font-size:0.86rem;color:var(--maroon);" data-en="{{ newsroomSetting('article_share_label', 'Share this dispatch') }}" data-dz="གནས་ཚུལ་འདི་བརྒྱུད་སྤེལ་གནང་།">
            {{ $lang === 'dz' ? 'གནས་ཚུལ་འདི་བརྒྱུད་སྤེལ་གནང་།' : newsroomSetting('article_share_label', 'Share this dispatch') }}
        </strong>
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.45rem;">
            <a href="https://api.whatsapp.com/send?text={{ urlencode($shareTitleVal . ' ' . $shareUrlVal) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">WhatsApp</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrlVal) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">Facebook</a>
            <span class="druk-copy-wrap">
                <button type="button"
                        class="druk-pill druk-share-tiktok"
                        data-tiktok-share
                        data-share-url="{{ $shareUrlVal }}"
                        data-share-title="{{ $shareTitleVal }}"
                        style="padding:0.3rem 0.72rem;font-size:0.74rem;display:inline-flex;align-items:center;gap:0.32rem;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.34 0 .66.06.96.16V9.01a6.34 6.34 0 0 0-.96-.08A6.33 6.33 0 0 0 3 15.26 6.33 6.33 0 0 0 9.33 21.6a6.33 6.33 0 0 0 6.34-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-.86-.07z"/></svg>
                    <span>TikTok</span>
                </button>
                <span class="druk-copy-tip" role="status"></span>
            </span>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitleVal) }}&url={{ urlencode($shareUrlVal) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">X / Twitter</a>
            <span class="druk-copy-wrap">
                <button type="button" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;" command="--copy" commandfor="druk-share-url" aria-label="Copy link from share strip" data-en="Copy URL" data-dz="འབྲེལ་ཐག">{{ $lang === 'dz' ? 'འབྲེལ་ཐག' : 'Copy URL' }}</button>
                <span class="druk-copy-tip" role="status"></span>
            </span>
        </div>
    </div>
@endif
