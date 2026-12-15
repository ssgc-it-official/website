<section class="area-3 tmp-section-gap">
    <div class="container">
        <div class="section-title-area-3 text-center commitment-title">
            <p class="sub-title cg">Transparency. Accountability. Progress.</p>
            <h2 class="section-title">Our Commitment to Excellence</h2>
        </div>

        <div class="section-inner mt--40">
            <div class="swiper commitmentSlider">
                <div class="swiper-wrapper">
                    @php $focalCount = 0; @endphp

                    @foreach($commitments as $commitment)
                    @php
                    $image = $commitment->getFirstMediaUrl('image');
                    $slug = collect($commitment->getAttributes())
                    ->map(fn ($value) => strtolower(trim((string) $value)))
                    ->first(fn ($value) => in_array($value, ['eoi', 'pmdu']));

                    $isEoi = $slug === 'eoi';
                    $isFocal = ! $slug;

                    if ($isFocal) { $focalCount++; }

                    // 1st focal card = green, 2nd focal card = blue
                    $isBlueFocal = $isFocal && $focalCount === 2;
                    $isBlue = $isEoi || $isBlueFocal;
                    $tone = $isBlue ? 'is-blue' : 'is-green';
                    $title = $isFocal
                    ? ($isBlueFocal ? 'FP & PMDU' : 'INVESTOR QUERIES')
                    : strtoupper($slug);
                    @endphp

                    <div class="swiper-slide">
                        <div class="commitment-card {{ $tone }} {{ $isEoi ? 'is-eoi' : '' }}">
                            <div class="commitment-head">
                                <h3>{{ $title }}</h3>
                                <span class="commitment-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        @if($isBlue)
                                        <path
                                            d="M11 21H5V3h9l4 4v3M14 3v4h4M8 9h3M8 13h5M8 17h3M13 20l1-3 5-5 2 2-5 5z" />
                                        @else
                                        <circle cx="12" cy="11" r="3" />
                                        <circle cx="5" cy="13" r="2" />
                                        <circle cx="19" cy="13" r="2" />
                                        <path
                                            d="M7 21v-1a5 5 0 0 1 10 0v1M2 20a3 3 0 0 1 4-3M22 20a3 3 0 0 0-4-3M9 3a3 3 0 0 0 6 0" />
                                        @endif
                                    </svg>
                                </span>
                            </div>

                            <a href="{{ $image }}" target="_blank" rel="noopener" class="commitment-image">
                                <img src="{{ $image }}" alt="{{ $title }}" loading="lazy">
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>

<style>
    .commitmentSlider .swiper-slide {
        height: auto;
    }

    .commitmentSlider .swiper-pagination {
        position: static;
        margin-top: 20px;
    }

    .commitment-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 24px;
        background: #fff;
        border: 1px solid #e8eaed;
        border-radius: 12px;
        box-sizing: border-box;
        overflow: hidden;
    }

    .commitment-card.is-blue {
        --accent: #1565c0;
        --panel: #fff;
    }

    .commitment-card.is-green {
        --accent: #15803d;
        --panel: #fff;
    }

    /* Light blue background only for the EOI banner */
    .commitment-card.is-eoi {
        --panel: #46a3cd;
    }

    .commitment-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .commitment-card .commitment-head h3 {
        margin: 0;
        font-size: 28px;
        color: var(--accent) !important;
    }

    .commitment-card .commitment-head h3::after {
        content: "";
        display: block;
        width: 48px;
        height: 3px;
        margin-top: 8px;
        background: var(--accent) !important;
    }

    .commitment-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 62px;
        height: 62px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 3px 14px rgba(0, 0, 0, .1);
    }

    .commitment-card .commitment-icon {
        color: var(--accent) !important;
    }

    .commitment-card .commitment-icon svg {
        width: 32px;
        height: 32px;
        stroke: var(--accent) !important;
    }

    .commitment-image {
        display: block;
        position: relative;
        width: 100%;
        aspect-ratio: 5 / 2;
        background: var(--panel);
        border-radius: 8px;
        overflow: hidden;
    }

    .commitment-image img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.commitmentSlider', {
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 24,
            rewind: true,
            watchOverflow: true,
            autoplay: { delay: 4000, pauseOnMouseEnter: true, disableOnInteraction: false },
            pagination: { el: '.commitmentSlider .swiper-pagination', clickable: true },
            breakpoints: {
                768: { slidesPerView: 2, slidesPerGroup: 2 }
            }
        });
    });
</script>
