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
use Illuminate\Support\Facades\Hash;

class BhutanNewsroomSeeder extends Seeder
{
    public function run()
    {
        // 1. Update Settings & Company info for Druk Gi Khabar
        $settings = Settings::first();
        if ($settings) {
            $settings->title = 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།';
            $settings->name = 'Druk Gi Khabar';
            $settings->short_name = 'DRUK GI KHABAR';
            $settings->footer_content = 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.';
            $settings->theme_color = 'theme-maroon';
            $settings->save();
        }

        $company = Company::first();
        if ($company) {
            $company->name = 'Druk Gi Khabar';
            $company->address_line1 = 'Norzin Lam, Thimphu, Bhutan';
            $company->address_line2 = 'Editorial Bureau • Changlimithang';
            $company->phone = '+975 2 000 000';
            $company->email = 'newsroom@drukgikhabar.bt';
            $company->message = 'A bilingual Bhutanese newspaper reporting with care, culture and clarity — from Thimphu to every dzongkhag.';
            $company->copyright = '2026 Druk Gi Khabar • Thimphu, Bhutan';
            $company->version = '2.0 Bhutan Edition';
            $company->save();
        }

        // Fix any legacy broken maannews.acnoo.com URLs in advertisements
        $ad = Advertisement::first();
        if ($ad) {
            $ad->header_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/ads/adds.jpg" alt="Druk Gi Khabar Sponsor Banner"></a>';
            $ad->sidebar_ads = '<a class="side-add-thumb" href="https://touratbhutan.info/" target="_blank"><img src="/public/frontend/img/entertainment/slide-card/slide-img-1.jpg" alt="Bhutan Featured Placement"></a>';
            $ad->before_post_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/ads/adds.jpg" alt="Story Top Sponsor"></a>';
            $ad->after_post_ads = '<a href="https://touratbhutan.info/" target="_blank"><img src="/public/uploads/images/ads/adds.jpg" alt="Story Bottom Sponsor"></a>';
            $ad->save();
        }

        // 2. Newsroom settings defaults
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
            'editor_name' => ['Dorji Wangchuk', 'editorial'],
            'editor_role' => ['Editor-in-Chief', 'editorial'],
            'editor_initial' => ['D', 'editorial'],
            'editor_title' => ['A paper that listens first', 'editorial'],
            'editor_quote' => ['“Good journalism begins in the village, the classroom and the market — not only in the capital.”', 'editorial'],
            'editor_body' => ['Our promise is simple: clear reporting, respect for culture and space for every reader’s voice.', 'editorial'],
            'top_sponsor_kicker' => ['BHUTAN • JOURNEY • TRUST', 'sponsor'],
            'top_sponsor_title' => ['Fly with the colours of home.', 'sponsor'],
            'top_sponsor_subtitle' => ['A premium placement for a Bhutanese brand. 300 × 250 • Thimphu', 'sponsor'],
            'bottom_sponsor_1_title' => ['Banking that grows with Bhutan.', 'sponsor'],
            'bottom_sponsor_1_desc' => ['A calm, trusted space for a national financial brand.', 'sponsor'],
            'bottom_sponsor_2_title' => ['Taste the highlands.', 'sponsor'],
            'bottom_sponsor_2_desc' => ['A bright placement for Bhutanese food, craft and travel.', 'sponsor'],
            'enable_breaking_ticker' => ['1', 'features'],
            'enable_reader_polls' => ['1', 'features'],
            'enable_news_tips' => ['1', 'features'],
            'enable_epaper_section' => ['1', 'features'],
            'enable_live_video' => ['1', 'features'],
            'enable_reader_comments' => ['1', 'features'],
            'enable_newsletter' => ['1', 'features'],
            'maintenance_banner' => ['', 'features'],
        ];

        foreach ($defaultSettings as $key => [$val, $group]) {
            NewsroomSetting::firstOrCreate(['key' => $key], ['value' => $val, 'group_name' => $group]);
        }

