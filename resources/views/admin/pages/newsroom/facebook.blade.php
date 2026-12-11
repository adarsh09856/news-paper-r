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
                        <span class="badge badge-warning mb-1">FOOTER FACEBOOK FEED CRUD MANAGER</span>
                        <h1 class="m-0" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.75rem;color:#FFFFFF;">
                            Facebook Feed &amp; Footer Social Settings
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.82);font-size:0.86rem;">
                            Add, edit, and delete your official Gyalchi Sarshog Facebook feed posts shown in the website footer, configure page links, or toggle the live Facebook Page Plugin iframe.
                        </p>
                    </div>
                    <a href="{{ route('home') }}#footer-community" target="_blank" class="btn btn-sm btn-warning font-weight-bold mt-2 mt-md-0">
                        <i class="fas fa-external-link-alt mr-1"></i> View Live Footer
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @php
                $fbEnabled = ($settingsMap['enable_footer_facebook'] ?? '1') === '1';
                $fbEmbedOn = ($settingsMap['footer_fb_embed_enabled'] ?? '0') === '1';
                $fbPageUrlVal = $settingsMap['footer_fb_page_url'] ?? 'https://www.facebook.com/gyalchisarshog';
            @endphp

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
                                            <input type="checkbox" class="custom-control-input" id="fb_enable" name="enable_footer_facebook" value="1" {{ $fbEnabled ? 'checked' : '' }}>
                                            <label class="custom-control-label font-weight-bold" for="fb_enable">Show Facebook Feed in Footer</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <div class="custom-control custom-switch custom-switch-off-secondary custom-switch-on-primary">
                                            <input type="checkbox" class="custom-control-input" id="fb_embed" name="footer_fb_embed_enabled" value="1" {{ $fbEmbedOn ? 'checked' : '' }}>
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
                                        <label>Max Feed Posts Shown (1–5)</label>
                                        <input type="number" min="1" max="5" name="footer_fb_posts_count" class="form-control" value="{{ $settingsMap['footer_fb_posts_count'] ?? '3' }}">
                                    </div>
                                    <div class="col-md-12 form-group">
                                        <label>Official Facebook Page URL (auto-syncs Facebook social icon)</label>
                                        <input type="url" name="footer_fb_page_url" required class="form-control" value="{{ $fbPageUrlVal }}" placeholder="https://www.facebook.com/gyalchisarshog">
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-eye mr-2"></i>Live Footer Card Preview</h3>
                            <span class="badge {{ $fbEnabled ? 'badge-success' : 'badge-danger' }}">
                                {{ $fbEnabled ? 'VISIBLE IN FOOTER' : 'HIDDEN IN FOOTER' }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:0.4rem;">
                                <small class="text-muted">Official Plugin Iframe:
                                    <strong class="{{ $fbEmbedOn ? 'text-success' : 'text-secondary' }}">
                                        {{ $fbEmbedOn ? 'ON (Embedded)' : 'OFF' }}
                                    </strong>
                                </small>
                                <small class="text-muted">Active Custom Posts: <strong>{{ $previewPosts->count() }}</strong></small>
                            </div>

                            <div class="druk-fb-preview">
                                <div class="d-flex align-items-center justify-content-between pb-2 mb-2" style="border-bottom:1px solid rgba(255,255,255,0.14);">
                                    <div class="d-flex align-items-center" style="gap:0.5rem;">
                                        <span class="badge" style="background:#1877F2;color:#FFF;font-size:1rem;padding:0.25rem 0.55rem;">f</span>
                                        <div>
                                            <strong class="d-block" style="font-size:0.86rem;">{{ $settingsMap['footer_fb_page_name'] ?? 'Gyalchi Sarshog Weekly' }}</strong>
                                            <small style="color:rgba(255,255,255,0.65);">{{ $settingsMap['footer_fb_handle'] ?? '@gyalchisarshog' }}</small>
                                        </div>
                                    </div>
                                    <a href="{{ $fbPageUrlVal }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs" style="background:#1877F2;color:#FFF;border-radius:999px;font-weight:700;">Follow ↗</a>
                                </div>

                                @if($fbEmbedOn)
                                    <div class="mb-2" style="border-radius:6px;overflow:hidden;background:#FFFFFF;">
                                        <iframe src="https://www.facebook.com/plugins/page.php?href={{ urlencode($fbPageUrlVal) }}&tabs=timeline&width=320&height=180&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=false"
                                                width="100%" height="180" style="border:none;overflow:hidden;display:block;" scrolling="no" frameborder="0" allowfullscreen="true"></iframe>
                                    </div>
                                    <div style="font-size:0.68rem;color:#F2D98B;margin-bottom:0.45rem;opacity:0.85;">
                                        Note: If your Facebook Page or browser blocks external iframes (⊘ icon), leave Embed OFF and use the Custom Facebook Feed Posts below.
                                    </div>
                                @endif

                                @forelse($previewPosts as $fbP)
                                    @php
                                        $fbThumbRaw = trim((string) ($fbP->image ?? ''));
                                        $fbThumb = $fbThumbRaw !== '' ? (str_starts_with($fbThumbRaw, 'http') ? $fbThumbRaw : asset($fbThumbRaw)) : '';
                                    @endphp
                                    <div class="druk-fb-preview-item">
                                        @if($fbThumb !== '')
                                            <img src="{{ $fbThumb }}" alt="" style="width:48px;height:36px;object-fit:cover;border-radius:4px;flex-shrink:0;">
                                        @endif
                                        <div style="min-width:0;flex:1;">
                                            <div style="font-size:0.65rem;color:#F2D98B;font-weight:700;">{{ $fbP->post_date ? $fbP->post_date->format('d M') : 'RECENT' }} • Facebook</div>
                                            <div style="font-size:0.78rem;line-height:1.25;">{{ \Illuminate\Support\Str::limit($fbP->title, 58) }}</div>
                                        </div>
                                    </div>
                                @empty
                                    @if(!$fbEmbedOn)
                                        <div class="p-2 text-center" style="font-size:0.78rem;color:rgba(255,255,255,0.72);background:rgba(255,255,255,0.04);border-radius:6px;">
                                            No custom Facebook posts added yet.<br>Add your first Facebook post below to show it here &amp; in the footer.
                                        </div>
                                    @endif
                                @endforelse

                                <div class="text-right pt-1" style="font-size:0.75rem;color:#F2D98B;">
                                    Open Page Timeline on Facebook →
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Add New Facebook Feed Post --}}
            <div class="card druk-glass-card mb-4">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-plus-circle mr-2"></i>Add Facebook Feed Post to Footer</h3>
                </div>
                <form action="{{ route('admin.newsroom.facebook.feeds.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Post Headline / Caption (English) *</label>
                                <input type="text" name="title" required class="form-control" placeholder="e.g. Watch our live Facebook coverage from Thimphu...">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Post Headline (Dzongkha, auto-translated if left blank)</label>
                                <input type="text" name="dzongkha_title" class="form-control druk-dz-input" placeholder="རྫོང་ཁའི་མགོ་བརྗོད།">
                            </div>
                            <div class="col-md-5 form-group">
                                <label>Direct Facebook Post / Reel / Video Link URL</label>
                                <input type="url" name="post_url" class="form-control" placeholder="https://www.facebook.com/gyalchisarshog/posts/...">
                                <small class="text-muted">Clicking the card in footer opens this Facebook post (defaults to Page URL if blank).</small>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Post Date</label>
                                <input type="date" name="post_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-2 form-group">
                                <label>Order</label>
                                <input type="number" name="sort_order" class="form-control" value="0">
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="fb_post_active" name="status" value="1" checked>
                                    <label class="custom-control-label font-weight-bold" for="fb_post_active">Active</label>
                                </div>
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label>Thumbnail Image Upload (optional)</label>
                                <input type="file" name="image" accept="image/*" class="form-control">
                            </div>
                            <div class="col-md-6 form-group mb-0">
                                <label>Or External Image URL (optional)</label>
                                <input type="text" name="image_url" class="form-control" placeholder="https://...">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-druk px-4 font-weight-bold">
                            <i class="fas fa-plus mr-1"></i> Add Facebook Post to Footer
                        </button>
                    </div>
                </form>
            </div>

            {{-- Manage Existing Facebook Feed Posts --}}
            <div class="card druk-glass-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-list mr-2"></i>All Admin Facebook Feed Posts ({{ $feeds->count() }})</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width:72px;">Photo</th>
                                <th>Post Title (EN / DZ)</th>
                                <th>Date</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th style="width:170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($feeds as $feed)
                                @php
                                    $fImgRaw = trim((string) ($feed->image ?? ''));
                                    $fImgUrl = $fImgRaw !== '' ? (str_starts_with($fImgRaw, 'http') ? $fImgRaw : asset($fImgRaw)) : '';
                                @endphp
                                <tr>
                                    <td>
                                        @if($fImgUrl !== '')
                                            <img src="{{ $fImgUrl }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:4px;">
                                        @else
                                            <span class="badge badge-light">No img</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $feed->title }}</strong>
                                        @if($feed->dzongkha_title)
                                            <div class="small text-muted druk-dz-input">{{ $feed->dzongkha_title }}</div>
                                        @endif
                                        @if($feed->post_url)
                                            <div class="small"><a href="{{ $feed->post_url }}" target="_blank" rel="noopener noreferrer">{{ \Illuminate\Support\Str::limit($feed->post_url, 60) }} ↗</a></div>
                                        @endif
                                    </td>
                                    <td>{{ $feed->post_date ? $feed->post_date->format('d M Y') : '—' }}</td>
                                    <td>{{ $feed->sort_order }}</td>
                                    <td>
                                        <span class="badge {{ $feed->status ? 'badge-success' : 'badge-secondary' }}">{{ $feed->status ? 'Active' : 'Hidden' }}</span>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-xs btn-info edit-fb-feed-btn"
                                                data-toggle="modal"
                                                data-target="#editFbFeedModal"
                                                data-url="{{ route('admin.newsroom.facebook.feeds.update', $feed->id) }}"
                                                data-title="{{ $feed->title }}"
                                                data-dztitle="{{ $feed->dzongkha_title }}"
                                                data-posturl="{{ $feed->post_url }}"
                                                data-postdate="{{ optional($feed->post_date)->format('Y-m-d') }}"
                                                data-imageurl="{{ $feed->image }}"
                                                data-order="{{ $feed->sort_order }}"
                                                data-status="{{ $feed->status ? '1' : '0' }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.newsroom.facebook.feeds.destroy', $feed->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Facebook post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No Facebook feed posts added yet. Use the form above to add posts directly to the footer Facebook box.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Edit Facebook Feed Modal --}}
