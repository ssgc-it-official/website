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
        .hero-bg { background-image: var(--bg-md) !important; }
    }

    /* Phone */
    @media (max-width: 575px) {
        .hero-bg {
            background-image: var(--bg-sm) !important;
            background-position: center top !important;
        }
        /* theme's pt--200 is too tall on phones */
        .hero-bg .banner-three-wrapper { padding-top: 100px !important; }
    }

    /* ===== Commitment / testimonial section ===== */

    /* section heading underline */
    .commitment-title .section-title {
        position: relative;
        padding-bottom: 18px;
    }
    .commitment-title .section-title::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 74px;
        height: 3px;
        border-radius: 3px;
        background: #ff6b2c;
        transform: translateX(-50%);
    }

    /* undo the theme's autoHeight so both cards share the tallest height */
    .tmpTestimonialSlider2 .swiper-wrapper {
        height: auto !important;
        align-items: stretch;
    }
    .tmpTestimonialSlider2 .swiper-slide {
        height: auto !important;
        display: flex;
    }

    /* card */
    .tmpTestimonialSlider2 .notice-card {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 32px;
        border-radius: 18px;
        background: #fff !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
    }

    /* header: title + icon */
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
    .notice-card--eoi .notice-title { color: #12306b; }
    .notice-card--eoi .notice-title::after { background: #2b5fb8; }
    .notice-card--pmdu .notice-title { color: #1b5e35; }
    .notice-card--pmdu .notice-title::after { background: #1b5e35; }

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
    .notice-card--eoi .notice-icon { color: #2b5fb8; }
    .notice-card--pmdu .notice-icon { color: #1b5e35; }

    /* body fills the rest of the card */
    .notice-body {
        flex: 1 1 auto;
        min-height: 280px;
    }

    /* EOI blue panel */
    .notice-eoi-box {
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
    .notice-img-frame {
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
    }

    @media (max-width: 767px) {
        .tmpTestimonialSlider2 .notice-card { padding: 20px; }
        .notice-title { font-size: 24px; }
        .notice-eoi-box { padding: 22px; }
        .notice-body { min-height: 0; }
    }

    /* ===== Tinted section backgrounds ===== */
    .service_section,
    .latest_news {
        background: rgba(255, 112, 41, 0.05);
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
@include('layouts.payment-partner')

<section class="tmp-testimonials-area2 tmp-section-gapTop pb--80 mt--120 mt_md--0 mt_sm--0">
    <div class="container-3">

        <div class="section-title-area-3 text-center commitment-title">
            <p class="sub-title cg">Transparency. Accountability. Progress.</p>
            <h2 class="section-title">Our Commitment to Excellence</h2>
        </div>

        <div class="slider-inner mt--60 mt_sm--30 mt_md--40">
            <div class="swiper tmpTestimonialSlider2">
                <div class="swiper-wrapper">

                    {{-- EOI --}}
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

                    {{-- PMDU --}}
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

                {{-- <div class="swiper-navigation-area">
                    <div class="swiper-btn swiper-button-prev"><i class="fal fa-arrow-left"></i></div>
                    <div class="swiper-btn swiper-button-next"><i class="fal fa-arrow-right"></i></div>
                </div> --}}
            </div>
        </div>
    </div>
</section>

@include('layouts.latest_events',['events'=>$events])


<!-- our event area end -->
@include('layouts.latest_news',['news'=>$news])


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


<<<<<<< HEAD
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>
=======
{{--    <div class="mouse-cursor cursor-outer"></div>--}}
{{--    <div class="mouse-cursor cursor-inner"></div>--}}
>>>>>>> origin/sharjeel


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
