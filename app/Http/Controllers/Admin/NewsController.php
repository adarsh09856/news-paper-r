<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newsspeciality;
use App\Models\Newssubcategory;
use App\Models\NewsTip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class NewsController extends Controller
{
    public function maanNewsIndex()
    {
        $newsall = News::leftJoin('newssubcategories', 'news.subcategory_id', '=', 'newssubcategories.id')
            ->leftJoin('newscategories', 'newssubcategories.category_id', '=', 'newscategories.id')
            ->select('news.*', 'newscategories.name as news_category', 'newscategories.slug as news_categoryslug')
            ->orderByDesc('news.id')
            ->paginate(12);
        return view('admin.pages.news.news.index',compact('newsall'));
    }

    public function maanNewsCreate(Request $request)
    {
        if ($request->ajax()){
            $newssubcategory = Newssubcategory::where('category_id',$request->newscategory_id)->get();
            return response()->json($newssubcategory);
        }

        $newscategories     = Newscategory::where('type','news')->get();
        $newsspecialities   = Newsspeciality::all();
        $newsreporters      = User::whereIn('user_type',['0','2','3','4'])->get();
        $fromTip            = $request->filled('tip_id') ? NewsTip::find($request->tip_id) : null;
        return view('admin.pages.news.news.create',compact('newscategories','newsspecialities','newsreporters','fromTip'));
    }

    public function maanNewsStore(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'summary'=>'required',
            'description'=>'required',
            'category_id'=>'required',
            'subcategory_id'=>'required',
        ]);

        $news_image_urls = [];
        if ($request->hasFile('image')){
            $request->validate([
                'image.*'=>'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            ]);
            $news_destinationPath = base_path() . '/public/uploads/images/newsimages/';
            File::ensureDirectoryExists($news_destinationPath);
            $news_image_url = [];
            foreach ($request->file('image') as $image) {
                $news_imagename         = $image->getClientOriginalName();
                $news_image             = 'maannewsimage' . date('dmY_His') . '_' . $news_imagename;
                $news_image_url[]       = 'public/uploads/images/newsimages/' . $news_image;
                $news_success           = $image->move($news_destinationPath, $news_image);
            }
            if (!empty($news_success)){
                $news_image_urls = $news_image_url ;
            }
        } else {
            $news_image_urls = ['public/uploads/images/bhutan/hero-dzong.webp'];
        }

        $dzTitle = trim((string) $request->input('dzongkha_title', ''));
        $dzSummary = trim((string) $request->input('dzongkha_summary', ''));
        if (newsroomFeature('enable_auto_translate', true)) {
            if ($dzTitle === '' && trim((string) $request->title) !== '') {
                $dzTitle = drukAutoTranslate((string) $request->title, 'dz');
            }
            if ($dzSummary === '' && trim((string) $request->summary) !== '') {
                $dzSummary = drukAutoTranslate((string) $request->summary, 'dz');
            }
        }

        $data['title']            = $request->title;
        $data['dzongkha_title']   = $dzTitle ?: null;
        $data['dzongkha_summary'] = $dzSummary ?: null;
        $data['location']         = $request->input('location') ?: 'Thimphu';
        $data['summary']          = trim($request->summary);
        $data['description']      = trim($request->description);
        $data['subcategory_id']   = $request->subcategory_id;
        $data['date']             = $request->filled('date') ? date('Y-m-d', strtotime($request->date)) : date('Y-m-d');
        $data['tags']             = $request->input('tags') ?: 'Bhutan,News,' . $data['location'];
        $data['speciality_id']    = $request->input('speciality_id') ?: (optional(Newsspeciality::first())->id ?? 1);
        $data['reporter_id']      = $request->input('reporter_id') ?: Auth::user()->id;
        $data['meta_keyword']     = $request->input('meta_keyword') ?: $data['title'];
        $data['meta_description'] = $request->input('meta_description') ?: $data['summary'];
        $data['status']           = $request->boolean('status') ? 1 : 0;
        $data['breaking_news']    = $request->boolean('breaking_news') ? 1 : 0;
        $data['image']            = json_encode($news_image_urls);
        $data['user_id']          = Auth::user()->id;
        $createdNews = News::create($data);

        if ($request->filled('source_tip_id')) {
            NewsTip::where('id', $request->source_tip_id)->update([
                'status' => 'assigned',
                'assigned_reporter_id' => $data['reporter_id'],
                'admin_notes' => 'Converted to article #' . $createdNews->id,
            ]);
        }

        recordNewsroomAudit('news.created', 'News', $createdNews->id, 'Created article: ' . $createdNews->title);

        //post count
        $postcount                  = Newscategory::where('id',$request->category_id)->value('post_counter');
        $datapost['post_counter']   = $postcount + 1;
        Newscategory::where('id',$request->category_id)->update($datapost);
        //session message
        $this->setSuccess('Inserted');
        //redirect route
        return redirect()->route('admin.news') ;
    }

    public function maanNewsEdit(Request $request,News $news)
    {
        $newscategories         = Newscategory::where('type','news')->get();
        $newsspecialities       = Newsspeciality::all();
        $newsreporters          = User::whereIn('user_type',['0','2','3','4'])->get();
        $newscategoryid         = Newssubcategory::where('id',$news->subcategory_id)->value('category_id');
        $newssubcategories      = Newssubcategory::where('category_id',$newscategoryid)->get();
        if ($request->ajax()){
            $newssubcategory    = Newssubcategory::where('category_id',$request->newscategory_id)->get();
            return response()->json($newssubcategory);
        }
        return view('admin.pages.news.news.edit',compact('news','newscategories','newsspecialities','newsreporters','newscategoryid','newssubcategories'));
    }

    public function maanNewsUpdate(Request $request, News $news)
    {
     $request->validate([
         'title'=>'required',
         'summary'=>'required',
         'description'=>'required',
         'category_id'=>'required',
         'subcategory_id'=>'required',
         'date'=>'required',
         'tags'=>'required',
         'speciality_id'=>'required',
         'reporter_id'=>'required',
         'meta_keyword'=>'required',
         'meta_description'=>'required',
     ]);
     if ($request->hasFile('image')){
         $request->validate([
             'image.*'=>'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
         ]);
         $getimages = json_decode($news->image);
         if (is_array($getimages)){
             foreach ($getimages as $image){
                 if ($image && ! str_starts_with($image, 'public/uploads/images/bhutan/') && File::exists($image)){
                     unlink($image);
                 }
             }
         }
         $news_image_url = [];
         $news_destinationPath = base_path() . '/public/uploads/images/newsimages/';
         File::ensureDirectoryExists($news_destinationPath);
         foreach ($request->file('image') as $image) {
             $news_imagename        = $image->getClientOriginalName();
             $news_image            = 'maannewsimage' . date('dmY_His') . '_' . $news_imagename;
             $news_image_url[]      = 'public/uploads/images/newsimages/' . $news_image;
             $news_success          = $image->move($news_destinationPath, $news_image);
         }
         if ($news_success){
             $news_image_urls = json_encode($news_image_url); ;

         }
     }else{
         $news_image_urls = $news->image ;
     }
        $dzTitle = trim((string) $request->input('dzongkha_title', $news->dzongkha_title ?? ''));
        $dzSummary = trim((string) $request->input('dzongkha_summary', $news->dzongkha_summary ?? ''));
        if (newsroomFeature('enable_auto_translate', true)) {
            if ($dzTitle === '' && trim((string) $request->title) !== '') {
                $dzTitle = drukAutoTranslate((string) $request->title, 'dz');
            }
            if ($dzSummary === '' && trim((string) $request->summary) !== '') {
                $dzSummary = drukAutoTranslate((string) $request->summary, 'dz');
            }
        }

        $data['title']              = $request->title;
        $data['dzongkha_title']     = $dzTitle ?: null;
        $data['dzongkha_summary']   = $dzSummary ?: null;
        $data['location']           = $request->input('location', $news->location ?? 'Thimphu');
        $data['summary']            = trim($request->summary);
        $data['description']        = trim($request->description);
        $data['subcategory_id']     = $request->subcategory_id;
        $data['date']               = date('Y-m-d', strtotime($request->date));
        $data['tags']               = $request->tags;
        $data['speciality_id']      = $request->speciality_id;
        $data['reporter_id']        = $request->reporter_id;
        $data['meta_keyword']       = $request->meta_keyword;
        $data['meta_description']   = $request->meta_description;
        if($request->status){
            $data['status']         = 1 ;
        }else{
            $data['status']           = 0 ;
        }
        if($request->breaking_news){
            $data['breaking_news'] = 1 ;
        }else{
            $data['breaking_news'] = 0 ;
        }
        $data['image']          = $news_image_urls;
        $data['user_id']        = Auth::user()->id;
        News::where('id',$news->id)->update($data);
        recordNewsroomAudit('news.updated', 'News', $news->id, 'Updated article: ' . $request->title);
        //session message
        $this->setSuccess('Updated');
        //redirect route
        return redirect()->route('admin.news') ;
    }

    public function maanNewsDestroy(News $news)
    {
        $images = json_decode($news->image);
        if (is_array($images)) {
            foreach ($images as $image){
                if ($image && ! str_starts_with($image, 'public/uploads/images/bhutan/') && File::exists($image)){
                    unlink($image);
                }
            }
        }

        recordNewsroomAudit('news.deleted', 'News', $news->id, 'Deleted article: ' . $news->title);
        $news->delete();
        //post count
        $postcount = Newssubcategory::join('newscategories','newssubcategories.category_id','=','newscategories.id')
            ->where('newssubcategories.id',$news->subcategory_id)
            ->select('newscategories.id','newscategories.post_counter')
            ->first();
        if ($postcount) {
            $datapost['post_counter'] = max(0, (int) $postcount->post_counter - 1);
            Newscategory::where('id',$postcount->id)->update($datapost);
        }

        return redirect()->route('admin.news');
    }
}