        // 3. Ensure core Bhutanese newsroom categories & subcategories exist
        $categoriesMap = [
            'National' => ['national-news', 'རྒྱལ་ཡོངས།'],
            'Dzongkhag' => ['dzongkhag-news', 'རྫོང་ཁག།'],
            'Culture' => ['culture-news', 'ལམ་སྲོལ།'],
            'World' => ['world-news', 'འཛམ་གླིང་།'],
            'Business' => ['business-news', 'ཚོང་འབྲེལ།'],
            'Sports' => ['sports-news', 'རྩེད་རིགས།'],
            'Opinion' => ['opinion-news', 'བསམ་འཆར།'],
            'Education' => ['education-news', 'ཤེས་རིག།'],
        ];

        $subIds = [];
        foreach ($categoriesMap as $catName => [$slug, $dzName]) {
            $cat = Newscategory::where('name', $catName)->orWhere('slug', $slug)->first();
            if (! $cat) {
                $cat = Newscategory::create([
                    'name' => $catName,
                    'slug' => $slug,
                    'type' => 'news',
                    'dzongkha_name' => $dzName,
                    'image' => 'public/uploads/images/news_category/' . strtolower($catName) . '.png',
                    'post_counter' => 1,
                    'menu_publish' => 1,
                    'user_id' => 1,
                ]);
            } elseif (empty($cat->dzongkha_name)) {
                $cat->dzongkha_name = $dzName;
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

        // 4. Bhutanese Reporters Across Bhutan
        $reportersSeed = [
            ['Tashi', 'Dema', 'tashi.dema@drukgikhabar.bt', 'Thimphu', 'National & Parliament'],
            ['Pema', 'Tshering', 'pema.tshering@drukgikhabar.bt', 'Paro', 'Culture & Heritage'],
            ['Karma', 'Wangmo', 'karma.wangmo@drukgikhabar.bt', 'Punakha', 'Education & Youth'],
            ['Ugyen', 'Dorji', 'ugyen.dorji@drukgikhabar.bt', 'Bumthang', 'District Correspondent'],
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

        // 5. Authentic Bhutanese Flagship Articles (idempotent by title check)
        $bhutanStories = [
            [
                'cat' => 'National',
                'title' => 'Thimphu wakes to a new chapter of calm, culture and change',
                'dz' => 'ཐིམ་ཕུག་གི་ཞོགས་པ།',
                'loc' => 'Thimphu',
                'summary' => 'The capital begins a new week with heritage at its centre and everyday life moving at its own thoughtful pace.',
                'desc' => '<p>As early mist lifts above Tashichho Dzong and the Wang Chhu valley, residents across Thimphu begin the week amidst renewed community markets, heritage preservation fellowships, and parliamentary policy briefings focused on sustainable regional livelihoods.</p><p>Civic planners and monastic representatives noted that balancing walkable urban design with traditional Dzongkha architecture remains central to Bhutan’s Gross National Happiness framework.</p>',
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'date' => '2026-11-30',
                'breaking' => 1,
                'views' => 128400,
                'reporter' => $reporterIds[0],
            ],
            [
                'cat' => 'Culture',
                'title' => 'Mask dance keeps an old story alive',
                'dz' => 'འཆམ་གྱི་སྲོལ།',
                'loc' => 'Paro',
                'summary' => 'Performers, musicians and families gather for a festival rooted in memory.',
                'desc' => '<p>Months of disciplined rehearsal inside monastic courtyards culminate as Cham mask dancers step onto sacred stone flagstones accompanied by long copper dungchen horns and cymbals.</p><p>Young apprentices across Paro and Thimphu have joined heritage documentation circles this season to record oral histories alongside elders.</p>',
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'date' => '2026-11-30',
                'breaking' => 1,
                'views' => 96200,
                'reporter' => $reporterIds[1],
            ],
            [
                'cat' => 'Dzongkhag',
                'title' => 'Terraces, seasons and the work of the harvest',
                'dz' => 'ཞིང་ལས་ཀྱི་དུས།',
                'loc' => 'Punakha',
                'summary' => 'Farmers read the weather, share labour and prepare fields for the next season.',
                'desc' => '<p>Along sunlit terraced slopes overlooking the Pho Chhu and Mo Chhu rivers, cooperative farming households in Punakha celebrate strong red-rice yields and restored traditional irrigation channels.</p><p>District agricultural extension teams reported higher soil moisture retention thanks to community watershed stewardship.</p>',
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'date' => '2026-11-29',
                'breaking' => 1,
                'views' => 71400,
                'reporter' => $reporterIds[2],
            ],
            [
                'cat' => 'Business',
                'title' => 'Local markets find new energy at dusk',
                'dz' => 'ཚོང་འདུས།',
                'loc' => 'Thimphu',
                'summary' => 'Small shops and evening stalls bring neighbours together after the working day.',
                'desc' => '<p>Norzin Lam and the Centenary Farmers Market glow warmly after sunset as weavers, organic cheesemakers, and specialty tea roasters welcome evening shoppers with digital DrukPay receipts and plastic-free packaging.</p>',
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'date' => '2026-11-29',
                'breaking' => 1,
                'views' => 64100,
                'reporter' => $reporterIds[0],
            ],
            [
                'cat' => 'Culture',
                'title' => 'A festival calendar shaped by community',
                'dz' => 'དུས་ཆེན།',
                'loc' => 'Bumthang',
                'summary' => 'Organisers focus on access, safety and keeping rituals welcoming for all ages.',
                'desc' => '<p>From Bumthang’s sacred valleys to Changlimithang grounds, festival committees have introduced quiet accessibility seating for elders alongside bilingual festival programme guides.</p>',
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'date' => '2026-11-28',
                'breaking' => 0,
                'views' => 42500,
                'reporter' => $reporterIds[3],
            ],
            [
                'cat' => 'Dzongkhag',
                'title' => 'Harvest lessons travel from valley to valley',
                'dz' => 'སོ་ནམ།',
                'loc' => 'Trongsa',
                'summary' => 'Extension workers and farmers exchange practical knowledge across districts.',
                'desc' => '<p>Rural seed exchanges across Trongsa and Wangdue Phodrang are pairing heirloom grain varieties with climate-resilient terracing workshops led by district agronomists.</p>',
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'date' => '2026-11-27',
                'breaking' => 0,
                'views' => 38900,
                'reporter' => $reporterIds[3],
            ],
            [
                'cat' => 'Education',
                'title' => 'New reading rooms and digital libraries open in two districts',
                'dz' => 'ཤེས་རིག།',
                'loc' => 'Punakha',
                'summary' => 'Community libraries expand bilingual Dzongkha and English children’s collections.',
                'desc' => '<p>Two newly refurbished community reading rooms in Punakha and Haa now provide solar-lit evening study halls, offline research archives, and weekly Dzongkha storytelling hours.</p>',
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'date' => '2026-11-26',
                'breaking' => 0,
                'views' => 29700,
                'reporter' => $reporterIds[2],
            ],
            [
                'cat' => 'National',
                'title' => 'Parliament begins winter session in Thimphu with focus on livelihoods',
                'dz' => 'རྒྱལ་ཡོངས་ཚོགས་འདུ།',
                'loc' => 'Thimphu',
                'summary' => 'Lawmakers review rural broadband connectivity, hydropower revenue, and youth skills funds.',
                'desc' => '<p>The winter sitting of Parliament opened today with cross-party deliberations on highland transport resilience, digital entrepreneurship grants, and sustainable tourism standards.</p>',
                'img' => 'public/uploads/images/bhutan/thimphu-dusk.webp',
                'date' => '2026-11-30',
                'breaking' => 1,
                'views' => 53200,
                'reporter' => $reporterIds[0],
            ],
            [
                'cat' => 'Sports',
                'title' => 'Traditional bamboo archery tournament draws twenty dzongkhag teams',
                'dz' => 'མདའ་རྩེད།',
                'loc' => 'Thimphu',
                'summary' => 'Precision shots and celebratory folk songs fill Changlimithang archery range this week.',
                'desc' => '<p>Crowds gathered around Changlimithang as teams from Haa, Bumthang, Trashigang and Thimphu competed using handcrafted bamboo bows, keeping traditional songs and camaraderie alive.</p>',
                'img' => 'public/uploads/images/bhutan/mask-dance.webp',
                'date' => '2026-11-28',
                'breaking' => 0,
                'views' => 48100,
                'reporter' => $reporterIds[1],
            ],
            [
                'cat' => 'World',
                'title' => 'Himalayan climate dialogue highlights clean hydropower corridors',
                'dz' => 'འཛམ་གླིང་གནས་ཚུལ།',
                'loc' => 'Paro',
                'summary' => 'Regional scholars meet in Paro to share glacier monitoring data and carbon-negative lessons.',
                'desc' => '<p>Delegates from mountain nations convened in Paro to study Bhutan’s forest conservation covenant and watershed protection models across high-altitude river basins.</p>',
                'img' => 'public/uploads/images/bhutan/hero-dzong.webp',
                'date' => '2026-11-27',
                'breaking' => 0,
                'views' => 36400,
                'reporter' => $reporterIds[0],
            ],
            [
                'cat' => 'Opinion',
                'title' => 'Why walkable timber streets strengthen highland community bonds',
                'dz' => 'བསམ་འཆར།',
                'loc' => 'Punakha',
                'summary' => 'Keeping civic plazas open to families, craftspeople and elders preserves neighbourhood trust.',
                'desc' => '<p>Urban planning rooted in Gross National Happiness values places human encounter ahead of traffic speed, creating public squares where children, elders and artisans naturally meet.</p>',
                'img' => 'public/uploads/images/bhutan/rice-terraces.webp',
                'date' => '2026-11-26',
                'breaking' => 0,
                'views' => 31800,
                'reporter' => $reporterIds[2],
            ],
        ];

        $firstInsertedNewsId = null;
        foreach ($bhutanStories as $s) {
            $existing = News::where('title', $s['title'])->first();
            if (! $existing) {
                $created = News::create([
                    'subcategory_id' => $subIds[$s['cat']],
                    'title' => $s['title'],
                    'dzongkha_title' => $s['dz'],
                    'summary' => $s['summary'],
                    'description' => $s['desc'],
                    'status' => 1,
                    'breaking_news' => $s['breaking'],
                    'date' => $s['date'],
                    'location' => $s['loc'],
                    'tags' => 'Bhutan,' . $s['cat'] . ',' . $s['loc'],
                    'speciality_id' => $specialityId,
                    'reporter_id' => $s['reporter'],
                    'user_id' => 1,
                    'image' => json_encode([$s['img']]),
                    'viewers' => $s['views'],
                    'meta_keyword' => 'Druk Gi Khabar, Bhutan, ' . $s['cat'] . ', ' . $s['loc'],
                    'meta_description' => $s['summary'],
                ]);
                if (! $firstInsertedNewsId) {
                    $firstInsertedNewsId = $created->id;
                }
            } elseif (! $firstInsertedNewsId) {
                $firstInsertedNewsId = $existing->id;
            }
        }

        // 6. Bhutanese Blogs
        $blogCat = Blogcategory::first() ?? Blogcategory::create(['name' => 'Essays', 'user_id' => 1]);
        $blogSub = Blogsubcategory::first() ?? Blogsubcategory::create(['category_id' => $blogCat->id, 'name' => 'Reflections', 'user_id' => 1]);

        $blogsData = [
            ['Learning to listen: notes from a festival morning', 'Reflections from the stone courtyard at Tashichho Dzong before the dawn drums.', 'public/uploads/images/bhutan/mask-dance.webp', '2026-11-29'],
            ['What the terraces teach us about patience', 'Seasonal observations across Punakha’s golden rice valleys.', 'public/uploads/images/bhutan/rice-terraces.webp', '2026-11-28'],
            ['A walk through Thimphu after dark', 'Lanterns, bakery windows and quiet conversations along Norzin Lam.', 'public/uploads/images/bhutan/thimphu-dusk.webp', '2026-11-27'],
        ];
        foreach ($blogsData as [$bTitle, $bSum, $bImg, $bDate]) {
            if (! Blog::where('title', $bTitle)->exists()) {
                Blog::create([
                    'blogsubcategory_id' => $blogSub->id,
                    'title' => $bTitle,
                    'summary' => $bSum,
                    'description' => '<p>' . $bSum . '</p><p>Across every valley in Bhutan, community storytelling endures when we slow down long enough to hear elders, teachers, farmers and young creators speak in their own rhythm.</p>',
                    'status' => 1,
                    'date' => $bDate,
                    'tags' => 'Bhutan,Blog,Culture',
                    'image' => json_encode([$bImg]),
                    'user_id' => $reporterIds[1] ?? 1,
                ]);
            }
        }

        // 7. Photo & Video Galleries
        $photoData = [
            ['Thimphu at dawn', 'Morning mist rising behind Tashichho Dzong walls.', 'public/uploads/images/bhutan/hero-dzong.webp'],
            ['Festival mask dance', 'Traditional Cham regalia during Thimphu Tshechu.', 'public/uploads/images/bhutan/mask-dance.webp'],
            ['Rice terraces', 'Golden autumn terraces in Punakha valley.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Thimphu street at dusk', 'Evening lights across the capital’s pedestrian plaza.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
        ];
        foreach ($photoData as [$pTitle, $pDesc, $pImg]) {
            if (! Photogallery::where('title', $pTitle)->exists()) {
                Photogallery::create([
                    'title' => $pTitle,
                    'description' => $pDesc,
                    'image' => $pImg,
                    'status' => 1,
                    'user_id' => 1,
                    'viewers' => 120,
                ]);
            }
        }

        $videoData = [
            ['Thimphu at dusk: a city in transition', 'Evening walk across Norzin Lam and Centenary Farmers Market in Thimphu.', 'public/uploads/images/bhutan/thimphu-dusk.webp'],
            ['A week with the harvest in Punakha', 'Golden terraced slopes overlooking Pho Chhu and Mo Chhu valleys.', 'public/uploads/images/bhutan/rice-terraces.webp'],
            ['Dawn over Tashichho Dzong & Sacred Cham', 'Morning drums and sacred festival dances in Bhutan.', 'public/uploads/images/bhutan/hero-dzong.webp'],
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

        // 8. Upcoming Bhutan Events
        if (BhutanEvent::count() === 0) {
            BhutanEvent::insert([
                ['title' => 'Thimphu Tshechu', 'dzongkha_title' => 'ཐིམ་ཕུག་ཚེས་བཅུ།', 'day_label' => '04', 'month_label' => 'DEC', 'year_label' => '2026', 'location' => 'Tashichho Dzong', 'description' => 'Three days of sacred dance, music and community gathering.', 'category' => 'Festival', 'is_featured' => true, 'status' => true, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'National Day', 'dzongkha_title' => 'རྒྱལ་ཡོངས་དུས་ཆེན།', 'day_label' => '17', 'month_label' => 'DEC', 'year_label' => '2026', 'location' => 'Changlimithang, Thimphu', 'description' => 'A national commemoration marked across all twenty dzongkhags.', 'category' => 'National', 'is_featured' => true, 'status' => true, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Bhutan Innovation Week', 'dzongkha_title' => 'གསར་གཏོད་བདུན་ཕྲག།', 'day_label' => '12', 'month_label' => 'JAN', 'year_label' => '2027', 'location' => 'Thimphu Tech Park', 'description' => 'Students, makers and entrepreneurs share ideas for everyday life.', 'category' => 'Tech & Youth', 'is_featured' => true, 'status' => true, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 9. Active Reader Poll
        if (Poll::count() === 0) {
            $poll = Poll::create([
                'kicker' => 'READER POLL',
                'question' => 'What should our weekend guide explore next?',
                'dzongkha_question' => 'འདྲི་བ།',
                'is_active' => true,
            ]);
            PollOption::insert([
                ['poll_id' => $poll->id, 'label' => 'Valley walks & heritage trails', 'votes_count' => 184, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Local food & family kitchens', 'votes_count' => 142, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['poll_id' => $poll->id, 'label' => 'Arts, books & young makers', 'votes_count' => 96, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 10. e-Paper Editions
        if (Epaper::count() === 0) {
            Epaper::insert([
                ['title' => '30 November 2026 Edition', 'dzongkha_title' => 'འབྲུག་གི་གནས་ཚུལ།', 'edition_date' => '2026-11-30', 'edition_label' => 'TODAY', 'pages_count' => 12, 'language_label' => 'Dzongkha & English', 'summary' => 'Parliament winter sitting preview, Thimphu Tshechu guide, and district agricultural supplement.', 'cover_image' => 'public/uploads/images/bhutan/hero-dzong.webp', 'is_featured' => true, 'status' => true, 'downloads_count' => 412, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '29 November 2026 Edition', 'dzongkha_title' => 'འབྲུག་གི་གནས་ཚུལ།', 'edition_date' => '2026-11-29', 'edition_label' => 'ARCHIVE', 'pages_count' => 12, 'language_label' => 'Dzongkha & English', 'summary' => 'Punakha harvest photo essay, weekend heritage walks, and business evening markets.', 'cover_image' => 'public/uploads/images/bhutan/rice-terraces.webp', 'is_featured' => false, 'status' => true, 'downloads_count' => 289, 'created_at' => now(), 'updated_at' => now()],
                ['title' => '28 November 2026 Edition', 'dzongkha_title' => 'འབྲུག་གི་གནས་ཚུལ།', 'edition_date' => '2026-11-28', 'edition_label' => 'ARCHIVE', 'pages_count' => 12, 'language_label' => 'Dzongkha & English', 'summary' => 'Sacred Cham festival traditions and bilingual education spotlight.', 'cover_image' => 'public/uploads/images/bhutan/mask-dance.webp', 'is_featured' => false, 'status' => true, 'downloads_count' => 231, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 11. Sample News Tips & Reader Comment
        if (NewsTip::count() === 0) {
            NewsTip::create([
                'sender_name' => 'Pema Dorji',
                'location' => 'Paro',
                'contact_info' => 'pema@example.bt',
                'tip_content' => 'Local youth weaving cooperative in Paro is hosting an open loom exhibition this Saturday morning at 10 AM.',
                'status' => 'new',
            ]);
        }

        // Keep homepage Breaking Ticker focused cleanly on Druk Gi Khabar Bhutan editions
        News::where('date', '<', '2026-01-01')->update(['breaking_news' => 0]);

        if (\App\Models\NewsroomAuditLog::count() === 0) {
            \App\Models\NewsroomAuditLog::create([
                'actor_id' => 1,
                'actor_name' => 'Super Admin',
                'actor_role' => 'Super Admin',
                'action' => 'newsroom.initialized',
                'target_type' => 'System',
                'target_id' => 'druk-gi-khabar',
                'description' => 'Druk Gi Khabar bilingual Bhutan newsroom & role governance initialized.',
                'ip_address' => '127.0.0.1',
            ]);
        }

        if ($firstInsertedNewsId && ! Newscomment::where('name', 'Sonam')->exists()) {
            Newscomment::create([
                'news_id' => $firstInsertedNewsId,
                'name' => 'Sonam • Thimphu',
                'email' => 'sonam@example.bt',
                'comment' => 'The morning programme was calm and easy to follow. Clear signs and kind volunteers made a real difference.',
            ]);
        }
    }
}
