<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service VI — Selling Plots &amp; Properties | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service VI CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv6.css') }}">
</head>
<body class="rem-sv6-body">

    @php
        $includesList = $includes ?? [
            'Property presentation and photography',
            'Targeted listing and outreach',
            'Negotiation and closing support',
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
         1. HEADER + HERO SECTION (service 6.jpg)
    ====================================================================== --}}
    <section class="rem-sv6-hero">
        <div class="rem-sv6-hero-overlay"></div>

        <header class="rem-sv6-navbar">
            <div class="rem-sv6-container rem-sv6-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv6-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv6-logo-main">REM</span>
                    <span class="rem-sv6-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv6-nav-links" id="remSv6NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv6-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv6-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv6-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv6-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv6-nav-link">Contact</a>
                </nav>

                <div class="rem-sv6-nav-actions">
                    <div class="rem-sv6-lang" id="remSv6Lang">
                        <button type="button" class="rem-sv6-lang-btn" id="remSv6LangBtn" aria-expanded="false">
                            <span id="remSv6CurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-sv6-caret">&#9662;</span>
                        </button>
                        <ul class="rem-sv6-lang-menu" id="remSv6LangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#request-service-section" class="rem-sv6-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-sv6-mobile-toggle" id="remSv6MobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-sv6-container rem-sv6-hero-content">
            <p class="rem-sv6-eyebrow rem-sv6-eyebrow--light">SERVICE VI</p>
            <h1 class="rem-sv6-hero-title">Selling Plots &amp; Properties</h1>
        </div>
    </section>

    {{-- =====================================================================
         2. THE SERVICE / WHAT IT INCLUDES / HANDOVER PHOTO / CTA (service 6.jpg)
    ====================================================================== --}}
    <section class="rem-sv6-overview">
        <div class="rem-sv6-container rem-sv6-overview-grid">
            {{-- Left Column: Description & Handover Image --}}
            <div class="rem-sv6-overview-left">
                <p class="rem-sv6-eyebrow">THE SERVICE</p>
                <p class="rem-sv6-service-lead">
                    Photography, listing strategy, buyer screening, and negotiation support &mdash; presented with the care your asset deserves.
                </p>

                <div class="rem-sv6-handover-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=85"
                        alt="Handing over property keys during a real estate sale"
                        class="rem-sv6-handover-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: What It Includes & Book CTA --}}
            <div class="rem-sv6-overview-right">
                <p class="rem-sv6-eyebrow">WHAT IT INCLUDES</p>

                <ul class="rem-sv6-includes-list">
                    @foreach ($includesList as $item)
                        <li class="rem-sv6-includes-item">
                            <span class="rem-sv6-dash" aria-hidden="true">&mdash;</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="rem-sv6-book-wrap">
                    <button
                        type="button"
                        class="rem-sv6-btn-charcoal"
                        id="remSv6BookBtn"
                        data-scroll-to="#request-service-section"
                    >
                        BOOK THIS SERVICE
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. BENEFITS BAND (DARK) & HOW IT WORKS BAND (CREAM) (er 6 2.png)
    ====================================================================== --}}
    <section class="rem-sv6-benefits">
        <div class="rem-sv6-container rem-sv6-three-grid">
            @foreach ($benefitsList as $benefit)
                <article class="rem-sv6-benefit-item" data-reveal>
                    <p class="rem-sv6-eyebrow rem-sv6-eyebrow--gold">{{ $benefit['label'] }}</p>
                    <h2 class="rem-sv6-benefit-title">{{ $benefit['title'] }}</h2>
                    <p class="rem-sv6-benefit-copy">{{ $benefit['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="rem-sv6-steps">
        <div class="rem-sv6-container rem-sv6-three-grid">
            @foreach ($stepsList as $step)
                <article class="rem-sv6-step-item" data-reveal>
                    <h2 class="rem-sv6-step-title">{{ $step['title'] }}</h2>
                    <p class="rem-sv6-step-copy">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         4. REQUEST SERVICE FORM SECTION WITH WATERMARK "m"
    ====================================================================== --}}
    <section id="request-service-section" class="rem-sv6-request">
        <div class="rem-sv6-watermark" aria-hidden="true">m</div>

        <div class="rem-sv6-container rem-sv6-request-grid">
            {{-- Left Heading --}}
            <div class="rem-sv6-request-left">
                <p class="rem-sv6-eyebrow rem-sv6-eyebrow--muted">REQUEST A SERVICE</p>
                <h2 class="rem-sv6-request-title">Request Selling Plots &amp; Properties.</h2>
            </div>

            {{-- Right Form --}}
            <div class="rem-sv6-request-right">
                @if (session('service_request_success'))
                    <div class="rem-sv6-alert rem-sv6-alert--success">
                        {{ session('service_request_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-sv6-alert rem-sv6-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('services.request.store') ?? url('/services/selling-plots-and-properties/request') }}"
                    method="POST"
                    id="remSv6RequestForm"
                    class="rem-sv6-form"
                >
                    @csrf

                    <div class="rem-sv6-field">
                        <label for="sv6_full_name" class="rem-sv6-sr-only">Full Name</label>
                        <input
                            id="sv6_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-sv6-input"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_email" class="rem-sv6-sr-only">Email</label>
                        <input
                            id="sv6_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email"
                            class="rem-sv6-input"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_phone" class="rem-sv6-sr-only">Phone Number</label>
                        <input
                            id="sv6_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-sv6-input"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_selected_service" class="rem-sv6-sr-only">Selected Service</label>
                        <input
                            id="sv6_selected_service"
                            name="selected_service"
                            type="text"
                            readonly
                            value="{{ old('selected_service', 'Selected Service: Selling Plots & Properties  (preselected)') }}"
                            class="rem-sv6-input rem-sv6-input--preselected"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_property_info" class="rem-sv6-sr-only">Property Information</label>
                        <input
                            id="sv6_property_info"
                            name="property_info"
                            type="text"
                            value="{{ old('property_info') }}"
                            placeholder="Property Information (if relevant)"
                            class="rem-sv6-input"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_additional_req" class="rem-sv6-sr-only">Additional Requirements</label>
                        <input
                            id="sv6_additional_req"
                            name="additional_requirements"
                            type="text"
                            value="{{ old('additional_requirements') }}"
                            placeholder="Additional Requirements"
                            class="rem-sv6-input"
                        >
                    </div>

                    <div class="rem-sv6-field">
                        <label for="sv6_message" class="rem-sv6-sr-only">Message</label>
                        <textarea
                            id="sv6_message"
                            name="message"
                            rows="2"
                            placeholder="Message"
                            class="rem-sv6-input rem-sv6-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-sv6-submit-wrap">
                        <button type="submit" class="rem-sv6-btn-submit">
                            SUBMIT REQUEST
                        </button>
                    </div>

                    <p class="rem-sv6-feedback" id="remSv6FormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (norma;l_3.png)
    ====================================================================== --}}
    <footer class="rem-sv6-footer">
        <div class="rem-sv6-container">
            <div class="rem-sv6-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-sv6-logo">
                        <span class="rem-sv6-logo-main">REM</span>
                        <span class="rem-sv6-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-sv6-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-sv6-footer-heading">EXPLORE</h3>
                    <ul class="rem-sv6-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv6-footer-heading">SERVICES</h3>
                    <ul class="rem-sv6-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services#cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-sv6-footer-heading">CONTACT</h3>
                    <ul class="rem-sv6-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-sv6-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Service VI JavaScript --}}
    <script src="{{ asset('js/sv6.js') }}"></script>
</body>
</html>