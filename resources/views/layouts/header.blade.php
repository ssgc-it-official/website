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
                                <div class="info"><span>Mon – Fri, 9:00 am – 5:00 pm</span></div>
                            </div>

                            <div class="single-component info-con">
                                <div class="icon"><i class="fal fa-phone"></i></div>
                                <div class="info"><span><a href="tel:1199">Helpline 1199 (24/7)</a></span></div>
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
                                <div class="dot-btn hover-bg-light">
                                    <span class="offcanvas-trigger">
                                        <span class="offcanvas-bars"><span></span><span></span><span></span></span>
                                    </span>
                                </div>
                            </div>

                            <div class="single-component">
                                <a href="{{ route('login') }}" wire:navigate
                                    class="tmp-btn btn-primary button-flip btn-sm">
                                    <span data-text="Customer login">Contact Us</span>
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
