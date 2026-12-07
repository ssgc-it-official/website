@extends('layouts.homepage')
@section('content')
<!-- Header Start -->
<div class="loader-wrapper">
    <div class="loader">
    </div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<!-- header srea start -->
<header class="header-one header-four header--sticky header-sticky-smooth">
    <!-- header top -->
    <div class="header-top overflow-visible">
        <div class="container-header">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-top-wrapper">
                        <!-- left area header top -->
                        <div class="left">
                            <!-- single map area -->
                            <div class="single-component info-con">
                                <div class="icon">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="info">
                                    <span>Sun - Fri (9:00 - 5:00)</span>
                                </div>
                            </div>
                            <!-- single map area -->
                            <!-- single map area -->
                            <div class="single-component info-con">
                                <div class="icon">
                                    <i class="fal fa-phone"></i>
                                </div>
                                <div class="info">
                                    <span><a href="call-to_00449922299.html">1199</a></span>
                                </div>
                            </div>
                            <!-- single map area -->
                            <!-- single map area -->
                            <div class="single-component info-con">
                                <div class="icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="info">
                                    <span>ST-4/B, Sir Shah Suleman Road</span>
                                </div>
                            </div>
                            <!-- single map area -->
                        </div>
                        <!-- right area strat -->
                        <div class="right">
                            <ul class="social-wrapper-1 hover-bg-white">
                                <li class="single"><a target="_blank" href="https://www.facebook.com/"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li class="single"><a target="_blank" href="https://x.com/"><i
                                            class="fab fa-twitter"></i></a></li>
                                <li class="single"><a target="_blank" href="https://www.instagram.com/"><i
                                            class="fab fa-instagram"></i></a></li>
                                <li class="single"><a target="_blank" href="https://dribbble.com/"><i
                                            class="fal fa-globe"></i></a></li>
                            </ul>

                            <div class="header-info ml--10">
                                <ul class="tmp-dropdown-menu switcher-language">
                                    <li class="has-child-menu">
                                        <a href="#">
                                            <img class="left-image" src="assets/images/others/en-us.png"
                                                alt="Language Images">
                                            <span class="menu-item">English</span>
                                            <i class="right-icon fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="#">
                                                    <img class="left-image" src="assets/images/others/fr.png"
                                                        alt="Language Images">
                                                    <span class="menu-item">Français</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <img class="left-image" src="assets/images/others/de.png"
                                                        alt="Language Images">
                                                    <span class="menu-item">Deutsch</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>

                            <div class="header-info ml--5">
                                <ul class="tmp-dropdown-menu switcher-language">
                                    <li class="has-child-menu">
                                        <a href="#">
                                            <span class="menu-item">USD</span>
                                            <i class="right-icon fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="sub-menu hover-reverse">
                                            <li>
                                                <a href="#">
                                                    <span class="menu-item">EUR</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <span class="menu-item">GBP</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- header bottom -->
    <!-- header style hear -->
    <div class="header-main header-main-2">
        <div class="container-3">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-mid-one-wrapper wrapper-two">
                        <div class="logo-area">
                            <a href="{{ route('home') }}">
                                <img src="assets/images/logo/02-main.svg" alt="logo">
                            </a>
                        </div>
                        <div class="nav-area">
                            <ul class="mainmenu">
                                @forelse($navItems as $item)
                                @include('partials.navbar-item', ['item' => $item])
                                @empty
                                <li class="nav-item">
                                    <a href="#" class="nav-link text-muted">No items published &mdash; Click to add</a>
                                </li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="header-right">
                            <div class="cart-search-area">
                                <!-- <a href="javascript:void(0)" class="cart-btn cart cart-icon hover-bg-light">
                                    <img src="assets/images/shop/cart.svg" alt="">
                                    <span class="bg-green">2</span>
                                </a> -->
                                <a class="search-btn hover-bg-  light" href="#canvasSearch" data-bs-toggle="offcanvas">
                                    <img src="{{ asset('assets/images/shop/search.svg') }}" alt="">
                                </a>
                                <div class="dot-btn hover-bg-light">
                                    <!-- <img src="assets/images/shop/dot.svg" alt=""> -->
                                    <span class="offcanvas-trigger">
                                        <span class="offcanvas-bars">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <!-- single map area -->
                            <div class="single-component">
                                <a href="{{ route('login') }}" wire:navigate
                                    class="tmp-btn btn-primary button-flip btn-sm">
                                    <span data-text="Get Started">Get Started</span>
                                </a>
                                <div class="menu-area d-block" id="menu-btn">
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16"
                                            viewBox="0 0 18 16" fill="none">
                                            <rect width="18" height="2" fill="#0C0A0A"></rect>
                                            <rect y="7" width="18" height="2" fill="#0C0A0A"></rect>
                                            <rect y="14" width="18" height="2" fill="#0C0A0A"></rect>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <!-- single map area -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- header style hearm end -->
</header>
<div class="swiper mySwiper-slider-classic">
    <div class="swiper-wrapper">

        <!-- Slide 1: Brand / main services -->
        <div class="swiper-slide">
            <div class="banner-area-slider-classic bg_image">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-main-wrapper-one pt--150 pt_md--80 pt_sm--40">
                                <div class="pre-title">
                                    <p><span>Since 1954</span> Powering Southern Pakistan</p>
                                </div>

                                <h1 class="title">
                                    Sui Southern Gas <br>
                                    Company Limited
                                </h1>

                                <p class="disc">
                                    Pakistan's leading integrated gas company, delivering safe and reliable natural gas
                                    <br>
                                    to homes, industries and businesses across Sindh and Balochistan.
                                </p>

                                <div class="button-area d-flex flex-wrap gap-3">
                                    <a href="#" class="tmp-btn btn-primary hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">Apply for New Connection</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                    <a href="#" class="tmp-btn btn-border hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">Pay Your Bill</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>

                                <div class="banner-helpline mt--30">
                                    <p><i class="fa-solid fa-phone"></i> 24/7 Helpline: <strong>1199</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2: Online customer services -->
        <div class="swiper-slide">
            <div class="banner-area-slider-classic image-two bg_image">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-main-wrapper-one pt--150 pt_md--80 pt_sm--40">
                                <div class="pre-title">
                                    <p><span>Customer Services</span> Online, Anytime</p>
                                </div>

                                <h1 class="title">
                                    Check, Pay &amp; Manage <br>
                                    Your Gas Bill Online
                                </h1>

                                <p class="disc">
                                    View your bill with your 10-digit consumer number, subscribe to eBill,
                                    <br>
                                    and track your connection application with the SSGC Connect app.
                                </p>

                                <div class="button-area d-flex flex-wrap gap-3">
                                    <a href="#" class="tmp-btn btn-primary hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">View Your Bill</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                    <a href="#" class="tmp-btn btn-border hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">Register a Complaint</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3: Safety -->
        <div class="swiper-slide">
            <div class="banner-area-slider-classic image-three bg_image">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-main-wrapper-one pt--150 pt_md--80 pt_sm--40">
                                <div class="pre-title">
                                    <p><span>Safety First</span> Gas Emergency?</p>
                                </div>

                                <h1 class="title">
                                    Smell Gas? <br>
                                    Call 1199 Immediately
                                </h1>

                                <p class="disc">
                                    Turn off all appliances, open windows, avoid electrical switches
                                    <br>
                                    and leave the area before calling our 24/7 emergency helpline.
                                </p>

                                <div class="button-area">
                                    <a href="tel:1199" class="tmp-btn btn-primary hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">Call 1199 Now</span>
                                            <span class="btn-icon"><i class="fa-solid fa-phone"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-phone"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="navigation-area">
        <div class="swiper-btn swiper-button-prev">
            <div class="custom-overfolow-btn">
                <i class="invers-icon fal fa-arrow-left"></i>
                <i class="invers-icon-top fal fa-arrow-left"></i>
            </div>
        </div>
        <div class="swiper-btn swiper-button-next">
            <div class="custom-overfolow-btn">
                <i class="invers-icon fal fa-arrow-right"></i>
                <i class="invers-icon-top fal fa-arrow-right"></i>
            </div>
        </div>
    </div>
