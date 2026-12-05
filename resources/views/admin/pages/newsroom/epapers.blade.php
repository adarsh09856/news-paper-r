@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Digital e-Paper Editions &amp; PDF Archive</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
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
                                    <input type="text" name="dzongkha_title" class="form-control" value="འབྲུག་གི་གནས་ཚུལ།">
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
                                            <th>Pages &amp; Reads</th>
                                            <th>PDF File</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($epapers as $ep)
                                            <tr>
                                                <td>
                                                    <span class="badge badge-warning">{{ $ep->edition_label }}</span>
                                                    <strong class="d-block mt-1">{{ $ep->title }}</strong>
                                                    <small class="text-muted">{{ optional($ep->edition_date)->format('d M Y') }} • {{ $ep->language_label }}</small>
                                                </td>
                                                <td>{{ $ep->pages_count }} pages • <strong>{{ $ep->downloads_count }}</strong> reads</td>
                                                <td>
                                                    @if($ep->pdf_path)
                                                        <span class="badge badge-success">PDF Ready</span>
                                                    @else
                                                        <span class="badge badge-light border">Preview Cover</span>
                                                    @endif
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
    $('#ep_status').prop('checked', Number(b.data('status')) === 1);
});
</script>
@endsection
