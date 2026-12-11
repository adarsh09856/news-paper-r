@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    <div class="content-header">
        <div class="container-fluid">
            <div class="druk-glass-maroon p-4 mb-3">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div style="font-size:0.72rem;letter-spacing:0.18em;color:#F2D98B;font-weight:800;">
                            རྒྱལ་སྤྱི་གསར་ཤོག། • GYALCHI SARSHOG COMMAND CONSOLE
                        </div>
                        <h1 class="m-0 mt-1" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.85rem;color:#FFFFFF;">
                            Welcome, {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.8);font-size:0.9rem;">
                            Signed in as <strong>{{ Auth::user()->roleLabel() }}</strong> • {{ Auth::user()->bureau_location ?: 'Thimphu Bureau' }}
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                        <a href="{{ route('admin.news.create') }}" class="btn btn-druk-gold btn-sm mr-2 mb-1">
                            <i class="fas fa-plus mr-1"></i> Publish Story
                        </a>
                        <a href="{{ route('admin.newsroom.settings') }}" class="btn btn-light btn-sm mb-1" style="font-weight:700;color:#7A1C1C;">
                            <i class="fas fa-sliders-h mr-1"></i> Masthead
                        </a>
                        @if(Auth::user()->hasRole('super-admin'))
                            <a href="{{ route('admin.super.control') }}" class="btn btn-dark btn-sm mb-1" style="border:1px solid #C99A2B;color:#F2D98B;font-weight:700;">
                                <i class="fas fa-crown mr-1"></i> Super Control
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            {{-- 6 Glassmorphic KPI Metric Cards --}}
            <div class="druk-kpi-grid">
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Published Stories</div>
                    <div class="druk-kpi-value">{{ number_format($publish_news) }}</div>
                    <div class="druk-kpi-sub">{{ $unpublish_news }} drafts pending review</div>
                </div>

                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Total Readership Views</div>
                    <div class="druk-kpi-value">{{ number_format($total_views) }}</div>
                    <div class="druk-kpi-sub">Cumulative article reads across Bhutan</div>
                </div>

                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Breaking Wire Stories</div>
                    <div class="druk-kpi-value">{{ number_format($breaking_count) }}</div>
                    <div class="druk-kpi-sub">Live in public headline ticker</div>
                </div>

                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Reader News Tips</div>
                    <div class="druk-kpi-value">{{ number_format($new_tips_count) }}</div>
                    <div class="druk-kpi-sub">{{ $total_tips_count }} total citizen submissions</div>
                </div>

                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Subscribers &amp; Readers</div>
                    <div class="druk-kpi-value">{{ number_format($subscribe) }}</div>
                    <div class="druk-kpi-sub">{{ $comments_count }} reader comments logged</div>
                </div>

                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">e-Papers &amp; Events</div>
                    <div class="druk-kpi-value">{{ $epapers_count }} / {{ $events_count }}</div>
                    <div class="druk-kpi-sub">{{ $blogs_count }} essays • {{ $photos_count }} photos • {{ $team_count }} active staff</div>
                </div>
            </div>

            {{-- Charts Row --}}
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-chart-bar mr-2"></i>Category Readership &amp; Article Volume
                            </h3>
                        </div>
                        <div class="card-body">
                            <canvas id="drukCategoryChart" style="min-height:270px;max-height:300px;width:100%;"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-users mr-2"></i>Role-Based Newsroom Workforce
                            </h3>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <canvas id="drukRoleChart" style="min-height:210px;max-height:220px;"></canvas>
                            <div class="mt-3 pt-2" style="border-top:1px solid rgba(201,154,43,0.22);font-size:0.82rem;">
                                @foreach($roleBreakdown as $rLabel => $rCount)
                                    <span class="badge-role-pill mr-1 mb-1">{{ $rLabel }}: {{ $rCount }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Stories & News Tips Row --}}
            <div class="row">
                <div class="col-lg-7 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-newspaper mr-2"></i>Recent Newsroom Dispatches
                            </h3>
                            <a href="{{ route('admin.news') }}" class="btn btn-sm btn-druk">Manage All</a>
                        </div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="Recent news articles" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Headline</th>
                                            <th>Category</th>
                                            <th>Bureau</th>
                                            <th>Views</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentNews as $rNews)
                                            <tr>
                                                <td>
                                                    <strong>{{ \Illuminate\Support\Str::limit($rNews->title, 52) }}</strong>
                                                    <div class="small text-muted">By {{ $rNews->reporter_name }}</div>
                                                </td>
                                                <td><span class="badge badge-light border">{{ $rNews->category_name }}</span></td>
                                                <td>{{ $rNews->location ?: 'Thimphu' }}</td>
                                                <td><strong>{{ number_format((int) $rNews->viewers) }}</strong></td>
                                                <td>
                                                    @if($rNews->status)
                                                        <span class="badge badge-success">Published</span>
                                                    @else
                                                        <span class="badge badge-warning">Draft</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-inbox mr-2"></i>Citizen News Tips Inbox
                            </h3>
                            <a href="{{ route('admin.newsroom.tips') }}" class="btn btn-sm btn-druk">Open Desk</a>
                        </div>
                        <div class="card-body p-3">
                            <div tabindex="0" role="region" aria-label="Reader news tips" class="table-wrapper">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Sender &amp; Tip</th>
                                            <th>Dzongkhag</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentTips as $tip)
                                            <tr>
                                                <td>
                                                    <strong>{{ $tip->sender_name }}</strong>
                                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($tip->tip_content, 65) }}</div>
                                                </td>
                                                <td>{{ $tip->location }}</td>
                                                <td>
                                                    <span class="badge badge-{{ $tip->status === 'new' ? 'danger' : ($tip->status === 'assigned' ? 'info' : 'secondary') }}">
                                                        {{ strtoupper($tip->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-muted py-3">No citizen tips submitted yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Active Poll + Super Admin Audit Log Preview --}}
            <div class="row">
                <div class="col-lg-{{ Auth::user()->hasRole('super-admin') ? '5' : '12' }} mb-4">
                    <div class="card druk-glass-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                <i class="fas fa-poll mr-2"></i>Active Reader Poll Telemetry
                            </h3>
                            <a href="{{ route('admin.newsroom.polls') }}" class="btn btn-sm btn-druk-gold">Manage Polls</a>
                        </div>
                        <div class="card-body">
                            @if($activePoll)
                                @php $totPoll = max(1, (int) $activePoll->options->sum('votes_count')); @endphp
                                <h5 class="font-weight-bold mb-3">{{ $activePoll->question }}</h5>
                                @foreach($activePoll->options as $pOpt)
                                    @php $pPct = round(($pOpt->votes_count / $totPoll) * 100); @endphp
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between small font-weight-bold">
                                            <span>{{ $pOpt->label }}</span>
                                            <span>{{ $pPct }}% ({{ $pOpt->votes_count }})</span>
                                        </div>
                                        <div class="progress" style="height:8px;border-radius:99px;">
                                            <div class="progress-bar" style="width:{{ $pPct }}%;background:#7A1C1C;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="text-muted mb-0">No active reader poll set.</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if(Auth::user()->hasRole('super-admin'))
                    <div class="col-lg-7 mb-4">
                        <div class="card druk-glass-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold" style="color:#7A1C1C;">
                                    <i class="fas fa-crown mr-2 text-warning"></i>Super Admin Audit Stream
                                </h3>
                                <a href="{{ route('admin.super.control') }}" class="btn btn-sm btn-druk">Full Control Center</a>
                            </div>
                            <div class="card-body p-3">
                                <div tabindex="0" role="region" aria-label="Audit logs" class="table-wrapper">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Actor</th>
                                                <th>Action</th>
                                                <th>Details</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($auditLogs as $log)
                                                <tr>
                                                    <td><strong>{{ $log->user_name ?: 'System' }}</strong><br><small class="text-muted">{{ $log->role_name ?: 'System' }}</small></td>
                                                    <td><span class="badge badge-dark">{{ $log->action }}</span></td>
                                                    <td class="small">{{ \Illuminate\Support\Str::limit($log->details, 60) }}</td>
                                                    <td class="small text-muted">{{ optional($log->created_at)->diffForHumans() }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="text-center text-muted py-3">Audit logs record administrative actions live.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@section('js_content')
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    var catLabels = @json($categoryStats->pluck('name')->values());
    var catViews = @json($categoryStats->pluck('total_views')->map(function ($v) { return (int) $v; })->values());
    var catCounts = @json($categoryStats->pluck('articles_count')->map(function ($v) { return (int) $v; })->values());

    var catCtx = document.getElementById('drukCategoryChart');
    if (catCtx) {
        new Chart(catCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: catLabels,
                datasets: [{
                    label: 'Total Readership Views',
                    data: catViews,
                    backgroundColor: 'rgba(122, 28, 28, 0.85)',
                    borderColor: '#4D0F0F',
                    borderWidth: 1,
                    borderRadius: 6
                }, {
                    label: 'Published Articles',
                    data: catCounts,
                    backgroundColor: 'rgba(201, 154, 43, 0.9)',
                    borderColor: '#8B6A16',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
            }
        });
    }

    var roleLabels = @json(array_keys($roleBreakdown));
    var roleCounts = @json(array_values($roleBreakdown));
    var roleCtx = document.getElementById('drukRoleChart');
    if (roleCtx) {
        new Chart(roleCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: roleLabels,
                datasets: [{
                    data: roleCounts,
                    backgroundColor: ['#4D0F0F', '#7A1C1C', '#C99A2B', '#2F4A2E', '#102A43']
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
})();
</script>
@endsection
