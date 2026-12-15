@php
    $videoMedia = $videos
        ->map(fn ($video) => $video->getFirstMedia('video') ?? $video->getFirstMedia('image'))
        ->filter(fn ($media) => $media && str_starts_with($media->mime_type, 'video/'));
@endphp

@if($videoMedia->isNotEmpty())
<section class="area-3 tmp-section-gap">
    <div class="container">
    <div class="section-title-area-3">
        <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">Discover More
        </p>
        <h2 id="pp-heading" class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
            data-sal-delay="300">Inside Our World</h2>
        <p class="pp-intro text-center" data-sal="slide-up" data-sal-duration="800" data-sal-delay="400">
            A closer look at our people, our network and our commitment to serving communities
        </p>
    </div>

        <div class="section-inner mt--40">
            <div class="swiper videoSlider">
                <div class="swiper-wrapper">
                    @foreach($videoMedia as $media)
                        <div class="swiper-slide">
                            <video class="site-video" autoplay muted loop playsinline controls preload="metadata">
                                <source src="{{ $media->getUrl() }}" type="{{ $media->mime_type }}">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>

<style>
    .videoSlider .site-video {
        display: block;
        width: 100%;
        max-width: 360px;
        aspect-ratio: 4 / 5;
        margin: 0 auto;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
    }

    .videoSlider .swiper-pagination {
        position: static;
        margin-top: 20px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.videoSlider', {
            slidesPerView: 1,
            spaceBetween: 24,
            rewind: true,
            watchOverflow: true,
            autoplay: { delay: 25000, pauseOnMouseEnter: true },
            pagination: { el: '.videoSlider .swiper-pagination', clickable: true },
            breakpoints: {
                768: { slidesPerView: {{ min($videoMedia->count(), 2) }} }
            }
        });
    });
</script>
@endif