</div>
<!-- header srea end -->


<!-- Header End -->

<!-- Banner Area Start -->
{{-- <section class="tmp-banner-slider-area banner-five pagination-controler">
    <div class="swiper thumbBannerSlide">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="banner-five-main-wrapper banner-style-default bg-style slider-img-seven">
                    <div class="container-3">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <div class="banner-three-wrapper pt--200">
                                    <span class="b_one-pre cw">
                                        Fueling Growth, Powering the Future
                                    </span>
                                    <h1 class="title-banner cw">
                                        Sui Southern <br> Gas Company Ltd.
                                    </h1>
                                    <p class="desc cw">We embrace innovative energy technologies and sustainable
                                        practices to deliver safe, reliable, and efficient gas solutions while building
                                        a cleaner, more sustainable future.</p>
                                    <div class="button-area-banner">
                                        <a href="contact.html" class="tmp-btn btn-primary hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Get Started</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        <a href="contact.html"
                                            class="tmp-btn btn-border-white btn-border hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Buy Now</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="author-rating-area">
                                        <div class="author">
                                            <ul>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="0"><img
                                                        src="assets/images/banner/author-01.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="0"><img
                                                        src="assets/images/banner/author-02.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="0"><img
                                                        src="assets/images/banner/author-03.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="0"><img
                                                        src="assets/images/banner/author-04.webp" alt=""></li>
                                            </ul>
                                        </div>
                                        <div class="star-rating">
                                            <ul>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                            </ul>
                                            <p class="text cw">5.5K Review</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="warm"></div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="banner-five-main-wrapper banner-style-default bg-style slider-img-ten">
                    <div class="container-3">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <div class="banner-three-wrapper pt--200">
                                    <span class="b_one-pre cw">
                                        Innovate, Grow, and Transform Your World
                                    </span>
                                    <h1 class="title-banner cw">
                                        Building the Future With Confidence
                                    </h1>
                                    <p class="desc cw">Solar panels produce clean energy that emits no greenhouse
                                        gases or pollutants. This means cleaner air and a healthier environment.</p>
                                    <div class="button-area-banner">
                                        <a href="contact.html" class="tmp-btn btn-primary hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Get Started</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        <a href="contact.html"
                                            class="tmp-btn btn-border-white btn-border hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Buy Now</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="author-rating-area">
                                        <div class="author">
                                            <ul>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                        src="assets/images/banner/author-01.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                        src="assets/images/banner/author-02.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                        src="assets/images/banner/author-03.webp" alt=""></li>
                                                <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                        src="assets/images/banner/author-04.webp" alt=""></li>
                                            </ul>
                                        </div>
                                        <div class="star-rating">
                                            <ul>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                            </ul>
                                            <p class="text cw">5.5K Review</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="warm"></div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="banner-five-main-wrapper banner-style-default bg-style slider-img-nine">
                    <div class="container-3">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <div class="banner-three-wrapper pt--200">
                                    <span class="b_one-pre cw">
                                        Innovate, Grow, and Transform Your World
                                    </span>
                                    <h1 class="title-banner cw">
                                        Crafting Durable Spaces Innovation
                                    </h1>
                                    <p class="desc cw">Solar panels produce clean energy that emits no greenhouse
                                        gases or pollutants. This means cleaner air and a healthier environment.</p>
                                    <div class="button-area-banner">
                                        <a href="contact.html" class="tmp-btn btn-primary hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Get Started</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        <a href="contact.html"
                                            class="tmp-btn btn-border-white btn-border hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">Buy Now</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                    </div>
                                    <div class="author-rating-area">
                                        <div class="author">
                                            <div class="author">
                                                <ul>
                                                    <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                            src="assets/images/banner/author-01.webp" alt=""></li>
                                                    <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                            src="assets/images/banner/author-02.webp" alt=""></li>
                                                    <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                            src="assets/images/banner/author-03.webp" alt=""></li>
                                                    <li class="avatar" data-tooltip="John Jordan" tabindex="2"><img
                                                            src="assets/images/banner/author-04.webp" alt=""></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="star-rating">
                                            <ul>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                                <li><i class="fas fa-star"></i></li>
                                            </ul>
                                            <p class="text cw">5.5K Review</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="warm"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="pagination-area2">
        <div class="container position-relative">
            <div class="banner-blog-thumbs">
                <div class="swiper SlideThumb">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="banner-single-thumb">
                                <div class="icon">
                                    <img src="assets/images/banner/icon-07.svg" alt="">
                                </div>
                                <div class="content">
                                    <h2 class="title">Long-Term Guarantee</h2>
                                    <p>We offer durable service with a guarantee for years.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="banner-single-thumb">
                                <div class="icon">
                                    <img src="assets/images/banner/icon-08.svg" alt="">
                                </div>
                                <div class="content">
                                    <h2 class="title">Fast & Easy Service</h2>
                                    <p>Our construction process is quick, and user-friendly.</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="banner-single-thumb">
                                <div class="icon">
                                    <img src="assets/images/banner/icon-09.svg" alt="">
                                </div>
                                <div class="content">
                                    <h2 class="title">Quality You Can Trust</h2>
                                    <p>We ensure strong materials and lasting structure.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="swiper-pagination tmp-swiper-dot dot-color-white dot-transparent"></div>
</section> --}}
<!-- Banner Area End -->
<section class="tmp-about-area4 tmp-section-gap">
    <div class="container-3">
        <div class="section-inner">
            <div class="row">
                <div class="col-lg-5">
                    <div class="about-image-area5">
                        <img loading="lazy" src="assets/images/about/12.webp" alt="construction_image">
                        <div class="counter-area" data-parallax='{"x": -60, "y": 0}'>
                            <div class="counter-wrapper">
                                <div class="icon"><img loading="lazy" src="assets/images/about/icon-01.svg"
                                        alt="construction_image"></div>
                                <h3 class="title-main"><span class="counter"><span class="odometer"
                                            data-count="30">00</span></span><span class="prefix">+</span></h3>
                                <p class="disc">
                                    Years Of Experiance
                                </p>
                            </div>
                        </div>
                        <a class="rounded-player-2 popup-video position-right-bottom with-animation btn-white-color"
                            href="https://www.youtube.com/watch?v=do7aB3efxiY">
                            <span class="play-icon"></span>
                        </a>
                        <img loading="lazy" src="assets/images/about/shape-01.svg" alt="construction_image"
                            class="shape one">
                        <img loading="lazy" src="assets/images/about/shape-02.svg" alt="construction_image"
                            class="shape two">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="right-side-content">
                        <div class="section-title-area-4">
                            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">
                                ABOUT COMPANY</p>
                            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                                data-sal-delay="300">Powering Your Business <br> the Smart Way</h2>
                            <p class="desc" data-sal="slide-up" data-sal-duration="800" data-sal-delay="500">Our team of
                                experts conducts thorough site evaluations and consultations to determine the best
                                Construction solutions.</p>
                        </div>
                        <div class="about-feature-list-area">
                            <div class="text" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                                <h3>Why Choose us</h3>
                                <ul>
                                    <li><img loading="lazy" src="assets/images/about/tik.svg"
                                            alt="construction_image">Expertise and Experience</li>
                                    <li><img loading="lazy" src="assets/images/about/tik.svg"
                                            alt="construction_image">Customer-Centric Approach</li>
                                    <li><img loading="lazy" src="assets/images/about/tik.svg"
                                            alt="construction_image">Quality Assurance</li>
                                    <li><img loading="lazy" src="assets/images/about/tik.svg"
                                            alt="construction_image">Sustainability Commitment</li>
                                </ul>
                            </div>
                            <div class="image cp-none" data-sal="slide-up" data-sal-duration="800" data-sal-delay="400">
                                <img loading="lazy" src="assets/images/about/11.webp" width="308"
                                    alt="construction_image">
                            </div>
                        </div>
                        <div class="button-area">
                            <div class="call-btn" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                                <div class="icon">
                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.1719 6.0625C18.2812 7.79688 19.5 10.3281 19.5 13C19.5 15.7188 18.2812 18.25 16.1719 19.9375C15.9375 20.125 15.7031 20.2188 15.4219 20.2188C15.0938 20.2188 14.8125 20.0781 14.5781 19.7969C14.1562 19.3281 14.25 18.625 14.7188 18.2031C16.3125 16.9375 17.25 15.0156 17.25 13C17.25 11.0312 16.3125 9.10938 14.7188 7.84375C14.25 7.42188 14.1562 6.71875 14.5781 6.25C14.9531 5.78125 15.6562 5.6875 16.1719 6.0625ZM19.0312 2.59375C22.1719 5.17188 24 8.96875 24 13C24 17.0781 22.1719 20.875 19.0312 23.4531C18.7969 23.6406 18.5625 23.7344 18.3281 23.7344C18 23.7344 17.6719 23.5938 17.4375 23.3125C17.0625 22.8438 17.1094 22.1406 17.5781 21.7188C20.2031 19.5625 21.75 16.4219 21.75 13C21.75 9.625 20.2031 6.48438 17.5781 4.32812C17.1094 3.90625 17.0625 3.20312 17.4375 2.73438C17.8594 2.26562 18.5625 2.17188 19.0312 2.59375ZM7.40625 10.6562L6.09375 10.5625C5.67188 12.1562 5.67188 13.8906 6.09375 15.4844L7.45312 15.3438C8.39062 15.25 9.28125 15.8125 9.65625 16.7031L11.0625 20.2656C11.4375 21.25 11.1094 22.375 10.2188 22.8906L7.35938 24.6719C6.98438 24.9062 6.60938 25 6.1875 25C5.67188 25 5.10938 24.8125 4.6875 24.3906C1.64062 21.3438 0 17.3125 0 13C0 8.73438 1.64062 4.70312 4.6875 1.65625C5.39062 0.953125 6.51562 0.8125 7.35938 1.375L10.2188 3.15625C11.1094 3.67188 11.4375 4.79688 11.0625 5.78125L9.65625 9.34375C9.28125 10.2344 8.39062 10.7969 7.40625 10.6562ZM4.21875 17.0781C3.32812 14.4531 3.32812 11.5938 4.21875 8.96875C4.35938 8.5 4.875 8.17188 5.39062 8.21875L7.64062 8.45312L9 4.9375L6.23438 3.29688C3.65625 5.92188 2.25 9.34375 2.25 13C2.25 16.7031 3.65625 20.1719 6.28125 22.7969L9.04688 21.0156L7.54688 17.5469L5.39062 17.8281C4.82812 17.875 4.35938 17.5469 4.21875 17.0781ZM13.3125 9.53125C14.3906 10.4219 15 11.6875 15 13C15 14.3594 14.3906 15.625 13.3125 16.5156C13.125 16.6562 12.8438 16.75 12.6094 16.75C12.2812 16.75 11.9531 16.6094 11.7188 16.3281C11.3438 15.8594 11.3906 15.1562 11.9062 14.7344C12.4219 14.3125 12.75 13.7031 12.75 13C12.75 12.3438 12.4219 11.7344 11.9062 11.3125C11.3906 10.8906 11.3438 10.1875 11.7188 9.71875C12.1406 9.25 12.8438 9.15625 13.3125 9.53125Z"
                                            fill="#FF5E14" />
                                    </svg>
                                </div>
                                <div class="text">
                                    <p>Have any question? Give us call</p>
                                    <a class="hover-moving-primary" href="call-to:+346-6778-89877">+346-6778-89877</a>
                                </div>
                            </div>
                            <a href="about.html" class="tmp-btn btn-primary hover-icon-reverse" data-sal="slide-up"
                                data-sal-duration="800" data-sal-delay="300">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Explore More</span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </span>
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Area End -->


