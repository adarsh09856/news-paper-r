@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Digital e-Paper Editions &amp; Paid Subscriptions Control</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            {{-- 1. Paid Subscription Gate & Plan Settings --}}
            <div class="card druk-glass-card mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                        <i class="fas fa-lock mr-2"></i>Paid e-Paper Access Gate &amp; Plan Control
                    </h3>
                    <a href="{{ route('epaper.subscribe') }}" target="_blank" class="btn btn-xs btn-outline-primary font-weight-bold">
                        Open Public Subscribe Page ↗
                    </a>
                </div>
                <form action="{{ route('admin.newsroom.epapers.settings') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row align-items-center mb-3">
                            <div class="col-md-5 mb-2 mb-md-0">
                                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <input type="checkbox" class="custom-control-input" id="epaper_require_subscription" name="epaper_require_subscription" value="1"
                                           {{ (($settingsMap['epaper_require_subscription'] ?? '1') === '1') ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="epaper_require_subscription">
                                        Require Paid Subscription for Read &amp; Download PDF
                                    </label>
                                </div>
                                <small class="text-muted">When enabled, non-subscribers can browse covers but must verify/pay before reading or downloading.</small>
                            </div>
                            <div class="col-md-3 form-group mb-2 mb-md-0">
                                <label class="mb-1">Plan Price Badge</label>
                                <input type="text" name="epaper_plan_price" class="form-control form-control-sm" value="{{ $settingsMap['epaper_plan_price'] ?? 'Nu. 500 / Year' }}">
                            </div>
                            <div class="col-md-4 form-group mb-0">
                                <label class="mb-1">Plan Title (English)</label>
                                <input type="text" name="epaper_plan_name_en" class="form-control form-control-sm" value="{{ $settingsMap['epaper_plan_name_en'] ?? 'Annual Digital e-Paper Subscription' }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="mb-1">Plan Title (Dzongkha)</label>
                                <input type="text" name="epaper_plan_name_dz" class="form-control form-control-sm" value="{{ $settingsMap['epaper_plan_name_dz'] ?? 'ལོ་བསྟར་གློག་རིག་ཚགས་པར་མངགས་ཉོ།' }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="mb-1">Bank / mBoB Payment Instructions (English)</label>
                                <textarea name="epaper_payment_instructions_en" rows="2" class="form-control form-control-sm">{{ $settingsMap['epaper_payment_instructions_en'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="mb-1">Bank / mBoB Instructions (Dzongkha)</label>
                                <textarea name="epaper_payment_instructions_dz" rows="2" class="form-control form-control-sm">{{ $settingsMap['epaper_payment_instructions_dz'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="row align-items-center border-top pt-3 mt-1">
                            <div class="col-md-4 form-group">
                                <label class="mb-1"><i class="fas fa-qrcode mr-1 text-danger"></i> Upload Payment QR Code Image</label>
                                <input type="file" name="epaper_payment_qr_file" accept="image/*" class="form-control form-control-sm">
                                <div class="d-flex align-items-center mt-2" style="gap:0.6rem;">
                                    @php $qrImgPath = $settingsMap['epaper_payment_qr'] ?? 'public/uploads/images/gyalchi/default-payment-qr.svg'; @endphp
                                    <img src="{{ asset($qrImgPath) }}" alt="Current Payment QR" style="width:58px;height:58px;object-fit:contain;border:1px solid #ddd;border-radius:6px;background:#fff;padding:2px;">
                                    <label class="small text-muted mb-0">
                                        <input type="checkbox" name="reset_default_qr" value="1"> Reset to default QR
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="mb-1">Bank / mBoB Account Label</label>
                                <input type="text" name="epaper_bank_account" class="form-control form-control-sm" value="{{ $settingsMap['epaper_bank_account'] ?? 'Bank of Bhutan • A/C: 100915334 • Gyalchi Sarshog' }}">
                                <label class="mb-1 mt-2">QR Caption (English)</label>
                                <input type="text" name="epaper_qr_caption_en" class="form-control form-control-sm" value="{{ $settingsMap['epaper_qr_caption_en'] ?? 'Scan QR with mBoB / mPay, upload screenshot & enter Transaction ID below.' }}">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="mb-1">QR Caption (Dzongkha)</label>
                                <textarea name="epaper_qr_caption_dz" rows="3" class="form-control form-control-sm">{{ $settingsMap['epaper_qr_caption_dz'] ?? 'འབྲུག་དངུལ་ཁང་ mBoB / mPay QR འདི་སྐེན་འབད་དེ་ དངུལ་སྤྲོད་དཔར་དང་འབྱོར་ཨང་བཙུགས་གནང་།' }}</textarea>
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="btn btn-sm btn-druk font-weight-bold">
                                <i class="fas fa-save mr-1"></i> Save Subscription Gate &amp; Plan Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- 2. Publish & Manage Editions --}}
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Publish New e-Paper</h3></div>
                        <form action="{{ route('admin.newsroom.epapers.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Edition Title</label>
                                    <input type="text" name="title" required class="form-control" placeholder="01 December 2026 Edition">
                                </div>
                                <div class="form-group">
                                    <label>Dzongkha Heading</label>
                                    <input type="text" name="dzongkha_title" class="form-control" value="རྒྱལ་སྤྱི་གསར་ཤོག།">
                                </div>
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <label>Edition Date</label>
                                        <input type="date" name="edition_date" required class="form-control" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-6 form-group">
                                        <label>Badge Label</label>
                                        <input type="text" name="edition_label" class="form-control" value="TODAY">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 form-group">
                                        <label>Pages Count</label>
                                        <input type="number" name="pages_count" required class="form-control" value="12">
                                    </div>
                                    <div class="col-7 form-group">
                                        <label>Languages</label>
                                        <input type="text" name="language_label" class="form-control" value="Dzongkha & English">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Front Page Summary</label>
                                    <textarea name="summary" rows="2" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>PDF File (optional, max 20MB)</label>
                                    <input type="file" name="pdf_file" accept="application/pdf" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Cover Image (optional)</label>
                                    <input type="file" name="cover_image" accept="image/*" class="form-control">
                                </div>
                                <div class="custom-control custom-checkbox mb-3">
                                    <input type="checkbox" class="custom-control-input" id="ep_store_free" name="is_free" value="1">
                                    <label class="custom-control-label" for="ep_store_free">Allow Free Sample (bypass subscription gate for this issue)</label>
                                </div>
                                <button type="submit" class="btn btn-druk btn-block">Publish e-Paper Edition</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Published Editions</h3></div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="e-Paper editions list" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Edition</th>
                                            <th>Access Mode</th>
                                            <th>PDF &amp; Reads</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($epapers as $ep)
                                            <tr>
                                                <td>
                                                    <span class="badge badge-warning">{{ $ep->edition_label }}</span>
                                                    <strong class="d-block mt-1">{{ $ep->title }}</strong>
                                                    <small class="text-muted">{{ optional($ep->edition_date)->format('d M Y') }} • {{ $ep->pages_count }}P</small>
                                                </td>
                                                <td>
                                                    @if(!empty($ep->is_free))
                                                        <span class="badge badge-info">Free Sample</span>
                                                    @else
                                                        <span class="badge badge-dark">🔒 Paid Subscribers</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ep->pdf_path)
                                                        <span class="badge badge-success">PDF Ready</span>
                                                    @else
                                                        <span class="badge badge-light border">Preview Cover</span>
                                                    @endif
                                                    <small class="d-block text-muted mt-1">{{ $ep->downloads_count }} reads</small>
                                                </td>
                                                <td class="d-flex" style="gap:0.35rem;">
                                                    <button type="button"
                                                            class="btn btn-xs btn-outline-info edit-epaper-btn"
                                                            data-toggle="modal"
                                                            data-target="#editEpaperModal"
                                                            data-url="{{ route('admin.newsroom.epapers.update', $ep->id) }}"
                                                            data-title="{{ $ep->title }}"
                                                            data-dz="{{ $ep->dzongkha_title }}"
                                                            data-date="{{ optional($ep->edition_date)->format('Y-m-d') }}"
                                                            data-label="{{ $ep->edition_label }}"
                                                            data-pages="{{ $ep->pages_count }}"
                                                            data-lang="{{ $ep->language_label }}"
                                                            data-summary="{{ $ep->summary }}"
                                                            data-free="{{ $ep->is_free ? 1 : 0 }}"
                                                            data-status="{{ $ep->status ? 1 : 0 }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.newsroom.epapers.destroy', $ep->id) }}" method="POST" onsubmit="return confirm('Remove this e-Paper?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted py-4">No e-Paper editions found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">{{ $epapers->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Paid e-Paper Subscribers Management CRUD --}}
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-user-plus mr-2"></i>Add Paid Subscriber</h3></div>
                        <form action="{{ route('admin.newsroom.epapers.subscribers.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Subscriber Full Name</label>
                                    <input type="text" name="subscriber_name" required class="form-control" placeholder="Tashi Dorji">
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" required class="form-control" placeholder="subscriber@example.com">
                                </div>
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <label>Phone Number</label>
                                        <input type="text" name="phone" class="form-control" placeholder="17xxxxxx">
                                    </div>
                                    <div class="col-6 form-group">
                                        <label>Amount (Nu.)</label>
                                        <input type="number" name="amount_ngultrum" class="form-control" value="500" min="0">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <label>Payment Ref</label>
                                        <input type="text" name="payment_reference" class="form-control" placeholder="JR-2026-...">
                                    </div>
                                    <div class="col-6 form-group">
                                        <label>Valid Until</label>
                                        <input type="date" name="expires_at" class="form-control" value="{{ now()->addYear()->toDateString() }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" selected>Active (Instant Read &amp; Download Access)</option>
                                        <option value="pending">Pending Verification</option>
                                        <option value="expired">Expired / Suspended</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-druk btn-block">Add &amp; Save Subscriber</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-users mr-2"></i>Paid e-Paper Subscribers</h3></div>
                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Subscriber</th>
                                            <th>Payment, TXN &amp; Proof (SS)</th>
                                            <th>Validity</th>
                                            <th>Status</th>
                                            <th>Controls</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($subscriptions as $sub)
                                            <tr>
                                                <td>
                                                    <strong>{{ $sub->subscriber_name }}</strong>
                                                    <div class="small text-muted">{{ $sub->email }} @if($sub->phone) • {{ $sub->phone }} @endif</div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light border">Nu. {{ $sub->amount_ngultrum }}</span>
                                                    <div class="small text-muted">{{ $sub->payment_method }} • TXN: <strong>{{ $sub->payment_reference ?: 'N/A' }}</strong></div>
                                                    @if(!empty($sub->payment_screenshot))
                                                        <a href="{{ asset($sub->payment_screenshot) }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-info mt-1">
                                                            <i class="fas fa-image mr-1"></i> View SS
                                                        </a>
                                                    @endif
                                                </td>
                                                <td class="small">
                                                    {{ optional($sub->expires_at)->format('d M Y') ?: 'Unlimited' }}
                                                </td>
                                                <td>
                                                    @if($sub->status === 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @elseif($sub->status === 'pending')
                                                        <span class="badge badge-warning">Pending</span>
                                                    @elseif($sub->status === 'rejected')
                                                        <span class="badge badge-danger">Rejected</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($sub->status) }}</span>
                                                    @endif
                                                </td>
                                                <td class="d-flex flex-wrap" style="gap:0.25rem;">
                                                    @if($sub->status !== 'active')
                                                        <form action="{{ route('admin.newsroom.epapers.subscribers.update', $sub->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="quick_action" value="activate">
                                                            <button type="submit" class="btn btn-xs btn-success" title="Verify & Activate">Verify &amp; Activate</button>
                                                        </form>
                                                        @if($sub->status === 'pending')
                                                            <form action="{{ route('admin.newsroom.epapers.subscribers.update', $sub->id) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="quick_action" value="reject">
                                                                <button type="submit" class="btn btn-xs btn-outline-warning" title="Reject Proof">Reject</button>
                                                            </form>
                                                        @endif
                                                    @else
                                                        <form action="{{ route('admin.newsroom.epapers.subscribers.update', $sub->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="quick_action" value="extend_year">
                                                            <button type="submit" class="btn btn-xs btn-outline-primary" title="Extend +1 Year">+1 Yr</button>
                                                        </form>
                                                        <form action="{{ route('admin.newsroom.epapers.subscribers.update', $sub->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="quick_action" value="suspend">
                                                            <button type="submit" class="btn btn-xs btn-outline-warning" title="Revoke/Expire">Revoke</button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('admin.newsroom.epapers.subscribers.destroy', $sub->id) }}" method="POST" onsubmit="return confirm('Delete this subscriber record?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted py-4">No paid subscribers yet. Add one on the left or wait for reader requests.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">{{ $subscriptions->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="editEpaperModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content druk-glass-card">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" style="color:#7A1C1C;">Edit e-Paper Edition</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editEpaperForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group"><label>Edition Title</label><input type="text" name="title" id="ep_title" required class="form-control"></div>
                    <div class="form-group"><label>Dzongkha Heading</label><input type="text" name="dzongkha_title" id="ep_dz" class="form-control"></div>
                    <div class="row">
                        <div class="col-6 form-group"><label>Date</label><input type="date" name="edition_date" id="ep_date" required class="form-control"></div>
                        <div class="col-6 form-group"><label>Badge</label><input type="text" name="edition_label" id="ep_label" class="form-control"></div>
                    </div>
                    <div class="row">
                        <div class="col-4 form-group"><label>Pages</label><input type="number" name="pages_count" id="ep_pages" required class="form-control"></div>
                        <div class="col-8 form-group"><label>Languages</label><input type="text" name="language_label" id="ep_lang" class="form-control"></div>
                    </div>
                    <div class="form-group"><label>Summary</label><textarea name="summary" id="ep_summary" rows="2" class="form-control"></textarea></div>
                    <div class="form-group"><label>Replace PDF (optional)</label><input type="file" name="pdf_file" accept="application/pdf" class="form-control"></div>
                    <div class="custom-control custom-checkbox mb-2">
                        <input type="checkbox" class="custom-control-input" id="ep_free" name="is_free" value="1">
                        <label class="custom-control-label" for="ep_free">Free Sample (No Paid Subscription Needed)</label>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="ep_status" name="status" value="1">
                        <label class="custom-control-label" for="ep_status">Visible on Public Site</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-druk btn-sm">Update e-Paper</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js_content')
<script>
$(document).on('click', '.edit-epaper-btn', function () {
    var b = $(this);
    $('#editEpaperForm').attr('action', b.data('url'));
    $('#ep_title').val(b.data('title'));
    $('#ep_dz').val(b.data('dz'));
    $('#ep_date').val(b.data('date'));
    $('#ep_label').val(b.data('label'));
    $('#ep_pages').val(b.data('pages'));
    $('#ep_lang').val(b.data('lang'));
    $('#ep_summary').val(b.data('summary'));
    $('#ep_free').prop('checked', Number(b.data('free')) === 1);
    $('#ep_status').prop('checked', Number(b.data('status')) === 1);
});
</script>
@endsection
