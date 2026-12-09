<?php

namespace Database\Seeders;

use App\Models\Advertisement;
use App\Models\BhutanEvent;
use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\Blogsubcategory;
use App\Models\Company;
use App\Models\Epaper;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newscomment;
use App\Models\NewsroomAuditLog;
use App\Models\NewsroomSetting;
use App\Models\Newsspeciality;
use App\Models\Newssubcategory;
use App\Models\NewsTip;
use App\Models\Photogallery;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Settings;
use App\Models\User;
use App\Models\Videogallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BhutanNewsroomSeeder extends Seeder
{
    public function run()
    {
        // 1. Update Settings & Company info for Druk Gi Khabar
        Settings::query()->update([
            'title' => 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།',
            'name' => 'Druk Gi Khabar',
            'short_name' => 'DRUK GI KHABAR',
            'footer_content' => 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.',
            'theme_color' => 'theme-maroon',
        ]);

        $company = Company::first();
        if ($company) {
            $company->name = 'Druk Gi Khabar';
            $company->address_line1 = 'Norzin Lam, Thimphu, Bhutan';
            $company->address_line2 = 'Editorial Bureau • Changlimithang';
            $company->phone = '+975 2 000 000';
            $company->email = 'newsroom@drukgikhabar.bt';
            $company->message = 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.';
            $company->copyright = '2026 Druk Gi Khabar • Thimphu, Bhutan';
            $company->version = '2.5 Bhutan Full Edition';
            $company->save();
        }

        $ad = Advertisement::first();
        if ($ad) {
            $ad->header_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/bhutan/hero-dzong.webp" alt="Druk Gi Khabar Sponsor Banner"></a>';
            $ad->sidebar_ads = '<a class="side-add-thumb" href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/bhutan/mask-dance.webp" alt="Bhutan Featured Placement"></a>';
            $ad->before_post_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/bhutan/rice-terraces.webp" alt="Story Top Sponsor"></a>';
            $ad->after_post_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/bhutan/thimphu-dusk.webp" alt="Story Bottom Sponsor"></a>';
            $ad->save();
        }

        // 2. Newsroom settings defaults (masthead, weather, currency, editorial, sponsors, features)
        $defaultSettings = [
            'masthead_dz' => ['རྒྱལ་སྤྱི་གསར་ཤོག། • འབྲུག་གི་གནས་ཚུལ།', 'masthead'],
            'masthead_en' => ['DRUK GI KHABAR', 'masthead'],
            'tagline_en' => ['Truth • Culture • Gross National Happiness', 'masthead'],
            'tagline_dz' => ['བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།', 'masthead'],
            'masthead_location' => ['THIMPHU • BHUTAN', 'masthead'],
            'edition_volume' => ['ལོ་ངོ་ ༡༦ པའི་ཐོན་རིམ་ ༤༧ པ། • Vol. 16, Issue 47', 'masthead'],
            'sunrise_time' => ['Sunrise 6:42 AM', 'weather'],
            'weather_thimphu' => ['8°C', 'weather'],
            'weather_paro' => ['9°C', 'weather'],
            'weather_punakha' => ['14°C', 'weather'],
            'weather_bumthang' => ['5°C', 'weather'],
            'weather_condition' => ['Clear morning', 'weather'],
            'rate_usd' => ['Nu. 84.40', 'weather'],
            'rate_inr' => ['Nu. 1.00', 'weather'],
            'rate_eur' => ['Nu. 89.20', 'weather'],
            'editor_name' => ['Dorji Wangchuk', 'editorial'],
            'editor_role' => ['Editor-in-Chief', 'editorial'],
            'editor_initial' => ['D', 'editorial'],
            'editor_title' => ['A paper that listens first', 'editorial'],
            'editor_title_dz' => ['ཐོག་མར་ཉན་ཤེས་མི་གསར་ཤོག་ཅིག', 'editorial'],
            'editor_quote' => ['“Good journalism begins in the village, the classroom and the market — not only in the capital.”', 'editorial'],
            'editor_quote_dz' => ['“གསར་འགྱུར་བཟང་པོ་དེ་ རྒྱལ་ས་ལྟེ་བ་རྐྱངམ་གཅིག་མེན་པར་ གཡུས་ཚན་དང་སློབ་ཁང་ ཚོང་འདུས་ཚུ་ལས་ འགོ་བཙུགསཔ་ཨིན།”', 'editorial'],
            'editor_body' => ['Our promise is simple: clear reporting, respect for culture and space for every reader’s voice across all twenty dzongkhags.', 'editorial'],
            'editor_body_dz' => ['ང་བཅས་ཀྱི་ཁས་བླངས་དེ་འཇམ་ཏོང་ཏོ་ཨིན། གནས་ཚུལ་གསལ་ཏོག་ཏོ་དང་ ལམ་སྲོལ་ལུ་གུས་བཀུར་ དེ་ལས་རྫོང་ཁག་ཉི་ཤུ་ཆ་མཉམ་གྱི་ ཀློག་པ་པོ་ཚུ་གི་བསམ་འཆར་ལུ་ གོ་སྐབས་སྤྲོད་ནི་དེ་ཨིན།', 'editorial'],
            'opinion_kicker_en' => ['Opinion Message', 'editorial'],
            'opinion_kicker_dz' => ['བསམ་འཆར་གནས་འཕྲིན།', 'editorial'],
            'home_desk_1_cat' => ['Special News', 'homepage'],
            'home_desk_2_cat' => ['National News', 'homepage'],
            'home_desk_3_cat' => ['World News', 'homepage'],
            'home_desk_4_cat' => ['News in English', 'homepage'],
            'top_sponsor_kicker' => ['BHUTAN • JOURNEY • TRUST', 'sponsor'],
            'top_sponsor_title' => ['Fly with the colours of home.', 'sponsor'],
            'top_sponsor_subtitle' => ['A premium placement for a Bhutanese brand. National Print & Digital Desk • Thimphu', 'sponsor'],
            'bottom_sponsor_1_title' => ['Banking that grows with Bhutan.', 'sponsor'],
            'bottom_sponsor_1_desc' => ['A calm, trusted space for a national financial brand serving twenty dzongkhags.', 'sponsor'],
            'bottom_sponsor_2_title' => ['Taste the highlands.', 'sponsor'],
            'bottom_sponsor_2_desc' => ['A bright placement for Bhutanese organic food, weave craft and responsible travel.', 'sponsor'],
            'enable_breaking_ticker' => ['1', 'features'],
            'enable_auto_translate' => ['1', 'features'],
            'enable_visual_stories' => ['1', 'features'],
            'enable_glance_strip' => ['1', 'features'],
            'enable_reader_polls' => ['1', 'features'],
            'enable_news_tips' => ['1', 'features'],
            'enable_epaper_section' => ['1', 'features'],
            'enable_live_video' => ['1', 'features'],
            'enable_reader_comments' => ['1', 'features'],
            'enable_newsletter' => ['1', 'features'],
            'enable_article_reading_tools' => ['1', 'features'],
            'enable_article_share' => ['1', 'features'],
            'enable_article_author_box' => ['1', 'features'],
            'enable_article_sidebar_widgets' => ['1', 'features'],
            'enable_article_more_stories' => ['1', 'features'],
            'enable_article_ads' => ['1', 'features'],
            'enable_article_cta_newsletter' => ['1', 'features'],
            'maintenance_banner' => ['', 'features'],
            'glance_forest_stat' => ['60%+ Forest', 'masthead'],
            'article_takeaways_label' => ['Key Takeaways • གནད་དོན་གཙོ་བོ།', 'article'],
            'article_share_label' => ['Share this dispatch', 'article'],
            'article_newsletter_title' => ['Stay ahead of every Bhutanese valley.', 'article'],
            'article_newsletter_desc' => ['Receive Druk Gi Khabar’s morning bilingual briefing and downloadable PDF edition in your inbox.', 'article'],
            'about_headline' => ['Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།', 'editorial'],
            'about_mission' => ['With correspondents reporting across Thimphu, Paro, Punakha, Bumthang, Trashigang, Haa, Phuentsholing and Gelephu, Druk Gi Khabar delivers verified daily dispatches in English and Dzongkha, alongside civic investigations, festival calendars and digital e-Paper editions.', 'editorial'],
            'about_bureaus_note' => ['Independent bilingual journalism anchored in community accountability, cultural stewardship and accessible digital archives for readers inside Bhutan and abroad.', 'editorial'],
        ];

        foreach ($defaultSettings as $key => [$val, $group]) {
            NewsroomSetting::firstOrCreate(['key' => $key], ['value' => $val, 'group_name' => $group]);
        }

        // Archive unrelated generic demo & pre-expansion duplicate content so Druk Gi Khabar stays 100% bilingual
        News::where('date', '<', '2026-01-01')->update(['status' => 0, 'breaking_news' => 0]);
        News::whereNull('dzongkha_summary')->where('date', '<=', '2026-11-30')->update(['status' => 0, 'breaking_news' => 0]);
        Blog::where('date', '<', '2026-01-01')->update(['status' => 0]);
        Photogallery::where('image', 'NOT LIKE', '%bhutan%')->update(['status' => 0]);
        Videogallery::where('image', 'NOT LIKE', '%bhutan%')->update(['status' => 0]);

        // 3. Ensure canonical Bhutanese newspaper desks exist cleanly & merge legacy duplicates so no category appears empty
        $categoriesMap = [
            'Special News'    => ['special-news', 'ཁྱད་འཕགས་གནས་ཚུལ།', 1, 1, ['special news', 'ཁྱད་འཕགས་གནས་ཚུལ།', 'Special']],
            'National News'   => ['national-news', 'རྒྱལ་ཡོངས་གནས་ཚུལ།', 2, 1, ['National', 'national news', 'རྒྱལ་ཡོངས་གནས་ཚུལ།', 'རྒྱལ་ཡོངས།']],
            'World News'      => ['world-news', 'འཛམ་གླིང་གནས་ཚུལ།', 3, 1, ['World', 'world news', 'འཛམ་གླིང་།', 'འཛམ་གླིང་གནས་ཚུལ།']],
            'News in English' => ['english-news', 'News in English', 4, 1, ['english -news', 'english-news', 'ཨིང་སྐད་གནས་ཚུལ།']],
            'Entertainment'   => ['entertainment', 'སྤྲོ་བ།', 5, 1, ['entertainment', 'སྤྲོ་བ།']],
            'Advertising'     => ['announcement', 'གསལ་བསྒྲགས།', 6, 1, ['Advertisement', 'Advertising', 'announcement', 'advertising', 'གསལ་བསྒྲགས།']],
            'Dzongkhag'       => ['dzongkhag-news', 'རྫོང་ཁག།', 7, 0, ['dzongkhag', 'རྫོང་ཁག།']],
            'Culture'         => ['culture-news', 'ལམ་སྲོལ།', 8, 0, ['culture', 'ལམ་སྲོལ།']],
            'Business'        => ['business-news', 'ཚོང་འབྲེལ།', 9, 0, ['business', 'ཚོང་འབྲེལ།']],
            'Sports'          => ['sports-news', 'རྩེད་རིགས།', 10, 0, ['sport news', 'sports', 'རྩེད་རིགས།']],
            'Education'       => ['education-news', 'ཤེས་རིག།', 11, 0, ['education -news', 'education', 'ཤེས་ཡོན།', 'ཤེས་རིག།']],
            'Opinion'         => ['opinion-news', 'བསམ་འཆར།', 12, 0, ['opinion', 'བསམ་འཆར།']],
        ];

        $subIds = [];
        $canonicalIds = [];
        foreach ($categoriesMap as $catName => [$slug, $dzName, $sortOrder, $menuPublish, $aliases]) {
            $cat = Newscategory::where('slug', $slug)
                ->orWhere('name', $catName)
                ->orderBy('id')
                ->first();

            if (! $cat) {
                $cat = Newscategory::whereIn('name', $aliases)
                    ->orWhereIn('slug', $aliases)
                    ->orderBy('id')
                    ->first();
            }

            if (! $cat) {
                $cat = Newscategory::create([
                    'name' => $catName,
                    'slug' => $slug,
                    'type' => 'news',
                    'dzongkha_name' => $dzName,
                    'image' => 'public/uploads/images/bhutan/hero-dzong.webp',
                    'post_counter' => 4,
                    'menu_publish' => $menuPublish,
                    'sort_order' => $sortOrder,
                    'user_id' => 1,
                ]);
            } else {
                $cat->name = $catName;
                $cat->slug = $slug;
                $cat->dzongkha_name = $dzName;
                $cat->menu_publish = $menuPublish;
                $cat->sort_order = $sortOrder;
                $cat->type = 'news';
                $cat->save();
            }

            $canonicalIds[] = $cat->id;

            // Merge any duplicate legacy categories with matching aliases/slugs into canonical category
            $duplicates = Newscategory::where('id', '!=', $cat->id)
                ->where(function ($q) use ($catName, $slug, $dzName, $aliases) {
                    $q->where('name', $catName)
                        ->orWhere('slug', $slug)
                        ->orWhere('dzongkha_name', $dzName)
                        ->orWhereIn('name', $aliases)
                        ->orWhereIn('slug', $aliases);
                })->get();

            $sub = Newssubcategory::where('category_id', $cat->id)->orderBy('id')->first();
            if (! $sub) {
                $sub = Newssubcategory::create([
                    'category_id' => $cat->id,
                    'name' => $catName . ' Desk',
                    'user_id' => 1,
                ]);
            }

            foreach ($duplicates as $dup) {
                Newssubcategory::where('category_id', $dup->id)->update(['category_id' => $cat->id]);
                $dup->delete();
            }

            // Ensure slug uniqueness without spaces across any remaining non-canonical categories
            $subIds[$catName] = $sub->id;
        }

        // Remove broken 0-post legacy starter stub categories (འཆར་སྣང་།, Photo Gallery duplicate, ཁ་བྱང་།)
        $legacyStubSlugs = ['atrs-news', 'འཆར་སྣང་།', 'ཁ་བྱང་།'];
        $legacyStubs = Newscategory::where('type', 'news')
            ->whereNotIn('id', $canonicalIds)
            ->where(function ($q) use ($legacyStubSlugs) {
                $q->whereIn('slug', $legacyStubSlugs)
                    ->orWhereIn('name', ['Photo Gallery', 'འཆར་སྣང་།', 'ཁ་བྱང་།']);
            })->get();
        $fallbackCatId = Newscategory::where('slug', 'national-news')->value('id');
        foreach ($legacyStubs as $stub) {
            if ($fallbackCatId) {
                Newssubcategory::where('category_id', $stub->id)->update(['category_id' => $fallbackCatId]);
            }
            $stub->delete();
        }

        Newscategory::where('type', 'news')
            ->whereNotIn('id', $canonicalIds)
            ->update(['menu_publish' => 0]);

        foreach (Newscategory::where('type', 'news')->get() as $remCat) {
            $cleanSlug = Str::slug($remCat->slug ?: $remCat->name);
            if ($cleanSlug !== '' && $remCat->slug !== $cleanSlug && ! Newscategory::where('slug', $cleanSlug)->where('id', '!=', $remCat->id)->exists()) {
                $remCat->slug = $cleanSlug;
                $remCat->save();
            }
        }

        // 4. Six Reporters Across Bhutanese Bureaus
        $reportersSeed = [
            ['Tashi', 'Dema', 'tashi.dema@drukgikhabar.bt', 'Thimphu', 'National & Parliament'],
            ['Pema', 'Tshering', 'pema.tshering@drukgikhabar.bt', 'Paro', 'Culture & Heritage'],
            ['Karma', 'Wangmo', 'karma.wangmo@drukgikhabar.bt', 'Punakha', 'Education & Youth'],
            ['Ugyen', 'Dorji', 'ugyen.dorji@drukgikhabar.bt', 'Bumthang', 'Central Highlands'],
            ['Sonam', 'Tobgay', 'sonam.tobgay@drukgikhabar.bt', 'Trashigang', 'Eastern Dzongkhags'],
            ['Choden', 'Pelmo', 'choden.pelmo@drukgikhabar.bt', 'Phuentsholing', 'Trade & Economy'],
        ];

        $reporterIds = [];
        foreach ($reportersSeed as $idx => [$fn, $ln, $email, $bureau, $beat]) {
            $rep = User::where('email', $email)->first();
            if (! $rep) {
                $rep = new User();
                $rep->first_name = $fn;
                $rep->last_name = $ln;
                $rep->user_name = $fn . $ln;
                $rep->email = $email;
                $rep->phone = '+975 17 100 00' . ($idx + 1);
                $rep->password = Hash::make('reporter21');
                $rep->user_type = '0';
                $rep->is_active = 1;
                $rep->bureau_location = $bureau;
                $rep->beat_title = $beat;
                $rep->appointed_date = '2025-01-15';
                $rep->save();
            } else {
                $rep->bureau_location = $bureau;
                $rep->beat_title = $beat;
                $rep->is_active = 1;
                $rep->save();
            }
            $reporterIds[] = $rep->id;
        }

        $specialityId = optional(Newsspeciality::first())->id ?? 1;

        // 5. Authentic Gyalchi Sarshog (Issue 47, Dec 6, 2026) + Bilingual Bhutanese Stories Across All 8 Desks
        $stories = [
            // AUTHENTIC GYALCHI SARSHOG ISSUE 47 FLAGSHIP DISPATCHES (DEC 6, 2026)
            [
                'cat' => 'Special News', 'loc' => 'Gelephu', 'date' => '2026-12-06', 'breaking' => 1, 'views' => 186400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'His Majesty The King presides over groundbreaking ceremony for Royal Bhutan Club golf course at Gelephu',
                'dz' => 'མི་དབང་མངའ་ཞབས་མཆོག་གིས་ དགེ་ལེགས་ཕུག་ལུ་ འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་དོན་ལས་ ས་བསླང་རྟེན་འབྲེལ་ནང་ དབུ་བཞུགས་མཛད་གནང་ཡོདཔ།',
                'summary' => 'The 18-hole championship course spanning 270 acres in Gelephu Mindfulness City is designed by Tom Doak and Vijit Nandrajog to protect golden langur and elephant corridors.',
                'dz_sum' => 'དགེ་ལེགས་ཕུག་དྲན་ཤེས་ཁྲོམ་ཚོགས་ནང་ ས་ཆ་ཨེ་ཀར་ ༢༧༠ གྱི་ནང་འཁོད་ལུ་ ས་དོང་ ༡༨ འབད་མི་ རྒྱུག་རྩེད་ཐང་དེ་ སྤྱ་གསེར་མདོག་ཅན་དང་ གླངམོ་ཆེ་ཚུ་གི་རྒྱུན་ལམ་ ཉེན་སྲུང་ཐོག་ལས་ བཟོ་བཀོད་འབད་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>སྤྱི་ཟླ་ ༡༡ པའི་ཚེས་ ༢༨ ལུ་ མི་དབང་མངའ་བདག་རིན་པོ་ཆེ་མཆོག་གིས་ དགེ་ལེགས་ཕུག་ དྲན་ཤེས་ཁྲོམ་ཚོགས་ནང་ འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་དོན་ལུ་ ས་བསླང་རྟེན་འབྲེལ་ནང་ དབུ་བཞུགས་མཛད་གནང་ནུག།</p><p>ཚོགས་ཕྲན་དེ་གི་ རྒྱུག་རྩེད་ཐང་དེ་ ས་ཆ་ཨེ་ཀར་ ༢༧༠ གྱི་ ནང་འཁོད་ལུ་ ས་དོང་ ༡༨ ཡོདཔ་ད་ རྒྱུག་རྩེད་ཐང་དེ་ཡང་ འཛམ་གླིང་ནང་ ཡོངས་གྲགས་ཅན་གྱི་ རྒྱུག་རྩེད་ཐང་གི་བཟོ་བཀོདཔ་ ཊོམ་ཌོ་ཨག་གིས་ ལྷོ་ཨེ་ཤི་ཡ་ལུ་ མིང་གཏམ་ཅན་གྱི་བཟོ་བཀོདཔ་ བི་ཇིཏ་ནཱན་ཌྲ་ཇོག་དང་ མཉམ་འབྲེལ་ཐོག་ལས་ བཟོ་བཀོད་འབད་ཡོདཔ་ཨིན་པས།</p><p>ཊོམ་ཌོ་ཨག་གི་ ས་རྒྱ་ཆུང་ཀུའི་ བཟོ་བཀོད་ཀྱི་ ཐབས་ལམ་ཐོག་ལས་ དགེ་ལེགས་ཕུག་གི་ རྒྱུག་རྩེད་ཐང་དེ་ ས་ཆའི་དབྱིབས་ཚུ་ སྒྱུར་བཅོས་མ་བཏང་བར་ སའི་ཆགས་ཚུལ་ལུ་བརྟེན་པའི་ བཟོ་བཀོད་འབད་ནི་དེ་གིས་ སྤྱ་གསེར་མདོག་ཅན་དང་ གླངམོ་ཆེ་ཚུ་གི་ རྒྱུན་ལམ་ཚུ་ ཉེན་སྲུང་འབད་དེ་ བཟོ་བཀོད་འབད་ཡོདཔ་ཨིན་པའི་གནས་ཚུལ།</p>',
                'desc' => '<p>On 28 November 2026, His Majesty The King presided over the groundbreaking ceremony (Sabslang Tendrel) for the Royal Bhutan Club in Gelephu Mindfulness City.</p><p>Spanning 270 acres, the 18-hole golf course has been crafted by globally renowned golf course architect Tom Doak in collaboration with leading South Asian designer Vijit Nandrajog.</p><p>Guided by minimal-footprint design principles, the course follows the natural contours of the land without reshaping hillsides, deliberately safeguarding migration corridors for endangered golden langurs and wild elephants across Gelephu.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Special News', 'loc' => 'Thimphu', 'date' => '2026-12-06', 'breaking' => 1, 'views' => 164900, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'His Holiness the Je Khenpo presides over Gonpo Stongtshog ceremony at Kuenselphodrang',
                'dz' => 'ཀུན་གསལ་ཕོ་བྲང་ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ མགོན་པོའི་སྟོང་ཚོགས་གནང་ཡོདཔ།',
                'summary' => 'Following a five-day Medicine Buddha Drubchen by sixty monks, His Holiness presided over extensive Tshogkhor offerings to Pal Yeshey Gonpo at Buddha Dordenma.',
                'dz_sum' => 'རང་ཟླ་ ༡༠ པའི་ཚེས་ ༢༥ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༤ ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ ཐིམ་ཕུ་ཀུན་གསལ་ཕོ་བྲང་ སྟོན་པ་རྡོར་གདན་མའི་ས་ཁོངས་ནང་ དཔལ་ཡེ་ཤེས་མགོན་པོ་ལྕམ་དྲལ་གསུམ་ལུ་ ཚོགས་འཁོར་རྒྱས་པ་ཕུལ་གནང་ནུག།',
                'dz_desc' => '<p>རང་ཟླ་ ༡༠ པའི་ཚེས་ ༢༥ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༤ ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ ཐིམ་ཕུ་ཀུན་གསལ་ཕོ་བྲང་ སྟོན་པ་རྡོར་གདན་མའི་ ས་ཁོངས་ནང་སྦེ་ དཔལ་ཡེ་ཤེས་མགོན་པོ་ལྕམ་དྲལ་གསུམ་ལུ་ ཚོགས་འཁོར་རྒྱས་པ་ ཕུལ་གནང་ནུག།</p><p>དེ་ཡང་ རང་ཟླ་ ༡༠ པའི་ཚེས་ ༡༩ སྤྱི་ཟླ་ ༡༡ པའི་ཚེས་ ༢༨ ལས་ འགོ་བཙུགས་ཏེ་ ཉིན་གྲངས་ ༥ གི་རིང་ལུ་ དགེ་སློང་ཞལ་གྲངས་ ༦༠ དེ་ཅིག་གིས་ སངས་རྒྱས་སྨན་བླའི་ སྒྲུབ་ཆེན་གནང་པའི་ བཀའ་དྲིན་གཏང་རག་གི་དོན་ལུ་ཨིན་པས།</p><p>དེ་མ་ཚད་ དེ་གི་ཧེ་མ་ཡང་ ཉིན་གྲངས་ ༧ གྱི་རིང་ལུ་ གུ་རུ་དྲག་དམར་གྱི་ ཚོགས་འབུམ་དང་ ཚེ་འགུགས་ ལྷ་ཆེན་དབང་ཕྱུག་ཆེན་པོའི་ ཕྱྭ་ཁུག་གཡང་ཁུག་ཚུ་གནང་ནུག། དེ་བཟུམ་མའི་ བསྟན་སྤྱིའི་སྐུ་རིམ་ཚུ་ཡང་ སྐྱབས་རྗེ་རིན་པོ་ཆེ་མཆོག་གིས་ སྦྱིན་བདག་མཛད་ཐོག་ལས་ གནང་ཡོད་པའི་གནས་ཚུལ།</p>',
                'desc' => '<p>On 4 December 2026 (25th day of the 10th Bhutanese month), His Holiness the Je Khenpo presided over the grand Gonpo Stongtshog Ganachakra offering dedicated to Pal Yeshey Gonpo at Kuenselphodrang Buddha Dordenma in Thimphu.</p><p>The ceremony served as thanksgiving following a five-day Sangay Menla (Medicine Buddha) Drubchen performed by approximately sixty ordained monks beginning 28 November.</p><p>Prior to the Drubchen, a seven-day Guru Dragmar Tshogbum, longevity rituals, and prosperity invocations sponsored by His Holiness for the well-being of the Dharma and Kingdom were also successfully conducted.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Special News', 'loc' => 'Thimphu', 'date' => '2026-12-06', 'breaking' => 1, 'views' => 152300, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Pay Revision Bill of Bhutan 2026 tabled in the National Assembly',
                'dz' => 'འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ཆེན་མོའི་ནང་ཕུལ་ཡོདཔ།',
                'summary' => 'The Seventh Pay Commission proposes a 17.5% universal basic pay increase plus 25%–50% targeted allowances for civil servants effective 1 January 2027.',
                'dz_sum' => 'དངུལ་ཕོགས་ལྷན་ཚོགས་བདུན་པ་གིས་ མི་མང་ལས་གཡོགཔ་ཚུ་གི་དོན་ལུ་ གཞི་རྟེན་དངུལ་ཕོགས་ བརྒྱ་ཆ་ ༡༧.༥ ཡར་སེང་དང་ དམིགས་གཏད་ཅན་གྱི་བདེ་སྒྲིག་ བརྒྱ་ཆ་ ༢༥ ལས་ ༥༠ གི་གྲོས་འཆར་ སྤྱི་ཚོགས་ནང་ཕུལ་ནུག།',
                'dz_desc' => '<p>སྤྱི་ལོ་ ༢༠༢༦ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༣ ལུ་ དངུལ་ཕོགས་ལྷན་ཚོགས་བདུན་པའི་ འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ སྙན་ཞུ་དེ་ དངུལ་རྩིས་བློན་པོ་གིས་ རྩིས་ལོ་ ༢༠༢༦-༢༧ གྱི་ ལྷན་ཐབས་འཆར་དངུལ་དཔྱ་བགོའི་ དཔྱད་ཡིག་དང་སྦྲགས་ཏེ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ཆེན་མོའི་ནང་ གསལ་བཤད་ཕུལ་ཡི།</p><p>དངུལ་ཕོགས་ལྷན་ཚོགས་བདུན་པ་གིས་ མི་མང་ལས་གཡོགཔ་ཚུ་གི་དོན་ལུ་ དམའ་མཐའི་གཞི་རྟེན་དངུལ་ཕོགས་དེ་ ཡོངས་ཁྱབ་ཅན་སྦེ་ བརྒྱ་ཆ་ ༡༧.༥ རེ་ ཡར་སེང་ཐོག་ལུ་ གཞི་སྒྱུར་འབད་དགོཔ་གི་ཁར་ གོ་གནས་སྡེ་རིམ་ག་རའི་དོན་ལུ་ དམིགས་གཏད་ཅན་གྱི་དངུལ་ཕོགས་བདེ་སྒྲིག་ བརྒྱ་ཆ་ ༢༥ ལས་ ༥༠ གི་བར་ན་ བཟོ་ཡོད་པའི་ གྲོས་འཆར་བཀོད་དེ་ཡོདཔ་ཨིན་པས།</p><p>གྲོས་འཆར་དེ་ སྤྱི་ཚོགས་ནང་ལས་ གནང་བ་འགྲུབ་པ་ཅིན་ སྤྱི་ལོ་ ༢༠༢༧ སྤྱི་ཟླ་ ༡ པའི་ཚེས་ ༡ ལས་ ལག་ལེན་འཐབ་ནི་ཨིནམ་ད་ བསྐྱར་ཞིབ་ཀྱི་དོན་ལུ་ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༡༠ ལུ་ ལྷག་ཐེངས་གསུམ་པའི་དོན་ལུ་ ཚོགས་ཁང་ནང་ཕུལ་ཏེ་ གསུང་གྲོས་གནང་ནི་ཨིན་པའི་གནས་ཚུལ།</p>',
                'desc' => '<p>On 3 December 2026, the Finance Minister tabled the Seventh Pay Commission’s Pay Revision Bill of Bhutan 2026 alongside the FY 2026–27 Supplementary Budget Appropriation Bill in the National Assembly.</p><p>The Commission recommended raising minimum basic pay by a uniform 17.5 percent across civil service grades, paired with targeted pay adjustments ranging between 25 percent and 50 percent to strengthen retention in critical public roles.</p><p>If approved by Parliament, the revised salary structure will take effect from 1 January 2027, following Economic and Finance Committee scrutiny scheduled for third reading on 10 December.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Special News', 'loc' => 'Thimphu', 'date' => '2026-12-06', 'breaking' => 1, 'views' => 139100, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'National Council adopts Jabmi (Amendment) Bill of Bhutan 2026',
                'dz' => 'རྒྱལ་ཡོངས་ཚོགས་སྡེའི་ནང་ལས་ འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ ཆ་འཇོག་གནང་ཡོདཔ།',
                'summary' => 'Following review during the 38th Session, the National Council endorsed National Assembly revisions to the Jabmi Amendment Bill for Royal Assent.',
                'dz_sum' => 'སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༣ ལུ་ རྒྱལ་ཡོངས་ཚོགས་སྡེའི་ ཚོགས་ཐེངས་ ༣༨ པའི་ བཞུགས་རིམ་ ༡༦ པའི་ནང་ འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ ཆ་འཇོག་གནང་ནུག།',
                'dz_desc' => '<p>སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༣ ལུ་ རྒྱལ་ཡོངས་ཚོགས་སྡེའི་ ཚོགས་ཐེངས་ ༣༨ པའི་ བཞུགས་རིམ་ ༡༦ པའི་ནང་ འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མའི་གུ་ བསྐྱར་གྲོས་གནང་སྟེ་ ཆ་འཇོག་གནང་ཡོདཔ་ཨིན་པས།</p><p>དཔྱད་ཡིག་དེ་ རྒྱལ་ཡོངས་ཚོགས་སྡེའི་ ཚོགས་ཐེངས་ ༣༧ པའི་ནང་ལས་ འཕྲི་སྣོན་དང་ ཆ་འཇོག་གྲུབ་སྟེ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ལུ་ ཕུལ་གནང་ཡོདཔ་ད་ ཚོགས་སྡེ་གིས་འཕྲི་སྣོན་མཛད་མི་ དོན་ཚན་ ༡༤ ལས་ དོན་ཚན་ ༦ ངོས་ལེན་དང་ དོན་ཚན་གསརཔ་ ༥ བཙུགས་གནང་ཡོདཔ་ཨིན་པས།</p><p>འབྲུག་གི་རྒྱབ་མི་ (འཕྲི་སྣོན་) དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་དེ་ རྩ་ཁྲིམས་ཆེན་མོའི་ རྩ་ཚན་ ༡༣ པའི་ དོན་ཚན་ ༧ པའི་ དགོངས་དོན་ལྟར་དུ་ ཉིན་གྲངས་ ༡༥ གི་ནང་འཁོད་ལུ་ མི་དབང་མངའ་བདག་རིན་པོ་ཆེ་མཆོག་ལུ་ བཀའ་གྲོལ་གྱི་དོན་ལས་ ཕུལ་ནི་ཨིན་པའི་གནས་ཚུལ།</p>',
                'desc' => '<p>During the 16th sitting of its 38th Session on 3 December 2026, the National Council reviewed and adopted the Jabmi (Amendment) Bill of Bhutan 2026.</p><p>Of the 14 amendments originally proposed by the National Council, the National Assembly accepted six, amended fourteen wording provisions, and introduced five new clauses. Finding the changes stylistic without altering substantive legal intent, the Council endorsed the Bill.</p><p>In accordance with Article 13, Section 7 of the Constitution of the Kingdom of Bhutan, the adopted Bill will now be submitted within 15 days to His Majesty The King for Royal Assent.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Punakha', 'date' => '2026-12-06', 'breaking' => 0, 'views' => 112500, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Zhung Dratshang Yonten Lopen opens Vinaya discipline training in Punakha',
                'dz' => 'གཞུང་གྲྭ་ཚང་གི་ ཡོན་ཏན་སློབ་དཔོན་མཆོག་གིས་ རབ་སྡེ་གྲྭ་ཚང་ཁག་གི་ ཆོས་ཁྲིམས་པ་ཚུ་གི་དོན་ལས་ སྦྱོང་བརྡར་ལས་རིམ་འགོ་འབྱེད།',
                'summary' => 'Week-long training on Chhoekhrimpa monastic discipline and Driglam Chhoesum held at Pungthang Dewachenpo Phodrang in Punakha.',
                'dz_sum' => 'སྤུངས་ཐང་བདེ་བ་ཆེན་པོའི་ཕོ་བྲང་ནང་ གཞུང་གྲྭ་ཚང་གི་ ཡོན་ཏན་སློབ་དཔོན་ ཀུན་བཟང་འཕྲིན་ལས་མཆོག་གིས་ རབ་སྡེ་གྲྭ་ཚང་ཁག་གི་ ཆོས་ཁྲིམས་པ་ཚུ་གི་དོན་ལས་ སྦྱོང་བརྡར་ལས་རིམ་ འགོ་འབྱེད་མཛད་གནང་ནུག།',
                'dz_desc' => '<p>རང་ཟླ་ ༡༠ པའི་ཚེས་ ༢༣ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༡ ལུ་ སྤུངས་ཐང་བདེ་བ་ཆེན་པོའི་ཕོ་བྲང་ནང་ བསྟན་སྤྱིའི་སྐུ་རིམ་ མགོན་པོའི་མདོས་ཆོག་ གནང་མི་དང་བསྟུན་ཏེ་ གཞུང་གྲྭ་ཚང་གི་ཡོན་ཏན་སློབ་དཔོན་ ཀུན་བཟང་འཕྲིན་ལས་མཆོག་གིས་ རབ་སྡེ་གྲྭ་ཚང་ཁག་གི་ ཆོས་ཁྲིམས་པ་ཚུ་གི་དོན་ལས་ སྦྱོང་བརྡར་ལས་རིམ་ཅིག་ འགོ་འབྱེད་མཛད་གནང་ནུག།</p><p>དེ་ཡང་ དཔལ་ལྡན་འབྲུག་པའི་ བསྟན་པ་རིན་པོ་ཆེའི་རྨང་གཞི་ སྒྲིག་ལམ་ཀུན་སྤྱོད་དང་ ཆོས་སྤྱོད་ཕྱག་བཞེས་ཚུ་ ཉམས་པ་སོར་ཆུད་དང་ མི་ཉམས་གོང་དུ་འཕེལ་གྱི་དོན་ལས་ གཞུང་གྲྭ་ཚང་ལྟེ་བ་གིས་ བདུན་ཕྲག་ ༡ གི་རིང་ལུ་ ཁྲིམས་འདུལ་དང་འབྲེལ་བའི་ སྦྱོང་བརྡར་ཚུ་གནང་སྲོལ་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>On 1 December 2026 at Punakha Dzong (Pungthang Dewachenpo Phodrang), Zhung Dratshang Yonten Lopen Kunzang Thinley inaugurated a one-week Vinaya and monastic discipline training programme for Chhoekhrimpa disciplinarians across district Rabdey monastic bodies.</p><p>Designed to harmonize Driglam Chhoesum conduct and liturgical practice across the Pungthang and district dratshangs, the week-long workshop brings together Lopons and Umzes for intensive review until 7 December.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Business', 'loc' => 'Thimphu', 'date' => '2026-12-06', 'breaking' => 0, 'views' => 98400, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'ཐིམ་ཕུ་ལུ་ འཁོར་ལམ་ལེགས་སྒྱུར་དང་ འགུལ་བསྐྱོད་ཉེན་སྲུང་གི་ མདུན་བསྐྱོད་ལས་དོན།',
                'dz' => 'ཐིམ་ཕུ་ལུ་ འཁོར་ལམ་ལེགས་སྒྱུར་དང་ འགུལ་བསྐྱོད་ཉེན་སྲུང་གི་ མདུན་བསྐྱོད་ལས་དོན།',
                'summary' => 'དངུལ་ཀྲམ་ས་ཡ་ ༧༤༨.༦༥༥ གནས་མི་ ཀི་ལོ་མི་ཊར་ ༥.༣ འབད་མི་ ཐིམ་ཕུའི་འཁོར་ལམ་གཙོ་བོ་བཟོ་བསྐྲུན་གྱི་དོན་ལུ་ ས་བསླང་རྟེན་འབྲེལ་འགོ་འདྲེན་འཐབ་ནུག།',
                'dz_sum' => 'དངུལ་ཀྲམ་ས་ཡ་ ༧༤༨.༦༥༥ གནས་མི་ ཀི་ལོ་མི་ཊར་ ༥.༣ འབད་མི་ ཐིམ་ཕུའི་འཁོར་ལམ་གཙོ་བོ་བཟོ་བསྐྲུན་གྱི་དོན་ལུ་ ས་བསླང་རྟེན་འབྲེལ་འགོ་འདྲེན་འཐབ་ནུག།',
                'dz_desc' => '<p>སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༢ ལུ་ གཞི་རྟེན་མཁོ་ཆས་དང་ སྐྱེལ་འདྲེན་ལྷན་ཁག་གིས་ ཐིམ་ཕུ་ཁྲོམ་སྡེ་དང་ ཐིམ་ཕུ་རྫོང་ཁག་ འབྲུག་བཞུགས་རྒྱ་གར་གཞུང་ཚབ་ཀྱི་ ཡིག་ཚང་ཚུ་ མཉམ་འབྲེལ་ཐོག་ལས་ ཐིམ་ཕུའི་འཁོར་ལམ་གཙོ་བོ་ བར་པའི་ས་ལས་ བཟོ་གྲྭ་ཆུང་བའི་འཁོར་ལམ་ཁ་འབྱེལ་བར་ན་ བཟོ་བསྐྲུན་འབད་ནིའི་དོན་ལུ་ ས་བསླང་རྟེན་འབྲེལ་ཅིག་ འགོ་འདྲེན་འཐབ་ཡོདཔ་ཨིན་པས།</p><p>དེ་ཡང་ འཁོར་ལམ་ཀི་ལོ་མི་ཊར་ ༥.༣ དེ་ཅིག་གི་ནང་ འཁོར་ལམ་ལེགས་སྒྱུར་དང་ རྐང་ལམ་ གློག་མེ་བཀྲམ་སྤེལ་རིམ་ལུགས་ བཱཛ་བཀག་ས་ འཁོར་ལམ་བརྡ་རྟགས་ དེ་ལས་ འཐུང་ཆུ་བཀྲམ་སྤེལ་ཚུ་གི་ གཞི་རྟེན་མཁོ་ཆས་ལུ་ རྒྱབ་སྐྱོར་འབད་ནི་ཨིན་པས།</p><p>དངུལ་ཀྲམ་ས་ཡ་ ༧༤༨.༦༥༥ གནས་མི་ ལས་འགུལ་དེ་ རིག་གསར་བཟོ་བསྐྲུན་སྒེར་སྡེ་ཚད་འཛིན་ལུ་ ཁག་འབག་ཐོག་ལུ་ སྤྲོད་ཡོདཔ་ད་ ལས་འགུལ་དེ་ སྤྱི་ལོ་ ༢༠༢༨ སྤྱི་ཟླ་ ༤ པའི་ཚེས་ ༢༩ ལུ་ མཇུག་བསྡུ་དགོཔ་སྦེ་བཀོད་ནུག།</p>',
                'desc' => '',
                'reviewed' => false,
            ],

            // NATIONAL (4)
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 142800, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Parliament begins winter session in Thimphu with focus on livelihoods',
                'dz' => 'རྒྱལ་ཡོངས་ཚོགས་འདུ་དགུན་དུས་ཚོགས་ཐེངས་ ཐིམ་ཕུ་ལུ་འགོ་བཙུགས་ཡོདཔ།',
                'summary' => 'Lawmakers review rural broadband connectivity, hydropower revenue, and youth skills funds.',
                'dz_sum' => 'ཚོགས་ཁང་འཐུས་མི་ཚུ་གིས་ གྲོང་གསེབ་དྲ་འབྲེལ་དང་ ཆུ་ཤུགས་གློག་མེ་ཡོང་འབབ་ ན་གཞོན་རིག་རྩལ་གསོག་དངུལ་གུ་ གསུང་གྲོས་གནང་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>རྒྱལ་ས་ཐིམ་ཕུ་ལུ་ དགུན་དུས་སྤྱི་ཚོགས་ཀྱི་ཚོགས་ཐེངས་ འགོ་བཙུགས་པའི་སྐབས་ལུ་ ཚོགས་ཁང་གཉིས་ཀྱི་འཐུས་མི་ཚུ་གིས་ གྲོང་གསེབ་ཆི་འོག་ག་རའི་ནང་ འཕྲུལ་རིག་དྲ་འབྲེལ་དང་ ན་གཞོན་ཚོང་ལཱའི་རིག་རྩལ་གོང་འཕེལ་གྱི་སྐོར་ལས་ གྲོས་བསྡུར་གནང་ནུག།</p><p>དེ་ཡང་ བློན་པོ་ཚུ་གིས་ རྒྱལ་ཡོངས་ཀྱི་མ་དངུལ་གཏོང་གཞི་ཚུ་ དགའ་སྐྱིད་དཔལ་འཛོམས་ཀྱི་ཚད་གཞི་དང་ རྫོང་ཁག་རང་མགོ་རང་འདྲོང་གི་ དམིགས་ཡུལ་དང་བསྟུན་ཏེ་ ལག་ལེན་འཐབ་ནི་ཨིནམ་སྦེ་ གསལ་བཤད་གནང་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>As the winter sitting opened in Thimphu, members of both houses examined measures connecting every chiwog with resilient fibre corridors while expanding skills fellowships for rural youth enterprises.</p><p>Ministers underscored that public capital allocations remain anchored in Gross National Happiness well-being indicators and district self-reliance.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 128400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Thimphu wakes to a new chapter of calm, culture and change',
                'dz' => 'ཐིམ་ཕུ་ཁྲོམ་སྡེ་ ཞི་བདེ་དང་ལམ་སྲོལ་གསར་པའི་ཞོགས་པ།',
                'summary' => 'The capital begins a new week with heritage at its centre and everyday life moving at its own thoughtful pace.',
                'dz_sum' => 'རྒྱལ་ས་ཐིམ་ཕུ་ནང་ སྔ་རབས་ཀྱི་ལམ་སྲོལ་དང་ ཁྲོམ་སྡེའི་འཁོར་ལམ་འགྱུར་བ་གཉིས་ ཆ་མཉམ་སྦེ་གོང་འཕེལ་འགྱོ་དོ་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>ཞོགས་པ་བཀྲ་ཤིས་ཆོས་རྫོང་གི་ལྟག་ལུ་ སྨུག་པ་འཐིབས་ཏེ་ ཐིམ་ཕུ་ཁྲོམ་གཞུང་གི་ ཤིང་བཟོའི་རྐང་ལམ་དང་ མ་ཎི་འཁོར་ལོའི་ས་ཁོངས་ཚུ་ནང་ ཁྱིམ་ཚང་ཚུ་གིས་དགའ་སྤྲོའི་ངང་ལས་ འགྲོ་འགྲུལ་འབད་དོ་ཡོདཔ་ཨིན་པས།</p><p>ཁྲོམ་སྡེ་འཆར་གཞི་བཟོ་མི་ཚུ་གིས་ མི་སེར་གྱི་བསམ་འཆར་དང་བསྟུན་ཏེ་ རྐང་ལམ་ཉེན་སྲུང་དང་ལྡནམ་སྦེ་བཟོ་གནང་ཡོདཔ་སྦེ་བཤད་ནུག།</p>',
                'desc' => '<p>Mist rises gently over Tashichho Dzong each morning while families gather along newly widened timber walkways, sunlit prayer-wheel pavilions and weekend book markets in central Thimphu.</p><p>City planners credited citizen feedback circles for turning traffic junctions into safe pedestrian courtyards.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 61200, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Clean winter hydropower corridor strengthens eastern grid reliability',
                'dz' => 'དགུན་དུས་ཆུ་ཤུགས་གློག་མེ་དྲ་རྒྱ་ ཤར་ཕྱོགས་རྫོང་ཁག་ནང་སྒྲིང་བརྟན།',
                'summary' => 'Substations across Mongar and Trashigang receive automated voltage balancing before freezing nights arrive.',
                'dz_sum' => 'མོང་སྒར་དང་བཀྲ་ཤིས་སྒང་གི་ གློག་མེ་སྤེལ་ཁང་ཚུ་གིས་ དགུན་དུས་གྲང་ངར་སྔོན་ལུ་ གློག་ཤུགས་རིམ་ལུགས་ལེགས་བཅོས་འབད་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>གློག་རིག་བཟོ་རིག་པ་ཚུ་གིས་ ཤར་ཕྱོགས་རྫོང་ཁག་ནང་གི་ གློག་མེ་མཐོ་ཤུགས་དྲ་རྒྱའི་བརྟག་དཔྱད་ཚུ་མཇུག་བསྡུ་སྟེ་ སློབ་གྲྭ་དང་སྨན་ཁང་ཚུ་ལུ་ གློག་མེ་དུས་རྒྱུན་ཐོབ་ཚུགསཔ་བཟོ་ནུག།</p>',
                'desc' => '<p>Grid engineers completed winter readiness testing across eastern high-voltage transmission towers this week, ensuring steady heating power for schools, health clinics and cardamom dryers.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'National', 'loc' => 'Trongsa', 'date' => '2026-11-26', 'breaking' => 0, 'views' => 44800, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Youth civic fellowship pairs young graduates with twenty Gewog offices',
                'dz' => 'ན་གཞོན་མཐར་ཕྱིན་ཚུ་ རྒེད་འོག་ཉི་ཤུའི་ཡིག་ཚང་ནང་ མཉམ་འབྲེལ་ལཱ་གཡོག།',
                'summary' => 'Engineering and public administration fellows spend six months digitising land and water records alongside gups.',
                'dz_sum' => 'ན་གཞོན་མཐར་ཕྱིན་སློབ་ཕྲུག་ཚུ་གིས་ ཟླཝ་ ༦ གི་རིང་ རྒེད་འོག་ནང་ ས་ཆ་དང་ཆུ་འབྲེལ་ཡིག་ཚགས་ཚུ་ གློག་རིག་ཐོག་ལུ་བསྒྱུར་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>མཐོ་སློབ་མཐར་ཕྱིན་པའི་ན་གཞོན་ ༤༠ ལྷགཔ་ཅིག་གིས་ གྲོང་གསེབ་རྒེད་འོག་ཚུ་ནང་ རྒཔོ་ཚུ་དང་མཉམ་འབྲེལ་ཐོག་ལས་ མི་སེར་ཞབས་ཏོག་ཡར་དྲག་གཏང་ནི་གི་ལཱ་འབད་དོ་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>More than forty university graduates departed for rural blocks this fortnight to streamline community service counters and teach practical spreadsheet workshops for local cooperatives.</p>',
                'reviewed' => true,
            ],

            // DZONGKHAG (4)
            [
                'cat' => 'Dzongkhag', 'loc' => 'Punakha', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 78400, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Terraces, seasons and the work of the Punakha harvest',
                'dz' => 'སྤུ་ན་ཁའི་ལྗོངས་སུ་ འབྲས་དམར་ཞིང་ལས་ཀྱི་བསྡུ་ལེན།',
                'summary' => 'Farmers read the weather, share reciprocal labour and celebrate abundant red-rice yields along Pho Chhu.',
                'dz_sum' => 'སོ་ནམ་པ་ཚུ་གིས་ གནམ་གཤིས་དང་བསྟུན་ཏེ་ ངལ་རྩོལ་མཉམ་རུབ་ཐོག་ལས་ ཕོ་ཆུ་འགྲམ་གྱི་འབྲས་དམར་ལེགས་ཤོམ་སྦེ་བསྡུ་གནང་ནུག།',
                'dz_desc' => '<p>སྤུ་ན་ཁ་རྫོང་གི་ཉེ་འདབས་ལུ་ ཞིང་ཁ་ཚུ་ནང་ སོ་ནམ་ཁྱིམ་ཚང་ཚུ་གིས་ སྟོན་ཐོག་བསྡུ་བའི་གླུ་གཞས་དང་བཅས་ འབྲས་དམར་གྱི་ས་བོན་དག་སེལ་འབད་བའི་བསྒང་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>Sunlit terraces descending toward Punakha Dzong echo with traditional harvest songs as farming households complete red-rice threshing and seed sorting for spring planting.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Bumthang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 52300, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Harvest lessons and heirloom buckwheat travel from valley to valley',
                'dz' => 'བུམ་ཐང་དང་ཀྲོང་གསར་ལས་ ས་བོན་སྲུང་སྐྱོབ་ཀྱི་ཉམས་མྱོང་བརྗེ་སོར།',
                'summary' => 'Agronomists and elder farmers share highland seed resilience strategies across four central districts.',
                'dz_sum' => 'སོ་ནམ་མཁས་པ་དང་ ཞིང་པ་རྒན་རབས་ཚུ་གིས་ བྲ་བོ་ས་བོན་བཟང་པོ་ རྫོང་ཁག་ ༤ གི་ནང་ བརྗེ་སོར་གནང་ནུག།',
                'dz_desc' => '<p>བུམ་ཐང་ཆོས་འཁོར་དང་སྟང་རྒེད་འོག་ཚུ་ནང་ སོ་ནམ་ཞིབ་འཇུག་ལྟེ་བ་གིས་ རང་བྱུང་ལུད་དང་ གྲང་བཟོད་བྲ་བོ་ས་བོན་ཚུ་ འགྲེམས་སྟོན་འབད་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>District agricultural extension centres hosted open field days in Chhoekhor and Tang, comparing organic compost mulching with traditional cold-hardy buckwheat lines.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Trashigang', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 39500, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Trashigang & Samdrup Jongkhar cooperatives expand solar cold stores',
                'dz' => 'བཀྲ་ཤིས་སྒང་དང་བསམ་གྲུབ་ལྗོངས་མཁར་ ཚ་ལུ་མ་བསགས་མཛོད་ཁང་གསར་སྤེལ།',
                'summary' => 'Solar-cooled grading warehouses cut post-harvest mandarin losses by half across eastern orchards.',
                'dz_sum' => 'ཉི་འོད་བསིལ་མཛོད་ཁང་གིས་ ཤར་ཕྱོགས་ཚ་ལུ་མ་ཐོན་སྐྱེད་འཕྲོ་བརླག་ ཕྱེད་ཀ་ལྷགཔ་ཉུང་ཕབ་འབད་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>བཀང་ལུང་དང་དགོམ་དར་གྱི་ ཚ་ལུ་མ་འཛུགས་སྐྱོང་འབད་མི་ཚུ་གིས་ ཉི་འོད་བསིལ་མཛོད་ཁང་བརྒྱུད་དེ་ ཕྱིར་ཚོང་གོང་ཚད་བརྟན་ཏོག་ཏོ་ཐོབ་ཚུགས་ནུག།</p>',
                'desc' => '<p>Growers across Kanglung and Gomdar now sort and chill export-grade citrus locally, helping smallholder cooperatives negotiate steadier seasonal prices.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Haa', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 34100, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Highland yak herders in Haa trial solar insulated winter pastures',
                'dz' => 'ཧཱ་ལུང་གཤོང་གི་གཡག་རྫི་ཚུ་ལུ་ དགུན་དུས་ཉི་འོད་སྒར་སའི་ལས་རིམ།',
                'summary' => 'Portable solar lighting and insulated stone shelters support herding families before deep snow arrives.',
                'dz_sum' => 'ཁཝ་ཆེན་པོ་མ་བབས་པའི་ཧེ་མ་ གཡག་རྫི་ཁྱིམ་ཚང་ཚུ་ལུ་ ཉི་འོད་གློག་དང་ དྲོད་ཁང་མཐུན་རྐྱེན་བྱིན་ནུག།',
                'dz_desc' => '<p>ལྕེ་ལེ་ལ་གི་ཉེ་འདབས་ལུ་ མི་སེར་སྒོ་ནོར་མཁས་པ་ཚུ་གིས་ ཉི་འོད་མར་བསྲུབས་འཕྲུལ་ཆས་དང་ བལ་གྱི་དྲོད་ཁང་ཚུ་ཚོད་ལྟ་འབད་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>Community pasture committees worked alongside livestock specialists to test solar-charged dairy churns and wool-insulated shelters across high trails near Chele La.</p>',
                'reviewed' => true,
            ],

            // CULTURE (4)
            [
                'cat' => 'Culture', 'loc' => 'Paro', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 96200, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Mask dance keeps an old story alive across courtyard generations',
                'dz' => 'སྤ་རོ་ཚེས་བཅུའི་འཆམ་གྱི་སྲོལ་རྒྱུན་སྲུང་སྐྱོབ།',
                'summary' => 'Performers, monastic musicians and families gather for a sacred festival rooted in shared memory.',
                'dz_sum' => 'འཆམ་པ་དང་རོལ་མོ་བ་ མི་ཚང་མ་ལོ་རྒྱུས་ལྡན་པའི་དུས་ཆེན་ནང་ མཉམ་དུ་འཛོམས་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>སྤ་རོ་རྫོང་གི་འཆམ་ར་ནང་ རང་བྱུང་ཚོས་གཞི་ཅན་གྱི་འབག་ཚུ་བཞེས་ཏེ་ དགེ་སློང་ཚུ་གིས་དུང་ཆེན་དང་རོལ་མོའི་གདངས་དབྱངས་དང་བཅས་ གནའ་བོའི་གར་འཆམ་ཕུལ་གནང་ནུག།</p>',
                'desc' => '<p>Carved wooden masks repainted in natural mineral pigments gleamed under clear morning skies in Paro as senior monks led ancient rhythmic Cham cycles accompanied by long copper horns.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Culture', 'loc' => 'Bumthang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 45600, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'A festival calendar shaped by accessibility and community welcome',
                'dz' => 'མི་མང་དུས་ཆེན་ལམ་སྟོན་ སྐད་གཉིས་ལག་དེབ།',
                'summary' => 'Organisers focus on shaded elder seating, clean walkways and bilingual festival programme guides.',
                'dz_sum' => 'དུས་ཆེན་ཚོགས་ཆུང་གིས་ རྒན་ཤོས་ཚུ་གི་དོན་ལུ་ སྡོད་གནས་དང་ སྐད་གཉིས་ལམ་སྟོན་ཤོག་བྱང་ གྲ་སྒྲིག་འབད་ནུག།',
                'dz_desc' => '<p>བུམ་ཐང་དང་ཐིམ་ཕུ་ལུ་ དང་བླངས་པ་ཚུ་གིས་ རྫོང་ཁ་དང་ཨིང་ལིཤ་སྐད་གཉིས་ཐོག་ལས་ དུས་ཆེན་ལམ་སྟོན་ས་ཁྲ་ གསལ་ཏོག་ཏོ་བཟོ་སྟེ་བཀྲམ་ཡོདཔ་ཨིན་པས།</p>',
                'desc' => '<p>Volunteers across Bumthang and Thimphu introduced clear Dzongkha-English hospitality maps so elders and first-time visitors alike follow every ritual comfortably.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Culture', 'loc' => 'Lhuntse', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 41900, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Master weavers in Khoma pass Kishuthara geometry to young apprentices',
                'dz' => 'ལྷུན་རྩེ་མཁོ་མ་གོས་ཆེན་ཐགས་རིགས་ ན་གཞོན་སློབ་སྦྱོང་།',
                'summary' => 'Natural indigo, lac and madder dyes anchor new seasonal textile exhibitions across Bhutan.',
                'dz_sum' => 'རང་བྱུང་ཚོས་གཞི་དང་ གནའ་བོའི་རི་མོའི་སྒྱུ་རྩལ་ཚུ་ ན་གཞོན་ཚུ་ལུ་བརྒྱུད་སྤྲོད་འབད་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>ལྷུན་རྩེ་མཁོ་མ་གི་ཐགས་འཐག་མཉམ་འབྲེལ་སྡེ་ཚན་གྱིས་ ན་གཞོན་ ༢༠ ལུ་ དགུན་དུས་སློབ་སྦྱོང་དང་ དཔེ་རིས་ལག་ཁྱེར་སྤྲོད་དེ་ ལག་རྩལ་རྒྱུན་སྐྱོང་འབད་ནུག།</p>',
                'desc' => '<p>Weaving cooperatives in Khoma opened winter apprenticeship benches equipping twenty young artisans with pattern books and direct ethical craft certification.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Culture', 'loc' => 'Thimphu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 37800, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'National Library digitises three hundred rare woodblock pecha folios',
                'dz' => 'རྒྱལ་ཡོངས་དཔེ་མཛོད་ཁང་གིས་ དཔེ་ཆ་རྙིངམ་གསོག་འཇོག་འཕྲུལ་ལས།',
                'summary' => 'High-resolution archival scans preserve herbal medicine, history and Dzongkha poetry manuscripts.',
                'dz_sum' => 'གསོ་རིག་དང་ལོ་རྒྱུས་ སྙན་ངག་དཔེ་རྙིང་ ༣༠༠ དེ་ཅིག་ གློག་རིག་ནང་ཉར་ཚགས་འབད་ཡོདཔ་ཨིན་པས།',
                'dz_desc' => '<p>ཡིག་ཚགས་སྲུང་སྐྱོབ་པ་ཚུ་གིས་ དུས་རབས་མང་པོ་འགྱོ་མི་དཔེ་ཆའི་ཤོག་ལེབ་ཚུ་ དག་གཙང་བཟོ་སྟེ་ མཁས་པ་ཚུ་གི་དོན་ལུ་ གློག་རིག་མཛོད་ཁང་ནང་ཕུལ་ནུག།</p>',
                'desc' => '<p>Conservators gently dusted centuries-old paper folios under climate-controlled hoods before publishing searchable open digital editions for scholars nationwide.</p>',
                'reviewed' => true,
            ],

            // BUSINESS (4)
            [
                'cat' => 'Business', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 64100, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Local evening markets along Norzin Lam find warm new energy at dusk',
                'dz' => 'ཐིམ་ཕུག་ནོར་འཛིན་ལམ་གྱི་དགོང་མོའི་ཚོང་འདུས་གསར་པ།',
                'summary' => 'Small shops, cheesemakers and craft stalls bring neighbours together with instant QR settlements.',
                'dz_sum' => 'ཚོང་ཁང་ཆུང་བ་དང་ སོ་ནམ་ཟས་རིགས་འཚོང་མི་ཚུ་གིས་ QR འཕྲུལ་ཆས་ཐོག་ལས་ དགོང་མོའི་ཚོང་འདུས་ལེགས་བཏང་འབད་ནུག།',
                'desc' => '<p>From baked buckwheat galettes to organic wildflower honey, Centenary Farmers Market vendors reported brisk evening footfall thanks to late transit buses and plastic-free packaging.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Phuentsholing', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 47300, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Phuentsholing dry port speeds regional clearance for cardamom & organic produce',
                'dz' => 'ཕུན་ཚོགས་གླིང་སྐམ་ས་འགག་སྒོ་ཚོང་འབྲེལ་མགྱོགས་སྐྱོད།',
                'summary' => 'Single-window electronic certificates shave hours off cross-border spice and timber dispatches.',
                'dz_sum' => 'འཕྲུལ་རིག་སྒོ་གཅིག་ཞབས་ཏོག་གིས་སུག་སྨེལ་དང་ཐོན་སྐྱེད་ཕྱིར་ཚོང་མགྱོགས་སུ་བཏང་།',
                'desc' => '<p>Exporters and freight associations welcomed unified digital phytosanitary verification counters opened at Phuentsholing’s inland clearance depot this week.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Paro', 'date' => '2026-11-26', 'breaking' => 0, 'views' => 35900, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Boutique farmstays adopt zero-plastic spring water refilling across western trails',
                'dz' => 'མགྲོན་ཁང་ཆུང་བ་ཚུ་གིས་ འགྱིག་ཤོག་སྤངས་པའི་གཙང་ཆུའི་ལམ་ལུགས།',
                'summary' => 'Guest houses partner with glass bottling co-ops to eliminate single-use trail waste.',
                'dz_sum' => 'ཡུལ་སྐོར་མགྲོན་ཁང་ཚུ་གིས་ ཤེལ་དམ་བརྒྱུད་དེ་ རིའི་གཙང་ཆུ་གསོག་འཇོག་གིས་ ཁོར་ཡུག་སྲུང་སྐྱོབ་འབད་ནུག།',
                'desc' => '<p>Over thirty certified lodges in Paro, Thimphu and Punakha now provide sterilised glass carafes stocked from tested community spring filtration stations.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Samtse', 'date' => '2026-11-23', 'breaking' => 0, 'views' => 29800, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Highland honey & lemongrass distilleries enter regional green export fairs',
                'dz' => 'སྦྲང་རྩི་དང་ཙན་དན་སྣུམ་རིགས་ཕྱིར་ཚོང་འགྲེམས་སྟོན།',
                'summary' => 'Wildflower apiaries in Samtse and Mongar win organic certification for gift-packed jars.',
                'dz_sum' => 'བསམ་རྩེ་དང་མོང་སྒར་གྱི་སྦྲང་རྩི་ཐོན་སྐྱེད་ལུ་ རང་བྱུང་གཙང་མའི་ལག་ཁྱེར་ཐོབ་ནུག།',
                'desc' => '<p>Co-op women’s enterprises showcased essential oils, roasted barley cereal and mountain flower honey at the annual national craft pavilion.</p>',
            ],

            // SPORTS (4)
            [
                'cat' => 'Sports', 'loc' => 'Thimphu', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 55400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Traditional bamboo archery tournament draws teams from twenty dzongkhags',
                'dz' => 'རྫོང་ཁག་ཉི་ཤུའི་སྲོལ་རྒྱུན་སྦ་མདའ་རྩེད་འགྲན།',
                'summary' => 'Precision shots across 145 metres and joyful team songs fill Changlimithang archery range.',
                'dz_sum' => 'ལྕང་གླིང་མི་ཐང་ལུ་ རྫོང་ཁག་ཉི་ཤུའི་མདའ་པ་ཚུ་གིས་ དབྱངས་རྟ་དང་བཅས་མདའ་རྩེད་འགྲན་བསྡུར་གནང་ནུག།',
                'desc' => '<p>Spectators cheered every bulls-eye karey as players wielded hand-split Bhutanese bamboo bows, uniting traditional choreography with friendly inter-district rivalry.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Thimphu', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 38200, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Khuru and Degor community leagues pack weekend grounds in capital suburbs',
                'dz' => 'ལྕང་གླིང་མི་ཐང་དུ་ཁུ་རུ་དང་དེ་གོར་མང་ཚོགས་རྩེད་འགྲན།',
                'summary' => 'Neighbourhood youth clubs revive traditional dart and flat-stone pitching tournaments.',
                'dz_sum' => 'གཞོན་ནུའི་མཐུན་ཚོགས་ཀྱིས་ ཁུ་རུ་དང་དེ་གོར་ སྲོལ་རྒྱུན་རྩེད་རིགས་ ཡར་རྒྱས་བཏང་ནུག།',
                'desc' => '<p>Saturday leagues across Babesa and Motithang attracted family picnic crowds celebrating affordable, all-ages traditional sports.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Paro', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 42700, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'National women’s football squad opens high-altitude training camp in Paro',
                'dz' => 'འབྲུག་རྒྱལ་ཡོངས་ཨམ་སྲུའི་རྐང་རྩེད་སྦྱོང་བརྡར།',
                'summary' => 'Youth academy midfielders join senior captains for fitness and tactical scrimmages.',
                'dz_sum' => 'གཞོན་ནུའི་རྐང་རྩེད་པ་ཚུ་ སྤ་རོ་ལུ་ རྒྱལ་ཡོངས་རུ་ཁག་མཉམ་ སྦྱོང་བརྡར་གནང་བའི་བསྒང་ཡོདཔ་ཨིན་པས།',
                'desc' => '<p>Coaches praised disciplined pressing drills held at Woochu sports arena ahead of next month’s South Asian regional friendly fixtures.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Mongar', 'date' => '2026-11-22', 'breaking' => 0, 'views' => 26900, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Eastern school athletics finals celebrate sprinters from mountain trails',
                'dz' => 'ཤར་ཕྱོགས་སློབ་གྲྭའི་བང་རྩལ་འགྲན་བསྡུར།',
                'summary' => 'Track scholarships reward top cross-country runners from Trashiyantse and Lhuntse.',
                'dz_sum' => 'བཀྲ་ཤིས་གཡང་རྩེ་དང་ལྷུན་རྩེའི་ བང་རྩལ་སློབ་ཕྲུག་དྲག་ཤོས་ཚུ་ལུ་ སློབ་གསོའི་རོགས་རམ་ཕུལ་ནུག།',
                'desc' => '<p>Dozens of student athletes recorded personal bests in 1500m and 5000m finals held under crisp autumn eastern skies.</p>',
            ],

            // OPINION (4)
            [
                'cat' => 'Opinion', 'loc' => 'Punakha', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 41200, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Why walkable timber streets strengthen highland community bonds',
                'dz' => 'རྐང་འགྲོའི་ལམ་སྲོལ་དང་མཐོ་སྒང་སྤྱི་ཚོགས་ཀྱི་མཐུན་ལམ།',
                'summary' => 'Keeping civic plazas welcoming to children, artisans and elders builds daily neighbourhood trust.',
                'dz_sum' => 'གྲོང་སྡེའི་ཐང་ཆེན་ནང་རྒན་གཞོན་ཚང་མ་རྐང་འགྲོས་འཛོམས་ཐུབ་པ་འདིས་སྤྱི་ཚོགས་མཐུན་འབྲེལ་བརྟན་པོ་བཟོ།',
                'desc' => '<p>When town squares slow down around stone benches, carved wooden balconies and tea stalls, civic trust flourishes effortlessly across generations.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Thimphu', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 33600, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'The art of patient reporting in an age of instant rumours',
                'dz' => 'དཀྲོག་གཏམ་དུས་སྐབས་སུ་བདེན་གཏམ་གསར་འགྱུར་གྱི་རིན་ཐང་།',
                'summary' => 'Checking twice with village elders and local offices protects public harmony.',
                'dz_sum' => 'དངོས་ཡོད་གནས་ཚུལ་གྲོང་གསེབ་དང་ཡིག་ཚང་ནས་ཞིབ་དཔྱད་བྱས་ཏེ་སྤེལ་བ་ནི་གསར་འགོད་པའི་འགན་ཁུར་ཡིན།',
                'desc' => '<p>Responsible newsrooms earn long-term confidence not by posting fastest, but by standing beside every published fact with humility.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Bumthang', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 28100, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Designing school calendars around the valley and harvest seasons',
                'dz' => 'ལུང་གཤོང་གི་དུས་ཚིགས་དང་བསྟུན་པའི་སློབ་སྦྱོང་ལམ་ལུགས།',
                'summary' => 'Practical eco-literacy begins when botany lessons happen directly beside the rice terrace.',
                'dz_sum' => 'སློབ་ཕྲུག་ཚུ་གིས་ ཞིང་ཁའི་ཉེ་འདབས་ལུ་ སྐྱེ་དངོས་དང་ཁོར་ཡུག་རིག་པ་ དངོས་སུ་སློབ་སྦྱོང་འབད་ནི་གལ་ཆེཝ་ཨིན་པས།',
                'desc' => '<p>Linking classroom projects with seasonal agricultural cycles teaches stewardship, nutrition and pride in rural heritage.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Thimphu', 'date' => '2026-11-22', 'breaking' => 0, 'views' => 24500, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Why living bilingual Dzongkha signs & digital newspapers matter today',
                'dz' => 'ན་གཞོན་ཚུ་གི་དོན་ལུ་ སྐད་གཉིས་གསར་ཤོག་གི་དགོས་མཁོ།',
                'summary' => 'When youth read everyday news effortlessly in both languages, mother-tongue fluency thrives.',
                'dz_sum' => 'ན་གཞོན་ཚུ་གིས་ རྫོང་ཁ་དང་ཨིང་ལིཤ་སྐད་གཉིས་ནང་ གསར་འགྱུར་ལྷགཔ་ད་ ཕ་སྐད་སྲུང་སྐྱོབ་ལུ་ཕན་ཐོགས་ཡོདཔ་ཨིན་པས།',
                'desc' => '<p>Keeping Dzongkha vibrant online alongside English ensures cultural idioms, administrative terms and poetry remain living habits for digital natives.</p>',
            ],

            // EDUCATION (4)
            [
                'cat' => 'Education', 'loc' => 'Punakha', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 31400, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'New bilingual reading rooms and solar libraries open in Punakha & Haa',
                'dz' => 'སྤུ་ན་ཁ་དང་ཧཱ་ལུ་སྐད་གཉིས་དཔེ་ཀློག་ཁང་གསར་པ།',
                'summary' => 'Community libraries expand bilingual Dzongkha and English children’s picture collections.',
                'dz_sum' => 'སློབ་ཕྲུག་དང་བྱིས་པ་ཚོའི་དོན་ལུ་སྐད་གཉིས་དཔེ་དེབ་ཁང་གསར་སྒྲུབ་ཞུས།',
                'desc' => '<p>Warm timber-panelled community reading rooms now stay open until 8 PM under solar batteries, welcoming rural students with illustrated storybooks and quiet desks.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Thimphu', 'date' => '2026-11-26', 'breaking' => 0, 'views' => 29100, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Open Dzongkha spellcheck & digital calligraphy toolkit launches for schools',
                'dz' => 'སློབ་གྲྭ་ཚོའི་དོན་ལུ་རྫོང་ཁའི་གློག་རིག་ཡིག་གཟུགས་གསར་ཐོན།',
                'summary' => 'Browser and word-processor font packs make bilingual essays seamless for students.',
                'dz_sum' => 'སློབ་ཕྲུག་ཚུ་གིས་ གློག་ཀླད་ནང་ རྫོང་ཁ་དག་ཆ་འབྲི་ཀློག་ སྟབས་བདེ་ཏོག་ཏོ་ཡོང་ནིའི་ འཕྲུལ་ཆས་ཐོན་ནུག།',
                'desc' => '<p>Linguists and software volunteers released free Uchen font keyboards and school essay templates across forty-two secondary computer labs.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Thimphu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 25800, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Student robotics & glacier-monitoring clubs exhibit clean sensor kits',
                'dz' => 'སློབ་གྲྭའི་འཕྲུལ་རིག་དང་ཆུ་རིག་ཚོགས་པའི་འགྲེམས་སྟོན།',
                'summary' => 'High school makers build low-cost river level alarms and solar greenhouse controllers.',
                'dz_sum' => 'སློབ་ཕྲུག་ཚུ་གིས་ གློག་རིག་ཆུ་ཚད་སྔོན་བརྡ་དང་ ཉི་འོད་སྔོ་ཚལ་ཁང་འཕྲུལ་ཆས་བཟོ་ནུག།',
                'desc' => '<p>Teams from five schools demonstrated battery-backed alpine stream sensors at the Thimphu Innovation Showcase.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Trashigang', 'date' => '2026-11-21', 'breaking' => 0, 'views' => 22300, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Zorig Chusum arts graduates link stipends with dzong restoration craft',
                'dz' => 'བཟོ་རིག་བཅུ་གསུམ་སློབ་ཐོན་ན་གཞོན་ལག་རྩལ་རོགས་རམ།',
                'summary' => 'Traditional woodcarvers, thangka painters and clay sculptors join regional conservation teams.',
                'dz_sum' => 'ལྷ་བྲིས་དང་ ཤིང་བཟོ་བ་གསར་ཐོན་ན་གཞོན་ཚུ་ རྫོང་གཞི་གསར་བཞེངས་ཀྱི་ལཱ་ནང་འཛུལ་ཞུགས་འབད་ནུག།',
                'desc' => '<p>Paid master-apprentice fellowships preserve sacred mural geometry and rammed-earth masonry techniques across heritage conservation sites.</p>',
            ],

            // WORLD / HIMALAYAN (4)
            [
                'cat' => 'World', 'loc' => 'Paro', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 36400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Himalayan climate dialogue highlights clean hydropower corridors',
                'dz' => 'ཧི་མ་ལ་ཡའི་གནམ་གཤིས་གྲོས་མོལ་དང་ཆུ་ཤུགས་གློག་རིགས།',
                'summary' => 'Mountain scientists convene in Paro to share glacier monitoring data and carbon-negative lessons.',
                'dz_sum' => 'གངས་རིའི་རྒྱལ་ཁབ་ཚོའི་ཚན་རིག་པ་སྤ་རོ་རུ་འཛོམས་ཏེ་གནམ་གཤིས་དང་གཙང་སྦྲ་གློག་རིགས་གྲོས་བསྡུར་གནང་།',
                'desc' => '<p>Glaciologists and water policy scholars discussed early flood warning telemetry across eastern Himalayan river basins during a three-day symposium in Paro.</p>',
            ],
            [
                'cat' => 'World', 'loc' => 'Thimphu', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 31900, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Carbon-negative forest covenants draw international policy researchers',
                'dz' => 'ནགས་ཚལ་སྲུང་སྐྱོབ་དང་འཛམ་གླིང་ཞིབ་འཇུག་པའི་གླེང་མོལ།',
                'summary' => 'Constitutional 60% forest cover pledges serve as a living benchmark at global summits.',
                'dz_sum' => 'རྩ་ཁྲིམས་ནང་རི་ཀླུང་ནགས་ཚལ་བརྒྱ་ཆ་༦༠ སྲུང་སྐྱོབ་ཀྱི་དམིགས་ཡུལ་འཛམ་གླིང་ནང་མིག་དཔེ་བཟང་པོར་གྱུར།',
                'desc' => '<p>Visiting delegates toured biological wildlife corridors connecting national parks to understand how community forestry sustains biodiversity alongside rural timber quotas.</p>',
            ],
            [
                'cat' => 'World', 'loc' => 'Thimphu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 27400, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Mountain transit forum examines electric buses along steep alpine valleys',
                'dz' => 'རི་ལྡེབས་སུ་གློག་ཤུགས་རླངས་འཁོར་ལག་ལེན་གྲོས་ཚོགས།',
                'summary' => 'Municipal transit leaders evaluate regenerative braking efficiency on high-gradient mountain routes.',
                'dz_sum' => 'རི་ཁུལ་གཞུང་ལམ་ནང་གློག་ཤུགས་སྤྱི་སྤྱོད་རླངས་འཁོར་གཏོང་ལམ་གྲོས་མོལ་ཚོགས།',
                'desc' => '<p>Transit operators compared cold-weather battery conditioning notes from Nepal, Sikkim and Switzerland with Bhutan’s clean urban bus network.</p>',
            ],
            [
                'cat' => 'World', 'loc' => 'Bumthang', 'date' => '2026-11-20', 'breaking' => 0, 'views' => 23500, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Alpine botanical gardens launch joint high-altitude seed preservation archive',
                'dz' => 'མཐོ་སྒང་སྨན་རྩྭ་ས་བོན་སྲུང་སྐྱོབ་མཉམ་འབྲེལ།',
                'summary' => 'Medicinal herbs and rhododendron cultivars receive shared cryogenic seed backups.',
                'dz_sum' => 'སྨན་རྩྭ་དང་སྟག་མ་མེ་ཏོག་སོགས་མཐོ་སྒང་སྐྱེ་དངོས་ས་བོན་རྒྱལ་སྤྱི་མཉམ་འབྲེལ་གྱིས་སྲུང་སྐྱོབ་བྱས།',
                'desc' => '<p>Botanists catalogued forty rare medicinal flora specimens native to alpine passes between 3,200 and 4,400 metres elevation.</p>',
            ],

            // ADDITIONAL 16 STORIES (2 MORE PER DESK = 48 STORIES TOTAL ACROSS ALL 8 DESKS)
            [
                'cat' => 'National', 'loc' => 'Gelephu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 88200, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Gelephu Mindfulness City unveils green timber transit boulevard blueprint',
                'dz' => 'དགེ་ལེགས་ཕུག་དྲན་ཤེས་གྲོང་ཁྱེར་གྱི་སྔོ་ལྗང་འགྲུལ་སྐྱོད་ལམ་ཆེན་འཆར་གཞི།',
                'summary' => 'Walkable bamboo pavilions, solar trams and wildlife floodway parks anchor the southern civic corridor.',
                'dz_sum' => 'དགེ་ལེགས་ཕུག་ནང་རྐང་འགྲོའི་ལམ་དང་ཉི་འོད་གློག་རླངས་འཁོར། རང་བྱུང་སྤྱི་གླིང་གི་འཆར་གཞི་གསལ་བསྒྲགས་གནང་།',
                'desc' => '<p>Urban planners presented flood-resilient canal gardens and passive-cooled timber public halls designed around Bhutanese vernacular courtyard geometry.</p>',
            ],
            [
                'cat' => 'National', 'loc' => 'Wangdue Phodrang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 51800, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Wangdue Phodrang courtyard craftsmen complete intricate slate carving panels',
                'dz' => 'དབང་འདུས་ཕོ་བྲང་རྫོང་གི་རྡོ་བརྐོས་ལག་རྩལ་ལེགས་གྲུབ།',
                'summary' => 'Sixty traditional artisans hand-chisel auspicious lotus reliefs ahead of ceremonial courtyard open days.',
                'dz_sum' => 'ལག་རྩལ་པ་དྲུག་ཅུས་གནའ་བོའི་རྡོ་བརྐོས་པདྨ་རི་མོ་གསར་བཞེངས་ལེགས་གྲུབ་གནང་སོ།',
                'desc' => '<p>Master masons worked alongside young apprentices to restore perimeter slate cornices using local slate quarries and flaxseed weatherproofing oil.</p>',
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Phuentsholing', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 46900, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Phuentsholing riverfront promenade opens shaded reading kiosks and night lights',
                'dz' => 'ཕུན་ཚོགས་གླིང་གཙང་ཆུའི་འགྲམ་གྱི་གློག་སྒྲོན་དང་དཔེ་ཀློག་གསར་བསྒྲིགས།',
                'summary' => 'Families gather along cooled limestone benches and open-air book exchanges by Amochhu banks.',
                'dz_sum' => 'ཕུན་ཚོགས་གླིང་ཨ་མོ་ཆུའི་འགྲམ་དུ་མཚན་མོའི་གློག་འོད་དང་དཔེ་དེབ་ཀློག་སའི་ཁང་ཆུང་གསར་སྤེལ་ཞུས།',
                'desc' => '<p>Municipal volunteers stocked bilingual community bookshelves beneath solar canopy lanterns serving evening commuters and students.</p>',
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Trongsa', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 38400, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Trongsa highway wayside markets connect central orchards to winter travellers',
                'dz' => 'ཀྲོང་གསར་གཞུང་ལམ་ཁའི་ཞིང་པའི་ཚོང་ཁང་ནང་དགུན་དུས་ཤིང་ཏོག་འགྲེམས་ཚོང་།',
                'summary' => 'Clean wooden stalls along Yotongla serve hot barley soup, dried cheese and terraced apples.',
                'dz_sum' => 'ཡོ་སྟོང་ལ་གཞུང་ལམ་འགྲམ་དུ་གནས་སྡོད་པ་དང་འགྲུལ་པ་ཚོར་ཕྱུར་སྐམ་དང་ཤིང་ཏོག་འགྲེམས་ཚོང་ལེགས་པར་བྱུང་།',
                'desc' => '<p>Women’s farm groups reported stronger winter earnings thanks to uniform roadside stall roofs and solar cold-box storage.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Thimphu', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 48700, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Drametse Ngacham drummers record archival choreography for highland Youth clubs',
                'dz' => 'དགྲ་མེད་རྩེ་རྔ་འཆམ་གྱི་གར་སྟབས་སློབ་གྲྭའི་མཐུན་ཚོགས་ཆེད་པར་འདེབས་ཞུས།',
                'summary' => 'UNESCO-listed sacred drum footsteps documented frame by frame with elders’ oral commentary.',
                'dz_sum' => 'དགྲ་མེད་རྩེ་རྔ་འཆམ་གྱི་ རོལ་མོ་དང་འཆམ་སྟབས་ ན་གཞོན་ཚུ་གི་སློབ་སྦྱོང་དོན་ལུ་ བརྙན་དུ་བསྡུས་ཡོདཔ་ཨིན་པས།',
                'desc' => '<p>Senior ritual percussionists annotated tempo shifts and ceremonial masks so rural school clubs can practise respectfully year-round.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Wangdue Phodrang', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 35200, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Phobjikha winter homestays host storytelling evenings under clear starlit skies',
                'dz' => 'ཕོབ་སྦྱིས་ཁའི་དགུན་དུས་ཁྱིམ་ཚང་མགྲོན་ཁང་ནང་གནའ་གཏམ་བཤད་པའི་མཚན་མོ།',
                'summary' => 'Village elders share black-necked crane folklore beside cast-iron bukhari stoves.',
                'dz_sum' => 'ལུང་གཤོང་གི་རྒན་ཤོས་ཚུ་གིས་ ཁྲུང་ཁྲུང་སྐེ་ནག་གི་གནའ་གཏམ་དང་ གླུ་དབྱངས་ཕུལ་གནང་ནུག།',
                'desc' => '<p>Community ecotourism hosts welcomed conservation visitors with buckwheat pancakes, pine-needle tea and traditional flute recitals.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Thimphu', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 54900, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'GNH-certified digital startups surpass three hundred remote valley jobs',
                'dz' => 'དགའ་སྐྱིད་དཔལ་འཛོམས་གློག་རིག་ཚོང་ལས་གསར་པས་ན་གཞོན་སུམ་བརྒྱ་ལྷག་ལ་ལས་གཡོག་སྤྲད།',
                'summary' => 'Software design, Dzongkha typography studios and agritech analytics hubs hire across five dzongkhags.',
                'dz_sum' => 'གསར་གཏོད་གློག་རིག་བཟོ་ཚོགས་ཁག་གིས་ རྫོང་ཁག་ ༥ གི་ན་གཞོན་ཚུ་ལུ་ དྲ་ཐོག་ལཱ་གཡོག་བྱིན་ནུག།',
                'desc' => '<p>Tech Park incubators reported double the rural engineer hiring rate this quarter as fibre connectivity stabilised across district capitals.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Mongar', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 31800, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Eastern ginger & turmeric growers launch trace-coded organic export tins',
                'dz' => 'ཤར་ཕྱོགས་སྒ་སྨུག་དང་ཡོང་བ་ཐོན་སྐྱེད་ཕྱིར་ཚོང་ཐུམ་སྒྲིལ་གསར་པ།',
                'summary' => 'QR-tagged harvest dates connect international teahouses directly with mountain growers.',
                'dz_sum' => 'QRཚབ་ཨང་ཅན་གྱི་སྒ་སྨུག་དང་སོ་ནམ་ཐོན་སྐྱེད་རྒྱལ་སྤྱིའི་ཚོང་ཁྲོམ་དུ་བསྐྱལ།',
                'desc' => '<p>Solar drying racks installed across Mongar cooperatives preserve volatile essential oils while doubling net farmer returns.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Punakha', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 44100, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Pho Chhu whitewater kayak clubs train river rescue youth squads',
                'dz' => 'ཕོ་ཆུ་གྲུ་རྩེད་མཐུན་ཚོགས་ཀྱིས་ན་གཞོན་ཆུ་སྐྱོབ་སྦྱོང་བརྡར་གནང་།',
                'summary' => 'Winter slalom practices blend adventure sport with community monsoon preparedness.',
                'dz_sum' => 'སྤུ་ན་ཁ་ཕོ་ཆུའི་ནང་ ན་གཞོན་གྲུ་རྩེད་དང་ ཉེན་སྐྱོབ་སྦྱོང་བརྡར་ མཉམ་དུ་གཉེར་ནུག།',
                'desc' => '<p>Sixteen young paddlers completed swiftwater throw-bag drills along cold turquoise glacier rapids outside Punakha Dzong.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Bumthang', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 31500, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Highland trail runners gather at Jakar Dzong for frost-morning half marathon',
                'dz' => 'བྱ་དཀར་རྫོང་ནས་མཐོ་སྒང་རྒྱང་རྒྱུག་འགྲན་བསྡུར་འགོ་འཛུགས།',
                'summary' => 'Over two hundred student, monastic and community runners traverse pine-lined valley trails.',
                'dz_sum' => 'སློབ་ཕྲུག་དང་དགེ་འདུན་པ་ མི་གྲངས་ ༢༠༠ ལྷགཔ་ཅིག་གིས་ བུམ་ཐང་ལུ་རྒྱང་རྒྱུག་འགྲན་བསྡུར་འབད་ནུག།',
                'desc' => '<p>Warm red-rice porridge greeted finishers at the valley square as local youth committees cheered every age bracket across the tape.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Paro', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 36800, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Listening to oral histories before wooden bridges fade into memory',
                'dz' => 'གནའ་བོའི་ཤིང་ཟམ་དང་རྒན་རབས་ཀྱི་ལོ་རྒྱུས་ཉར་ཚགས།',
                'summary' => 'Every student notebook in rural gewogs holds irreplaceable songs of past seasons.',
                'dz_sum' => 'གྲོང་གསེབ་ཁག་གི་ རྒན་རབས་ཚུ་གི་ངག་རྒྱུན་དང་གླུ་གཞས་ སློབ་ཕྲུག་ཚུ་གིས་ འབྲི་ཉར་འབད་དགོཔ་ཨིན་པས།',
                'desc' => '<p>Archiving grandmother-told agricultural proverbs and bridge-building chants preserves practical wisdom that textbooks rarely print.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Gelephu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 29400, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Building southern towns where hornbills and train stations share tall trees',
                'dz' => 'ལྷོ་ཕྱོགས་གྲོང་སྡེའི་ནང་བྱ་རིགས་དང་གྲོང་ཁྱེར་འཛུགས་སྐྲུན་མཉམ་གནས།',
                'summary' => 'Ecological planning ensures urban growth leaves canopy highways intact for wildlife.',
                'dz_sum' => 'ལྷོ་ཕྱོགས་གྲོང་ཁྱེར་འཛུགས་སྐྲུན་སྐབས་རི་དྭགས་དང་འདབ་ཆགས་ཀྱི་ནགས་ལམ་སྲུང་སྐྱོབ་བྱ་དགོས།',
                'desc' => '<p>Thoughtful setback corridors and fruiting shade figs let urban transit flourish beside subtropical biodiversity.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Haa', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 27900, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Winter astronomy nights turn Haa Valley schoolyards into open stargazing labs',
                'dz' => 'ཧཱ་ལུང་གཤོང་གི་སློབ་ཕྲུག་ཚུ་གིས་ དགུན་དུས་སྐར་དཔྱད་རིག་པའི་སློབ་སྦྱོང་།',
                'summary' => 'Zero light pollution lets eighth-graders chart Saturn’s rings alongside Bhutanese calendar stars.',
                'dz_sum' => 'གནམ་གཤིས་དྭངས་པའི་ནུབ་མོར་ ཧཱ་སློབ་གྲྭའི་སློབ་ཕྲུག་ཚུ་གིས་ རྒྱང་ཤེལ་བརྒྱུད་ སྐར་མའི་དཔྱད་ཞིབ་འབད་ནུག།',
                'desc' => '<p>Physics teachers paired amateur Newtonian telescopes with traditional lunar almanac storytelling on cloudless chilly evenings.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Samtse', 'date' => '2026-11-23', 'breaking' => 0, 'views' => 24600, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Samtse teacher training fellows co-author open bilingual maths workbooks',
                'dz' => 'བསམ་རྩེ་སློབ་དཔོན་མཐོ་སློབ་ནས་སྐད་གཉིས་ཨང་རྩིས་སློབ་དེབ་གསར་རྩོམ།',
                'summary' => 'Everyday marketplace measurements help primary classrooms connect fractions with rice harvests.',
                'dz_sum' => 'སློབ་ཕྲུག་ཆུང་བ་ཚོར་སོ་ནམ་དང་ཚོང་འདུས་ཀྱི་ཚད་གཞི་བརྒྱུད་ཨང་རྩིས་སློབ་ཁྲིད་ལས་སླ་རུ་བཏང་།',
                'desc' => '<p>Free Creative-Commons classroom workbooks pair crystal-clear diagrams with Dzongkha glossary notes for parents assisting at home.</p>',
            ],
            [
                'cat' => 'World', 'loc' => 'Thimphu', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 41500, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Mountain youth delegation shares carbon-negative water governance lessons abroad',
                'dz' => 'འབྲུག་གི་ན་གཞོན་སྐུ་ཚབ་ཚུ་གིས་ རྒྱལ་སྤྱིའི་གནམ་གཤིས་འདུ་ཚོགས་ནང་ ཉམས་མྱོང་བརྗེ་སོར།',
                'summary' => 'Community watershed trusts showcase glacier buffer zoning alongside Nordic mountain engineers.',
                'dz_sum' => 'འབྲུག་པའི་ན་གཞོན་སྐུ་ཚབ་ཀྱིས་ ཆུ་འབྱུང་སྲུང་སྐྱོབ་དང་ གངས་རིའི་ཁོར་ཡུག་ཉམས་མྱོང་སྤེལ་ནུག།',
                'desc' => '<p>Delegates highlighted how traditional village forest firelines reduce black carbon soot on high Himalayan snowpacks.</p>',
            ],
            [
                'cat' => 'World News', 'loc' => 'Paro', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 30200, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Regional heritage railways & clean cross-border shuttles study Himalayan links',
                'dz' => 'ཧི་མ་ལ་ཡའི་ཁུལ་དུ་གཙང་སྦྲ་མེ་འཁོར་དང་སྐྱེལ་འདྲེན་འབྲེལ་ལམ་ཞིབ་འཇུག།',
                'summary' => 'Engineers review zero-emission freight spurs linking border dry ports with hydro power grids.',
                'dz_sum' => 'ས་མཚམས་ཚོང་འདུས་དང་ཆུ་ཤུགས་གློག་རིགས་འབྲེལ་བའི་གཙང་སྦྲ་སྐྱེལ་འདྲེན་ལམ་ལུགས་གྲོས་བསྡུར།',
                'desc' => '<p>Joint feasibility workshops examined quiet electric mountain rail technology designed around steep gradient topography.</p>',
            ],

            // NEWS IN ENGLISH (Pure English Desk — Bhutan Sports, Heritage & Civic Briefs)
            [
                'cat' => 'News in English', 'loc' => 'Thimphu', 'date' => '2026-12-05', 'breaking' => 0, 'views' => 68400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'National Archery Tournament enters semi-finals at Changlimithang Range',
                'dz' => 'National Archery Tournament enters semi-finals at Changlimithang Range',
                'summary' => 'Traditional bamboo and compound squads from twenty districts compete under bright winter skies in Thimphu.',
                'dz_sum' => 'Traditional bamboo and compound squads from twenty districts compete under bright winter skies in Thimphu.',
                'desc' => '<p>Spectators lined the southern gallery at Changlimithang this morning as twenty district teams opened the National Archery Championship knockout rounds.</p><p>Organisers introduced youth coaching clinics alongside traditional daatse choreography and live scorecard displays across the capital.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'News in English', 'loc' => 'Thimphu', 'date' => '2026-12-05', 'breaking' => 0, 'views' => 54900, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Bhutan Football Federation expands regional academy turf pitches to six east-west hubs',
                'dz' => 'Bhutan Football Federation expands regional academy turf pitches to six east-west hubs',
                'summary' => 'Under-16 boys and girls squads gain year-round floodlit training grounds in Mongar, Gelephu, Punakha and Paro.',
                'dz_sum' => 'Under-16 boys and girls squads gain year-round floodlit training grounds in Mongar, Gelephu, Punakha and Paro.',
                'desc' => '<p>Youth football pathways received a major boost as six regional floodlit pitches opened for winter academy trials.</p><p>Coaches reported record turnout among schoolgirls participating in weekend five-a-side community leagues.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'News in English', 'loc' => 'Paro', 'date' => '2026-12-04', 'breaking' => 0, 'views' => 48200, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Winter trail running & cycling festival opens registrations across Paro and Punakha valleys',
                'dz' => 'Winter trail running & cycling festival opens registrations across Paro and Punakha valleys',
                'summary' => 'Community homestays host domestic runners and international visitors on sustainable high-altitude pine routes.',
                'dz_sum' => 'Community homestays host domestic runners and international visitors on sustainable high-altitude pine routes.',
                'desc' => '<p>More than four hundred runners and gravel cyclists are expected at next month’s valley endurance festival linking pine ridges with organic farm kitchens.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'News in English', 'loc' => 'Gelephu', 'date' => '2026-12-03', 'breaking' => 0, 'views' => 42100, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Gelephu Mindfulness City innovation hub welcomes twenty young agri-tech founders',
                'dz' => 'Gelephu Mindfulness City innovation hub welcomes twenty young agri-tech founders',
                'summary' => 'Seed mentorship pairs solar cold-storage startups with southern orchard cooperatives.',
                'dz_sum' => 'Seed mentorship pairs solar cold-storage startups with southern orchard cooperatives.',
                'desc' => '<p>Young Bhutanese engineers demonstrated IoT citrus moisture sensors and clean hydro-dried spice packaging at the inaugural Gelephu winter cohort showcase.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'News in English', 'loc' => 'Thimphu', 'date' => '2026-12-02', 'breaking' => 0, 'views' => 37900, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Community library volunteers digitise rare folk songs and oral histories across eastern gewogs',
                'dz' => 'Community library volunteers digitise rare folk songs and oral histories across eastern gewogs',
                'summary' => 'Bilingual audio archives preserve centuries-old Loom songs and Tsangmo verses for school listeners.',
                'dz_sum' => 'Bilingual audio archives preserve centuries-old Loom songs and Tsangmo verses for school listeners.',
                'desc' => '<p>Teams of college volunteers travelled with portable recorders to preserve village proverbs and seasonal songs with free access for schools.</p>',
                'reviewed' => true,
            ],

            // ENTERTAINMENT (Bhutanese Film, Music & Arts — 4 stories)
            [
                'cat' => 'Entertainment', 'loc' => 'Thimphu', 'date' => '2026-12-05', 'breaking' => 0, 'views' => 43200, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Thimphu winter acoustic stage brings dranyen folk ensembles and indie songwriters together',
                'dz' => 'ཐིམ་ཕུ་དགུན་དུས་སྙན་ཆའི་ལས་རིམ་ནང་ སྒྲ་སྙན་དང་དེང་རབས་གླུ་གཞས་མཉམ་སྦྱོར།',
                'summary' => 'Weekend performances at Clock Tower Square celebrate original Dzongkha lyrics and acoustic instruments.',
                'dz_sum' => 'གཟའ་མཇུག་ལུ་ ཆུ་འཁོར་གླིང་ག་ནང་ རྫོང་ཁའི་གླུ་གཞས་དང་ སྲོལ་རྒྱུན་སྙན་ཆའི་ལས་རིམ་འགོ་འདྲེན་འཐབ་ནུག།',
                'desc' => '<p>Young Bhutanese musicians shared Clock Tower Square with elder dranyen maestros for a warm winter acoustic showcase celebrating original Dzongkha songwriting.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Entertainment', 'loc' => 'Paro', 'date' => '2026-12-03', 'breaking' => 0, 'views' => 36800, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Independent Bhutanese cinema showcase tours valley town halls with restored festival reels',
                'dz' => 'འབྲུག་གི་རང་སྐྱོང་གློག་བརྙན་ལས་རིམ་ ལུང་གཤོང་ཁྲོམ་ཚོགས་ཚུ་ནང་བསྐོར་སྐྱོད།',
                'summary' => 'Filmmakers host audience Q&As after outdoor winter screenings across Paro, Punakha and Bumthang.',
                'dz_sum' => 'སྤ་རོ་དང་སྤུ་ན་ཁ་ བུམ་ཐང་ཚུ་ནང་ གློག་བརྙན་བཟོ་མི་ཚུ་གིས་ ལྟདམོ་བལྟ་མི་དང་གཅིག་ཁར་ དྲི་ལན་ལས་རིམ་ཚོགས་ནུག།',
                'desc' => '<p>Family-friendly community cinema nights brought restored heritage documentaries and contemporary short dramas directly to district assembly halls.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Entertainment', 'loc' => 'Punakha', 'date' => '2026-12-01', 'breaking' => 0, 'views' => 31400, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Traditional flute & Yangchen carvers train youth musicians ahead of spring arts gatherings',
                'dz' => 'དཔྱིད་དུས་རྩོམ་རིག་འདུ་ཚོགས་ཀྱི་ཧེ་མ་ གླིང་བུ་དང་ཡང་ཆེན་བཟོ་རིག་སྦྱོང་བརྡར།',
                'summary' => 'Community workshops keep hand-carved bamboo flutes and hammered dulcimers humming in rural clubs.',
                'dz_sum' => 'གྲོང་གསེབ་ན་གཞོན་སློབ་སྡེ་ཚུ་ནང་ ལག་བཟོའི་གླིང་བུ་དང་ཡང་ཆེན་དཀྲོལ་ལེན་གྱི་སྦྱོང་བརྡར་གནང་ནུག།',
                'desc' => '<p>Experienced instrument makers partnered with local school clubs to pass down bamboo tuning methods and melodies cherished across western Bhutan.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Entertainment', 'loc' => 'Bumthang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 28900, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Storytelling theatre troupe stages multilingual folk tales across Bumthang schools',
                'dz' => 'བུམ་ཐང་སློབ་གྲྭ་ཁག་ནང་ སྲོལ་རྒྱུན་སྒྲུང་གཏམ་འཁྲབ་སྟོན་ལས་རིམ།',
                'summary' => 'Travelling actors blend shadow puppetry with humour to bring classic Himalayan proverbs alive.',
                'dz_sum' => 'སྒྲིབ་གཟུགས་འཁྲབ་སྟོན་ཐོག་ལས་ བུམ་ཐང་གི་སློབ་ཕྲུག་ཚུ་ལུ་ དམངས་ཁྲོད་གཏམ་རྒྱུད་སྟོན་གནང་ནུག།',
                'desc' => '<p>Students packed school courtyards as an eight-member travelling theatre ensemble staged lively bilingual performances rooted in Bhutanese folk tales.</p>',
                'reviewed' => true,
            ],

            // ADVERTISING & PUBLIC NOTICES (4 published dispatches)
            [
                'cat' => 'Advertising', 'loc' => 'Paro', 'date' => '2026-12-05', 'breaking' => 0, 'views' => 39400, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Drukair announces expanded winter regional schedule and resident concession fares',
                'dz' => 'འབྲུག་མཁའ་འགྲུལ་ལས་འཛིན་གྱིས་ དགུན་དུས་གནམ་གྲུ་འགྲུལ་སྐྱོད་དང་ གླ་ཆ་ཕབ་ཆག་གསལ་བསྒྲགས།',
                'summary' => 'Early booking notice for Paro, Gelephu, Yonphula and regional winter routes effective December 2026.',
                'dz_sum' => 'སྤྱི་ལོ་ ༢༠༢༦ སྤྱི་ཟླ་ ༡༢ པ་ལས་ སྤ་རོ་དང་དགེ་ལེགས་ཕུག་ ཡོན་ཕུ་ལ་ཚུ་ནང་ དགུན་དུས་གནམ་གྲུ་འགྲུལ་སྐྱོད་གསལ་བསྒྲགས།',
                'desc' => '<p>Drukair Royal Bhutan Airlines published its winter travel advisory and domestic flight timetable connecting Paro, Gelephu, Bumthang and Yonphula airports with special early booking options.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Advertising', 'loc' => 'Thimphu', 'date' => '2026-12-04', 'breaking' => 0, 'views' => 34800, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Bank of Bhutan opens youth enterprise & highland farming credit window across twenty districts',
                'dz' => 'འབྲུག་གི་དངུལ་ཁང་གིས་ རྫོང་ཁག་ཉི་ཤུ་ནང་ ན་གཞོན་ཚོང་ལཱ་དང་སོ་ནམ་བུ་ལོན་གསལ་བསྒྲགས།',
                'summary' => 'Concession financing applications now open at all district branches for solar cold stores and village artisans.',
                'dz_sum' => 'རྫོང་ཁག་ག་རའི་དངུལ་ཁང་ཡན་ལག་ཚུ་ནང་ ན་གཞོན་ཚོང་ལཱ་དང་སོ་ནམ་མཉམ་འབྲེལ་བུ་ལོན་གྱི་ ཞུ་ཡིག་ཕུལ་ཚུགས།',
                'desc' => '<p>National financial institutions launched simplified seasonal loan counters enabling gewog agricultural cooperatives and rural makers to apply directly inside district branches.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Advertising', 'loc' => 'Thimphu', 'date' => '2026-12-02', 'breaking' => 0, 'views' => 29600, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Department of Trade invites organic valley cooperatives to Winter Farmers Craft Expo in Thimphu',
                'dz' => 'ཚོང་འབྲེལ་ལས་ཁུངས་ཀྱིས་ ཐིམ་ཕུ་དགུན་དུས་སོ་ནམ་དང་ལག་བཟོའི་འགྲེམས་སྟོན་གསལ་བསྒྲགས།',
                'summary' => 'Stall registrations open free of charge for certified gewog producers, weavers and honey cooperatives.',
                'dz_sum' => 'རྒེད་འོག་སོ་ནམ་ཚོགས་པ་དང་ཐགས་རིགས་བཟོ་མི་ཚུ་གི་དོན་ལས་ ཐིམ་ཕུ་འགྲེམས་སྟོན་ཚོང་ཁང་ཐོ་བཀོད་འགོ་བཙུགས།',
                'desc' => '<p>Producers from eastern and central districts can reserve exhibition stalls ahead of next month’s Centenary Farmers Plaza winter harvest showcase.</p>',
                'reviewed' => true,
            ],
            [
                'cat' => 'Advertising', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 0, 'views' => 25100, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Advertise in Druk Gi Khabar print, landscape digital banners & bilingual e-Paper supplements',
                'dz' => 'འབྲུག་གི་གནས་ཚུལ་ པར་སྐྲུན་དང་གློག་རིག་ཚགས་པར་ནང་ ཚོང་བསྒྲགས་འཇོག་ནིའི་གསལ་བསྒྲགས།',
                'summary' => 'Reach readers across all twenty dzongkhags and abroad with verified bilingual print & digital sponsorship packages.',
                'dz_sum' => 'འབྲུག་རྒྱལ་ཁབ་དང་ཕྱི་རྒྱལ་ཀློག་པ་པོ་ཚུ་ལུ་ སྐད་གཉིས་གསར་ཤོག་དང་གློག་རིག་ཐོག་ལས་ ཚོང་བསྒྲགས་ཞབས་ཏོག།',
                'desc' => '<p>Businesses, ministries and community events can publish bilingual public notices, tenders and featured landscape banners directly via Druk Gi Khabar’s Thimphu desk.</p>',
                'reviewed' => true,
            ],
        ];

        $catAliasMap = [
            'National' => 'National News',
            'World'    => 'World News',
        ];

        $firstInsertedNewsId = null;
        foreach ($stories as $s) {
            $catKey = $catAliasMap[$s['cat']] ?? $s['cat'];
            $subId = $subIds[$catKey] ?? reset($subIds);
            $enrichedDesc = $s['desc'];
            $hasEn = trim(strip_tags((string) $enrichedDesc)) !== '';
            if ($hasEn && substr_count(strip_tags($enrichedDesc), ' ') < 110) {
                $enrichedDesc .= '<h3>On-the-Ground Context in ' . e($s['loc']) . '</h3>'
                    . '<p>Correspondents from Druk Gi Khabar’s ' . e($s['loc']) . ' desk spoke with local families, gewog coordinators and subject specialists tracking how this initiative unfolds across daily routines and seasonal priorities in ' . e($catKey) . '.</p>'
                    . '<blockquote>“Lasting progress works best when every household can read, question and shape decisions in both Dzongkha and English.” — Regional Desk Briefing, ' . e($s['loc']) . '</blockquote>'
                    . '<ul>'
                    . '<li><strong>Focus Desk:</strong> ' . e($catKey) . ' coverage led by ' . e($s['loc']) . ' correspondent teams.</li>'
                    . '<li><strong>Bilingual Access:</strong> Published primarily in authentic Dzongkha with reviewed English edition.</li>'
                    . '<li><strong>Community Follow-Up:</strong> Readers can submit verified local updates directly via the Thimphu &amp; regional tip desk.</li>'
                    . '</ul>';
            }

            $dzDesc = ! empty($s['dz_desc'])
                ? $s['dz_desc']
                : ($catKey === 'News in English'
                    ? $enrichedDesc
                    : '<p>' . e($s['dz_sum']) . '</p><p>འབྲུག་གི་གནས་ཚུལ་གསར་ཁང་གི་ ས་གནས་གསར་འགོད་པ་ཚུ་གིས་ ས་གནས་མི་སེར་དང་ འབྲེལ་ཡོད་འགོ་དཔོན་ཚུ་དང་གཅིག་ཁར་ གནས་ཚུལ་དེའི་སྐོར་ལས་ ཞིབ་འཇུག་འབད་དེ་ སྤེལ་ཡོདཔ་ཨིན་པས།</p>');

            $payload = [
                'subcategory_id' => $subId,
                'title' => $s['title'],
                'dzongkha_title' => $s['dz'],
                'dzongkha_summary' => $s['dz_sum'],
                'dzongkha_description' => $dzDesc,
                'translation_reviewed' => ! empty($s['reviewed']) ? 1 : ($hasEn ? 1 : 0),
                'summary' => $s['summary'],
                'description' => $hasEn ? $enrichedDesc : $dzDesc,
                'status' => 1,
                'breaking_news' => $s['breaking'],
                'date' => $s['date'],
                'location' => $s['loc'],
                'tags' => 'Bhutan,' . $s['cat'] . ',' . $s['loc'],
                'speciality_id' => $specialityId,
                'reporter_id' => $reporterIds[$s['rep']] ?? $reporterIds[0],
                'user_id' => 1,
                'image' => json_encode([$s['img']]),
                'viewers' => $s['views'],
                'meta_keyword' => 'Druk Gi Khabar, Gyalchi Sarshog, Bhutan, ' . $s['cat'] . ', ' . $s['loc'],
                'meta_description' => $s['summary'] ?: $s['dz_sum'],
            ];

            $existing = News::where('title', $s['title'])->orWhere('dzongkha_title', $s['dz'])->first();
            if ($existing) {
                $existing->update($payload);
                if (! $firstInsertedNewsId) {
                    $firstInsertedNewsId = $existing->id;
                }
            } else {
                $created = News::create($payload);
                if (! $firstInsertedNewsId) {
                    $firstInsertedNewsId = $created->id;
                }
            }
        }

        // 6. Eight Bhutanese Blogs / Essays (Proofread Dzongkha Primary + Reviewed English)
        $blogCat = Blogcategory::first() ?? Blogcategory::create(['name' => 'Essays', 'user_id' => 1]);
        $blogSub = Blogsubcategory::first() ?? Blogsubcategory::create(['category_id' => $blogCat->id, 'name' => 'Reflections', 'user_id' => 1]);

        $blogsData = [
            ['Learning to listen: notes from a festival morning', 'ཚེས་བཅུའི་ཞོགས་པའི་གསུང་གླེང་དང་ མནོ་བསམ་གྱི་ཉམས་མྱོང་།', 'Reflections from the stone courtyard at Tashichho Dzong before dawn drums.', 'བཀྲ་ཤིས་ཆོས་རྫོང་གི་རྡོ་གཅལ་ཐོག་ རྔ་བརྡུང་མ་ཚུགས་གོང་གི་ ཞོགས་པའི་ཚོར་སྣང་།', 'public/uploads/images/bhutan/mask-dance.webp', '2026-11-30', 1],
            ['What the terraces teach us about patience', 'ཞིང་ཁའི་རིམ་པ་ལས་ཐོབ་པའི་ བཟོད་སྲན་གྱི་སློབ་སྦྱོང་།', 'Seasonal observations across Punakha’s golden red-rice valleys.', 'སྤུ་ན་ཁའི་འབྲས་དམར་ཞིང་ཁ་ཚུ་ནང་ དུས་ཚིགས་དང་བསྟུན་པའི་མཐོང་སྣང་།', 'public/uploads/images/bhutan/rice-terraces.webp', '2026-11-29', 2],
            ['A walk through Thimphu after dark', 'ཕྱི་རུ་སྲོད་ཀྱི་ཐིམ་ཕུ་ཁྲོམ་གཞུང་གི་འགྲོ་འགྲུལ།', 'Lanterns, bakery windows and quiet conversations along Norzin Lam.', 'ནོར་འཛིན་ལམ་གྱི་སྒྲོན་མེ་དང་ ཞི་བདེའི་གསུང་གླེང་།', 'public/uploads/images/bhutan/thimphu-dusk.webp', '2026-11-28', 0],
            ['Letters from a winter teahouse in Bumthang', 'བུམ་ཐང་གི་དགུན་དུས་ཇ་ཁང་ལས་བཏང་བའི་ཡི་གེ།', 'Buckets of hot butter tea, woven wool blankets and travellers’ stories.', 'དྲོད་ཁོལ་ཅན་གྱི་སུ་ཇ་དང་ སྣམ་བུ་བཏགས་མི་ འགྲུལ་པའི་ལོ་རྒྱུས།', 'public/uploads/images/bhutan/hero-dzong.webp', '2026-11-26', 3],
            ['Keeping woodblock typography alive in classrooms', 'སློབ་ཁང་ནང་ དབུ་ཅན་ཤིང་པར་ཡིག་གཟུགས་སྲུང་སྐྱོབ།', 'How young artists sketch Uchen letterforms alongside elders.', 'ན་གཞོན་སྒྱུ་རྩལ་བ་ཚུ་གིས་ རྒན་རབས་ཚུ་དང་མཉམ་དུ་ དབུ་ཅན་ཡིག་གཟུགས་འབྲི་སྦྱོང་།', 'public/uploads/images/bhutan/mask-dance.webp', '2026-11-24', 1],
            ['River songs from Wang Chhu to Pho Chhu', 'ཝང་ཆུ་ལས་ཕོ་ཆུ་ཚུན་གྱི་ གཙང་ཆུའི་གླུ་དབྱངས།', 'Tracing wooden footbridges linking farming villages.', 'སོ་ནམ་གཡུས་ཚན་ཚུ་མཐུད་མི་ ཤིང་ཟམ་ཚུ་གི་ལོ་རྒྱུས།', 'public/uploads/images/bhutan/rice-terraces.webp', '2026-11-22', 4],
            ['Morning incense across Norzin Lam timber roofs', 'ནོར་འཛིན་ལམ་གྱི་ཤིང་ཁྱིམ་ཐོག་ལས་ ཞོགས་པའི་བསང་དུད།', 'Notes on craftsmanship, quiet bells and civic hospitality at sunrise.', 'ཉིན་མོ་ཐོག་མར་ཤར་བའི་སྐབས་ བཟོ་རིག་དང་མགྲོན་སྐྱོང་གི་གནས་སྟངས།', 'public/uploads/images/bhutan/hero-dzong.webp', '2026-11-21', 0],
            ['Inside a family salt-tea kettle in Haa valley', 'ཧཱ་ལུང་གཤོང་ནང་ ཁྱིམ་ཚང་གཅིག་གི་སུ་ཇ་སྣོད་ཀྱི་གཏམ་རྒྱུད།', 'Winter recipes passed across three generations of highland herders.', 'དགུན་དུས་ཀྱི་ཟས་བཅའ་ཚུ་ གཡུས་མཐའི་གཡག་རྫི་ མི་རབས་གསུམ་གྱི་བར་ན་ བརྒྱུད་འཛིན་འབད་ཡོདཔ་ཨིན།', 'public/uploads/images/bhutan/thimphu-dusk.webp', '2026-11-20', 5],
        ];
        foreach ($blogsData as [$bTitle, $bDzTitle, $bSum, $bDzSum, $bImg, $bDate, $repIdx]) {
            $bDzDesc = '<p>' . $bDzSum . '</p><p>འབྲུག་གི་ལུང་གཤོང་ག་རའི་ནང་ རྒན་ཤོས་དང་སློབ་དཔོན་ སོ་ནམ་པ་ དེ་ལས་ན་གཞོན་གསར་བཏོད་པ་ཚུ་གི་ ཉམས་མྱོང་དང་སྐད་ཆ་ཚུ་ དྲང་བདེན་ཐོག་ལས་ཉན་ཏེ་བཀོདཔ་ད་ མི་སྡེའི་ལོ་རྒྱུས་དེ་ དུས་རྟག་ཏུ་གནས་ཚུགསཔ་ཨིན་པས།</p>';
            $bEnDesc = '<p>' . $bSum . '</p><p>Across every valley in Bhutan, community storytelling endures when we slow down long enough to hear elders, teachers, farmers and young creators speak in their own rhythm.</p>';
            $isUnreviewedEssay = ($bTitle === 'Inside a family salt-tea kettle in Haa valley');
            $bExisting = Blog::where('title', $bTitle)->first();
            $bPayload = [
                'blogsubcategory_id' => $blogSub->id,
                'title' => $bTitle,
                'dzongkha_title' => $bDzTitle,
                'summary' => $bSum,
                'dzongkha_summary' => $bDzSum,
                'dzongkha_description' => $bDzDesc,
                'translation_reviewed' => $isUnreviewedEssay ? 0 : 1,
                'description' => $isUnreviewedEssay ? $bDzDesc : $bEnDesc,
                'status' => 1,
                'date' => $bDate,
                'tags' => 'Bhutan,Blog,Culture',
                'image' => json_encode([$bImg]),
                'user_id' => $reporterIds[$repIdx] ?? 1,
            ];
            if ($bExisting) {
                $bExisting->update($bPayload);
            } else {
                Blog::create($bPayload);
            }
        }

        // 7. Eight Bhutanese Photo Essays & Six Video Stories
        $photoData = [
            ['Thimphu at dawn above Tashichho Dzong', 'Morning mist rising behind Tashichho Dzong walls.', 'public/uploads/images/bhutan/hero-dzong.webp'],
            ['Sacred festival mask dance in Paro courtyard', 'Traditional Cham regalia during Thimphu and Paro Tshechu.', 'public/uploads/images/bhutan/mask-dance.webp'],
            ['Golden autumn rice terraces in Punakha', 'Terraced red-rice paddies along the river valley.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Thimphu evening plaza lights at dusk', 'Evening craft shops across the capital pedestrian square.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
            ['Morning prayers along Norzin Lam corridor', 'Quiet dawn footsteps outside city shrines.', 'public/uploads/images/bhutan/hero-dzong.webp'],
            ['Copper horn musicians opening Tshechu morning', 'Traditional monastic wind orchestra in ceremonial dress.', 'public/uploads/images/bhutan/mask-dance.webp'],
            ['Farmers stacking golden straw bundles in Punakha', 'Reciprocal labour harvest tradition in western Bhutan.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Market stalls welcoming families after sunset', 'Local produce and handwoven scarves at Centenary plaza.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
        ];
        foreach ($photoData as [$pTitle, $pDesc, $pImg]) {
            if (! Photogallery::where('title', $pTitle)->exists()) {
                Photogallery::create([
                    'title' => $pTitle,
                    'description' => $pDesc,
                    'image' => $pImg,
                    'status' => 1,
                    'user_id' => 1,
                    'viewers' => 180,
                ]);
            }
        }

        $videoData = [
            ['Thimphu at dusk: a city in transition', 'Evening walk across Norzin Lam and Centenary Farmers Market in Thimphu.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
            ['A week with the harvest in Punakha', 'Golden terraced slopes overlooking Pho Chhu and Mo Chhu valleys.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Dawn over Tashichho Dzong & Sacred Cham', 'Morning drums and sacred festival dances in Bhutan.', 'public/uploads/images/bhutan/hero-dzong.webp'],
            ['Traditional mask carvers of Paro valley', 'Inside a hereditary workshop crafting festival regalia.', 'public/uploads/images/bhutan/mask-dance.webp'],
            ['Eastern mandarin orchards at dawn harvest', 'Solar cold-store cooperatives across Trashigang hills.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Winter parliament session highlights in Thimphu', 'Recap of rural connectivity and youth enterprise debates.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
            ['Khoma weavers sketching Kishuthara brocade motifs', 'Behind the looms with master artisans in Lhuntse valley.', 'public/uploads/images/bhutan/mask-dance.webp'],
            ['Stargazing with rural astronomy clubs in Haa', 'Frost-clear Himalayan winter sky workshops for students.', 'public/uploads/images/bhutan/hero-dzong.webp'],
        ];
        foreach ($videoData as [$vTitle, $vDesc, $vImg]) {
            if (! Videogallery::where('title', $vTitle)->exists()) {
                Videogallery::create([
                    'title' => $vTitle,
                    'description' => $vDesc,
                    'video_source' => 'Druk Live',
                    'video' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                    'image' => $vImg,
                    'status' => 1,
                    'user_id' => 1,
                ]);
            }
        }

        // 8. Six Upcoming Bhutan Events (clean up legacy shorter National Day duplicate if present)
        BhutanEvent::where('title', 'National Day')->delete();
        $eventsSeed = [
            ['Thimphu Tshechu', 'ཐིམ་ཕུག་ཚེས་བཅུ།', '04', 'DEC', '2026', 'Tashichho Dzong', 'Three days of sacred dance, music and community gathering.', 'Festival', 1],
            ['Punakha Drubchen & Serda', 'སྤུ་ན་ཁ་སྒྲུབ་ཆེན།', '11', 'DEC', '2026', 'Punakha Dzong', 'Dramatic pageant commemorating Bhutan’s historic unification.', 'Heritage', 2],
            ['National Day of Bhutan', 'རྒྱལ་ཡོངས་དུས་ཆེན།', '17', 'DEC', '2026', 'Changlimithang, Thimphu', 'A national commemoration marked across all twenty dzongkhags.', 'National', 3],
            ['Black-Necked Crane Celebration', 'ཁྲུང་ཁྲུང་དུས་ཆེན།', '28', 'DEC', '2026', 'Phobjikha Valley', 'Youth crane dances celebrating winter conservation in Gangtey.', 'Nature', 4],
            ['Bhutan Innovation Week', 'གསར་གཏོད་བདུན་ཕྲག།', '12', 'JAN', '2027', 'Thimphu Tech Park', 'Students, makers and entrepreneurs share ideas for everyday life.', 'Tech & Youth', 5],
            ['Paro Royal Heritage Market', 'སྤ་རོ་ཚོང་འདུས།', '24', 'JAN', '2027', 'Paro Town Square', 'Handloom weavers, organic teas and winter highland crafts.', 'Craft', 6],
        ];
        foreach ($eventsSeed as $idx => [$eTitle, $eDz, $eDay, $eMon, $eYr, $eLoc, $eDesc, $eCat, $ord]) {
            if (! BhutanEvent::where('title', $eTitle)->exists()) {
                BhutanEvent::create([
                    'title' => $eTitle,
                    'dzongkha_title' => $eDz,
                    'day_label' => $eDay,
                    'month_label' => $eMon,
                    'year_label' => $eYr,
                    'location' => $eLoc,
                    'description' => $eDesc,
                    'category' => $eCat,
                    'is_featured' => true,
                    'status' => true,
                    'sort_order' => $ord,
                ]);
            }
        }

        // 9. Active Reader Poll (Proper Dzongkha Question)
        $existingPoll = Poll::first();
        if (! $existingPoll) {
            $poll = Poll::create([
                'kicker' => 'READER POLL',
                'question' => 'What should our weekend guide explore next?',
                'dzongkha_question' => 'གཟའ་མཇུག་ལམ་སྟོན་ནང་ ག་ཅི་འབྲི་དགོཔ་སྨོ།',
                'is_active' => true,
            ]);
            PollOption::insert([
                ['poll_id' => $poll->id, 'label' => 'Valley walks & heritage trails', 'votes_count' => 185, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Local food & family kitchens', 'votes_count' => 142, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Arts, books & young makers', 'votes_count' => 96, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        } else {
            $existingPoll->update(['dzongkha_question' => 'གཟའ་མཇུག་ལམ་སྟོན་ནང་ ག་ཅི་འབྲི་དགོཔ་སྨོ།']);
        }

        // 10. Five Real Valid Downloadable PDF e-Paper Editions (Including Gyalchi Sarshog Issue 47)
        $epaperDir = base_path('public/uploads/epapers');
        File::ensureDirectoryExists($epaperDir);

        $epaperSeed = [
            ['6 December 2026 — Gyalchi Sarshog Issue 47', '2026-12-06', 'TODAY', 8, 'His Majesty presides over Gelephu Royal Bhutan Club groundbreaking, Seventh Pay Commission Pay Revision Bill 2026, National Council Jabmi Amendment Bill, and Kuenselphodrang Gonpo Stongtshog.', 'public/uploads/images/bhutan/hero-dzong.webp', 648, 'gyalchi-sarshog-2026-12-06.pdf'],
            ['30 November 2026 Edition', '2026-11-30', 'TODAY', 16, 'Parliament winter sitting preview, Thimphu Tshechu guide, and district agricultural supplement.', 'public/uploads/images/bhutan/hero-dzong.webp', 412, 'druk-gi-khabar-2026-11-30.pdf'],
            ['29 November 2026 Edition', '2026-11-29', 'ARCHIVE', 12, 'Punakha harvest photo essay, weekend heritage walks, and evening market spotlight.', 'public/uploads/images/bhutan/rice-terraces.webp', 289, 'druk-gi-khabar-2026-11-29.pdf'],
            ['28 November 2026 Edition', '2026-11-28', 'ARCHIVE', 12, 'Sacred Cham festival traditions, Phobjikha crane census, and bilingual education report.', 'public/uploads/images/bhutan/mask-dance.webp', 231, 'druk-gi-khabar-2026-11-28.pdf'],
            ['27 November 2026 Edition', '2026-11-27', 'ARCHIVE', 14, 'National archery finals, clean hydropower corridors, and Bumthang dairy co-op profile.', 'public/uploads/images/bhutan/thimphu-dusk.webp', 198, 'druk-gi-khabar-2026-11-27.pdf'],
        ];

        foreach ($epaperSeed as $idx => [$epTitle, $epDate, $epLabel, $epPages, $epSum, $epCover, $epReads, $epFile]) {
            $relPdf = 'public/uploads/epapers/' . $epFile;
            $absPdf = base_path($relPdf);
            if (! file_exists($absPdf)) {
                file_put_contents($absPdf, $this->buildMinimalPdf($epTitle, $epDate, $epPages, $epSum));
            }

            $existingEp = Epaper::where('title', $epTitle)->first();
            if ($existingEp) {
                $existingEp->update([
                    'pdf_path' => $relPdf,
                    'pages_count' => $epPages,
                    'summary' => $epSum,
                ]);
            } else {
                Epaper::create([
                    'title' => $epTitle,
                    'dzongkha_title' => 'འབྲུག་གི་གནས་ཚུལ།',
                    'edition_date' => $epDate,
                    'edition_label' => $epLabel,
                    'pages_count' => $epPages,
                    'language_label' => 'Dzongkha & English',
                    'summary' => $epSum,
                    'pdf_path' => $relPdf,
                    'cover_image' => $epCover,
                    'is_featured' => $idx === 0,
                    'status' => true,
                    'downloads_count' => $epReads,
                ]);
            }
        }

        // 11. Sample Citizen Tip, Comment w/ Editor Reply & Audit Entry
        if (NewsTip::count() === 0) {
            NewsTip::create([
                'sender_name' => 'Pema Dorji',
                'location' => 'Paro',
                'contact_info' => 'pema@example.bt',
                'tip_content' => 'Local youth weaving cooperative in Paro is hosting an open loom exhibition this Saturday morning at 10 AM.',
                'status' => 'new',
            ]);
        }

        News::where('date', '<', '2026-01-01')->update(['breaking_news' => 0]);

        if (\App\Models\NewsroomAuditLog::count() === 0) {
            NewsroomAuditLog::create([
                'user_id' => 1,
                'user_name' => 'Super Admin',
                'role_name' => 'Super Admin',
                'action' => 'newsroom.initialized',
                'target_type' => 'System',
                'target_id' => 'druk-gi-khabar',
                'details' => 'Druk Gi Khabar full 8-desk Bhutan newspaper & bilingual edition initialized.',
                'ip_address' => '127.0.0.1',
            ]);
        }

        // Sync accurate post_counter & clean missing legacy icons per category
        foreach (Newscategory::all() as $categoryItem) {
            $catSubIds = Newssubcategory::where('category_id', $categoryItem->id)->pluck('id');
            $count = $catSubIds->isNotEmpty()
                ? News::whereIn('subcategory_id', $catSubIds)->where('status', 1)->count()
                : 0;
            $updates = ['post_counter' => $count];
            if (empty($categoryItem->image) || ! file_exists(base_path($categoryItem->image))) {
                $updates['image'] = 'public/uploads/images/bhutan/hero-dzong.webp';
            }
            $categoryItem->update($updates);
        }

        if (Advertisement::where('ad_type', 'landscape')->count() === 0) {
            $landscapeSeed = [
                [
                    'title' => 'Drukair Royal Bhutan Airlines — Winter Flights',
                    'dzongkha_title' => 'འབྲུག་མཁའ་འགྲུལ་ལས་འཛིན། • དགུན་དུས་གནམ་གྲུ་འགྲུལ་སྐྱོད།',
                    'landscape_image' => 'public/uploads/images/bhutan/hero-dzong.webp',
                    'target_url' => '#archive',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Bank of Bhutan — Serving All 20 Dzongkhags',
                    'dzongkha_title' => 'འབྲུག་གི་དངུལ་ཁང་། • རྫོང་ཁག་ཉི་ཤུའི་ཞབས་ཏོག།',
                    'landscape_image' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                    'target_url' => '#epaper',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Bhutan Organic Highland Cooperatives — Harvest Market',
                    'dzongkha_title' => 'འབྲུག་གི་སོ་ནམ་མཉམ་འབྲེལ་ཚོང་འདུས།',
                    'landscape_image' => 'public/uploads/images/bhutan/rice-terraces.webp',
                    'target_url' => '#today-news',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Department of Tourism — Believe in Bhutan Festivals',
                    'dzongkha_title' => 'འབྲུག་ལྟ་བཤལ་ལས་ཁུངས། • ལམ་སྲོལ་ཚེས་བཅུ།',
                    'landscape_image' => 'public/uploads/images/bhutan/mask-dance.webp',
                    'target_url' => '#cinema-gallery',
                    'sort_order' => 4,
                ],
            ];
            foreach ($landscapeSeed as $adSeed) {
                Advertisement::create([
                    'ad_type' => 'landscape',
                    'title' => $adSeed['title'],
                    'dzongkha_title' => $adSeed['dzongkha_title'],
                    'landscape_image' => $adSeed['landscape_image'],
                    'target_url' => $adSeed['target_url'],
                    'sort_order' => $adSeed['sort_order'],
                    'status' => 1,
                ]);
            }
        }

        if ($firstInsertedNewsId && ! Newscomment::where('name', 'Sonam • Thimphu')->exists()) {
            Newscomment::create([
                'news_id' => $firstInsertedNewsId,
                'name' => 'Sonam • Thimphu',
                'email' => 'sonam@example.bt',
                'comment' => 'The morning programme was calm and easy to follow. Clear signs and kind volunteers made a real difference.',
                'status' => 1,
                'editor_reply' => 'Thank you, Sonam. We have included an extended festival accessibility map in today’s print & e-Paper edition.',
                'replied_by' => 'Dorji Wangchuk • Editor-in-Chief',
            ]);
        }
    }

    private function buildMinimalPdf(string $title, string $date, int $pages, string $summary): string
    {
        $clean = function (string $s): string {
            $s = preg_replace('/[^\x20-\x7E]/', '', $s);
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
        };
        $line1 = 'DRUK GI KHABAR - ' . $clean($title);
        $line2 = 'Thimphu, Bhutan | Date: ' . $clean($date) . ' | ' . $pages . ' Pages';
        $line3 = 'Summary: ' . $clean(substr($summary, 0, 88));
        $line4 = 'Truth - Culture - Gross National Happiness | https://newpaper.touratbhutan.info';

        $stream = "BT /F1 18 Tf 50 750 Td ({$line1}) Tj 0 -28 Td /F1 11 Tf ({$line2}) Tj 0 -24 Td ({$line3}) Tj 0 -24 Td ({$line4}) Tj ET";
        $len = strlen($stream);

        $objs = [
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n",
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n",
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n",
            "4 0 obj << /Length {$len} >>\nstream\n{$stream}\nendstream\nendobj\n",
            "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objs as $o) {
            $offsets[] = strlen($pdf);
            $pdf .= $o;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objs); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size " . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF\n";
        return $pdf;
    }
}
