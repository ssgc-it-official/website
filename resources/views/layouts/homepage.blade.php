<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="@yield('meta_description', 'Sui Southern Gas Company Limited delivers safe and reliable natural gas to homes, industries and businesses across Sindh and Balochistan.')">
    <title>@yield('title', 'Sui Southern Gas Company Limited')</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/fav.svg') }}">

    <!-- One font family for the whole site -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap">

    <link rel="preload" as="image" href="{{ asset('assets/images/bg/01.webp') }}">

    <!-- CSS order: vendor -> plugins -> theme -> page overrides (below) -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    @foreach (['fontawesome', 'swiper', 'unicons', 'metismenu', 'magnific-popup', 'hover-revel', 'timepickers.min', 'odometer'] as $css)
        <link rel="stylesheet" href="{{ asset("assets/css/plugins/{$css}.css") }}">
    @endforeach
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        /* ---------- One font for the whole site ---------- */
        :root {
            --site-font: "Rubik", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        html,
        body {
            font-family: var(--site-font);
        }

        /* Overrides the theme's mixed fonts. Icon elements are excluded so icons keep working.
           If you find the font variables in the theme's style.css, set them to var(--site-font)
           there and drop the !important. */
        body *:not(i):not([class*="fa-"]):not([class*="uil"]) {
            font-family: var(--site-font) !important;
        }

        /* ---------- Hero slider ---------- */
        .banner-area-slider-classic {
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .banner-area-slider-classic.image-three {
            background-image: url("{{ asset('assets/images/banner/12-0.webp') }}");
        }

        .banner-area-slider-classic::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(20, 24, 36, .92) 0%, rgba(20, 24, 36, .55) 60%, rgba(20, 24, 36, .35) 100%);
        }

        .banner-area-slider-classic .container {
            position: relative;
            z-index: 1;
        }

        .banner-main-wrapper-one .title {
            max-width: 18ch;
            text-wrap: balance;
        }

        .banner-main-wrapper-one .disc {
            max-width: 60ch;
        }

        .pre-title p {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .15);
            color: #fff;
        }

        .pre-title p span {
            color: #ff5f15;
            font-weight: 700;
        }

        .pre-title p span::after {
            content: "•";
            margin-left: 8px;
            color: #fff;
        }

        .banner-helpline p {
            color: #fff;
            font-weight: 500;
        }

        .banner-helpline i {
            margin-right: 8px;
            color: #f7941d;
        }

        .navigation-area button.swiper-btn {
            padding: 0;
            border: 0;
            background: none;
        }

        /* ---------- Quick links ---------- */
        .qa {
            --qa-ink: #12263f;
            --qa-muted: #5b6b7f;
            --qa-line: #dfe6ee;
            --qa-tint: #eef4fb;
            --qa-accent: #0b5cab;
            --qa-flame: #e8590c;
        }

        .qa-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 20px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .qa-card {
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
            padding: 20px;
            color: var(--qa-ink);
            text-decoration: none;
            background: #fff;
            border: 1px solid var(--qa-line);
            border-radius: 14px;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .qa-card:hover,
        .qa-card:focus-visible {
            border-color: var(--qa-accent);
            box-shadow: 0 6px 20px rgba(11, 92, 171, .12);
        }

        .qa-card:focus-visible {
            outline: 3px solid var(--qa-accent);
            outline-offset: 2px;
        }

        .qa-icon {
            flex: none;
            display: grid;
            place-items: center;
            width: 56px;
            height: 56px;
            color: var(--qa-accent);
            background: var(--qa-tint);
            border-radius: 12px;
            transition: background .2s ease, color .2s ease;
        }

        .qa-card:hover .qa-icon,
        .qa-card:focus-visible .qa-icon {
            color: #fff;
            background: var(--qa-accent);
        }

        .qa-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .qa-title {
            font-size: 1.0625rem;
            font-weight: 600;
            line-height: 1.3;
        }

        .qa-text {
            font-size: .9rem;
            line-height: 1.45;
            color: var(--qa-muted);
        }

        .qa-arrow {
            flex: none;
            color: var(--qa-muted);
            transition: transform .2s ease, color .2s ease;
        }

        .qa-card:hover .qa-arrow,
        .qa-card:focus-visible .qa-arrow {
            color: var(--qa-flame);
            transform: translateX(3px);
        }

        @media (prefers-reduced-motion: reduce) {

            .qa-card,
            .qa-icon,
            .qa-arrow {
                transition: none;
            }

            .qa-card:hover .qa-arrow {
                transform: none;
            }
        }
    </style>
</head>

<body class="home-five home-green">

    @yield('content')

    <!-- Scripts (order kept from the original template) -->
    @foreach ([
        'plugins/jquery-3.7.1.min', 'vendor/jqueryui', 'plugins/swiper', 'plugins/metismenu',
        'vendor/waypoint', 'vendor/waw', 'plugins/magnific-popup', 'vendor/sal.min',
        'plugins/bootstrap.min', 'plugins/contact-form', 'plugins/smooth-scroll',
        'plugins/scroll-paralax', 'plugins/odometer', 'main',
    ] as $js)
        <script src="{{ asset("assets/js/{$js}.js") }}" defer></script>
    @endforeach

    <!-- Must run after the deferred scripts above, so it lives in a pushed stack -->
    @stack('scripts')
</body>

</html>
