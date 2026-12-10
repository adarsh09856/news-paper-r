<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Blog;
use App\Models\Maanuser;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newscomment;
use App\Models\Photogallery;
use App\Models\User;
use App\Models\Videogallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class HomeController extends Controller
{
    public function maanIndex()
    {
        $pinnedId = trim((string) newsroomSetting('home_pinned_hero_id', ''));
        $latestnews = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description', 'news.summary',
                'news.image', 'news.date', 'news.location', 'news.created_at', 'news.viewers', 'news.translation_reviewed',
                'newssubcategories.name as news_subcategory',
                'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('news.status', 1)
            ->orderByDesc('news.date')
            ->orderByRaw("CASE WHEN newscategories.slug = 'special-news' THEN 0 WHEN newscategories.slug = 'national-news' THEN 1 WHEN newscategories.slug = 'world-news' THEN 2 WHEN newscategories.slug = 'english-news' THEN 4 ELSE 3 END ASC")
            ->orderByDesc('news.id')
            ->take(60)
            ->get();

        $pinnedHero = null;
        if ($pinnedId !== '' && is_numeric($pinnedId)) {
            $pinnedHero = $latestnews->firstWhere('id', (int) $pinnedId);
            if (! $pinnedHero) {
                $pinnedHero = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
                    ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
                    ->join('users', 'news.reporter_id', '=', 'users.id')
                    ->select(
                        'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description', 'news.summary',
                        'news.image', 'news.date', 'news.location', 'news.created_at', 'news.viewers', 'news.translation_reviewed',
                        'newssubcategories.name as news_subcategory',
                        'newscategories.name as news_category',
                        'newscategories.dzongkha_name as news_category_dz',
                        'newscategories.slug as news_categoryslug',
                        DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
                    )
                    ->where('news.id', (int) $pinnedId)
                    ->where('news.status', 1)
                    ->first();
            }
            if ($pinnedHero) {
                $latestnews = collect([$pinnedHero])->merge($latestnews->reject(fn ($item) => (int) $item->id === (int) $pinnedHero->id))->values();
            }
        }

        $newscategories = Newscategory::with('news')
            ->where('type', 'news')
            ->whereNotIn('slug', ['home', 'contact-us'])
            ->orderBy('sort_order')
            ->orderByDesc('menu_publish')
            ->orderBy('id')
            ->get();

        $popularsnews = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.description',
                'news.summary', 'news.image', 'news.date', 'news.viewers',
                'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('news.status', 1)
            ->orderByDesc('news.viewers')
            ->limit(6)
            ->get();

        $desk1Name = newsroomSetting('home_desk_1_cat', 'Special News');
        $desk2Name = newsroomSetting('home_desk_2_cat', 'National News');
        $desk3Name = newsroomSetting('home_desk_3_cat', 'World News');
        $desk4Name = newsroomSetting('home_desk_4_cat', 'News in English');
        $desk5Name = trim((string) newsroomSetting('home_desk_5_cat', ''));
        $desk6Name = trim((string) newsroomSetting('home_desk_6_cat', ''));
        $deskItemLimit = max(2, min(8, (int) newsroomSetting('home_desk_items_count', 5)));

        $popularsnewsall = $popularsnews->take(4);
        $popularsnewsworld = $this->categoryPopular($desk3Name);
        $popularsnewslifestyle = $this->categoryPopular('Culture');
        $popularsnewsentertainment = $this->categoryPopular('Entertainment');
        $popularsnewssports = $this->categoryPopular('Sports');
        $popularsnewstechnology = $this->categoryPopular('Education');

        $latestspecial = $this->categoryLatest($desk1Name, $deskItemLimit + 2);
        $latestnewsnational = $this->categoryLatest($desk2Name, $deskItemLimit + 2);
        $latestnewsworld = $this->categoryLatest($desk3Name, $deskItemLimit + 2);
        $latestnewsenglish = $this->categoryLatest($desk4Name, $deskItemLimit + 2);
        $latestdesk5 = $desk5Name !== '' ? $this->categoryLatest($desk5Name, $deskItemLimit + 2) : collect();
        $latestdesk6 = $desk6Name !== '' ? $this->categoryLatest($desk6Name, $deskItemLimit + 2) : collect();

        $editionDatesLimit = max(1, min(10, (int) newsroomSetting('home_edition_dates_count', 5)));
        $perEditionLimit = max(4, min(25, (int) newsroomSetting('home_per_edition_count', 12)));

        $archiveEditionDates = News::where('status', 1)
            ->whereNotNull('date')
            ->select('date')
            ->distinct()
            ->orderByDesc('date')
            ->limit(max(7, $editionDatesLimit))
            ->pluck('date')
            ->values();

        $editionDates = $archiveEditionDates->take($editionDatesLimit)->values();

        $editionBuckets = [];
        foreach ($editionDates as $edDate) {
            $editionBuckets[] = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
                ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
                ->join('users', 'news.reporter_id', '=', 'users.id')
                ->select(
                    'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description', 'news.summary',
                    'news.image', 'news.date', 'news.location', 'news.created_at', 'news.viewers', 'news.translation_reviewed',
                    'newssubcategories.name as news_subcategory',
                    'newscategories.name as news_category',
                    'newscategories.dzongkha_name as news_category_dz',
                    'newscategories.slug as news_categoryslug',
                    DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
                )
                ->where('news.status', 1)
                ->where('news.date', $edDate)
                ->orderByRaw("CASE WHEN newscategories.slug = 'special-news' THEN 0 WHEN newscategories.slug = 'national-news' THEN 1 WHEN newscategories.slug = 'world-news' THEN 2 WHEN newscategories.slug = 'english-news' THEN 3 ELSE 4 END ASC")
                ->orderByDesc('news.id')
                ->take($perEditionLimit)
                ->get()
                ->values();
        }

        // Round-robin interleave stories across all active editions so All Editions showcases every date
        $editionFeedStories = collect();
        $seenFeedIds = [];
        $maxBucketLen = 0;
        foreach ($editionBuckets as $bucket) {
            $maxBucketLen = max($maxBucketLen, $bucket->count());
        }
        for ($slot = 0; $slot < $maxBucketLen; $slot++) {
            foreach ($editionBuckets as $bucket) {
                if (isset($bucket[$slot]) && ! isset($seenFeedIds[$bucket[$slot]->id])) {
                    $seenFeedIds[$bucket[$slot]->id] = true;
                    $editionFeedStories->push($bucket[$slot]);
                }
            }
        }
        $latestnewspolitics = $this->categoryLatest('Dzongkhag', 6);
        $latestnewslifestyle = $this->categoryLatest('Culture', 6);
        $latestnewsentertainment = $this->categoryLatest('Entertainment', 4);
        $latestnewssports = $this->categoryLatest('Sports', 6);
        $latestnewstechnology = $this->categoryLatest('Education', 6);
        $latestnewsbusiness = $this->categoryLatest('Business', 6);
        $latestnewsopinion = $this->categoryLatest('Opinion', 6);
        $latestnewseducation = $this->categoryLatest('Education', 6);
        $landscapeAdsList = landscapeAds();

        $latestphotogalleries = Photogallery::join('users', 'photogalleries.user_id', '=', 'users.id')
            ->select(
                'photogalleries.id', 'photogalleries.title', 'photogalleries.description',
                'photogalleries.image', 'photogalleries.created_at',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS user_name")
            )
            ->where('status', 1)
            ->latest('photogalleries.id')
            ->take(10)
            ->get();

        $latestVideoGalleries = Videogallery::join('users', 'videogalleries.user_id', '=', 'users.id')
            ->select('videogalleries.*', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS user_name"))
            ->where('status', 1)
            ->latest('videogalleries.id')
            ->take(8)
            ->get();

        $latestReviewNews = News::with('category')
            ->whereHas('comments', function ($q) {
                $q->latest();
            })
            ->take(6)
            ->get();

        $recentComments = Newscomment::join('news', 'newscomments.news_id', '=', 'news.id')
            ->join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->select(
                'newscomments.*',
                'news.title as news_title',
                'news.dzongkha_title as news_dzongkha_title',
                'newscategories.slug as news_categoryslug'
            )
            ->where('newscomments.status', 1)
            ->orderByDesc('newscomments.id')
            ->take(5)
            ->get();

        $latestBlogs = Blog::join('blogsubcategories', 'blogs.blogsubcategory_id', '=', 'blogsubcategories.id')
            ->join('blogcategories', 'blogsubcategories.category_id', '=', 'blogcategories.id')
            ->join('users', 'blogs.user_id', '=', 'users.id')
            ->select(
                'blogs.id', 'blogs.title', 'blogs.dzongkha_title', 'blogs.summary', 'blogs.dzongkha_summary',
                'blogs.date', 'blogs.image', 'blogcategories.name as category_name',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS author_name")
            )
            ->where('blogs.status', 1)
            ->orderByDesc('blogs.id')
            ->take(8)
            ->get();

        $bhutanReporters = User::where('is_active', 1)
            ->whereIn('user_type', ['0', '2'])
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $features = News::where('status', 1)->orderByDesc('viewers')->take(6)->get();
        $bhutanEventsList = bhutanEvents();
        $bhutanEpapersList = bhutanEpapers();
        $activePoll = activePoll();
        $newsroomSettings = newsroomSettingsAll();
        $breakingList = breakingnews();

        $this->sitemap();
        $themeActivation = themeActivation();

        $viewName = Route::currentRouteName() == 'home-two'
            ? 'frontend.pages.home_2'
            : ((Route::currentRouteName() == 'home-one' || optional($themeActivation)->page_slug == 'home_1' || ! $themeActivation)
                ? 'frontend.pages.home'
                : 'frontend.pages.' . $themeActivation->page_slug);

        return view($viewName, compact(
            'latestnews', 'newscategories', 'popularsnews', 'popularsnewsall',
            'popularsnewsworld', 'popularsnewslifestyle', 'popularsnewsentertainment',
            'popularsnewssports', 'popularsnewstechnology', 'latestspecial', 'latestnewsnational',
            'latestnewsworld', 'latestnewsenglish', 'latestnewspolitics', 'latestnewslifestyle',
            'latestphotogalleries', 'latestnewsentertainment', 'latestnewssports',
            'latestnewstechnology', 'latestnewsbusiness', 'latestnewsopinion',
            'latestnewseducation', 'latestVideoGalleries', 'landscapeAdsList',
            'desk1Name', 'desk2Name', 'desk3Name', 'desk4Name', 'desk5Name', 'desk6Name',
            'latestdesk5', 'latestdesk6', 'deskItemLimit', 'archiveEditionDates',
            'editionDates', 'editionFeedStories',
            'latestReviewNews', 'features', 'recentComments', 'latestBlogs',
            'bhutanReporters', 'bhutanEventsList', 'bhutanEpapersList',
            'activePoll', 'newsroomSettings', 'breakingList'
        ));
    }

    private function categoryPopular(string $categoryName)
    {
        return News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->select(
                'news.id', 'news.title', 'news.image', 'news.date',
                'newscategories.name as news_category',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('newscategories.name', $categoryName)
            ->where('news.status', 1)
            ->orderByDesc('news.viewers')
            ->limit(3)
            ->get();
    }

    private function categoryLatest(string $categoryName, int $limit = 5)
    {
        return News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description', 'news.summary', 'news.description',
                'news.image', 'news.date', 'news.location', 'news.created_at', 'news.viewers', 'news.translation_reviewed',
                'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where(function ($q) use ($categoryName) {
                $q->where('newscategories.name', $categoryName)
                  ->orWhereRaw('LOWER(newscategories.slug) = ?', [\Illuminate\Support\Str::slug($categoryName)]);
            })
            ->where('news.status', 1)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->take($limit)
            ->get();
    }

    public function maanIndex2()
    {
        return $this->maanIndex();
    }

    public function sitemap()
    {
        try {
            $site = App::make('sitemap');
            $latestnews = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
                ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
                ->select('news.id', 'news.title', 'news.date', 'news.created_at', 'newscategories.name as news_category')
                ->latest('news.id')
                ->limit(40)
                ->get();
            foreach ($latestnews as $news) {
                $site->add(URL::to(strtolower($news->news_category)), $news->created_at, 1.0, 'daily');
            }
            $site->store('xml', 'sitemap');
        } catch (\Throwable $e) {
            // Non-blocking sitemap generation
        }
    }

    public function subscribeAjax(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:160',
        ]);

        $count = Maanuser::where('email', $request->email)->count();
        if ($count > 0) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => true, 'already_subscribed' => true, 'message' => 'You are already subscribed to Druk Gi Khabar morning briefings.']);
            }
            return $count;
        }
        Maanuser::updateOrCreate(['email' => $request->email]);
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'already_subscribed' => false, 'message' => 'Subscribed! Morning edition briefings will arrive for ' . $request->email . '.']);
        }
        return $request;
    }
}
