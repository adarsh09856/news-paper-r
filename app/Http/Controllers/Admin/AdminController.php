<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BhutanEvent;
use App\Models\Blog;
use App\Models\Epaper;
use App\Models\Maanuser;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newscomment;
use App\Models\NewsroomAuditLog;
use App\Models\NewsTip;
use App\Models\Photogallery;
use App\Models\Poll;
use App\Models\User;
use App\Models\Videogallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function maanDashboard()
    {
        $user = Auth::user();

        if ((int) $user->user_type >= 2) {
            $admin = User::where('user_type', '>=', '3')->where('is_active', 1)->count();
            $publish_news = News::where('status', 1)->count();
            $unpublish_news = News::where('status', 0)->count();
            $breaking_count = News::where('breaking_news', 1)->where('status', 1)->count();
            $total_views = (int) News::sum('viewers');
            $subscribe = Maanuser::count();
            $blogs_count = Blog::count();
            $comments_count = Newscomment::count();
            $new_tips_count = NewsTip::where('status', 'new')->count();
            $total_tips_count = NewsTip::count();
            $events_count = BhutanEvent::where('status', 1)->count();
            $epapers_count = Epaper::where('status', 1)->count();
            $photos_count = Photogallery::count();
            $videos_count = Videogallery::count();
            $team_count = User::where('is_active', 1)->count();

            $roleBreakdown = [
                'Super Admin' => User::where('user_type', '4')->count(),
                'Admin' => User::where('user_type', '3')->count(),
                'Editor' => User::where('user_type', '2')->count(),
                'Reporter' => User::where('user_type', '0')->count(),
                'Accountant' => User::where('user_type', '1')->count(),
            ];

            $categoryStats = Newscategory::where('type', 'news')
                ->leftJoin('newssubcategories', 'newscategories.id', '=', 'newssubcategories.category_id')
                ->leftJoin('news', 'newssubcategories.id', '=', 'news.subcategory_id')
                ->select(
                    'newscategories.name',
                    'newscategories.dzongkha_name',
                    DB::raw('COUNT(news.id) as articles_count'),
                    DB::raw('COALESCE(SUM(news.viewers), 0) as total_views')
                )
                ->groupBy('newscategories.id', 'newscategories.name', 'newscategories.dzongkha_name')
                ->orderByDesc('total_views')
                ->limit(8)
                ->get();

            $recentNews = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
                ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
                ->join('users', 'news.reporter_id', '=', 'users.id')
                ->select(
                    'news.id', 'news.title', 'news.status', 'news.breaking_news',
                    'news.viewers', 'news.date', 'news.location',
                    'newscategories.name as category_name',
                    DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
                )
                ->orderByDesc('news.id')
                ->limit(7)
                ->get();

            $recentTips = NewsTip::orderByDesc('id')->limit(5)->get();
            $recentComments = Newscomment::join('news', 'newscomments.news_id', '=', 'news.id')
                ->select('newscomments.*', 'news.title as news_title')
                ->orderByDesc('newscomments.id')
                ->limit(5)
                ->get();

            $activePoll = activePoll();
            $auditLogs = $user->hasRole('super-admin')
                ? NewsroomAuditLog::orderByDesc('id')->limit(8)->get()
                : collect();

            return view('admin.pages.dashboard', compact(
                'admin', 'publish_news', 'unpublish_news', 'breaking_count',
                'total_views', 'subscribe', 'blogs_count', 'comments_count',
                'new_tips_count', 'total_tips_count', 'events_count', 'epapers_count',
                'photos_count', 'videos_count', 'team_count', 'roleBreakdown',
                'categoryStats', 'recentNews', 'recentTips', 'recentComments',
                'activePoll', 'auditLogs'
            ));
        }

        $myStoriesCount = News::where('reporter_id', $user->id)->orWhere('user_id', $user->id)->count();
        $myPublishedCount = News::where(function ($q) use ($user) {
            $q->where('reporter_id', $user->id)->orWhere('user_id', $user->id);
        })->where('status', 1)->count();
        $myViewsCount = (int) News::where('reporter_id', $user->id)->orWhere('user_id', $user->id)->sum('viewers');
        $assignedTips = NewsTip::where('assigned_reporter_id', $user->id)->orWhere('status', 'new')->orderByDesc('id')->limit(6)->get();
        $myRecentNews = News::where('reporter_id', $user->id)->orWhere('user_id', $user->id)->orderByDesc('id')->limit(6)->get();

        return view('admin.pages.dashboard2', compact(
            'myStoriesCount', 'myPublishedCount', 'myViewsCount', 'assignedTips', 'myRecentNews'
        ));
    }
}
