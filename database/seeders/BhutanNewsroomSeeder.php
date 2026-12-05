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
            'masthead_dz' => ['འབྲུག་གི་གནས་ཚུལ།', 'masthead'],
            'masthead_en' => ['DRUK GI KHABAR', 'masthead'],
            'tagline_en' => ['Truth • Culture • Gross National Happiness', 'masthead'],
            'tagline_dz' => ['བདེན་པ། ལམ་སྲོལ། དགའ་སྐྱིད།', 'masthead'],
            'masthead_location' => ['THIMPHU • BHUTAN', 'masthead'],
            'edition_volume' => ['Vol. 12 • Issue 214', 'masthead'],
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
            'editor_quote' => ['“Good journalism begins in the village, the classroom and the market — not only in the capital.”', 'editorial'],
            'editor_body' => ['Our promise is simple: clear reporting, respect for culture and space for every reader’s voice across all twenty dzongkhags.', 'editorial'],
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

        // 3. Ensure core 8 Bhutanese newspaper desks exist cleanly
        $categoriesMap = [
            'National' => ['national-news', 'རྒྱལ་ཡོངས།'],
            'Dzongkhag' => ['dzongkhag-news', 'རྫོང་ཁག།'],
            'Culture' => ['culture-news', 'ལམ་སྲོལ།'],
            'Business' => ['business-news', 'ཚོང་འབྲེལ།'],
            'Sports' => ['sports-news', 'རྩེད་རིགས།'],
            'Opinion' => ['opinion-news', 'བསམ་འཆར།'],
            'Education' => ['education-news', 'ཤེས་རིག།'],
            'World' => ['world-news', 'འཛམ་གླིང་།'],
        ];

        // Hide older unused non-Bhutan starter categories from top nav while keeping routes alive
        Newscategory::where('type', 'news')
            ->whereNotIn('name', array_keys($categoriesMap))
            ->update(['menu_publish' => 0]);

        $subIds = [];
        foreach ($categoriesMap as $catName => [$slug, $dzName]) {
            $cat = Newscategory::where('name', $catName)->orWhere('slug', $slug)->first();
            if (! $cat) {
                $cat = Newscategory::create([
                    'name' => $catName,
                    'slug' => $slug,
                    'type' => 'news',
                    'dzongkha_name' => $dzName,
                    'image' => 'public/uploads/images/bhutan/hero-dzong.webp',
                    'post_counter' => 4,
                    'menu_publish' => 1,
                    'user_id' => 1,
                ]);
            } else {
                $cat->dzongkha_name = $dzName;
                $cat->menu_publish = 1;
                $cat->save();
            }

            $sub = Newssubcategory::where('category_id', $cat->id)->first();
            if (! $sub) {
                $sub = Newssubcategory::create([
                    'category_id' => $cat->id,
                    'name' => $catName . ' Desk',
                    'user_id' => 1,
                ]);
            }
            $subIds[$catName] = $sub->id;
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

        // 5. 32 Rich Bilingual Bhutanese Stories Across All 8 Desks
        $stories = [
            // NATIONAL (4)
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 142800, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Parliament begins winter session in Thimphu with focus on livelihoods',
                'dz' => 'རྒྱལ་ཡོངས་ཚོགས་འདུ་དགུན་དུས་འཛོམས་ཚོགས་ཐིམ་ཕུག་ལུ་འགོ་བཙུགས།',
                'summary' => 'Lawmakers review rural broadband connectivity, hydropower revenue, and youth skills funds.',
                'dz_sum' => 'གྲོས་ཚོགས་འཐུས་མི་ཚོས་གྲོང་གསེབ་དྲ་འབྲེལ་དང་ཆུ་ཤུགས་གློག་མེ་ཡོང་འབབ། ན་གཞོན་རིག་རྩལ་གསོག་དངུལ་ལ་གྲོས་བསྡུར་གནང་ཡོད།',
                'desc' => '<p>As the winter sitting opened in Thimphu, members of both houses examined measures connecting every chiwog with resilient fibre corridors while expanding skills fellowships for rural youth enterprises.</p><p>Ministers underscored that public capital allocations remain anchored in Gross National Happiness well-being indicators and district self-reliance.</p>',
            ],
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 128400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Thimphu wakes to a new chapter of calm, culture and change',
                'dz' => 'ཐིམ་ཕུག་གྲོང་སྡེ་ཞི་བདེ་དང་ལམ་སྲོལ་གསར་པའི་ཞོགས་པ།',
                'summary' => 'The capital begins a new week with heritage at its centre and everyday life moving at its own thoughtful pace.',
                'dz_sum' => 'རྒྱལ་ས་ཐིམ་ཕུག་ནང་སྔ་རབས་ཀྱི་ལམ་སྲོལ་དང་གྲོང་ཁྱེར་གྱི་གཞུང་ལམ་འགྱུར་བ་གཉིས་ཆ་མཉམ་པར་འགྲོ་དོ།',
                'desc' => '<p>Mist rises gently over Tashichho Dzong each morning while families gather along newly widened timber walkways, sunlit prayer-wheel pavilions and weekend book markets in central Thimphu.</p><p>City planners credited citizen feedback circles for turning traffic junctions into safe pedestrian courtyards.</p>',
            ],
            [
                'cat' => 'National', 'loc' => 'Thimphu', 'date' => '2026-11-28', 'breaking' => 0, 'views' => 61200, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Clean winter hydropower corridor strengthens eastern grid reliability',
                'dz' => 'དགུན་དུས་ཆུ་ཤུགས་གློག་མེ་དྲ་རྒྱ་ཤར་ཕྱོགས་རྫོང་ཁག་ནང་སྒྲིང་བརྟན།',
                'summary' => 'Substations across Mongar and Trashigang receive automated voltage balancing before freezing nights arrive.',
                'dz_sum' => 'མོང་སྒར་དང་བཀྲ་ཤིས་སྒང་གི་གློག་མེ་སྤེལ་ཁང་ཚོས་དགུན་དུས་འཁྱག་གྲང་སྔོན་གློག་ཤུགས་ལེགས་བཅོས་བྱས།',
                'desc' => '<p>Grid engineers completed winter readiness testing across eastern high-voltage transmission towers this week, ensuring steady heating power for schools, health clinics and cardamom dryers.</p>',
            ],
            [
                'cat' => 'National', 'loc' => 'Trongsa', 'date' => '2026-11-26', 'breaking' => 0, 'views' => 44800, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Youth civic fellowship pairs young graduates with twenty Gewog offices',
                'dz' => 'ན་གཞོན་ཤེས་ཡོན་ཅན་རྒེད་འོག་ཉི་ཤུའི་གཞུང་གཡོག་མཉམ་འབྲེལ།',
                'summary' => 'Engineering and public administration fellows spend six months digitising land and water records alongside gups.',
                'dz_sum' => 'ན་གཞོན་མཐར་ཕྱིན་སློབ་ཕྲུག་ཚོས་ཟླ་བ་དྲུག་རིང་རྒེད་འོག་ནང་ས་ཆ་དང་ཆུ་འབྲེལ་ཡིག་ཚགས་འཕྲུལ་ལས་ཞུས་སོ།',
                'desc' => '<p>More than forty university graduates departed for rural blocks this fortnight to streamline community service counters and teach practical spreadsheet workshops for local cooperatives.</p>',
            ],

            // DZONGKHAG (4)
            [
                'cat' => 'Dzongkhag', 'loc' => 'Punakha', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 78400, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Terraces, seasons and the work of the Punakha harvest',
                'dz' => 'སྤུ་ན་ཁའི་ལྗོངས་སུ་འབྲས་དམར་ཞིང་ལས་ཀྱི་བསྡུ་ལེན།',
                'summary' => 'Farmers read the weather, share reciprocal labour and celebrate abundant red-rice yields along Pho Chhu.',
                'dz_sum' => 'སོ་ནམ་པ་ཚོས་གནམ་གཤིས་ལ་བལྟས་ཏེ་ངལ་རྩོལ་མཉམ་རུབ་ཀྱིས་ཕོ་ཆུ་འགྲམ་གྱི་འབྲས་དམར་ལེགས་པར་བསྡུས།',
                'desc' => '<p>Sunlit terraces descending toward Punakha Dzong echo with traditional harvest songs as farming households complete red-rice threshing and seed sorting for spring planting.</p>',
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Bumthang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 52300, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Harvest lessons and heirloom buckwheat travel from valley to valley',
                'dz' => 'བུམ་ཐང་དང་ཀྲོང་གསར་ནས་ས་བོན་སྲུང་སྐྱོབ་ཀྱི་ཉམས་མྱོང་བརྗེ་ལེན།',
                'summary' => 'Agronomists and elder farmers share highland seed resilience strategies across four central districts.',
                'dz_sum' => 'སོ་ནམ་མཁས་པ་དང་ཞིང་པ་རྒན་རབས་ཚོས་བྲ་བོ་ས་བོན་བཟང་པོ་རྫོང་ཁག་བཞིའི་ནང་བརྗེ་སོར་གནང་།',
                'desc' => '<p>District agricultural extension centres hosted open field days in Chhoekhor and Tang, comparing organic compost mulching with traditional cold-hardy buckwheat lines.</p>',
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Trashigang', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 39500, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Trashigang & Samdrup Jongkhar cooperatives expand solar cold stores',
                'dz' => 'བཀྲ་ཤིས་སྒང་དང་བསམ་གྲུབ་ལྗོངས་མཁར་ཚ་ལུ་མ་བསགས་མཛོད་ཁང་གསར་སྤེལ།',
                'summary' => 'Solar-cooled grading warehouses cut post-harvest mandarin losses by half across eastern orchards.',
                'dz_sum' => 'ཉི་འོད་བསིལ་མཛོད་ཁང་གིས་ཤར་ཕྱོགས་ཚ་ལུ་མ་ཐོན་སྐྱེད་འཕྲོ་བརླག་ཕྱེད་ཀ་ལྷག་ཉུང་འཕྲི་བཏང་སོ།',
                'desc' => '<p>Growers across Kanglung and Gomdar now sort and chill export-grade citrus locally, helping smallholder cooperatives negotiate steadier seasonal prices.</p>',
            ],
            [
                'cat' => 'Dzongkhag', 'loc' => 'Haa', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 34100, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Highland yak herders in Haa trial solar insulated winter pastures',
                'dz' => 'ཧཱ་ལུང་གཤོང་གི་གཡག་རྫི་དགུན་དུས་ཉི་འོད་སྒར་སའི་ལས་རིམ།',
                'summary' => 'Portable solar lighting and insulated stone shelters support herding families before deep snow arrives.',
                'dz_sum' => 'ཁ་བ་ཆེན་པོ་མ་བབས་གོང་གཡག་རྫི་ཁྱིམ་ཚང་ཚོར་ཉི་འོད་གློག་དང་དྲོད་ཁང་མཐུན་རྐྱེན་སྤྲད།',
                'desc' => '<p>Community pasture committees worked alongside livestock specialists to test solar-charged dairy churns and wool-insulated shelters across high trails near Chele La.</p>',
            ],

            // CULTURE (4)
            [
                'cat' => 'Culture', 'loc' => 'Paro', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 96200, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Mask dance keeps an old story alive across courtyard generations',
                'dz' => 'སྤ་རོ་ཚེས་བཅུའི་འཆམ་གྱི་སྲོལ་རྒྱུན་སྲུང་སྐྱོབ།',
                'summary' => 'Performers, monastic musicians and families gather for a sacred festival rooted in shared memory.',
                'dz_sum' => 'འཆམ་པ་དང་རོལ་མོ་བ། མི་ཚང་མ་ལོ་རྒྱུས་ལྡན་པའི་དུས་ཆེན་ལ་མཉམ་དུ་འཛོམས་སོ།',
                'desc' => '<p>Carved wooden masks repainted in natural mineral pigments gleamed under clear morning skies in Paro as senior monks led ancient rhythmic Cham cycles accompanied by long copper horns.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Bumthang', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 45600, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'A festival calendar shaped by accessibility and community welcome',
                'dz' => 'དམངས་ཚོགས་དུས་ཆེན་ལམ་སྟོན་སྐད་གཉིས་ལག་དེབ།',
                'summary' => 'Organisers focus on shaded elder seating, clean walkways and bilingual festival programme guides.',
                'dz_sum' => 'དུས་ཆེན་ཚོགས་ཆུང་གིས་རྒན་འཁོགས་ཚོར་སྡོད་གནས་དང་སྐད་གཉིས་ལམ་སྟོན་ཤོག་བྱང་གྲ་སྒྲིག་ཞུས་སོ།',
                'desc' => '<p>Volunteers across Bumthang and Thimphu introduced clear Dzongkha-English hospitality maps so elders and first-time visitors alike follow every ritual comfortably.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Lhuntse', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 41900, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Master weavers in Khoma pass Kishuthara geometry to young apprentices',
                'dz' => 'ལྷུན་རྩེ་མཁོ་མ་གོས་ཆེན་ཐགས་རིགས་ན་གཞོན་སློབ་སྦྱོང་།',
                'summary' => 'Natural indigo, lac and madder dyes anchor new seasonal textile exhibitions across Bhutan.',
                'dz_sum' => 'རང་བྱུང་ཚོས་གཞི་དང་གནའ་བོའི་རི་མོའི་སྒྱུ་རྩལ་གསར་པ་ན་གཞོན་ཚོར་བརྒྱུད་སྤྲོད་བྱས།',
                'desc' => '<p>Weaving cooperatives in Khoma opened winter apprenticeship benches equipping twenty young artisans with pattern books and direct ethical craft certification.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Thimphu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 37800, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'National Library digitises three hundred rare woodblock pecha folios',
                'dz' => 'རྒྱལ་ཡོངས་དཔེ་མཛོད་ཁང་གིས་དཔེ་ཆ་རྙིང་པ་གསོག་འཇོག་འཕྲུལ་ལས།',
                'summary' => 'High-resolution archival scans preserve herbal medicine, history and Dzongkha poetry manuscripts.',
                'dz_sum' => 'གསོ་རིག་དང་ལོ་རྒྱུས། སྙན་ངག་དཔེ་རྙིང་བརྒྱ་ཕྲག་གསུམ་གློག་རིག་ནང་ཉར་ཚགས་བྱས་སོ།',
                'desc' => '<p>Conservators gently dusted centuries-old paper folios under climate-controlled hoods before publishing searchable open digital editions for scholars nationwide.</p>',
            ],

            // BUSINESS (4)
            [
                'cat' => 'Business', 'loc' => 'Thimphu', 'date' => '2026-11-30', 'breaking' => 1, 'views' => 64100, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Local evening markets along Norzin Lam find warm new energy at dusk',
                'dz' => 'ཐིམ་ཕུག་ནོར་འཛིན་ལམ་གྱི་དགོང་མོའི་ཚོང་འདུས་གསར་པ།',
                'summary' => 'Small shops, cheesemakers and craft stalls bring neighbours together with instant QR settlements.',
                'dz_sum' => 'ཚོང་ཁང་ཆུང་བ་དང་སོ་ནམ་ཟས་རིགས་འཚོང་མཁན་ཚོས་QRའཕྲུལ་ཆས་ཐོག་དགོང་མོའི་ཚོང་འདུས་ལེགས་བཏང་སོ།',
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
                'dz' => 'མགྲོན་ཁང་ཆུང་བ་ཚོས་འགྱིག་ཤོག་སྤངས་པའི་གཙང་ཆུའི་ལམ་ལུགས།',
                'summary' => 'Guest houses partner with glass bottling co-ops to eliminate single-use trail waste.',
                'dz_sum' => 'ཡུལ་སྐོར་མགྲོན་ཁང་ཚོས་ཤེལ་དམ་བརྒྱུད་རིའི་གཙང་ཆུ་གསོག་འཇོག་གིས་ཁོར་ཡུག་སྲུང་སྐྱོབ་ཞུས།',
                'desc' => '<p>Over thirty certified lodges in Paro, Thimphu and Punakha now provide sterilised glass carafes stocked from tested community spring filtration stations.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Samtse', 'date' => '2026-11-23', 'breaking' => 0, 'views' => 29800, 'rep' => 5,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Highland honey & lemongrass distilleries enter regional green export fairs',
                'dz' => 'སྦྲང་རྩི་དང་ཙན་དན་སྣུམ་རིགས་ཕྱིར་ཚོང་འགྲེམས་སྟོན།',
                'summary' => 'Wildflower apiaries in Samtse and Mongar win organic certification for gift-packed jars.',
                'dz_sum' => 'བསམ་རྩེ་དང་མོང་སྒར་གྱི་སྦྲང་རྩི་ཐོན་སྐྱེད་ལ་རང་བྱུང་གཙང་མའི་ལག་ཁྱེར་ཐོབ་སོ།',
                'desc' => '<p>Co-op women’s enterprises showcased essential oils, roasted barley cereal and mountain flower honey at the annual national craft pavilion.</p>',
            ],

            // SPORTS (4)
            [
                'cat' => 'Sports', 'loc' => 'Thimphu', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 55400, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Traditional bamboo archery tournament draws teams from twenty dzongkhags',
                'dz' => 'རྫོང་ཁག་ཉི་ཤུའི་སྲོལ་རྒྱུན་སྦ་མདའ་རྩེད་འགྲན།',
                'summary' => 'Precision shots across 145 metres and joyful team songs fill Changlimithang archery range.',
                'dz_sum' => 'ལྕང་གླིང་མི་ཐང་དུ་རྫོང་ཁག་ཉི་ཤུའི་མདའ་པ་ཚོས་དབྱངས་རྟ་དང་བཅས་མདའ་རྩེད་འགྲན་བསྡུར་གནང་།',
                'desc' => '<p>Spectators cheered every bulls-eye karey as players wielded hand-split Bhutanese bamboo bows, uniting traditional choreography with friendly inter-district rivalry.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Thimphu', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 38200, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Khuru and Degor community leagues pack weekend grounds in capital suburbs',
                'dz' => 'ལྕང་གླིང་མི་ཐང་དུ་ཁུ་རུ་དང་དེ་གོར་མང་ཚོགས་རྩེད་འགྲན།',
                'summary' => 'Neighbourhood youth clubs revive traditional dart and flat-stone pitching tournaments.',
                'dz_sum' => 'གཞོན་ནུའི་མཐུན་ཚོགས་ཀྱིས་ཁུ་རུ་དང་དེ་གོར་སྲོལ་རྒྱུན་རྩེད་རིགས་ཡར་རྒྱས་བཏང་སོ།',
                'desc' => '<p>Saturday leagues across Babesa and Motithang attracted family picnic crowds celebrating affordable, all-ages traditional sports.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Paro', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 42700, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'National women’s football squad opens high-altitude training camp in Paro',
                'dz' => 'འབྲུག་རྒྱལ་ཡོངས་ཨམ་སྲུའི་རྐང་རྩེད་སྦྱོང་བརྡར།',
                'summary' => 'Youth academy midfielders join senior captains for fitness and tactical scrimmages.',
                'dz_sum' => 'གཞོན་ནུའི་རྐང་རྩེད་པ་ཚོ་སྤ་རོ་རུ་རྒྱལ་ཡོངས་རུ་ཁག་མཉམ་སྦྱོང་བརྡར་གནང་བཞིན་པ།',
                'desc' => '<p>Coaches praised disciplined pressing drills held at Woochu sports arena ahead of next month’s South Asian regional friendly fixtures.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Mongar', 'date' => '2026-11-22', 'breaking' => 0, 'views' => 26900, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Eastern school athletics finals celebrate sprinters from mountain trails',
                'dz' => 'ཤར་ཕྱོགས་སློབ་གྲྭའི་བང་རྩལ་འགྲན་བསྡུར།',
                'summary' => 'Track scholarships reward top cross-country runners from Trashiyantse and Lhuntse.',
                'dz_sum' => 'བཀྲ་ཤིས་གཡང་རྩེ་དང་ལྷུན་རྩེའི་བང་རྩལ་སློབ་ཕྲུག་བཟང་ཤོས་ཚོར་སློབ་གསོའི་དངུལ་ཕོགས་ཕུལ་སོ།',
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
                'dz_sum' => 'སློབ་ཕྲུག་ཚོས་ཞིང་ཁའི་ཉེ་འཁྲིས་སུ་སྐྱེ་དངོས་དང་ཁོར་ཡུག་རིག་པ་དངོས་སུ་སློབ་སྦྱོང་བྱེད་པ་གལ་ཆེ།',
                'desc' => '<p>Linking classroom projects with seasonal agricultural cycles teaches stewardship, nutrition and pride in rural heritage.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Thimphu', 'date' => '2026-11-22', 'breaking' => 0, 'views' => 24500, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Why living bilingual Dzongkha signs & digital newspapers matter today',
                'dz' => 'ན་གཞོན་ཚོའི་ཆེད་དུ་སྐད་གཉིས་ལམ་སྟོན་ཡི་གེའི་དགོས་མཁོ།',
                'summary' => 'When youth read everyday news effortlessly in both languages, mother-tongue fluency thrives.',
                'dz_sum' => 'ན་གཞོན་ཚོས་རྫོང་ཁ་དང་ཨིང་ལིཤ་སྐད་གཉིས་ནང་གསར་འགྱུར་བལྟ་བས་ཕ་སྐད་སྲུང་སྐྱོབ་ལ་ཕན་ཐོགས།',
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
                'dz_sum' => 'སློབ་ཕྲུག་ཚོས་གློག་ཀླད་ནང་རྫོང་ཁ་དག་ཆ་འབྲི་ཀློག་སྟབས་བདེ་ཡོང་བའི་འཕྲུལ་ཆས་ཐོན།',
                'desc' => '<p>Linguists and software volunteers released free Uchen font keyboards and school essay templates across forty-two secondary computer labs.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Thimphu', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 25800, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Student robotics & glacier-monitoring clubs exhibit clean sensor kits',
                'dz' => 'སློབ་གྲྭའི་འཕྲུལ་རིག་དང་ཆུ་རིག་ཚོགས་པའི་འགྲེམས་སྟོན།',
                'summary' => 'High school makers build low-cost river level alarms and solar greenhouse controllers.',
                'dz_sum' => 'སློབ་ཕྲུག་ཚོས་གློག་རིག་ཆུ་ཚད་སྔོན་བརྡ་དང་ཉི་འོད་སྔོ་ཚལ་ཁང་འཕྲུལ་ཆས་བཟོས་སོ།',
                'desc' => '<p>Teams from five schools demonstrated battery-backed alpine stream sensors at the Thimphu Innovation Showcase.</p>',
            ],
            [
                'cat' => 'Education', 'loc' => 'Trashigang', 'date' => '2026-11-21', 'breaking' => 0, 'views' => 22300, 'rep' => 4,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Zorig Chusum arts graduates link stipends with dzong restoration craft',
                'dz' => 'བཟོ་རིག་བཅུ་གསུམ་སློབ་ཐོན་ན་གཞོན་ལག་རྩལ་རོགས་རམ།',
                'summary' => 'Traditional woodcarvers, thangka painters and clay sculptors join regional conservation teams.',
                'dz_sum' => 'ལྷ་བྲིས་དང་ཤིང་བཟོ་བ་གསར་ཐོན་ན་གཞོན་ཚོ་རྫོང་གཞི་གསར་གསོའི་ལས་དོན་ལ་ཞུགས་སོ།',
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
                'dz_sum' => 'དགྲ་མེད་རྩེ་རྔ་འཆམ་གྱི་རོལ་མོ་དང་འཆམ་སྟབས་ན་གཞོན་ཚོའི་སློབ་སྦྱོང་ཆེད་བརྙན་དུ་བསྡུས་སོ།',
                'desc' => '<p>Senior ritual percussionists annotated tempo shifts and ceremonial masks so rural school clubs can practise respectfully year-round.</p>',
            ],
            [
                'cat' => 'Culture', 'loc' => 'Wangdue Phodrang', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 35200, 'rep' => 2,
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'title' => 'Phobjikha winter homestays host storytelling evenings under clear starlit skies',
                'dz' => 'ཕོབ་སྦྱིས་ཁའི་དགུན་དུས་ཁྱིམ་ཚང་མགྲོན་ཁང་ནང་གནའ་གཏམ་བཤད་པའི་མཚན་མོ།',
                'summary' => 'Village elders share black-necked crane folklore beside cast-iron bukhari stoves.',
                'dz_sum' => 'ལུང་གཤོང་གི་རྒན་འཁོགས་ཚོས་ཁྲུང་ཁྲུང་སྐེ་ནག་གི་གནའ་གཏམ་དང་གླུ་དབྱངས་མཚན་མོ་བསྒྲོན།',
                'desc' => '<p>Community ecotourism hosts welcomed conservation visitors with buckwheat pancakes, pine-needle tea and traditional flute recitals.</p>',
            ],
            [
                'cat' => 'Business', 'loc' => 'Thimphu', 'date' => '2026-11-29', 'breaking' => 0, 'views' => 54900, 'rep' => 0,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'GNH-certified digital startups surpass three hundred remote valley jobs',
                'dz' => 'དགའ་སྐྱིད་དཔལ་འཛོམས་གློག་རིག་ཚོང་ལས་གསར་པས་ན་གཞོན་སུམ་བརྒྱ་ལྷག་ལ་ལས་གཡོག་སྤྲད།',
                'summary' => 'Software design, Dzongkha typography studios and agritech analytics hubs hire across five dzongkhags.',
                'dz_sum' => 'གསར་གཏོད་གློག་རིག་བཟོ་ཚོགས་ཁག་གིས་རྫོང་ཁག་ལྔའི་ན་གཞོན་ཚོར་དྲ་ཐོག་ལས་གཡོག་སྤྲད་སོ།',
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
                'dz_sum' => 'སྤུ་ན་ཁ་ཕོ་ཆུའི་ནང་གཞོན་ནུའི་གྲུ་རྩེད་དང་ཉེན་སྐྱོབ་སྦྱོང་བརྡར་མཉམ་དུ་གཉེར་སོ།',
                'desc' => '<p>Sixteen young paddlers completed swiftwater throw-bag drills along cold turquoise glacier rapids outside Punakha Dzong.</p>',
            ],
            [
                'cat' => 'Sports', 'loc' => 'Bumthang', 'date' => '2026-11-24', 'breaking' => 0, 'views' => 31500, 'rep' => 3,
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'title' => 'Highland trail runners gather at Jakar Dzong for frost-morning half marathon',
                'dz' => 'བྱ་དཀར་རྫོང་ནས་མཐོ་སྒང་རྒྱང་རྒྱུག་འགྲན་བསྡུར་འགོ་འཛུགས།',
                'summary' => 'Over two hundred student, monastic and community runners traverse pine-lined valley trails.',
                'dz_sum' => 'སློབ་ཕྲུག་དང་དགེ་འདུན་པ། མི་ཚང་མ་ཉིས་བརྒྱ་ལྷག་གིས་བུམ་ཐང་ཐང་ཆེན་ནང་རྒྱང་རྒྱུག་བྱས་སོ།',
                'desc' => '<p>Warm red-rice porridge greeted finishers at the valley square as local youth committees cheered every age bracket across the tape.</p>',
            ],
            [
                'cat' => 'Opinion', 'loc' => 'Paro', 'date' => '2026-11-27', 'breaking' => 0, 'views' => 36800, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'title' => 'Listening to oral histories before wooden bridges fade into memory',
                'dz' => 'གནའ་བོའི་ཤིང་ཟམ་དང་རྒན་རབས་ཀྱི་ལོ་རྒྱུས་ཉར་ཚགས།',
                'summary' => 'Every student notebook in rural gewogs holds irreplaceable songs of past seasons.',
                'dz_sum' => 'གྲོང་གསེབ་ཁག་གི་རྒན་རབས་ཚོའི་ངག་རྒྱུན་དང་གླུ་གཞས་སློབ་ཕྲུག་ཚོས་འབྲི་ཉར་བྱེད་དགོས།',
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
                'dz' => 'ཧཱ་ལུང་གཤོང་གི་སློབ་ཕྲུག་ཚོས་དགུན་དུས་སྐར་དཔྱད་རིག་པའི་སློབ་སྦྱོང་།',
                'summary' => 'Zero light pollution lets eighth-graders chart Saturn’s rings alongside Bhutanese calendar stars.',
                'dz_sum' => 'གནམ་གཤིས་གསལ་བའི་མཚན་མོར་ཧཱ་སློབ་གྲྭའི་སློབ་ཕྲུག་ཚོས་རྒྱང་ཤེལ་བརྒྱུད་སྐར་མའི་དཔྱད་ཞིབ་གནང་།',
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
                'dz' => 'འབྲུག་གི་གཞོན་ནུའི་སྐུ་ཚབ་ཚོས་རྒྱལ་སྤྱིའི་གནམ་གཤིས་འདུ་ཚོགས་ནང་ཉམས་མྱོང་བརྗེ་ལེན།',
                'summary' => 'Community watershed trusts showcase glacier buffer zoning alongside Nordic mountain engineers.',
                'dz_sum' => 'འབྲུག་པའི་གཞོན་ནུ་སྐུ་ཚབ་ཀྱིས་ཆུ་འབྱུང་སྲུང་སྐྱོབ་དང་གངས་རིའི་ཁོར་ཡུག་ཉམས་མྱོང་སྤེལ་སོ།',
                'desc' => '<p>Delegates highlighted how traditional village forest firelines reduce black carbon soot on high Himalayan snowpacks.</p>',
            ],
            [
                'cat' => 'World', 'loc' => 'Paro', 'date' => '2026-11-25', 'breaking' => 0, 'views' => 30200, 'rep' => 1,
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'title' => 'Regional heritage railways & clean cross-border shuttles study Himalayan links',
                'dz' => 'ཧི་མ་ལ་ཡའི་ཁུལ་དུ་གཙང་སྦྲ་མེ་འཁོར་དང་སྐྱེལ་འདྲེན་འབྲེལ་ལམ་ཞིབ་འཇུག།',
                'summary' => 'Engineers review zero-emission freight spurs linking border dry ports with hydro power grids.',
                'dz_sum' => 'ས་མཚམས་ཚོང་འདུས་དང་ཆུ་ཤུགས་གློག་རིགས་འབྲེལ་བའི་གཙང་སྦྲ་སྐྱེལ་འདྲེན་ལམ་ལུགས་གྲོས་བསྡུར།',
                'desc' => '<p>Joint feasibility workshops examined quiet electric mountain rail technology designed around steep gradient topography.</p>',
            ],
        ];

        $firstInsertedNewsId = null;
        foreach ($stories as $s) {
            $enrichedDesc = $s['desc'];
            if (substr_count(strip_tags($enrichedDesc), ' ') < 110) {
                $enrichedDesc .= '<h3>On-the-Ground Context in ' . e($s['loc']) . '</h3>'
                    . '<p>Correspondents from Druk Gi Khabar’s ' . e($s['loc']) . ' desk spoke with local families, gewog coordinators and subject specialists tracking how this initiative unfolds across daily routines and seasonal priorities in ' . e($s['cat']) . '.</p>'
                    . '<blockquote>“Lasting progress works best when every household can read, question and shape decisions in both Dzongkha and English.” — Regional Desk Briefing, ' . e($s['loc']) . '</blockquote>'
                    . '<ul>'
                    . '<li><strong>Focus Desk:</strong> ' . e($s['cat']) . ' coverage led by ' . e($s['loc']) . ' correspondent teams.</li>'
                    . '<li><strong>Bilingual Access:</strong> Published with full Dzongkha headline &amp; summary for nationwide circulation.</li>'
                    . '<li><strong>Community Follow-Up:</strong> Readers can submit verified local updates directly via the Thimphu &amp; regional tip desk.</li>'
                    . '</ul>';
            }

            $payload = [
                'subcategory_id' => $subIds[$s['cat']],
                'title' => $s['title'],
                'dzongkha_title' => $s['dz'],
                'dzongkha_summary' => $s['dz_sum'],
                'summary' => $s['summary'],
                'description' => $enrichedDesc,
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
                'meta_keyword' => 'Druk Gi Khabar, Bhutan, ' . $s['cat'] . ', ' . $s['loc'],
                'meta_description' => $s['summary'],
            ];

            $existing = News::where('title', $s['title'])->first();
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

        // 6. Eight Bhutanese Blogs / Essays
        $blogCat = Blogcategory::first() ?? Blogcategory::create(['name' => 'Essays', 'user_id' => 1]);
        $blogSub = Blogsubcategory::first() ?? Blogsubcategory::create(['category_id' => $blogCat->id, 'name' => 'Reflections', 'user_id' => 1]);

        $blogsData = [
            ['Learning to listen: notes from a festival morning', 'Reflections from the stone courtyard at Tashichho Dzong before dawn drums.', 'public/uploads/images/bhutan/mask-dance.webp', '2026-11-30', 1],
            ['What the terraces teach us about patience', 'Seasonal observations across Punakha’s golden red-rice valleys.', 'public/uploads/images/bhutan/rice-terraces.webp', '2026-11-29', 2],
            ['A walk through Thimphu after dark', 'Lanterns, bakery windows and quiet conversations along Norzin Lam.', 'public/uploads/images/bhutan/thimphu-dusk.webp', '2026-11-28', 0],
            ['Letters from a winter teahouse in Bumthang', 'Buckets of hot butter tea, woven wool blankets and travellers’ stories.', 'public/uploads/images/bhutan/hero-dzong.webp', '2026-11-26', 3],
            ['Keeping woodblock typography alive in classrooms', 'How young artists sketch Uchen letterforms alongside elders.', 'public/uploads/images/bhutan/mask-dance.webp', '2026-11-24', 1],
            ['River songs from Wang Chhu to Pho Chhu', 'Tracing wooden footbridges linking farming villages.', 'public/uploads/images/bhutan/rice-terraces.webp', '2026-11-22', 4],
            ['Morning incense across Norzin Lam timber roofs', 'Notes on craftsmanship, quiet bells and civic hospitality at sunrise.', 'public/uploads/images/bhutan/hero-dzong.webp', '2026-11-21', 0],
            ['Inside a family salt-tea kettle in Haa valley', 'Winter recipes passed across three generations of highland herders.', 'public/uploads/images/bhutan/thimphu-dusk.webp', '2026-11-20', 5],
        ];
        foreach ($blogsData as [$bTitle, $bSum, $bImg, $bDate, $repIdx]) {
            $bExisting = Blog::where('title', $bTitle)->first();
            if (! $bExisting) {
                Blog::create([
                    'blogsubcategory_id' => $blogSub->id,
                    'title' => $bTitle,
                    'summary' => $bSum,
                    'description' => '<p>' . $bSum . '</p><p>Across every valley in Bhutan, community storytelling endures when we slow down long enough to hear elders, teachers, farmers and young creators speak in their own rhythm.</p>',
                    'status' => 1,
                    'date' => $bDate,
                    'tags' => 'Bhutan,Blog,Culture',
                    'image' => json_encode([$bImg]),
                    'user_id' => $reporterIds[$repIdx] ?? 1,
                ]);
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

        // 9. Active Reader Poll
        if (Poll::count() === 0) {
            $poll = Poll::create([
                'kicker' => 'READER POLL',
                'question' => 'What should our weekend guide explore next?',
                'dzongkha_question' => 'འདྲི་བ། གཟའ་མཇུག་ལམ་སྟོན་ནང་གང་བྲིས་དགོས།',
                'is_active' => true,
            ]);
            PollOption::insert([
                ['poll_id' => $poll->id, 'label' => 'Valley walks & heritage trails', 'votes_count' => 185, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Local food & family kitchens', 'votes_count' => 142, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Arts, books & young makers', 'votes_count' => 96, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 10. Four Real Valid Downloadable PDF e-Paper Editions
        $epaperDir = base_path('public/uploads/epapers');
        File::ensureDirectoryExists($epaperDir);

        $epaperSeed = [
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
