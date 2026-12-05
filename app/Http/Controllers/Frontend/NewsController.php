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
    public function maanNewsComment(Request $request,$id)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'comment'=>'required'
        ]);
        $newscomments = new Newscomment();
        $newscomments->news_id = $id;
        $newscomments->name = $request->name;
        $newscomments->email = $request->email;
        $newscomments->comment = $request->comment;
        $newscomments->status = 1;
        $newscomments->save();
        return redirect()->back()->with('comment_success', 'Thank you! Your comment has been published.');
    }

    public function maanNews($newscategory)
    {
        $newscategorysingle = Newscategory::where('slug', $newscategory)
            ->orWhere('name', ucfirst($newscategory))
            ->firstOrFail();
        $allnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
            ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->join('users','news.reporter_id','=','users.id')
            ->select('news.id','news.title','news.dzongkha_title','news.dzongkha_summary','news.location','news.summary','news.description','news.image','news.date','newssubcategories.name as news_subcategory','newscategories.name as news_category','newscategories.dzongkha_name as news_category_dz','newscategories.slug as news_categoryslug',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name"))
            ->where('newscategories.id',$newscategorysingle->id)
            ->where('news.status',1)
            ->orderByDesc('news.id')
            ->paginate(10);

        $popularallnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
            ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->select('news.id','news.title','news.image','news.date','newscategories.slug as news_categoryslug')
            ->where('newscategories.id',$newscategorysingle->id)
            ->where('news.status',1)
            ->orderByDesc('news.viewers')
            ->limit(4)
            ->get();
        $recentallnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
            ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->select('news.id','news.title','news.image','news.date','newscategories.slug as news_categoryslug')
            ->where('newscategories.id',$newscategorysingle->id)
            ->where('news.status',1)
            ->orderByDesc('news.id')
            ->limit(5)
            ->get();
        return view('frontend.pages.news',compact('allnews','popularallnews','recentallnews','newscategorysingle'));
    }

    public function maanNewsDetails($id,$slug=null)
    {
        $viewers = News::where('id',$id)->value('viewers');
        $data['viewers'] = $viewers +1 ;
        //update
        News::where('id',$id)->update($data) ;
        // get comments
        $newscomments = Newscomment::where('news_id',$id)->where('status', 1)->orderByDesc('id')->paginate(10);

        $getnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
            ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->join('users','news.reporter_id','=','users.id')
            ->select('news.id','news.title','news.dzongkha_title','news.dzongkha_summary','news.location','news.summary','news.description','news.meta_keyword','news.meta_description','news.image','news.date','news.viewers','newssubcategories.name as news_subcategory','newscategories.name as news_category','newscategories.dzongkha_name as news_category_dz','newscategories.slug as news_categoryslug',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name"))
            ->where('news.id',$id)
            ->where('news.status',1)
            ->first();
        abort_if(! $getnews, 404);
        //related news
        $relatedgetsnews = News::join('newssubcategories','news.subcategory_id','=','newssubcategories.id')
            ->join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->join('users','news.reporter_id','=','users.id')
            ->select('news.id','news.title','news.summary','news.image','news.date','newscategories.slug as news_categoryslug',DB::raw("CONCAT(users.first_name,' ',users.last_name) AS reporter_name"))
            ->where('news.id','!=',$id)
            ->where('news.status',1)
            ->where('newscategories.name',$getnews->news_category)
            ->orderByDesc('news.date')
            ->orderByDesc('news.id')
            ->limit(3)
            ->get();
        $socials = Socialshare::all();

        return view('frontend.pages.news_details',compact('getnews','relatedgetsnews','newscomments','socials'));
    }
}
