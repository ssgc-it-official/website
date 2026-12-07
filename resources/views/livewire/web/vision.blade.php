<div>
    <!-- Breadcrumb Start -->
    <!-- tmp breadcrumba area start -->

    @php
    $bg = $banner?->getFirstMediaUrl('image', 'desktop')
    ?: $banner?->getFirstMediaUrl('image')
    ?: asset('assets/images/banner/default.webp');
    @endphp


    <div class="tmp-bread-crumb-area bg-breadcrumb" style="background-image: url('{{ $bg }}')">
        <div class="container-3">
            <div class="row">
                <div class="col-lg-12">
                    <!-- bread crumb inner wrapper -->
                    <div class="breadcrumb-inner ptb--100 ptb_sm--100 text-center">
                        <h1 class="title">{{ $title }}</h1>
                        <div class="meta">
                            <a href="{{ url('/') }}" class="prev"><i class="fa-solid fa-house"></i> Home</a>
                            <span><i class="fa-regular fa-chevron-right"></i></span>
                            <a href="#" class="next">{{ $title }}</a>
                        </div>
                    </div>
                    <!-- bread crumb inner wrapper end -->
                </div>
            </div>
        </div>
    </div>
    <!-- tmp breadcrumba area end -->
    <!-- Breadcrumb End -->

    <section class="tmp-top-contact-area my-5 pt-5">
        <div class="container text-center pt-5">
            <div class="row pt-5">
                <section class="purpose-section my-md-4">
                    <div class="container">

                        <!-- Section Header -->
                        <div class="row justify-content-center text-center mb-5">
                            <div class="col-lg-8 col-xl-7">
                                <h3 class="fw-bold mb-3">
                                    Driving Sustainable Energy Forward
                                </h3>
                                <p class="text-secondary">
                                    Guided by integrity, operational excellence, and environmental stewardship to power
                                    communities across the nation.
                                </p>
                            </div>
                        </div>

                        <!-- Side-by-Side Vision & Mission Cards (Stacked on Mobile, 2 Columns on Desktop) -->
                        <div class="row g-4 g-lg-5 align-items-stretch mt-4">

                            <!-- Vision Card -->
                            <div class="col-12 col-lg-6">
                                <div
                                    class="purpose-card h-100 rounded-4 p-4 p-sm-5 d-flex flex-column justify-content-between">
                                    <div>
                                        <!-- Header Row: Icon Badge + Title -->
                                        <div class="d-flex align-items-center gap-3 mb-4">
                                            <div class="icon-badge flex-shrink-0">
                                                <x-eye />
                                            </div>
                                            <div class="pt-4">
                                                <span class="text-uppercase fw-semibold d-block"
                                                    style="color: var(--brand-orange-dark);">
                                                    Where We Are Going
                                                </span>
                                                <h4 class="text-start">Vision</h4>
                                            </div>
                                        </div>

                                        <!-- Exact Vision Statement -->
                                        <p class="mb-4 text-start fs-3 text-justify">
                                            To be a model utility providing quality service by maintaining a high level
                                            of ethical and professional standards and through optimum use of resources.
                                        </p>
                                    </div>

                                    <!-- Subtle Key Pillars Footer -->
                                    <div class="pt-3 border-top border-light-subtle d-flex flex-wrap gap-2">
                                        <span class="pillar-tag">
                                            <x-square />Quality Service
                                        </span>
                                        <span class="pillar-tag">
                                            <x-square />Ethical Standards
                                        </span>
                                        <span class="pillar-tag">
                                            <x-square />Resource Optimization
                                        </span>
                                    </div>

                                    <!-- Background Decorative Watermark -->
                                    <i class="bi bi-compass watermark-icon" aria-hidden="true"></i>
                                </div>
                            </div>

                            <!-- Mission Card -->
                            <div class="col-12 col-lg-6">
                                <div
                                    class="purpose-card h-100 rounded-4 p-4 p-sm-5 d-flex flex-column justify-content-between">
                                    <div>
                                        <!-- Header Row: Icon Badge + Title -->
                                        <div class="d-flex align-items-center gap-3 mb-4">
                                            <div class="icon-badge flex-shrink-0">
                                                <x-target />
                                            </div>
                                            <div class="pt-4">
                                                <span class="text-uppercase fw-semibold d-block"
                                                    style="color: var(--brand-orange-dark)">
                                                    How We Deliver
                                                </span>
                                                <h4 class="text-start">Mission</h4>
                                            </div>
                                        </div>

                                        <!-- Exact Mission Statement -->
                                        <p class="mb-4 text-start fs-3 text-justify">
                                            To meet the energy requirements of customers through reliable,
                                            environment-friendly and sustainable supply of natural gas, while conducting
                                            business professionally, efficiently, ethically and with responsibility to
                                            all our stakeholders, community, and the nation.
                                        </p>
                                    </div>

                                    <!-- Subtle Key Pillars Footer -->
                                    <div class="pt-3 border-top border-light-subtle d-flex flex-wrap gap-2">
                                        <span class="pillar-tag">
                                            <x-square />Reliable Supply
                                        </span>
                                        <span class="pillar-tag">
                                            <x-square />Eco-Friendly
                                        </span>
                                        <span class="pillar-tag">
                                            <x-square />Community Responsibility
                                        </span>
                                    </div>

                                    <!-- Background Decorative Watermark -->
                                    <i class="bi bi-globe-americas watermark-icon" aria-hidden="true"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>
                <style>
                    :root {
                        --brand-orange: #ff5714;
                        --brand-orange-dark: #ea580c;
                        --brand-orange-soft: rgba(255, 87, 20, 0.08);
                        --brand-orange-border: rgba(255, 87, 20, 0.22);
                        --text-dark: #0f172a;
                        --text-muted: #475569;
                    }

                    /* Section Wrapper with subtle warm radial ambient glow */
                    .purpose-section {
                        position: relative;
                        background: radial-gradient(circle at 50% 0%, rgba(255, 87, 20, 0.05) 0%, rgba(248, 250, 252, 1) 70%);
                        overflow: hidden;
                    }

                    /* Eyebrow Pill Badge */
                    .eyebrow-badge {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        padding: 0.45rem 1rem;
                        font-weight: 700;
                        letter-spacing: 0.1em;
                        text-transform: uppercase;
                        color: var(--brand-orange-dark);
                        background-color: var(--brand-orange-soft);
                        border: 1px solid var(--brand-orange-border);
                        border-radius: 50rem;
                    }

                    .eyebrow-dot {
                        width: 6px;
                        height: 6px;
                        border-radius: 50%;
                        background-color: var(--brand-orange);
                    }

                    /* Elevated Vision & Mission Card */
                    .purpose-card {
                        position: relative;
                        background: #ffffff;
                        border: 1px solid rgba(226, 232, 240, 0.9);
                        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.04), 0 4px 12px -2px rgba(15, 23, 42, 0.02);
                        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                            box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                            border-color 0.35s ease;
                        overflow: hidden;
                        z-index: 1;
                    }

                    /* Top Accent Bar */
                    .purpose-card::before {
                        content: "";
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 4px;
                        background: linear-gradient(90deg, var(--brand-orange) 0%, #fb923c 100%);
                        opacity: 0.85;
                        transition: opacity 0.3s ease, height 0.3s ease;
                    }

                    /* Subtle Hover Lift Animation */
                    .purpose-card:hover {
                        transform: translateY(-6px);
                        box-shadow: 0 22px 45px -10px rgba(255, 87, 20, 0.12), 0 8px 20px -6px rgba(15, 23, 42, 0.05);
                        border-color: var(--brand-orange-border);
                    }

                    .purpose-card:hover::before {
                        opacity: 1;
                        height: 5px;
                    }

                    /* Soft Gradient Icon Badge */
                    .icon-badge {
                        width: 58px;
                        height: 58px;
                        border-radius: 1rem;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 1.6rem;
                        color: #ffffff;
                        background: linear-gradient(135deg, var(--brand-orange) 0%, var(--brand-orange-dark) 100%);
                        box-shadow: 0 10px 20px -5px rgba(255, 87, 20, 0.4);
                        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
                    }

                    .purpose-card:hover .icon-badge {
                        transform: scale(1.06) rotate(-3deg);
                    }

                    /* Decorative Watermark Icon in Background */
                    .watermark-icon {
                        position: absolute;
                        bottom: -20px;
                        right: -15px;
                        font-size: 8.5rem;
                        line-height: 1;
                        color: var(--brand-orange);
                        opacity: 0.035;
                        pointer-events: none;
                        transition: transform 0.4s ease, opacity 0.4s ease;
                        z-index: -1;
                    }

                    .purpose-card:hover .watermark-icon {
                        transform: scale(1.08) translate(-5px, -5px);
                        opacity: 0.06;
                    }

                    /* Card Typography */
                    .purpose-card-title {
                        font-size: 1.5rem;
                        font-weight: 700;
                        color: var(--text-dark);
                        letter-spacing: -0.02em;
                    }

                    .purpose-card-text {
                        font-size: 1.0625rem;
                        line-height: 1.75;
                        color: var(--text-muted);
                        font-weight: 400;
                    }

                    /* Pillar Tags at Bottom of Cards */
                    .pillar-tag {
                        font-weight: 600;
                        color: var(--brand-orange-dark);
                        background-color: var(--brand-orange-soft);
                        padding: 0.35rem 0.75rem;
                        border-radius: 0.5rem;
                    }
                </style>
            </div>
        </div>
    </section>
</div>
