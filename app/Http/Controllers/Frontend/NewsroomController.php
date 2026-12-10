<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Epaper;
use App\Models\News;
use App\Models\NewsTip;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class NewsroomController extends Controller
{
    public function setLocale(Request $request)
    {
        $lang = $request->input('lang') === 'en' ? 'en' : 'dz';
        Session::put('druk_locale', $lang);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => true, 'lang' => $lang]);
        }

        return redirect()->back();
    }

    public function translateBatch(Request $request)
    {
        if (! newsroomFeature('enable_auto_translate', true)) {
            return response()->json([
                'ok' => false,
                'translations' => $request->input('texts', []),
            ]);
        }

        $validated = $request->validate([
            'target' => 'nullable|in:en',
            'texts' => 'required|array|min:1|max:30',
            'texts.*' => 'nullable|string|max:2000',
        ]);

        // Direction is strictly Dzongkha -> English
        $results = drukTranslateDzToEnBatch($validated['texts']);

        return response()->json([
            'ok' => true,
            'target' => 'en',
            'translations' => $results,
        ]);
    }

    public function submitNewsTip(Request $request)
    {
        if (! newsroomFeature('enable_news_tips', true)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'News tip submissions are currently disabled by administration.'], 403)
                : back()->with('tip_error', 'News tip submissions are currently disabled.');
        }

        $validated = $request->validate([
            'sender_name' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:100',
            'contact_info' => 'nullable|string|max:150',
            'tip_content' => 'required|string|min:8|max:2000',
        ]);

        $tip = NewsTip::create([
            'sender_name' => $validated['sender_name'] ?: 'Reader Correspondent',
            'location' => $validated['location'] ?: 'Thimphu',
            'contact_info' => $validated['contact_info'] ?? null,
            'tip_content' => trim($validated['tip_content']),
            'status' => 'new',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you. Your news tip has been delivered to our Thimphu editorial desk for verification.',
                'tip' => $tip,
            ]);
        }

        return redirect()->back()->with('tip_success', 'Thank you. Your news tip has been delivered to the newsroom.');
    }

    public function votePoll(Request $request)
    {
        if (! newsroomFeature('enable_reader_polls', true)) {
            return response()->json(['ok' => false, 'message' => 'Reader polls are currently disabled.'], 403);
        }

        $validated = $request->validate([
            'poll_id' => 'required|integer|exists:polls,id',
            'option_id' => 'required|integer|exists:poll_options,id',
        ]);

        $poll = Poll::with('options')->findOrFail($validated['poll_id']);
        $option = PollOption::where('poll_id', $poll->id)->findOrFail($validated['option_id']);

        $voterHash = hash('sha256', ($request->ip() ?: '0.0.0.0') . '|' . substr((string) $request->userAgent(), 0, 120));

        $existingVote = PollVote::where('poll_id', $poll->id)
            ->where('voter_hash', $voterHash)
            ->first();

        $alreadyVoted = false;

        if ($existingVote) {
            if ((int) $existingVote->poll_option_id === (int) $option->id) {
                $alreadyVoted = true;
            } else {
                DB::transaction(function () use ($existingVote, $option) {
                    PollOption::where('id', $existingVote->poll_option_id)
                        ->where('votes_count', '>', 0)
                        ->decrement('votes_count');
                    $option->increment('votes_count');
                    $existingVote->update(['poll_option_id' => $option->id]);
                });
            }
        } else {
            DB::transaction(function () use ($poll, $option, $voterHash) {
                PollVote::create([
                    'poll_id' => $poll->id,
                    'poll_option_id' => $option->id,
                    'voter_hash' => $voterHash,
                ]);
                $option->increment('votes_count');
            });
        }

        $poll->refresh();
        $poll->load('options');
        $totalVotes = max(1, (int) $poll->options->sum('votes_count'));

        return response()->json([
            'ok' => true,
            'already_voted' => $alreadyVoted,
            'selected_option_id' => $option->id,
            'total_votes' => (int) $poll->options->sum('votes_count'),
            'options' => $poll->options->map(function ($opt) use ($totalVotes) {
                return [
                    'id' => $opt->id,
                    'label' => $opt->label,
                    'votes_count' => (int) $opt->votes_count,
                    'percentage' => round(($opt->votes_count / $totalVotes) * 100),
                ];
            })->values(),
        ]);
    }

    public function searchArchive(Request $request)
    {
        $day = $request->input('day');
        $monthName = $request->input('month');
        $year = $request->input('year');

        $query = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->join('users', 'news.reporter_id', '=', 'users.id')
            ->select(
                'news.id',
                'news.title',
                'news.dzongkha_title',
                'news.summary',
                'news.date',
                'news.location',
                'news.image',
                'newscategories.name as news_category',
                'newscategories.dzongkha_name as news_category_dz',
                'newscategories.slug as news_categoryslug',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name")
            )
            ->where('news.status', 1);

        $monthsMap = [
            'January' => 1, 'February' => 2, 'March' => 3, 'April' => 4,
            'May' => 5, 'June' => 6, 'July' => 7, 'August' => 8,
            'September' => 9, 'October' => 10, 'November' => 11, 'December' => 12,
        ];

        if ($year && is_numeric($year)) {
            $yearQuery = clone $query;
            if ($yearQuery->whereYear('news.date', (int) $year)->exists()) {
                $query->whereYear('news.date', (int) $year);
                if ($monthName && isset($monthsMap[$monthName])) {
                    $mQuery = clone $query;
                    if ($mQuery->whereMonth('news.date', $monthsMap[$monthName])->exists()) {
                        $query->whereMonth('news.date', $monthsMap[$monthName]);
                    }
                }
                if ($day && is_numeric($day)) {
                    $dQuery = clone $query;
                    if ($dQuery->whereDay('news.date', (int) $day)->exists()) {
                        $query->whereDay('news.date', (int) $day);
                    }
                }
            }
        }

        $items = $query->orderByDesc('news.date')->orderByDesc('news.id')->limit(12)->get()->map(function ($item) {
            $slug = $item->news_categoryslug ? strtolower($item->news_categoryslug) : 'national-news';
            $url = \Illuminate\Support\Facades\Route::has($slug . '.details')
                ? route($slug . '.details', ['id' => $item->id, 'slug' => \Illuminate\Support\Str::slug($item->title)])
                : url('/');

            return [
                'id' => $item->id,
                'title' => $item->title,
                'dzongkha_title' => $item->dzongkha_title,
                'summary' => \Illuminate\Support\Str::limit($item->summary, 110),
                'category' => $item->news_category,
                'category_dz' => $item->news_category_dz ?: $item->news_category,
                'date' => $item->date ? date('d M Y', strtotime($item->date)) : '',
                'location' => $item->location ?: 'Thimphu',
                'reporter_name' => $item->reporter_name,
                'image' => asset(primaryArticleImage($item->image)),
                'url' => $url,
            ];
        });

        return response()->json([
            'ok' => true,
            'label' => trim(($day ? $day . ' ' : '') . ($monthName ?: '') . ' ' . ($year ?: '')),
            'count' => $items->count(),
            'items' => $items,
        ]);
    }

    public function blogDetails($id)
    {
        $blog = Blog::join('blogsubcategories', 'blogs.blogsubcategory_id', '=', 'blogsubcategories.id')
            ->join('blogcategories', 'blogsubcategories.category_id', '=', 'blogcategories.id')
            ->join('users', 'blogs.user_id', '=', 'users.id')
            ->select(
                'blogs.*',
                'blogsubcategories.name as subcategory_name',
                'blogcategories.name as category_name',
                DB::raw("CONCAT(users.first_name,' ',users.last_name) AS author_name"),
                'users.bureau_location as author_location',
                'users.beat_title as author_beat'
            )
            ->where('blogs.id', $id)
            ->where('blogs.status', 1)
            ->firstOrFail();

        $relatedBlogs = Blog::join('users', 'blogs.user_id', '=', 'users.id')
            ->select('blogs.*', DB::raw("CONCAT(users.first_name,' ',users.last_name) AS author_name"))
            ->where('blogs.id', '!=', $id)
            ->where('blogs.status', 1)
            ->orderByDesc('blogs.id')
            ->limit(6)
            ->get();

        $latestDispatches = News::join('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->join('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->select(
                'news.id', 'news.title', 'news.dzongkha_title', 'news.location', 'news.date',
                'newscategories.name as news_category', 'newscategories.dzongkha_name as news_category_dz', 'newscategories.slug as news_categoryslug'
            )
            ->where('news.status', 1)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->limit(5)
            ->get();

        $wordBody = trim(strip_tags((string) ($blog->description ?: $blog->dzongkha_description)));
        $readMinutes = max(2, (int) ceil(max(str_word_count($wordBody), mb_strlen($wordBody) / 6) / 180));
        $activePoll = activePoll();
        $bhutanEpapersList = bhutanEpapers();
        $adSlot = advertisement();

        return view('frontend.pages.blog_details', compact(
            'blog', 'relatedBlogs', 'latestDispatches', 'readMinutes',
            'activePoll', 'bhutanEpapersList', 'adSlot'
        ));
    }

    public function trackEpaperDownload(Epaper $epaper)
    {
        $epaper->increment('downloads_count');

        if ($epaper->pdf_path && file_exists(base_path($epaper->pdf_path))) {
            return response()->download(base_path($epaper->pdf_path), \Illuminate\Support\Str::slug($epaper->title) . '.pdf');
        }

        return response()->json([
            'ok' => true,
            'downloads_count' => $epaper->downloads_count,
            'edition_date' => $epaper->edition_date ? $epaper->edition_date->format('d F Y') : '',
            'title' => $epaper->title,
        ]);
    }
}
