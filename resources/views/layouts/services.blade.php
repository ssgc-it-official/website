@php
// Replace each 'url' with route('...') or a real path.
$links = [
    ['title' => 'Pay or view bill', 'text' => 'Check your balance and pay online.', 'url' => 'https://viewbill.ssgc.com.pk',
     'icon' => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z" /><path d="M16 8H8" /><path d="M16 12H8" /><path d="M13 16H8" />'],
    ['title' => 'Register for e-bill', 'text' => 'Get your bill by email every month.', 'url' => 'https://viewbill.ssgc.com.pk/web/?page_id=171',
     'icon' => '<rect width="20" height="16" x="2" y="4" rx="2" /><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />'],
    ['title' => 'Update your CNIC', 'text' => 'Keep your account details current.', 'url' => 'https://viewbill.ssgc.com.pk/web/?page_id=188',
     'icon' => '<rect width="20" height="14" x="2" y="5" rx="2" /><circle cx="8" cy="11" r="2" /><path d="M5 16c.5-1.5 1.7-2 3-2s2.5.5 3 2" /><path d="M14 10h5" /><path d="M14 14h3" />'],
    ['title' => 'New RLNG Domestic Connection Forms', 'text' => 'Download the application forms', 'url' => 'document/new-rlng-domestic-gas-connection-form',
     'icon' => '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5Z" />'],
    ['title' => 'RLNG Supply Contract (Urdu)', 'text' => 'Download the Contract for the Supply of RLNG', 'url' => '#',
     'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" /><path d="M14 2v6h6" /><path d="M8 13h8" /><path d="M8 17h5" />'],
    ['title' => 'Defaulters’ list', 'text' => 'See accounts with overdue payments.', 'url' => 'defaulters-list',
     'icon' => '<path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7" /><path d="M7 8h5" /><path d="M7 12h4" /><path d="M7 16h3" /><circle cx="18" cy="6" r="3" /><path d="M18 5v1.5" /><path d="M18 7.6v.01" />'],
    ['title' => 'Careers', 'text' => 'Explore jobs and apply with us.', 'url' => 'https://www.ssgc.com.pk/careers',
     'icon' => '<rect width="20" height="14" x="2" y="7" rx="2" /><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />'],
];
@endphp
{{-- tmp-working-process-area tmp-section-gap --}}
<section class="tmp-working-process-area tmp-section-gap service_section">
    <div class="container-3">
        <div class="section-inner-1">
            <div class="row g-3 justify-content-center">
                @foreach ($links as $i => $link)
                <div class="col-xl-3 col-lg-4 col-md-6 col-6" data-sal="slide-up" data-sal-duration="700"
                     data-sal-delay="{{ ($i % 4) * 120 + 100 }}">
                    <a href="{{ $link['url'] }}" class="get-in-touch-wrapper gt-card"
                       aria-label="{{ $link['title'] }}">
                        <div class="icons">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                                 stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                {!! $link['icon'] !!}
                            </svg>
                        </div>
                        <h3 class="title">{{ $link['title'] }}</h3>
                        <p>{{ $link['text'] }}</p>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@push('css')
<style>
   /* space above the section */
.gt-section {
    margin-top: 60px;
}

/* compact card */
.gt-card {
    height: 100%;
    display: flex !important;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 14px 12px !important;
    border-radius: 10px;
    background: #fff;
    border-bottom: 2px solid transparent;
    box-shadow: 0 4px 14px rgba(0, 0, 0, .05);
    text-decoration: none;
    transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
}
.gt-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 22px rgba(255, 112, 41, .16);
    border-color: #ff7029;
}

.gt-card .icons {
    width: 38px;
    height: 38px;
    margin: 0 0 8px !important;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: rgba(255, 112, 41, .1);
    color: #ff7029;
    transition: background .3s ease, color .3s ease;
}
.gt-card:hover .icons {
    background: #ff7029;
    color: #fff;
}

.gt-card .title {
    min-height: 36px; /* keeps 1-line and 2-line titles aligned */
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 0 2px !important;
    font-size: 14.5px !important;
    line-height: 1.25;
    color: #1c2028;
}
.gt-card p {
    margin: 0 !important;
    font-size: 12.5px;
    line-height: 1.45;
    color: #6b7280;
}

@media (max-width: 767px) {
    .gt-section { margin-top: 40px; }
}

@media (prefers-reduced-motion: reduce) {
    .gt-card, .gt-card .icons { transition: none; }
    .gt-card:hover { transform: none; }
}
</style>
@endpush
