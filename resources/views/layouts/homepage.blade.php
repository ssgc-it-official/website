<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <x-meta/>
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

        /* html, */
        /* body {
            font-family: var(--site-font);
        } */

        /* Overrides the theme's mixed fonts. Icon elements are excluded so icons keep working.
           If you find the font variables in the theme's style.css, set them to var(--site-font)
           there and drop the !important. */
        /* body *:not(i):not([class*="fa-"]):not([class*="uil"]) {
            font-family: var(--site-font) !important;
        } */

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
            color: var(--qa-flame);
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
            font-size: 1.5rem;
            font-weight: 600;
            line-height: 1.3;
        }

        .qa-text {
            font-size: 1.4rem;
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
        .news-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Every image gets the same box, cropped to fit */
        .news-card__image {
            aspect-ratio: 16 / 10;
            overflow: hidden;
            flex-shrink: 0;
        }

        .news-card__image a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .news-card__image img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover;
            object-position: center top;
            /* keeps faces/heads in frame */
            display: block;
        }

        /* Body stretches so the button row sits at the bottom of every card */
        .news-card__body {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }

        .news-card__body .text {
            flex: 1 1 auto;
        }

        /* Keep titles to 3 lines so cards stay even */
        .news-card__title a {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        <style>
        /* Equal-height slides and cards */
        .nws .swiper-slide { height: auto; }

        .nws .single-events-area-grid {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Same image size for every card */
        .nws .single-events-area-grid .thumbnail {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
        }

        .nws .single-events-area-grid .thumbnail img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Text area fills the card */
        .nws .single-events-area-grid .inner-content {
            display: flex;
            flex: 1;
            flex-direction: column;
        }

        /* Category and date on one aligned line */
        .nws .top-area {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
        }

        .nws .top-area .single {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nws .top-area .single p {
            margin: 0;
            line-height: 1.4;
        }

        /* Title limited to 2 lines, same height on every card */
        .nws .single-events-area-grid .title {
            margin: 0;
            line-height: 1.4;
            min-height: calc(1.4em * 2);
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
        }

        /* Only one item: center it and hide the arrows */
        .nws--single .swiper-wrapper { justify-content: center; }

        .nws--single .swiper-slide {
            width: min(100%, 420px) !important;
            margin-right: 0 !important;
        }

        .nws--single .swiper-navigation { display: none; }
    </style>

    </style>
    @stack('css')
</head>

<body class="home-five home-green">

    @yield('content')

    <!-- Theme scripts: deferred, they run in this order after the page is parsed -->
    @foreach ([
        'plugins/jquery-3.7.1.min', 'vendor/jqueryui', 'plugins/swiper', 'plugins/metismenu',
        'vendor/waypoint', 'vendor/waw', 'plugins/magnific-popup', 'vendor/sal.min',
        'plugins/bootstrap.min', 'plugins/contact-form', 'plugins/smooth-scroll',
        'plugins/scroll-paralax', 'plugins/odometer', 'main',
    ] as $js)
        <script src="{{ asset("assets/js/{$js}.js") }}" defer></script>
    @endforeach

    <!-- Page scripts. Inline scripts run BEFORE the deferred ones above, so anything
         that uses jQuery or Swiper must wait for DOMContentLoaded or load. -->
    @stack('scripts')
</body>

</html>
