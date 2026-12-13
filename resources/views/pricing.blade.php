<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pricing — Clear terms. No surprises. | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Pricing CSS --}}
    <link rel="stylesheet" href="{{ asset('css/pricing.css') }}">
</head>
<body class="rem-prc-body">

    @php
        $topPlans =$topPlans ?? [
            [
                'title'     => 'Short-Term Rental Management',
                'price'     => 'You keep 70%',
                'unit'      => 'of every booking',
                'features'  => [
                    'Professional listing management',
                    'Multi-platform booking distribution',
                    'Guest communication and support',
                    'Turnover coordination',
                    'Performance reporting',
                ],
                'footnote'  => 'Quoted up front after a short consultation.',
                'plan_slug' => 'Short-Term Rental Management (70% owner share)',
            ],
            [
                'title'     => 'Long-Term Rent Management',
                'price'     => '€50',
                'unit'      => 'per month, fixed',
                'features'  => [
                    'Tenant communication and support',
                    'Maintenance and repairs coordination',
                    'Utility bill management',
                    'Rent collection and payment handling',
                    'Regular owner updates',
                ],
                'footnote'  => 'Fixed monthly fee (3,075 MKD), once the apartment is rented.',
                'plan_slug' => 'Long-Term Rent Management (€50/month)',
            ],
            [
                'title'     => 'Unoccupied Property Management',
                'price'     => '€25',
                'unit'      => 'per month · 1,537 MKD',
                'features'  => [
                    'Regular property inspections',
                    'Damage reporting and emergency support',
                    'Maintenance and cleaning coordination',
                ],
                'footnote'  => 'Includes owner updates after every inspection.',
                'plan_slug' => 'Unoccupied Property Management (€25/month)',
            ],
        ];

        $midPlans =$midPlans ?? [
            [
                'title'     => 'Selling',
                'price'     => '2%',
                'unit'      => 'by sale',
                'features'  => [
                    '2% from the buyer, 2% from the seller',
                    'Market positioning and pricing',
                    'Listing preparation and outreach',
                    'Buyer coordination through closing',
                ],
                'footnote'  => 'Applies to buyers and sellers.',
                'plan_slug' => 'Selling (2% by sale)',
            ],
            [
                'title'     => 'Furnishing / Renovating',
                'price'     => 'Custom',
                'unit'      => 'scope-based',
                'features'  => [
                    'Design direction and sourcing',
                    'Vendor coordination',
                    'On-site delivery and setup',
                ],
                'footnote'  => 'Based on size, condition and level of finish.',
                'plan_slug' => 'Furnishing / Renovating (Custom)',
            ],
            [
                'title'     => 'Rent a Car',
                'price'     => 'Custom',
                'unit'      => 'by terms · coming soon',
                'features'  => [
                    'Curated vehicle selection',
                    'Daily or weekly rates',
                    'Coordinated with rental stays',
                ],
                'footnote'  => 'Listed by REM as coming soon.',
                'plan_slug' => 'Rent a Car (Custom — coming soon)',
            ],
        ];

        $cleaningPlans =$cleaningPlans ?? [
            [
                'title'     => "Cleaning ·\nEssential",
                'price'     => '€100',
                'unit'      => 'per month · 6,150 MKD',
                'features'  => [
                    '4 visits, max 2 hours each',
                    'Floors and dusting',
                    'Bathroom and kitchen surfaces',
                ],
                'footnote'  => 'Municipality of Centar only. Paid monthly in advance.',
                'plan_slug' => 'Cleaning · Essential (€100/month)',
            ],
            [
                'title'     => "Cleaning ·\nComfort",
                'price'     => '€130',
                'unit'      => 'per month · 7,995 MKD',
                'features'  => [
                    '4 visits, max 3 hours each',
                    'Everything in Essential',
                    'Ironing, or oven and fridge',
                ],
                'footnote'  => 'Municipality of Centar only. Paid monthly in advance.',
                'plan_slug' => 'Cleaning · Comfort (€130/month)',
            ],
            [
                'title'     => 'Business Family',
                'price'     => '€200',
                'unit'      => 'per month · 12,300 MKD',
                'features'  => [
                    '8 visits, max 2 hours each',
                    'Everything in Essential',
                    "Children's rooms and clothes",
                ],
                'footnote'  => 'Municipality of Centar only. Paid monthly in advance.',
                'plan_slug' => 'Business Family (€200/month)',
            ],
            [
                'title'     => 'Premium Lux',
                'price'     => '€450',
                'unit'      => 'per month · 27,675 MKD',
                'features'  => [
                    '22 visits, 2 hours per day',
                    'Daily tidying and bed making',
                    'Ironing, waste and plant care',
                ],
                'footnote'  => 'Municipality of Centar only. Paid monthly in advance.',
                'plan_slug' => 'Premium Lux (€450/month)',
            ],
        ];

        $faqs =$faqs ?? [
            [
                'question' => 'What does long-term management cost?',
                'answer'   => 'A fixed €50 per month once your apartment is rented.',
            ],
            [
                'question' => 'How much do I keep from short-term bookings?',
                'answer'   => 'You keep 70% of every booking.',
            ],
            [
                'question' => 'Are there setup or one-off fees?',
                'answer'   => 'Every engagement is quoted up front and begins with a short consultation.',
            ],
            [
                'question' => 'Can I combine services?',
                'answer'   => 'Yes. REM handles tailored scopes; final totals depend on scope, condition and timeline.',
            ],
        ];
    @endphp

    {{-- =====================================================================
         1. HEADER + HERO SECTION (pricing1.jpg)
    ====================================================================== --}}
    <section class="rem-prc-hero">
        <div class="rem-prc-hero-overlay"></div>

        <header class="rem-prc-navbar">
            <div class="rem-prc-container rem-prc-nav-inner">
                <a href="{{ url('/') }}" class="rem-prc-logo" aria-label="REM Real Estate Management">
                    <span class="rem-prc-logo-main">REM</span>
                    <span class="rem-prc-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-prc-nav-links" id="remPrcNavLinks">
                    <a href="{{ url('/about') }}" class="rem-prc-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-prc-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-prc-nav-link">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-prc-nav-link is-active">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-prc-nav-link">Contact</a>
                </nav>

                <div class="rem-prc-nav-actions">
                    <div class="rem-prc-lang" id="remPrcLang">
                        <button type="button" class="rem-prc-lang-btn" id="remPrcLangBtn" aria-expanded="false">
                            <span id="remPrcCurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-prc-caret">&#9662;</span>
                        </button>
                        <ul class="rem-prc-lang-menu" id="remPrcLangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#bespoke-pricing-section" class="rem-prc-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-prc-mobile-toggle" id="remPrcMobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-prc-container rem-prc-hero-content">
            <p class="rem-prc-eyebrow rem-prc-eyebrow--light">PRICING</p>
            <h1 class="rem-prc-hero-title">Clear terms. No surprises.</h1>
            <p class="rem-prc-hero-sub">
                Fixed fees and revenue share, so you always know where you stand.
            </p>
        </div>
    </section>

    {{-- =====================================================================
         2. PRICING CARDS: MANAGEMENT, SERVICES & CLEANING PLANS (pricing1.jpg, pricing2.png)
    ====================================================================== --}}
    <section class="rem-prc-plans-section">
        <div class="rem-prc-container">
            {{-- Row 1: 3 Management Cards --}}
            <div class="rem-prc-grid-3">
                @foreach ($topPlans as$plan)
                    <article class="rem-prc-card" data-reveal>
                        <div class="rem-prc-card-body">
                            <h2 class="rem-prc-card-title">{{ $plan['title'] }}</h2>
                            <div class="rem-prc-price">{{ $plan['price'] }}</div>
                            <div class="rem-prc-unit">{{ $plan['unit'] }}</div>

                            <ul class="rem-prc-features">
                                @foreach ($plan['features'] as$feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            <p class="rem-prc-footnote">{{ $plan['footnote'] }}</p>
                        </div>

                        <div class="rem-prc-card-footer">
                            <button
                                type="button"
                                class="rem-prc-btn-choose"
                                data-plan="{{ $plan['plan_slug'] }}"
                            >
                                CHOOSE PLAN
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Row 2: 3 Service Cards (Selling, Furnishing / Renovating, Rent a Car) --}}
            <div class="rem-prc-grid-3 rem-prc-row-gap">
                @foreach ($midPlans as$plan)
                    <article class="rem-prc-card" data-reveal>
                        <div class="rem-prc-card-body">
                            <h2 class="rem-prc-card-title">{{ $plan['title'] }}</h2>
                            <div class="rem-prc-price">{{ $plan['price'] }}</div>
                            <div class="rem-prc-unit">{{ $plan['unit'] }}</div>

                            <ul class="rem-prc-features">
                                @foreach ($plan['features'] as$feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            <p class="rem-prc-footnote">{{ $plan['footnote'] }}</p>
                        </div>

                        <div class="rem-prc-card-footer">
                            <button
                                type="button"
                                class="rem-prc-btn-choose"
                                data-plan="{{ $plan['plan_slug'] }}"
                            >
                                CHOOSE PLAN
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Row 3: 4 Cleaning Tier Cards --}}
            <div class="rem-prc-grid-4 rem-prc-row-gap">
                @foreach ($cleaningPlans as$plan)
                    <article class="rem-prc-card rem-prc-card--compact" data-reveal>
                        <div class="rem-prc-card-body">
                            <h2 class="rem-prc-card-title rem-prc-card-title--sm">{!! nl2br(e($plan['title'])) !!}</h2>
                            <div class="rem-prc-price rem-prc-price--sm">{{ $plan['price'] }}</div>
                            <div class="rem-prc-unit">{{ $plan['unit'] }}</div>

                            <ul class="rem-prc-features">
                                @foreach ($plan['features'] as$feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>

                            <p class="rem-prc-footnote">{{ $plan['footnote'] }}</p>
                        </div>

                        <div class="rem-prc-card-footer">
                            <button
                                type="button"
                                class="rem-prc-btn-choose rem-prc-btn-choose--full"
                                data-plan="{{ $plan['plan_slug'] }}"
                            >
                                CHOOSE PLAN
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. PRICING FAQ (DARK BAND) (pricing3.jpg)
    ====================================================================== --}}
    <section class="rem-prc-faq">
        <div class="rem-prc-container rem-prc-faq-inner">
            <p class="rem-prc-eyebrow rem-prc-eyebrow--muted">PRICING FAQ</p>
            <h2 class="rem-prc-faq-heading">Common questions.</h2>

            <div class="rem-prc-faq-list">
                @foreach ($faqs as$faq)
                    <div class="rem-prc-faq-item">
                        <h3 class="rem-prc-faq-q">{{ $faq['question'] }}</h3>
                        <p class="rem-prc-faq-a">{{ $faq['answer'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         4. BESPOKE PRICING PROPOSAL BANNER (pricing3.jpg)
    ====================================================================== --}}
    <section id="bespoke-pricing-section" class="rem-prc-bespoke">
        <div class="rem-prc-bespoke-overlay"></div>

        <div class="rem-prc-container rem-prc-bespoke-grid">
            <div class="rem-prc-bespoke-left">
                <p class="rem-prc-eyebrow rem-prc-eyebrow--light">BESPOKE PRICING</p>
                <h2 class="rem-prc-bespoke-title">Pricing, shaped around your portfolio.</h2>
                <p class="rem-prc-bespoke-copy">
                    Tell us about your properties and we'll prepare a clear, itemised proposal &mdash; fixed fees, quoted up front, with no surprises.
                </p>

                <div class="rem-prc-bespoke-tags">
                    <span>&bull; QUOTED UP FRONT</span>
                    <span>&bull; ITEMISED &amp; TRANSPARENT</span>
                    <span>&bull; STARTS WITH A CONSULTATION</span>
                </div>
            </div>

            <div class="rem-prc-bespoke-card">
                <p class="rem-prc-proposal-label">REQUEST A PROPOSAL</p>
                <p class="rem-prc-selected-badge" id="remPrcSelectedBadge" hidden></p>

                <a href="{{ url('/contact') }}" class="rem-prc-btn-proposal" id="remPrcInquireBtn">
                    INQUIRE NOW
                </a>

                <div class="rem-prc-phone-block">
                    <span class="rem-prc-phone-caption">Prefer to talk?</span>
                    <a href="tel:+38970886624" class="rem-prc-phone-link">+389 70 886 624</a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (pricing4.png)
    ====================================================================== --}}
    <footer class="rem-prc-footer">
        <div class="rem-prc-container">
            <div class="rem-prc-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-prc-logo">
                        <span class="rem-prc-logo-main">REM</span>
                        <span class="rem-prc-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-prc-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-prc-footer-heading">EXPLORE</h3>
                    <ul class="rem-prc-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-prc-footer-heading">SERVICES</h3>
                    <ul class="rem-prc-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services/cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-prc-footer-heading">CONTACT</h3>
                    <ul class="rem-prc-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-prc-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Pricing JavaScript --}}
    <script src="{{ asset('js/pricing.js') }}"></script>
</body>
</html>