<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BhutanEvent;
use App\Models\Epaper;
use App\Models\EpaperSubscription;
use App\Models\News;
use App\Models\Newscategory;
use App\Models\Newscomment;
use App\Models\NewsroomAuditLog;
use App\Models\NewsroomNotification;
use App\Models\NewsroomSetting;
use App\Models\NewsTip;
use App\Models\Permission;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DrukNewsroomController extends Controller
{
    public function settingsIndex()
    {
        $settingsMap = newsroomSettingsAll();
        $categoriesList = Newscategory::where('type', 'news')->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.pages.newsroom.settings', compact('settingsMap', 'categoriesList'));
    }

    public function settingsUpdate(Request $request)
    {
        $keys = [
            'masthead_dz', 'masthead_en', 'tagline_en', 'tagline_dz',
            'masthead_location', 'edition_volume', 'sunrise_time',
            'glance_forest_stat',
            'weather_thimphu', 'weather_paro', 'weather_punakha',
            'weather_bumthang', 'weather_condition',
            'rate_usd', 'rate_inr', 'rate_eur',
            'editor_name', 'editor_role', 'editor_role_dz', 'editor_initial',
            'opinion_kicker_en', 'opinion_kicker_dz',
            'editor_title', 'editor_title_dz',
            'editor_quote', 'editor_quote_dz',
            'editor_body', 'editor_body_dz',
            'footer_col4_mode', 'footer_fb_title_en', 'footer_fb_title_dz',
            'footer_fb_page_name', 'footer_fb_handle', 'footer_fb_page_url', 'footer_fb_posts_count',
            'home_desk_1_cat', 'home_desk_2_cat', 'home_desk_3_cat', 'home_desk_4_cat',
            'about_headline', 'about_mission', 'about_bureaus_note',
            'article_takeaways_label', 'article_share_label',
            'article_newsletter_title', 'article_newsletter_desc',
            'top_sponsor_kicker', 'top_sponsor_title', 'top_sponsor_subtitle',
            'bottom_sponsor_1_title', 'bottom_sponsor_1_desc',
            'bottom_sponsor_2_title', 'bottom_sponsor_2_desc',
        ];

        $groupMap = [
            'weather_' => 'weather',
            'rate_' => 'weather',
            'editor_' => 'editorial',
            'opinion_' => 'editorial',
            'home_desk_' => 'editorial',
            'about_' => 'editorial',
            'footer_' => 'homepage',
            'article_' => 'article',
            'top_sponsor_' => 'sponsor',
            'bottom_sponsor_' => 'sponsor',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                $group = 'masthead';
                foreach ($groupMap as $prefix => $g) {
                    if (str_starts_with($key, $prefix)) {
                        $group = $g;
                        break;
                    }
                }
                NewsroomSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => (string) $request->input($key), 'group_name' => $group]
                );
            }
        }

        if ($request->hasFile('masthead_banner_image')) {
            $request->validate([
                'masthead_banner_image' => 'image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            ]);
            $dir = base_path('public/uploads/images/gyalchi');
            File::ensureDirectoryExists($dir);
            $file = $request->file('masthead_banner_image');
            $name = 'masthead_banner_' . date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            NewsroomSetting::updateOrCreate(
                ['key' => 'masthead_banner_image'],
                ['value' => 'public/uploads/images/gyalchi/' . $name, 'group_name' => 'masthead']
            );
        }

        NewsroomSetting::updateOrCreate(
            ['key' => 'masthead_use_image_banner'],
            ['value' => $request->boolean('masthead_use_image_banner') ? '1' : '0', 'group_name' => 'features']
        );

        NewsroomSetting::updateOrCreate(
            ['key' => 'rate_auto_sync'],
            ['value' => $request->boolean('rate_auto_sync', true) ? '1' : '0', 'group_name' => 'weather']
        );

        if ($request->boolean('rate_auto_sync', true)) {
            liveCurrencyRates(true);
        }

        newsroomSettingsAll(true);
        recordNewsroomAudit('newsroom.settings_updated', 'NewsroomSetting', 'all', 'Updated Druk Gi Khabar masthead, weather & editor content');
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.settings');
    }

    public function homepageIndex()
    {
        $settingsMap = newsroomSettingsAll();
        $categoriesList = Newscategory::where('type', 'news')->orderBy('sort_order')->orderBy('id')->get();
        $activeArticles = News::where('status', 1)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->select('id', 'title', 'dzongkha_title', 'date')
            ->limit(100)
            ->get();
        $sectionOrder = homeSectionOrder();

        return view('admin.pages.newsroom.homepage', compact('settingsMap', 'categoriesList', 'activeArticles', 'sectionOrder'));
    }

    public function homepageUpdate(Request $request)
    {
        $featureToggles = [
            'enable_breaking_ticker',
            'enable_hero_command',
            'enable_markets_box',
            'enable_visual_stories',
            'enable_today_news',
            'enable_edition_pills',
            'enable_desks_showcase',
            'enable_opinion_poll',
            'enable_reader_polls',
            'enable_valley_weather',
            'enable_live_video',
            'enable_epaper_section',
            'enable_archive_section',
            'enable_newsletter',
            'enable_footer_facebook',
            'footer_fb_embed_enabled',
            'rate_auto_sync',
            'nav_show_aboutus',
            'nav_show_gallery',
            'nav_show_archive',
            'nav_show_contact',
            'nav_show_epaper',
            'nav_show_live',
        ];

        foreach ($featureToggles as $toggleKey) {
            NewsroomSetting::updateOrCreate(
                ['key' => $toggleKey],
                ['value' => $request->boolean($toggleKey) ? '1' : '0', 'group_name' => 'features']
            );
        }

        // Section ordering from numeric rank inputs
        $sectionKeys = [
            'hero_command',
            'advertisers',
            'today_news',
            'desks',
            'opinion_poll',
            'video_cinema',
            'epaper',
            'archive',
        ];
        $orderInput = $request->input('section_order', []);
        if (is_array($orderInput)) {
            $ranked = [];
            foreach ($sectionKeys as $idx => $sKey) {
                $ranked[] = [
                    'key' => $sKey,
                    'rank' => (int) ($orderInput[$sKey] ?? (($idx + 1) * 10)),
                    'idx' => $idx,
                ];
            }
            usort($ranked, fn ($a, $b) => [$a['rank'], $a['idx']] <=> [$b['rank'], $b['idx']]);
            NewsroomSetting::updateOrCreate(
                ['key' => 'home_sections_order'],
                ['value' => implode(',', array_column($ranked, 'key')), 'group_name' => 'homepage']
            );
        }

        // Today's News filter category slugs
        if ($request->has('today_filter_slugs_submitted')) {
            $slugs = array_values(array_filter(array_map('trim', (array) $request->input('today_filter_slugs', []))));
            NewsroomSetting::updateOrCreate(
                ['key' => 'home_today_filter_slugs'],
                ['value' => implode(',', $slugs), 'group_name' => 'homepage']
            );
        }

        $textKeys = [
            'home_pinned_hero_id',
            'home_subtiles_count', 'home_wire_count', 'home_updates_count', 'home_popular_count',
            'home_today_count', 'home_edition_dates_count', 'home_per_edition_count', 'home_desk_items_count', 'home_video_grid_count', 'home_epaper_count',
            'nav_category_limit',
            'home_desk_1_cat', 'home_desk_2_cat', 'home_desk_3_cat', 'home_desk_4_cat', 'home_desk_5_cat', 'home_desk_6_cat',
            'label_breaking_en', 'label_breaking_dz',
            'label_hero_read_en', 'label_hero_read_dz',
            'label_wire_en', 'label_wire_dz',
            'label_updates_en', 'label_updates_dz',
            'label_markets_en', 'label_markets_dz',
            'rate_usd_label', 'rate_inr_label', 'rate_eur_label',
            'label_advertisers_kicker_en', 'label_advertisers_kicker_dz',
            'label_advertisers_title_en', 'label_advertisers_title_dz',
            'label_today_kicker_en', 'label_today_kicker_dz',
            'label_today_title_en', 'label_today_title_dz',
            'label_all_stories_en', 'label_all_stories_dz',
            'label_all_editions_en', 'label_all_editions_dz',
            'label_all_categories_en', 'label_all_categories_dz',
            'label_weather_title_en', 'label_weather_title_dz',
            'label_weather_thimphu_dz', 'label_weather_paro_dz', 'label_weather_punakha_dz', 'label_weather_bumthang_dz',
            'label_video_kicker_en', 'label_video_kicker_dz',
            'label_video_title_en', 'label_video_title_dz',
            'label_video_badge_en', 'label_video_badge_dz',
            'label_epaper_kicker_en', 'label_epaper_kicker_dz',
            'label_epaper_title_en', 'label_epaper_title_dz',
            'label_archive_kicker_en', 'label_archive_kicker_dz',
            'label_archive_title_en', 'label_archive_title_dz',
            'label_archive_btn_en', 'label_archive_btn_dz',
            'archive_months', 'archive_years', 'archive_quick_dates',
            'masthead_date_override', 'masthead_lang_badge_en', 'masthead_lang_badge_dz',
            'footer_desks_en', 'footer_desks_dz', 'footer_bureaus_en', 'footer_bureaus_dz',
            'footer_desc_dz', 'footer_newsletter_title_en', 'footer_newsletter_title_dz',
            'footer_newsletter_desc_en', 'footer_newsletter_desc_dz',
            'footer_col4_mode', 'footer_fb_title_en', 'footer_fb_title_dz',
            'footer_fb_page_name', 'footer_fb_handle', 'footer_fb_page_url', 'footer_fb_posts_count',
        ];

        foreach ($textKeys as $k) {
            if ($request->has($k)) {
                NewsroomSetting::updateOrCreate(
                    ['key' => $k],
                    ['value' => trim((string) $request->input($k, '')), 'group_name' => 'homepage']
                );
            }
        }

        if ($request->boolean('rate_auto_sync', false)) {
            liveCurrencyRates(true);
        }

        newsroomSettingsAll(true);
        recordNewsroomAudit('newsroom.homepage_updated', 'NewsroomSetting', 'homepage', 'Updated complete homepage layout, order, limits & bilingual labels');
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.homepage');
    }

    public function syncLiveRates()
    {
        NewsroomSetting::updateOrCreate(
            ['key' => 'rate_auto_sync'],
            ['value' => '1', 'group_name' => 'weather']
        );
        $rates = liveCurrencyRates(true);
        newsroomSettingsAll(true);
        recordNewsroomAudit('newsroom.rates_synced', 'NewsroomSetting', 'rates', 'Synced live FX rates: USD ' . $rates['usd'] . ', EUR ' . $rates['eur']);
        $this->setSuccess('Updated');
        return back()->with('success', 'Synced Live Currency Rates: USD ' . $rates['usd'] . ' • INR ' . $rates['inr'] . ' • EUR ' . $rates['eur']);
    }

    public function eventsIndex()
    {
        $events = BhutanEvent::orderBy('sort_order')->orderByDesc('id')->paginate(12);
        return view('admin.pages.newsroom.events', compact('events'));
    }

    public function eventsStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'day_label' => 'required|string|max:10',
            'month_label' => 'required|string|max:15',
            'year_label' => 'nullable|string|max:10',
            'location' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer',
        ]);

        $data['month_label'] = strtoupper($data['month_label']);
        $data['is_featured'] = $request->boolean('is_featured', true);
        $data['status'] = $request->boolean('status', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $event = BhutanEvent::create($data);
        recordNewsroomAudit('event.created', 'BhutanEvent', $event->id, 'Created event: ' . $event->title);
        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.events');
    }

    public function eventsUpdate(Request $request, BhutanEvent $event)
    {
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'day_label' => 'required|string|max:10',
            'month_label' => 'required|string|max:15',
            'year_label' => 'nullable|string|max:10',
            'location' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer',
        ]);

        $data['month_label'] = strtoupper($data['month_label']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['status'] = $request->boolean('status');

        $event->update($data);
        recordNewsroomAudit('event.updated', 'BhutanEvent', $event->id, 'Updated event: ' . $event->title);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.events');
    }

    public function eventsDestroy(BhutanEvent $event)
    {
        recordNewsroomAudit('event.deleted', 'BhutanEvent', $event->id, 'Deleted event: ' . $event->title);
        $event->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.events');
    }

    public function pollsIndex()
    {
        $polls = Poll::with('options')->orderByDesc('id')->paginate(10);
        return view('admin.pages.newsroom.polls', compact('polls'));
    }

    public function pollsStore(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'dzongkha_question' => 'nullable|string|max:255',
            'kicker' => 'nullable|string|max:80',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:180',
            'options_dz' => 'nullable|array',
            'options_dz.*' => 'nullable|string|max:180',
        ]);

        DB::transaction(function () use ($request) {
            if ($request->boolean('is_active', true)) {
                Poll::query()->update(['is_active' => false]);
            }

            $dzQuestion = trim((string) $request->dzongkha_question);
            if ($dzQuestion === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzQuestion)) {
                $dzQuestion = drukAutoTranslate($request->question, 'dz');
            }

            $poll = Poll::create([
                'kicker' => $request->input('kicker') ?: 'READER POLL',
                'question' => $request->question,
                'dzongkha_question' => $dzQuestion,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $dzOpts = array_values((array) $request->input('options_dz', []));
            $idxCounter = 0;
            foreach ((array) $request->options as $origIdx => $label) {
                $cleanLabel = trim((string) $label);
                if ($cleanLabel === '') {
                    continue;
                }
                $idxCounter++;
                $dzLabel = trim((string) ($dzOpts[$origIdx] ?? ''));
                if ($dzLabel === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzLabel)) {
                    $dzLabel = drukAutoTranslate($cleanLabel, 'dz');
                }
                PollOption::create([
                    'poll_id' => $poll->id,
                    'label' => $cleanLabel,
                    'dzongkha_label' => $dzLabel !== '' ? drukSanitizeDzongkhaText($dzLabel) : null,
                    'votes_count' => 0,
                    'sort_order' => $idxCounter,
                ]);
            }

            recordNewsroomAudit('poll.created', 'Poll', $poll->id, 'Created poll: ' . $poll->question);
        });

        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.polls');
    }

    public function pollsActivate(Poll $poll)
    {
        Poll::query()->update(['is_active' => false]);
        $poll->update(['is_active' => true]);
        recordNewsroomAudit('poll.activated', 'Poll', $poll->id, 'Set active reader poll: ' . $poll->question);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.polls');
    }

    public function pollsUpdate(Request $request, Poll $poll)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'dzongkha_question' => 'nullable|string|max:255',
            'kicker' => 'nullable|string|max:80',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:180',
            'options_dz' => 'nullable|array',
            'options_dz.*' => 'nullable|string|max:180',
        ]);

        DB::transaction(function () use ($request, $poll) {
            $dzQuestion = trim((string) $request->dzongkha_question);
            if ($dzQuestion === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzQuestion)) {
                $dzQuestion = drukAutoTranslate($request->question, 'dz');
            }

            $poll->update([
                'kicker' => $request->input('kicker') ?: 'READER POLL',
                'question' => $request->question,
                'dzongkha_question' => $dzQuestion,
            ]);

            $dzOptions = (array) $request->input('options_dz', []);
            if (is_array($request->options)) {
                foreach ($request->options as $optId => $optLabel) {
                    if (is_numeric($optId) && trim((string) $optLabel) !== '') {
                        $cleanOpt = trim((string) $optLabel);
                        $updateData = ['label' => $cleanOpt];
                        $dzVal = array_key_exists($optId, $dzOptions) ? trim((string) $dzOptions[$optId]) : '';
                        if ($dzVal === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzVal)) {
                            $dzVal = drukAutoTranslate($cleanOpt, 'dz');
                        }
                        $updateData['dzongkha_label'] = $dzVal !== '' ? drukSanitizeDzongkhaText($dzVal) : null;
                        PollOption::where('poll_id', $poll->id)
                            ->where('id', (int) $optId)
                            ->update($updateData);
                    }
                }
            }

            recordNewsroomAudit('poll.updated', 'Poll', $poll->id, 'Updated poll: ' . $poll->question);
        });

        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.polls');
    }

    public function pollsDestroy(Poll $poll)
    {
        recordNewsroomAudit('poll.deleted', 'Poll', $poll->id, 'Deleted poll: ' . $poll->question);
        $poll->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.polls');
    }

    public function epapersIndex()
    {
        $epapers = Epaper::orderByDesc('edition_date')->orderByDesc('id')->paginate(12);
        $subscriptions = EpaperSubscription::orderByDesc('id')->paginate(20, ['*'], 'sub_page');
        $settingsMap = newsroomSettingsAll();
        return view('admin.pages.newsroom.epapers', compact('epapers', 'subscriptions', 'settingsMap'));
    }

    public function epapersSettingsUpdate(Request $request)
    {
        $request->validate([
            'epaper_payment_qr_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'epaper_bank_account' => 'nullable|string|max:250',
            'epaper_qr_caption_en' => 'nullable|string|max:400',
            'epaper_qr_caption_dz' => 'nullable|string|max:400',
        ]);

        NewsroomSetting::updateOrCreate(
            ['key' => 'epaper_require_subscription'],
            ['value' => $request->boolean('epaper_require_subscription') ? '1' : '0', 'group_name' => 'epaper']
        );

        if ($request->boolean('reset_default_qr')) {
            NewsroomSetting::updateOrCreate(
                ['key' => 'epaper_payment_qr'],
                ['value' => 'public/uploads/images/gyalchi/default-payment-qr.svg', 'group_name' => 'epaper']
            );
        } elseif ($request->hasFile('epaper_payment_qr_file')) {
            $dir = base_path('public/uploads/images/epapers_qr');
            File::ensureDirectoryExists($dir);
            $oldQr = newsroomSetting('epaper_payment_qr', '');
            if ($oldQr && !str_starts_with($oldQr, 'public/uploads/images/gyalchi/') && File::exists(base_path($oldQr))) {
                File::delete(base_path($oldQr));
            }
            $file = $request->file('epaper_payment_qr_file');
            $name = 'qr_' . date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            NewsroomSetting::updateOrCreate(
                ['key' => 'epaper_payment_qr'],
                ['value' => 'public/uploads/images/epapers_qr/' . $name, 'group_name' => 'epaper']
            );
        }

        foreach (['epaper_plan_price', 'epaper_plan_name_en', 'epaper_plan_name_dz', 'epaper_payment_instructions_en', 'epaper_payment_instructions_dz', 'epaper_bank_account', 'epaper_qr_caption_en', 'epaper_qr_caption_dz'] as $k) {
            if ($request->has($k)) {
                NewsroomSetting::updateOrCreate(
                    ['key' => $k],
                    ['value' => trim((string) $request->input($k, '')), 'group_name' => 'epaper']
                );
            }
        }

        newsroomSettingsAll(true);
        recordNewsroomAudit('epaper.settings_updated', 'NewsroomSetting', 'epaper', 'Updated paid e-Paper subscription gate, QR & pricing');
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function epaperSubscriberStore(Request $request)
    {
        $validated = $request->validate([
            'subscriber_name' => 'required|string|max:160',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:60',
            'plan_name' => 'nullable|string|max:120',
            'amount_ngultrum' => 'nullable|integer|min:0',
            'payment_method' => 'nullable|string|max:80',
            'payment_reference' => 'nullable|string|max:160',
            'expires_at' => 'nullable|date',
            'status' => 'required|in:pending,active,expired,rejected',
        ]);

        $sub = EpaperSubscription::create([
            'subscriber_name' => trim($validated['subscriber_name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'plan_name' => ($validated['plan_name'] ?? '') ?: newsroomSetting('epaper_plan_name_en', 'Annual Digital e-Paper Subscription'),
            'amount_ngultrum' => (int) ($validated['amount_ngultrum'] ?? 500),
            'payment_method' => ($validated['payment_method'] ?? '') ?: 'Direct / Admin Added',
            'payment_reference' => trim((string) ($validated['payment_reference'] ?? '')) ?: ('ADMIN-' . date('YmdHis')),
            'status' => $validated['status'],
            'starts_at' => now()->toDateString(),
            'expires_at' => ($validated['expires_at'] ?? '') ?: now()->addYear()->toDateString(),
            'approved_by' => trim(auth()->user()->first_name . ' ' . auth()->user()->last_name),
        ]);

        recordNewsroomAudit('epaper_sub.created', 'EpaperSubscription', $sub->id, 'Added e-Paper subscriber: ' . $sub->email . ' (' . $sub->status . ')');
        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function epaperSubscriberUpdate(Request $request, EpaperSubscription $subscription)
    {
        $action = $request->input('quick_action', '');
        if ($action === 'activate') {
            $subscription->update([
                'status' => 'active',
                'starts_at' => $subscription->starts_at ?: now()->toDateString(),
                'expires_at' => $subscription->expires_at && $subscription->expires_at->isFuture()
                    ? $subscription->expires_at->toDateString()
                    : now()->addYear()->toDateString(),
                'approved_by' => trim(auth()->user()->first_name . ' ' . auth()->user()->last_name),
            ]);
        } elseif ($action === 'extend_year') {
            $base = $subscription->expires_at && $subscription->expires_at->isFuture() ? $subscription->expires_at : now();
            $subscription->update([
                'status' => 'active',
                'starts_at' => $subscription->starts_at ?: now()->toDateString(),
                'expires_at' => $base->copy()->addYear()->toDateString(),
                'approved_by' => trim(auth()->user()->first_name . ' ' . auth()->user()->last_name),
            ]);
        } elseif ($action === 'suspend') {
            $subscription->update(['status' => 'expired']);
        } elseif ($action === 'reject') {
            $subscription->update([
                'status' => 'rejected',
                'admin_notes' => trim((string) $request->input('admin_notes', 'Payment proof / Transaction ID could not be verified.')),
                'approved_by' => trim(auth()->user()->first_name . ' ' . auth()->user()->last_name),
            ]);
        } else {
            $validated = $request->validate([
                'status' => 'required|in:pending,active,expired,rejected',
                'expires_at' => 'nullable|date',
                'admin_notes' => 'nullable|string|max:1000',
            ]);
            $subscription->update([
                'status' => $validated['status'],
                'expires_at' => ($validated['expires_at'] ?? '') ?: $subscription->expires_at,
                'admin_notes' => $validated['admin_notes'] ?? $subscription->admin_notes,
                'approved_by' => trim(auth()->user()->first_name . ' ' . auth()->user()->last_name),
            ]);
        }

        if ($subscription->status === 'active') {
            createNewsroomNotification([
                'audience' => 'subscriber',
                'recipient_email' => $subscription->email,
                'category' => 'epaper_activated',
                'title' => 'Paid e-Paper Subscription Activated!',
                'dzongkha_title' => 'གློག་རིག་ཚགས་པར་མངགས་ཉོ་ཆོག་ཐམ་ཁ་ཕྱེ་ཡོད།',
                'message' => 'Your payment (TXN: ' . ($subscription->payment_reference ?: 'Verified') . ') is approved. Valid until ' . (optional($subscription->expires_at)->format('d M Y') ?: 'Unlimited') . '.',
                'action_url' => route('epaper.subscribe'),
            ]);
            if (Schema::hasTable('newsroom_notifications')) {
                NewsroomNotification::where('audience', 'admin')
                    ->where('category', 'epaper_request')
                    ->where('recipient_email', strtolower($subscription->email))
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        } elseif ($subscription->status === 'rejected') {
            createNewsroomNotification([
                'audience' => 'subscriber',
                'recipient_email' => $subscription->email,
                'category' => 'epaper_rejected',
                'title' => 'Payment Verification Update (Action Needed)',
                'dzongkha_title' => 'དངུལ་སྤྲོད་བརྟག་དཔྱད་བརྡ་འཕྲིན།',
                'message' => $subscription->admin_notes ?: 'Payment proof could not be verified. Please re-submit.',
                'action_url' => route('epaper.subscribe'),
            ]);
        }

        recordNewsroomAudit('epaper_sub.updated', 'EpaperSubscription', $subscription->id, 'Updated e-Paper subscriber #' . $subscription->id . ' status=' . $subscription->status);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function epaperSubscriberDestroy(EpaperSubscription $subscription)
    {
        if ($subscription->payment_screenshot && File::exists(base_path($subscription->payment_screenshot))) {
            File::delete(base_path($subscription->payment_screenshot));
        }
        recordNewsroomAudit('epaper_sub.deleted', 'EpaperSubscription', $subscription->id, 'Deleted subscriber: ' . $subscription->email);
        $subscription->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function epapersStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'edition_date' => 'required|date',
            'edition_label' => 'nullable|string|max:40',
            'pages_count' => 'required|integer|min:1|max:200',
            'language_label' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $dir = base_path('public/uploads/epapers');
            File::ensureDirectoryExists($dir);
            $name = 'epaper_' . date('Ymd_His') . '_' . Str::slug($validated['title']) . '.pdf';
            $request->file('pdf_file')->move($dir, $name);
            $pdfPath = 'public/uploads/epapers/' . $name;
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $dir = base_path('public/uploads/epapers');
            File::ensureDirectoryExists($dir);
            $name = 'cover_' . date('Ymd_His') . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move($dir, $name);
            $coverPath = 'public/uploads/epapers/' . $name;
        }

        $epaper = Epaper::create([
            'title' => $validated['title'],
            'dzongkha_title' => ($validated['dzongkha_title'] ?? '') ?: 'འབྲུག་གི་གནས་ཚུལ།',
            'edition_date' => $validated['edition_date'],
            'edition_label' => ($validated['edition_label'] ?? '') ?: 'TODAY',
            'pages_count' => $validated['pages_count'],
            'language_label' => ($validated['language_label'] ?? '') ?: 'Dzongkha & English',
            'summary' => $validated['summary'] ?? null,
            'pdf_path' => $pdfPath,
            'cover_image' => $coverPath,
            'is_featured' => $request->boolean('is_featured', false),
            'is_free' => $request->boolean('is_free', false),
            'status' => $request->boolean('status', true),
        ]);

        recordNewsroomAudit('epaper.created', 'Epaper', $epaper->id, 'Published e-Paper edition: ' . $epaper->title);
        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function epapersUpdate(Request $request, Epaper $epaper)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'edition_date' => 'required|date',
            'edition_label' => 'nullable|string|max:40',
            'pages_count' => 'required|integer|min:1|max:200',
            'language_label' => 'nullable|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($epaper->pdf_path && File::exists(base_path($epaper->pdf_path))) {
                File::delete(base_path($epaper->pdf_path));
            }
            $dir = base_path('public/uploads/epapers');
            File::ensureDirectoryExists($dir);
            $name = 'epaper_' . date('Ymd_His') . '_' . Str::slug($validated['title']) . '.pdf';
            $request->file('pdf_file')->move($dir, $name);
            $epaper->pdf_path = 'public/uploads/epapers/' . $name;
        }

        if ($request->hasFile('cover_image')) {
            if ($epaper->cover_image && ! str_starts_with($epaper->cover_image, 'public/uploads/images/bhutan/') && File::exists(base_path($epaper->cover_image))) {
                File::delete(base_path($epaper->cover_image));
            }
            $dir = base_path('public/uploads/epapers');
            File::ensureDirectoryExists($dir);
            $name = 'cover_' . date('Ymd_His') . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move($dir, $name);
            $epaper->cover_image = 'public/uploads/epapers/' . $name;
        }

        $epaper->title = $validated['title'];
        $epaper->dzongkha_title = ($validated['dzongkha_title'] ?? '') ?: 'འབྲུག་གི་གནས་ཚུལ།';
        $epaper->edition_date = $validated['edition_date'];
        $epaper->edition_label = ($validated['edition_label'] ?? '') ?: 'ARCHIVE';
        $epaper->pages_count = $validated['pages_count'];
        $epaper->language_label = ($validated['language_label'] ?? '') ?: 'Dzongkha & English';
        $epaper->summary = $validated['summary'] ?? $epaper->summary;
        $epaper->is_free = $request->boolean('is_free', false);
        $epaper->status = $request->boolean('status', true);
        $epaper->save();

        recordNewsroomAudit('epaper.updated', 'Epaper', $epaper->id, 'Updated e-Paper edition: ' . $epaper->title);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function commentsIndex()
    {
        $comments = Newscomment::leftJoin('news', 'newscomments.news_id', '=', 'news.id')
            ->select('newscomments.*', 'news.title as news_title')
            ->orderByDesc('newscomments.id')
            ->paginate(15);
        return view('admin.pages.newsroom.comments', compact('comments'));
    }

    public function commentsUpdate(Request $request, Newscomment $comment)
    {
        $validated = $request->validate([
            'status' => 'required|in:0,1',
            'editor_reply' => 'nullable|string|max:2000',
        ]);

        $reply = trim((string) ($validated['editor_reply'] ?? ''));
        $comment->status = (int) $validated['status'];
        $comment->editor_reply = $reply !== '' ? $reply : null;
        $comment->replied_by = $comment->editor_reply
            ? (trim(auth()->user()->first_name . ' ' . auth()->user()->last_name) . ' • ' . auth()->user()->roleLabel())
            : null;
        $comment->save();

        recordNewsroomAudit('comment.moderated', 'Newscomment', $comment->id, 'Status=' . $comment->status . ' on comment by ' . $comment->name);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.comments');
    }

    public function commentsDestroy(Newscomment $comment)
    {
        recordNewsroomAudit('comment.deleted', 'Newscomment', $comment->id, 'Deleted comment by ' . $comment->name);
        $comment->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.comments');
    }

    public function epapersDestroy(Epaper $epaper)
    {
        if ($epaper->pdf_path && File::exists(base_path($epaper->pdf_path))) {
            File::delete(base_path($epaper->pdf_path));
        }
        if ($epaper->cover_image && File::exists(base_path($epaper->cover_image))) {
            File::delete(base_path($epaper->cover_image));
        }
        recordNewsroomAudit('epaper.deleted', 'Epaper', $epaper->id, 'Deleted e-Paper edition: ' . $epaper->title);
        $epaper->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.epapers');
    }

    public function tipsIndex()
    {
        $tips = NewsTip::with('reporter')->orderByDesc('id')->paginate(15);
        $reporters = User::whereIn('user_type', ['0', '2', '3', '4'])->where('is_active', 1)->get();
        return view('admin.pages.newsroom.tips', compact('tips', 'reporters'));
    }

    public function tipsUpdate(Request $request, NewsTip $tip)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,reviewing,assigned,archived',
            'assigned_reporter_id' => 'nullable|integer|exists:users,id',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $tip->update($validated);
        recordNewsroomAudit('tip.updated', 'NewsTip', $tip->id, 'Marked news tip #' . $tip->id . ' as ' . $tip->status);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.tips');
    }

    public function tipsDestroy(NewsTip $tip)
    {
        recordNewsroomAudit('tip.deleted', 'NewsTip', $tip->id, 'Removed news tip #' . $tip->id);
        $tip->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.tips');
    }

    public function superControlIndex()
    {
        $settingsMap = newsroomSettingsAll();
        $users = User::with(['roles', 'permissions'])->orderByDesc('user_type')->orderBy('id')->get();
        $roles = Role::with('permissions')->orderBy('id')->get();
        $auditLogs = NewsroomAuditLog::orderByDesc('id')->limit(30)->get();

        $systemStats = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'total_news' => News::count(),
            'total_views' => (int) News::sum('viewers'),
            'total_categories' => Newscategory::where('type', 'news')->count(),
            'total_tips' => NewsTip::count(),
            'new_tips' => NewsTip::where('status', 'new')->count(),
            'total_epapers' => Epaper::count(),
            'total_events' => BhutanEvent::count(),
        ];

        return view('admin.pages.super.index', compact('settingsMap', 'users', 'roles', 'auditLogs', 'systemStats'));
    }

    public function superFeaturesUpdate(Request $request)
    {
        $toggles = [
            'enable_breaking_ticker',
            'enable_auto_translate',
            'enable_hero_command',
            'enable_markets_box',
            'enable_visual_stories',
            'enable_today_news',
            'enable_desks_showcase',
            'enable_opinion_poll',
            'enable_glance_strip',
            'enable_reader_polls',
            'enable_valley_weather',
            'enable_news_tips',
            'enable_epaper_section',
            'enable_live_video',
            'enable_archive_section',
            'enable_reader_comments',
            'enable_newsletter',
            'enable_footer_facebook',
            'rate_auto_sync',
            'enable_article_reading_tools',
            'enable_article_share',
            'enable_article_author_box',
            'enable_article_sidebar_widgets',
            'enable_article_more_stories',
            'enable_article_ads',
            'enable_article_cta_newsletter',
        ];

        foreach ($toggles as $key) {
            NewsroomSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->boolean($key) ? '1' : '0', 'group_name' => 'features']
            );
        }

        NewsroomSetting::updateOrCreate(
            ['key' => 'maintenance_banner'],
            ['value' => (string) $request->input('maintenance_banner', ''), 'group_name' => 'features']
        );

        newsroomSettingsAll(true);
        recordNewsroomAudit('super.features_updated', 'NewsroomSetting', 'features', 'Super Admin updated site-wide feature flags & announcement banner');
        $this->setSuccess('Updated');
        return redirect()->route('admin.super.control');
    }

    public function superUserRoleUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'user_type' => 'required|in:0,1,2,3,4',
            'is_active' => 'required|in:0,1',
            'bureau_location' => 'nullable|string|max:100',
            'beat_title' => 'nullable|string|max:120',
        ]);

        if ($user->id === auth()->id() && ((string) $validated['user_type'] !== '4' || (string) $validated['is_active'] !== '1')) {
            $this->setError('Cannot demote or deactivate your own Super Admin session.');
            return redirect()->route('admin.super.control');
        }

        $user->user_type = $validated['user_type'];
        $user->is_active = (int) $validated['is_active'];
        $user->bureau_location = ($validated['bureau_location'] ?? '') ?: 'Thimphu';
        $user->beat_title = ($validated['beat_title'] ?? '') ?: 'Staff';
        $user->save();

        $slugMap = [
            '4' => 'super-admin',
            '3' => 'admin',
            '2' => 'editor',
            '1' => 'accountent',
            '0' => 'reporter',
        ];
        $targetSlug = $slugMap[(string) $validated['user_type']] ?? 'reporter';
        $role = Role::where('slug', $targetSlug)->first();
        if ($role) {
            $user->roles()->sync([$role->id]);
        }

        recordNewsroomAudit('super.user_role_updated', 'User', $user->id, 'Set ' . $user->email . ' role=' . $targetSlug . ', active=' . $user->is_active);
        $this->setSuccess('Updated');
        return redirect()->route('admin.super.control');
    }

    public function superSystemAction(Request $request)
    {
        $action = $request->input('action');

        if ($action === 'clear_cache') {
            Artisan::call('optimize:clear');
            recordNewsroomAudit('super.cache_cleared', 'System', null, 'Cleared application, view, config & route caches');
            return redirect()->route('admin.super.control')->with('super_status', 'Application caches cleared cleanly.');
        }

        if ($action === 'seed_bhutan') {
            Artisan::call('db:seed', ['--class' => 'BhutanNewsroomSeeder', '--force' => true]);
            recordNewsroomAudit('super.reseeded', 'System', null, 'Synchronized Bhutan Newsroom content & configuration');
            return redirect()->route('admin.super.control')->with('super_status', 'Druk Gi Khabar newsroom defaults synchronized.');
        }

        return redirect()->route('admin.super.control');
    }

    public function notificationsReadAll(Request $request)
    {
        NewsroomNotification::where('audience', 'admin')->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        return back()->with('success', 'All notifications marked as read.');
    }

    public function notificationsReadOne(Request $request, NewsroomNotification $notification)
    {
        if (! $notification->is_read) {
            $notification->update(['is_read' => true, 'read_at' => now()]);
        }
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }
        if ($notification->action_url) {
            return redirect($notification->action_url);
        }
        return back();
    }

    public function notificationsBroadcast(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'dzongkha_title' => 'nullable|string|max:180',
            'message' => 'nullable|string|max:500',
            'action_url' => 'nullable|string|max:255',
        ]);

        createNewsroomNotification([
            'audience' => 'public',
            'category' => 'broadcast',
            'title' => trim($validated['title']),
            'dzongkha_title' => trim((string) ($validated['dzongkha_title'] ?? '')) ?: null,
            'message' => trim((string) ($validated['message'] ?? '')) ?: null,
            'action_url' => trim((string) ($validated['action_url'] ?? '')) ?: route('home'),
        ]);

        recordNewsroomAudit('notification.broadcast', 'NewsroomNotification', null, 'Sent public reader alert: ' . $validated['title']);
        $this->setSuccess('Inserted');
        return back();
    }

    public function pagesIndex()
    {
        $settingsMap = newsroomSettingsAll();
        $company = \App\Models\Company::first();
        $customPages = Schema::hasTable('custom_pages')
            ? \App\Models\CustomPage::orderBy('sort_order')->orderByDesc('id')->get()
            : collect();
        return view('admin.pages.newsroom.pages', compact('settingsMap', 'company', 'customPages'));
    }

    public function customPagesStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:190',
            'dzongkha_title' => 'nullable|string|max:190',
            'slug' => 'nullable|string|max:190',
            'kicker' => 'nullable|string|max:140',
            'dzongkha_kicker' => 'nullable|string|max:140',
            'content' => 'required|string',
            'dzongkha_content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $slug = Str::slug((string) ($data['slug'] ?? '') ?: $data['title']);
        if ($slug === '') {
            $slug = 'page-' . time();
        }
        $baseSlug = $slug;
        $n = 1;
        while (\App\Models\CustomPage::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$n);
        }

        $imgPath = null;
        if ($request->hasFile('image')) {
            $dir = base_path('public/uploads/images/gyalchi');
            File::ensureDirectoryExists($dir);
            $name = 'page_' . date('YmdHis') . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $name);
            $imgPath = 'public/uploads/images/gyalchi/' . $name;
        }

        $dzTitle = trim((string) ($data['dzongkha_title'] ?? ''));
        if ($dzTitle === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzTitle)) {
            $dzTitle = drukAutoTranslate($data['title'], 'dz');
        }

        $page = \App\Models\CustomPage::create([
            'title' => trim($data['title']),
            'dzongkha_title' => $dzTitle ?: null,
            'slug' => $slug,
            'kicker' => trim((string) ($data['kicker'] ?? '')) ?: null,
            'dzongkha_kicker' => trim((string) ($data['dzongkha_kicker'] ?? '')) ?: null,
            'content' => $data['content'],
            'dzongkha_content' => trim((string) ($data['dzongkha_content'] ?? '')) ?: null,
            'image' => $imgPath,
            'show_in_menu' => $request->boolean('show_in_menu', false),
            'show_in_footer' => $request->boolean('show_in_footer', true),
            'status' => $request->boolean('status', true),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        recordNewsroomAudit('custom_page.created', 'CustomPage', $page->id, 'Created custom page: ' . $page->title . ' (/' . $page->slug . ')');
        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.pages');
    }

    public function customPagesUpdate(Request $request, \App\Models\CustomPage $customPage)
    {
        $data = $request->validate([
            'title' => 'required|string|max:190',
            'dzongkha_title' => 'nullable|string|max:190',
            'slug' => 'nullable|string|max:190',
            'kicker' => 'nullable|string|max:140',
            'dzongkha_kicker' => 'nullable|string|max:140',
            'content' => 'required|string',
            'dzongkha_content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $slug = Str::slug((string) ($data['slug'] ?? '') ?: $data['title']) ?: $customPage->slug;
        if (\App\Models\CustomPage::where('slug', $slug)->where('id', '!=', $customPage->id)->exists()) {
            $slug .= '-' . $customPage->id;
        }

        if ($request->hasFile('image')) {
            if ($customPage->image && File::exists(base_path($customPage->image))) {
                File::delete(base_path($customPage->image));
            }
            $dir = base_path('public/uploads/images/gyalchi');
            File::ensureDirectoryExists($dir);
            $name = 'page_' . date('YmdHis') . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $name);
            $customPage->image = 'public/uploads/images/gyalchi/' . $name;
        }

        $dzTitle = trim((string) ($data['dzongkha_title'] ?? ''));
        if ($dzTitle === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzTitle)) {
            $dzTitle = drukAutoTranslate($data['title'], 'dz');
        }

        $customPage->update([
            'title' => trim($data['title']),
            'dzongkha_title' => $dzTitle ?: null,
            'slug' => $slug,
            'kicker' => trim((string) ($data['kicker'] ?? '')) ?: null,
            'dzongkha_kicker' => trim((string) ($data['dzongkha_kicker'] ?? '')) ?: null,
            'content' => $data['content'],
            'dzongkha_content' => trim((string) ($data['dzongkha_content'] ?? '')) ?: null,
            'image' => $customPage->image,
            'show_in_menu' => $request->boolean('show_in_menu'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'status' => $request->boolean('status'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        recordNewsroomAudit('custom_page.updated', 'CustomPage', $customPage->id, 'Updated custom page: ' . $customPage->title);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.pages');
    }

    public function customPagesDestroy(\App\Models\CustomPage $customPage)
    {
        if ($customPage->image && File::exists(base_path($customPage->image))) {
            File::delete(base_path($customPage->image));
        }
        recordNewsroomAudit('custom_page.deleted', 'CustomPage', $customPage->id, 'Deleted custom page: ' . $customPage->title);
        $customPage->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.pages');
    }

    public function pagesUpdate(Request $request)
    {
        $navFlags = [
            'nav_show_aboutus',
            'nav_show_contact',
            'nav_show_gallery',
            'nav_show_archive',
            'nav_show_live',
            'nav_show_epaper',
        ];
        foreach ($navFlags as $flag) {
            NewsroomSetting::updateOrCreate(
                ['key' => $flag],
                ['value' => $request->boolean($flag) ? '1' : '0', 'group_name' => 'features']
            );
        }

        $pageKeys = [
            'about_kicker_en' => 'editorial',
            'about_kicker_dz' => 'editorial',
            'about_headline' => 'editorial',
            'about_headline_dz' => 'editorial',
            'editor_body' => 'editorial',
            'editor_body_dz' => 'editorial',
            'editor_quote' => 'editorial',
            'editor_quote_dz' => 'editorial',
            'about_mission' => 'editorial',
            'about_mission_dz' => 'editorial',
            'about_bureaus_note' => 'editorial',
            'about_bureaus_note_dz' => 'editorial',
            'contact_kicker_en' => 'pages',
            'contact_kicker_dz' => 'pages',
            'contact_title_en' => 'pages',
            'contact_title_dz' => 'pages',
            'contact_form_title_en' => 'pages',
            'contact_form_title_dz' => 'pages',
            'ads_page_kicker_en' => 'pages',
            'ads_page_kicker_dz' => 'pages',
            'ads_page_title_en' => 'pages',
            'ads_page_title_dz' => 'pages',
            'ads_page_cta_en' => 'pages',
            'ads_page_cta_dz' => 'pages',
            'gallery_kicker_en' => 'pages',
            'gallery_kicker_dz' => 'pages',
            'gallery_title_en' => 'pages',
            'gallery_title_dz' => 'pages',
        ];

        foreach ($pageKeys as $k => $grp) {
            if ($request->has($k)) {
                NewsroomSetting::updateOrCreate(
                    ['key' => $k],
                    ['value' => trim((string) $request->input($k, '')), 'group_name' => $grp]
                );
            }
        }

        if ($request->hasFile('about_lead_image')) {
            $request->validate([
                'about_lead_image' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            ]);
            $dir = base_path('public/uploads/images/gyalchi');
            File::ensureDirectoryExists($dir);
            $file = $request->file('about_lead_image');
            $name = 'about_lead_' . date('YmdHis') . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            NewsroomSetting::updateOrCreate(
                ['key' => 'about_lead_image'],
                ['value' => 'public/uploads/images/gyalchi/' . $name, 'group_name' => 'editorial']
            );
        }

        // Sync Company Bureau info cleanly if provided
        if ($request->hasAny(['company_name', 'company_address', 'company_phone', 'company_email', 'company_message'])) {
            $company = \App\Models\Company::first() ?: new \App\Models\Company();
            if ($request->filled('company_name')) {
                $company->name = trim((string) $request->input('company_name'));
            }
            if ($request->has('company_address')) {
                $company->address_line1 = trim((string) $request->input('company_address'));
            }
            if ($request->has('company_phone')) {
                $company->phone = trim((string) $request->input('company_phone'));
            }
            if ($request->has('company_email')) {
                $company->email = trim((string) $request->input('company_email'));
            }
            if ($request->has('company_message')) {
                $company->message = trim((string) $request->input('company_message'));
            }
            $company->status = $company->status ?? 1;
            $company->save();
        }

        newsroomSettingsAll(true);
        recordNewsroomAudit('newsroom.pages_updated', 'NewsroomSetting', 'pages', 'Updated About Us, Contact, Advertising, Photo Gallery & Navigation Pages');
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.pages');
    }

    public function facebookIndex()
    {
        $settingsMap = newsroomSettingsAll(true);
        $feeds = Schema::hasTable('facebook_feeds')
            ? \App\Models\FacebookFeed::orderBy('sort_order')->orderByDesc('post_date')->orderByDesc('id')->get()
            : collect();
        $previewCount = max(1, min(5, (int) ($settingsMap['footer_fb_posts_count'] ?? 3)));
        $previewPosts = $feeds->where('status', true)->take($previewCount);
        return view('admin.pages.newsroom.facebook', compact('settingsMap', 'feeds', 'previewPosts'));
    }

    public function facebookUpdate(Request $request)
    {
        NewsroomSetting::updateOrCreate(
            ['key' => 'enable_footer_facebook'],
            ['value' => $request->boolean('enable_footer_facebook') ? '1' : '0', 'group_name' => 'features']
        );
        NewsroomSetting::updateOrCreate(
            ['key' => 'footer_fb_embed_enabled'],
            ['value' => $request->boolean('footer_fb_embed_enabled') ? '1' : '0', 'group_name' => 'features']
        );

        foreach ([
            'footer_col4_mode',
            'footer_fb_page_name',
            'footer_fb_handle',
            'footer_fb_page_url',
            'footer_fb_title_en',
            'footer_fb_title_dz',
            'footer_fb_posts_count',
        ] as $k) {
            if ($request->has($k)) {
                $val = trim((string) $request->input($k, ''));
                if ($k === 'footer_fb_posts_count') {
                    $val = (string) max(1, min(5, (int) $val ?: 3));
                }
                NewsroomSetting::updateOrCreate(
                    ['key' => $k],
                    ['value' => $val, 'group_name' => 'homepage']
                );
            }
        }

        $fbUrl = trim((string) $request->input('footer_fb_page_url', ''));
        if ($fbUrl !== '' && Schema::hasTable('socialshares')) {
            \App\Models\Socialshare::where('icon_code', 'like', '%facebook%')
                ->update(['url' => $fbUrl]);
        }

        newsroomSettingsAll(true);
        recordNewsroomAudit('newsroom.facebook_updated', 'NewsroomSetting', 'facebook', 'Updated Footer Facebook Feed settings');
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.facebook');
    }

    public function facebookFeedStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:240',
            'dzongkha_title' => 'nullable|string|max:240',
            'post_url' => 'nullable|url|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_url' => 'nullable|string|max:500',
            'post_date' => 'nullable|date',
            'sort_order' => 'nullable|integer',
        ]);

        $imgPath = trim((string) ($data['image_url'] ?? '')) ?: null;
        if ($request->hasFile('image')) {
            $dir = base_path('public/uploads/images/facebook');
            File::ensureDirectoryExists($dir);
            $name = 'fb_' . date('YmdHis') . '_' . Str::random(4) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $name);
            $imgPath = 'public/uploads/images/facebook/' . $name;
        }

        $dzTitle = trim((string) ($data['dzongkha_title'] ?? ''));
        if ($dzTitle === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzTitle)) {
            $dzTitle = drukAutoTranslate($data['title'], 'dz');
        }

        $feed = \App\Models\FacebookFeed::create([
            'title' => trim($data['title']),
            'dzongkha_title' => $dzTitle ?: null,
            'post_url' => trim((string) ($data['post_url'] ?? '')) ?: null,
            'image' => $imgPath,
            'post_date' => ! empty($data['post_date']) ? $data['post_date'] : now()->toDateString(),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'status' => $request->boolean('status', true),
        ]);

        recordNewsroomAudit('facebook_feed.created', 'FacebookFeed', $feed->id, 'Added Facebook feed post: ' . $feed->title);
        $this->setSuccess('Inserted');
        return redirect()->route('admin.newsroom.facebook');
    }

    public function facebookFeedUpdate(Request $request, \App\Models\FacebookFeed $feed)
    {
        $data = $request->validate([
            'title' => 'required|string|max:240',
            'dzongkha_title' => 'nullable|string|max:240',
            'post_url' => 'nullable|url|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_url' => 'nullable|string|max:500',
            'post_date' => 'nullable|date',
            'sort_order' => 'nullable|integer',
        ]);

        $imgPath = $feed->image;
        if (array_key_exists('image_url', $data) && trim((string) $data['image_url']) !== '') {
            $imgPath = trim((string) $data['image_url']);
        }
        if ($request->hasFile('image')) {
            if ($feed->image && str_starts_with($feed->image, 'public/uploads/images/facebook/') && File::exists(base_path($feed->image))) {
                File::delete(base_path($feed->image));
            }
            $dir = base_path('public/uploads/images/facebook');
            File::ensureDirectoryExists($dir);
            $name = 'fb_' . date('YmdHis') . '_' . Str::random(4) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($dir, $name);
            $imgPath = 'public/uploads/images/facebook/' . $name;
        }

        $dzTitle = trim((string) ($data['dzongkha_title'] ?? ''));
        if ($dzTitle === '' || ! preg_match('/[\x{0F00}-\x{0FFF}]/u', $dzTitle)) {
            $dzTitle = drukAutoTranslate($data['title'], 'dz');
        }

        $feed->update([
            'title' => trim($data['title']),
            'dzongkha_title' => $dzTitle ?: null,
            'post_url' => trim((string) ($data['post_url'] ?? '')) ?: null,
            'image' => $imgPath,
            'post_date' => ! empty($data['post_date']) ? $data['post_date'] : $feed->post_date,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'status' => $request->boolean('status'),
        ]);

        recordNewsroomAudit('facebook_feed.updated', 'FacebookFeed', $feed->id, 'Updated Facebook feed post: ' . $feed->title);
        $this->setSuccess('Updated');
        return redirect()->route('admin.newsroom.facebook');
    }

    public function facebookFeedDestroy(\App\Models\FacebookFeed $feed)
    {
        if ($feed->image && str_starts_with($feed->image, 'public/uploads/images/facebook/') && File::exists(base_path($feed->image))) {
            File::delete(base_path($feed->image));
        }
        recordNewsroomAudit('facebook_feed.deleted', 'FacebookFeed', $feed->id, 'Deleted Facebook feed post: ' . $feed->title);
        $feed->delete();
        $this->setSuccess('Deleted');
        return redirect()->route('admin.newsroom.facebook');
    }
}
