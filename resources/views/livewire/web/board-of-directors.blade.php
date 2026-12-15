<div>
    <x-breadcrumb-with-image title="Board of Directors" :bg="$bg"/>

    <div class="bread-crumb-large-area tmp-section-gapBottom pt--80 pt_md--40 pt_sm--40">
        <div class="container">
            <div class="row">
                <!-- Team Area Start -->
                <section class="tmp-team-area tmp-section-gap">
                    <div class="container-3">
                        <div class="section-inner">
                            <div class="row g-5">
                                @foreach($directors as $director)
                                    <!-- Director Card -->
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                        <div class="card director-card h-100">
                                            <!-- Photo Area -->
                                            <div class="director-img-wrapper">
                                                <div class="director-img-box">
                                                    <!-- Replace src with your clean portrait image -->
                                                    <a href="{{ route('director-profile', $director->id) }}">
                                                        <img src="{{ $director->getFirstMediaUrl('bod') }}"
                                                             alt="{{ $director->name }}" title="{{ $director->name }}">
                                                    </a>

                                                    <!-- Magnifying Glass Linked to Profile Modal -->
                                                    <a href="{{ route('director-profile', $director->id) }}"
                                                       class="view-profile-btn"
                                                       aria-label="View Executive Profile"
                                                       title="View Profile">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                             viewBox="0 0 24 24" fill="none" stroke="#ffffff"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="lucide lucide-search preview-icon">
                                                            <path d="m21 21-4.34-4.34"/>
                                                            <circle cx="11" cy="11" r="8"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>

                                            <!-- Card Body -->
                                            <div
                                                class="card-body px-4 pt-3 pb-4 d-flex flex-column justify-content-between">
                                                <div class="border-bottom">
                                                    <span class="role-badge fs-5">{{ $director->type }}</span>
                                                    <h3 class="fs-3 m-0 p-0">{{ $director->name }}</h3>
                                                </div>
                                                <div>
                                                    <a href="{{ route('director-profile', $director->id) }}"
                                                       class="profile-link">
                                                        View Profile <x-forward/>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Team Area End -->
            </div>
        </div>
    </div>
</div>
