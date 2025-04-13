<body class="g-sidenav-show  bg-gray-100">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 "
        id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
                aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0 text-center" href="{{ url('') }}">
                <img src="{{ env('APP_URL') . asset('logoW.svg') }}" class="navbar-brand-img w-50"
                    style="    max-height: max-content;" alt="main_logo">
            </a>
        </div>
        <hr class="horizontal dark mt-0">
        <div class="collapse navbar-collapse  w-auto  max-height-vh-100 h-100" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/dashboard*') ? 'active' : '' }}"
                        href="{{ aurl('') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-shop text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Dashboard') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/categories*') ? 'active' : '' }}"
                        href="{{ aurl('categories') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-bag-17 text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Categories') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/projects*') ? 'active' : '' }}"
                        href="{{ aurl('projects') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-box-2 text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Projects') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/news*') ? 'active' : '' }}"
                        href="{{ aurl('news') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.News') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/subscriptions*') ? 'active' : '' }}"
                        href="{{ aurl('subscriptions') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-tag text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Subscriptions') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/interests*') ? 'active' : '' }}"
                        href="{{ aurl('interests') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-tag text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Interests') }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/users*') ? 'active' : '' }}"
                        href="{{ aurl('users') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-circle-08 text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Users') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ request()->is('admin/messages*') ? 'active' : '' }}"
                        href="{{ aurl('messages') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-email-83 text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Messages') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  " href="{{ url('logout') }}">
                        <div
                            class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-button-power text-lg opacity-10" aria-hidden="true"></i>
                        </div>
                        <span class="nav-link-text ms-1">{{ __('admin.Logout') }}</span>
                    </a>
                </li>
            </ul>
        </div>

    </aside>

    <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
        <!-- Navbar -->
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
            navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                        <div class="input-group">
                        </div>
                    </div>
                    <ul class="navbar-nav  justify-content-end">
                        {{-- <li class="nav-item d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body font-weight-bold px-0">
                                @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-body font-weight-bold px-0" href="#"
                                    id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa fa-globe me-sm-1" aria-hidden="true"></i>
                                    <span class="d-sm-inline d-none">
                                        {{ strtoupper(app()->getLocale()) }}
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ aurl('lang/en') }}">English</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ aurl('lang/ar') }}">العربية</a>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <a href="{{ url('logout') }}" class="nav-link text-body font-weight-bold px-0">
                                <i class="fa fa-user me-sm-1" aria-hidden="true"></i>
                                <span class="d-sm-inline d-none">{{ __('admin.Sign In') }}</span>
                            </a>
                        @endauth
                        </a>
                        </li> --}}
                        <li class="nav-item d-xl-none p-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
