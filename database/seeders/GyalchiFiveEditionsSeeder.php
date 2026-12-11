<?php

namespace Database\Seeders;

use App\Models\Epaper;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\NewsroomSetting;
use App\Models\Newsspeciality;
use App\Models\Newssubcategory;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\User;
use Illuminate\Database\Seeder;

class GyalchiFiveEditionsSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::orderBy('id')->first();
        $userId = $adminUser ? $adminUser->id : 1;
        $speciality = Newsspeciality::first();
        $specId = $speciality ? $speciality->id : 1;

        // 1. Clean stray Home / Contact duplicates from Newscategory menu if they have 0 news
        $strayCats = Newscategory::whereIn('slug', ['home', 'contact-us', 'གདོང་ཤོག།'])
            ->orWhereIn('name', ['གདོང་ཤོག།', 'Contact Us', 'Home'])
            ->get();
        foreach ($strayCats as $sc) {
            $subIds = Newssubcategory::where('category_id', $sc->id)->pluck('id');
            $cnt = $subIds->isEmpty() ? 0 : News::whereIn('subcategory_id', $subIds)->count();
            if ($cnt === 0) {
                Newssubcategory::where('category_id', $sc->id)->delete();
                $sc->delete();
            } else {
                $sc->menu_publish = 0;
                $sc->save();
            }
        }

        // Ensure canonical category slugs & subcategories map cleanly
        $catMap = [];
        foreach (Newscategory::where('type', 'news')->orderBy('id')->get() as $cat) {
            $sub = Newssubcategory::firstOrCreate(
                ['category_id' => $cat->id],
                ['name' => $cat->name . ' Desk', 'slug' => $cat->slug . '-desk', 'user_id' => $userId]
            );
            $catMap[strtolower($cat->slug)] = $sub->id;
            $catMap[strtolower($cat->name)] = $sub->id;
        }

        $resolveSub = function (string $catKey) use ($catMap): int {
            $k = strtolower(trim($catKey));
            return $catMap[$k] ?? ($catMap['national-news'] ?? (int) reset($catMap));
        };

        // 2. Repair live VPS articles with broken CMap text, machine-translated headlines, or swapped dates (preserving custom uploaded photos!)
        $liveFixes = [
            [
                'match_dz_like' => '%ཀུན་གསལ་ཕོ་བྲང་ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་%',
                'date' => '2026-12-06',
                'title' => 'His Holiness the Je Khenpo Presides Over Gonpo Stongtshog at Kuenselphodrang',
                'dzongkha_title' => 'ཀུན་གསལ་ཕོ་བྲང་ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ མགོན་པོའི་སྟོང་ཚོགས་གནང་ཡོདཔ།',
                'summary' => 'His Holiness the Je Khenpo presided over the Pal Yeshey Gonpo Lhamdral Sum Tsogkhor ceremony at Kuenselphodrang on December 4 following the five-day Menlha Drubchen.',
                'dzongkha_summary' => 'རང་ཟླ་ ༡༠ པའི་ཚེས་ ༢༥ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༤ ལུ་ སྐྱབས་རྗེ་རྗེ་མཁན་རིན་པོ་ཆེ་མཆོག་ དབུ་བཞུགས་ཐོག་ལས་ ཀུན་གསལ་ཕོ་བྲང་ལུ་ དཔལ་ཡེ་ཤེས་མགོན་པོ་ལྕམ་དྲལ་གསུམ་ལུ་ ཚོགས་འཁོར་རྒྱས་པ་ ཕུལ་གནང་ནུག།',
            ],
            [
                'match_dz_like' => '%འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་%',
                'date' => '2026-12-06',
                'title' => 'His Majesty Presides Over Groundbreaking of Royal Bhutan Club Golf Course in Gelephu',
                'dzongkha_title' => 'མི་དབང་མངའ་ཞབས་མཆོག་གིས་ དགེ་ལེགས་ཕུག་ལུ་ འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་དོན་ལས་ ས་བསླང་རྟེན་འབྲེལ་ནང་ དབུ་བཞུགས་མཛད་གནང་ཡོདཔ།',
                'summary' => 'His Majesty The King presided over the Sabslang Tendrel groundbreaking on November 28 for the 18-hole, 270-acre Royal Bhutan Club golf course at Gelephu Mindfulness City.',
                'dzongkha_summary' => 'སྤྱི་ཟླ་ ༡༡ པའི་ཚེས་ ༢༨ ལུ་ མི་དབང་མངའ་བདག་རིན་པོ་ཆེ་མཆོག་གིས་ དགེ་ལེགས་ཕུག་དྲན་ཤེས་ཁྲོམ་ཚོགས་ནང་ ས་ཆ་ཨེ་ཀར་ ༢༧༠ གི་ནང་ ས་དོང་ ༡༨ ཡོད་མི་ འབྲུག་རྒྱལ་འཛིན་རྒྱལ་ཁབ་ཀྱི་ ཚོགས་ཕྲན་དོན་ལུ་ ས་བསླང་རྟེན་འབྲེལ་ནང་ དབུ་བཞུགས་མཛད་གནང་ནུག།',
            ],
            [
                'match_dz_like' => '%འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག%',
                'date' => '2026-12-06',
                'title' => 'Finance Minister Tables 7th Pay Commission Pay Revision Bill 2026 in National Assembly',
                'dzongkha_title' => 'འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ཆེན་མོའི་ནང་ཕུལ་ཡོདཔ།',
                'summary' => 'The Finance Minister tabled the Seventh Pay Commission Pay Revision Bill 2026 alongside the FY 2026–27 Supplementary Budget on December 3, proposing a 17.5% basic pay raise and targeted 25–50% adjustments effective January 1, 2027.',
                'dzongkha_summary' => 'སྤྱི་ལོ་ ༢༠༢༦ སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༣ ལུ་ དངུལ་རྩིས་བློན་པོ་གིས་ དངུལ་ཕོགས་ལྷན་ཚོགས་བདུན་པའི་ འབྲུག་གི་དངུལ་ཕོགས་བསྐྱར་བཟོའི་ དཔྱད་ཡིག་ ༢༠༢༦ ཅན་མ་དེ་ རྒྱལ་ཡོངས་ཚོགས་འདུ་ཆེན་མོའི་ནང་ གསལ་བཤད་ཕུལ་ཡི།',
            ],
            [
                'match_dz_like' => '%ཀུན་གསལ་ཕོ་བྲ%སྟོན་པ%',
                'date' => '2026-11-15',
                'title' => 'Great Buddha Dordenma Statue Regilded & Consecrated at Kuenselphodrang',
                'dzongkha_title' => 'ཀུན་གསལ་ཕོ་བྲང་གི་ སྟོན་པ་རྡོར་གདན་མའི་སྐུ་འདྲ་ གསེར་ཞལ་གསར་འདོན་དང་རབ་གནས་གནང་ཡོདཔ།',
                'summary' => 'The sacred Great Buddha Dordenma statue at Kuenselphodrang was regilded and consecrated on November 11 to commemorate the 70th Birth Anniversary cycle of His Majesty the Fourth Druk Gyalpo.',
                'dzongkha_summary' => 'སྤྱི་ཟླ་ ༡༡ པའི་ཚེས་ ༡༡ ལུ་ མི་དབང་འབྲུག་རྒྱལ་བཞི་པའི་འཁྲུངས་སྐར་དུས་སྟོན་དང་འབྲེལ་ཏེ་ ཀུན་གསལ་ཕོ་བྲང་གི་ སྟོན་པ་རྡོར་གདན་མའི་སྐུ་འདྲ་ གསེར་ཞལ་གསར་འདོན་དང་རབ་གནས་གནང་ཡོདཔ།',
            ],
            [
                'match_dz_like' => '%ཐིམ་ཕུ་ལུ་ འཁོར་ལམ་ལེགས་སྒྱུར་%',
                'date' => '2026-12-06',
                'title' => 'Groundbreaking Held for Nu. 748.655M 5.3-km Thimphu Road Improvement & Safety Project',
                'dzongkha_title' => 'ཐིམ་ཕུ་ལུ་ འཁོར་ལམ་ལེགས་སྒྱུར་དང་ འགྲུལ་བསྐྱོད་ཉེན་སྲུང་གི་ མདུན་བསྐྱོད་ལས་དོན།',
                'summary' => 'The Ministry of Infrastructure and Transport, Thimphu Thromde, Thimphu Dzongkhag, and the Indian Embassy held the groundbreaking on December 2 for the Nu. 748.655 million 5.3-km road improvement corridor contracted to Rigsar Construction.',
                'dzongkha_summary' => 'སྤྱི་ཟླ་ ༡༢ པའི་ཚེས་ ༢ ལུ་ གཞི་རྟེན་མཁོ་ཆས་དང་ སྐྱེལ་འདྲེན་ལྷན་ཁག་གིས་ ཐིམ་ཕུ་ཁྲོམ་སྡེ་དང་ འབྲུག་བཞུགས་རྒྱ་གར་གཞུང་ཚབ་ཀྱི་ཡིག་ཚང་ཚུ་མཉམ་འབྲེལ་ཐོག་ལས་ དངུལ་ཀྲམ་ས་ཡ་ ༧༤༨.༦༥༥ གནས་མི་ འཁོར་ལམ་ཀི་ལོ་མི་ཊར་ ༥.༣ ལེགས་སྒྱུར་གྱི་ ས་བསླང་རྟེན་འབྲེལ་འགོ་འདྲེན་འཐབ་ཡོདཔ་ཨིན་པས།',
            ],
        ];

        foreach ($liveFixes as $fix) {
            News::where('dzongkha_title', 'LIKE', $fix['match_dz_like'])
                ->orWhere('title', 'LIKE', $fix['match_dz_like'])
                ->get()
                ->each(function ($row) use ($fix) {
                    $row->date = $fix['date'];
                    $row->title = $fix['title'];
                    $row->dzongkha_title = $fix['dzongkha_title'];
                    $row->summary = $fix['summary'];
                    $row->dzongkha_summary = $fix['dzongkha_summary'];
                    $row->translation_reviewed = 1;
                    if (preg_match('/[\x{0F00}-\x{0FFF}]/u', (string) $row->description)) {
                        $row->description = '<p>' . e($fix['summary']) . '</p>';
                    }
                    $row->save();
                });
        }

        // 3. Upsert all 5 real PDF e-Paper Editions (and deactivate old stub e-papers)
        Epaper::where('pdf_path', 'NOT LIKE', '%gyalchi-sarshog-%')
            ->orWhereNull('pdf_path')
            ->update(['status' => false]);

        $realEpapers = [
            [
                'edition_date' => '2026-12-06',
                'title' => 'Gyalchi Sarshog — Issue 47 (06 Dec 2026)',
                'dzongkha_title' => 'རྒྱལ་སྤྱི་གསར་ཤོག། • ཐོན་རིམ་ ༤༧ པ། (སྤྱི་ཟླ་ ༡༢ ཚེས་ ༦)',
                'edition_label' => 'ISSUE 47',
                'pages_count' => 8,
                'language_label' => 'Dzongkha & English',
                'summary' => 'Pay Revision Bill 2026 & Full Schedules, Gonpo Stongtshog at Kuenselphodrang, Jabmi (Amendment) Bill, Royal Bhutan Club Golf Course Groundbreaking in GMC, Norway Envoy, BITS Phase 2, BHPL & BRO Tenders, World Wire.',
                'pdf_path' => 'public/uploads/epapers/gyalchi-sarshog-2026-12-06.pdf',
                'cover_image' => 'public/uploads/images/gyalchi/2026-12-06/p01_1.webp',
                'is_featured' => true,
            ],
            [
                'edition_date' => '2026-11-29',
                'title' => 'Gyalchi Sarshog — Issue 46 (29 Nov 2026)',
                'dzongkha_title' => 'རྒྱལ་སྤྱི་གསར་ཤོག། • ཐོན་རིམ་ ༤༦ པ། (སྤྱི་ཟླ་ ༡༡ ཚེས་ ༢༩)',
                'edition_label' => 'ISSUE 46',
                'pages_count' => 8,
                'language_label' => 'Dzongkha & English',
                'summary' => 'Menlha Drubchen, Tobacco Control Amendment Bill 2026, Royal Appointments (Ambassadors & Dzongdags), Queen Mother Workplace SOP, PM GLOF Taskforce, RMA New Cotton Banknotes, Marriage Bill, RICB & BRO Notices.',
                'pdf_path' => 'public/uploads/epapers/gyalchi-sarshog-2026-11-29.pdf',
                'cover_image' => 'public/uploads/images/gyalchi/2026-11-29/p01_1.webp',
                'is_featured' => false,
            ],
            [
                'edition_date' => '2026-11-15',
                'title' => 'Gyalchi Sarshog — Issue 44 (15 Nov 2026)',
                'dzongkha_title' => 'རྒྱལ་སྤྱི་གསར་ཤོག། • ཐོན་རིམ་ ༤༤ པ། (སྤྱི་ཟླ་ ༡༡ ཚེས་ ༡༥)',
                'edition_label' => 'ISSUE 44',
                'pages_count' => 8,
                'language_label' => 'Dzongkha & English',
                'summary' => 'Buddha Dordenma Regilding, Motithang HSS 50th Golden Jubilee, 4th Parliament 6th Session & Speaker Address, Lunana High-Risk Glacial Lakes Royal Inspection, Bhutan–Australia Air Services MoU, DGPC Tenders.',
                'pdf_path' => 'public/uploads/epapers/gyalchi-sarshog-2026-11-15.pdf',
                'cover_image' => 'public/uploads/images/gyalchi/2026-11-15/p01_2.webp',
                'is_featured' => false,
            ],
            [
                'edition_date' => '2026-11-08',
                'title' => 'Gyalchi Sarshog — Issue 43 (08 Nov 2026)',
                'dzongkha_title' => 'རྒྱལ་སྤྱི་གསར་ཤོག། • ཐོན་རིམ་ ༤༣ པ། (སྤྱི་ཟླ་ ༡༡ ཚེས་ ༨)',
                'edition_label' => 'ISSUE 43',
                'pages_count' => 8,
                'language_label' => 'Dzongkha & English',
                'summary' => 'Guinness World Record 108 Jangchub Chortens Built in 8 Hours 54 Seconds, Royal Charter of Gelephu Central Bank, His Majesty’s Complete Royal Address, Bhutan–Lao PDR Ties (94th Partner), GMCA Education & Energy MoUs.',
                'pdf_path' => 'public/uploads/epapers/gyalchi-sarshog-2026-11-08.pdf',
                'cover_image' => 'public/uploads/images/gyalchi/2026-11-08/p01_1.webp',
                'is_featured' => false,
            ],
            [
                'edition_date' => '2026-11-01',
                'title' => 'Gyalchi Sarshog — Issue 42 Special 16-Page Edition (01 Nov 2026)',
                'dzongkha_title' => 'རྒྱལ་སྤྱི་གསར་ཤོག། • ཐོན་རིམ་ ༤༢ པ། (སྤྱི་ཟླ་ ༡༡ ཚེས་ ༡)',
                'edition_label' => 'ISSUE 42 • 16P',
                'pages_count' => 16,
                'language_label' => 'Dzongkha & English',
                'summary' => '16-Page Special 108 Jangchub Chortens Edition: Royal Arrival in Gelephu, 17th Karmapa & Ganden Tripa Visits, Shingthaphu Laya GLOF Flood, 18th Coronation Anniversary, Thailand PM & Indian Minister Visits, Lhabab Duechen, Bird Festival, 108 Chortens National Tributes.',
                'pdf_path' => 'public/uploads/epapers/gyalchi-sarshog-2026-11-01.pdf',
                'cover_image' => 'public/uploads/images/gyalchi/2026-11-01/p01_1.webp',
                'is_featured' => false,
            ],
        ];

        foreach ($realEpapers as $epData) {
            Epaper::updateOrCreate(
                ['edition_date' => $epData['edition_date']],
                array_merge($epData, ['status' => true])
            );
        }

        // 4. Deactivate stale synthetic BhutanNewsroomSeeder demo posts and outdated Nov digests,
        //    then upsert all individual dated stories across all 5 Gyalchi Sarshog PDF editions.
        //    Note: JSON-encoded image paths escape slashes (\/), so inspect decoded paths in PHP.
        $articles = require __DIR__ . '/data/gyalchi_editions_data.php';

        $seededTitles = array_values(array_unique(array_map(
            fn ($row) => mb_substr(trim($row['title']), 0, 250),
            $articles
        )));
        $editionDates = ['2026-11-01', '2026-11-08', '2026-11-15', '2026-11-29', '2026-12-06'];

        $staleIds = [];
        foreach (News::where('status', 1)->select('id', 'date', 'title', 'image')->get() as $existingRow) {
            $rawImg = (string) ($existingRow->image ?? '');
            $decoded = json_decode($rawImg, true);
            $imgPath = is_array($decoded) && ! empty($decoded) ? (string) $decoded[0] : stripslashes($rawImg);

            if (str_contains($imgPath, 'newsimages/')) {
                continue;
            }
            $isFakeBhutanDemo = str_contains($imgPath, 'uploads/images/bhutan/');
            $isOldMergedDigest = str_contains($imgPath, 'uploads/images/gyalchi/')
                && in_array($existingRow->date, $editionDates, true)
                && ! in_array($existingRow->title, $seededTitles, true);

            if ($isFakeBhutanDemo || $isOldMergedDigest) {
                $staleIds[] = $existingRow->id;
            }
        }
        if (! empty($staleIds)) {
            News::whereIn('id', $staleIds)->update(['status' => 0]);
        }

        foreach ($articles as $idx => $item) {
            $subId = $resolveSub($item['cat']);
            $cleanDzTitle = mb_substr(drukSanitizeDzongkhaText($item['dzongkha_title']), 0, 250);
            $cleanTitle = mb_substr(trim($item['title']), 0, 250);
            $cleanSummary = mb_substr(trim($item['summary']), 0, 250);
            $cleanTags = rtrim(mb_substr(trim($item['tags']), 0, 240), ', ');

            $matches = News::where('title', $cleanTitle)
                ->orWhere(function ($q) use ($cleanDzTitle) {
                    if ($cleanDzTitle !== '') {
                        $q->where('dzongkha_title', $cleanDzTitle);
                    }
                })
                ->orderByDesc('id')
                ->get();

            // Prefer preserving custom user-uploaded newsimages/* rows if present (e.g. #149-#151)
            $existing = $matches->first(fn ($m) => ! empty($m->image) && str_contains($m->image, 'newsimages/'))
                ?? $matches->first();

            if ($matches->count() > 1 && $existing) {
                foreach ($matches as $dup) {
                    if ($dup->id !== $existing->id) {
                        $dup->update(['status' => 0]);
                    }
                }
            }

            // Preserve custom user-uploaded news images (public/uploads/images/newsimages/...) if already present on VPS
            $imageValue = json_encode([$item['image']]);
            if ($existing && ! empty($existing->image) && str_contains($existing->image, 'newsimages/')) {
                $imageValue = $existing->image;
            }

            $payload = [
                'subcategory_id' => $subId,
                'title' => $cleanTitle,
                'dzongkha_title' => $cleanDzTitle,
                'summary' => $cleanSummary,
                'dzongkha_summary' => drukSanitizeDzongkhaText($item['dzongkha_summary']),
                'description' => $item['description'],
                'dzongkha_description' => drukSanitizeDzongkhaText($item['dzongkha_description']),
                'status' => 1,
                'translation_reviewed' => 1,
                'breaking_news' => ! empty($item['breaking']) ? 1 : 0,
                'date' => $item['date'],
                'location' => mb_substr(trim($item['location']), 0, 250),
                'tags' => $cleanTags,
                'speciality_id' => $specId,
                'reporter_id' => $userId,
                'image' => $imageValue,
                'user_id' => $userId,
                'meta_keyword' => mb_substr(trim($item['tags']), 0, 250),
                'meta_description' => $item['summary'],
                'viewers' => $existing ? $existing->viewers : ($item['views'] ?? (2400 + (($idx * 173) % 4500))),
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                News::create($payload);
            }
        }

        // 5. Ensure Reader Poll options carry Dzongkha labels too & Poll #1 is active
        $activePoll = Poll::with('options')->where('is_active', true)->latest('id')->first()
            ?: Poll::with('options')->latest('id')->first();
        if ($activePoll) {
            if (! $activePoll->is_active) {
                $activePoll->update(['is_active' => true]);
            }
            $pollDzDefaults = [
                'Valley walks & heritage trails' => 'རང་ལུགས་ལམ་འགྲུལ་དང་སྲོལ་རྒྱུན་ས་ཁོངས།',
                'Local food & family kitchens' => 'རང་ལུགས་བཟའ་བཏུང་དང་ཁྱིམ་ཚང་ཐབ་ཚང་།',
                'Arts, books & young makers' => 'སྒྱུ་རྩལ་དང་ཀི་དེབ་ དེ་ལས་ན་གཞོན་ལག་ཤེས་པ།',
                'Digital & Print e-Paper Coverage' => 'གློག་རིག་དང་དཔར་སྐྲུན་ཚགས་པར་གནས་ཚུལ།',
                'Parliament, Pay Revision & Civic Policy' => 'སྤྱི་ཚོགས་དང་དངུལ་ཕོགས་སྲིད་བྱུས།',
                'Gelephu Mindfulness City & Economy' => 'དགེ་ལེགས་ཕུག་དྲན་ཤེས་ཁྲོམ་ཚོགས་དང་དཔལ་འབྱོར།',
                'Dzongkhag & Rural Infrastructure' => 'རྫོང་ཁག་དང་གཡུས་ཚན་ཡར་རྒྱས།',
            ];
            foreach ($activePoll->options as $opt) {
                if (empty($opt->dzongkha_label) || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', (string) $opt->dzongkha_label)) {
                    $opt->dzongkha_label = $pollDzDefaults[$opt->label] ?? $opt->label;
                    $opt->save();
                }
            }
        }

        // 6. Seed default 100% dynamic Homepage Builder settings
        $hpDefaults = [
            'edition_volume' => ['ལོ་ངོ་ ༡༦ པའི་ཐོན་རིམ་ ༤༧ པ། • Vol. 16, Issue 47', 'masthead'],
            'masthead_dz' => ['རྒྱལ་སྤྱི་གསར་ཤོག།', 'masthead'],
            'masthead_en' => ['GYALCHI SARSHOG', 'masthead'],
            'enable_hero_command' => ['1', 'features'],
            'enable_markets_box' => ['1', 'features'],
            'enable_today_news' => ['1', 'features'],
            'enable_edition_pills' => ['1', 'features'],
            'enable_desks_showcase' => ['1', 'features'],
            'enable_opinion_poll' => ['1', 'features'],
            'enable_valley_weather' => ['1', 'features'],
            'enable_archive_section' => ['1', 'features'],
            'nav_show_gallery' => ['1', 'features'],
            'nav_show_archive' => ['1', 'features'],
            'nav_show_contact' => ['1', 'features'],
            'nav_show_epaper' => ['1', 'features'],
            'nav_show_live' => ['1', 'features'],
            'home_sections_order' => ['hero_command,advertisers,today_news,desks,opinion_poll,video_cinema,epaper,archive', 'homepage'],
            'home_today_filter_slugs' => ['special-news,national-news,world-news,english-news', 'homepage'],
            'home_today_count' => ['15', 'homepage'],
            'home_edition_dates_count' => ['5', 'homepage'],
            'home_per_edition_count' => ['12', 'homepage'],
            'archive_quick_dates' => ['auto', 'homepage'],
            'archive_months' => ['December,November,October', 'homepage'],
            'archive_years' => ['2026,2025', 'homepage'],
        ];
        foreach ($hpDefaults as $k => [$val, $grp]) {
            NewsroomSetting::firstOrCreate(['key' => $k], ['value' => $val, 'group_name' => $grp]);
        }
        NewsroomSetting::where('key', 'edition_volume')->update(['value' => 'ལོ་ངོ་ ༡༦ པའི་ཐོན་རིམ་ ༤༧ པ། • Vol. 16, Issue 47']);
        NewsroomSetting::where('key', 'home_today_count')->update(['value' => '15']);
        NewsroomSetting::where('key', 'masthead_dz')
            ->whereIn('value', ['འབྲུག་གི་གནས་ཚུལ།', 'རྒྱལ་སྤྱི་གསར་ཤོག། • འབྲུག་གི་གནས་ཚུལ།'])
            ->update(['value' => 'རྒྱལ་སྤྱི་གསར་ཤོག།']);
        NewsroomSetting::where('key', 'masthead_en')
            ->whereIn('value', ['DRUK GI KHABAR', 'GYALCHI SARSHOG • DRUK GI KHABAR'])
            ->update(['value' => 'GYALCHI SARSHOG']);
    }
}