<!-- Service Area Start -->
<section class="tmp-service-area area-3 tmp-section-gap">
    <div class="container-3">
        <div class="section-title-area-4 d-flex justify-content-between align-items-center">
            <div class="left-side-content">
                <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">OUR SERVICES
                </p>
                <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                    data-sal-delay="300">Our Recently <br> Completed Services</h2>
            </div>
            <div class="right-side-text" data-sal="slide-up" data-sal-duration="800" data-sal-delay="500">
                <p class="desc">Safety is at the core of everything we do. We maintain strict safety protocols and
                    provide ongoing training to our team to ensure a safe working environment. Our commitment to safety.
                </p>
            </div>
        </div>
        <div class="section-inner mt--40">

            <!-- Service Area End -->
            <div class="slider-inner">
                <div class="float-right">
                    <div class="swiper tmpServiceSlider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="service-wrapper-3">
                                    <div class="image-area">
                                        <a href="service-details.html">
                                            <img loading="lazy" src="assets/images/service/17.webp" width="531" alt="">
                                        </a>
                                        <div class="content">
                                            <a href="service-details.html"
                                                class="tmp-icon-overlay-link-btn btn-bg-dark btn-xxl">
                                                <span class="tmp-btn-overlay">
                                                    <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                    <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                                </span>
                                            </a>
                                            <p class="desc">Design customized solar power systems tailored to the
                                                client's specific needs.Design customized solar.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-wrapper-3">
                                    <div class="image-area">
                                        <a href="service-details.html">
                                            <img loading="lazy" src="assets/images/service/40.webp" width="531" alt="">
                                        </a>
                                        <div class="content">
                                            <a href="service-details.html"
                                                class="tmp-icon-overlay-link-btn btn-bg-dark btn-xxl">
                                                <span class="tmp-btn-overlay">
                                                    <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                    <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                                </span>
                                            </a>
                                            <p class="desc">Design customized solar power systems tailored to the
                                                client's specific needs.Design customized solar.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-wrapper-3">
                                    <div class="image-area">
                                        <a href="service-details.html">
                                            <img loading="lazy" src="assets/images/service/41.webp" width="531" alt="">
                                        </a>
                                        <div class="content">
                                            <a href="service-details.html"
                                                class="tmp-icon-overlay-link-btn btn-bg-dark btn-xxl">
                                                <span class="tmp-btn-overlay">
                                                    <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                    <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                                </span>
                                            </a>
                                            <p class="desc">Design customized solar power systems tailored to the
                                                client's specific needs.Design customized solar.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-wrapper-3">
                                    <div class="image-area">
                                        <a href="service-details.html">
                                            <img loading="lazy" src="assets/images/service/42.webp" width="531" alt="">
                                        </a>
                                        <div class="content">
                                            <a href="service-details.html"
                                                class="tmp-icon-overlay-link-btn btn-bg-dark btn-xxl">
                                                <span class="tmp-btn-overlay">
                                                    <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                    <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                                </span>
                                            </a>
                                            <p class="desc">Design customized solar power systems tailored to the
                                                client's specific needs.Design customized solar.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="service-wrapper-3">
                                    <div class="image-area">
                                        <a href="service-details.html">
                                            <img loading="lazy" src="assets/images/service/43.webp" width="531" alt="">
                                        </a>
                                        <div class="content">
                                            <a href="service-details.html"
                                                class="tmp-icon-overlay-link-btn btn-bg-dark btn-xxl">
                                                <span class="tmp-btn-overlay">
                                                    <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                    <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                                </span>
                                            </a>
                                            <p class="desc">Design customized solar power systems tailored to the
                                                client's specific needs.Design customized solar.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-button">
                    <div class="swiper-btn swiper-button-prev">
                        <div class="custom-overfolow-btn">
                            <i class="invers-icon fal fa-arrow-left"></i>
                            <i class="invers-icon-top fal fa-arrow-left"></i>
                        </div>
                    </div>
                    <div class="swiper-btn swiper-button-next">
                        <div class="custom-overfolow-btn">
                            <i class="invers-icon fal fa-arrow-right"></i>
                            <i class="invers-icon-top fal fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="tmp-working-process-area tmp-section-gap">
    <div class="container-3">
        <div class="section-title-area-3">
            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">WORKING PROCESS</p>
            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                Our Work Process</h2>
        </div>
        <div class="section-inner mt--60 mt_sm--30">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="000">
                    <div class="working-process-wrapper5 cp-none">
                        <div class="image-area">
                            <a href="#">
                                <img loading="lazy" src="assets/images/service/18.webp" alt="">
                            </a>
                            <div class="content">
                                <p class="number">01</p>
                                <h3 class="title"><a href="#">Planning Phase</a></h3>
                                <p class="desc">Site location, client’s needs, and the required construction work.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                    <div class="working-process-wrapper5 cp-none">
                        <div class="image-area">
                            <a href="#">
                                <img loading="lazy" src="assets/images/service/19.webp" alt="">
                            </a>
                            <div class="content">
                                <p class="number">02</p>
                                <h3 class="title"><a href="#">Site Checking</a></h3>
                                <p class="desc">Site location, client’s needs, and the required construction work.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="400">
                    <div class="working-process-wrapper5 cp-none">
                        <div class="image-area">
                            <a href="#">
                                <img loading="lazy" src="assets/images/service/20.webp" alt="">
                            </a>
                            <div class="content">
                                <p class="number">03</p>
                                <h3 class="title"><a href="#">Start Building</a></h3>
                                <p class="desc">Site location, client’s needs, and the required construction work.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="600">
                    <div class="working-process-wrapper5 cp-none">
                        <div class="image-area">
                            <a href="#">
                                <img loading="lazy" src="assets/images/service/21.webp" alt="">
                            </a>
                            <div class="content">
                                <p class="number">04</p>
                                <h3 class="title"><a href="#">Project Control</a></h3>
                                <p class="desc">Site location, client’s needs, and the required construction work.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="section-bottom-video-area bg-2 mt--60">
            <a class="rounded-player-2 popup-video position-center with-animation btn-white-color"
                href="https://www.youtube.com/watch?v=do7aB3efxiY">
                <span class="play-icon"></span>
            </a>
        </div>
    </div>
