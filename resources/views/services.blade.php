<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services — REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Services CSS --}}
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
</head>
<body class="rem-body">

    @php
        $servicesList = $services ?? [
            [
                'id'          => 'furnishing',
                'title'       => 'Furnishing / Renovating',
                'summary'     => 'Full furnishing or renovating, coordinated from design direction to delivery.',
                'image'       => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
                'details'     => 'We handle concept design, contractor supervision, custom furniture procurement, and final staging so your apartment or villa is ready for living or high-yield rental.',
                'deliverables'=> ['Interior layout & moodboards', 'Contractor & timeline oversight', 'Furniture sourcing & installation'],
            ],
            [
                'id'          => 'rendering',
                'title'       => '3D Rendering & Visualization',
                'summary'     => 'Photorealistic renders of the future interior before a single item is bought.',
                'image'       => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Visualize materials, lighting, and spatial flow with architectural-grade 3D renders—ideal for off-plan sales, investor pitches, or renovation planning.',
                'deliverables'=> ['3D floor plans & lighting studies', 'Material & finish previews', 'Marketing-ready visuals'],
            ],
            [
                'id'          => 'unoccupied-management',
                'title'       => 'Unoccupied Property Management',
                'summary'     => 'Inspections, cleaning and maintenance while you are away.',
                'image'       => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Designed for diaspora owners and second-home investors. We conduct scheduled walkthroughs, air out spaces, check utilities, and coordinate preventative repairs.',
                'deliverables'=> ['Bi-weekly photo & video reports', 'Utility & mail monitoring', 'Pre-arrival airing & preparation'],
            ],
            [
                'id'          => 'short-term-rental',
                'title'       => 'Short-Term Rental Management',
                'summary'     => 'You keep 70% of every booking.',
                'image'       => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Full-service hospitality management across Airbnb, Booking.com, and direct corporate channels—covering dynamic pricing, guest vetting, check-in, and turnover.',
                'deliverables'=> ['Listing creation & dynamic pricing', '24/7 guest communication & check-in', 'Transparent monthly owner payouts (70%)'],
            ],
            [
                'id'          => 'long-term-rental',
                'title'       => 'Long-Term Rent Management',
                'summary'     => 'Full rental management for a fixed €50/month.',
                'image'       => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Predictable, hands-off tenancy oversight for a flat €50 monthly fee—covering tenant screening, lease coordination, rent tracking, and maintenance dispatch.',
                'deliverables'=> ['Tenant background & reference checks', 'Contract & handover documentation', 'Ongoing tenant & repair coordination'],
            ],
            [
                'id'          => 'selling-plots',
                'title'       => 'Selling Plots & Properties',
                'summary'     => 'Photography, listing strategy, buyer screening and negotiation support.',
                'image'       => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=900&q=80',
                'details'     => 'End-to-end sales representation in Skopje and the region, pairing editorial photography with qualified local and international buyer outreach.',
                'deliverables'=> ['Architectural photography & valuation', 'Targeted investor & buyer outreach', 'Offer negotiation & closing support'],
            ],
            [
                'id'          => 'rent-a-car',
                'title'       => 'Rent a Car (coming soon)',
                'summary'     => 'A curated fleet for REM clients and guests.',
                'image'       => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Seamless airport pickup and private vehicle delivery directly to your REM residence. Register early interest with our concierge team.',
                'deliverables'=> ['Airport & residence drop-off', 'Executive sedans & SUVs', 'Priority access for REM guests & owners'],
            ],
            [
                'id'          => 'cleaning-services',
                'title'       => 'Cleaning Services',
                'summary'     => 'Regular, deep and turnover cleaning by vetted teams.',
                'image'       => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Hotel-standard housekeeping, post-renovation deep cleans, and rapid short-term rental turnovers using eco-safe products and vetted staff.',
                'deliverables'=> ['Scheduled residential housekeeping', 'Post-renovation & seasonal deep cleans', 'Linen refresh & hospitality staging'],
            ],
            [
                'id'          => 'other-services',
                'title'       => 'Other Services',
                'summary'     => 'Tailored work for owners, investors and diaspora clients.',
                'image'       => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=900&q=80',
                'details'     => 'Need utility transfers, legal/notary coordination, insurance setup, or custom property errands in Skopje? Tell us your scope and we will build a tailored plan.',
                'deliverables'=> ['Utility & tax administration support', 'Vendor & craftsman sourcing', 'Bespoke diaspora owner assistance'],
            ],
        ];
    @endphp

    {{-- =====================================================================
1. HEADER + HERO SECTION
    ====================================================================== --}}
    <section class="rem-hero">
        <div class="rem-hero-overlay"></div>

        {{-- Top Navigation Bar --}}
        <header class="rem-navbar">
            <div class="rem-container rem-nav-inner">
                <a href="{{ route('home') }}" class="rem-logo" aria-label="REM Real Estate Management">
                    <span class="rem-logo-main">REM</span>
                    <span class="rem-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-nav-links" id="remNavLinks">
                    <a href="{{ route('about') }}" class="rem-nav-link">About Us</a>
                    <a href="{{ route('properties') }}" class="rem-nav-link">Properties</a>
                    <a href="{{ route('services') }}" class="rem-nav-link is-active">Services</a>
                    <a href="{{ route('home') }}#contact" class="rem-nav-link">Pricing</a>
                    <a href="{{ route('home') }}#contact" class="rem-nav-link">Contact</a>
                    <a href="http://localhost:8081" target="_blank" rel="noopener" class="rem-nav-link">Investor Portal</a>
                </nav>

                <div class="rem-nav-actions">
                    {{-- Language Dropdown --}}
                    <div class="rem-lang-dropdown" id="remLangDropdown">
                        <button type="button" class="rem-lang-btn" id="remLangBtn" aria-expanded="false">
                            <span id="remCurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-caret">&#9662;</span>
                        </button>
                        <ul class="rem-lang-menu" id="remLangMenu">
                            <li><button type="button" data-lang="EN">EN — English</button></li>
                            <li><button type="button" data-lang="MK">MK — Македонски</button></li>
                            <li><button type="button" data-lang="SQ">SQ — Shqip</button></li>
                        </ul>
                    </div>

                    <button type="button" class="rem-btn-glass" data-open-inquiry="General Service Inquiry">
                        INQUIRE NOW
                    </button>

                    <button type="button" class="rem-mobile-toggle" id="remMobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Hero Content --}}
        <div class="rem-container rem-hero-content">
            <p class="rem-eyebrow rem-eyebrow--light">SERVICES</p>
            <h1 class="rem-hero-title">Property care, end to end.</h1>
            <p class="rem-hero-subtitle">
                From the first walk-through to long-term operation, REM handles every stage so your property runs the way it should.
            </p>
        </div>
    </section>

    {{-- =====================================================================
2. SERVICES 3x3 GRID
    ====================================================================== --}}
    <main class="rem-services-section">
        <div class="rem-container">
            <div class="rem-services-grid">
                @foreach ($servicesList as $service)
                    <article class="rem-service-card" id="{{ $service['id'] }}">
                        <div class="rem-service-img-wrap">
                            <img
                                src="{{ $service['image'] }}"
                                alt="{{ $service['title'] }}"
                                class="rem-service-img"
                                loading="lazy"
                            >
                        </div>

                        <h2 class="rem-service-title">{{ $service['title'] }}</h2>

                        <p class="rem-service-desc">{{ $service['summary'] }}</p>

                        <button
                            type="button"
                            class="rem-learn-more-btn"
                            data-service-modal
                            data-title="{{ $service['title'] }}"
                            data-summary="{{ $service['summary'] }}"
                            data-details="{{ $service['details'] }}"
                            data-image="{{ $service['image'] }}"
                            data-deliverables="{{ json_encode($service['deliverables']) }}"
                        >
                            <span>LEARN MORE</span>
                            <span class="rem-arrow">&rarr;</span>
                        </button>
                    </article>
                @endforeach
            </div>
        </div>
    </main>

    {{-- =====================================================================
3. PERSONAL GUIDANCE CTA BANNER
    ====================================================================== --}}
    <section class="rem-guidance-banner">
        <div class="rem-guidance-overlay"></div>

        <div class="rem-container rem-guidance-inner">
            {{-- Left Column --}}
            <div class="rem-guidance-left">
                <p class="rem-eyebrow rem-eyebrow--light rem-eyebrow--line">PERSONAL GUIDANCE</p>
                <h2 class="rem-guidance-title">Not sure which service fits?</h2>
                <p class="rem-guidance-text">
                    Share a few details about your property and plans. We’ll suggest the right mix of furnishing, rental, management, cleaning or sales support.
                </p>

                <ul class="rem-guidance-bullets">
                    <li>FURNISHING TO SALES</li>
                    <li>TAILORED SCOPES</li>
                    <li>CLEAR PRICING</li>
                </ul>
            </div>

            {{-- Right Frosted Card --}}
            <div class="rem-guidance-card">
                <p class="rem-guidance-card-label">ASK OUR TEAM</p>

                <button
                    type="button"
                    class="rem-btn-glass rem-btn-glass--full"
                    data-open-inquiry="Personal Guidance — Service Recommendation"
                >
                    INQUIRE NOW
                </button>

                <div class="rem-guidance-phone-wrap">
                    <span class="rem-guidance-phone-hint">Prefer to talk?</span>
                    <a href="tel:+38970886624" class="rem-guidance-phone">+389 70 886 624</a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
