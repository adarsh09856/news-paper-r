@extends('admin.master')

@section('css_content')
<link href="https://fonts.googleapis.com/css2?family=Jomolhari&family=Noto+Serif+Tibetan:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    .druk-dz-input { font-family: 'Jomolhari', 'Noto Serif Tibetan', serif; font-size: 1.02rem; line-height: 1.75; }
    .druk-fb-preview { background: #1B0F0D; color: #FFFDF6; border: 1px solid #C99A2B; border-radius: 0.55rem; padding: 1rem; }
    .druk-fb-preview-item { display:flex; align-items:center; gap:0.65rem; padding:0.45rem; background:rgba(255,255,255,0.06); border-radius:0.35rem; margin-bottom:0.45rem; }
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
                        <span class="badge badge-warning mb-1">FOOTER FACEBOOK FEED MANAGER</span>
                        <h1 class="m-0" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.75rem;color:#FFFFFF;">
                            Facebook Feed &amp; Footer Social Settings
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.82);font-size:0.86rem;">
                            Connect your official Gyalchi Sarshog Facebook Page, sync the footer Facebook icon URL, control posts displayed, or toggle the live Facebook Page Plugin iframe.
                        </p>
                    </div>
                    <a href="{{ route('home') }}#footer-community" target="_blank" class="btn btn-sm btn-warning font-weight-bold mt-2 mt-md-0">
                        <i class="fas fa-external-link-alt mr-1"></i> Preview Footer Feed
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fab fa-facebook mr-2"></i>Facebook Feed Configuration</h3>
                        </div>
                        <form action="{{ route('admin.newsroom.facebook.update') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" id="fb_enable" name="enable_footer_facebook" value="1" {{ (($settingsMap['enable_footer_facebook'] ?? '1') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="fb_enable">Show Facebook Feed in Footer</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="fb_embed" name="footer_fb_embed_enabled" value="1" {{ (($settingsMap['footer_fb_embed_enabled'] ?? '0') === '1') ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="fb_embed">Embed Official FB Page Plugin Iframe</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label>Footer Right Column Mode</label>
                                        <select name="footer_col4_mode" class="form-control">
                                            <option value="facebook" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'facebook' ? 'selected' : '' }}>Facebook Feed Card Only (Recommended)</option>
                                            <option value="both" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'both' ? 'selected' : '' }}>Facebook Feed + Morning Newsletter</option>
                                            <option value="newsletter" {{ ($settingsMap['footer_col4_mode'] ?? 'facebook') === 'newsletter' ? 'selected' : '' }}>Morning Newsletter Only</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Number of Feed Stories Shown (2–5)</label>
                                        <input type="number" min="2" max="5" name="footer_fb_posts_count" class="form-control" value="{{ $settingsMap['footer_fb_posts_count'] ?? '3' }}">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label>Official Facebook Page URL (auto-syncs Facebook social button)</label>
                                        <input type="url" name="footer_fb_page_url" required class="form-control" value="{{ $settingsMap['footer_fb_page_url'] ?? 'https://www.facebook.com/gyalchisarshog' }}" placeholder="https://www.facebook.com/gyalchisarshog">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook Page Name</label>
                                        <input type="text" name="footer_fb_page_name" class="form-control" value="{{ $settingsMap['footer_fb_page_name'] ?? 'Gyalchi Sarshog Weekly' }}">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label>Facebook @Handle</label>
                                        <input type="text" name="footer_fb_handle" class="form-control" value="{{ $settingsMap['footer_fb_handle'] ?? '@gyalchisarshog' }}">
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Heading (English)</label>
                                        <input type="text" name="footer_fb_title_en" class="form-control" value="{{ $settingsMap['footer_fb_title_en'] ?? 'Follow Us on Facebook' }}">
                                    </div>
                                    <div class="col-md-6 form-group mb-0">
                                        <label>Heading (Dzongkha)</label>
                                        <input type="text" name="footer_fb_title_dz" class="form-control druk-dz-input" value="{{ $settingsMap['footer_fb_title_dz'] ?? 'ཕེསི་བུག་ཐད་སྟོན།' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-druk px-4 font-weight-bold">
                                    <i class="fas fa-save mr-1"></i> Save Facebook Feed Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-eye mr-2"></i>Live Footer Card Preview</h3>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">How the Facebook Feed card renders in the footer on desktop &amp; mobile:</p>
                            <div class="druk-fb-preview">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2" style="border-bottom:1px solid rgba(255,255,255,0.14);">
                                    <div class="d-flex align-items-center" style="gap:0.5rem;">
                                        <span class="badge" style="background:#1877F2;color:#FFF;font-size:1rem;padding:0.25rem 0.55rem;">f</span>
                                        <div>
                                            <strong class="d-block" style="font-size:0.86rem;">{{ $settingsMap['footer_fb_page_name'] ?? 'Gyalchi Sarshog Weekly' }}</strong>
                                            <small style="color:rgba(255,255,255,0.65);">{{ $settingsMap['footer_fb_handle'] ?? '@gyalchisarshog' }}</small>
                                        </div>
                                    </div>
                                    <a href="{{ $settingsMap['footer_fb_page_url'] ?? 'https://www.facebook.com/gyalchisarshog' }}" target="_blank" class="btn btn-xs" style="background:#1877F2;color:#FFF;border-radius:999px;font-weight:700;">Follow ↗</a>
                                </div>

                                @foreach($previewPosts as $fbP)
                                    <div class="druk-fb-preview-item">
                                        <img src="{{ asset(primaryArticleImage($fbP->image, 'public/uploads/images/bhutan/hero-dzong.webp')) }}" alt="" style="width:48px;height:36px;object-fit:cover;border-radius:4px;">
                                        <div style="min-width:0;">
                                            <div style="font-size:0.65rem;color:#F2D98B;font-weight:700;">{{ $fbP->date ? date('d M', strtotime($fbP->date)) : 'NOW' }} • Facebook</div>
                                            <div style="font-size:0.78rem;line-height:1.25;">{{ \Illuminate\Support\Str::limit($fbP->title, 56) }}</div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="text-right pt-1" style="font-size:0.75rem;color:#F2D98B;">
                                    Open Page Timeline on Facebook →
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
