{{-- <div class="tmp-service-area tmp-working-process-area tmp-section-gap">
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

        <div class="section-inner">
            <div class="row g-5">
                @foreach ($events as $event)
                @php
                $url = route('media.show', [$event->category->slug, $event->slug]);
                $cover = $event->getFirstMediaUrl('cover') ?: asset('assets/images/blog/33.webp');
                @endphp
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="blog-card-style-two inner news-card h-100">
                        <div class="image-area news-card__image">
                            <a href="{{ $url }}">
                                <img src="{{ $cover }}" alt="{{ $event->title }}" loading="lazy">
                            </a>
                        </div>

                        <div class="blog-content-area-2 news-card__body">
                            <div class="text">
                                <ul class="blog-meta">
                                    <li>
                                        <p>{{ \Carbon\Carbon::parse($event->publish_at)->format('j F Y') }}</p>
                                    </li>
                                </ul>
                                <h2 class="blog-title news-card__title">
                                    <a href="{{ $url }}">{{ $event->title }}</a>
                                </h2>
                                <p>{{ substr($event->excerpt, 100) }}...</p>
                            </div>

                            <div class="button-area mt-auto pt-4">
                                <div class="tmp-button-overlay-with-text btn-sm p-0">
                                    <a href="{{ $url }}" class="tmp-icon-overlay-link-btn with-text-btn primary-btn"
                                        aria-label="Read more: {{ $event->title }}">
                                        <span class="tmp-btn-overlay">
                                            <i class="tmp-icon fa-solid fa-arrow-right"></i>
                                            <i class="tmp-icon-bottom fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                    <a class="text-btn" href="{{ $url }}">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div> --}}

@if ($events->isNotEmpty())
<div @class(['up-coming-events-grid', 'tmp-working-process-area' , 'tmp-service-area','tmp-section-gap' , 'nws' , 'nws--single'=>
    $events->count() === 1])>
    <div class="container-3">
        <div class="section-title-area-3">
            <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">SSGC Events</p>
            <h2 class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800" data-sal-delay="300">
                Latest Events</h2>
        </div>

        <div class="row g-5 mt--10">
            <div class="col-lg-12">
                <div class="events-grid-swiper-wrapper swiper-default-btn-style">
                    <div class="swiper mySwiper-events-grid">
                        <div class="swiper-wrapper">
                            @foreach ($events as $event)
                            @php
                            $url = route('media.show', [$event->category->slug, $event->slug]);
                            $cover = $event->getFirstMediaUrl('cover') ?: asset('assets/images/blog/33.webp');
                            @endphp

                            <div class="swiper-slide">
                                <!-- single events area start -->
                                <div class="single-events-area-grid">
                                    <a href="{{ $url }}" class="thumbnail">
                                        <img src="{{ $cover }}" alt="{{ $event->title }}" loading="lazy">
                                    </a>
                                    <div class="inner-content">
                                        <div class="top-area mb--15">
                                            <div class="single">
                                                <i class="fa-solid fa-newspaper"></i>
                                                <p>{{ $event->category->name }}</p>
                                            </div>
                                            @if ($event->published_at)
                                            <div class="single">
                                                <i class="fa-solid fa-calendar-days"></i>
                                                <p>{{ \Carbon\Carbon::parse($event->published_at)->format('j F Y') }}
                                                </p>
                                            </div>
                                            @endif
                                        </div>
                                        <a href="{{ $url }}">
                                            <h3 class="title">{{ $event->title }}</h3>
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
