@extends('layouts.homepage')

@section('title', 'Sui Southern Gas Company Limited | Natural gas for Sindh and Balochistan')
@push('css')
<style>
    /* ===== Hero banner background (responsive) ===== */
    .hero-bg {
        background-image: var(--bg) !important;
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .hero-bg {
            background-image: var(--bg-md) !important;
        }
    }

    /* Phone */
    @media (max-width: 575px) {
        .hero-bg {
            background-image: var(--bg-sm) !important;
            background-position: center top !important;
        }

        /* theme's pt--200 is too tall on phones */
        .hero-bg .banner-three-wrapper {
            padding-top: 100px !important;
        }
    }

    .site-video {
        display: block;
        width: 100%;
        max-width: 560px;
        aspect-ratio: 4 / 5;
        margin: 0 auto;
        object-fit: contain;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .12);
    }

    /* header: title + icon
    .notice-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .notice-title {
        position: relative;
        margin: 0;
        padding-bottom: 12px;
        font-size: 30px;
        font-weight: 800;
    }

    .notice-title::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        border-radius: 3px;
    }
    .notice-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #fff;
        border: 1px solid #e3e8f0;
        box-shadow: 0 4px 14px rgba(0, 0, 0, .08);
        font-size: 22px;
    }

    .notice-card--eoi .notice-icon {
        color: #2b5fb8;
    }

    .notice-card--pmdu .notice-icon {
        color: #1b5e35;
    }

    /* body fills the rest of the card */
    /* .notice-body {
        flex: 1 1 auto;
        min-height: 280px;
    }

    /* EOI blue panel */
    /* .notice-eoi-box {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 32px 36px;
        border-radius: 8px;
        color: #fff;
        background: linear-gradient(135deg, #1d4a9c, #2a64c4);
        border-left: 4px solid rgba(255, 255, 255, .35);
    }

    .notice-eoi-box h4 {
        margin: 0 0 14px;
        color: #fff;
        font-size: 22px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .notice-eoi-box p {
        margin: 0;
        color: rgba(255, 255, 255, .92);
        font-size: 14px;
        line-height: 1.7;
        text-transform: uppercase;
    }

    /* PMDU image frame */
    /* .notice-img-frame {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
    }

    .notice-img-frame img {
        width: 100%;
        height: auto;
        display: block;
        object-fit: contain;
        border-radius: 6px;
    } */

    /* @media (max-width: 767px) {
        .tmpTestimonialSlider2 .notice-card {
            padding: 20px;
        }

        .notice-title {
            font-size: 24px;
        }

        .notice-eoi-box {
            padding: 22px;
        }

        .notice-body {
            min-height: 0;
        }
    } */

    /* ===== Tinted section backgrounds ===== */
    .service_section,
    .latest_news {
        background: rgba(255, 112, 41, 0.05);
    }

    .social-wrapper-1 .x-icon {
        width: 1em;
        height: 1em;
        fill: currentColor;
        vertical-align: -0.125em;
    }
</style>
@endpush
@section('content')
<!-- Loader -->
<div class="loader-wrapper" aria-hidden="true">
    <div class="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>

<!-- Header Start -->
@include('layouts.header',['navItems'=>$navItems])
@include('layouts.banner')

@include('layouts.services')
<!-- Service Area Start -->
{{-- @include('layouts.payment-partner') --}}

{{-- <section class="tmp-testimonials-area2 tmp-section-gapTop pb--80 mt--120 mt_md--0 mt_sm--0">
    <div class="container-3">

        <div class="section-title-area-3 text-center commitment-title">
            <p class="sub-title cg">Transparency. Accountability. Progress.</p>
            <h2 class="section-title">Our Commitment to Excellence</h2>
        </div>

        <div class="slider-inner mt--60 mt_sm--30 mt_md--40">
            <div class="swiper tmpTestimonialSlider2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 notice-card notice-card--eoi">
                            <div class="notice-head">
                                <h3 class="notice-title">EOI</h3>
                                <span class="notice-icon"><i class="fa-regular fa-file-pen"></i></span>
                            </div>
                            <div class="notice-body notice-eoi-box">
                                <h4>Expression of Interest (EOI)</h4>
                                <p>Hiring of consultant(s) for Sui companies (SNGPL and SSGC) for carrying out a study
                                    to assess the magnitude of gas losses due to infrastructure degradation, gas theft,
                                    measurement errors and other inefficiencies in the system, based on data study as
                                    well as field assessment, etc., along with remedies in the respective areas of
                                    operation of both companies.</p>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-wrapper2 notice-card notice-card--pmdu">
                            <div class="notice-head">
                                <h3 class="notice-title">PMDU</h3>
                                <span class="notice-icon"><i class="fa-solid fa-users"></i></span>
                            </div>
                            <div class="notice-body notice-img-frame">
                                <img src="{{ asset('assets/images/testimonials/pmdu.jpg') }}"
                                    alt="Pakistan Citizen Portal (PMDU)" loading="lazy">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section> --}}

@include('layouts.our_commitment')


@include('layouts.latest_events',['events'=>$events])


<!-- our event area end -->
@include('layouts.latest_news',['news'=>$news])
@include('layouts.payment-partner')

@include('layouts.home-videos')
<x-footer  />

<!-- side bar for desktop -->
<div id="side-bar" class="side-bar">
    @include('partials.sidebar2')
    <!-- mobile menu area end -->
</div>

<!-- side bar for desktop -->
{{-- <div id="side-bar2" class="mobile-menu d-block d-xl-none">
    @include('partials.sidebar2')
</div> --}}


<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>


<!-- cart area start -->
{{-- <div class="cart-bar">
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
<!-- cart area end --> --}}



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
{{-- <div class="offcanvas offcanvas-top offcanvas-search" id="canvasSearch">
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
</div><!-- /.open-search --> --}}
<div class="scrollbar-v show-on-scroll"></div>
<div class="float-text show-on-scroll">
    <span><a href="#">Scroll to top</a></span>
</div>
<x-site-popup target="pumpkin" />
@endsection

@push('scripts')
<script>
    function initHeroSlider() {
        var root = document.querySelector('.mySwiper-slider-classic');
        var el   = root && root.querySelector('.thumbBannerSlide');
        if (!el || typeof Swiper === 'undefined') return;

        // Reuse the card thumbnails the theme already created (keeps the right-hand cards in sync)
        var thumbsEl = root.querySelector('.SlideThumb');
        var thumbs   = thumbsEl && thumbsEl.swiper ? thumbsEl.swiper : null;

        // Remove the theme's instance (it has no autoplay) and create our own
        if (el.swiper) el.swiper.destroy(true, true);

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var options = {
            autoHeight: true,
            loop: true,
            effect: 'fade',
            fadeEffect: { crossFade: true },
            speed: 800,
            autoplay: reduceMotion ? false : {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            navigation: {
                nextEl: root.querySelector('.swiper-button-next'),
                prevEl: root.querySelector('.swiper-button-prev'),
            },
        };

        if (thumbs) options.thumbs = { swiper: thumbs };

        new Swiper(el, options);
    }

    // Run once, after the theme's scripts have finished
    window.addEventListener('load', function () { setTimeout(initHeroSlider, 300); });
    document.addEventListener('livewire:navigated', function () { setTimeout(initHeroSlider, 300); });
</script>
@endpush
