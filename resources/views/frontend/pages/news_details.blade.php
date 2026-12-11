@extends('frontend.master')

@section('meta_content')
    @php $leadImg = asset(primaryArticleImage($getnews->image, 'public/uploads/images/bhutan/hero-dzong.webp')); @endphp
    <meta name="keywords" content="{{ $getnews->meta_keyword }}">
    <meta name="title" content="{{ $getnews->title }}">
    <meta name="description" content="{{ $getnews->meta_description ?: $getnews->summary }}">
    <meta name="author" content="{{ $getnews->reporter_name }}">
    <meta property="og:title" content="{{ $getnews->title }}">
    <meta property="og:description" content="{{ $getnews->meta_description ?: $getnews->summary }}">
    <meta property="og:image" content="{{ $leadImg }}">
@endsection

@section('title', $getnews->title . ' — Gyalchi Sarshog')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $catSlug = strtolower(trim($getnews->news_categoryslug ?: 'national-news'));
    $catUrl = Route::has($catSlug) ? route($catSlug, [$getnews->news_category]) : (Route::has('desk.category') ? route('desk.category', [$catSlug]) : route('home'));
    $isEnglishDesk = str_contains(strtolower((string) ($getnews->news_category ?? '')), 'english') || str_contains($catSlug, 'english');
    $leadImg = asset(primaryArticleImage($getnews->image, 'public/uploads/images/bhutan/hero-dzong.webp'));
    $articleUrl = function ($item, $fallbackSlug = null) {
        $slug = !empty($item->news_categoryslug) ? strtolower($item->news_categoryslug) : ($fallbackSlug ?: 'national-news');
        return Route::has($slug . '.details')
            ? route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)])
            : url('/');
    };
    $storyHref = url()->current();
    $tagItems = collect(explode(',', (string) $getnews->tags))->map(fn($t) => trim($t))->filter()->unique()->values();
@endphp