4. FOOTER
    ====================================================================== --}}
    <footer class="rem-footer">
        <div class="rem-container">
            <div class="rem-footer-grid">
                {{-- Brand --}}
                <div class="rem-footer-brand">
                    <a href="{{ route('home') }}" class="rem-logo">
                        <span class="rem-logo-main">REM</span>
                        <span class="rem-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                {{-- Explore --}}
                <div>
                    <h3 class="rem-footer-heading">EXPLORE</h3>
                    <ul class="rem-footer-list">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('properties') }}">Properties</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('home') }}#contact">Pricing</a></li>
                        <li><a href="{{ route('home') }}#contact">Contact</a></li>
                        <li><a href="http://localhost:8081" target="_blank" rel="noopener">Investor Portal</a></li>
                    </ul>
                </div>

                {{-- Services --}}
                <div>
                    <h3 class="rem-footer-heading">SERVICES</h3>
                    <ul class="rem-footer-list">
                        <li><a href="#furnishing">Furnishing / Renovating</a></li>
                        <li><a href="#rendering">3D Rendering</a></li>
                        <li><a href="#unoccupied-management">Property Management</a></li>
                        <li><a href="#short-term-rental">Rental Management</a></li>
                        <li><a href="#selling-plots">Selling Plots &amp; Properties</a></li>
                        <li><a href="#cleaning-services">Cleaning Services</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="rem-footer-heading">CONTACT</h3>
                    <ul class="rem-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- =====================================================================
