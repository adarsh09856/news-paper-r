<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function maanSearch(Request $request)
    {
        $term = trim((string) $request->input('search', ''));

        $baseQuery = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->where('news.status', 1);

        $searchQuery = clone $baseQuery;
        if ($term !== '') {
            $searchQuery->where(function ($q) use ($term) {
                $like = '%' . $term . '%';
                $q->where('news.title', 'LIKE', $like)
                    ->orWhere('news.dzongkha_title', 'LIKE', $like)
                    ->orWhere('news.summary', 'LIKE', $like)
                    ->orWhere('news.dzongkha_summary', 'LIKE', $like)
                    ->orWhere('news.description', 'LIKE', $like)
                    ->orWhere('news.location', 'LIKE', $like)
                    ->orWhere('newscategories.name', 'LIKE', $like);
            });
        }

        $searchnews = $searchQuery->select(
            'news.id', 'news.title', 'news.dzongkha_title', 'news.dzongkha_summary', 'news.location',
            'news.summary', 'news.description', 'news.image', 'news.date',
            'newssubcategories.name as news_subcategory', 'newscategories.name as news_category',
            'newscategories.dzongkha_name as news_category_dz', 'newscategories.slug as news_categoryslug',
            DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
        )
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->paginate(12);

        $popularsnews = (clone $baseQuery)
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.image', 'news.date', 'news.viewers',
                'newscategories.name as news_category', 'newscategories.slug as news_categoryslug'
            )
            ->orderByDesc('news.viewers')
            ->limit(5)
            ->get();

        $recentnews = (clone $baseQuery)
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.image', 'news.date',
                'newscategories.name as news_category', 'newscategories.slug as news_categoryslug'
            )
            ->orderByDesc('news.id')
            ->limit(5)
            ->get();

        return view('frontend.pages.search', compact('searchnews', 'popularsnews', 'recentnews'));
    }
}
