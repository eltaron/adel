<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#414C5E" />
    <meta name="author" content="Ultra progress" />
    <meta name="MobileOptimized" content="320" />
    <meta property="og:title" content="Hemam Elsharq" />
    <meta property="og:type" content="website" />
    <link rel="shortcut icon" href="{{ env('APP_URL') }}/favicon.png" type="image/png">
    <title>همم الشرق العقارية</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap"
        rel="stylesheet" />
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/Bootstrap/css/bootstrap.min.css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/FontAwesome/css/all.min.css" />
    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/css/style.css" />
    <!-- Swiper CSS-->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/Swiper/swiper-bundle.min.css" />
    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/Wow/css/animate.css" />
    <style>
        .alert {
            position: fixed;
            bottom: 0;
            left: 28px;
            z-index: 99999;
            opacity: 0.8;
            min-width: 45%;
            font-weight: bold;
        }
    </style>
    @stack('style')
</head>
