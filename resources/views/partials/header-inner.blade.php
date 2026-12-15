<!-- header area start -->
<header class="header-one header-seven inner header--sticky header-sticky-smooth">
    <div class="bg_header-top-inner">
        <x-header-topbar />
    </div>

    <!-- header main -->
    <div class="header-main header-main-2">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-mid-one-wrapper wrapper-two">

                    <div class="logo-area shape-none">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo/02.svg') }}" alt="logo">
                        </a>
                    </div>

                    <div class="nav-area">
                        <ul class="mainmenu">
                            @forelse ($navItems as $item)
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
                            <div class="dot-btn hover-bg-light">
                                <span class="offcanvas-trigger">
                                    <span class="offcanvas-bars">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </span>
                                </span>
                            </div>
                        </div>

                        <div class="single-component">
                            <a href="{{ route('complaints') }}" class="tmp-btn btn-primary button-flip btn-sm">
                                <span data-text="Contact Us">Contact Us</span>
                            </a>
                            <div class="menu-area d-xl-none d-block" id="menu-btn">
                                <div class="icon radius-small">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16"
                                        fill="none">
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
</header>
<!-- header area end -->
