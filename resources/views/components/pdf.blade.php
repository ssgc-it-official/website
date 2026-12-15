@props([
'href' => '',
'title' => '',
'heading'=>'',
'date'=>''
])

<div {{ $attributes->merge(['class' => 'bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40']) }}>
    <div class="container">
        <section class="tmp-top-contact-area mb-5">
            <div class="container text-center">
                <div class="row">
                    <div class="col-2">&nbsp;</div>
                    <div class="col-8 d-flex flex-column bg-primary py-5 shadow-lg text-white px-5 lh-lg rounded-5">
                        <div class="text-center py-2">
                            <h5 class="text-white">{{ $title }} PDF</h5>
                        </div>
                        <div class="pdf-circle">
                            <a href="{{ $href }}" download class="pdf-download">
                                <span class="pdf-icon-wrapper shadow">
                                    <img src="{{ asset('assets/images/pdf.svg') }}"
                                         alt="Download {{ $title }}"
                                         title="Download {{ $title }}">
                                </span>
                            </a>
                        </div>
                        <div class="pt-5">Updated: {{$date}}</div>
                    </div>
                    <div class="col-2">&nbsp;</div>
                </div>
            </div>
        </section>
    </div>
    <style>
        .pdf-icon-wrapper {
            width: 100px;
            height: 100px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            border-radius: 50%;
            padding: 20px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        /* Hover effect */
        .pdf-download:hover .pdf-icon-wrapper {
            background-color: #ffff00;
            transform: scale(1.08);
        }

        .pdf-download {
            display: inline-block;
            text-decoration: none;
        }
    </style>
</div>
