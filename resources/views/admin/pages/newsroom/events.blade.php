@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <section class="content-header">
        <div class="container-fluid">
            <h1 style="font-family:'Fraunces',serif;color:#7A1C1C;font-weight:800;">Bhutan Upcoming Events Calendar</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Add Calendar Event</h3></div>
                        <form action="{{ route('admin.newsroom.events.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Event Title</label>
                                    <input type="text" name="title" required class="form-control" placeholder="e.g. Paro Tshechu">
                                </div>
                                <div class="form-group">
                                    <label>Dzongkha Title</label>
                                    <input type="text" name="dzongkha_title" class="form-control" placeholder="སྤ་རོ་ཚེས་བཅུ།">
                                </div>
                                <div class="row">
                                    <div class="col-4 form-group">
                                        <label>Day</label>
                                        <input type="text" name="day_label" required class="form-control" placeholder="04">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Month</label>
                                        <input type="text" name="month_label" required class="form-control" placeholder="DEC">
                                    </div>
                                    <div class="col-4 form-group">
                                        <label>Year</label>
                                        <input type="text" name="year_label" class="form-control" value="2026">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Venue / Dzongkhag</label>
                                    <input type="text" name="location" required class="form-control" placeholder="Tashichho Dzong">
                                </div>
                                <div class="form-group">
                                    <label>Short Description</label>
                                    <textarea name="description" rows="2" class="form-control"></textarea>
                                </div>
                                <button type="submit" class="btn btn-druk btn-block">Add Event</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;">Published Events</h3></div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="Bhutan calendar events" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date Tile</th>
                                            <th>Event &amp; Venue</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($events as $ev)
                                            <tr>
                                                <td>
                                                    <span class="badge badge-danger">{{ $ev->month_label }}</span>
                                                    <strong class="d-block" style="font-size:1.1rem;">{{ $ev->day_label }}</strong>
                                                </td>
                                                <td>
                                                    <strong>{{ $ev->title }}</strong>
                                                    @if($ev->dzongkha_title)<span class="text-muted small"> • {{ $ev->dzongkha_title }}</span>@endif
                                                    <div class="small text-muted">📍 {{ $ev->location }} — {{ \Illuminate\Support\Str::limit($ev->description, 70) }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $ev->status ? 'success' : 'secondary' }}">{{ $ev->status ? 'Visible' : 'Hidden' }}</span>
                                                </td>
                                                <td class="d-flex" style="gap:0.35rem;">
                                                    <button type="button"
                                                            class="btn btn-xs btn-outline-info edit-event-btn"
                                                            data-toggle="modal"
                                                            data-target="#editEventModal"
                                                            data-url="{{ route('admin.newsroom.events.update', $ev->id) }}"
                                                            data-title="{{ $ev->title }}"
                                                            data-dz="{{ $ev->dzongkha_title }}"
                                                            data-day="{{ $ev->day_label }}"
                                                            data-month="{{ $ev->month_label }}"
                                                            data-year="{{ $ev->year_label }}"
                                                            data-location="{{ $ev->location }}"
                                                            data-desc="{{ $ev->description }}"
                                                            data-status="{{ $ev->status ? 1 : 0 }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.newsroom.events.destroy', $ev->id) }}" method="POST" onsubmit="return confirm('Delete this event?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted py-4">No events scheduled yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">{{ $events->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="editEventModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content druk-glass-card">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" style="color:#7A1C1C;">Edit Bhutan Event</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editEventForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Event Title</label>
                        <input type="text" name="title" id="ev_title" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Dzongkha Title</label>
                        <input type="text" name="dzongkha_title" id="ev_dz" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-4 form-group"><label>Day</label><input type="text" name="day_label" id="ev_day" required class="form-control"></div>
                        <div class="col-4 form-group"><label>Month</label><input type="text" name="month_label" id="ev_month" required class="form-control"></div>
                        <div class="col-4 form-group"><label>Year</label><input type="text" name="year_label" id="ev_year" class="form-control"></div>
                    </div>
                    <div class="form-group"><label>Venue / Dzongkhag</label><input type="text" name="location" id="ev_loc" required class="form-control"></div>
                    <div class="form-group"><label>Description</label><textarea name="description" id="ev_desc" rows="2" class="form-control"></textarea></div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="ev_status" name="status" value="1">
                        <label class="custom-control-label" for="ev_status">Visible on Public Homepage</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-druk btn-sm">Update Event</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js_content')
<script>
$(document).on('click', '.edit-event-btn', function () {
    var b = $(this);
    $('#editEventForm').attr('action', b.data('url'));
    $('#ev_title').val(b.data('title'));
    $('#ev_dz').val(b.data('dz'));
    $('#ev_day').val(b.data('day'));
    $('#ev_month').val(b.data('month'));
    $('#ev_year').val(b.data('year'));
    $('#ev_loc').val(b.data('location'));
    $('#ev_desc').val(b.data('desc'));
    $('#ev_status').prop('checked', Number(b.data('status')) === 1);
});
</script>
@endsection
