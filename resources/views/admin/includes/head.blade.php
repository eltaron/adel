<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0f1932" />
    <meta name="author" content="ultarprogress" />
    <meta name="MobileOptimized" content="320" />
    <meta property="og:title" content="hemam" />
    <meta property="og:type" content="website" />
    <title>لوحة تحكم همم الشرق العقارية </title>
    {{-- FavIcon --}}
    <link rel="shortcut icon" href="{{ env('APP_URL') }}/favicon.png" type="image/png">
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="{{ env('APP_URL') . asset('admin_files/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ env('APP_URL') . asset('admin_files/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="{{ env('APP_URL') . asset('admin_files/assets/css/soft-ui-dashboard.css?v=1.0.3') }}"
        rel="stylesheet" />
    <style>
        .alert {
            position: fixed;
            min-width: 300px;
            opacity: 0.7;
            bottom: 10px;
            z-index: 999;
        }

        table td,
        table th {
            color: #fff !important;
            border: 1px solid #fff !important;
            text-align: center !important;
        }

        .dt-length,
        .dt-search {
            display: flex;
            align-items: baseline;
        }

        .dt-search input {
            width: 250px;
            margin: 0 10px
        }

        .dt-length select {
            width: 57px;
            margin: 0 10px
        }

        .dropdown-toggle::after,
        .dropdown .dropdown-menu:before {
            display: none
        }
    </style>

    @stack('style')
    @if (app()->getLocale() == 'ar')
        <style>
            .authbody {
                direction: ltr
            }

            .authbody .card {
                text-align: right
            }

            body {
                direction: rtl;
                text-align: right;
                font-family: "Cairo", sans-serif;
            }

            p,
            label,
            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            select,
            option,
            td,
            th,
            .btn {
                font-family: "Cairo", sans-serif;
            }

            .navbar-vertical.navbar-expand-xs.fixed-start {
                right: 0;
                left: auto;
            }

            @media (max-width: 1199.98px) {
                .g-sidenav-show.g-sidenav-pinned .sidenav {
                    transform: translateX(0rem) !important;
                }
            }

            @media (max-width: 1199.98px) {
                .g-sidenav-show:not(.rtl) .sidenav {
                    transform: translateX(15.857rem);
                }
            }

            @media (min-width: 1200px) {
                .sidenav.fixed-start+.main-content {
                    margin-right: 17.125rem;
                    margin-left: 0
                }
            }

            .navbar-nav {
                padding-right: 0;
            }

            .me-auto {
                margin-left: auto !important;
                margin-right: 0 !important;
            }

            .form-select {
                background-position: left 0.75rem center;
                padding-right: 0.75rem;
                padding-left: 0;
            }

            .modal-header .btn-close {
                margin: -0.5rem auto -0.5rem -0.5rem;
            }

            .me-2 {
                margin-left: 0.5rem !important;
            }

            input {
                text-align: right
            }

            #rememberMe {
                text-align: left
            }
        </style>
    @endif
</head>
