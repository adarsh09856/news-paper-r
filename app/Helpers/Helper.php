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
        if ($existFileUrl && !str_starts_with((string) $existFileUrl, 'public/uploads/images/bhutan/') && \Illuminate\Support\Facades\File::exists(base_path($existFileUrl)))
        {
            \Illuminate\Support\Facades\File::delete(base_path($existFileUrl));
        }
        $relDir = trim(str_replace('\\', '/', $imageDirectory), '/') . '/';
        $absDir = base_path($relDir);
        \Illuminate\Support\Facades\File::ensureDirectoryExists($absDir);
        $safeBase = $name ? trim(preg_replace('/[^a-zA-Z0-9_-]+/', '_', $name), '_') : 'img_' . date('YmdHis');
        $fileName = $safeBase . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move($absDir, $fileName);
        $fileUrl = $relDir . $fileName;
    } else {
        $fileUrl = isset($existFileUrl) ? $existFileUrl : '';
    }
    return $fileUrl;
}
function drukHasTable(string $table): bool
{
    static $mem = [];
    if (array_key_exists($table, $mem)) {
        return $mem[$table];
    }
    try {
        return $mem[$table] = \Illuminate\Support\Facades\Cache::remember(
            'druk_tbl_' . $table,
            1800,
            fn () => Schema::hasTable($table)
        );
    } catch (Throwable) {
        return $mem[$table] = false;
    }
}

function drukHasColumn(string $table, string $column): bool
{
    static $mem = [];
    $k = $table . '.' . $column;
    if (array_key_exists($k, $mem)) {
        return $mem[$k];
    }
    try {
        return $mem[$k] = \Illuminate\Support\Facades\Cache::remember(
            'druk_col_' . $table . '_' . $column,
            1800,
            fn () => Schema::hasColumn($table, $column)
        );
    } catch (Throwable) {
        return $mem[$k] = false;
    }
}

function breakingnews(){
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $breakingnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
        ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
        ->select('news.id','news.title','news.dzongkha_title','news.date','news.created_at','newscategories.name as news_category','newscategories.dzongkha_name as news_category_dz','newscategories.slug as news_categoryslug')
        ->where('news.breaking_news',1)
        ->where('news.status',1)
        ->orderByRaw("CASE WHEN newscategories.slug = 'english-news' THEN 1 ELSE 0 END ASC")
        ->orderByDesc('news.date')
        ->orderByDesc('news.id')
        ->limit(10)
        ->get();
    return $cache = $breakingnews;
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
function allNewscategories(){
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        if (! drukHasTable('newscategories')) {
            return collect();
        }
        $q = Newscategory::where('type', 'news');
        if (drukHasColumn('newscategories', 'sort_order')) {
            $q->orderBy('sort_order');
        }
        return $cache = $q->orderByDesc('menu_publish')->orderBy('id')->get();
    } catch (Throwable) {
        return collect();
    }
}
function newscategories(){
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        if (! drukHasTable('newscategories')) {
            return collect();
        }

        $q = Newscategory::where('type', 'news')
            ->where('menu_publish', 1);
        if (drukHasColumn('newscategories', 'sort_order')) {
            $q->orderBy('sort_order');
        }
        return $cache = $q->orderBy('id')->get();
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
    static $cache = null;
    static $loaded = false;
    if (! $loaded) {
        $cache = Settings::first();
        $loaded = true;
    }
    return $cache;
}
function seooptimization(){
    static $cache = null;
    static $loaded = false;
    if (! $loaded) {
        $cache = Seooptimization::first();
        $loaded = true;
    }
    return $cache;
}
function advertisement() {
    try {
        $q = \App\Models\Advertisement::query();
        if (drukHasColumn('advertisements', 'ad_type')) {
            $q->where(function ($sub) {
                $sub->where('ad_type', '!=', 'landscape')->orWhereNull('ad_type');
            });
        }
        return $q->latest('id')->first();
    } catch (Throwable) {
        return null;
    }
}
function landscapeAds() {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        if (! drukHasTable('advertisements') || ! drukHasColumn('advertisements', 'ad_type')) {
            return collect();
        }
        return $cache = \App\Models\Advertisement::where('ad_type', 'landscape')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    } catch (Throwable) {
        return collect();
    }
}
function googleanalytics() {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    return $cache = \App\Models\Googleanalytic::latest()->get();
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
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    return $cache = Socialshare::take(5)->get();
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
    static $cache = null;
    static $loaded = false;
    if (! $loaded) {
        $cache = \App\Models\Company::where('status',1)->first();
        $loaded = true;
    }
    return $cache;
}
function themeActivation(){
    static $cache = null;
    static $loaded = false;
    if ($loaded) {
        return $cache;
    }
    $loaded = true;
    try {
        if (drukHasTable('themes')) {
            return $cache = Theme::where('is_active',1)->first();
        }
    } catch (Throwable) {
        return null;
    }

    return null;
}

