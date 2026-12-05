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