</section>
<!-- Working Process Area End -->

<!-- Project Area Start -->
<section class="tmp-project-area three tmp-section-gap project-bg">
    <div class="container-3">
        <div class="section-inner">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="left">
                        <div class="section-title-area-4 mb--50">
                            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">OUR
                                WORKS</p>
                            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                                data-sal-delay="300">Building Your Future <br> with Expert Craftsmanship</h2>
                            <p class="desc" data-sal="slide-up" data-sal-duration="800" data-sal-delay="500">Our skilled
                                team evaluates every site carefully and <br> provides professional construction planning
                                tailored to your project.</p>
                        </div>

                        <div class="project-wrapper2 cp-none mb--30" data-sal="slide-up" data-sal-duration="800"
                            data-sal-delay="000">
                            <div class="image-area">
                                <a href="portfolio-details.html">
                                    <img loading="lazy" src="assets/images/working-process/16.webp" alt="">
                                </a>
                                <div class="content">
                                    <p class="sub-title">Prime Construction</p>
                                    <h3 class="title"><a href="portfolio-details.html">A Showcase of Our Building
                                            Projects</a></h3>
                                    <a href="portfolio-details.html"
                                        class="tmp-btn btn-border btn-bg-dark hover-icon-reverse btn-sm">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">View Details</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="project-wrapper2 cp-none" data-sal="slide-up" data-sal-duration="800"
                            data-sal-delay="000">
                            <div class="image-area">
                                <a href="portfolio-details.html">
                                    <img loading="lazy" src="assets/images/working-process/17.webp" alt="">
                                </a>
                                <div class="content">
                                    <p class="sub-title">Prime Construction</p>
                                    <h3 class="title"><a href="portfolio-details.html">An Installation from Our Major
                                            Builds</a></h3>
                                    <a href="portfolio-details.html"
                                        class="tmp-btn btn-border btn-bg-dark hover-icon-reverse btn-sm">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">View Details</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="right">

                        <div class="project-wrapper2 cp-none mb--30" data-sal="slide-up" data-sal-duration="800"
                            data-sal-delay="000">
                            <div class="image-area">
                                <a href="portfolio-details.html">
                                    <img loading="lazy" src="assets/images/working-process/18.webp" alt="">
                                </a>
                                <div class="content">
                                    <p class="sub-title">Prime Construction</p>
                                    <h3 class="title"><a href="portfolio-details.html">A Development from Our Core
                                            Projects</a></h3>
                                    <a href="portfolio-details.html"
                                        class="tmp-btn btn-border btn-bg-dark hover-icon-reverse btn-sm">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">View Details</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="project-wrapper2 cp-none mb--50 mb_sm--30" data-sal="slide-up"
                            data-sal-duration="800" data-sal-delay="000">
                            <div class="image-area">
                                <a href="portfolio-details.html">
                                    <img loading="lazy" src="assets/images/working-process/19.webp" alt="">
                                </a>
                                <div class="content">
                                    <p class="sub-title">Prime Construction</p>
                                    <h3 class="title"><a href="portfolio-details.html">Beginning of Our Signature
                                            Projects</a></h3>
                                    <a href="portfolio-details.html"
                                        class="tmp-btn btn-border btn-bg-dark hover-icon-reverse btn-sm">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">View Details</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="bottom-content" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                            <div class="shape"><img src="assets/images/working-process/shape-01.svg" alt=""></div>
                            <p class="desc">We take pride in delivering reliable construction solutions that ensure
                                safety, durability, and long-term value for every client we serve.</p>
                            <a href="portfolio.html" class="tmp-btn btn-primary hover-icon-reverse">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">All Projects</span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Project Area End -->

