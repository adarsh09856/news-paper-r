<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newscategory;
use App\Models\Newssubcategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class NewscategoryController extends Controller
{
    /**
     * Display a listing of the News Category.
     *
     */
    public function maanNewsCategoryIndex()
    {
        $categories = Newscategory::paginate(10);

        return view('admin.pages.news.category.index',compact('categories'));
    }
    /**
     * Store a listing of the requested data.
     *
     */
    public function maanNewsCategoryStore(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'slug'=>'required',
            'type'=>'required',
        ]);
        if ($request->hasFile('image')){
            $request->validate([
                'image'=> 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            ]);
        }
        $getnewscategory = null;
        $getnewscategoryexist = Newscategory::where('type',$request->type)->exists();
        if ($getnewscategoryexist) {
            $getnewscategory = Newscategory::where('type',$request->type)->first();
            if ($getnewscategory->type=='home' || $getnewscategory->type=='contact') {
                $newscategories = $getnewscategory ;
            }else{
                $newscategories           = new Newscategory();
            }
        }else {
            $newscategories           = new Newscategory();
        }

        $image_urls = $newscategories->image ?: 'public/uploads/images/bhutan/hero-dzong.webp';
        if ($request->hasFile('image')){
            if ($getnewscategory && ($getnewscategory->type=='home' || $getnewscategory->type=='contact')) {
                if ($newscategories->image && ! str_starts_with($newscategories->image, 'public/uploads/images/bhutan/') && File::exists($newscategories->image)){
                    unlink($newscategories->image);
                }
            }

            $image            = trim(str_replace(' ', '_', strtolower($request->name))).'_'.date('YmdHis').'.'.$request->image->getClientOriginalExtension();
            $image_url          = 'public/uploads/images/news_category/' . $image;
            $destinationPath    = base_path() . '/public/uploads/images/news_category/';
            File::ensureDirectoryExists($destinationPath);
            $success            = $request->image->move($destinationPath, $image);
            if ($success){
                $image_urls     = $image_url ;
            }
        }

        $newscategories->name          = trim($request->name) ;
        $newscategories->dzongkha_name = trim((string) $request->input('dzongkha_name', ''));
        $newscategories->slug          = trim(strtolower($request->slug)) ;
        $newscategories->type          = trim(strtolower($request->type)) ;
        $newscategories->image         = $image_urls ;
        $newscategories->menu_publish  = 1 ;
        $newscategories->user_id       = Auth()->user()->id;
        $newscategories->save();

        if (! Newssubcategory::where('category_id', $newscategories->id)->exists()) {
            Newssubcategory::create([
                'category_id' => $newscategories->id,
                'name' => $newscategories->name . ' Desk',
                'user_id' => Auth()->user()->id,
            ]);
        }

        Artisan::call('route:clear');
        recordNewsroomAudit('category.created', 'Newscategory', $newscategories->id, 'Created category: ' . $newscategories->name);
        $this->setSuccess('Inserted');
        return redirect()->route('admin.news.category');
    }
    /**
     * Display a listing of the News Category edit data.
     *
     */

    /**
     * Updated a listing of the  requested data.
     *
     */
    public function maanNewsCategoryUpdate(Request $request, Newscategory $newscategory)
    {
         $request->validate([
             'name' => 'required',
             'slug' => 'required',
             'type' => 'required',
         ]);
        if ($request->hasFile('image')){
            $request->validate([
                'image'=> 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            ]);
            if ($newscategory->image && ! str_starts_with($newscategory->image, 'public/uploads/images/bhutan/') && File::exists($newscategory->image)){
                unlink($newscategory->image);
            }

            $image            = trim(str_replace(' ', '_', strtolower($request->name))).'_'.date('YmdHis').'.'.$request->image->getClientOriginalExtension();
            $image_url          = 'public/uploads/images/news_category/' . $image;
            $destinationPath    = base_path() . '/public/uploads/images/news_category/';
            File::ensureDirectoryExists($destinationPath);
            $success            = $request->image->move($destinationPath, $image);
            $image_urls         = $success ? $image_url : $newscategory->image;
        }else{
            $image_urls         = $newscategory->image ;
        }


        Newscategory::updateOrCreate(
            ['id'=>$newscategory->id],
            [
                'name'=>$request->name,
                'dzongkha_name'=>trim((string) $request->input('dzongkha_name', $newscategory->dzongkha_name)),
                'slug'=>trim(strtolower($request->slug)),
                'type'=>trim(strtolower($request->type)),
                'image'=>$image_urls,
                'user_id'=> Auth()->user()->id
            ]
        );
        Artisan::call('route:clear');
        recordNewsroomAudit('category.updated', 'Newscategory', $newscategory->id, 'Updated category: ' . $request->name);
        $this->setSuccess('Updated');
        return redirect()->route('admin.news.category');
    }

    public function maanNewsCategoryDestroy(Newscategory $newscategory)
    {
        recordNewsroomAudit('category.deleted', 'Newscategory', $newscategory->id, 'Deleted category: ' . $newscategory->name);
        $newscategory->delete();
        Artisan::call('route:clear');
        $this->setSuccess('Deleted');
        return redirect()->route('admin.news.category');
    }

}
