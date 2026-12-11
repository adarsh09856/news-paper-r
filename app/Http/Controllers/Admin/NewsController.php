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

    public function translateDzToEnPreview(Request $request)
    {
        $request->validate([
            'dzongkha_title' => 'nullable|string|max:500',
            'dzongkha_summary' => 'nullable|string|max:2000',
            'dzongkha_description' => 'nullable|string|max:25000',
        ]);

        $dzTitle = trim((string) $request->input('dzongkha_title', ''));
        $dzSummary = trim((string) $request->input('dzongkha_summary', ''));
        $dzBody = trim((string) $request->input('dzongkha_description', ''));

        $pairResults = drukTranslateDzToEnBatch([$dzTitle, $dzSummary]);

        return response()->json([
            'ok' => true,
            'title' => $pairResults[0] ?? '',
            'summary' => $pairResults[1] ?? '',
            'description' => $dzBody !== '' ? drukTranslateHtmlDzToEn($dzBody) : '',
        ]);
    }

    public function maanNewsStore(Request $request)
    {
        $request->validate([
            'title'=>'required_without:dzongkha_title',
            'summary'=>'required_without:dzongkha_summary',
            'description'=>'required_without:dzongkha_description',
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

        $dzTitle = drukSanitizeDzongkhaText((string) $request->input('dzongkha_title', ''));
        $dzSummary = drukSanitizeDzongkhaText((string) $request->input('dzongkha_summary', ''));
        $dzDescription = drukSanitizeDzongkhaText((string) $request->input('dzongkha_description', ''));

        $enTitle = trim((string) $request->input('title', ''));
        $enSummary = trim((string) $request->input('summary', ''));
        $enDescription = trim((string) $request->input('description', ''));

        // Corrected translation direction: Dzongkha -> English only (never overwrite Dzongkha with MT)
        if (newsroomFeature('enable_auto_translate', true)) {
            if (($enTitle === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enTitle)) && $dzTitle !== '') {
                $enTitle = drukTranslateDzToEn($dzTitle);
            }
            if (($enSummary === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enSummary)) && $dzSummary !== '') {
                $enSummary = drukTranslateDzToEn($dzSummary);
            }
            if (($enDescription === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enDescription)) && $dzDescription !== '') {
                $enDescription = drukTranslateHtmlDzToEn($dzDescription);
            }
        }

        $data['title']                = mb_substr($enTitle ?: $dzTitle, 0, 250);
        $data['dzongkha_title']       = $dzTitle ? mb_substr($dzTitle, 0, 250) : null;
        $data['dzongkha_summary']     = $dzSummary ?: null;
        $data['dzongkha_description'] = $dzDescription ?: null;
        $data['translation_reviewed'] = $request->boolean('translation_reviewed') ? 1 : 0;
        $data['location']             = mb_substr((string) ($request->input('location') ?: 'Thimphu'), 0, 250);
        $data['summary']              = mb_substr($enSummary ?: $dzSummary, 0, 250);
        $data['description']          = $enDescription ?: $dzDescription;
        $data['subcategory_id']       = $request->subcategory_id;
        $data['date']                 = $request->filled('date') ? date('Y-m-d', strtotime($request->date)) : date('Y-m-d');
        $data['tags']                 = rtrim(mb_substr((string) ($request->input('tags') ?: 'Bhutan,Dzongkha,News,' . $data['location']), 0, 48), ', ');
        $data['speciality_id']        = $request->input('speciality_id') ?: (optional(Newsspeciality::first())->id ?? 1);
        $data['reporter_id']          = $request->input('reporter_id') ?: Auth::user()->id;
        $data['meta_keyword']         = $request->input('meta_keyword') ?: $data['title'];
        $data['meta_description']     = $request->input('meta_description') ?: $data['summary'];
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
        if ($createdNews->status && $createdNews->breaking_news) {
            createNewsroomNotification([
                'audience' => 'public',
                'category' => 'breaking',
                'title' => 'Breaking: ' . $createdNews->title,
                'dzongkha_title' => $createdNews->dzongkha_title ?: $createdNews->title,
                'message' => \Illuminate\Support\Str::limit((string) $createdNews->summary, 110),
                'action_url' => route('home'),
            ]);
        }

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
         'title'=>'required_without:dzongkha_title',
         'summary'=>'required_without:dzongkha_summary',
         'description'=>'required_without:dzongkha_description',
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
        $dzTitle = drukSanitizeDzongkhaText((string) $request->input('dzongkha_title', $news->dzongkha_title ?? ''));
        $dzSummary = drukSanitizeDzongkhaText((string) $request->input('dzongkha_summary', $news->dzongkha_summary ?? ''));
        $dzDescription = drukSanitizeDzongkhaText((string) $request->input('dzongkha_description', $news->dzongkha_description ?? ''));

        $enTitle = trim((string) $request->input('title', ''));
        $enSummary = trim((string) $request->input('summary', ''));
        $enDescription = trim((string) $request->input('description', ''));

        if (newsroomFeature('enable_auto_translate', true)) {
            if (($enTitle === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enTitle)) && $dzTitle !== '') {
                $enTitle = drukTranslateDzToEn($dzTitle);
            }
            if (($enSummary === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enSummary)) && $dzSummary !== '') {
                $enSummary = drukTranslateDzToEn($dzSummary);
            }
            if (($enDescription === '' || preg_match('/[\x{0F00}-\x{0FFF}]/u', $enDescription)) && $dzDescription !== '') {
                $enDescription = drukTranslateHtmlDzToEn($dzDescription);
            }
        }

        $data['title']                = mb_substr($enTitle ?: $dzTitle, 0, 250);
        $data['dzongkha_title']       = $dzTitle ? mb_substr($dzTitle, 0, 250) : null;
        $data['dzongkha_summary']     = $dzSummary ?: null;
        $data['dzongkha_description'] = $dzDescription ?: null;
        $data['translation_reviewed'] = $request->boolean('translation_reviewed') ? 1 : 0;
        $data['location']             = mb_substr((string) $request->input('location', $news->location ?? 'Thimphu'), 0, 250);
        $data['summary']              = mb_substr($enSummary ?: $dzSummary, 0, 250);
        $data['description']          = $enDescription ?: $dzDescription;
        $data['subcategory_id']     = $request->subcategory_id;
        $data['date']               = date('Y-m-d', strtotime($request->date));
        $data['tags']               = rtrim(mb_substr((string) $request->tags, 0, 48), ', ');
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