<!-- Testimonials Area Start -->
<section class="tmp-testimonials-area2 tmp-section-gapTop pb--60 bg-white">
    <div class="container-3">
        <div class="section-title-area-3">
            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">OUR TESTIMONIAL</p>
            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                Chosen by Industry Leaders <br> Worldwide</h2>
        </div>
        <div class="slider-inner mt--60">
            <div class="swiper tmpTestimonialSlider2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 v2">
                            <div class="author-area">
                                <div class="image">
                                    <img src="assets/images/testimonials/07.webp" alt="">
                                </div>
                                <div class="author-content">
                                    <h3 class="title">Robert Wilson</h3>
                                    <p class="designation">Project Manager</p>
                                </div>
                            </div>
                            <p class="desc">Choosing BuildPro for our renovation was one of the best decisions we made.
                                From the first site visit to the final handover, their team maintained outstanding
                                professionalism.</p>
                            <ul class="star-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 v2">
                            <div class="author-area">
                                <div class="image">
                                    <img src="assets/images/testimonials/08.webp" alt="">
                                </div>
                                <div class="author-content">
                                    <h3 class="title">Michael Thomas</h3>
                                    <p class="designation">Real Estate Developer</p>
                                </div>
                            </div>
                            <p class="desc">Choosing BuildPro for our renovation was one of the best decisions we made.
                                From the first site visit to the final handover, their team maintained outstanding
                                professionalism.</p>
                            <ul class="star-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 v2">
                            <div class="author-area">
                                <div class="image">
                                    <img src="assets/images/testimonials/07.webp" alt="">
                                </div>
                                <div class="author-content">
                                    <h3 class="title">Robert Wilson</h3>
                                    <p class="designation">Project Manager</p>
                                </div>
                            </div>
                            <p class="desc">Choosing BuildPro for our renovation was one of the best decisions we made.
                                From the first site visit to the final handover, their team maintained outstanding
                                professionalism.</p>
                            <ul class="star-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 v2">
                            <div class="author-area">
                                <div class="image">
                                    <img src="assets/images/testimonials/08.webp" alt="">
                                </div>
                                <div class="author-content">
                                    <h3 class="title">Michael Thomas</h3>
                                    <p class="designation">Real Estate Developer</p>
                                </div>
                            </div>
                            <p class="desc">Choosing BuildPro for our renovation was one of the best decisions we made.
                                From the first site visit to the final handover, their team maintained outstanding
                                professionalism.</p>
                            <ul class="star-rating">
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                                <li><i class="fas fa-star"></i></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="swiper-navigation-area">
                    <div class="swiper-btn swiper-button-prev"><i class="fal fa-arrow-left"></i></div>
                    <div class="swiper-btn swiper-button-next"><i class="fal fa-arrow-right"></i></div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Testimonials Area End -->

<!-- Brand Area Start -->
<div class="tmp-brand-area area-4 tmp-section-gapBottom bg-white">
    <div class="container-3">
        <div class="section-inner">
            <div class="swiper tmpBrandSlider small-brand">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-5.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-3.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-6.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-1.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-2.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-6.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-7.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-3.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-1.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-wrapper">
                            <div class="image-area">
                                <a href="team-details.html">
                                    <img src="assets/images/brand/partner-5.webp" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-navigation">
                    <div class="swiper-btn swiper-button-prev">
                        <div class="custom-overfolow-btn">
                            <i class="invers-icon fal fa-arrow-left"></i>
                            <i class="invers-icon-top fal fa-arrow-left"></i>
                        </div>
                    </div>
                    <div class="swiper-btn swiper-button-next">
                        <div class="custom-overfolow-btn">
                            <i class="invers-icon fal fa-arrow-right"></i>
                            <i class="invers-icon-top fal fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Brand Area End -->

<!-- Team Area Start -->
<section class="tmp-team-area2 tmp-section-gap">
    <div class="container-3">
        <div class="section-title-area-3">
            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">OUR TEAM</p>
            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                Our Expert Team</h2>
        </div>
        <div class="section-inner mt--60 mt_sm--30">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="000">
                    <div class="team-wrapper2">
                        <div class="image-area">
                            <a href="team-details.html">
                                <img src="assets/images/team/12.webp" alt="">
                            </a>
                            <div class="social-wrapper">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content-area">
                            <h3 class="title"><a href="team-details.html">Michael Roberts</a>
                                <a href="team-details.html" class="tmp-icon-overlay-link-btn">
                                    <span class="tmp-btn-overlay">
                                        <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                        <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                    </span>
                                </a>
                            </h3>
                            <p class="designation">Project Manager</p>
                            <a href="mail-to:michael@constructx.com" class="email"><i
                                    class="fa-regular fa-envelope"></i>micha@constx.com</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="200">
                    <div class="team-wrapper2">
                        <div class="image-area">
                            <a href="team-details.html">
                                <img src="assets/images/team/13.webp" alt="">
                            </a>
                            <div class="social-wrapper">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content-area">
                            <h3 class="title"><a href="team-details.html">Sarah Williams</a>
                                <a href="team-details.html" class="tmp-icon-overlay-link-btn">
                                    <span class="tmp-btn-overlay">
                                        <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                        <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                    </span>
                                </a>
                            </h3>
                            <p class="designation">Civil Engineer</p>
                            <a href="mail-to:sarah@constructx.com" class="email"><i
                                    class="fa-regular fa-envelope"></i>sar@constx.com</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="400">
                    <div class="team-wrapper2">
                        <div class="image-area">
                            <a href="team-details.html">
                                <img src="assets/images/team/14.webp" alt="">
                            </a>
                            <div class="social-wrapper">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content-area">
                            <h3 class="title"><a href="team-details.html">David Thompson</a>
                                <a href="team-details.html" class="tmp-icon-overlay-link-btn">
                                    <span class="tmp-btn-overlay">
                                        <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                        <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                    </span>
                                </a>
                            </h3>
                            <p class="designation">Site Supervisor</p>
                            <a href="mail-to:david@constructx.com" class="email"><i
                                    class="fa-regular fa-envelope"></i>dav@constx.com</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-sal="slide-up" data-sal-duration="800" data-sal-delay="600">
                    <div class="team-wrapper2">
                        <div class="image-area">
                            <a href="team-details.html">
                                <img src="assets/images/team/15.webp" alt="">
                            </a>
                            <div class="social-wrapper">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content-area">
                            <h3 class="title"><a href="team-details.html">Emma Wilson</a>
                                <a href="team-details.html" class="tmp-icon-overlay-link-btn">
                                    <span class="tmp-btn-overlay">
                                        <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                        <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                    </span>
                                </a>
                            </h3>
                            <p class="designation">Electrical Engineer</p>
                            <a href="mail-to:emma@constructx.com" class="email"><i
                                    class="fa-regular fa-envelope"></i>em@constx.com</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- tmp footer area start -->
