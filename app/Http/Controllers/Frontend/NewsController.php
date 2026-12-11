<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newscomment;
use App\Models\Socialshare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsController extends Controller
{
    private function joinedNewsQuery()
    {
        return News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->where('news.status', 1);
    }

    public function maanNewsComment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'comment' => 'required|string|min:3|max:2000',
        ]);
        $newscomments = new Newscomment();
        $newscomments->news_id = $id;
        $newscomments->name = $request->name;
        $newscomments->email = $request->email;
        $newscomments->comment = $request->comment;
        $newscomments->status = 1;
        $newscomments->save();
        createNewsroomNotification([
            'audience' => 'admin',
            'category' => 'comment',
            'title' => 'New Reader Comment by ' . $request->name,
            'message' => \Illuminate\Support\Str::limit($request->comment, 90),
            'action_url' => route('admin.newsroom.comments'),
        ]);
        return redirect()->back()->with('comment_success', 'Thank you! Your comment has been published.');
    }

    public function maanNews($newscategory = null)
    {
        if (empty($newscategory)) {
            $newscategory = trim((string) request()->segment(1));
        }
        $needle = trim(strtolower(urldecode((string) $newscategory)));
        if (in_array($needle, ['atrs-news', 'photo-gallery', 'photo gallery'], true)) {
            return redirect()->route('photogallery');
        }
        if (in_array($needle, ['advertising', 'advertisement'], true)) {
            $needle = 'announcement';
        }
        $newscategorysingle = Newscategory::where('type', 'news')
            ->where(function ($q) use ($needle, $newscategory) {
                $q->whereRaw('LOWER(slug) = ?', [$needle])
                    ->orWhereRaw('LOWER(name) = ?', [$needle])
                    ->orWhere('slug', $newscategory)
                    ->orWhere('name', $newscategory);
            })
            ->firstOrFail();

        $allnews = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description', 'news.location',
                'news.summary', 'news.description', 'news.image', 'news.date', 'news.viewers', 'news.translation_reviewed',
                'newssubcategories.name as news_subcategory', 'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz', 'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('newscategories.id', $newscategorysingle->id)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->paginate(12);

        $popularallnews = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.image', 'news.date', 'news.viewers', 'news.location',
                'newscategories.name as news_category', 'newscategories.slug as news_categoryslug'
            )
            ->where('newscategories.id', $newscategorysingle->id)
            ->orderByDesc('news.viewers')
            ->limit(5)
            ->get();

        $recentallnews = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.image', 'news.date', 'news.location',
                'newscategories.name as news_category', 'newscategories.slug as news_categoryslug'
            )
            ->where('newscategories.id', $newscategorysingle->id)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->limit(5)
            ->get();

        $activePoll = activePoll();
        $bhutanEpapersList = bhutanEpapers();
        $adSlot = advertisement();

        return view('frontend.pages.news', compact(
            'allnews', 'popularallnews', 'recentallnews', 'newscategorysingle',
            'activePoll', 'bhutanEpapersList', 'adSlot'
        ));
    }

    public function maanNewsDetails($id, $slug = null)
    {
        $getnews = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.reporter_id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.dzongkha_description',
                'news.location', 'news.tags', 'news.summary', 'news.description', 'news.meta_keyword',
                'news.meta_description', 'news.image', 'news.date', 'news.viewers', 'news.translation_reviewed',
                'newssubcategories.name as news_subcategory', 'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz', 'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name"),
                'users.bureau_location as reporter_bureau',
                'users.beat_title as reporter_beat'
            )
            ->where('news.id', $id)
            ->first();
        abort_if(! $getnews, 404);

        News::where('id', $id)->increment('viewers');
        $getnews->viewers = ((int) $getnews->viewers) + 1;

        $newscomments = Newscomment::where('news_id', $id)
            ->where('status', 1)
            ->orderByDesc('id')
            ->paginate(10);

        $relatedgetsnews = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary',
                'news.location', 'news.summary', 'news.image', 'news.date',
                'newscategories.name as news_category', 'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('news.id', '!=', $id)
            ->where('newscategories.name', $getnews->news_category)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->limit(6)
            ->get();

        $latestDispatches = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.location', 'news.date',
                'newscategories.name as news_category', 'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug'
            )
            ->where('news.id', '!=', $id)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->limit(6)
            ->get();

        $recommendedStories = $this->joinedNewsQuery()
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.location', 'news.image', 'news.date',
                'newscategories.name as news_category', 'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug'
            )
            ->where('news.id', '!=', $id)
            ->where('newscategories.name', '!=', $getnews->news_category)
            ->orderByDesc('news.viewers')
            ->limit(4)
            ->get();

        $prevStory = $this->joinedNewsQuery()
            ->select('news.id', 'news.title', 'news.dzongkha_title', 'newscategories.slug as news_categoryslug')
            ->where('news.id', '<', $id)
            ->orderByDesc('news.id')
            ->first();

        $nextStory = $this->joinedNewsQuery()
            ->select('news.id', 'news.title', 'news.dzongkha_title', 'newscategories.slug as news_categoryslug')
            ->where('news.id', '>', $id)
            ->orderBy('news.id')
            ->first();

        $reporterArticleCount = News::where('reporter_id', $getnews->reporter_id)
            ->where('status', 1)
            ->count();

        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $getnews->description)) / 180));
        $socials = Socialshare::where('status', 1)->get();
        $activePoll = activePoll();
        $bhutanEpapersList = bhutanEpapers();
        $adSlot = advertisement();

        return view('frontend.pages.news_details', compact(
            'getnews', 'relatedgetsnews', 'latestDispatches', 'recommendedStories',
            'prevStory', 'nextStory', 'reporterArticleCount', 'readMinutes',
            'newscomments', 'socials', 'activePoll', 'bhutanEpapersList', 'adSlot'
        ));
    }
}
