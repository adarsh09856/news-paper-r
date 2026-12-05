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
                                                <td>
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
@endsection