<div class="tmp-footer-area footer-one footer-bg pt--200 mt--120">
    <div class="container-3">
        <div class="row">
            <div class="col-lg-12 p-0">
                <div class="main-footer-one-area six pt--80 pb--60">

                    <!-- Company -->
                    <div class="single-footer-inner company">
                        <div class="body two">
                            <h3 class="footer-title">
                                Company
                                <img src="assets/images/footer/line-2.svg" alt="">
                            </h3>
                            <div class="use-full-link-wrapper">
                                <a href="about.html" class="single hover-moving-primary">
                                    About Company
                                </a>
                                <a href="service.html" class="single hover-moving-primary">
                                    Services
                                </a>
                                <a href="clients.html" class="single hover-moving-primary">
                                    Our Projects
                                </a>
                                <a href="contact.html" class="single hover-moving-primary">
                                    Contact Info
                                </a>
                                <a href="pricing.html" class="single hover-moving-primary">
                                    Project Pricing
                                </a>
                                <a href="gallery.html" class="single hover-moving-primary">
                                    Work Gallery
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Services -->
                    <div class="single-footer-inner service">
                        <div class="body three">
                            <h3 class="footer-title">
                                Services
                                <img src="assets/images/footer/line-2.svg" alt="">
                            </h3>
                            <div class="use-full-link-wrapper">
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Structural Planning
                                </a>
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Building Design
                                </a>
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Project Documentation
                                </a>
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Site Construction
                                </a>
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Repair & Renovation
                                </a>
                                <a href="service-details.html" class="single hover-moving-primary">
                                    Quality Inspection
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="single-footer-inner contact">
                        <div class="body four">
                            <h3 class="footer-title">
                                Need Help?
                                <img src="assets/images/footer/line-2.svg" alt="">
                            </h3>
                            <div class="contactus-link-wrapper">
                                <div class="single d-block">
                                    <p class="text">Call Us Directly</p>
                                    <div class="phone">
                                        <p>Phone:</p>
                                        <a href="call-to_254982156213.html" class="number hover-moving-primary">
                                            +254 (98) 2156 213
                                        </a>
                                    </div>
                                </div>
                                <div class="single d-block">
                                    <p class="text">Need Support?</p>
                                    <div class="phone">
                                        <p>Email:</p>
                                        <a href="mail-to_help%40constx.com.html" class="number hover-moving-primary">
                                            support@constx.com
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="single-footer-inner newsletter">
                        <div class="body five">
                            <h3 class="footer-title">
                                Subscribe Now
                                <img src="assets/images/footer/line-2.svg" alt="">
                            </h3>
                            <div class="newsletter-area">
                                <p class="desc mb--20">
                                    Subscribe for construction updates, project insights and industry news.
                                </p>
                                <form action="#" class="form">
                                    <div class="single-input-wrapper">
                                        <input type="email" name="email" placeholder="Enter your email" required>
                                        <button type="submit" class="form-btn tmp-btn btn-primary"
                                            aria-label="Subscribe"><i class="fal fa-envelope"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Logo Area -->
                    <div class="single-footer-inner logo-area">
                        <div class="body one">
                            <div class="logo mb--25">
                                <a href="{{ route('home') }}">
                                    <img src="assets/images/logo/02-main.svg" alt="">
                                </a>
                            </div>
                            <p class="desc mb--10">
                                We build strong, safe and innovative structures built to last.
                            </p>

                            <div class="social-share-wrapper-1 style-footer">
                                <ul class="social-stylle-one justify-content-start mt--20">
                                    <li><a target="_blank" href="https://www.facebook.com/"><i
                                                class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a target="_blank" href="https://x.com/"><i
                                                class="fa-brands fa-twitter"></i></a></li>
                                    <li><a target="_blank" href="https://www.instagram.com/"><i
                                                class="fa-brands fa-instagram"></i></a></li>
                                    <li><a target="_blank" href="https://www.linkedin.com/"><i
                                                class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a target="_blank" href="https://www.tiktok.com/"><i
                                                class="fa-brands fa-tiktok"></i></a></li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright-area-one cg">
        <div class="container-3">
            <div class="row justify-content-between">
                <div class="col-md-6">
                    <div class="wrapper text-start">
                        <p>© Copyright
                            <span id="year"></span>
                            by <a class="hover-moving-primary" target="_blank"
                                href="https://themeforest.net/user/inversweb">InversWeb</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <ul class="copyright-links">
                        <li>
                            <a class="hover-moving-primary" href="privacy-policy.html">Privacy policy</a>
                        </li>
                        <li>
                            <a class="hover-moving-primary" href="terms-condition.html">Terms and Condition</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- tmp footer area end -->

<!-- header style two -->

