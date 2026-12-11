@extends('frontend.master')

@section('title', $epaper->title . ' — e-Paper Reader')

@section('main_content')
@php $lang = session('druk_locale', 'dz'); @endphp
<nav aria-label="Breadcrumb" class="druk-breadcrumb">
    <div class="druk-container">
        <ol>
            <li><a href="{{ route('home') }}" style="color:var(--maroon);font-weight:700;" data-en="Home" data-dz="མདུན་ཤོག">{{ $lang === 'dz' ? 'མདུན་ཤོག' : 'Home' }}</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('epaper.subscribe') }}" style="color:var(--maroon);font-weight:700;" data-en="e-Paper" data-dz="གློག་རིག་ཚགས་པར།">{{ $lang === 'dz' ? 'གློག་རིག་ཚགས་པར།' : 'e-Paper' }}</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">{{ \Illuminate\Support\Str::limit($epaper->title, 50) }}</li>
        </ol>
    </div>
</nav>

<main class="druk-container" style="padding-block:1.5rem 2.75rem;">
    <div class="druk-panel-white">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.85rem;margin-bottom:1rem;padding-bottom:0.85rem;border-bottom:1px solid var(--line);">
            <div>
                <span class="druk-badge-gold" data-en="{{ $epaper->edition_label ?: 'E-PAPER' }} • {{ optional($epaper->edition_date)->format('d M Y') }} • {{ $epaper->pages_count }} PAGES" data-dz="{{ $epaper->edition_label ?: 'གློག་རིག་ཚགས་པར།' }} • {{ optional($epaper->edition_date)->format('d M Y') }} • ཤོག་ལེབ་ {{ $epaper->pages_count }}">
                    {{ $lang === 'dz' ? (($epaper->edition_label ?: 'གློག་རིག་ཚགས་པར།') . ' • ' . optional($epaper->edition_date)->format('d M Y') . ' • ཤོག་ལེབ་ ' . $epaper->pages_count) : (($epaper->edition_label ?: 'E-PAPER') . ' • ' . optional($epaper->edition_date)->format('d M Y') . ' • ' . $epaper->pages_count . ' PAGES') }}
                </span>
                <h1 class="font-display" style="font-size:clamp(1.2rem,2vw,1.65rem);margin:0.4rem 0 0;" data-en="{{ $epaper->title }}" data-dz="{{ $epaper->dzongkha_title ?: $epaper->title }}">
                    {{ $lang === 'dz' && !empty($epaper->dzongkha_title) ? $epaper->dzongkha_title : $epaper->title }}
                </h1>
            </div>
            <div style="display:flex;gap:0.55rem;flex-wrap:wrap;">
                <a href="{{ route('epaper.stream', $epaper->id) }}" target="_blank" rel="noopener noreferrer" class="druk-pill" data-en="Open Full Tab ↗" data-dz="ངོས་གཞན་ནང་ཁ་ཕྱེ། ↗">{{ $lang === 'dz' ? 'ངོས་གཞན་ནང་ཁ་ཕྱེ། ↗' : 'Open Full Tab ↗' }}</a>
                <a href="{{ route('epaper.download', $epaper->id) }}" class="druk-btn-maroon" data-en="Download PDF Edition" data-dz="PDF ཕབ་ལེན།">{{ $lang === 'dz' ? 'PDF ཕབ་ལེན།' : 'Download PDF Edition' }}</a>
            </div>
        </div>

        @if(!empty($epaper->pdf_path) && file_exists(base_path($epaper->pdf_path)))
            <div style="border:1px solid var(--line);border-radius:0.45rem;overflow:hidden;background:#1B1210;">
                <iframe src="{{ route('epaper.stream', $epaper->id) }}#toolbar=1"
                        title="{{ $epaper->title }}"
                        style="width:100%;height:78dvh;min-height:540px;border:0;display:block;"></iframe>
            </div>
        @else
            <div style="padding:2rem;text-align:center;background:var(--paper);border-radius:0.45rem;">
                <p style="margin:0;color:var(--muted);">PDF file is not yet attached to this edition.</p>
            </div>
        @endif
    </div>
</main>
@endsection
