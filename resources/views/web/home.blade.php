@extends('layouts.homepage')

@section('title', 'Sui Southern Gas Company Limited | Natural gas for Sindh and Balochistan')

@section('content')

<!-- Loader -->
<div class="loader-wrapper" aria-hidden="true">
    <div class="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<!-- Header Start -->
<header class="header-one header-four header--sticky header-sticky-smooth">

    <!-- Header top -->
    <div class="header-top overflow-visible">
        <div class="container-header">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-top-wrapper">

                        <div class="left">
                            <div class="single-component info-con">
                                <div class="icon"><i class="fal fa-clock"></i></div>
                                <div class="info"><span>Sun – Fri, 9:00 am – 5:00 pm</span></div>
                            </div>

                            <div class="single-component info-con">
                                <div class="icon"><i class="fal fa-phone"></i></div>
                                <div class="info"><span><a href="tel:1199">Helpline 1199</a></span></div>
                            </div>

                            <div class="single-component info-con">
                                <div class="icon"><i class="fal fa-map-marker-alt"></i></div>
                                <div class="info"><span>ST-4/B, Sir Shah Suleman Road</span></div>
                            </div>
                        </div>

                        <div class="right">
                            {{-- Replace with SSGC's official accounts --}}
                            <ul class="social-wrapper-1 hover-bg-white">
                                <li class="single"><a target="_blank" rel="noopener noreferrer"
                                        href="https://www.facebook.com/" aria-label="Facebook"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li class="single"><a target="_blank" rel="noopener noreferrer" href="https://x.com/"
                                        aria-label="X"><i class="fab fa-twitter"></i></a></li>
                                <li class="single"><a target="_blank" rel="noopener noreferrer"
                                        href="https://www.instagram.com/" aria-label="Instagram"><i
                                            class="fab fa-instagram"></i></a></li>
                            </ul>

                            <div class="header-info ml--10">
                                <ul class="tmp-dropdown-menu switcher-language">
                                    <li class="has-child-menu">
                                        <a href="#">
                                            <span class="menu-item">English</span>
                                            <i class="right-icon fa-solid fa-chevron-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li>
                                                <a href="#" lang="ur" hreflang="ur"><span
                                                        class="menu-item">اردو</span></a>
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

    <!-- Header main -->
    <div class="header-main header-main-2">
        <div class="container-3">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-mid-one-wrapper wrapper-two">

                        <div class="logo-area">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/images/logo/02-main.svg') }}"
                                    alt="Sui Southern Gas Company – home">
                            </a>
                        </div>

                        <nav class="nav-area" aria-label="Main">
                            <ul class="mainmenu">
                                @foreach ($navItems as $item)
                                @include('partials.navbar-item', ['item' => $item])
                                @endforeach
                            </ul>
                        </nav>

                        <div class="header-right">
                            <div class="cart-search-area">
                                <a class="search-btn hover-bg-light" href="#canvasSearch" data-bs-toggle="offcanvas"
                                    aria-label="Search">
                                    <img src="{{ asset('assets/images/shop/search.svg') }}" alt="">
                                </a>
                                <div class="dot-btn hover-bg-light">
                                    <span class="offcanvas-trigger">
                                        <span class="offcanvas-bars"><span></span><span></span><span></span></span>
                                    </span>
                                </div>
                            </div>

                            <div class="single-component">
                                <a href="{{ route('login') }}" wire:navigate
                                    class="tmp-btn btn-primary button-flip btn-sm">
                                    <span data-text="Customer login">Customer login</span>
                                </a>
                                <div class="menu-area d-block" id="menu-btn">
                                    <div class="icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16"
                                            viewBox="0 0 18 16" fill="none" role="img" aria-label="Open menu">
                                            <rect width="18" height="2" fill="#0C0A0A"></rect>
                                            <rect y="7" width="18" height="2" fill="#0C0A0A"></rect>
                                            <rect y="14" width="18" height="2" fill="#0C0A0A"></rect>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Header End -->

<!-- Hero slider -->
@php
// 'image' is optional: null keeps the theme's CSS background for that slide class.
$slides = [
[
'class' => '', 'image' => null,
'badge' => 'Since 1954', 'tagline' => 'Powering Southern Pakistan',
'title' => 'Sui Southern Gas Company Limited',
'text' => 'Pakistan’s leading integrated gas company, delivering safe and reliable natural gas to homes, industries and
businesses across Sindh and Balochistan.',
'helpline' => true,
'buttons' => [
['label' => 'Apply for a new connection', 'url' => '#', 'style' => 'btn-primary', 'icon' => 'fa-arrow-right'],
['label' => 'Pay your bill', 'url' => '#', 'style' => 'btn-border', 'icon' => 'fa-arrow-right'],
],
],
[
'class' => 'image-two', 'image' => null,
'badge' => 'Customer services', 'tagline' => 'Online, anytime',
'title' => 'Check, pay and manage your gas bill online',
'text' => 'View your bill with your 10-digit consumer number, subscribe to eBill, and track your connection application
with the SSGC Connect app.',
'helpline' => false,
'buttons' => [
['label' => 'View your bill', 'url' => '#', 'style' => 'btn-primary', 'icon' => 'fa-arrow-right'],
['label' => 'Register a complaint', 'url' => '#', 'style' => 'btn-border', 'icon' => 'fa-arrow-right'],
],
],
[
'class' => 'image-three', 'image' => null,
'badge' => 'Safety first', 'tagline' => 'Gas emergency?',
'title' => 'Smell gas? Call 1199 immediately',
'text' => 'Turn off all appliances, open windows, avoid electrical switches and leave the area before calling our 24/7
emergency helpline.',
'helpline' => false,
'buttons' => [
['label' => 'Call 1199 now', 'url' => 'tel:1199', 'style' => 'btn-primary', 'icon' => 'fa-phone'],
],
],
];
@endphp

<div class="swiper mySwiper-slider-classic" aria-roledescription="carousel" aria-label="Featured announcements">
    <div class="swiper-wrapper">
        @foreach ($slides as $slide)
        <div class="swiper-slide">
            <div class="banner-area-slider-classic {{ $slide['class'] }} bg_image" @if ($slide['image'])
                style="background-image: url('{{ asset($slide['image']) }}')" @endif>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-main-wrapper-one pt--150 pt_md--80 pt_sm--40">

                                <div class="pre-title">
                                    <p><span>{{ $slide['badge'] }}</span> {{ $slide['tagline'] }}</p>
                                </div>

                                {{-- Only one h1 per page --}}
                                @if ($loop->first)
                                <h1 class="title">{{ $slide['title'] }}</h1>
                                @else
                                <h2 class="title">{{ $slide['title'] }}</h2>
                                @endif

                                <p class="disc">{{ $slide['text'] }}</p>

                                <div class="button-area d-flex flex-wrap gap-3">
                                    @foreach ($slide['buttons'] as $btn)
                                    <a href="{{ $btn['url'] }}" class="tmp-btn {{ $btn['style'] }} hover-icon-reverse">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">{{ $btn['label'] }}</span>
                                            <span class="btn-icon"><i class="fa-solid {{ $btn['icon'] }}"></i></span>
                                            <span class="btn-icon"><i class="fa-solid {{ $btn['icon'] }}"></i></span>
                                        </span>
                                    </a>
                                    @endforeach
                                </div>

                                @if ($slide['helpline'])
                                <div class="banner-helpline mt--30">
                                    <p><i class="fa-solid fa-phone"></i> 24/7 helpline: <strong>1199</strong></p>
                                </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="navigation-area">
        <button type="button" class="swiper-btn swiper-button-prev" aria-label="Previous slide">
            <span class="custom-overfolow-btn">
                <i class="invers-icon fal fa-arrow-left"></i>
                <i class="invers-icon-top fal fa-arrow-left"></i>
            </span>
        </button>
        <button type="button" class="swiper-btn swiper-button-next" aria-label="Next slide">
            <span class="custom-overfolow-btn">
                <i class="invers-icon fal fa-arrow-right"></i>
                <i class="invers-icon-top fal fa-arrow-right"></i>
            </span>
        </button>
    </div>
</div>

<!-- Service Area Start -->
@php
// Replace each 'url' with route('...') or a real path.
$links = [
['title' => 'Pay or view bill', 'text' => 'Check your balance and pay online.', 'url' => '#',
'icon' => '
<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z" />
<path d="M16 8H8" />
<path d="M16 12H8" />
<path d="M13 16H8" />'],
['title' => 'Register for e-bill', 'text' => 'Get your bill by email every month.', 'url' => '#',
'icon' => '
<rect width="20" height="16" x="2" y="4" rx="2" />
<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />'],
['title' => 'Update your CNIC', 'text' => 'Keep your account details current.', 'url' => '#',
'icon' => '
<rect width="20" height="14" x="2" y="5" rx="2" />
<circle cx="8" cy="11" r="2" />
<path d="M5 16c.5-1.5 1.7-2 3-2s2.5.5 3 2" />
<path d="M14 10h5" />
<path d="M14 14h3" />'],
['title' => 'New RLNG connection forms', 'text' => 'Download the domestic gas application forms.', 'url' => '#',
'icon' => '
<path
    d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5Z" />
'],
['title' => 'RLNG supply contract (Urdu)', 'text' => 'Read the domestic customer supply contract.', 'url' => '#',
'icon' => '
<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
<path d="M14 2v6h6" />
<path d="M8 13h8" />
<path d="M8 17h5" />'],
['title' => 'Defaulters’ list', 'text' => 'See accounts with overdue payments.', 'url' => '#',
'icon' => '
<path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7" />
<path d="M7 8h5" />
<path d="M7 12h4" />
<path d="M7 16h3" />
<circle cx="18" cy="6" r="3" />
<path d="M18 5v1.5" />
<path d="M18 7.6v.01" />'],
['title' => 'Careers', 'text' => 'Explore jobs and apply with us.', 'url' => '#',
'icon' => '
<rect width="20" height="14" x="2" y="7" rx="2" />
<path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />'],
];
@endphp

<section class="tmp-service-area bg-white pt--50 qa" aria-label="Quick links">
    <div class="container-3">
        <div class="section-inner">
            <ul class="qa-grid" role="list">
                @foreach ($links as $i => $link)
                <li data-sal="slide-up" data-sal-duration="800" data-sal-delay="{{ $i * 100 }}">
                    <a href="{{ $link['url'] }}" class="qa-card">
                        <span class="qa-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor"
                                stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                {!! $link['icon'] !!}
                            </svg>
                        </span>
                        <span class="qa-body">
                            <span class="qa-title">{{ $link['title'] }}</span>
                            <span class="qa-text">{{ $link['text'] }}</span>
                        </span>
                        <svg class="qa-arrow" viewBox="0 0 24 24" width="20" height="20" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M9 6l6 6-6 6" />
                        </svg>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
<!-- Service Area Start -->
@include('layouts.payment-partner')

<!-- Testimonials Area Start -->
<section class="tmp-testimonials-area4 tmp-section-gap">
    <div class="container-3">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="section-title-area-4">
                    <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">OUR
                        TESTIMONIALS</p>
                    <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                        data-sal-delay="300">Our Happy Customer <br>
                        Feedback</h2>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="testimonial-slider-inner2">
                    <div class="swiper tmpTestimonialSlider4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="testimonial-wrapper5">
                                    <div class="image-area">
                                        <img src="assets/images/team/36.webp" width="224" alt="">
                                    </div>
                                    <div class="content-area">
                                        <p class="desc">We switched to constx energy last year with Constx, and it's
                                            been a wonderful experience. The installation team was professional and
                                            efficient, and we've seen significant savings on our energy bills.</p>
                                        <h3>Bm Alamin</h3>
                                        <p class="designation">Designer</p>
                                        <ul>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="testimonial-wrapper5">
                                    <div class="image-area">
                                        <img src="assets/images/team/11.webp" width="224" alt="">
                                    </div>
                                    <div class="content-area">
                                        <p class="desc">We switched to constx energy last year with Constx, and it's
                                            been a wonderful experience. The installation team was professional and
                                            efficient, and we've seen significant savings on our energy bills.</p>
                                        <h3>Irin Pervin</h3>
                                        <p class="designation">Designer</p>
                                        <ul>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                            <li><i class="fa-solid fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-navigation">
                        <div class="swiper-btn swiper-button-prev2">
                            <div class="custom-overfolow-btn">
                                <i class="invers-icon fal fa-arrow-left"></i>
                                <i class="invers-icon-top fal fa-arrow-left"></i>
                            </div>
                        </div>
                        <div class="swiper-btn swiper-button-next2">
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
</section>


<!-- preview gallery image slide area -->
<div class="preview-slider-image-area-start tmp-section-gapTop">
    <div class="container-3">
        <div class="row">
            <div class="col-lg-12">
                <!-- preview-slider single -->
                <div class="preview-slider-image-wrapper">


                    <div class="swiper large-gallery-slider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="single-priview-image">
                                    <img src="assets/images/gallery/07.webp" alt="solar company">
                                    <a class="rounded-player-2 popup-video position-center with-animation btn-white-color"
                                        href="https://www.youtube.com/watch?v=do7aB3efxiY">
                                        <span class="play-icon"></span>
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="single-priview-image">
                                    <img src="assets/images/gallery/08.webp" alt="solar company">
                                    <a class="rounded-player-2 popup-video position-center with-animation btn-white-color"
                                        href="https://www.youtube.com/watch?v=do7aB3efxiY">
                                        <span class="play-icon"></span>
                                    </a>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="single-priview-image">
                                    <img src="assets/images/gallery/09.webp" alt="solar company">
                                    <a class="rounded-player-2 popup-video position-center with-animation btn-white-color"
                                        href="https://www.youtube.com/watch?v=do7aB3efxiY">
                                        <span class="play-icon"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-button-next">
                            <div class="custom-overfolow-btn">
                                <i class="invers-icon fal fa-arrow-right"></i>
                                <i class="invers-icon-top fal fa-arrow-right"></i>
                            </div>
                        </div>
                        <div class="swiper-button-prev">
                            <div class="custom-overfolow-btn">
                                <i class="invers-icon fal fa-arrow-left"></i>
                                <i class="invers-icon-top fal fa-arrow-left"></i>
                            </div>
                        </div>
                    </div>







                </div>
                <!-- preview-slider single end -->

            </div>
        </div>
    </div>
</div>

<div class="tmp-event-area-start tmp-section-gapTop">
    <div class="container-3">
        <div class="row">
            <div class="col-lg-12">

                <div class="section-title-area-3">
                    <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">SSGC Events
                    </p>
                    <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                        data-sal-delay="300">Latest Events</h2>
                </div>

            </div>
        </div>
        <div class="container-3">
            <div class="section-inner">
                <div class="row g-5">
                    @foreach($events as $event)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="blog-card-style-two inner">
                            <div class="image-area">
                                <a href="{{route('media.show', [$event->category->slug, $event->slug]) }}">
                                    <img src="{{ $event->getFirstMediaUrl('cover') ?: asset('assets/images/blog/33.webp') }}"
                                        alt="">
                                </a>
                            </div>
                            <div class="blog-content-area-2">
                                <div class="text">
                                    <ul class="blog-meta">
                                        <li>
                                            <p>{{ \Carbon\Carbon::parse($event->publish_at)->format('j F Y') }}</p>
                                        </li>
                                    </ul>
                                    <h2 class="blog-title"><a href="{{route('media.show', [$event->category->slug, $event->slug]) }}">{{ $event->title }}</a></h2>
                                </div>
                                <div class="button-area">
                                    <div class="tmp-button-overlay-with-text btn-sm p-0">
                                        <a href="blog-details.html"
                                            class="tmp-icon-overlay-link-btn with-text-btn primary-btn">
                                            <span class="tmp-btn-overlay">
                                                <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                        <a class="text-btn"
                                            href="{{route('media.show', [$event->category->slug, $event->slug]) }}">Read
                                            More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- our event area end -->

<div class="tmp-event-area-start tmp-section-gapTop">
    <div class="container-3">
        <div class="row">
            <div class="col-lg-12">

                <div class="section-title-area-3">
                    <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">SSGC News
                    </p>
                    <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
                        data-sal-delay="300">Latest News</h2>
                </div>

            </div>
        </div>
        <div class="container-3">
            <div class="section-inner">
                <div class="row g-5">
                    @foreach($news as $new)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="blog-card-style-two inner">
                            <div class="image-area">
                                <a href="{{route('media.show', [$new->category->slug, $new->slug]) }}">
                                    <img src="{{ $new->getFirstMediaUrl('cover') ?: asset('assets/images/blog/33.webp') }}"
                                        alt="">
                                </a>
                            </div>
                            <div class="blog-content-area-2">
                                <div class="text">
                                    <ul class="blog-meta">
                                        <li>
                                            <p>{{ \Carbon\Carbon::parse($new->publish_at)->format('j F Y') }}</p>
                                        </li>
                                    </ul>
                                    <h2 class="blog-title"><a href="{{route('media.show', [$new->category->slug, $new->slug]) }}">{{ $new->title }}</a></h2>
                                </div>
                                <div class="button-area">
                                    <div class="tmp-button-overlay-with-text btn-sm p-0">
                                        <a href="blog-details.html"
                                            class="tmp-icon-overlay-link-btn with-text-btn primary-btn">
                                            <span class="tmp-btn-overlay">
                                                <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                                <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                        <a class="text-btn"
                                            href="{{route('media.show', [$new->category->slug, $new->slug]) }}">Read
                                            More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- tmp footer area start -->
<div class="tmp-footer-area footer-one footer-five footer-bg pt--200 mt--120">
    <div class="container-3">
        <div class="footer-cta-area cta-two">
            <div class="cta-image-area">
                <img src="assets/images/cta/02.webp" width="390" alt="">
                <img src="assets/images/cta/cta-round2.svg" alt="">
                <img src="assets/images/cta/solar1.webp" alt="">
                <img src="assets/images/cta/solar2.webp" alt="">
            </div>
            <div class="cta-area-inner">
                <h3 class="cta-title">Join the Future of Construction <br> Contact Us Now</h3>
                <div class="cta-button-area">
                    <a href="contact.html" class="tmp-btn btn-primary bg-white button-flip btn-md">
                        <span data-text="GET A QUOTE">GET A QUOTE</span>
                    </a>
                </div>
            </div>
            <div class="shape-area">
                <img src="assets/images/cta/cta-round.svg" alt="">
                <img src="assets/images/cta/cta-round.svg" alt="">
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 p-0">
                <div class="main-footer-one-area pt--80 pb--60">
                    <div class="single-footer-inner logo-area">
                        <div class="body one">
                            <div class="logo mb--20">
                                <a href="index.html">
                                    <img src="assets/images/logo/02-main.svg" alt="">
                                </a>
                            </div>
                            <p class="desc">
                                We are providing high-quality construction for about ten years
                            </p>
                            <ul class="social-wrapper-1 hover-bg-white ml_-10">
                                <li class="single"><a target="_blank" href="https://www.facebook.com/"><i
                                            class="fab fa-facebook-f"></i></a></li>
                                <li class="single"><a target="_blank" href="https://x.com/"><i
                                            class="fab fa-twitter"></i></a></li>
                                <li class="single"><a target="_blank" href="https://www.instagram.com/"><i
                                            class="fab fa-instagram"></i></a></li>
                                <li class="single"><a target="_blank" href="https://dribbble.com/"><i
                                            class="fal fa-globe"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="single-footer-inner company">
                        <div class="body two">
                            <h3 class="footer-title">
                                Company
                            </h3>
                            <div class="use-full-link-wrapper">
                                <a href="about.html" class="single hover-moving-primary">
                                    About Us
                                </a>
                                <a href="#" class="single hover-moving-primary">
                                    Services
                                </a>
                                <a href="company-history.html" class="single hover-moving-primary">
                                    History
                                </a>
                                <a href="service.html" class="single hover-moving-primary">
                                    Our Clients
                                </a>
                                <a href="team.html" class="single hover-moving-primary">
                                    Contact Us
                                </a>
                                <a href="gallery.html" class="single hover-moving-primary">
                                    Gallery
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="single-footer-inner service">
                        <div class="body three">
                            <h3 class="footer-title">
                                Services
                            </h3>
                            <div class="use-full-link-wrapper">
                                <a href="about.html" class="single hover-moving-primary">
                                    Site Assessment
                                </a>
                                <a href="#" class="single hover-moving-primary">
                                    System Design
                                </a>
                                <a href="service.html" class="single hover-moving-primary">
                                    Documentation
                                </a>
                                <a href="team.html" class="single hover-moving-primary">
                                    Our Exparts
                                </a>
                                <a href="contact.html" class="single hover-moving-primary">
                                    Contact Us
                                </a>
                                <a href="contact.html" class="single hover-moving-primary">
                                    Commissioning
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="single-footer-inner contact">
                        <div class="body four">
                            <h3 class="footer-title">
                                Need Help?
                            </h3>
                            <div class="contactus-link-wrapper">
                                <div class="single d-block">
                                    <p class="text">Call US Directly?</p>
                                    <div class="phone">
                                        <p>Phone:</p>
                                        <a href="call-to:254982156213" class="number hover-moving-primary">
                                            +254 (98) 2156 213
                                        </a>
                                    </div>
                                </div>
                                <div class="single d-block">
                                    <p class="text">For Support?</p>
                                    <div class="phone">
                                        <p>Email:</p>
                                        <a href="mail-to:help@constx.com" class="number hover-moving-primary">
                                            help@constx.com
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="single-footer-inner newsletter">
                        <div class="body five">
                            <h3 class="footer-title">
                                Subscribe Now
                            </h3>
                            <div class="newsletter-area">
                                <p class="desc mb--20">Subscribe our newsletter to get the latest news and updates!</p>
                                <form action="#" class="form">
                                    <div class="single-input-wrapper">
                                        <input type="email" name="email" placeholder="Enter your email" required>
                                        <button type="submit" class="form-btn tmp-btn btn-primary"><i
                                                class="fal fa-envelope"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-area-one">
            <div class="row justify-content-between">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="wrapper text-start text-md-center text-lg-start">
                        <p>© Copyright
                            <span id="year"></span>
                            by <a class="hover-moving-primary" target="_blank"
                                href="https://themeforest.net/user/inversweb">InversWeb</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <ul class="copyright-links justify-content-md-center justify-content-lg-end">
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
                We successfully cope with tasks of varying complexity, provide long-term guarantees and regularly master
                new technologies.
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
                                <li><a class="mobile-menu-link" href="service-details-two.html">Service Details Two</a>
                                </li>
                                <li><a class="mobile-menu-link" href="service-details-slide.html">Service Details
                                        Slide</a></li>
                                <li><a class="mobile-menu-link" href="service-details-gallery.html">Service Details
                                        Gallery</a></li>
                                <li><a class="mobile-menu-link" href="service-details-video.html">Service Details
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="service-details-popup-video.html">Style Video
                                        Popup</a></li>
                                <li><a class="mobile-menu-link" href="service-details-classic.html">Style Classic <span
                                            class="invers-badge-card">Hot</span></a></li>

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

                                <li><a class="mobile-menu-link" href="portfolio-details.html">Project Details</a></li>
                                <li><a class="mobile-menu-link" href="portfolio-details-2.html">Project Details Two</a>
                                </li>
                                <li><a class="mobile-menu-link" href="portfolio-details-gallery.html">Project Details
                                        Gallery</a></li>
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
                                <li><a class="mobile-menu-link" href="blog-details-video.html">Blog Details Video</a>
                                </li>
                                <li><a class="mobile-menu-link" href="blog-details-video-popup.html">Blog Details Video
                                        Popup</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-quote.html">Blog Details Quote</a>
                                </li>
                                <li><a class="mobile-menu-link" href="blog-details-classic.html">Blog Details
                                        Classic</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-classic-video.html">Blog Classic
                                        Video</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-right-sidebar.html">Blog Details
                                        Sidebar</a></li>
                                <li><a class="mobile-menu-link" href="blog-details-left-sidebar.html">Blog Details Left
                                        Sidebar</a></li>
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
            <a href="index.html" class="logo">
                <img src="assets/images/logo/02.svg" alt="logo">
            </a>
            <a href="index.html" class="logo logo-yellow">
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
                                99</span></a></li>
                    <li><a href="#"><i class="fa-regular fa-envelope"></i><span
                                class="hover-moving-primary">example@gmail.com</span></a></li>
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


<!-- cart area start -->
<div class="cart-bar">
    <div class="cart-header">
        <h3 class="cart-heading">MY CART (3 ITEMS)</h3>
        <div class="close-cart"><i class="fal fa-times"></i></div>
    </div>
    <div class="product-area">
        <div class="product-item">
            <div class="product-detail">
                <a href="shop-details.html" class="product-thumb"><img src="assets/images/slider/image1.webp"
                        alt="product-thumb"></a>
                <div class="item-wrapper">
                    <a href="shop-details.html"><span class="product-name">Concrete Mixer Pro</span></a>
                    <div class="item-wrapper">
                        <span class="product-qnty">1 ×</span>
                        <span class="product-price">$198.00</span>
                    </div>
                </div>
            </div>
            <div class="cart-edit">
                <div class="quantity-edit">
                    <button aria-label="action" class="button"><i class="fal fa-minus minus"></i></button>
                    <input type="text" class="input" value="3">
                    <button aria-label="action" class="button plus">+<i class="fal fa-plus plus"></i></button>
                </div>
                <div class="item-wrapper d-flex mr--5 align-items-center">
                    <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                </div>
            </div>
        </div>

        <div class="product-item">
            <div class="product-detail">
                <a href="shop-details.html" class="product-thumb"><img src="assets/images/slider/image2.webp"
                        alt="product-thumb"></a>
                <div class="item-wrapper">
                    <a href="shop-details.html"><span class="product-name">Heavy Duty Drill 1700W</span></a>
                    <div class="item-wrapper">
                        <span class="product-qnty">1 ×</span>
                        <span class="product-price">$88.00</span>
                    </div>
                </div>
            </div>
            <div class="cart-edit">
                <div class="quantity-edit">
                    <button aria-label="action" class="button"><i class="fal fa-minus minus"></i></button>
                    <input type="text" class="input" value="2">
                    <button aria-label="action" class="button plus">+<i class="fal fa-plus plus"></i></button>
                </div>
                <div class="item-wrapper d-flex mr--5 align-items-center">
                    <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                </div>
            </div>
        </div>

        <div class="product-item last-child">
            <div class="product-detail">
                <a href="shop-details.html" class="product-thumb"><img src="assets/images/slider/image5.webp"
                        alt="product-thumb"></a>
                <div class="item-wrapper">
                    <a href="shop-details.html"><span class="product-name">Steel Beam Cutter 10KW</span></a>
                    <div class="item-wrapper">
                        <span class="product-qnty">1 ×</span>
                        <span class="product-price">$289.00</span>
                    </div>
                </div>
            </div>
            <div class="cart-edit">
                <div class="quantity-edit">
                    <button aria-label="action" class="button"><i class="fal fa-minus minus"></i></button>
                    <input type="text" class="input" value="2">
                    <button aria-label="action" class="button plus">+<i class="fal fa-plus plus"></i></button>
                </div>
                <div class="item-wrapper d-flex mr--5 align-items-center">
                    <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                </div>
            </div>
        </div>

        <div class="product-item">
            <div class="product-detail">
                <a href="shop-details.html" class="product-thumb"><img src="assets/images/slider/image1.webp"
                        alt="product-thumb"></a>
                <div class="item-wrapper">
                    <a href="shop-details.html"><span class="product-name">Concrete Mixer Pro</span></a>
                    <div class="item-wrapper">
                        <span class="product-qnty">1 ×</span>
                        <span class="product-price">$198.00</span>
                    </div>
                </div>
            </div>
            <div class="cart-edit">
                <div class="quantity-edit">
                    <button aria-label="action" class="button"><i class="fal fa-minus minus"></i></button>
                    <input type="text" class="input" value="3">
                    <button aria-label="action" class="button plus">+<i class="fal fa-plus plus"></i></button>
                </div>
                <div class="item-wrapper d-flex mr--5 align-items-center">
                    <a href="#" class="delete-cart"><i class="fal fa-times"></i></a>
                </div>
            </div>
        </div>

    </div>

    <div class="cart-bottom-area">
        <span class="spend-shipping"><i class="fal fa-truck"></i> ADD <span class="amount">$199.00</span> MORE TO UNLOCK
            FREE SHIPPING</span>
        <span class="total-price">TOTAL: <span class="price">$556</span></span>

        <a href="cart.html" class="tmp-btn btn-primary hover-icon-reverse mw-100">
            <span class="icon-reverse-wrapper">
                <span class="btn-text">VIEW CART</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </span>
        </a>

        <a href="checkout.html" class="tmp-btn btn-border hover-icon-reverse mw-100">
            <span class="icon-reverse-wrapper">
                <span class="btn-text">PROCEED TO CHECKOUT</span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
            </span>
        </a>
    </div>
</div>
<!-- cart area end -->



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
                                <a href="service-details.html" class="link">Interior Decoration, False Ceiling & Design
                                    Work</a>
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

@push('scripts')
<script>
    // Runs after the deferred theme scripts; 'livewire:navigated' also covers wire:navigate visits.
    function initHeroSlider() {
        var el = document.querySelector('.mySwiper-slider-classic');
        if (!el || el.swiper || typeof Swiper === 'undefined') return; // skip if the theme already set it up

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        new Swiper(el, {
            loop: true,
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: 800,
            autoplay: reduceMotion ? false : { delay: 6000, disableOnInteraction: false, pauseOnMouseEnter: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });
    }

    document.addEventListener('DOMContentLoaded', initHeroSlider);
    document.addEventListener('livewire:navigated', initHeroSlider);
</script>
@endpush
