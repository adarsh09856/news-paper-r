@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <div class="content-header">
        <div class="container-fluid">
            <div class="druk-glass-maroon p-4 mb-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div style="font-size:0.72rem;letter-spacing:0.18em;color:#F2D98B;font-weight:800;">
                            རྒྱལ་སྤྱི་གསར་ཤོག། • BUREAU CORRESPONDENT DESK
                        </div>
                        <h1 class="m-0 mt-1" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.75rem;color:#FFFFFF;">
                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.82);font-size:0.88rem;">
                            {{ Auth::user()->roleLabel() }} • {{ Auth::user()->beat_title ?: 'Field Desk' }} ({{ Auth::user()->bureau_location ?: 'Thimphu' }})
                        </p>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <a href="{{ route('admin.news.create') }}" class="btn btn-druk-gold btn-sm">
                            <i class="fas fa-plus mr-1"></i> File New Report
                        </a>
                        <a href="{{ route('admin.newsroom.tips') }}" class="btn btn-light btn-sm ml-1" style="color:#7A1C1C;font-weight:700;">
                            <i class="fas fa-inbox mr-1"></i> View Tips
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="druk-kpi-grid">
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">My Total Stories</div>
                    <div class="druk-kpi-value">{{ number_format($myStoriesCount) }}</div>
                    <div class="druk-kpi-sub">Filed by your bureau account</div>
                </div>
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Published Live</div>
                    <div class="druk-kpi-value">{{ number_format($myPublishedCount) }}</div>
                    <div class="druk-kpi-sub">Approved on Gyalchi Sarshog</div>
                </div>
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">My Readership Reach</div>
                    <div class="druk-kpi-value">{{ number_format($myViewsCount) }}</div>
                    <div class="druk-kpi-sub">Combined views across reports</div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-newspaper mr-2"></i>My Recent Dispatches
                            </h3>
                        </div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="My recent news dispatches" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Views</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($myRecentNews as $story)
                                            <tr>
                                                <td><strong>{{ \Illuminate\Support\Str::limit($story->title, 55) }}</strong></td>
                                                <td>{{ number_format((int) $story->viewers) }}</td>
                                                <td>
                                                    <span class="badge badge-{{ $story->status ? 'success' : 'warning' }}">
                                                        {{ $story->status ? 'Published' : 'Pending' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted py-3">No stories filed yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-lightbulb mr-2"></i>Assigned &amp; Incoming News Tips
                            </h3>
                        </div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="Assigned citizen tips" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tip</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($assignedTips as $tip)
                                            <tr>
                                                <td>
                                                    <strong>{{ $tip->sender_name }}</strong>
                                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($tip->tip_content, 65) }}</div>
                                                </td>
                                                <td>{{ $tip->location }}</td>
                                                <td><span class="badge badge-info">{{ strtoupper($tip->status) }}</span></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted py-3">No tips assigned yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
