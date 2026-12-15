@if ($news->isNotEmpty())
<div @class(['up-coming-events-grid', 'tmp-working-process-area', 'tmp-section-gap', 'nws', 'nws--single' => $news->count() === 1])>
    <div class="container-3">
        <div class="section-title-area-3">
            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">SSGC News</p>
            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                Latest News</h2>
        </div>

        <div class="row g-5 mt--10">
            <div class="col-lg-12">
                <div class="events-grid-swiper-wrapper swiper-default-btn-style">
                    <div class="swiper mySwiper-events-grid">
                        <div class="swiper-wrapper">
                            @foreach ($news as $new)
                                @php
                                    $url = route('media.show', [$new->category->slug, $new->slug]);
                                    $cover = $new->getFirstMediaUrl('cover') ?: asset('assets/images/blog/33.webp');
                                @endphp

                                <div class="swiper-slide">
                                    <!-- single events area start -->
                                    <div class="single-events-area-grid">
                                        <a href="{{ $url }}" class="thumbnail">
                                            <img src="{{ $cover }}" alt="{{ $new->title }}" loading="lazy">
                                        </a>
                                        <div class="inner-content">
                                            <div class="top-area mb--15">
                                                <div class="single">
                                                    <i class="fa-solid fa-newspaper"></i>
                                                    <p>{{ $new->category->name }}</p>
                                                </div>
                                                @if ($new->published_at)
                                                    <div class="single">
                                                        <i class="fa-solid fa-calendar-days"></i>
                                                        <p>{{ \Carbon\Carbon::parse($new->published_at)->format('j F Y') }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                            <a href="{{ $url }}">
                                                <h3 class="title">{{ $new->title }}</h3>
                                            </a>
                                        </div>
                                    </div>
                                    <!-- single events area end -->
                                </div>
                            @endforeach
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
</div>
@endif
