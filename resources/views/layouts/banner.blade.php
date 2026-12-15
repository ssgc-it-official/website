@if ($slides->isNotEmpty())
<div class="swiper mySwiper-slider-classic tmp-banner-slider-area banner-five pagination-controler"
    aria-roledescription="carousel" aria-label="Featured announcements">

    <div class="swiper thumbBannerSlide">
        <div class="swiper-wrapper">
            @foreach ($slides as $slide)
            @php $u = $slide->bgUrls(); @endphp
            <div class="swiper-slide">
                <div class="banner-five-main-wrapper banner-style-default bg-style hero-bg"
                    style="--bg: url('{{ $u['desktop'] }}'); --bg-md: url('{{ $u['tablet'] }}'); --bg-sm: url('{{ $u['mobile'] }}');">
                    <div class="container-3">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <div class="banner-three-wrapper pt--200">

                                    @if ($slide->tagline)
                                    <span class="b_one-pre cw">{{ $slide->tagline }}</span>
                                    @endif

                                    {{-- Only one h1 per page --}}
                                    @if ($loop->first)
                                    <h1 class="title-banner cw">{{ $slide->title_line1 }}@if ($slide->title_line2)
                                        <br>{{
                                        $slide->title_line2 }}
                                        @endif
                                    </h1>
                                    @else
                                    <h2 class="title-banner cw">{{ $slide->title_line1 }}@if ($slide->title_line2)
                                        <br>{{
                                        $slide->title_line2 }}
                                        @endif
                                    </h2>
                                    @endif

                                    @if ($slide->text)
                                    <p class="desc cw">{{ $slide->text }}</p>
                                    @endif

                                    @if ($buttons = $slide->buttons())
                                    <div class="button-area-banner">
                                        @foreach ($buttons as $btn)
                                        <a href="{{ $btn['url'] }}"
                                            class="tmp-btn {{ $btn['style'] }} hover-icon-reverse">
                                            <span class="icon-reverse-wrapper">
                                                <span class="btn-text">{{ $btn['label'] }}</span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            </span>
                                        </a>
                                        @endforeach
                                    </div>
                                    @endif

                                    @if ($slide->show_helpline)
                                    <div class="banner-helpline mt--30">
                                        <p class="cw"><i class="fa-solid fa-phone"></i> 24/7 helpline:
                                            <strong>1199</strong>
                                        </p>
                                    </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="warm"></div> --}}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @if (!empty($features))
    <div class="pagination-area2">
        <div class="container position-relative">
            <div class="banner-blog-thumbs">
                <div class="swiper SlideThumb">
                    <div class="swiper-wrapper">
                        @foreach ($features as $feature)
                        <div class="swiper-slide">
                            <div class="banner-single-thumb px-4">
                                @if (trim($feature['title']) === 'Register for e-bill')
                                <a href="https://viewbill.ssgc.com.pk/web/?page_id=171" target="_blank" rel="noopener"
                                    class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 5;"
                                    aria-label="Register for e-bill (opens in a new tab)"></a>
                                @endif
                                <div class="icon">
                                    <img src="{{ asset($feature['icon']) }}" alt="">
                                </div>

                                <div class="content">
                                    <h2 class="title fs-4 border-bottom">{{ $feature['title'] }}</h2>
                                    <p class="fs-5">{{ $feature['text'] }}</p>

                                    @if($feature['title'] == 'Customer Connect App')
                                    <div class="store-badges py-2">
                                        <a href="https://apps.apple.com/us/app/ssgc-customer-connect/id1410772430"
                                            target="_blank" rel="noopener" aria-label="Download on the App Store">
                                            <img src="{{ asset('assets/images/icons/apple.svg') }}" alt="App Store">
                                        </a>
                                        <a href="https://play.google.com/store/search?q=ssgc+customer+connect+app&c=apps"
                                            target="_blank" rel="noopener" aria-label="Get it on Google Play">
                                            <img src="{{ asset('assets/images/icons/google.svg') }}" alt="Google Play">
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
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
@endif
<style>
    .banner-single-thumb .store-badges {
        display: flex;
        justify-content: left;
        /* use flex-start to align left instead */
        align-items: center;
        gap: 10px;
        margin-top: -32px;
    }

    .banner-single-thumb .store-badges img {
        display: block;
        width: auto;
        height: 24px;
        max-width: none;
    }

    .banner-single-thumb:hover {
        border: 2px solid #fd7e14 !important;
        box-shadow: 0 1rem 3rem rgba(253, 126, 20, 0.85) !important;
    }
</style>
