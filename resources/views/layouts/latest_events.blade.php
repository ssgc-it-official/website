<div class="tmp-working-process-area tmp-section-gap">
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
                            </div>

                            <div class="button-area mt-auto">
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
</div>
