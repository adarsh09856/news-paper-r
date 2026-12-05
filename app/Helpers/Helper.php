<?php

//create function for breaking news

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use \App\Models\Theme;
use \App\Models\News;
use \App\Models\Photogallery;
use \App\Models\Newscategory;
use \App\Models\Settings;
use \App\Models\Seooptimization;
use App\Models\Socialshare;

function imageUpload($image, $imageDirectory, $existFileUrl=null,$name=null)
{
    if ($image)
    {
        if (file_exists($existFileUrl))
        {
            unlink($existFileUrl);
        }
        $fileName = $name.'.'.$image->getClientOriginalExtension();
        //$fileName = $image;
        $image->move($imageDirectory, $fileName);
        $fileUrl = $imageDirectory.$fileName;
    } else {
        if (isset($existFileUrl))
        {
            $fileUrl = $existFileUrl;
        } else {
            $fileUrl = '';
        }
    }
    return $fileUrl;
}
function breakingnews(){
    $breakingnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
        ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
        ->select('news.id','news.title','news.dzongkha_title','news.date','news.created_at','newscategories.name as news_category','newscategories.dzongkha_name as news_category_dz','newscategories.slug as news_categoryslug')
        ->where('news.breaking_news',1)
        ->where('news.status',1)
        ->orderByDesc('news.date')
        ->orderByDesc('news.id')
        ->limit(10)
        ->get();
    return $breakingnews;
}
function popularsnews(){
    $popularsnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
        ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
        ->join('users','news.reporter_id','=','users.id')
        ->select('news.id','news.title','news.dzongkha_title','news.dzongkha_summary','news.image','news.date','news.viewers','newscategories.name as news_category','newscategories.dzongkha_name as news_category_dz','newscategories.slug as news_categoryslug',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name"))
        ->where('news.status',1)
        ->orderByDesc('news.viewers')
        ->limit(6)
        ->get();
    return $popularsnews;
}
function newscategories(){
    try {
        if (! Schema::hasTable('newscategories')) {
            return collect();
        }

        return Newscategory::where('type','news')
            ->orderByRaw('CASE WHEN dzongkha_name IS NOT NULL AND dzongkha_name != "" THEN 0 ELSE 1 END')
            ->orderBy('id')
            ->get();
    } catch (Throwable) {
        return collect();
    }
}
function photogalleries(){
    $photogalleries = Photogallery::where('status',1)
        ->select('id','image')
        ->orderByDesc('id')
        ->limit(6)
        ->get();
    return $photogalleries ;
}
function settings(){
    $settings = Settings::first();
    return $settings;
}
function seooptimization(){
    $seooptimization = Seooptimization::first();
    return $seooptimization ;
}
function advertisement() {
    $advertisement = \App\Models\Advertisement::latest()->first();
    return $advertisement ;
}
function googleanalytics() {
    $googleanalytics = \App\Models\Googleanalytic::latest()->get();
    return $googleanalytics ;
}
function home() {
    $home = Newscategory::where('type','home')->value('name');
    return $home ;
}
function contactus() {
    $contactus = Newscategory::where('type','contact')->value('name');
    return $contactus ;
}
function socials(){
    $socials = Socialshare::take(5)->get();
    return $socials;
}
function headers(){
    $header = \App\Models\Header::where('status',1)->where('is_active',1)->first();
    return $header;
}
function menu(){
    $menu = \App\Models\Menu::where('status',1)->where('is_active',1)->first();
    return $menu;
}
function footer(){
    $footer = \App\Models\Footer::where('status',1)->where('is_active',1)->first();
    return $footer;
}
function companies(){
    $companies = \App\Models\Company::where('status',1)->first();
    return $companies;
}
function themeActivation(){
    try {
        if (Schema::hasTable('themes')) {
            return Theme::where('is_active',1)->first();
        }
    } catch (Throwable) {
        return null;
    }

    return null;
}

function newsroomSettingsAll(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $defaults = [
        'masthead_dz' => 'འབྲུག་གི་གནས་ཚུལ།',
        'masthead_en' => 'DRUK GI KHABAR',
        'tagline_en' => 'Truth • Culture • Gross National Happiness',
        'tagline_dz' => 'བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།',
        'masthead_location' => 'THIMPHU • BHUTAN',
        'edition_volume' => 'Vol. 12 • Issue 214',
        'sunrise_time' => 'Sunrise 6:42 AM',
        'weather_thimphu' => '8°C',
        'weather_paro' => '9°C',
        'weather_punakha' => '14°C',
        'weather_bumthang' => '5°C',
        'weather_condition' => 'Clear morning',
        'editor_name' => 'Dorji Wangchuk',
        'editor_role' => 'Editor-in-Chief',
        'editor_initial' => 'D',
        'editor_title' => 'A paper that listens first',
        'editor_quote' => '“Good journalism begins in the village, the classroom and the market — not only in the capital.”',
        'editor_body' => 'Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.',
        'top_sponsor_kicker' => 'BHUTAN • JOURNEY • TRUST',
        'top_sponsor_title' => 'Fly with the colours of home.',
        'top_sponsor_subtitle' => 'A premium placement for a Bhutanese brand. 300 × 250 • Thimphu',
        'bottom_sponsor_1_title' => 'Banking that grows with Bhutan.',
        'bottom_sponsor_1_desc' => 'A calm, trusted space for a national financial brand.',
        'bottom_sponsor_2_title' => 'Taste the highlands.',
        'bottom_sponsor_2_desc' => 'A bright placement for Bhutanese food, craft and travel.',
        'enable_breaking_ticker' => '1',
        'enable_reader_polls' => '1',
        'enable_news_tips' => '1',
        'enable_epaper_section' => '1',
        'enable_live_video' => '1',
        'enable_reader_comments' => '1',
        'enable_newsletter' => '1',
        'maintenance_banner' => '',
    ];

    try {
        if (Schema::hasTable('newsroom_settings')) {
            $stored = \App\Models\NewsroomSetting::pluck('value', 'key')->toArray();
            $cache = array_merge($defaults, $stored);
            return $cache;
        }
    } catch (Throwable) {
        // Fallback safely during pre-migration boot
    }

    $cache = $defaults;
    return $cache;
}

function newsroomSetting(string $key, $default = null)
{
    $all = newsroomSettingsAll();
    return $all[$key] ?? $default;
}

function newsroomFeature(string $key, bool $default = true): bool
{
    $val = newsroomSetting($key, $default ? '1' : '0');
    return filter_var($val, FILTER_VALIDATE_BOOLEAN);
}

function primaryArticleImage($imageField, string $fallback = 'public/uploads/images/bhutan/hero-dzong.webp'): string
{
    if (is_string($imageField) && $imageField !== '') {
        $decoded = json_decode($imageField, true);
        if (is_array($decoded) && !empty($decoded[0]) && file_exists(base_path($decoded[0]))) {
            return $decoded[0];
        }
        if (!is_array($decoded) && file_exists(base_path($imageField))) {
            return $imageField;
        }
    } elseif (is_array($imageField) && !empty($imageField[0]) && file_exists(base_path($imageField[0]))) {
        return $imageField[0];
    }

    return $fallback;
}

function bhutanEvents()
{
    try {
        if (Schema::hasTable('bhutan_events')) {
            return \App\Models\BhutanEvent::where('status', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }
    } catch (Throwable) {
        return collect();
    }

    return collect();
}

function bhutanEpapers()
{
    try {
        if (Schema::hasTable('epapers')) {
            return \App\Models\Epaper::where('status', true)
                ->orderByDesc('edition_date')
                ->orderByDesc('id')
                ->get();
        }
    } catch (Throwable) {
        return collect();
    }

    return collect();
}

function activePoll()
{
    try {
        if (Schema::hasTable('polls') && Schema::hasTable('poll_options')) {
            return \App\Models\Poll::with('options')
                ->where('is_active', true)
                ->latest('id')
                ->first();
        }
    } catch (Throwable) {
        return null;
    }

    return null;
}

function recentNewsroomTipsCount(): int
{
    try {
        if (Schema::hasTable('news_tips')) {
            return (int) \App\Models\NewsTip::where('status', 'new')->count();
        }
    } catch (Throwable) {
        return 0;
    }

    return 0;
}

function recordNewsroomAudit(string $action, ?string $targetType = null, $targetId = null, ?string $details = null): void
{
    try {
        if (! Schema::hasTable('newsroom_audit_logs')) {
            return;
        }
        $user = auth()->user();
        \App\Models\NewsroomAuditLog::create([
            'user_id' => $user ? $user->id : null,
            'user_name' => $user ? trim($user->first_name . ' ' . $user->last_name) : 'System',
            'role_name' => $user && method_exists($user, 'roleLabel') ? $user->roleLabel() : 'Guest',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId !== null ? (string) $targetId : null,
            'details' => $details,
            'ip_address' => request() ? request()->ip() : null,
        ]);
    } catch (Throwable) {
        // Non-blocking audit logging
    }
}

function drukAutoTranslateBatch(array $texts, string $target = 'dz'): array
{
    $safeTarget = $target === 'dz' ? 'dz' : 'en';
    $pair = $safeTarget === 'dz' ? 'en|dz' : 'dz|en';

    $parsed = [];
    $resolved = [];
    $missingChunks = [];

    foreach ($texts as $idx => $raw) {
        $text = (string) $raw;
        if (! preg_match('/^(\s*)(.*?)(\s*)$/us', $text, $ws)) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }
        $lead = $ws[1];
        $core = trim($ws[2]);
        $trail = $ws[3];

        if ($core === '' || preg_match('/^[\d\s\.,\-\+\:%•◆►▶‹›←→↑↓\|\(\)\/°]+$/u', $core)) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }
        if (filter_var($core, FILTER_VALIDATE_EMAIL) || str_starts_with($core, 'http://') || str_starts_with($core, 'https://')) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }

        $hasTibetan = (bool) preg_match('/[\x{0F00}-\x{0FFF}]/u', $core);
        $hasLatin = (bool) preg_match('/[A-Za-z]{2,}/', $core);
        if (($safeTarget === 'dz' && ! $hasLatin) || ($safeTarget === 'en' && ! $hasTibetan)) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }

        // Split text safely into <=380 char chunks on sentence boundaries to stay inside API bounds
        $segments = preg_split('/(?<=[\.\!\?\;\:\n\x{0F0D}\x{0F0E}])\s+/u', $core) ?: [$core];
        $chunks = [];
        $buf = '';
        foreach ($segments as $seg) {
            if (mb_strlen($buf . ' ' . $seg) > 380 && $buf !== '') {
                $chunks[] = trim($buf);
                $buf = $seg;
            } else {
                $buf = trim($buf . ' ' . $seg);
            }
        }
        if ($buf !== '') {
            $chunks[] = $buf;
        }

        $chunkKeys = [];
        foreach ($chunks as $chunk) {
            if (mb_strlen($chunk) > 420) {
                $chunk = mb_substr($chunk, 0, 420);
            }
            $cacheKey = 'druk_tr_v1_' . str_replace('|', '_', $pair) . '_' . md5($chunk);
            $chunkKeys[] = ['key' => $cacheKey, 'src' => $chunk];
            if (! array_key_exists($cacheKey, $resolved)) {
                $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
                if (is_string($cached) && $cached !== '') {
                    $resolved[$cacheKey] = $cached;
                } else {
                    $missingChunks[$cacheKey] = $chunk;
                }
            }
        }

        $parsed[$idx] = [
            'lead' => $lead,
            'trail' => $trail,
            'chunks' => $chunkKeys,
        ];
    }

    // Fetch uncached chunks concurrently in waves of 8 via Http::pool
    foreach (array_chunk($missingChunks, 8, true) as $wave) {
        try {
            $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($wave, $pair) {
                foreach ($wave as $cacheKey => $chunkText) {
                    $pool->as($cacheKey)
                        ->timeout(5)
                        ->get('https://api.mymemory.translated.net/get', [
                            'q' => $chunkText,
                            'langpair' => $pair,
                            'de' => 'newsroom@drukgikhabar.bt',
                        ]);
                }
            });

            foreach ($wave as $cacheKey => $chunkText) {
                $resp = $responses[$cacheKey] ?? null;
                if ($resp instanceof \Illuminate\Http\Client\Response && $resp->successful()) {
                    $json = $resp->json();
                    $translated = trim((string) ($json['responseData']['translatedText'] ?? ''));
                    $status = (int) ($json['responseStatus'] ?? 0);
                    if ($status === 200 && $translated !== '' && ! str_contains(strtoupper($translated), 'MYMEMORY WARNING')) {
                        \Illuminate\Support\Facades\Cache::put($cacheKey, $translated, now()->addDays(30));
                        $resolved[$cacheKey] = $translated;
                    }
                }
            }
        } catch (Throwable) {
            // Fall back cleanly to original text chunk if translation service is momentarily unreachable
        }
    }

    $results = [];
    foreach ($parsed as $item) {
        if (array_key_exists('passthrough', $item)) {
            $results[] = $item['passthrough'];
            continue;
        }
        $out = [];
        foreach ($item['chunks'] as $c) {
            $out[] = $resolved[$c['key']] ?? $c['src'];
        }
        $results[] = $item['lead'] . implode(' ', $out) . $item['trail'];
    }

    return $results;
}

function drukAutoTranslate(string $text, string $target = 'dz'): string
{
    return drukAutoTranslateBatch([$text], $target)[0] ?? $text;
}


