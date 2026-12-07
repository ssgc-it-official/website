@php
    // 'file' is relative to public/assets/images/landing_page/
    $partners = [
        ['name' => 'Easypaisa',          'file' => 'easypaisa.png'],
        ['name' => 'Bank Alfalah',       'file' => 'bankalfalah.png'],
        ['name' => 'JazzCash',           'file' => 'jazz-cash.png'],
        ['name' => 'Askari Bank',        'file' => 'askaribank.png'],
        ['name' => 'Bank AL Habib',      'file' => 'bankalhabib.png'],
        ['name' => 'Bank Islami',        'file' => 'bankislami.png'],
        ['name' => 'Faysal Bank',        'file' => 'faysalbank.png'],
        ['name' => 'HBL',                'file' => 'hbl.png'],
        ['name' => 'Standard Chartered', 'file' => 'standardchartered.png'],
        ['name' => 'Timepey',            'file' => 'timepey.png'],
        ['name' => 'Al Baraka Bank',     'file' => 'albaraka.png'],
    ];
@endphp

<section class="tmp-working-process-area tmp-section-gap bg-white pp" aria-labelledby="pp-heading">
    <div class="section-title-area-3">
        <p class="sub-title cg" data-sal="slide-up" data-sal-duration="800" data-sal-delay="100">Our business partners</p>
        <h2 id="pp-heading" class="section-title tmp-title-split" data-sal="slide-up" data-sal-duration="800"
            data-sal-delay="300">Pay your gas bill your way</h2>
        <p class="pp-intro" data-sal="slide-up" data-sal-duration="800" data-sal-delay="400">
            Use any of these banks and mobile wallets to pay online.
        </p>
    </div>

    <div class="container-3 section-inner mt--60 mt_sm--40">
        {{-- Do NOT add the theme's .tmpWorkingSlider class here: main.js would start it with its own settings --}}
        <div class="swiper pp-slider" aria-label="Payment partners">
            <div class="swiper-wrapper">
                @foreach ($partners as $partner)
                    <div class="swiper-slide">
                        <div class="pp-logo">
                            <img src="{{ asset('assets/images/landing_page/' . $partner['file']) }}"
                                alt="{{ $partner['name'] }}" loading="lazy">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Move this block into your stylesheet when convenient --}}
<style>
    .pp .pp-intro {
        max-width: 60ch;
        margin: 12px auto 0;
        text-align: center;
        color: #5b6b7f;
    }

    /* Room around the cards so hover shadows aren't clipped by the slider */
    .pp-slider {
        padding: 8px 4px 20px;
    }

    .pp-slider .swiper-slide {
        height: auto;
    }

    .pp-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 120px;
        padding: 20px 28px;
        background: #fff;
        border: 1px solid #dfe6ee;
        border-radius: 14px;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .pp-logo:hover {
        border-color: #0b5cab;
        box-shadow: 0 6px 20px rgba(11, 92, 171, .12);
    }

    .pp-logo img {
        display: block;
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    @media (prefers-reduced-motion: reduce) {
        .pp-logo {
            transition: none;
        }
    }
</style>

@push('scripts')
    <script>
        // Runs after the deferred theme scripts.
        function initPartnersSlider() {
            var el = document.querySelector('.pp-slider');
            if (!el || el.swiper || typeof Swiper === 'undefined') return;

            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            new Swiper(el, {
                loop: true,
                speed: 600,
                spaceBetween: 20,
                slidesPerView: 2,
                autoplay: reduceMotion ? false : { delay: 2500, disableOnInteraction: false, pauseOnMouseEnter: true },
                breakpoints: {
                    576: { slidesPerView: 3 },
                    992: { slidesPerView: 4 },
                    1200: { slidesPerView: 5 },
                },
            });
        }

        document.addEventListener('DOMContentLoaded', initPartnersSlider);
        document.addEventListener('livewire:navigated', initPartnersSlider);
    </script>
@endpush