5. INTERACTIVE MODALS (Service Details & Quick Inquiry)
    ====================================================================== --}}
    {{-- Service Details Modal --}}
    <div class="rem-modal" id="remServiceModal" aria-hidden="true" role="dialog">
        <div class="rem-modal-backdrop" data-close-modal></div>
        <div class="rem-modal-box">
            <button type="button" class="rem-modal-close" data-close-modal aria-label="Close modal">&times;</button>
            <div class="rem-modal-img-wrap">
                <img src="" alt="" id="modalServiceImg">
            </div>
            <div class="rem-modal-content">
                <p class="rem-eyebrow">SERVICE OVERVIEW</p>
                <h3 class="rem-modal-title" id="modalServiceTitle"></h3>
                <p class="rem-modal-details" id="modalServiceDetails"></p>
                <ul class="rem-modal-deliverables" id="modalServiceDeliverables"></ul>
                <button type="button" class="rem-btn-solid" id="modalInquireServiceBtn">
                    REQUEST THIS SERVICE
                </button>
            </div>
        </div>
    </div>

    {{-- Inquiry Modal --}}
    <div class="rem-modal" id="remInquiryModal" aria-hidden="true" role="dialog">
        <div class="rem-modal-backdrop" data-close-modal></div>
        <div class="rem-modal-box rem-modal-box--form">
            <button type="button" class="rem-modal-close" data-close-modal aria-label="Close modal">&times;</button>
            <div class="rem-modal-content">
                <p class="rem-eyebrow">INQUIRY</p>
                <h3 class="rem-modal-title">Tell us what you have in mind.</h3>

                <form action="{{ url('/inquiry') }}" method="POST" id="remInquiryForm" class="rem-form">
                    @csrf
                    <div class="rem-form-group">
                        <input type="text" name="full_name" required placeholder="Full Name" class="rem-input">
                    </div>
                    <div class="rem-form-group">
                        <input type="email" name="email" required placeholder="Email" class="rem-input">
                    </div>
                    <div class="rem-form-group">
                        <input type="tel" name="phone" placeholder="Phone Number" class="rem-input">
                    </div>
                    <div class="rem-form-group">
                        <input type="text" name="service_interest" id="inquiryServiceSubject" placeholder="Service of Interest" class="rem-input">
                    </div>
                    <div class="rem-form-group">
                        <textarea name="message" rows="3" placeholder="Tell us about your property location, size, or goals..." class="rem-input"></textarea>
                    </div>
                    <button type="submit" class="rem-btn-solid">SEND INQUIRY</button>
                    <p class="rem-form-feedback" id="remFormFeedback"></p>
                </form>
            </div>
        </div>
    </div>

    {{-- Custom REM Services JavaScript --}}
    <script src="{{ asset('js/services.js') }}"></script>
</body>
</html>