@extends('frontend.master')

@section('title', ($blog->dzongkha_title ?: $blog->title) . ' — Druk Gi Khabar')

@section('main_content')
@php
    $lang = session('druk_locale', 'dz');
    $blogImg = asset(primaryArticleImage($blog->image, 'public/uploads/images/bhutan/mask-dance.webp'));
    $postHref = url()->current();
    $hasReviewedBlogEn = !empty($blog->dzongkha_description)
        && !empty($blog->description)
        && (!empty($blog->translation_reviewed) || trim(strip_tags((string) $blog->description)) !== trim(strip_tags((string) $blog->dzongkha_description)));
@endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li><span data-en="Essays &amp; Voices" data-dz="རྩོམ་རིག་དང་བསམ་འཆར།">{{ $lang === 'dz' ? 'རྩོམ་རིག་དང་བསམ་འཆར།' : 'Essays & Voices' }}</span></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" data-en="{{ \Illuminate\Support\Str::limit($blog->title, 50) }}" data-dz="{{ \Illuminate\Support\Str::limit($blog->dzongkha_title ?: $blog->title, 50) }}">{{ \Illuminate\Support\Str::limit($lang === 'dz' && !empty($blog->dzongkha_title) ? $blog->dzongkha_title : $blog->title, 50) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container">
    <div class="druk-article-layout">
        <article class="druk-panel-white" style="padding:clamp(1.15rem,2.6vw,1.85rem);">
            <span class="druk-badge-gold" data-en="{{ strtoupper($blog->category_name ?: 'ESSAY') }}" data-dz="རྩོམ་རིག་དང་བསམ་འཆར།">{{ $lang === 'dz' ? 'རྩོམ་རིག་དང་བསམ་འཆར།' : strtoupper($blog->category_name ?: 'ESSAY') }}</span>
            <h2 class="font-display" style="font-size:clamp(1.25rem,2.15vw,1.72rem);line-height:1.32;margin:0.65rem 0 0;color:var(--maroon-deep);"
                data-en="{{ $blog->title }}"
                data-dz="{{ $blog->dzongkha_title ?: $blog->title }}">
                {{ $lang === 'dz' && !empty($blog->dzongkha_title) ? $blog->dzongkha_title : $blog->title }}
            </h2>
            <div style="display:flex;flex-wrap:wrap;gap:1rem;font-size:0.82rem;color:var(--muted);padding-block:0.85rem;margin-block:0.85rem;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
                <span>✍ {{ $blog->author_name ?: 'Druk Editorial' }} ({{ $blog->author_location ?: 'Thimphu' }})</span>
                <span>🕒 {{ $blog->date ? date('d M Y', strtotime($blog->date)) : 'Featured Essay' }}</span>
            </div>

            @include('frontend.partials._reading_toolbar', [
                'readMinutes' => $readMinutes ?? 3,
            ])

            @if(newsroomFeature('enable_article_ads', true) && isset($adSlot) && !empty($adSlot->before_post_ads))
                <div style="margin-bottom:1.25rem;border:1px dashed var(--gold);border-radius:0.45rem;overflow:hidden;background:var(--paper);padding:0.5rem;text-align:center;">
                    <div class="druk-ad-label" style="margin-bottom:0.35rem;">— SPONSORED —</div>
                    {!! $adSlot->before_post_ads !!}
                </div>
            @endif

            <figure style="margin:0 0 1.25rem;border-radius:0.5rem;overflow:hidden;border:1px solid var(--line);aspect-ratio:16/9;">
                <img src="{{ $blogImg }}" alt="{{ $blog->title }}" fetchpriority="high" loading="eager" style="width:100%;height:100%;object-fit:cover;">
            </figure>

            @if(newsroomFeature('enable_article_reading_tools', true) && (!empty($blog->summary) || !empty($blog->dzongkha_summary)))
                <aside class="druk-takeaways-box" aria-label="Essay synopsis">
                    <div style="font-size:0.72rem;font-weight:900;letter-spacing:0.14em;color:var(--maroon);text-transform:uppercase;" data-en="Key Takeaways" data-dz="གནད་དོན་གཙོ་བོ།">
                        {{ $lang === 'dz' ? 'གནད་དོན་གཙོ་བོ།' : 'Key Takeaways' }}
                    </div>
                    <p style="margin:0.45rem 0 0;font-size:0.98rem;font-weight:600;color:var(--ink);line-height:1.7;"
                       data-en="{{ $blog->summary ?: $blog->dzongkha_summary }}"
                       data-dz="{{ $blog->dzongkha_summary ?: $blog->summary }}">{{ $lang === 'dz' && !empty($blog->dzongkha_summary) ? $blog->dzongkha_summary : ($blog->summary ?: $blog->dzongkha_summary) }}</p>
                </aside>
            @endif

            <div id="druk-article-body" class="druk-prose-rich" data-reading-scale="md">
                @if($hasReviewedBlogEn)
                    <div data-article-lang="dz" class="font-dz" {{ $lang === 'en' ? 'hidden' : '' }}>
                        {!! $blog->dzongkha_description !!}
                    </div>
                    <div data-article-lang="en" {{ $lang !== 'en' ? 'hidden' : '' }}>
                        {!! $blog->description !!}
                    </div>
                @elseif(!empty($blog->dzongkha_description))
                    <div data-article-lang="dz" class="font-dz">
                        {!! $blog->dzongkha_description !!}
                    </div>
                @else
                    {!! $blog->description !!}
                @endif
            </div>

            @if(newsroomFeature('enable_article_share', true))
                <div class="druk-share-bar">
                    <strong style="font-size:0.86rem;color:var(--maroon);">{{ newsroomSetting('article_share_label', 'Share this dispatch') }}</strong>
                    <div style="display:flex;flex-wrap:wrap;gap:0.45rem;">
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . $postHref) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">WhatsApp</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($postHref) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">Facebook</a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($blog->title) }}&url={{ urlencode($postHref) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" style="padding:0.3rem 0.72rem;font-size:0.74rem;">X / Twitter</a>
                    </div>
                </div>
            @endif

            @if(newsroomFeature('enable_article_author_box', true))
                <section class="druk-author-card" aria-label="Essay author profile">
                    <div class="druk-avatar-monogram" style="background:var(--gold);color:#1A120E;" aria-hidden="true">
                        {{ strtoupper(substr(trim((string) $blog->author_name), 0, 1)) ?: 'D' }}
                    </div>
                    <div style="flex:1 1 220px;min-width:0;">
                        <div style="font-size:0.68rem;letter-spacing:0.16em;color:var(--gold-light);font-weight:800;text-transform:uppercase;">ESSAYIST &amp; COLUMNIST</div>
                        <h3 class="font-display" style="margin:0.15rem 0 0;font-size:1.2rem;color:#FFFFFF;">{{ $blog->author_name ?: 'Druk Editorial' }}</h3>
                        <p style="margin:0.2rem 0 0;font-size:0.82rem;color:rgba(255,255,255,0.82);">
                            {{ $blog->author_beat ?: 'Opinion & Heritage Columns' }} • 📍 {{ $blog->author_location ?: 'Thimphu' }}
                        </p>
                    </div>
                </section>
            @endif

            @if(newsroomFeature('enable_article_more_stories', true) && $relatedBlogs->isNotEmpty())
                <section style="margin-top:2rem;padding-top:1.5rem;border-top:2px solid var(--line);" aria-label="More essays">
                    <div class="druk-kicker" data-en="MORE ESSAYS" data-dz="རྩོམ་སྒྲིག་གཞན།">MORE ESSAYS</div>
                    <h3 class="font-display" style="font-size:1.4rem;margin:0.25rem 0 1rem;" data-en="Continue Reading Columns" data-dz="རྩོམ་སྒྲིག་མུ་མཐུད་ཀློག་པ།">Continue Reading Columns</h3>
                    <div class="druk-grid-cards">
                        @foreach($relatedBlogs as $relBlog)
                            <a href="{{ route('blog.details', ['id' => $relBlog->id, 'slug' => \Illuminate\Support\Str::slug($relBlog->title)]) }}" class="druk-card">
                                <div class="druk-card-media" style="height:8.5rem;">
                                    <img src="{{ asset(primaryArticleImage($relBlog->image, 'public/uploads/images/bhutan/mask-dance.webp')) }}" alt="{{ $relBlog->title }}" loading="lazy" width="380" height="200">
                                </div>
                                <div class="druk-card-body" style="padding:0.85rem;">
                                    <div style="font-size:0.7rem;color:var(--maroon);font-weight:800;">{{ $relBlog->author_name ?: 'Editorial' }}</div>
                                    <strong class="font-display" style="font-size:0.95rem;line-height:1.25;margin-top:0.2rem;display:block;" data-en="{{ $relBlog->title }}" data-dz="{{ $relBlog->dzongkha_title ?: $relBlog->title }}">{{ $lang === 'dz' && !empty($relBlog->dzongkha_title) ? $relBlog->dzongkha_title : $relBlog->title }}</strong>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>

        @include('frontend.partials._editorial_sidebar', [
            'sidebarLatest' => $latestDispatches ?? breakingnews()->take(5),
            'sidebarPoll' => $activePoll ?? activePoll(),
            'sidebarEpaper' => isset($bhutanEpapersList) ? $bhutanEpapersList->first() : bhutanEpapers()->first(),
            'sidebarAd' => $adSlot ?? advertisement(),
        ])
    </div>
</main>
@endsection