<div class="modal fade" id="editFbFeedModal" tabindex="-1" role="dialog" aria-labelledby="editFbFeedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="editFbFeedForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background:#7A1C1C;color:#FFFFFF;">
                    <h5 class="modal-title" id="editFbFeedModalLabel">Edit Facebook Feed Post</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Post Headline / Caption (English) *</label>
                            <input type="text" name="title" id="efb_title" required class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Post Headline (Dzongkha)</label>
                            <input type="text" name="dzongkha_title" id="efb_dztitle" class="form-control druk-dz-input">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Direct Facebook Post Link URL</label>
                            <input type="url" name="post_url" id="efb_posturl" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Post Date</label>
                            <input type="date" name="post_date" id="efb_postdate" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Display Order</label>
                            <input type="number" name="sort_order" id="efb_order" class="form-control">
                        </div>
                        <div class="col-md-6 form-group mb-0">
                            <label>Replace Image (optional)</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                        </div>
                        <div class="col-md-4 form-group mb-0">
                            <label>Or Image Path/URL</label>
                            <input type="text" name="image_url" id="efb_imageurl" class="form-control">
                        </div>
                        <div class="col-md-2 form-group d-flex align-items-end mb-0">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="efb_status" name="status" value="1">
                                <label class="custom-control-label font-weight-bold" for="efb_status">Active</label>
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
$(document).on('click', '.edit-fb-feed-btn', function () {
    var b = $(this);
    $('#editFbFeedForm').attr('action', b.data('url'));
    $('#efb_title').val(b.data('title'));
    $('#efb_dztitle').val(b.data('dztitle'));
    $('#efb_posturl').val(b.data('posturl'));
    $('#efb_postdate').val(b.data('postdate'));
    $('#efb_imageurl').val(b.data('imageurl'));
    $('#efb_order').val(b.data('order') || 0);
    $('#efb_status').prop('checked', String(b.data('status')) === '1');
});
</script>
@endsection
