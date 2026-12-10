@php
    $tickerStories = breakingnews();
    if ($tickerStories->isEmpty()) {
        $tickerStories = popularsnews();
    }
    $lang = session('druk_locale', 'dz');
@endphp
@if($tickerStories->isNotEmpty())
<section class="druk-ticker-bar" aria-label="Breaking news ticker">
    <div class="druk-container druk-ticker-inner">
        <div class="druk-ticker-badge">
            <span class="druk-ticker-dot live-dot" aria-hidden="true"></span>
            @php
                $breakEn = newsroomSetting('label_breaking_en', 'BREAKING');
                $breakDz = newsroomSetting('label_breaking_dz', 'གསར་འགྱུར་གལ་ཆེན།');
            @endphp
            <span data-en="{{ $breakEn }}" data-dz="{{ $breakDz }}">{{ $lang === 'dz' ? $breakDz : $breakEn }}</span>
            <span class="font-dz hidden-sm" data-no-translate>གནས་ཚུལ།</span>
        </div>

        <div class="druk-ticker-stage">
            @foreach($tickerStories->values() as $idx => $tickerItem)
                @php
                    $slug = $tickerItem->news_categoryslug ? strtolower($tickerItem->news_categoryslug) : 'national-news';
                    $url = Route::has($slug . '.details')
                        ? route($slug . '.details', ['id' => $tickerItem->id, 'slug' => \Illuminate\Support\Str::slug($tickerItem->title)])
                        : url('/');
                @endphp
                <p class="druk-ticker-text fade-up" data-ticker-item {{ $idx > 0 ? 'hidden' : '' }}>
                    <span style="color:var(--gold);margin-right:0.4rem;">◆</span>
                    <a href="{{ $url }}"
                       data-en="{{ $tickerItem->title }}"
                       data-dz="{{ $tickerItem->dzongkha_title ?: $tickerItem->title }}">
                        {{ $lang === 'dz' && !empty($tickerItem->dzongkha_title) ? $tickerItem->dzongkha_title : $tickerItem->title }}
                    </a>
                </p>
            @endforeach

            <span id="druk-ticker-counter" class="druk-ticker-count">1 / {{ $tickerStories->count() }}</span>

            <div class="druk-ticker-controls">
                <button type="button" id="druk-ticker-prev" class="druk-ticker-btn" aria-label="Previous breaking headline">‹</button>
                <button type="button" id="druk-ticker-next" class="druk-ticker-btn" aria-label="Next breaking headline">›</button>
            </div>
        </div>
    </div>
</section>
@endif
