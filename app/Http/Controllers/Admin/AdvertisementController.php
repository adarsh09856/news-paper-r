<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Googleanalytic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdvertisementController extends Controller
{
    public function maanAdvertisementIndex()
    {
        $googleanalytics = Googleanalytic::all();
        $landscapeAds = Advertisement::where('ad_type', 'landscape')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
        $advertisements = Advertisement::where(function ($q) {
            $q->where('ad_type', '!=', 'landscape')->orWhereNull('ad_type');
        })->orderByDesc('id')->get();
        return view('admin.pages.ads.index',compact('advertisements','landscapeAds','googleanalytics'));
    }

    public function maanLandscapeAdStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'description' => 'nullable|string|max:4000',
            'dzongkha_description' => 'nullable|string|max:4000',
            'contact_info' => 'nullable|string|max:255',
            'target_url' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'landscape_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        $dest = base_path('public/uploads/images/ads/');
        File::ensureDirectoryExists($dest);
        $imgFile = $request->file('landscape_image');
        $imgName = 'landscape_ad_' . date('YmdHis') . '_' . uniqid() . '.' . $imgFile->getClientOriginalExtension();
        $imgFile->move($dest, $imgName);

        $ad = Advertisement::create([
            'ad_type' => 'landscape',
            'title' => trim($request->title),
            'dzongkha_title' => trim((string) $request->input('dzongkha_title', '')),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'dzongkha_description' => trim((string) $request->input('dzongkha_description', '')) ?: null,
            'contact_info' => trim((string) $request->input('contact_info', '')) ?: null,
            'landscape_image' => 'public/uploads/images/ads/' . $imgName,
            'target_url' => trim((string) $request->input('target_url', '')) ?: null,
            'sort_order' => (int) $request->input('sort_order', 0),
            'status' => $request->boolean('status', true) ? 1 : 0,
        ]);

        recordNewsroomAudit('ad.landscape_created', 'Advertisement', $ad->id, 'Added landscape advertiser: ' . $ad->title);
        $this->setSuccess('Inserted');
        return redirect()->route('admin.ads.index');
    }

    public function maanLandscapeAdUpdate(Request $request, Advertisement $advertisement)
    {
        $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'description' => 'nullable|string|max:4000',
            'dzongkha_description' => 'nullable|string|max:4000',
            'contact_info' => 'nullable|string|max:255',
            'target_url' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer',
            'landscape_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);

        $imgPath = $advertisement->landscape_image;
        if ($request->hasFile('landscape_image')) {
            if ($imgPath && ! str_starts_with($imgPath, 'public/uploads/images/bhutan/') && File::exists(base_path($imgPath))) {
                File::delete(base_path($imgPath));
            }
            $dest = base_path('public/uploads/images/ads/');
            File::ensureDirectoryExists($dest);
            $imgFile = $request->file('landscape_image');
            $imgName = 'landscape_ad_' . date('YmdHis') . '_' . uniqid() . '.' . $imgFile->getClientOriginalExtension();
            $imgFile->move($dest, $imgName);
            $imgPath = 'public/uploads/images/ads/' . $imgName;
        }

        $advertisement->update([
            'ad_type' => 'landscape',
            'title' => trim($request->title),
            'dzongkha_title' => trim((string) $request->input('dzongkha_title', '')),
            'description' => trim((string) $request->input('description', '')) ?: null,
            'dzongkha_description' => trim((string) $request->input('dzongkha_description', '')) ?: null,
            'contact_info' => trim((string) $request->input('contact_info', '')) ?: null,
            'landscape_image' => $imgPath,
            'target_url' => trim((string) $request->input('target_url', '')) ?: null,
            'sort_order' => (int) $request->input('sort_order', 0),
            'status' => $request->boolean('status') ? 1 : 0,
        ]);

        recordNewsroomAudit('ad.landscape_updated', 'Advertisement', $advertisement->id, 'Updated landscape advertiser: ' . $advertisement->title);
        $this->setSuccess('Updated');
        return redirect()->route('admin.ads.index');
    }

    public function maanAdvertisementStore(Request $request)
    {


        if ($request->header_ads!=''){
            $request->validate([
                    'header_ads'=> 'required',
            ]);
        }
        if ($request->sidebar_ads!=''){
            $request->validate([
                    'sidebar_ads'=> 'required',
            ]);
        }
        if ($request->before_post_ads!=''){
            $request->validate([
                    'before_post_ads'=> 'required',
            ]);
        }
        if ($request->before_post_ads!=''){
            $request->validate([
                    'before_post_ads'=> 'required',
            ]);
        }

        $advertisements                             = new Advertisement();

        $advertisements->header_ads             = $request->header_ads;
        $advertisements->sidebar_ads            = $request->sidebar_ads;
        $advertisements->before_post_ads        = $request->before_post_ads;
        $advertisements->after_post_ads         = $request->after_post_ads;
        $advertisements->status                     = 1 ;
        $advertisements->save();

        //message..
        $this->setSuccess('Inserted');
        //redirect route..
        return redirect()->route('admin.ads.index');
    }

    public function maanAdvertisementUpdate (Request $request,Advertisement $advertisement)
    {

        if ($request->header_ads!=''){
            $request->validate([
                'header_ads'=> 'required',
            ]);
        }
        if ($request->sidebar_ads!=''){
            $request->validate([
                'sidebar_ads'=> 'required',
            ]);
        }
        if ($request->before_post_ads!=''){
            $request->validate([
                'before_post_ads'=> 'required',
            ]);
        }
        if ($request->before_post_ads!=''){
            $request->validate([
                'before_post_ads'=> 'required',
            ]);
        }


        if ($request->header_ads){
            $advertisement->header_ads = $request->header_ads;
        }
        if ($request->sidebar_ads){
            $advertisement->sidebar_ads = $request->sidebar_ads;
        }
        if ($request->before_post_ads!=''){
            $advertisement->before_post_ads = $request->before_post_ads;
        }

        if ($request->after_post_ads!=''){
            $advertisement->after_post_ads = $request->after_post_ads;
        }
        $advertisement->save();
        $this->setSuccess('Updated');
        return redirect()->route('admin.ads.index');
    }

    public function maanAdvertisementDestroy(Advertisement $advertisement)
    {
        if ($advertisement->landscape_image && ! str_starts_with($advertisement->landscape_image, 'public/uploads/images/bhutan/') && File::exists(base_path($advertisement->landscape_image))){
            File::delete(base_path($advertisement->landscape_image));
        }
        $advertisement->delete();
        return redirect()->route('admin.ads.index');
    }
//google analytics ..
    public function maanAdvertisementGoogleAnalyticsStore(Request $request)
    {

        $request->validate([
            'google_analytics'=> 'required'
        ]);

        $googleanalytics = new Googleanalytic();
        $googleanalytics->google_analytics = $request->google_analytics ;
        $googleanalytics->save();

        $this->setSuccess('Inserted');
        return redirect()->route('admin.ads.index');

    }

    public function maanAdvertisementGoogleAnalyticsUpdate (Request $request,Googleanalytic $googleanalytic)
    {
        $request->validate([
            'google_analytics'=> 'required'
        ]);

        $googleanalytic->google_analytics = $request->google_analytics ;
        $googleanalytic->save();
        $this->setSuccess('Updated');
        return redirect()->route('admin.ads.index');
    }

    public function maanAdvertisementGoogleAnalyticsDestroy(Googleanalytic $googleanalytic)
    {
        $googleanalytic->delete();
        return redirect()->route('admin.ads.index');
    }


}
