<body>
    <!-- Header Section -->
    <header class="d-flex justify-content-between">
        <nav class="navbar navbar-expand-md w-100">
            <div class="container d-flex align-items-center justify-content-between gap-1">
                <div class="header__logo">
                    <img class="navbar-brand" src="{{ env('APP_URL') . asset('web_files') }}/images/logo.svg"
                        alt="Logo" />
                </div>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" aria-current="page"
                                href="{{ url('/') }}">الرئيسية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{ url('/') }}#About">
                                عن الشركة
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('project') ? 'active' : '' }}" aria-current="page"
                                href="{{ url('/project') }}">مشروعاتنا</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('news') ? 'active' : '' }}" aria-current="page"
                                href="{{ url('/news') }}">آخر الاخبار</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" aria-current="page"
                                href="{{ url('/contact') }}">تواصل معنا</a>
                        </li>
                    </ul>
                </div>

                <div class="d-flex align-items-center">
                    <div>
                        <button onclick="window.location.href='{{ url('/interest') }}'"
                            class="solid-btn header__button">سجل إهتمامك</button>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>
