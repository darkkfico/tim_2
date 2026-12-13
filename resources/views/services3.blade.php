<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service III — Unoccupied Property Management | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service III CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv3.css') }}">
</head>
<body class="rem-sv3-body">

    @php
        $includesList = $includes ?? [
            'Regular property inspections',
            'Damage reporting and emergency support',
            'Cleaning coordination before and after visits',
            'Maintenance coordination',
            'Utility checks',
            'Transportation assistance when you arrive',
            'Owner updates after every inspection',
        ];

        $benefitsList = $benefits ?? [
            [
                'label' => 'BENEFIT',
                'title' => 'Peace of mind',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
            [
                'label' => 'BENEFIT',
                'title' => 'One point of contact',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
            [
                'label' => 'BENEFIT',
                'title' => 'Clear reporting',
                'copy'  => '[Placeholder — confirm benefit copy with REM]',
            ],
        ];

        $stepsList = $steps ?? [
            [
                'title' => 'Request the service',
                'copy'  => '[Placeholder step description]',
            ],
            [
                'title' => 'Consultation and scope',
                'copy'  => '[Placeholder step description]',
            ],
            [
                'title' => 'Delivery and updates',
                'copy'  => '[Placeholder step description]',
            ],
        ];
    @endphp

    {{-- =====================================================================
         1. HEADER + HERO SECTION (service 3.jpg)
    ====================================================================== --}}
    <section class="rem-sv3-hero">
        <div class="rem-sv3-hero-overlay"></div>

        <header class="rem-sv3-navbar">
            <div class="rem-sv3-container rem-sv3-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv3-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv3-logo-main">REM</span>
                    <span class="rem-sv3-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv3-nav-links" id="remSv3NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv3-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv3-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv3-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv3-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv3-nav-link">Contact</a>
                </nav>

                <div class="rem-sv3-nav-actions">
                    <div class="rem-sv3-lang" id="remSv3Lang">
                        <button type="button" class="rem-sv3-lang-btn" id="remSv3LangBtn" aria-expanded="false">
                            <span id="remSv3CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv3-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv3-lang-menu" id="remSv3LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv3-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv3-mobile-toggle" id="remSv3MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv3-container rem-sv3-hero-content">
            <p class="rem-sv3-eyebrow rem-sv3-eyebrow--light">SERVICE III</p>
            <h1 class="rem-sv3-hero-title">Unoccupied Property Management</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / VILLA PHOTO / CTA (service 3.jpg)
    ====================================================================== --}}
    <section class="rem-sv3-overview">
        <div class="rem-sv3-container rem-sv3-overview-grid">
            {{-- Left Column: Description & Villa Image --}}
            <div class="rem-sv3-overview-left">
                <p class="rem-sv3-eyebrow">THE SERVICE</p>
                <p class="rem-sv3-service-lead">
                    Even when you are away, REM is there. We care for your property while it is unoccupied, giving owners abroad complete confidence and peace of mind.
                </p>

                <div class="rem-sv3-villa-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=85"
                        alt="Modern white residence managed while unoccupied"
                        class="rem-sv3-villa-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv3-overview-right">
                <p class="rem-sv3-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv3-includes-list">
                    @foreach ($includesList as $item)
                        <li class="rem-sv3-includes-item">
                            <span class="rem-sv3-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv3-book-wrap">
                    <button
                        type="button"
                        class="rem-sv3-btn-charcoal"
                        id="remSv3BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (service3 - 2.png)
    ====================================================================== --}}
    <section class="rem-sv3-benefits">
        <div class="rem-sv3-container rem-sv3-three-grid">
            @foreach ($benefitsList as $benefit)
                <article class="rem-sv3-benefit-item" data-reveal>
                    <p class="rem-sv3-eyebrow rem-sv3-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv3-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv3-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv3-steps">
        <div class="rem-sv3-container rem-sv3-three-grid">
            @foreach ($stepsList as $step)
                <article class="rem-sv3-step-item" data-reveal>
                    <h2 class="rem-sv3-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv3-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m" (service3 - 3.png)
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv3-request">
        <div class="rem-sv3-watermark" aria-hidden="true">m</div>

        <div class="rem-sv3-container rem-sv3-request-grid">
            {{-- Left Heading --}}
            <div class="rem-sv3-request-left">
                <p class="rem-sv3-eyebrow rem-sv3-eyebrow--muted">REQUEST A SERVICE</p>
                <h2 class="rem-sv3-request-title">Request Unoccupied Property Management.</h2>
            </div>

            {{-- Right Form --}}
            <div class="rem-sv3-request-right">
                @if (session('service_request_success'))
                    <div class="rem-sv3-alert rem-sv3-alert--success">
                        {{ session('service_request_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-sv3-alert rem-sv3-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('services.request.store') ?? url('/services/unoccupied-property-management/request') }}"
                    method="POST"
                    id="remSv3RequestForm"
                    class="rem-sv3-form"
                >
                    @csrf

                    <div class="rem-sv3-field">
                        <label for="sv3_full_name" class="rem-sv3-sr-only">Full Name</label>
                        <input
                            id="sv3_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-sv3-input"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_email" class="rem-sv3-sr-only">Email</label>
                        <input
                            id="sv3_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email"
                            class="rem-sv3-input"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_phone" class="rem-sv3-sr-only">Phone Number</label>
                        <input
                            id="sv3_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-sv3-input"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_selected_service" class="rem-sv3-sr-only">Selected Service</label>
                        <input
                            id="sv3_selected_service"
                            name="selected_service"
                            type="text"
                            readonly
                            value="{{ old('selected_service', 'Selected Service: Unoccupied Property Management  (preselected)') }}"
                            class="rem-sv3-input rem-sv3-input--preselected"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_property_info" class="rem-sv3-sr-only">Property Information</label>
                        <input
                            id="sv3_property_info"
                            name="property_info"
                            type="text"
                            value="{{ old('property_info') }}"
                            placeholder="Property Information (if relevant)"
                            class="rem-sv3-input"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_additional_req" class="rem-sv3-sr-only">Additional Requirements</label>
                        <input
                            id="sv3_additional_req"
                            name="additional_requirements"
                            type="text"
                            value="{{ old('additional_requirements') }}"
                            placeholder="Additional Requirements"
                            class="rem-sv3-input"
                        >
                    </div>

                    <div class="rem-sv3-field">
                        <label for="sv3_message" class="rem-sv3-sr-only">Message</label>
                        <textarea
                            id="sv3_message"
                            name="message"
                            rows="2"
                            placeholder="Message"
                            class="rem-sv3-input rem-sv3-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-sv3-submit-wrap">
                        <button type="submit" class="rem-sv3-btn-submit">
                            SUBMIT REQUEST
                        </button>
                    </div>

                    <p class="rem-sv3-feedback" id="remSv3FormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (service3 - 3.png)
    ====================================================================== --}}
    <footer class="rem-sv3-footer">
        <div class="rem-sv3-container">
            <div class="rem-sv3-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-sv3-logo">
                        <span class="rem-sv3-logo-main">REM</span>
                        <span class="rem-sv3-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-sv3-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-sv3-footer-heading">EXPLORE</h3>
                    <ul class="rem-sv3-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv3-footer-heading">SERVICES</h3>
                    <ul class="rem-sv3-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services#short-term-rental') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services#selling-plots') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services#cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv3-footer-heading">CONTACT</h3>
                    <ul class="rem-sv3-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-sv3-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Service III JavaScript --}}
    <script src="{{ asset('js/sv3.js') }}"></script>
</body>
</html>