<!-- side bar for desktop -->
<div id="side-bar" class="side-bar">
    <button class="close-icon-menu" aria-label="close"><i class="far fa-times"></i></button>
    <!-- inner menu area desktop start -->
    <div class="inner-main-wrapper-desk d-none d-xl-block">
        <div class="thumbnail">
            <img src="assets/images/banner/04.webp" alt="elevate">
        </div>
        <div class="inner-content">
            <h4 class="title">We Build Building and Great Constructive Homes.</h4>
            <p class="disc">
                We successfully cope with tasks of varying complexity, provide long-term guarantees and regularly
                master new technologies.
            </p>
            <div class="footer">
                <h4 class="title">Got a project in mind?</h4>
                <a href="contact.html" class="tmp-btn btn-seconday">Let's talk</a>
            </div>
        </div>
    </div>

    <!-- mobile menu area start -->
    <div class="mobile-menu d-block d-xl-none">
        <nav class="nav-main mainmenu-nav mt--30">
            <ul class="mainmenu" id="mobile-menu-active">
                <li class="has-droupdown">
                    <a href="#" class="main">Home</a>
                    <ul class="submenu">
                        <li><a class="mobile-menu-link" href="index.html">Construction Company</a></li>
                        <li><a class="mobile-menu-link" href="index-two.html">Renovation</a></li>

                        <li><a class="mobile-menu-link" href="index-three.html">Construction Service</a></li>
                        <li><a class="mobile-menu-link" href="index-four.html">Elevate Construction</a></li>
                        <li><a class="mobile-menu-link" href="index-five.html">Construction</a></li>
                        <li><a class="mobile-menu-link" href="index-six.html">Demo Construction</a></li>
                        <li><a class="mobile-menu-link" href="index-seven.html">Construction Shop </a></li>
                        <li><a class="mobile-menu-link" href="index-eight.html">Eco Build</a></li>
                        <li><a class="mobile-menu-link" href="index-nine.html">Building</a></li>
                        <li><a class="mobile-menu-link" href="index-ten.html">Horizon Constructions</a></li>


                        <li><a class="mobile-menu-link" href="index-eleven.html">Renovation Two</a></li>
                        <li><a class="mobile-menu-link" href="index-twelve.html">Factory Demo </a></li>
                        <li><a class="mobile-menu-link" href="index-thirteen.html">Renovation & Remodeling</a></li>
                        <li><a class="mobile-menu-link" href="index-fourteen.html">Architecture & Interior</a></li>
                        <li><a class="mobile-menu-link" href="index-fifteen.html">Construction Video</a></li>
                        <li><a class="mobile-menu-link" href="index-sixteen.html">Engineering Service</a></li>
                        <li><a class="mobile-menu-link" href="index-seventeen.html">Handyman Workshop</a></li>
                        <li><a class="mobile-menu-link" href="index-eighteen.html">Industrial Demo</a></li>
                        <li><a class="mobile-menu-link" href="index-nineteen.html">Investor Demo</a></li>
                        <li><a class="mobile-menu-link" href="index-twenty.html">Carpenter Demo</a></li>
                    </ul>
                </li>
                <li class="has-droupdown">
                    <a href="#" class="main">Pages</a>
                    <ul class="submenu">
                        <li><a class="mobile-menu-link" href="about.html">About</a></li>
                        <li><a class="mobile-menu-link" href="service.html">Service</a></li>
                        <li><a class="mobile-menu-link" href="service-details.html">Service Details</a></li>
                        <li><a class="mobile-menu-link" href="pricing.html">Pricing</a></li>
                        <li><a class="mobile-menu-link" href="application.html">Application</a></li>
                        <li><a class="mobile-menu-link" href="working-process.html">Working Process</a></li>
                        <li><a class="mobile-menu-link" href="safety.html">Safety</a></li>
                        <li><a class="mobile-menu-link" href="company-history.html">Company History</a></li>
                        <li><a class="mobile-menu-link" href="company-value.html">Company Value</a></li>
                        <li><a class="mobile-menu-link" href="gallery.html">Company Gallery</a></li>
                        <li><a class="mobile-menu-link" href="career.html">Career</a></li>
                        <li><a class="mobile-menu-link" href="career-details.html">Career Details</a></li>
                        <li><a class="mobile-menu-link" href="our-vision.html">Our Vision</a></li>
                        <li><a class="mobile-menu-link" href="clients.html">Our Clients</a></li>
                        <li><a class="mobile-menu-link" href="team.html">Team One</a></li>
                        <li><a class="mobile-menu-link" href="team-two.html">Team Two</a></li>
                        <li><a class="mobile-menu-link" href="team-three.html">Team Three</a></li>
                        <li><a class="mobile-menu-link" href="team-four.html">Team Four</a></li>
                        <li><a class="mobile-menu-link" href="team-details.html">Team Details</a></li>
                        <li><a class="mobile-menu-link" href="office-branch.html">Our Office Branch</a></li>
                        <li><a class="mobile-menu-link" href="award.html">Awards</a></li>
                        <li><a class="mobile-menu-link" href="shop.html">Shop</a></li>
                        <li><a class="mobile-menu-link" href="shop-details.html">Shop Details</a></li>
                        <li><a class="mobile-menu-link" href="cart.html">Cart</a></li>
                        <li><a class="mobile-menu-link" href="checkout.html">Checkout</a></li>
                        <li><a class="mobile-menu-link" href="sustainability.html">Sustainability</a></li>
                        <li><a class="mobile-menu-link" href="coming-soon.html">Coming Soon</a></li>
                        <li><a class="mobile-menu-link" href="404.html">Error 404</a></li>
                    </ul>
                </li>
                <li class="has-droupdown">
                    <a href="#" class="main">Services</a>
                    <ul class="submenu">
                        <li><a class="mobile-menu-link" href="service.html">Service Default</a></li>
                        <li><a class="mobile-menu-link" href="service-two.html">Service Two Swiper</a></li>
                        <li><a class="mobile-menu-link" href="service-three.html">Service Card Style</a></li>
                        <li><a class="mobile-menu-link" href="service-three-four.html">Service Style Four</a></li>
                        <li><a class="mobile-menu-link" href="service-five.html">Service Swiper Flow</a></li>
                        <li><a class="mobile-menu-link" href="service-six.html">Service Style Fluid</a></li>

                        <li class="has-droupdown third-lvl">
                            <a class="main" href="#">Service Details</a>
                            <ul class="submenu-third-lvl mm-collapse">

                                <li><a class="mobile-menu-link" href="service-details.html">Service Details</a></li>
                                <li><a class="mobile-menu-link" href="service-details-two.html">Service Details
                                        Two</a></li>
                                <li><a class="mobile-menu-link" href="service-details-slide.html">Service Details
                                        Slide</a></li>
                                <li><a class="mobile-menu-link" href="service-details-gallery.html">Service Details
                                        Gallery</a></li>
                                <li><a class="mobile-menu-link" href="service-details-video.html">Service Details
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="service-details-popup-video.html">Style Video
                                        Popup</a></li>
                                <li><a class="mobile-menu-link" href="service-details-classic.html">Style Classic
                                        <span class="invers-badge-card">Hot</span></a></li>

                            </ul>
                        </li>


                    </ul>
                </li>
                <li class="has-droupdown">
                    <a href="#" class="main">Project</a>
                    <ul class="submenu">
                        <li><a class="mobile-menu-link" href="portfolio.html">Project One</a></li>
                        <li><a class="mobile-menu-link" href="portfolio-two.html">Project Two</a></li>
                        <li><a class="mobile-menu-link" href="portfolio-three.html">Project Three</a></li>


                        <li class="has-droupdown third-lvl">
                            <a class="main" href="#">Project Details</a>
                            <ul class="submenu-third-lvl mm-collapse">

                                <li><a class="mobile-menu-link" href="portfolio-details.html">Project Details</a>
                                </li>
                                <li><a class="mobile-menu-link" href="portfolio-details-2.html">Project Details
                                        Two</a></li>
                                <li><a class="mobile-menu-link" href="portfolio-details-gallery.html">Project
                                        Details Gallery</a></li>
                                <li><a class="mobile-menu-link" href="portfolio-details-video.html">Project Details
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="portfolio-details-slide.html">Project Details
                                        Slide</a></li>
                                <li><a class="mobile-menu-link" href="portfolio-details-video-popup.html">Project
                                        Details Video Popup</a></li>

                            </ul>
                        </li>


                    </ul>
                </li>
                <li class="has-droupdown">
                    <a href="#" class="main">Blog</a>
                    <ul class="submenu">
                        <li><a class="mobile-menu-link" href="blog.html">Blog Grid</a></li>
                        <li><a class="mobile-menu-link" href="blog-list.html">Blog List</a></li>
                        <li><a class="mobile-menu-link" href="blog-list-2.html">Blog List Two</a></li>
                        <li><a class="mobile-menu-link" href="blog-list-3.html">Blog List Three</a></li>
                        <li><a class="mobile-menu-link" href="blog-bento.html">Blog Bento</a></li>
                        <li><a class="mobile-menu-link" href="blog-bento-2.html">Blog Bento Two</a></li>
                        <li><a class="mobile-menu-link" href="blog-bento-3.html">Blog Bento Three</a></li>
                        <li><a class="mobile-menu-link" href="blog-minimal.html">Blog Minimal</a></li>
                        <li class="has-droupdown third-lvl">
                            <a class="main" href="#">Blog Details</a>
                            <ul class="submenu-third-lvl mm-collapse">

                                <li><a class="mobile-menu-link" href="blog-details.html">Blog Details</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-bg-image.html">Blog Details Bg
                                        Image</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-gallery.html">Blog Details
                                        Gallery</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-video.html">Blog Details
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-video-popup.html">Blog Details
                                        Video Popup</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-quote.html">Blog Details
                                        Quote</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-classic.html">Blog Details
                                        Classic</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-classic-video.html">Blog Classic
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-right-sidebar.html">Blog Details
                                        Sidebar</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-left-sidebar.html">Blog Details
                                        Left Sidebar</a></li>
                                <li><a class="mobile-menu-link" href="#">Minimal Style<span
                                            class="invers-badge-card">Coming</span></a></li>

                            </ul>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="contact.html" class="main">Contact Us</a>
                </li>
            </ul>
        </nav>

        <div class="social-share-wrapper-1 mt--40">
            <span class="short-title">Find With Us</span>
            <ul class="social-stylle-one justify-content-start mt--10">
                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-tiktok"></i></a></li>
            </ul>
        </div>


    </div>
    <!-- mobile menu area end -->
