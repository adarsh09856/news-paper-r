<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center">
        <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#C99A2B,#E6BA4E);color:#211815;font-family:'Fraunces',serif;font-weight:900;font-size:1.1rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-right:0.75rem;">
            G
        </div>
        <div style="line-height:1.15;">
            <span class="d-block" style="font-family:'Noto Serif Tibetan',serif;color:#F2D98B;font-size:0.88rem;font-weight:700;">{{ newsroomSetting('masthead_dz', 'རྒྱལ་སྤྱི་གསར་ཤོག།') }}</span>
            <span class="brand-text font-weight-bold" style="font-family:'Fraunces',serif;font-size:0.86rem;letter-spacing:0.1em;color:#FFFDF6;">{{ strtoupper(newsroomSetting('masthead_en', 'GYALCHI SARSHOG')) }}</span>
        </div>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center" style="border-bottom:1px solid rgba(242,217,139,0.2);">
            <div class="image">
                <div style="width:36px;height:36px;border-radius:50%;background:rgba(242,217,139,0.18);border:1px solid #C99A2B;color:#F2D98B;display:flex;align-items:center;justify-content:center;font-weight:800;">
                    {{ strtoupper(substr(Auth::user()->first_name ?: 'A', 0, 1)) }}
                </div>
            </div>
            <div class="info">
                <a href="{{ route('admin.dashboard') }}" class="d-block font-weight-bold" style="color:#FFFDF6;">
                    {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                </a>
                <small style="color:#F2D98B;">{{ Auth::user()->roleLabel() }}</small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>{{ __('Executive Dashboard') }}</p>
                    </a>
                </li>

                @if(Auth::user()->hasRole('super-admin'))
                    <li class="nav-header">SUPER ADMIN CONSOLE</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.super.control') }}" class="nav-link {{ Request::routeIs('admin.super.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-crown text-warning"></i>
                            <p>{{ __('Super Command Center') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.role') }}" class="nav-link {{ Request::routeIs('admin.role*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>{{ __('Roles & Permissions') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.user') }}" class="nav-link {{ Request::routeIs('admin.user*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>{{ __('Manage Staff Users') }}</p>
                        </a>
                    </li>
                @endif

                <li class="nav-header">GYALCHI SARSHOG NEWSROOM</li>
                @if(Auth::user()->hasRole('super-admin', 'admin', 'editor'))
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.settings') }}" class="nav-link {{ Request::routeIs('admin.newsroom.settings*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-landmark"></i>
                            <p>{{ __('Masthead & Weather') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.homepage') }}" class="nav-link {{ Request::routeIs('admin.newsroom.homepage*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-sliders-h"></i>
                            <p>{{ __('Homepage & Sections') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.pages') }}" class="nav-link {{ Request::routeIs('admin.newsroom.pages*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>{{ __('Pages Manager (About/All)') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.facebook') }}" class="nav-link {{ Request::routeIs('admin.newsroom.facebook*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-share-square"></i>
                            <p>{{ __('Facebook Feed') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.polls') }}" class="nav-link {{ Request::routeIs('admin.newsroom.polls*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-poll"></i>
                            <p>{{ __('Reader Polls') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.epapers') }}" class="nav-link {{ Request::routeIs('admin.newsroom.epapers*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-pdf"></i>
                            <p>{{ __('e-Paper Editions') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.newsroom.comments') }}" class="nav-link {{ Request::routeIs('admin.newsroom.comments*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>{{ __('Reader Comments') }}</p>
                        </a>
                    </li>
                @endif

                <li class="nav-item">
                    <a href="{{ route('admin.newsroom.tips') }}" class="nav-link {{ Request::routeIs('admin.newsroom.tips*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-lightbulb"></i>
                        <p>
                            {{ __('Reader News Tips') }}
                            @if(recentNewsroomTipsCount() > 0)
                                <span class="badge badge-danger right">{{ recentNewsroomTipsCount() }}</span>
                            @endif
                        </p>
                    </a>
                </li>

                @if(Auth::user()->hasRole('super-admin', 'admin', 'editor', 'reporter'))
                    <li class="nav-header">EDITORIAL CONTENT</li>
                    <li class="nav-item {{ Request::routeIs('admin.news*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ Request::routeIs('admin.news*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>{{ __('News Desk') }}<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.news') }}" class="nav-link {{ Request::routeIs('admin.news') || Request::routeIs('admin.news.create') || Request::routeIs('admin.news.edit') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('All Articles') }}</p>
                                </a>
                            </li>
                            @if(Auth::user()->hasRole('super-admin', 'admin', 'editor'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.news.category') }}" class="nav-link {{ Request::routeIs('admin.news.category') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('News Category') }}</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.news.subcategory') }}" class="nav-link {{ Request::routeIs('admin.news.subcategory') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('News Sub-category') }}</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.news.speciality') }}" class="nav-link {{ Request::routeIs('admin.news.speciality') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('News Speciality') }}</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>

                    <li class="nav-item {{ Request::routeIs('admin.blog*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ Request::routeIs('admin.blog*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-feather-alt"></i>
                            <p>{{ __('Blog & Essays') }}<i class="fas fa-angle-left right"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.blog') }}" class="nav-link {{ Request::routeIs('admin.blog') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>{{ __('All Blogs') }}</p>
                                </a>
                            </li>
                            @if(Auth::user()->hasRole('super-admin', 'admin', 'editor'))
                                <li class="nav-item">
                                    <a href="{{ route('admin.blog.category') }}" class="nav-link {{ Request::routeIs('admin.blog.category') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('Blog Category') }}</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.blog.subcategory') }}" class="nav-link {{ Request::routeIs('admin.blog.subcategory') ? 'active' : '' }}">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>{{ __('Blog Sub-category') }}</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.photogallery') }}" class="nav-link {{ Request::routeIs('admin.photogallery*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-images"></i>
                            <p>{{ __('Photo Gallery') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.videogallery') }}" class="nav-link {{ Request::routeIs('admin.videogallery*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-video"></i>
                            <p>{{ __('Video Gallery') }}</p>
                        </a>
                    </li>
                @endif

                @if(Auth::user()->hasRole('super-admin', 'admin', 'editor'))
                    <li class="nav-item">
                        <a href="{{ route('admin.reporter') }}" class="nav-link {{ Request::routeIs('admin.reporter*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-id-badge"></i>
                            <p>{{ __('Reporters Directory') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.subscriber') }}" class="nav-link {{ Request::routeIs('admin.subscriber*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-envelope-open-text"></i>
                            <p>{{ __('Subscribers') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.contact') }}" class="nav-link {{ Request::routeIs('admin.contact*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-address-book"></i>
                            <p>{{ __('Contact Messages') }}</p>
                        </a>
                    </li>
                @endif

                @if(Auth::user()->hasRole('super-admin', 'admin'))
                    <li class="nav-header">SYSTEM &amp; BRANDING</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.ads.index') }}" class="nav-link {{ Request::routeIs('admin.ads.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ad"></i>
                            <p>{{ __('Sponsors & Ads') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-sliders-h"></i>
                            <p>{{ __('General Settings') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.company.index') }}" class="nav-link {{ Request::routeIs('admin.company.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-building"></i>
                            <p>{{ __('Company Bureau Info') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.seo.index') }}" class="nav-link {{ Request::routeIs('admin.seo.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-search"></i>
                            <p>{{ __('SEO Configuration') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.social.index') }}" class="nav-link {{ Request::routeIs('admin.social.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-share-alt"></i>
                            <p>{{ __('Social Links') }}</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
