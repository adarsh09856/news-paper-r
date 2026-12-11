@php
    $lang = $lang ?? session('druk_locale', 'dz');
    $readMinutes = $readMinutes ?? null;
@endphp
@if(newsroomFeature('enable_article_reading_tools', true))
    <div id="druk-read-progress" class="druk-read-progress" aria-hidden="true"></div>

    <div class="druk-article-toolbar" role="toolbar" focusgroup="toolbar wrap" aria-label="Article reading controls" aria-controls="druk-article-body">
        <div class="druk-tool-group" role="group" aria-label="Text size">
            <button type="button" class="druk-tool-btn" data-font-scale="sm" aria-pressed="false" aria-label="Smaller article text" title="Smaller text">A-</button>
            <button type="button" class="druk-tool-btn" data-font-scale="md" aria-pressed="true" aria-label="Default article text size" title="Default text">A</button>
            <button type="button" class="druk-tool-btn" data-font-scale="lg" aria-pressed="false" aria-label="Larger article text" title="Larger text">A+</button>
        </div>

        <span role="separator" aria-orientation="vertical" class="druk-tool-sep"></span>

        <div class="druk-tool-group" role="group" aria-label="Save, share, and print actions">
            @if(!empty($bookmarkId) && !empty($bookmarkTitle))
                <button type="button"
                        class="druk-tool-btn"
                        data-bookmark-id="{{ $bookmarkId }}"
                        data-bookmark-title="{{ $bookmarkTitle }}"
                        data-bookmark-url="{{ $bookmarkUrl ?? url()->current() }}"
                        aria-pressed="false"
                        title="Save to reading list">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                    <span data-en="Save" data-dz="ཉར་ཚགས།">{{ $lang === 'dz' ? 'ཉར་ཚགས།' : 'Save' }}</span>
                </button>
            @endif

            @if(newsroomFeature('enable_article_share', true))
                <span class="druk-copy-wrap">
                    <button type="button"
                            class="druk-tool-btn"
                            command="--copy"
                            commandfor="druk-share-url"
                            aria-label="Copy story link">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <span data-en="Copy link" data-dz="འབྲེལ་ཐག་འདྲ་བཤུས།">{{ $lang === 'dz' ? 'འབྲེལ་ཐག་འདྲ་བཤུས།' : 'Copy link' }}</span>
                    </button>
                    <span class="druk-copy-tip" role="status"></span>
                </span>
                <span class="druk-copy-wrap">
                    <button type="button"
                            class="druk-tool-btn"
                            data-tiktok-share
                            data-share-url="{{ $bookmarkUrl ?? url()->current() }}"
                            data-share-title="{{ $bookmarkTitle ?? 'Gyalchi Sarshog' }}"
                            aria-label="Share to TikTok">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.34 0 .66.06.96.16V9.01a6.34 6.34 0 0 0-.96-.08A6.33 6.33 0 0 0 3 15.26 6.33 6.33 0 0 0 9.33 21.6a6.33 6.33 0 0 0 6.34-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-.86-.07z"/></svg>
                        <span>TikTok</span>
                    </button>
                    <span class="druk-copy-tip" role="status"></span>
                </span>
            @endif

            <button type="button" class="druk-tool-btn" data-print-article aria-label="Print this article">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span data-en="Print" data-dz="པར་བཏབ།">{{ $lang === 'dz' ? 'པར་བཏབ།' : 'Print' }}</span>
            </button>
        </div>

        @if(!empty($readMinutes))
            <span style="margin-inline-start:auto;font-size:0.75rem;font-weight:700;color:var(--maroon);">
                ⏱ {{ $readMinutes }} <span data-en="min read" data-dz="སྐར་མ།">{{ $lang === 'dz' ? 'སྐར་མ།' : 'min read' }}</span>
            </span>
        @endif
    </div>
    <span id="druk-share-url" class="visually-hidden">{{ url()->current() }}</span>
@endif
