@props([
    'name' => '',
    'designation' => '',
    'department' => '',
    'location' => '',
    'image' => '',
])

<div class="col-md-4 sal-animate text-center py-4" data-sal="slide-up" data-sal-duration="2000" data-sal-delay="100">
    <div class="team-wrapper5 two shadow d-flex mx-2 py-0 mb-5">
        <div class="border-orange">
            <img src="{{ asset($image) }}" alt="{{ $name }}" class="shadow border-2" style="height:175px;">
        </div>
        <div class="py-0">
            <svg width="16" height="175" id="Layer_1" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 13.7 215">
                <!-- Generator: Adobe Illustrator 29.7.1, SVG Export Plug-In . SVG Version: 2.1.1 Build 8)  -->
                <line x1="6.9" x2="6.9" y2="215" fill="none" stroke="#f45d01" stroke-width="1.5"/>
                <line x1="6.9" y1="68" x2="6.9" y2="112" fill="none" stroke="#f45d01" stroke-width="3.2"/>
                <circle cx="6.9" cy="68" r="6" fill="#f45d01"/>
                <circle cx="6.9" cy="112" r="2.6" fill="#222" stroke="#f45d01" stroke-width=".8"/>
            </svg>
        </div>
        <div class="content-area py-3 px-2">
            <div class="w-100">
                {{-- Name --}}
                <div class="d-flex border-bottom pb-1 bg-gray-100">
                    <div>
                        <h2 class="text-start title mb-0 ps-2 fs-3">
                            <x-user/>{{ $name }}
                        </h2>
                    </div>
                </div>

                {{-- Designation --}}
                <div class="d-flex pb-1">
                    <div>
                        <h2 class="text-start title mb-0 ps-2 fs-4">
                            <x-title/>{{ $designation }}
                        </h2>
                    </div>
                </div>

                {{-- Location --}}
                <div class="d-flex border-bottom pb-1">
                    <div>
                        <h2 class="text-start mb-0 ps-2 fs-4 fw-light">
                            <x-location/>{{ $location }}
                        </h2>
                    </div>
                </div>

                <div class="d-flex pt-1">
                    <div>
                        <h2 class="sub-title cg text-start mb-0 pt-2 ps-2 fs-4 border-bottom">
                            DEPARTMENT
                        </h2>
                    </div>
                </div>

                {{-- Location --}}
                <div class="d-flex">
                    <div>
                        <h2 class="text-start mb-0 ps-2 fs-4 fw-light">
                            {{ $department }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
