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
                                    <h1 class="title-banner cw">{{ $slide->title_line1 }}@if ($slide->title_line2)<br>{{
                                        $slide->title_line2 }}@endif</h1>
                                    @else
                                    <h2 class="title-banner cw">{{ $slide->title_line1 }}@if ($slide->title_line2)<br>{{
                                        $slide->title_line2 }}@endif</h2>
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
                    <div class="warm"></div>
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
                            <div class="banner-single-thumb">
                                <div class="icon"><img src="{{ asset($feature['icon']) }}" alt=""></div>
                                <div class="content">
                                    <h2 class="title">{{ $feature['title'] }}</h2>
                                    <p>{{ $feature['text'] }}</p>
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