</div>

<!-- side bar for desktop -->
<div id="side-bar2" class="side-bar side-bar2">
    <!-- inner menu area desktop start -->
    <div class="inner-main-wrapper-desk style-one-sidebar d-none d-lg-block">
        <div class="header-area-wrapper">
            <a href="{{ route('home') }}" class="logo">
                <img src="assets/images/logo/02.svg" alt="logo">
            </a>
            <a href="{{ route('home') }}" class="logo logo-yellow">
                <img src="assets/images/logo/01.svg" alt="logo">
            </a>
            <button class="close-icon-menu" aria-label="close"><i class="far fa-times"></i></button>
        </div>
        <div class="header-bottom-qhick-action">
            <p class="disc">
                Constx is a Construction & Renovation company website You can customize all.
            </p>
            <div class="info-list-wrapper">
                <ul>
                    <li><a href="#"><i class="fa-solid fa-phone"></i><span class="hover-moving-primary">+66 55 66 88
                                99</span></a>
                    </li>
                    <li><a href="#"><i class="fa-regular fa-envelope"></i><span
                                class="hover-moving-primary">example@gmail.com</span></a>
                    </li>
                </ul>
                <ul class="mt--20">
                    <li><a href="#"><i class="fa-solid fa-location-crosshairs"></i><span
                                class="hover-moving-primary">122, New York USA</span></a></li>
                    <li><a href="#"><i class="fa-regular fa-clock-three"></i>(Mon–Sat: 9:00–6:00)</a></li>
                </ul>
            </div>

            <nav class="side-bar-nav">
                <ul class="navbar-nav">
                    <li>
                        <a class="hover-moving-primary" href="index.html">Home</a>
                    </li>
                    <li>
                        <a class="hover-moving-primary" href="service.html">Services</a>
                    </li>
                    <li>
                        <a class="hover-moving-primary" href="shop.html">Shop / Products</a>
                    </li>
                    <li>
                        <a class="hover-moving-primary" href="#projects">Our Projects</a>
                    </li>
                    <li>
                        <a class="hover-moving-primary" href="career.html">Career</a>
                    </li>
                </ul>
            </nav>

            <div class="social-share-wrapper-1">
                <span class="short-title">Find With Us</span>
                <ul class="social-stylle-one justify-content-start mt--20">
                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-tiktok"></i></a></li>
                </ul>
            </div>

        </div>
    </div>
</div>


<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

<div id="anywhere-home" class="">
</div>

<!-- pre loader start -->
<div id="elevate-load">
    <div class="loader-wrapper">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>
</div>
<!-- pre loader end -->


<!-- open-search -->
<div class="offcanvas offcanvas-top offcanvas-search" id="canvasSearch">
    <button aria-label="action" class="btn-close-search" type="button" data-bs-dismiss="offcanvas" aria-label="Close">
        <i class="fa-solid fa-xmark-large"></i>
    </button>
    <div class="offcanvas-body">
        <div class="tmp-container w-xl">
            <div class="wrap-form">
                <h4 class="title">
                    What are you looking for?
                </h4>
                <form action="#" class="form-search">
                    <fieldset class="input-search">
                        <input type="text" name="search" id="search" placeholder="Searching....">
                    </fieldset>
                    <div class="btn-submit1">
                        <button aria-label="action" type="submit" class="tmp-btn btn-primary btn-sm">
                            <span>
                                <span class="btn-double-text" data-text="Search">Search</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            <div class="popular-searches">
                <h5 class="title">
                    Popular Searches:
                </h5>
                <ul class="list d-flex align-items-center flex-wrap ">
                    <li><a href="#">Construction</a></li>
                    <li><a href="#">Building Repair</a></li>
                    <li><a href="#">Interior Work</a></li>
                    <li><a href="#">Home Renovation</a></li>
                    <li><a href="#">Architecture</a></li>
                </ul>
            </div>
            <div class="tmp-line "></div>
            <div class="trending">
                <h5 class="title">Popular Services</h5>
                <div class="tmp-grid-layout lg-col-3 md-col-2">
                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-1.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Construction</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Residential Building Construction & Site
                                    Setup</a>
                            </h6>
                        </div>
                    </div>

                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-2.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Renovation</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Home Renovation, Remodeling & Repair
                                    Work</a>
                            </h6>
                        </div>
                    </div>

                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-3.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Interior</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Interior Decoration, False Ceiling &
                                    Design Work</a>
                            </h6>
                        </div>
                    </div>

                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-4.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Architecture</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Architectural Planning & 3D Building
                                    Modeling</a>
                            </h6>
                        </div>
                    </div>

                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-5.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Project</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Full Construction Project Management
                                    Service</a>
                            </h6>
                        </div>
                    </div>

                    <div class="feature-post-item style-small d-flex align-items-center hover-image-rotate item-grid ">
                        <a href="service-details.html" class="img-style">
                            <img src="assets/images/blog/feature-item-small-6.webp" decoding="async" loading="lazy"
                                width="123" height="92" alt="feature">
                        </a>
                        <div class="content">
                            <ul
                                class="meta-feature text-caption-2 fw-7 text_secodary-color d-flex align-items-center mb_8 text-uppercase">
                                <li>Service</li>
                                <li><a href="#" class="text-uppercase">Repair</a></li>
                            </ul>
                            <h6 class="title">
                                <a href="service-details.html" class="link">Structural Repair & Building Maintenance
                                    Service</a>
                            </h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div><!-- /.open-search -->



<div class="scrollbar-v show-on-scroll"></div>
<div class="float-text show-on-scroll">
    <span><a href="#">Scroll to top</a></span>
</div>
@endsection