<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ $catUrl }}" style="color:var(--maroon);font-weight:700;" data-en="{{ $getnews->news_category }}" data-dz="{{ $getnews->news_category_dz ?: $getnews->news_category }}">{{ $lang === 'dz' && !empty($getnews->news_category_dz) ? $getnews->news_category_dz : $getnews->news_category }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="{{ \Illuminate\Support\Str::limit($getnews->title, 55) }}" data-dz="{{ \Illuminate\Support\Str::limit($getnews->dzongkha_title ?: $getnews->title, 55) }}">{{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($getnews->dzongkha_title) ? $getnews->dzongkha_title : $getnews->title, 55) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:clamp(1.15rem,2.6vw,1.85rem);">
            <div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;margin-bottom:0.75rem;">
                <span class="druk-badge-gold" data-en="{{ strtoupper($getnews->news_category) }}" data-dz="{{ $getnews->news_category_dz ?: strtoupper($getnews->news_category) }}">{{ $lang === 'dz' ? ($getnews->news_category_dz ?: $getnews->news_category) : strtoupper($getnews->news_category) }}</span>
                @if(!empty($getnews->news_subcategory))
                    <span style="font-size:0.74rem;font-weight:700;color:var(--muted);">• {{ $getnews->news_subcategory }}</span>
                @endif
                @if(!empty($getnews->location))
                    <span style="font-size:0.75rem;font-weight:800;color:var(--maroon);">📍 {{ $getnews->location }}</span>
                @endif
                @if(!empty($getnews->translation_reviewed))
                    <span style="font-size:0.68rem;font-weight:800;background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;border-radius:9999px;padding:0.15rem 0.55rem;" data-en="✓ Editorial English Verified" data-dz="✓ རྩོམ་སྒྲིག་དག་བཅོས་ཟིན།">{{ $lang === 'dz' ? '✓ རྩོམ་སྒྲིག་དག་བཅོས་ཟིན།' : '✓ Editorial English Verified' }}</span>
                @endif
            </div>

            <h2 class="font-display" style="font-size:clamp(1.25rem,2.15vw,1.72rem);line-height:1.32;margin:0;color:var(--maroon-deep);"
                data-en="{{ $getnews->title }}"
                data-dz="{{ $getnews->dzongkha_title ?: $getnews->title }}">
                {{ $lang === 'dz' && !empty($getnews->dzongkha_title) ? $getnews->dzongkha_title : $getnews->title }}
            </h2>

            <div style="display:flex;flex-wrap:wrap;gap:0.85rem 1.15rem;font-size:0.82rem;color:var(--muted);padding-block:0.85rem;margin-block:0.85rem;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
                <span>✍ <span data-en="By" data-dz="གསར་འགོད་པ།">{{ $lang === 'dz' ? 'གསར་འགོད་པ།' : 'By' }}</span> <strong>{{ $getnews->reporter_name }}</strong></span>
                <span>🕒 {{ $getnews->date ? date('d M Y', strtotime($getnews->date)) : 'Published' }}</span>
                <span>👁 {{ number_format((int) $getnews->viewers) }} <span data-en="reads" data-dz="ཀློག་གྲངས།">{{ $lang === 'dz' ? 'ཀློག་གྲངས།' : 'reads' }}</span></span>
            </div>

            {{-- Accessible Reading Toolbar (Progress Bar, Font Scale, Bookmark, Copy Link, Print) --}}
            @include('frontend.partials._reading_toolbar', [
                'bookmarkId' => $getnews->id,
                'bookmarkTitle' => $getnews->title,
                'bookmarkUrl' => $storyHref,
                'readMinutes' => $readMinutes,
            ])

            {{-- Lead Article Photo (Full Natural Proportion with Rounded Corners) --}}
            <figure style="margin:0 0 1.35rem;border-radius:0.65rem;overflow:hidden;border:1px solid var(--line);">
                <img src="{{ $leadImg }}" alt="{{ $getnews->title }}" fetchpriority="high" loading="eager" style="display:block;width:100%;height:auto;border-radius:0.65rem;">
            </figure>

            {{-- Bilingual Key Takeaways Card --}}
            @if(newsroomFeature('enable_article_reading_tools', true) && (!empty($getnews->summary) || !empty($getnews->dzongkha_summary)))
                <aside class="druk-takeaways-box" aria-label="Article key takeaways">
                    <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);text-transform:uppercase;"
                         data-en="Key Takeaways"
                         data-dz="གནད་དོན་གཙོ་བོ།">
                        {{ $lang === 'dz' ? 'གནད་དོན་གཙོ་བོ།' : 'Key Takeaways' }}
                    </div>
                    <p style="margin:0.45rem 0 0;font-size:1rem;font-weight:600;color:var(--ink);line-height:1.75;"
                       data-en="{{ $getnews->summary ?: $getnews->dzongkha_summary }}"
                       data-dz="{{ $getnews->dzongkha_summary ?: $getnews->summary }}">
                        {{ $lang === 'dz' && !empty($getnews->dzongkha_summary) ? $getnews->dzongkha_summary : ($getnews->summary ?: $getnews->dzongkha_summary) }}
                    </p>
                </aside>
            @endif

            {{-- Full Dynamic Article Prose (Authentic Dzongkha First, Reviewed English or Dz->En Translation) --}}
            @php
                $hasSeparateReviewedEnglish = !empty($getnews->dzongkha_description)
                    && !empty($getnews->description)
                    && (!empty($getnews->translation_reviewed) || trim(strip_tags((string) $getnews->description)) !== trim(strip_tags((string) $getnews->dzongkha_description)));
            @endphp
            <div id="druk-article-body" class="druk-prose-rich" data-reading-scale="md">
                @if($isEnglishDesk)
                    <div data-no-translate>
                        {!! $getnews->description ?: $getnews->dzongkha_description !!}
                    </div>
                @elseif($hasSeparateReviewedEnglish)
                    <div data-article-lang="dz" class="font-dz" {{ $lang === 'en' ? 'hidden' : '' }}>
                        {!! $getnews->dzongkha_description !!}
                    </div>
                    <div data-article-lang="en" {{ $lang !== 'en' ? 'hidden' : '' }}>
                        {!! $getnews->description !!}
                    </div>
                @elseif(!empty($getnews->dzongkha_description))
                    <div data-article-lang="dz" class="font-dz">
                        {!! $getnews->dzongkha_description !!}
                    </div>
                @else
                    {!! $getnews->description !!}
                @endif
            </div>

            {{-- Dynamic Story Topic Tags --}}
            @if($tagItems->isNotEmpty())
                <div class="druk-tag-row" aria-label="Article topics">
                    @foreach($tagItems as $tag)
                        <a href="{{ route('search', ['search' => $tag]) }}" class="druk-tag-chip"># {{ $tag }}</a>
                    @endforeach
                </div>
            @endif

            {{-- Admin Dynamic Share Bar --}}
            @include('frontend.partials._share_bar', ['shareUrl' => $storyHref, 'shareTitle' => $getnews->title])

            {{-- Dynamic Correspondent / Author Profile Card --}}
            @if(newsroomFeature('enable_article_author_box', true))
                <section class="druk-author-card" aria-label="About the correspondent">
                    <div class="druk-avatar-monogram" style="background:var(--gold);color:#1A120E;" aria-hidden="true">
                        {{ strtoupper(substr(trim((string) $getnews->reporter_name), 0, 1)) ?: 'D' }}
                    </div>
                    <div style="flex:1 1 220px;min-width:0;">
                        <div style="font-size:0.68rem;letter-spacing:0.16em;color:var(--gold-light);font-weight:800;text-transform:uppercase;" data-en="CORRESPONDENT PROFILE" data-dz="གསར་འགོད་པའི་ངོ་སྤྲོད།">{{ $lang === 'dz' ? 'གསར་འགོད་པའི་ངོ་སྤྲོད།' : 'CORRESPONDENT PROFILE' }}</div>
                        <h3 class="font-display" style="margin:0.15rem 0 0;font-size:1.25rem;color:#FFFFFF;">{{ $getnews->reporter_name }}</h3>
                        <p style="margin:0.25rem 0 0;font-size:0.82rem;color:rgba(255,255,255,0.82);" data-en="{{ $getnews->reporter_beat ?: 'National & District Correspondent' }} • 📍 {{ $getnews->reporter_bureau ?: ($getnews->location ?: 'Thimphu') }} • {{ $reporterArticleCount }} published dispatches" data-dz="རྒྱལ་ཡོངས་དང་རྫོང་ཁག་གསར་འགོད་པ། • 📍 {{ $getnews->reporter_bureau ?: ($getnews->location ?: 'Thimphu') }} • གནས་ཚུལ་ {{ $reporterArticleCount }} སྤེལ་ཡོད།">
                            {{ $lang === 'dz' ? ('རྒྱལ་ཡོངས་དང་རྫོང་ཁག་གསར་འགོད་པ། • 📍 ' . ($getnews->reporter_bureau ?: ($getnews->location ?: 'Thimphu')) . ' • གནས་ཚུལ་ ' . $reporterArticleCount . ' སྤེལ་ཡོད།') : (($getnews->reporter_beat ?: 'National & District Correspondent') . ' • 📍 ' . ($getnews->reporter_bureau ?: ($getnews->location ?: 'Thimphu')) . ' • ' . $reporterArticleCount . ' published dispatches') }}
                        </p>
                    </div>
                </section>
            @endif

            {{-- Previous & Next Dispatch Navigation --}}
            @if($prevStory || $nextStory)
                <nav class="druk-prev-next-grid" aria-label="Adjacent dispatches">
                    @if($prevStory)
                        <a href="{{ $articleUrl($prevStory) }}" class="druk-prev-next-card">
                            <span style="font-size:0.68rem;font-weight:900;color:var(--maroon);text-transform:uppercase;" data-en="← PREVIOUS STORY" data-dz="← སྔོན་གྱི་གནས་ཚུལ།">← PREVIOUS STORY</span>
                            <strong class="font-display" style="font-size:0.96rem;line-height:1.28;" data-en="{{ $prevStory->title }}" data-dz="{{ $prevStory->dzongkha_title ?: $prevStory->title }}">{{ $lang === 'dz' && !empty($prevStory->dzongkha_title) ? $prevStory->dzongkha_title : $prevStory->title }}</strong>
                        </a>
                    @endif
                    @if($nextStory)
                        <a href="{{ $articleUrl($nextStory) }}" class="druk-prev-next-card" style="text-align:right;">
                            <span style="font-size:0.68rem;font-weight:900;color:var(--maroon);text-transform:uppercase;" data-en="NEXT STORY →" data-dz="རྗེས་མའི་གནས་ཚུལ། →">NEXT STORY →</span>
                            <strong class="font-display" style="font-size:0.96rem;line-height:1.28;" data-en="{{ $nextStory->title }}" data-dz="{{ $nextStory->dzongkha_title ?: $nextStory->title }}">{{ $lang === 'dz' && !empty($nextStory->dzongkha_title) ? $nextStory->dzongkha_title : $nextStory->title }}</strong>
                        </a>
                    @endif
                </nav>
            @endif

            {{-- Admin Dynamic End-of-Article Briefing Callout --}}
            @if(newsroomFeature('enable_article_cta_newsletter', true) && newsroomFeature('enable_newsletter', true))
                <div class="druk-rate-box" style="margin-top:1.5rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
                    <div style="flex:1 1 260px;min-width:0;">
                        <div class="druk-kicker" data-en="MORNING BRIEFING" data-dz="ཞོགས་པའི་གསར་འཕྲིན།">{{ $lang === 'dz' ? 'ཞོགས་པའི་གསར་འཕྲིན།' : 'MORNING BRIEFING' }}</div>
                        <h3 class="font-display" style="font-size:1.25rem;margin:0.2rem 0 0;" data-voice-translate data-en="{{ newsroomSetting('article_newsletter_title', 'Stay ahead of every Bhutanese valley.') }}" data-dz="{{ newsroomSetting('article_newsletter_title_dz', 'འབྲུག་ཡུལ་གྱི་གནས་ཚུལ་དུས་ཐོག་ཐོབ།') }}">{{ $lang === 'dz' ? newsroomSetting('article_newsletter_title_dz', 'འབྲུག་ཡུལ་གྱི་གནས་ཚུལ་དུས་ཐོག་ཐོབ།') : newsroomSetting('article_newsletter_title', 'Stay ahead of every Bhutanese valley.') }}</h3>
                        <p style="font-size:0.84rem;color:var(--muted);margin:0.25rem 0 0;" data-voice-translate data-en="{{ newsroomSetting('article_newsletter_desc', 'Receive Gyalchi Sarshog morning bilingual briefing and downloadable PDF edition in your inbox.') }}" data-dz="{{ newsroomSetting('article_newsletter_desc_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག་གི་དྲོ་པའི་སྐད་གཉིས་གནས་ཚུལ་དང་གློག་རིག་ཚགས་པར་ཐོབ།') }}">{{ $lang === 'dz' ? newsroomSetting('article_newsletter_desc_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག་གི་དྲོ་པའི་སྐད་གཉིས་གནས་ཚུལ་དང་གློག་རིག་ཚགས་པར་ཐོབ།') : newsroomSetting('article_newsletter_desc', 'Receive Gyalchi Sarshog morning bilingual briefing and downloadable PDF edition in your inbox.') }}</p>
                    </div>
                    <a href="#newsletter" class="druk-btn-maroon" data-en="Subscribe Free" data-dz="རིན་མེད་མངགས་ཉོ།">{{ $lang === 'dz' ? 'རིན་མེད་མངགས་ཉོ།' : 'Subscribe Free' }}</a>
                </div>
            @endif

            {{-- Expanded More Stories From Same Desk + Cross-Desk Recommended --}}
            @if(newsroomFeature('enable_article_more_stories', true))
                @if($relatedgetsnews->isNotEmpty())
                    <section style="margin-top:2rem;padding-top:1.5rem;border-top:2px solid var(--line);" aria-label="Related desk stories">
                        <div class="druk-kicker" data-en="RELATED COVERAGE" data-dz="འབྲེལ་ཡོད་གནས་ཚུལ།">{{ $lang === 'dz' ? 'འབྲེལ་ཡོད་གནས་ཚུལ།' : 'RELATED COVERAGE' }}</div>
                        <h3 class="font-display" style="font-size:1.45rem;margin:0.25rem 0 1rem;" data-en="More from {{ $getnews->news_category }}" data-dz="{{ $getnews->news_category_dz ?: $getnews->news_category }} གསར་འགྱུར་གཞན།">{{ $lang === 'dz' ? (($getnews->news_category_dz ?: $getnews->news_category) . ' གསར་འགྱུར་གཞན།') : ('More from ' . $getnews->news_category) }}</h3>
                        <div class="druk-grid-cards">
                            @foreach($relatedgetsnews as $rel)
                                <a href="{{ $articleUrl($rel, $catSlug) }}" class="druk-card">
                                    <div class="druk-card-media">
                                        <img src="{{ asset(primaryArticleImage($rel->image, 'public/uploads/images/bhutan/mask-dance.webp')) }}" alt="{{ $rel->title }}" loading="lazy" width="380" height="200">
                                        @if(!empty($rel->location))
                                            <span class="druk-card-cat">{{ $rel->location }}</span>
                                        @endif
                                    </div>
                                    <div class="druk-card-body" style="padding:0.85rem;">
                                        <strong class="font-display" style="font-size:0.95rem;line-height:1.25;" data-en="{{ $rel->title }}" data-dz="{{ $rel->dzongkha_title ?: $rel->title }}">{{ $lang === 'dz' && !empty($rel->dzongkha_title) ? $rel->dzongkha_title : $rel->title }}</strong>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(isset($recommendedStories) && $recommendedStories->isNotEmpty())
                    <section style="margin-top:1.75rem;padding-top:1.35rem;border-top:1px solid var(--line);" aria-label="Recommended across Bhutan">
                        <div class="druk-kicker" data-en="ACROSS BHUTAN" data-dz="འབྲུག་ཡུལ་ཡོངས་ཀྱི་གནས་ཚུལ།">{{ $lang === 'dz' ? 'འབྲུག་ཡུལ་ཡོངས་ཀྱི་གནས་ཚུལ།' : 'ACROSS BHUTAN' }}</div>
                        <h3 class="font-display" style="font-size:1.3rem;margin:0.2rem 0 0.85rem;" data-en="Recommended Reading From Other Desks" data-dz="སྡེ་ཚན་གཞན་གྱི་གདམ་ཀ་གསར་འགྱུར།">{{ $lang === 'dz' ? 'སྡེ་ཚན་གཞན་གྱི་གདམ་ཀ་གསར་འགྱུར།' : 'Recommended Reading From Other Desks' }}</h3>
                        <div class="druk-grid-2">
                            @foreach($recommendedStories as $rec)
                                <a href="{{ $articleUrl($rec) }}" class="druk-subtile">
                                    <div class="druk-subtile-img">
                                        <img src="{{ asset(primaryArticleImage($rec->image, 'public/uploads/images/bhutan/rice-terraces.webp')) }}" alt="{{ $rec->title }}" loading="lazy" width="160" height="120">
                                    </div>
                                    <div style="min-width:0;">
                                        <div style="font-size:0.65rem;font-weight:900;color:var(--maroon);text-transform:uppercase;" data-en="{{ $rec->news_category }} • {{ $rec->location ?: 'Bhutan' }}" data-dz="{{ $rec->news_category_dz ?: $rec->news_category }} • {{ $rec->location ?: 'Bhutan' }}">{{ ($lang === 'dz' ? ($rec->news_category_dz ?: $rec->news_category) : $rec->news_category) }} • {{ $rec->location ?: 'Bhutan' }}</div>
                                        <strong class="font-display" style="font-size:0.9rem;line-height:1.25;display:block;margin-top:0.15rem;" data-en="{{ $rec->title }}" data-dz="{{ $rec->dzongkha_title ?: $rec->title }}">{{ $lang === 'dz' && !empty($rec->dzongkha_title) ? $rec->dzongkha_title : $rec->title }}</strong>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif

            {{-- Reader Comments --}}
            @if(newsroomFeature('enable_reader_comments', true))
                <section style="margin-top:2rem;padding-top:1.5rem;border-top:2px solid var(--line);" aria-label="Reader comments">
                    <h3 class="font-display" style="font-size:1.4rem;margin:0 0 1rem;">
                        <span data-en="Reader Voices" data-dz="ལྷག་མིའི་བསམ་འཆར།">{{ $lang === 'dz' ? 'ལྷག་མིའི་བསམ་འཆར།' : 'Reader Voices' }}</span> ({{ $newscomments->total() }})
                    </h3>

                    @if(session('comment_success'))
                        <div class="druk-alert-success" role="status">{{ session('comment_success') }}</div>
                    @endif

                    <div style="display:grid;gap:0.85rem;margin-bottom:1.5rem;">
                        @forelse($newscomments as $comment)
                            <div style="background:var(--paper);border:1px solid var(--line);border-radius:0.4rem;padding:0.9rem 1rem;">
                                <div style="display:flex;justify-content:space-between;font-size:0.78rem;color:var(--muted);">
                                    <strong style="color:var(--maroon);">{{ $comment->name }}</strong>
                                    <span>{{ optional($comment->created_at)->format('d M Y') }}</span>
                                </div>
                                <p style="margin:0.35rem 0 0;font-size:0.9rem;" data-voice-translate>{{ $comment->comment }}</p>
                                @if(!empty($comment->editor_reply))
                                    <div style="margin-top:0.65rem;border-left:4px solid var(--gold);background:#FFFFFF;padding:0.55rem 0.85rem;">
                                        <strong style="font-size:0.76rem;color:var(--maroon);" @if(empty($comment->replied_by)) data-en="Editor’s reply" data-dz="རྩོམ་སྒྲིག་པའི་ལན་གསལ།" @endif>{{ $comment->replied_by ?: ($lang === 'dz' ? 'རྩོམ་སྒྲིག་པའི་ལན་གསལ།' : 'Editor’s reply') }}</strong>
                                        <p style="margin:0.2rem 0 0;font-size:0.85rem;" data-voice-translate>{{ $comment->editor_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p style="font-size:0.86rem;color:var(--muted);margin:0;" data-en="Be the first reader to comment on this report." data-dz="གསར་ཤོག་འདི་ལུ་ ཧེ་མ་ར་ བསམ་འཆར་བཀོད།">{{ $lang === 'dz' ? 'གསར་ཤོག་འདི་ལུ་ ཧེ་མ་ར་ བསམ་འཆར་བཀོད།' : 'Be the first reader to comment on this report.' }}</p>
                        @endforelse
                    </div>

                    <form action="{{ route('news.comment', $getnews->id) }}" method="POST" style="background:var(--paper);border:1px solid var(--line);border-radius:0.45rem;padding:1.15rem;">
                        @csrf
                        <strong style="display:block;margin-bottom:0.75rem;color:var(--maroon);" data-en="Add a comment" data-dz="བསམ་འཆར་བཀོད་གནང་།">{{ $lang === 'dz' ? 'བསམ་འཆར་བཀོད་གནང་།' : 'Add a comment' }}</strong>
                        <div class="druk-tip-inputs" style="margin-bottom:0.65rem;">
                            <div>
                                <label for="comment-name" class="visually-hidden" data-en="Your Name" data-dz="ཁྱོད་ཀྱི་མིང་།">{{ $lang === 'dz' ? 'ཁྱོད་ཀྱི་མིང་།' : 'Your Name' }}</label>
                                <input type="text" id="comment-name" name="name" required class="druk-input" data-en-placeholder="Your Name" data-dz-placeholder="ཁྱོད་ཀྱི་མིང་།" placeholder="{{ $lang === 'dz' ? 'ཁྱོད་ཀྱི་མིང་།' : 'Your Name' }}">
                            </div>
                            <div>
                                <label for="comment-email" class="visually-hidden" data-en="Your Email" data-dz="གློག་འཕྲིན་ཁ་བྱང་།">{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Your Email' }}</label>
                                <input type="email" id="comment-email" name="email" required class="druk-input" data-en-placeholder="Your Email" data-dz-placeholder="གློག་འཕྲིན་ཁ་བྱང་།" placeholder="{{ $lang === 'dz' ? 'གློག་འཕྲིན་ཁ་བྱང་།' : 'Your Email' }}">
                            </div>
                        </div>
                        <div style="margin-bottom:0.65rem;">
                            <label for="comment-text" class="visually-hidden" data-en="Your Comment" data-dz="བསམ་འཆར།">{{ $lang === 'dz' ? 'བསམ་འཆར།' : 'Your Comment' }}</label>
                            <textarea id="comment-text" name="comment" required class="druk-input" style="min-height:86px;padding-top:0.55rem;" data-en-placeholder="Share your perspective..." data-dz-placeholder="ཁྱོད་ཀྱི་བསམ་འཆར་འབྲི་གནང་།..." placeholder="{{ $lang === 'dz' ? 'ཁྱོད་ཀྱི་བསམ་འཆར་འབྲི་གནང་།...' : 'Share your perspective...' }}"></textarea>
                        </div>
                        <button type="submit" class="druk-btn-maroon" data-en="Publish Comment" data-dz="བསམ་འཆར་སྤེལ་གནང་།">{{ $lang === 'dz' ? 'བསམ་འཆར་སྤེལ་གནང་།' : 'Publish Comment' }}</button>
                    </form>
                </section>
            @endif
        </article>

        @include('frontend.partials._editorial_sidebar', [
            'sidebarTrending' => popularsnews()->take(5),
            'sidebarLatest' => $latestDispatches,
            'sidebarPoll' => $activePoll,
            'sidebarEpaper' => $bhutanEpapersList->first(),
            'sidebarAd' => $adSlot,
        ])
    </div>
</main>
@endsection
