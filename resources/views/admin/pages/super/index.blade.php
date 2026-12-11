@extends('admin.master')

@section('main_content')
<div class="content-wrapper">
    @include('admin.layouts._message')

    @if(session('super_status'))
        <div class="alert alert-success alert-dismissible fade show m-3">
            <strong>Super Admin Action:</strong> {{ session('super_status') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="content-header">
        <div class="container-fluid">
            <div class="druk-glass-maroon p-4 mb-2">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div style="font-size:0.72rem;letter-spacing:0.18em;color:#F2D98B;font-weight:800;">
                            👑 SUPER ADMIN EXCLUSIVE GOVERNANCE
                        </div>
                        <h1 class="m-0 mt-1" style="font-family:'Fraunces',serif;font-weight:800;font-size:1.85rem;color:#FFFFFF;">
                            Gyalchi Sarshog Super Command Center
                        </h1>
                        <p class="m-0 mt-1" style="color:rgba(255,255,255,0.8);font-size:0.88rem;">
                            Control live website feature modules, staff RBAC roles, announcement banners, caches, and audit security telemetry.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <span class="badge badge-warning p-2">PHP {{ $systemStats['php_version'] }} • Laravel {{ $systemStats['laravel_version'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            {{-- System Snapshot --}}
            <div class="druk-kpi-grid">
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Articles &amp; Categories</div>
                    <div class="druk-kpi-value">{{ $systemStats['total_news'] }} / {{ $systemStats['total_categories'] }}</div>
                </div>
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Total Article Reads</div>
                    <div class="druk-kpi-value">{{ number_format($systemStats['total_views']) }}</div>
                </div>
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">Tips (New / Total)</div>
                    <div class="druk-kpi-value">{{ $systemStats['new_tips'] }} / {{ $systemStats['total_tips'] }}</div>
                </div>
                <div class="druk-kpi-card">
                    <div class="druk-kpi-label">e-Papers &amp; Events</div>
                    <div class="druk-kpi-value">{{ $systemStats['total_epapers'] }} / {{ $systemStats['total_events'] }}</div>
                </div>
            </div>

            <div class="row">
                {{-- 1. Live Public Feature Flags & Global Banner --}}
                <div class="col-lg-6 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-toggle-on mr-2"></i>Public Feature Modules &amp; Live Announcement</h3></div>
                        <form action="{{ route('admin.super.features.update') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                @php
                                    $featureList = [
                                        'enable_breaking_ticker' => 'Breaking News Wire Ticker',
                                        'enable_auto_translate' => 'Automatic Dzongkha → English Newspaper Translation',
                                        'enable_visual_stories' => 'Homepage Landscape Advertisers Carousel',
                                        'enable_reader_polls' => 'Reader Poll Widgets (Home & Sidebar)',
                                        'enable_epaper_section' => 'e-Paper PDF Publications Showcase',
                                        'enable_live_video' => 'Dark Live Video & 4-Video Showcase',
                                        'enable_reader_comments' => 'Article Detail Reader Comment Threads',
                                        'enable_newsletter' => 'Morning Newsletter Signups',
                                        'enable_footer_facebook' => 'Footer Facebook Feed Card',
                                        'rate_auto_sync' => 'Automatic Live FX Currency Rates (BTN)',
                                        'enable_article_reading_tools' => 'Article Progress Bar, Read Time, Font Size & Bookmark',
                                        'enable_article_share' => 'Article Social Share & Copy Link Toolbar',
                                        'enable_article_author_box' => 'Article Author / Correspondent Profile Box',
                                        'enable_article_sidebar_widgets' => 'Article Sidebar Widgets (Trending, Wire, Markets & Poll)',
                                        'enable_article_more_stories' => 'Article Extended Related & Cross-Desk Stories',
                                        'enable_article_ads' => 'Article & Category Admin Sponsor Ad Slots',
                                        'enable_article_cta_newsletter' => 'End-of-Article Morning Briefing CTA',
                                    ];
                                @endphp
                                @foreach($featureList as $fKey => $fLabel)
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success mb-2">
                                        <input type="checkbox" class="custom-control-input" id="flag_{{ $fKey }}" name="{{ $fKey }}" value="1"
                                               {{ (($settingsMap[$fKey] ?? '1') === '1') ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="flag_{{ $fKey }}">{{ $fLabel }}</label>
                                    </div>
                                @endforeach

                                <div class="form-group mt-3">
                                    <label class="font-weight-bold">Top Site Announcement / Alert Banner (leave blank to hide)</label>
                                    <input type="text" name="maintenance_banner" class="form-control" value="{{ $settingsMap['maintenance_banner'] ?? '' }}" placeholder="e.g. Live coverage: National Day celebrations from Changlimithang...">
                                </div>

                                <button type="submit" class="btn btn-druk mt-2">Apply Site Feature Flags</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- 2. System Maintenance & Role Matrix --}}
                <div class="col-lg-6 mb-4">
                    <div class="card druk-glass-card h-100">
                        <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-cogs mr-2"></i>System Actions &amp; Role Matrix</h3></div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap mb-4">
                                <form action="{{ route('admin.super.system.action') }}" method="POST" class="mr-2 mb-2">
                                    @csrf
                                    <input type="hidden" name="action" value="clear_cache">
                                    <button type="submit" class="btn btn-sm btn-druk"><i class="fas fa-broom mr-1"></i> Clear App / Route / View Cache</button>
                                </form>
                                <form action="{{ route('admin.super.system.action') }}" method="POST" class="mb-2">
                                    @csrf
                                    <input type="hidden" name="action" value="seed_bhutan">
                                    <button type="submit" class="btn btn-sm btn-druk-gold"><i class="fas fa-sync-alt mr-1"></i> Sync Bhutan Newsroom Defaults</button>
                                </form>
                            </div>

                            <h6 class="font-weight-bold" style="color:#7A1C1C;">Active Roles &amp; Permissions</h6>
                            <div tabindex="0" role="region" aria-label="Role permission matrix" class="table-wrapper">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Role</th>
                                            <th>Permissions Granted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($roles as $rl)
                                            <tr>
                                                <td><strong>{{ $rl->slug === 'accountent' ? 'Accountant' : $rl->name }}</strong><br><small class="text-muted">{{ $rl->slug === 'accountent' ? 'accountant (legacy: accountent)' : $rl->slug }}</small></td>
                                                <td>
                                                    @forelse($rl->permissions as $prm)
                                                        <span class="badge badge-info mr-1">{{ $prm->name }}</span>
                                                    @empty
                                                        <span class="text-muted small">Scoped access via role gate</span>
                                                    @endforelse
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Instant Staff Role, Bureau & Account Status Controls --}}
            <div class="card druk-glass-card mb-4">
                <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-user-shield mr-2"></i>Live Staff Role, Bureau &amp; Access Control</h3></div>
                <div class="card-body p-3">
                    <div tabindex="0" role="region" aria-label="Staff access control table" class="table-wrapper">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Staff Member</th>
                                    <th>Role Assignment</th>
                                    <th>Bureau &amp; Beat</th>
                                    <th>Status</th>
                                    <th>Apply</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $usr)
                                    <tr>
                                        <td>
                                            <strong>{{ $usr->first_name }} {{ $usr->last_name }}</strong>
                                            <div class="small text-muted">{{ $usr->email }}</div>
                                        </td>
                                        <form action="{{ route('admin.super.user.role', $usr->id) }}" method="POST">
                                            @csrf
                                            <td>
                                                <select name="user_type" class="form-control form-control-sm">
                                                    <option value="4" {{ (string) $usr->user_type === '4' ? 'selected' : '' }}>Super Admin (4)</option>
                                                    <option value="3" {{ (string) $usr->user_type === '3' ? 'selected' : '' }}>Admin (3)</option>
                                                    <option value="2" {{ (string) $usr->user_type === '2' ? 'selected' : '' }}>Editor (2)</option>
                                                    <option value="0" {{ (string) $usr->user_type === '0' ? 'selected' : '' }}>Reporter (0)</option>
                                                    <option value="1" {{ (string) $usr->user_type === '1' ? 'selected' : '' }}>Accountant (1)</option>
                                                </select>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <input type="text" name="bureau_location" class="form-control form-control-sm mr-1" value="{{ $usr->bureau_location }}" placeholder="Bureau">
                                                    <input type="text" name="beat_title" class="form-control form-control-sm" value="{{ $usr->beat_title }}" placeholder="Beat">
                                                </div>
                                            </td>
                                            <td>
                                                <select name="is_active" class="form-control form-control-sm">
                                                    <option value="1" {{ (int) $usr->is_active === 1 ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ (int) $usr->is_active === 0 ? 'selected' : '' }}>Suspended</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button type="submit" class="btn btn-sm btn-druk">Update</button>
                                            </td>
                                        </form>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 4. Full Audit Trail --}}
            <div class="card druk-glass-card">
                <div class="card-header"><h3 class="card-title font-weight-bold" style="color:#7A1C1C;"><i class="fas fa-history mr-2"></i>Newsroom Security &amp; Editorial Audit Log</h3></div>
                <div class="card-body p-3">
                    <div tabindex="0" role="region" aria-label="Full audit log table" class="table-wrapper">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Actor</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                    <th>Target</th>
                                    <th>Description</th>
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($auditLogs as $log)
                                    <tr>
                                        <td><strong>{{ $log->user_name ?: 'System' }}</strong></td>
                                        <td>{{ $log->role_name ?: 'System' }}</td>
                                        <td><span class="badge badge-dark">{{ $log->action }}</span></td>
                                        <td class="small text-muted">{{ $log->target_type }}#{{ $log->target_id }}</td>
                                        <td class="small">{{ $log->details }}</td>
                                        <td class="small text-muted">{{ optional($log->created_at)->format('d M H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-3">No audit entries logged yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
