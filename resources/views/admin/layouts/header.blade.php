<nav class="main-header navbar navbar-expand navbar-light">
    <ul class="navbar-nav align-items-center">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
                <i class="fas fa-bars" style="color:#7A1C1C;"></i>
            </a>
        </li>
        <li class="nav-item d-none d-md-flex align-items-center ml-2">
            <span class="badge-role-pill {{ Auth::user()->hasRole('super-admin') ? 'is-super' : '' }}">
                <i class="fas fa-shield-alt"></i>
                {{ Auth::user()->roleLabel() }} • {{ Auth::user()->bureau_location ?: 'Thimphu' }}
            </span>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
        @php
            $admUnread = adminUnreadNotificationsCount();
            $admAlerts = adminRecentNotifications(10);
        @endphp
        <li class="nav-item dropdown mr-2">
            <a class="nav-link" data-toggle="dropdown" href="#" title="Admin Notifications" aria-label="Admin Notifications">
                <i class="fas fa-bell" style="color:#7A1C1C;"></i>
                @if($admUnread > 0)
                    <span class="badge badge-warning navbar-badge font-weight-bold">{{ $admUnread }}</span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow border-0 p-0" style="width:330px;max-width:92vw;border-radius:12px;overflow:hidden;">
                <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background:#7A1C1C;color:#FFFFFF;">
                    <strong class="small"><i class="fas fa-bell mr-1"></i> Notifications ({{ $admUnread }} unread)</strong>
                    @if($admUnread > 0)
                        <form action="{{ route('admin.newsroom.notifications.read_all') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-xs btn-light font-weight-bold">Mark all read</button>
                        </form>
                    @endif
                </div>
                <div style="max-height:310px;overflow-y:auto;">
                    @forelse($admAlerts as $al)
                        <form action="{{ route('admin.newsroom.notifications.read_one', $al->id) }}" method="POST" class="m-0 border-bottom">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 px-3 text-wrap {{ !$al->is_read ? 'bg-light font-weight-bold' : '' }}" style="white-space:normal;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <span class="small text-dark">{{ $al->title }}</span>
                                    @if(!$al->is_read)<span class="badge badge-danger ml-1">New</span>@endif
                                </div>
                                @if($al->message)
                                    <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($al->message, 85) }}</div>
                                @endif
                                <small class="text-muted">{{ optional($al->created_at)->diffForHumans() }}</small>
                            </button>
                        </form>
                    @empty
                        <div class="p-3 text-center text-muted small">No notifications yet.</div>
                    @endforelse
                </div>
                <div class="p-2 bg-light border-top">
                    <form action="{{ route('admin.newsroom.notifications.broadcast') }}" method="POST" class="d-flex" style="gap:0.35rem;">
                        @csrf
                        <input type="text" name="title" required class="form-control form-control-sm" placeholder="Send quick alert to readers...">
                        <button type="submit" class="btn btn-xs btn-druk">Send</button>
                    </form>
                </div>
            </div>
        </li>

        <li class="nav-item mr-2">
            <a href="{{ route('admin.newsroom.tips') }}" class="nav-link" title="Reader News Tips">
                <i class="fas fa-inbox" style="color:#7A1C1C;"></i>
                @if(recentNewsroomTipsCount() > 0)
                    <span class="badge badge-danger navbar-badge">{{ recentNewsroomTipsCount() }}</span>
                @endif
            </a>
        </li>

        <li class="nav-item mr-2 d-none d-sm-inline-block">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-druk-gold">
                <i class="fas fa-external-link-alt mr-1"></i> Live Paper
            </a>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                <span class="mr-2 font-weight-bold d-none d-sm-inline" style="color:#211815;">
                    {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                </span>
                <span class="badge-role-pill">
                    <i class="fas fa-user-circle"></i>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius:12px;">
                <div class="dropdown-header text-left">
                    <strong class="d-block">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong>
                    <small class="text-muted">{{ Auth::user()->email }}</small>
                </div>
                <div class="dropdown-divider"></div>
                @if(Auth::user()->hasRole('super-admin'))
                    <a href="{{ route('admin.super.control') }}" class="dropdown-item">
                        <i class="fas fa-crown mr-2 text-warning"></i> Super Command Center
                    </a>
                @endif
                <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                    <i class="fas fa-tachometer-alt mr-2 text-secondary"></i> Dashboard
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('logout') }}" class="dropdown-item text-danger font-weight-bold">
                    <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                </a>
            </div>
        </li>
    </ul>
</nav>
<div class="druk-brocade-strip" aria-hidden="true"></div>
