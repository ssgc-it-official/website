<div id="side-bar2" class="side-bar side-bar2">

    <!-- Desktop side menu -->
    <div class="inner-main-wrapper-desk style-one-sidebar d-none d-lg-block">
        <div class="sb-shell">

            {{-- Top: logo + close --}}
            <div class="header-area-wrapper">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('assets/images/logo/02.svg') }}" alt="Sui Southern Gas Company – home">
                </a>
                <a href="{{ route('home') }}" class="logo logo-yellow" tabindex="-1" aria-hidden="true">
                    <img src="{{ asset('assets/images/logo/01.svg') }}" alt="">
                </a>
                <button type="button" class="close-icon-menu" aria-label="Close menu">
                    <i class="far fa-times" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Middle: menu (scrolls if it is long) --}}
            <div class="header-bottom-qhick-action sb-body">
                <nav class="nav-area" aria-label="Side menu">
                    <ul class="mainmenu">
                        @foreach ($navItems as $item)
                        @include('partials.navbar-item', ['item' => $item])
                        @endforeach
                    </ul>
                </nav>
            </div>

            {{-- Bottom: helpline, login, contact details --}}
            <div class="sb-footer">
                <a href="tel:1199" class="sb-helpline">
                    <span class="sb-helpline-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                            stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z" />
                        </svg>
                    </span>
                    <span class="sb-helpline-text">
                        <span class="sb-helpline-label">24/7 emergency helpline</span>
                        <span class="sb-helpline-number">1199</span>
                    </span>
                </a>

                <a href="{{ route('login') }}" wire:navigate class="tmp-btn btn-primary button-flip btn-sm sb-login">
                    <span data-text="Customer login">Customer login</span>
                </a>

                <ul class="sb-contact" role="list">
                    <li>Sun – Fri, 9:00 am – 5:00 pm</li>
                    <li>ST-4/B, Sir Shah Suleman Road</li>
                </ul>
            </div>

        </div>
    </div>
</div>

{{-- Move this block into your stylesheet when convenient --}}
<style>
    /* ---------- Shell: fits the screen exactly, no outer scrolling ---------- */
    .side-bar2 {
        overflow: hidden !important;
    }

    .side-bar2,
    .side-bar2 *,
    .side-bar2 *::before,
    .side-bar2 *::after {
        box-sizing: border-box;
    }

    .side-bar2 .sb-shell {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        padding: 20px 22px 18px;
        overflow: hidden;
    }

    /* ---------- Header: logo left, close right ---------- */
    .side-bar2 .sb-shell .header-area-wrapper {
        flex: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 48px;
        padding-bottom: 16px;
        margin: 0;
        border-bottom: 1px solid #e3e9f0;
    }

    .side-bar2 .sb-shell .header-area-wrapper .logo {
        display: block;
    }

    .side-bar2 .sb-shell .header-area-wrapper .logo img {
        display: block;
        height: 40px;
        width: auto;
        max-width: 190px;
        object-fit: contain;
    }

    /* the second (yellow) logo is only a hidden helper */
    .side-bar2 .sb-shell .header-area-wrapper .logo-yellow {
        display: none !important;
    }

    .side-bar2 .close-icon-menu {
        flex: none;
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        padding: 0;
        color: #1C2539;
        background: #f2f4f7;
        border: 0;
        border-radius: 50%;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .side-bar2 .close-icon-menu:hover {
        color: #fff;
        background: #ff5f15;
    }

    /* ---------- Menu: scrolls only if really needed ---------- */
    .side-bar2 .sb-body {
        flex: 1 1 auto;
        min-height: 0;
        margin: 10px -8px;
        padding: 0 8px;
        overflow-y: auto;
        overflow-x: hidden;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: #c9d2dd transparent;
    }

    .side-bar2 .sb-body::-webkit-scrollbar {
        width: 5px;
    }

    .side-bar2 .sb-body::-webkit-scrollbar-thumb {
        background: #c9d2dd;
        border-radius: 10px;
    }

    .side-bar2 .sb-body .nav-area,
    .side-bar2 .sb-body .mainmenu {
        width: 100%;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .side-bar2 .sb-body .mainmenu {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .side-bar2 .sb-body .mainmenu > li {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .side-bar2 .sb-body .mainmenu > li > a {
        display: flex !important;
        align-items: center;
        justify-content: space-between !important;
        width: 100%;
        margin: 0;
        padding: 12px 14px !important;
        font-size: 16px;
        font-weight: 600;
        line-height: 1.3;
        letter-spacing: .2px;
        text-align: left !important;
        color: #1C2539;
        border-radius: 10px;
        transition: background .2s ease, color .2s ease;
    }

    .side-bar2 .sb-body .mainmenu > li > a:hover,
    .side-bar2 .sb-body .mainmenu > li:focus-within > a {
        color: #0b5cab;
        background: #eef4fb;
    }

    /* the little arrow */
    .side-bar2 .sb-body .mainmenu > li > a i,
    .side-bar2 .sb-body .mainmenu > li > a svg {
        flex: none;
        margin-left: 10px;
        font-size: 12px;
    }

    /* ---------- Footer: compact, always visible ---------- */
    .side-bar2 .sb-footer {
        flex: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px solid #e3e9f0;
    }

    .side-bar2 .sb-helpline {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        color: #fff;
        text-decoration: none;
        background: #1C2539;
        border-radius: 12px;
        transition: background .2s ease;
    }

    .side-bar2 .sb-helpline:hover {
        color: #fff;
        background: #243049;
    }

    .side-bar2 .sb-helpline-icon {
        flex: none;
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        color: #fff;
        background: #ff5f15;
        border-radius: 10px;
    }

    .side-bar2 .sb-helpline-text {
        display: flex;
        flex-direction: column;
        line-height: 1.15;
    }

    .side-bar2 .sb-helpline-label {
        font-size: 12px;
        color: rgba(255, 255, 255, .75);
    }

    .side-bar2 .sb-helpline-number {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .side-bar2 .sb-footer .sb-login {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 100% !important;
        margin: 0;
        padding: 12px 16px;
        text-align: center;
    }

    .side-bar2 .sb-contact {
        display: flex;
        flex-direction: column;
        gap: 2px;
        margin: 0;
        padding: 0;
        list-style: none;
        font-size: 13px;
        line-height: 1.4;
        text-align: center;
        color: #6b7a8d;
    }

    /* Short screens: tighten everything a bit more */
    @media (max-height: 700px) {
        .side-bar2 .sb-shell { padding: 14px 18px 12px; }
        .side-bar2 .sb-body .mainmenu > li > a { padding: 9px 12px !important; font-size: 15px; }
        .side-bar2 .sb-contact { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .side-bar2 .sb-body .mainmenu > li > a,
        .side-bar2 .sb-helpline,
        .side-bar2 .close-icon-menu {
            transition: none;
        }
    }
</style>
