<div>
    <!-- Breadcrumb Start -->
    <!-- tmp breadcrumba area start -->
    <x-breadcrumb title="Director's Profile" watermark="Director's Profile"/>
    <!-- tmp breadcrumba area end -->
    <!-- Breadcrumb End -->

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                <!-- Director's Profile Start -->
                <section class="tmp-team-details-area tmp-section-gapBottom">
                    <div class="container-3">
                        <div class="section-inner">
                            <div class="row g-5 align-items-center mb-5">
                                <div class="col-lg-3">
                                    <div class="image-area">
                                        <img src="{{ $director->getFirstMediaUrl('bod') }}" alt="" style="height:300px;"
                                             class="border-orange"/>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="team-content-area">
                                        <h2 class="title border-b-orange pb-5">{{ $director->name }}</h2>
                                        <span class="role-badge fs-4">{{ $director->type }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="border-bottom text-justify my-5">
                                <div class="d-flex">
                                    <div style="background-color:var(--primary-500) !important" class="px-1">
                                        &nbsp;
                                    </div>
                                    <div>
                                        <h3 class="title ps-3 py-1 my-1">Profile</h3>
                                    </div>
                                </div>
                                <div class="mt-5">
                                {!! $director->profile !!}
                                </div>
                            </div>
                        </div>

                        <div class="single-component mt-5">
                            <a href="{{ url()->previous() }}" class="tmp-btn btn-primary button-flip btn-sm">
                                <span data-text="Back">Back</span>
                            </a>
                            <div class="menu-area d-xl-none d-block" id="menu-btn">
                                <div class="icon radius-small">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16"
                                         fill="none">
                                        <rect width="18" height="2" fill="#0C0A0A"></rect>
                                        <rect y="7" width="18" height="2" fill="#0C0A0A"></rect>
                                        <rect y="14" width="18" height="2" fill="#0C0A0A"></rect>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>
                <!-- Director's Profile Ends -->
            </div>
        </div>
    </div>
</div>