function newsroomSettingsAll(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && ! $refresh) {
        return $cache;
    }

    $defaults = [
        'masthead_dz' => 'རྒྱལ་སྤྱི་གསར་ཤོག།',
        'masthead_en' => 'GYALCHI SARSHOG',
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
        'rate_auto_sync' => '1',
        'rate_usd_label' => '1 USD ⇄ BTN',
        'rate_inr_label' => '1 INR ⇄ BTN (Pegged)',
        'rate_eur_label' => '1 EUR ⇄ BTN',
        'rate_usd' => 'Nu. 92.84',
        'rate_inr' => 'Nu. 1.00',
        'rate_eur' => 'Nu. 100.32',
        'rate_last_synced_at' => '',
        'home_wire_count' => '6',
        'home_updates_count' => '3',
        'nav_show_aboutus' => '1',
        'enable_footer_facebook' => '1',
        'footer_col4_mode' => 'facebook',
        'footer_fb_title_en' => 'Follow Us on Facebook',
        'footer_fb_title_dz' => 'ཕེསི་བུག་ཐད་སྟོན།',
        'footer_fb_page_name' => 'Gyalchi Sarshog Weekly',
        'footer_fb_handle' => '@gyalchisarshog',
        'footer_fb_page_url' => 'https://www.facebook.com/gyalchisarshog',
        'footer_fb_embed_enabled' => '0',
        'footer_fb_posts_count' => '3',
        'editor_name' => 'Dorji Wangchuk',
        'editor_role' => 'Editor-in-Chief',
        'editor_role_dz' => 'རྩོམ་སྒྲིག་འགོ་འཛིན།',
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
        'enable_opinion_poll' => '0',
        'enable_reader_polls' => '1',
        'enable_news_tips' => '1',
        'enable_epaper_section' => '1',
        'enable_live_video' => '1',
        'enable_reader_comments' => '1',
        'enable_newsletter' => '1',
        'label_advertisers_title_en' => 'Advertise',
        'label_advertisers_title_dz' => 'ཚོང་བསྒྲགས།',
        'maintenance_banner' => '',
    ];

    try {
        if (drukHasTable('newsroom_settings')) {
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
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        if (drukHasTable('bhutan_events')) {
            return $cache = \App\Models\BhutanEvent::where('status', true)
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
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    try {
        if (drukHasTable('epapers')) {
            return $cache = \App\Models\Epaper::where('status', true)
                ->orderByDesc('edition_date')
                ->orderByDesc('id')
                ->get();
        }
    } catch (Throwable) {
        return collect();
    }

    return collect();
}

function currentEpaperSubscription()
{
    try {
        if (! drukHasTable('epaper_subscriptions')) {
            return null;
        }
        $emails = [];
        if (\Illuminate\Support\Facades\Auth::guard('maanuser')->check()) {
            $uEmail = strtolower(trim((string) \Illuminate\Support\Facades\Auth::guard('maanuser')->user()->email));
            if ($uEmail !== '') {
                $emails[] = $uEmail;
            }
        }
        $sessEmail = strtolower(trim((string) session('druk_epaper_subscriber_email', '')));
        if ($sessEmail !== '') {
            $emails[] = $sessEmail;
        }
        $emails = array_values(array_unique(array_filter($emails)));
        if (empty($emails)) {
            return null;
        }

        return \App\Models\EpaperSubscription::activeUnexpired()
            ->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(email)'), $emails)
            ->orderByDesc('expires_at')
            ->orderByDesc('id')
            ->first();
    } catch (Throwable) {
        return null;
    }
}

function hasActiveEpaperAccess($epaper = null): bool
{
    try {
        if (! newsroomFeature('epaper_require_subscription', true)) {
            return true;
        }
        if ($epaper && ! empty($epaper->is_free)) {
            return true;
        }
        if (\Illuminate\Support\Facades\Auth::check()) {
            return true;
        }
        return currentEpaperSubscription() !== null;
    } catch (Throwable) {
        return false;
    }
}

function activePoll()
{
    static $cache = null;
    static $loaded = false;
    if ($loaded) {
        return $cache;
    }
    $loaded = true;
    try {
        if (drukHasTable('polls') && drukHasTable('poll_options')) {
            $poll = \App\Models\Poll::with('options')
                ->where('is_active', true)
                ->latest('id')
                ->first();
            if (! $poll) {
                $poll = \App\Models\Poll::with('options')
                    ->latest('id')
                    ->first();
            }
            return $cache = $poll;
        }
    } catch (Throwable) {
        return null;
    }

    return null;
}

function customPages()
{
    static $cache = null;
    static $loaded = false;
    if ($loaded) {
        return $cache;
    }
    $loaded = true;
    try {
        if (drukHasTable('custom_pages')) {
            return $cache = \App\Models\CustomPage::where('status', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }
    } catch (Throwable) {
        return collect();
    }
    return collect();
}

function facebookFeeds(int $limit = 5)
{
    try {
        if (drukHasTable('facebook_feeds')) {
            return \App\Models\FacebookFeed::where('status', true)
                ->orderBy('sort_order')
                ->orderByDesc('post_date')
                ->orderByDesc('id')
                ->take(max(1, min(10, $limit)))
                ->get();
        }
    } catch (Throwable) {
        return collect();
    }

    return collect();
}

function recentNewsroomTipsCount(): int
{
    try {
        if (drukHasTable('news_tips')) {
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
        if (! drukHasTable('newsroom_audit_logs')) {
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

function drukSanitizeDzongkhaText(string $text): string
{
    $clean = trim($text);
    if ($clean === '') {
        return '';
    }

    // Repair PDF CMap glyph-mapping corruptions where nasal 'ང' (U+0F44) turned into 'གྲ' (U+0F42 U+0FB2)
    $cmapFixes = [
        'ཕོ་བྲགྲ' => 'ཕོ་བྲང',
        'བཀའ་འགྲ' => 'བཀའ་དྲིན',
        'ཡོགྲས' => 'ཡོངས',
        'རྒྱལ་ཡོགྲས' => 'རྒྱལ་ཡོངས',
        'དབགྲ' => 'དབང',
        'མི་དབགྲ' => 'མི་དབང',
        'དབགྲ་ཕྱུག' => 'དབང་ཕྱུག',
        'དབགྲ་ཕྱུག' => 'དབང་ཕྱུག',
        'རྫོགྲ' => 'རྫོང',
        'ཆོགྲས' => 'ཆོགས',
        'ཚོགྲས' => 'ཚོགས',
        'གྲྭ་ཚགྲ' => 'གྲྭ་ཚང',
        'དམགྲ' => 'དམང',
        'དགོགྲས' => 'དགོངས',
        'གསུགྲ' => 'གསུང',
        'བཞུགྲ' => 'བཞུང',
        'སྣགྲ' => 'སྣང',
        'སྤགྲ' => 'སྤང',
        'བྱགྲ' => 'བྱང',
        'ཆགྲ' => 'ཆང',
        'གླགྲ' => 'གླང',
        'རྒོགྲ' => 'རྒོང',
        'མཁགྲ' => 'མཁང',
        'སྒགྲ' => 'སྒང',
        'བཏགྲ' => 'བཏང',
        'བཟགྲ' => 'བཟང',
        'སྤྲགྲ' => 'སྤྲང',
        'ལོགྲ' => 'ལོང',
        'སོགྲས' => 'སོགས',
        'སྦྱགྲ' => 'སྦྱང',
        'ཀུན་གསལ་ཕོ་བྲགྲ' => 'ཀུན་གསལ་ཕོ་བྲང',
        'སྤྱི་ལོ་ ༢༠༦ ' => 'སྤྱི་ལོ་ ༢༠༢༦ ',
        'སྤྱི་ལོ་ ༢༠༦་' => 'སྤྱི་ལོ་ ༢༠༢༦ ',
    ];

    $clean = strtr($clean, $cmapFixes);
    $clean = (string) preg_replace('/\s{2,}/u', ' ', $clean);

    return trim($clean);
}

function drukNormalizeDzongkhaDigits(string $text): string
{
    $dzDigits = ['༠', '༡', '༢', '༣', '༤', '༥', '༦', '༧', '༨', '༩'];
    $enDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    return str_replace($dzDigits, $enDigits, $text);
}

function drukOfficialDzToEnDictionary(): array
{
    return [
        'རྒྱལ་སྤྱི་གསར་ཤོག' => 'Gyalchi Sarshog',
        'འབྲུག་གི་གནས་ཚུལ' => 'Druk Gi Khabar',
        'ཤེས་བྱ་ཀུན་ཁྱབ་རིག་གཏེར' => 'Treasury of Universal Knowledge',
        'བདུན་ཕྲག་གནས་ཚུལ' => 'Weekly Newspaper',
        'ཁྱད་འཕགས་གནས་ཚུལ' => 'Special News',
        'རྒྱལ་ཡོངས་གནས་ཚུལ' => 'National News',
        'འཛམ་གླིང་གནས་ཚུལ' => 'World News',
        'གསལ་བསྒྲགས' => 'Advertising',
        'སྤྲོ་བ' => 'Entertainment',
        'རྒྱལ་ཡོངས' => 'National',
        'འཛམ་གླིང' => 'World',
        'རྫོང་ཁག' => 'Dzongkhag',
        'ཚོང་འབྲེལ' => 'Business',
        'རྩེད་རིགས' => 'Sports',
        'ལམ་སྲོལ' => 'Culture',
        'ཤེས་རིག' => 'Education',
        'ཤེས་ཡོན' => 'Education',
        'བསམ་འཆར' => 'Opinion',
        'བསམ་འཆར་གནས་འཕྲིན' => 'Opinion Message',
        'ཀློག་མཁན་འདྲི་བ' => 'Reader Poll',
        'ཐིམ་ཕུ' => 'Thimphu',
        'ཐིམ་ཕུག' => 'Thimphu',
        'སྤ་རོ' => 'Paro',
        'སྤུ་ན་ཁ' => 'Punakha',
        'དགེ་ལེགས་ཕུག' => 'Gelephu',
        'དགེ་ལེགས་ཕུག་དྲན་ཤེས་ཁྲོམ་ཚོགས' => 'Gelephu Mindfulness City',
        'དགེ་ལེགས་ཕུག་ དྲན་ཤེས་ཁྲོམ་ཚོགས' => 'Gelephu Mindfulness City',
        'ཕུན་ཚོགས་གླིང' => 'Phuentsholing',
        'བུམ་ཐང' => 'Bumthang',
        'བཀྲ་ཤིས་སྒང' => 'Trashigang',
        'བཀྲ་ཤིས་གཡང་རྩེ' => 'Trashiyangtse',
        'བསམ་གྲུབ་ལྗོངས་མཁར' => 'Samdrup Jongkhar',
        'མོང་སྒར' => 'Mongar',
        'གཞལམ་སྒང' => 'Zhemgang',
        'ཀྲོང་གསར' => 'Trongsa',
        'ལྷུན་རྩེ' => 'Lhuntse',
        'མགར་ས' => 'Gasa',
        'ལ་ཡག' => 'Laya',
        'ཧཱ' => 'Haa',
        'གསར་འགྱུར་གལ་ཆེན' => 'Breaking News',
        'གསར་ཤོས་གནས་ཚུལ' => 'Latest News',
        'མདུན་ཤོག' => 'Home',
        'ང་བཅས་ཀྱི་སྐོར' => 'About Us',
        'ལྷག་མིའི་བསམ་འཆར' => 'Reader Voices',
        'ཀློག་པ་པོའི་བསམ་འཆར' => 'Reader Voices',
        'གསར་ཤོག་འདི་ལུ་ ཧེ་མ་ར་ བསམ་འཆར་བཀོད' => 'Be the first reader to comment on this report.',
        'གནད་དོན་གཙོ་བོ' => 'Key Takeaways',
        'བཀྲ་ཤིས་ལེགས་སྨོན' => 'Felicitations',
        'མཆོད་རྟེན་བརྒྱ་དང་རྩ་བརྒྱད' => '108 Jangchub Chortens',
        'བྱང་ཆུབ་མཆོད་རྟེན་ ༡༠༨' => '108 Jangchub Chortens',
        'སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ' => 'His Holiness the Je Khenpo',
        'མི་དབང་མངའ་བདག་རིན་པོ་ཆེ' => 'His Majesty The King',
        'མི་དབང་མངའ་ཞབས་མཆོག' => 'His Majesty The King',
        'མི་དབང་རྒྱལ་ཡུམ་མཆོག' => 'Her Majesty The Queen Mother',
        'མི་རྗེ་བློན་ཆེན' => 'Prime Minister',
        'རྒྱལ་ཡོངས་ཚོགས་འདུ' => 'National Assembly',
        'རྒྱལ་ཡོངས་ཚོགས་སྡེ' => 'National Council',
        'དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག་ ༢༠༢༦' => 'Pay Revision Bill 2026',
        'དངུལ་ཕོགས་ལྷན་ཚོགས་བདུན་པ' => 'Seventh Pay Commission',
        'འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦' => 'Jabmi (Amendment) Bill of Bhutan 2026',
        'མི་དབང་མངའ་ཞབས་མཆོག་གིས་ དགེ་ལེགས་ཕུག་ལུ་ འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་དོན་ལས་ ས་བསླང་རྟེན་འབྲེལ་ནང་ དབུ་བཞུགས་མཛད་གནང་ཡོདཔ' => 'His Majesty The King presides over groundbreaking ceremony for Royal Bhutan Club golf course at Gelephu Mindfulness City',
        'ཀུན་གསལ་ཕོ་བྲང་ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ མགོན་པོའི་སྟོང་ཚོགས་གནང་ཡོདཔ' => 'His Holiness the Je Khenpo presides over Gonpo Stongtshog ceremony at Kuenselphodrang',
        'འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ཆེན་མོའི་ནང་ཕུལ་ཡོདཔ' => 'Pay Revision Bill of Bhutan 2026 tabled in the National Assembly',
        'རྒྱལ་ཡོངས་ཚོགས་སྡེའི་ནང་ལས་ འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ ཆ་འཇོག་གནང་ཡོདཔ' => 'National Council adopts Jabmi (Amendment) Bill of Bhutan 2026',
    ];
}

function drukPostEditDzToEn(string $english, string $dzSource): string
{
    $out = trim($english);
    if ($out === '') {
        return $out;
    }

    $asciiDz = drukNormalizeDzongkhaDigits(drukSanitizeDzongkhaText($dzSource));

    // Protect authentic Bhutanese proper nouns, places, honorifics & parliamentary terms
    $conditionalFixes = [
        'དགེ་ལེགས་ཕུག' => [
            '/\b(Dechencholing|Geylegphug|Gelephu Town|Druk Gelephu)\b/i' => 'Gelephu',
            '/\b(Drenshis|Mindful City|Mindfulness Settlement)\b/i' => 'Mindfulness City',
        ],
        'ཀུན་གསལ་ཕོ་བྲང' => [
            '/\b(at the )?(Palace of Great Enlightenment|Great Enlightenment Palace|Kuensel Phodrang Palace)\b/i' => 'Kuenselphodrang',
        ],
        'སྤུ་ན་ཁ' => [
            '/\b(Pungthang|Palace of Great Bliss)\b/i' => 'Punakha',
        ],
        'སྤུངས་ཐང་བདེ་བ་ཆེན་པོའི་ཕོ་བྲང' => [
            '/\b(Palace of Great Bliss|Pungthang Palace)\b/i' => 'Punakha Dzong (Pungthang Dewachenpo Phodrang)',
        ],
        'རྒྱལ་ཡོངས་ཚོགས་སྡེ' => [
            '/\bNational Assembly\b/i' => str_contains($asciiDz, 'རྒྱལ་ཡོངས་ཚོགས་འདུ') ? 'National Assembly' : 'National Council',
            '/\bNational Senate\b/i' => 'National Council',
        ],
        'དངུལ་ཕོགས་བསྐྱར་བཟོ' => [
            '/\b(monetary reform|currency reform|currency redesign|salary restructuring|salary revision report)\b/i' => 'Pay Revision',
            '/\bBhutan Currency Redesign Report\b/i' => 'Pay Revision Bill of Bhutan',
            '/\bPay Revision Report\b/i' => 'Pay Revision Bill',
        ],
        'དངུལ་ཕོགས་ལྷན་ཚོགས' => [
            '/\b(Monetary Commission|Salary Committee|Wage Council)\b/i' => 'Pay Commission',
        ],
        'རྒྱབ་མི' => [
            '/\b(Support|Backer|Advocate)\s*\(Supplementary\)\s*(Budget|Report)\b/i' => 'Jabmi (Amendment) Bill',
            '/\b(Supporter|Attorney General) Amendment Bill\b/i' => 'Jabmi (Amendment) Bill',
        ],
        'དཔྱད་ཡིག' => [
            '/\b(document|audit document|inquiry report|draft paper)\b/i' => 'Bill',
        ],
        'གཞུང་གྲྭ་ཚང' => [
            '/\b(Government Monastic|State Sangha|State Monastery)\b/i' => 'Zhung Dratshang (Central Monastic Body)',
        ],
        'མི་དབང་མངའ' => [
            '/\b(His Royal Highness|King Sovereign|Lord Sovereign)\b/i' => 'His Majesty The King',
        ],
        'སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ' => [
            '/\b(The )?(Precious Rinpoche,? the Head of the Monastery|Venerable Abbot|Chief Abbot|Precious Master|His Holiness Chief Abbot)\b/i' => 'His Holiness the Je Khenpo',
        ],
        'སྐྱབས་རྗེ་རིན་པོ་ཆེ' => [
            '/\b(Precious Rinpoche|Venerable Rinpoche)\b/i' => 'His Holiness the Je Khenpo',
        ],
        'བྱང་ཆུབ་མཆོད་རྟེན' => [
            '/\b(Enlightenment Pagoda|Bodhi Pagoda|Enlightenment Monument)\b/i' => 'Jangchub Chorten (Enlightenment Stupa)',
        ],
        'དངུལ་ཀྲམ' => [
            '/\b(silver currency|coin|rupees|dollars)\b/i' => 'Ngultrum (Nu.)',
        ],
        'རྒྱལ་སྤྱི་གསར་ཤོག' => [
            '/\b(International Newspaper|Global Newspaper|World News Paper)\b/i' => 'Gyalchi Sarshog',
        ],
        'འབྲུག་གི་གནས་ཚུལ' => [
            '/\bNews of Bhutan\b/i' => 'Druk Gi Khabar',
        ],
        'རིག་གསར་བཟོ་བསྐྲུན' => [
            '/\b(Technology Development|New Knowledge Construction|Intellectual Development)\b/i' => 'Rigsar Construction',
        ],
    ];

    foreach ($conditionalFixes as $dzMarker => $patterns) {
        if (str_contains($asciiDz, $dzMarker)) {
            foreach ($patterns as $regex => $replacement) {
                $out = (string) preg_replace($regex, $replacement, $out);
            }
        }
    }

    // Editorial grammar and punctuation cleanup for print readiness
    $out = drukNormalizeDzongkhaDigits($out);
    $out = (string) preg_replace('/\s+([,;:\.\!\?])/u', '$1', $out);
    $out = (string) preg_replace('/([,;:\.\!\?])([A-Za-z])/u', '$1 $2', $out);
    $out = (string) preg_replace('/\s{2,}/u', ' ', $out);
    $out = (string) preg_replace('/,\s+A\s+(?=[a-z])/u', ', a ', $out);
    $out = preg_replace_callback('/(?:^|[\.\!\?]\s+)([a-z])/u', function ($m) {
        return strtoupper($m[0]);
    }, $out) ?: $out;

    return trim($out);
}

function drukTranslateDzToEnBatch(array $texts): array
{
    $dictionary = drukOfficialDzToEnDictionary();
    $parsed = [];
    $resolved = [];
    $missingChunks = [];

    foreach ($texts as $idx => $raw) {
        $text = drukSanitizeDzongkhaText((string) $raw);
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

        // Strict direction guard: only translate strings containing Dzongkha/Tibetan script -> English
        $hasTibetan = (bool) preg_match('/[\x{0F00}-\x{0FFF}]/u', $core);
        if (! $hasTibetan) {
            $parsed[$idx] = ['passthrough' => drukNormalizeDzongkhaDigits($text)];
            continue;
        }

        $lookupKey = rtrim($core, "།༎ \t\n\r");
        if (isset($dictionary[$lookupKey])) {
            $parsed[$idx] = ['exact' => $lead . $dictionary[$lookupKey] . $trail];
            continue;
        }

        // Convert Dzongkha numerals before MT & chunk along Tibetan shad/sentence marks
        $normalizedCore = drukNormalizeDzongkhaDigits($core);
        $segments = preg_split('/(?<=[\.\!\?\;\:\n\x{0F0D}\x{0F0E}])\s+/u', $normalizedCore) ?: [$normalizedCore];
        $chunks = [];
        $buf = '';
        foreach ($segments as $seg) {
            $seg = trim($seg);
            if ($seg === '') {
                continue;
            }
            if (mb_strlen($buf . ' ' . $seg) > 360 && $buf !== '') {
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
            if (mb_strlen($chunk) > 400) {
                $chunk = mb_substr($chunk, 0, 400);
            }
            $cLookup = rtrim($chunk, "།༎ \t\n\r");
            $cacheKey = 'druk_dz2en_v3_' . md5($chunk);
            $chunkKeys[] = ['key' => $cacheKey, 'src' => $chunk];
            if (isset($dictionary[$cLookup])) {
                $resolved[$cacheKey] = $dictionary[$cLookup];
            } elseif (! array_key_exists($cacheKey, $resolved)) {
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
            'source' => $normalizedCore,
            'chunks' => $chunkKeys,
        ];
    }

    // Concurrent HTTP pool waves of 8 requests translating strictly Dzongkha -> English (dz|en)
    foreach (array_chunk($missingChunks, 8, true) as $wave) {
        try {
            $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($wave) {
                foreach ($wave as $cacheKey => $chunkText) {
                    $pool->as($cacheKey)
                        ->timeout(6)
                        ->get('https://api.mymemory.translated.net/get', [
                            'q' => $chunkText,
                            'langpair' => 'dz|en',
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
                        $polished = drukPostEditDzToEn($translated, $chunkText);
                        \Illuminate\Support\Facades\Cache::put($cacheKey, $polished, now()->addDays(30));
                        $resolved[$cacheKey] = $polished;
                    }
                }
            }
        } catch (Throwable) {
            // Gracefully preserve original string chunk if external API is momentarily unavailable
        }
    }

    $results = [];
    foreach ($parsed as $item) {
        if (array_key_exists('passthrough', $item)) {
            $results[] = $item['passthrough'];
            continue;
        }
        if (array_key_exists('exact', $item)) {
            $results[] = $item['exact'];
            continue;
        }
        $out = [];
        foreach ($item['chunks'] as $c) {
            $out[] = $resolved[$c['key']] ?? $c['src'];
        }
        $combined = drukPostEditDzToEn(implode(' ', $out), $item['source']);
        $results[] = $item['lead'] . $combined . $item['trail'];
    }

    return $results;
}

function homeSectionOrder(): array
{
    $defaultOrder = [
        'hero_command',
        'advertisers',
        'today_news',
        'desks',
        'opinion_poll',
        'video_cinema',
        'epaper',
        'archive',
    ];
    $raw = trim((string) newsroomSetting('home_sections_order', ''));
    if ($raw === '') {
        return $defaultOrder;
    }
    $parts = array_values(array_unique(array_filter(array_map('trim', explode(',', $raw)), fn ($k) => in_array($k, $defaultOrder, true))));
    foreach ($defaultOrder as $k) {
        if (! in_array($k, $parts, true)) {
            $parts[] = $k;
        }
    }

    return $parts;
}

function drukTranslateDzToEn(string $text): string
{
    return drukTranslateDzToEnBatch([$text])[0] ?? $text;
}

function drukTranslateHtmlDzToEn(string $html): string
{
    $clean = trim($html);
    if ($clean === '') {
        return '';
    }

    $textBlocks = preg_split('/\R{2,}|(?<=<\/p>|<\/h3>|<\/blockquote>|<\/li>)/ui', str_replace(["\r\n", "\r"], "\n", strip_tags(str_replace(['</p>', '</h3>', '</blockquote>', '</li>', '<br>', '<br/>', '<br />'], ["</p>\n\n", "</h3>\n\n", "</blockquote>\n\n", "</li>\n\n", "\n", "\n", "\n"], $clean)))) ?: [];
    $blocks = array_values(array_filter(array_map('trim', $textBlocks), fn ($b) => $b !== ''));
    if (empty($blocks)) {
        return '';
    }

    $translatedBlocks = drukTranslateDzToEnBatch($blocks);
    $htmlOut = [];
    foreach ($translatedBlocks as $para) {
        $htmlOut[] = '<p>' . e($para) . '</p>';
    }

    return implode("\n", $htmlOut);
}

function drukOfficialEnToDzDictionary(): array
{
    return [
        'Reader Voices' => 'ལྷག་མིའི་བསམ་འཆར།',
        'Reader Voice' => 'ལྷག་མིའི་བསམ་འཆར།',
        'Be the first reader to comment on this report.' => 'གསར་ཤོག་འདི་ལུ་ ཧེ་མ་ར་ བསམ་འཆར་བཀོད།',
        'Reader Poll' => 'ཀློག་མཁན་འདྲི་བ།',
        'READER POLL' => 'ཀློག་མཁན་འདྲི་བ།',
        'Opinion Message' => 'བསམ་འཆར་གནས་འཕྲིན།',
        'Editor-in-Chief' => 'རྩོམ་སྒྲིག་འགོ་འཛིན།',
        'Chief Opinion Columnist' => 'བསམ་འཆར་རྩོམ་སྒྲིག་གཙོ་འཛིན།',
        'Editor’s reply' => 'རྩོམ་སྒྲིག་པའི་ལན་གསལ།',
        'Valley walks & heritage trails' => 'རང་ལུགས་ལམ་འགྲུལ་དང་སྲོལ་རྒྱུན་ས་ཁོངས།',
        'Local food & family kitchens' => 'རང་ལུགས་བཟའ་བཏུང་དང་ཁྱིམ་ཚང་ཐབ་ཚང་།',
        'Arts, books & young makers' => 'སྒྱུ་རྩལ་དང་ཀི་དེབ་ དེ་ལས་ན་གཞོན་ལག་ཤེས་པ།',
        'Digital & Print e-Paper Coverage' => 'གློག་རིག་དང་དཔར་སྐྲུན་ཚགས་པར་གནས་ཚུལ།',
        'Parliament, Pay Revision & Civic Policy' => 'སྤྱི་ཚོགས་དང་དངུལ་ཕོགས་སྲིད་བྱུས།',
        'Gelephu Mindfulness City & Economy' => 'དགེ་ལེགས་ཕུག་དྲན་ཤེས་ཁྲོམ་ཚོགས་དང་དཔལ་འབྱོར།',
        'Dzongkhag & Rural Infrastructure' => 'རྫོང་ཁག་དང་གཡུས་ཚན་ཡར་རྒྱས།',
    ];
}

function drukTranslateEnToDzBatch(array $texts): array
{
    $dictionary = drukOfficialEnToDzDictionary();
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

        if ($core === '' || ! preg_match('/[A-Za-z]/', $core) || preg_match('/[\x{0F00}-\x{0FFF}]/u', $core)) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }
        if (filter_var($core, FILTER_VALIDATE_EMAIL) || str_starts_with($core, 'http://') || str_starts_with($core, 'https://')) {
            $parsed[$idx] = ['passthrough' => $text];
            continue;
        }

        if (isset($dictionary[$core])) {
            $parsed[$idx] = ['exact' => $lead . $dictionary[$core] . $trail];
            continue;
        }

        $chunk = mb_strlen($core) > 400 ? mb_substr($core, 0, 400) : $core;
        $cacheKey = 'druk_en2dz_v1_' . md5($chunk);
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            $resolved[$cacheKey] = $cached;
        } else {
            $missingChunks[$cacheKey] = $chunk;
        }

        $parsed[$idx] = [
            'lead' => $lead,
            'trail' => $trail,
            'key' => $cacheKey,
            'source' => $chunk,
        ];
    }

    foreach (array_chunk($missingChunks, 6, true) as $wave) {
        try {
            $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($wave) {
                foreach ($wave as $cacheKey => $chunkText) {
                    $pool->as($cacheKey)
                        ->timeout(6)
                        ->get('https://api.mymemory.translated.net/get', [
                            'q' => $chunkText,
                            'langpair' => 'en|dz',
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
                    if ($status === 200 && $translated !== '' && preg_match('/[\x{0F00}-\x{0FFF}]/u', $translated) && ! str_contains(strtoupper($translated), 'MYMEMORY WARNING')) {
                        $sanitized = drukSanitizeDzongkhaText($translated);
                        \Illuminate\Support\Facades\Cache::put($cacheKey, $sanitized, now()->addDays(30));
                        $resolved[$cacheKey] = $sanitized;
                    }
                }
            }
        } catch (Throwable) {
            // Preserve original text silently if upstream translator is unreachable
        }
    }

    $results = [];
    foreach ($parsed as $item) {
        if (array_key_exists('passthrough', $item)) {
            $results[] = $item['passthrough'];
            continue;
        }
        if (array_key_exists('exact', $item)) {
            $results[] = $item['exact'];
            continue;
        }
        $out = $resolved[$item['key']] ?? $item['source'];
        $results[] = $item['lead'] . $out . $item['trail'];
    }

    return $results;
}

function drukAutoTranslateBatch(array $texts, string $target = 'en'): array
{
    if ($target === 'dz') {
        return drukTranslateEnToDzBatch($texts);
    }
    return drukTranslateDzToEnBatch($texts);
}

function drukAutoTranslate(string $text, string $target = 'en'): string
{
    if ($target === 'dz') {
        return drukTranslateEnToDzBatch([$text])[0] ?? $text;
    }
    return drukTranslateDzToEn($text);
}

function liveCurrencyRates(bool $forceRefresh = false): array
{
    $autoSync = newsroomFeature('rate_auto_sync', true);
    $fallback = [
        'auto' => $autoSync,
        'usd_label' => newsroomSetting('rate_usd_label', '1 USD ⇄ BTN'),
        'inr_label' => newsroomSetting('rate_inr_label', '1 INR ⇄ BTN (Pegged)'),
        'eur_label' => newsroomSetting('rate_eur_label', '1 EUR ⇄ BTN'),
        'usd' => newsroomSetting('rate_usd', 'Nu. 92.84'),
        'inr' => newsroomSetting('rate_inr', 'Nu. 1.00'),
        'eur' => newsroomSetting('rate_eur', 'Nu. 100.32'),
        'source' => 'Newsroom Manual',
        'synced_at' => (string) newsroomSetting('rate_last_synced_at', ''),
    ];

    if (! $autoSync) {
        return $fallback;
    }

    $cacheKey = 'druk_live_fx_rates_v1';
    if (! $forceRefresh) {
        $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
        if (is_array($cached) && ! empty($cached['usd'])) {
            return array_merge($fallback, $cached);
        }
    }

    $fetched = null;
    try {
        $resp = \Illuminate\Support\Facades\Http::timeout(4)->acceptJson()->get('https://open.er-api.com/v6/latest/USD');
        if ($resp->successful()) {
            $rates = $resp->json('rates');
            if (is_array($rates) && ! empty($rates['EUR'])) {
                $btnPerUsd = (float) ($rates['BTN'] ?? $rates['INR'] ?? 0);
                $eurPerUsd = (float) $rates['EUR'];
                if ($btnPerUsd > 10 && $eurPerUsd > 0) {
                    $fetched = [
                        'usd' => 'Nu. ' . number_format($btnPerUsd, 2),
                        'inr' => 'Nu. 1.00',
                        'eur' => 'Nu. ' . number_format($btnPerUsd / $eurPerUsd, 2),
                        'source' => 'Live FX Auto',
                        'synced_at' => now()->format('d M Y, H:i'),
                    ];
                }
            }
        }
    } catch (Throwable) {
        // Fallback below
    }

    if (! $fetched) {
        try {
            $resp2 = \Illuminate\Support\Facades\Http::timeout(4)->acceptJson()->get('https://api.frankfurter.app/latest', [
                'from' => 'USD',
                'to' => 'INR,EUR',
            ]);
            if ($resp2->successful()) {
                $rates2 = $resp2->json('rates');
                if (is_array($rates2) && ! empty($rates2['INR']) && ! empty($rates2['EUR'])) {
                    $btnPerUsd = (float) $rates2['INR'];
                    $eurPerUsd = (float) $rates2['EUR'];
                    if ($btnPerUsd > 10 && $eurPerUsd > 0) {
                        $fetched = [
                            'usd' => 'Nu. ' . number_format($btnPerUsd, 2),
                            'inr' => 'Nu. 1.00',
                            'eur' => 'Nu. ' . number_format($btnPerUsd / $eurPerUsd, 2),
                            'source' => 'Live FX Auto',
                            'synced_at' => now()->format('d M Y, H:i'),
                        ];
                    }
                }
            }
        } catch (Throwable) {
            // Preserve last known rate safely
        }
    }

    if ($fetched) {
        \Illuminate\Support\Facades\Cache::put($cacheKey, $fetched, now()->addHours(4));
        \Illuminate\Support\Facades\Cache::forever('druk_live_fx_last_good', $fetched);
        try {
            if (drukHasTable('newsroom_settings')) {
                \App\Models\NewsroomSetting::updateOrCreate(['key' => 'rate_usd'], ['value' => $fetched['usd'], 'group_name' => 'weather']);
                \App\Models\NewsroomSetting::updateOrCreate(['key' => 'rate_inr'], ['value' => $fetched['inr'], 'group_name' => 'weather']);
                \App\Models\NewsroomSetting::updateOrCreate(['key' => 'rate_eur'], ['value' => $fetched['eur'], 'group_name' => 'weather']);
                \App\Models\NewsroomSetting::updateOrCreate(['key' => 'rate_last_synced_at'], ['value' => $fetched['synced_at'], 'group_name' => 'weather']);
                newsroomSettingsAll(true);
            }
        } catch (Throwable) {
        }
        return array_merge($fallback, $fetched);
    }

    $lastGood = \Illuminate\Support\Facades\Cache::get('druk_live_fx_last_good');
    if (is_array($lastGood) && ! empty($lastGood['usd'])) {
        \Illuminate\Support\Facades\Cache::put($cacheKey, $lastGood, now()->addMinutes(30));
        return array_merge($fallback, $lastGood);
    }

    \Illuminate\Support\Facades\Cache::put($cacheKey, [
        'usd' => $fallback['usd'],
        'inr' => $fallback['inr'],
        'eur' => $fallback['eur'],
        'source' => 'Live FX Cached',
        'synced_at' => $fallback['synced_at'],
    ], now()->addMinutes(15));

    return $fallback;
}

function createNewsroomNotification(array $attrs)
{
    try {
        if (! drukHasTable('newsroom_notifications')) {
            return null;
        }
        return \App\Models\NewsroomNotification::create([
            'audience' => $attrs['audience'] ?? 'admin',
            'recipient_email' => !empty($attrs['recipient_email']) ? strtolower(trim((string) $attrs['recipient_email'])) : null,
            'category' => $attrs['category'] ?? 'system',
            'title' => mb_substr((string) ($attrs['title'] ?? 'Newsroom Update'), 0, 195),
            'dzongkha_title' => !empty($attrs['dzongkha_title']) ? mb_substr((string) $attrs['dzongkha_title'], 0, 195) : null,
            'message' => $attrs['message'] ?? null,
            'action_url' => $attrs['action_url'] ?? null,
            'is_read' => !empty($attrs['is_read']),
            'read_at' => !empty($attrs['is_read']) ? now() : null,
        ]);
    } catch (\Throwable $e) {
        return null;
    }
}

function adminUnreadNotificationsCount(): int
{
    try {
        if (! drukHasTable('newsroom_notifications')) {
            return 0;
        }
        return (int) \App\Models\NewsroomNotification::where('audience', 'admin')
            ->where('is_read', false)
            ->count();
    } catch (\Throwable $e) {
        return 0;
    }
}

function adminRecentNotifications(int $limit = 12)
{
    try {
        if (! drukHasTable('newsroom_notifications')) {
            return collect();
        }
        return \App\Models\NewsroomNotification::where('audience', 'admin')
            ->orderBy('is_read')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    } catch (\Throwable $e) {
        return collect();
    }
}

function publicNotificationsForReader(?string $subscriberEmail = null, int $limit = 12)
{
    try {
        if (! drukHasTable('newsroom_notifications')) {
            return collect();
        }
        $email = $subscriberEmail ? strtolower(trim($subscriberEmail)) : null;
        return \App\Models\NewsroomNotification::where(function ($q) use ($email) {
            $q->where('audience', 'public');
            if ($email) {
                $q->orWhere(function ($sq) use ($email) {
                    $sq->where('audience', 'subscriber')
                       ->whereRaw('LOWER(recipient_email) = ?', [$email]);
                });
            }
        })
        ->orderByDesc('id')
        ->limit($limit)
        ->get();
    } catch (\Throwable $e) {
        return collect();
    }
}

function drukVisitorHash(?\Illuminate\Http\Request $request = null): string
{
    $req = $request ?: request();
    $ip = trim((string) ($req->header('CF-Connecting-IP')
        ?: ($req->header('X-Forwarded-For') ? explode(',', (string) $req->header('X-Forwarded-For'))[0] : '')
        ?: $req->ip()
        ?: '0.0.0.0'));
    $ua = substr((string) $req->userAgent(), 0, 120);
    if ($ip === '127.0.0.1' && session()->isStarted()) {
        return hash('sha256', $ip . '|' . session()->getId() . '|' . $ua);
    }
    return hash('sha256', $ip . '|' . $ua);
}

function siteVisitorStats(): array
{
    try {
        if (! drukHasTable('site_visits')) {
            return ['online' => 0, 'today' => 0, 'weekly' => 0, 'monthly' => 0];
        }
        $today = \Carbon\Carbon::today()->toDateString();
        $weekStart = \Carbon\Carbon::today()->subDays(6)->toDateString();
        $monthStart = \Carbon\Carbon::today()->subDays(29)->toDateString();

        return [
            'online' => (int) \App\Models\SiteVisit::where('last_seen_at', '>=', now()->subMinutes(5))->count(),
            'today' => (int) \App\Models\SiteVisit::where('visit_date', $today)->count(),
            'weekly' => (int) \App\Models\SiteVisit::where('visit_date', '>=', $weekStart)->distinct('visitor_hash')->count('visitor_hash'),
            'monthly' => (int) \App\Models\SiteVisit::where('visit_date', '>=', $monthStart)->distinct('visitor_hash')->count('visitor_hash'),
        ];
    } catch (\Throwable $e) {
        return ['online' => 0, 'today' => 0, 'weekly' => 0, 'monthly' => 0];
    }
}

function recordSiteVisit(?\Illuminate\Http\Request $request = null, bool $incrementHit = true): array
{
    static $recordedThisRequest = false;
    try {
        if (! drukHasTable('site_visits')) {
            return ['online' => 0, 'today' => 0, 'weekly' => 0, 'monthly' => 0];
        }
        if ($recordedThisRequest && $incrementHit) {
            return siteVisitorStats();
        }
        $recordedThisRequest = true;

        $req = $request ?: request();
        $today = \Carbon\Carbon::today()->toDateString();
        $hash = drukVisitorHash($req);
        $now = now()->format('Y-m-d H:i:s');
        $hitDelta = $incrementHit ? 1 : 0;

        \Illuminate\Support\Facades\DB::statement(
            'INSERT INTO site_visits (visit_date, visitor_hash, hits, last_seen_at, created_at, updated_at)
             VALUES (?, ?, 1, ?, ?, ?)
             ON DUPLICATE KEY UPDATE hits = hits + ?, last_seen_at = VALUES(last_seen_at), updated_at = VALUES(updated_at)',
            [$today, $hash, $now, $now, $now, $hitDelta]
        );
    } catch (\Throwable $e) {
        // Silent fallback so tracking never interrupts page rendering
    }

    return siteVisitorStats();
}


