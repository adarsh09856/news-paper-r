@extends('admin.master')

@section('css_content')
<link href="https://fonts.googleapis.com/css2?family=Jomolhari&family=Noto+Serif+Tibetan:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    .druk-dz-input { font-family: 'Jomolhari', 'Noto Serif Tibetan', serif; font-size: 1.02rem; line-height: 1.75; }
    .druk-page-pill { display:flex; align-items:center; justify-content:space-between; gap:0.5rem; padding:0.65rem 0.85rem; border:1px solid #E4D8BE; border-radius:0.45rem; background:#FFFDF6; }
</style>
@endsection

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <div class="druk-glass-maroon p-4 mb-2">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <span class="badge badge-warning mb-1">ALL PUBLIC PAGES &amp; NAVIGATION CRUD</span>
                        <h1 class="m-0" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.75rem;color:#FFFFFF;">
                            Pages Manager — About Us, Contact, Advertising, Gallery &amp; e-Paper
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.82);font-size:0.86rem;">
                            Manage every standalone page in both English &amp; Dzongkha, control header/mobile navigation visibility, and jump straight to any live page.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            {{-- Quick Live Pages Directory --}}
            <div class="card druk-glass-card mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-sitemap mr-2"></i>All Public Site Pages Directory</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @php
                            $allSitePages = [
                                ['Home Page', '/', 'Manage Sections', route('admin.newsroom.homepage')],
                                ['About Us', route('aboutus'), 'Edit Below', '#about-us-editor'],
                                ['Contact Us', route('contactus'), 'Edit Below', '#contact-page-editor'],
                                ['Advertising Directory', route('advertisements.index'), 'Manage Ads', route('admin.ads.index')],
                                ['e-Paper & Subscriptions', route('epaper.subscribe'), 'Manage e-Papers', route('admin.newsroom.epapers')],
                                ['Photo Gallery', route('photogallery'), 'Manage Photos', route('admin.photogallery')],
                                ['Video Cinema Stage', url('/#cinema-gallery'), 'Manage Videos', route('admin.videogallery')],
                                ['Category News Desks', route('desk.category', 'national-news'), 'Manage Desks', route('admin.news.category')],
                            ];
                        @endphp
                        @foreach($allSitePages as [$pName, $pLiveUrl, $pActionLabel, $pActionUrl])
                            <div class="col-md-6 col-xl-3 mb-2">
                                <div class="druk-page-pill">
                                    <div>
                                        <strong class="d-block" style="color:#5B1313;font-size:0.9rem;">{{ $pName }}</strong>
                                        <a href="{{ $pLiveUrl }}" target="_blank" rel="noopener noreferrer" class="small text-muted">
                                            Live Page <i class="fas fa-external-link-alt fa-xs"></i>
                                        </a>
                                    </div>
                                    <a href="{{ $pActionUrl }}" class="btn btn-xs btn-druk-gold font-weight-bold">{{ $pActionLabel }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Full Custom Pages CRUD (Create, Edit, Publish & Delete Custom Site Pages) --}}
            <div class="card druk-glass-card mb-4" id="custom-pages-crud">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold mb-0" style="color:#7A1C1C;"><i class="fas fa-plus-square mr-2"></i>Custom Pages CRUD (Create, Edit &amp; Delete Dynamic Pages)</h3>
                    <button type="button" class="btn btn-sm btn-druk font-weight-bold ml-auto" data-toggle="modal" data-target="#createCustomPageModal">
                        <i class="fas fa-plus mr-1"></i> Add New Page
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead style="background:#FFF7D6;">
                                <tr>
                                    <th>Order</th>
                                    <th>Page Title (English / Dzongkha)</th>
                                    <th>Live URL Slug</th>
                                    <th>Menu / Footer</th>
                                    <th>Status</th>
                                    <th style="width:150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customPages ?? [] as $cp)
                                    <tr>
                                        <td><span class="badge badge-light border">{{ $cp->sort_order }}</span></td>
                                        <td>
                                            <strong>{{ $cp->title }}</strong>
                                            @if(!empty($cp->dzongkha_title))
                                                <div class="small text-muted">{{ $cp->dzongkha_title }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('custom.page', $cp->slug) }}" target="_blank" rel="noopener noreferrer">
                                                <code>/page/{{ $cp->slug }}</code> <i class="fas fa-external-link-alt fa-xs"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $cp->show_in_menu ? 'info' : 'secondary' }}">Menu: {{ $cp->show_in_menu ? 'Yes' : 'No' }}</span>
                                            <span class="badge badge-{{ $cp->show_in_footer ? 'info' : 'secondary' }}">Footer: {{ $cp->show_in_footer ? 'Yes' : 'No' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $cp->status ? 'success' : 'danger' }}">{{ $cp->status ? 'Published' : 'Draft' }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex" style="gap:0.35rem;">
                                                <button type="button"
                                                        class="btn btn-xs btn-outline-info edit-custom-page-btn"
                                                        data-toggle="modal"
                                                        data-target="#editCustomPageModal"
                                                        data-url="{{ route('admin.newsroom.pages.custom.update', $cp->id) }}"
                                                        data-title="{{ $cp->title }}"
                                                        data-dztitle="{{ $cp->dzongkha_title }}"
                                                        data-slug="{{ $cp->slug }}"
                                                        data-kicker="{{ $cp->kicker }}"
                                                        data-dzkicker="{{ $cp->dzongkha_kicker }}"
                                                        data-content="{{ $cp->content }}"
                                                        data-dzcontent="{{ $cp->dzongkha_content }}"
                                                        data-order="{{ $cp->sort_order }}"
                                                        data-menu="{{ $cp->show_in_menu ? '1' : '0' }}"
                                                        data-footer="{{ $cp->show_in_footer ? '1' : '0' }}"
                                                        data-status="{{ $cp->status ? '1' : '0' }}">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <form action="{{ route('admin.newsroom.pages.custom.destroy', $cp->id) }}" method="POST" onsubmit="return confirm('Delete this page permanently?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            No custom pages created yet. Click <strong>+ Add New Page</strong> to create Privacy Policy, Editorial Policy, Advertising Rates, or any custom page.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.newsroom.pages.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- 1. Menu Links Visibility --}}
                    <div class="col-12 mb-4">
                        <div class="card druk-glass-card">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-bars mr-2"></i>Top Header Menu &amp; Mobile Drawer Pages Visibility</h3>
                            </div>
                            <div class="card-body d-flex flex-wrap" style="gap:0.85rem 1.75rem;">
                                @foreach([
                                    'nav_show_aboutus' => 'Show About Us Page Link',
                                    'nav_show_contact' => 'Show Contact Page Link',
                                    'nav_show_gallery' => 'Show Photo Gallery Link',
                                    'nav_show_archive' => 'Show Archive Link',
                                    'nav_show_epaper'  => 'Show e-Paper Button',
                                    'nav_show_live'    => 'Show LIVE Indicator Pill',
                                ] as $nKey => $nLabel)
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="pg_{{ $nKey }}" name="{{ $nKey }}" value="1" {{ (($settingsMap[$nKey] ?? '1') === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="pg_{{ $nKey }}">{{ $nLabel }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- 2. About Us Page Editor --}}
                    <div class="col-lg-6 mb-4" id="about-us-editor">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-info-circle mr-2"></i>About Us Page (/aboutus)</h3>
                                <a href="{{ route('aboutus') }}" target="_blank" class="btn btn-xs btn-outline-secondary ml-auto">View Live ↗</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Kicker (English)</label>
                                        <input type="text" name="about_kicker_en" class="form-control" value="{{ $settingsMap['about_kicker_en'] ?? 'ABOUT OUR NEWSPAPER' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Kicker (Dzongkha)</label>
                                        <input type="text" name="about_kicker_dz" class="form-control druk-dz-input" value="{{ $settingsMap['about_kicker_dz'] ?? 'ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Main Headline (English)</label>
                                        <input type="text" name="about_headline" class="form-control" value="{{ $settingsMap['about_headline'] ?? 'Druk Gi Khabar • འབྲུག་གི་གནས་ཚུལ།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Main Headline (Dzongkha)</label>
                                        <input type="text" name="about_headline_dz" class="form-control druk-dz-input" value="{{ $settingsMap['about_headline_dz'] ?? 'རྒྱལ་སྤྱི་གསར་ཤོག • ང་བཅས་ཀྱི་ཚགས་པར་སྐོར།' }}">
                                    </div>
                                    <div class="col-12 form-group">
                                        <label>About Page Banner Image</label>
                                        @if(!empty($settingsMap['about_lead_image']))
                                            <div class="mb-2"><img src="{{ asset($settingsMap['about_lead_image']) }}" alt="About Cover" style="max-height:80px;border-radius:6px;"></div>
                                        @endif
                                        <input type="file" name="about_lead_image" accept="image/*" class="form-control">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Opening Statement (English)</label>
                                        <textarea name="editor_body" rows="2" class="form-control">{{ $settingsMap['editor_body'] ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Opening Statement (Dzongkha)</label>
                                        <textarea name="editor_body_dz" rows="2" class="form-control druk-dz-input">{{ $settingsMap['editor_body_dz'] ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Mission Paragraph (English)</label>
                                        <textarea name="about_mission" rows="3" class="form-control">{{ $settingsMap['about_mission'] ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Mission Paragraph (Dzongkha, optional)</label>
                                        <textarea name="about_mission_dz" rows="3" class="form-control druk-dz-input" placeholder="Leave blank to auto-translate in Dzongkha">{{ $settingsMap['about_mission_dz'] ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Editorial Charter (English)</label>
                                        <textarea name="about_bureaus_note" rows="2" class="form-control">{{ $settingsMap['about_bureaus_note'] ?? '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Editorial Charter (Dzongkha, optional)</label>
                                        <textarea name="about_bureaus_note_dz" rows="2" class="form-control druk-dz-input" placeholder="Leave blank to auto-translate in Dzongkha">{{ $settingsMap['about_bureaus_note_dz'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Contact Us, Advertising & Photo Gallery Pages Editor --}}
                    <div class="col-lg-6 mb-4" id="contact-page-editor">
                        <div class="card druk-glass-card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-address-card mr-2"></i>Contact, Advertising &amp; Photo Gallery Pages</h3>
                                <a href="{{ route('contactus') }}" target="_blank" class="btn btn-xs btn-outline-secondary ml-auto">Contact Live ↗</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Contact Kicker (English)</label>
                                        <input type="text" name="contact_kicker_en" class="form-control" value="{{ $settingsMap['contact_kicker_en'] ?? 'THIMPHU DESK & ADVERTISING' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Contact Kicker (Dzongkha)</label>
                                        <input type="text" name="contact_kicker_dz" class="form-control druk-dz-input" value="{{ $settingsMap['contact_kicker_dz'] ?? 'ཐིམ་ཕུག་གསར་འགྱུར་ལས་ཁུངས།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Contact Heading (English)</label>
                                        <input type="text" name="contact_title_en" class="form-control" value="{{ $settingsMap['contact_title_en'] ?? 'Write to Druk Gi Khabar' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Contact Heading (Dzongkha)</label>
                                        <input type="text" name="contact_title_dz" class="form-control druk-dz-input" value="{{ $settingsMap['contact_title_dz'] ?? 'གསར་འགྱུར་ལས་ཁུངས་ལུ་འབྲེལ་བ་འཐབ།' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Bureau Address</label>
                                        <input type="text" name="company_address" class="form-control" value="{{ optional($company)->address_line1 ?? 'Norzin Lam, Thimphu, Bhutan' }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Phone</label>
                                        <input type="text" name="company_phone" class="form-control" value="{{ optional($company)->phone ?? '+975 2 000 000' }}">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Email</label>
                                        <input type="text" name="company_email" class="form-control" value="{{ optional($company)->email ?? 'newsroom@drukgikhabar.bt' }}">
                                    </div>
                                    <div class="col-12 form-group">
                                        <label>Contact Bureau Description</label>
                                        <textarea name="company_message" rows="2" class="form-control">{{ optional($company)->message ?? '' }}</textarea>
                                    </div>

                                    <div class="col-12"><hr class="my-2"><strong class="small text-uppercase" style="color:#7A1C1C;">Advertising Directory Page (/advertisements)</strong></div>
                                    <div class="col-md-6 form-group">
                                        <label>Ads Page Title (English)</label>
                                        <input type="text" name="ads_page_title_en" class="form-control" value="{{ $settingsMap['ads_page_title_en'] ?? 'Featured Advertisements & Tenders' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Ads Page Title (Dzongkha)</label>
                                        <input type="text" name="ads_page_title_dz" class="form-control druk-dz-input" value="{{ $settingsMap['ads_page_title_dz'] ?? 'ཚོང་བསྒྲགས་དང་ཁྲོམ་བསྒྲགས་ཁག' }}">
                                    </div>

                                    <div class="col-12"><hr class="my-2"><strong class="small text-uppercase" style="color:#7A1C1C;">Photo Gallery Page (/photogallery)</strong></div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Gallery Title (English)</label>
                                        <input type="text" name="gallery_title_en" class="form-control" value="{{ $settingsMap['gallery_title_en'] ?? 'Photo Gallery' }}">
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Gallery Title (Dzongkha)</label>
                                        <input type="text" name="gallery_title_dz" class="form-control druk-dz-input" value="{{ $settingsMap['gallery_title_dz'] ?? 'པར་རིས་དང་ལོ་རྒྱུས།' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-right pb-4">
                    <button type="submit" class="btn btn-druk px-4 py-2 font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Save All Public Pages &amp; Menu Settings
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

{{-- Create Custom Page Modal --}}
<div class="modal fade" id="createCustomPageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content druk-glass-card">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-plus-circle mr-1"></i> Create New Public Page</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('admin.newsroom.pages.custom.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Page Title (English) *</label>
                            <input type="text" name="title" required class="form-control" placeholder="e.g. Editorial Policy">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Page Title (Dzongkha, optional)</label>
                            <input type="text" name="dzongkha_title" class="form-control druk-dz-input" placeholder="Auto-translated if left blank">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>URL Slug (optional)</label>
                            <input type="text" name="slug" class="form-control" placeholder="editorial-policy">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kicker (English)</label>
                            <input type="text" name="kicker" class="form-control" placeholder="NEWSROOM CHARTER">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="form-control">
                        </div>
                        <div class="col-12 form-group">
                            <label>Page Content (English) *</label>
                            <textarea name="content" required rows="4" class="form-control" placeholder="Enter full page content..."></textarea>
                        </div>
                        <div class="col-12 form-group">
                            <label>Page Content (Dzongkha, optional)</label>
                            <textarea name="dzongkha_content" rows="3" class="form-control druk-dz-input" placeholder="Leave blank to auto-translate when viewing in Dzongkha"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label>Header Photo (optional)</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                        </div>
                        <div class="col-md-6 form-group d-flex flex-wrap align-items-center mb-0" style="gap:0.75rem;">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="cp_menu" name="show_in_menu" value="1" checked>
                                <label class="custom-control-label" for="cp_menu">Show in Top Menu</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="cp_footer" name="show_in_footer" value="1" checked>
                                <label class="custom-control-label" for="cp_footer">Show in Footer</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="cp_status" name="status" value="1" checked>
                                <label class="custom-control-label" for="cp_status">Published</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-druk btn-sm font-weight-bold">Create Page</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Custom Page Modal --}}
<div class="modal fade" id="editCustomPageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content druk-glass-card">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-edit mr-1"></i> Edit Custom Page</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editCustomPageForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Page Title (English) *</label>
                            <input type="text" name="title" id="ecp_title" required class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Page Title (Dzongkha)</label>
                            <input type="text" name="dzongkha_title" id="ecp_dztitle" class="form-control druk-dz-input">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>URL Slug</label>
                            <input type="text" name="slug" id="ecp_slug" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Kicker (English)</label>
                            <input type="text" name="kicker" id="ecp_kicker" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" id="ecp_order" class="form-control">
                        </div>
                        <div class="col-12 form-group">
                            <label>Page Content (English) *</label>
                            <textarea name="content" id="ecp_content" required rows="4" class="form-control"></textarea>
                        </div>
                        <div class="col-12 form-group">
                            <label>Page Content (Dzongkha)</label>
                            <textarea name="dzongkha_content" id="ecp_dzcontent" rows="3" class="form-control druk-dz-input"></textarea>
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label>Replace Photo (optional)</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                        </div>
                        <div class="col-md-6 form-group d-flex flex-wrap align-items-center mb-0" style="gap:0.75rem;">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="ecp_menu" name="show_in_menu" value="1">
                                <label class="custom-control-label" for="ecp_menu">Show in Top Menu</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="ecp_footer" name="show_in_footer" value="1">
                                <label class="custom-control-label" for="ecp_footer">Show in Footer</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="ecp_status" name="status" value="1">
                                <label class="custom-control-label" for="ecp_status">Published</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-druk btn-sm font-weight-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js_content')
<script>
$(document).on('click', '.edit-custom-page-btn', function () {
    var b = $(this);
    $('#editCustomPageForm').attr('action', b.data('url'));
    $('#ecp_title').val(b.data('title'));
    $('#ecp_dztitle').val(b.data('dztitle'));
    $('#ecp_slug').val(b.data('slug'));
    $('#ecp_kicker').val(b.data('kicker'));
    $('#ecp_order').val(b.data('order') || 0);
    $('#ecp_content').val(b.data('content'));
    $('#ecp_dzcontent').val(b.data('dzcontent'));
    $('#ecp_menu').prop('checked', String(b.data('menu')) === '1');
    $('#ecp_footer').prop('checked', String(b.data('footer')) === '1');
    $('#ecp_status').prop('checked', String(b.data('status')) === '1');
});
</script>
@endsection
