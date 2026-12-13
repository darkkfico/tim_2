<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact — We'd love to hear from you. | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Contact CSS --}}
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
</head>
<body class="rem-cnt-body">

    @php
        $contactItems = $contactItems ?? [
            [
                'label' => 'PHONE',
                'lines' => [
                    ['text' => '+389 70 886 624', 'href' => 'tel:+38970886624'],
                ],
            ],
            [
                'label' => 'EMAIL',
                'lines' => [
                    ['text' => 'info@rem.mk', 'href' => 'mailto:info@rem.mk'],
                ],
            ],
            [
                'label' => 'OFFICE',
                'lines' => [
                    ['text' => 'Sv. Kiril i Metodij 3, Skopje', 'href' => null],
                ],
            ],
            [
                'label' => 'WORKING HOURS',
                'lines' => [
                    ['text' => '[Placeholder]', 'href' => null],
                ],
            ],
            [
                'label' => 'SOCIAL',
                'lines' => [
                    ['text' => 'Instagram', 'href' => 'https://instagram.com/remrealestate.mk'],
                    ['text' => '@remrealestate.mk', 'href' => 'https://instagram.com/remrealestate.mk'],
                ],
            ],
        ];

        $categories = $categories ?? [
            'Short-Term Rental Management',
            'Long-Term Rent Management',
            'Unoccupied Property Management',
            'Furnishing / Renovating',
            '3D Rendering',
            'Selling Plots & Properties',
            'Rent a Car (coming soon)',
            'Cleaning Services',
            'Other Services',
        ];

        $preselectedPlan = request()->query('plan');
    @endphp

    {{-- =====================================================================
         1. HEADER + HERO SECTION (info1.jpg)
    ====================================================================== --}}
    <section class="rem-cnt-hero">
        <div class="rem-cnt-hero-overlay"></div>

        <header class="rem-cnt-navbar">
            <div class="rem-cnt-container rem-cnt-nav-inner">
                <a href="{{ url('/') }}" class="rem-cnt-logo" aria-label="REM Real Estate Management">
                    <span class="rem-cnt-logo-main">REM</span>
                    <span class="rem-cnt-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-cnt-nav-links" id="remCntNavLinks">
                    <a href="{{ url('/about') }}" class="rem-cnt-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-cnt-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-cnt-nav-link">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-cnt-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-cnt-nav-link is-active">Contact</a>
                </nav>

                <div class="rem-cnt-nav-actions">
                    <div class="rem-cnt-lang" id="remCntLang">
                        <button type="button" class="rem-cnt-lang-btn" id="remCntLangBtn" aria-expanded="false">
                            <span id="remCntCurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                            <span class="rem-cnt-caret">&#9662;</span>
                        </button>
                        <ul class="rem-cnt-lang-menu" id="remCntLangMenu">
                            <li><button type="button" data-lang="EN">EN</button></li>
                            <li><button type="button" data-lang="MK">MK</button></li>
                            <li><button type="button" data-lang="SQ">SQ</button></li>
                        </ul>
                    </div>

                    <a href="#send-inquiry-section" class="rem-cnt-btn-glass">
                        INQUIRE NOW
                    </a>

                    <button type="button" class="rem-cnt-mobile-toggle" id="remCntMobileToggle" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </header>

        <div class="rem-cnt-container rem-cnt-hero-content">
            <p class="rem-cnt-eyebrow rem-cnt-eyebrow--light">CONTACT</p>
            <h1 class="rem-cnt-hero-title">We'd love to hear from you.</h1>
            <p class="rem-cnt-hero-sub">
                Tell us about your property and we'll reply with a clear next step.
            </p>
        </div>
    </section>

    {{-- =====================================================================
         2. 5-COLUMN CONTACT DETAILS BAR (info1.jpg)
    ====================================================================== --}}
    <section class="rem-cnt-details-bar">
        <div class="rem-cnt-container rem-cnt-details-grid">
            @foreach ($contactItems as $item)
                <div class="rem-cnt-detail-col">
                    <p class="rem-cnt-detail-label">{{ $item['label'] }}</p>
                    <div class="rem-cnt-detail-lines">
                        @foreach ($item['lines'] as $line)
                            @if ($line['href'])
                                <a
                                    href="{{ $line['href'] }}"
                                    @if (str_starts_with($line['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                    class="rem-cnt-detail-link"
                                >{{ $line['text'] }}</a>
                            @else
                                <span class="rem-cnt-detail-text">{{ $line['text'] }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- =====================================================================
         3. SEND AN INQUIRY SECTION (info1.jpg)
    ====================================================================== --}}
    <section id="send-inquiry-section" class="rem-cnt-inquiry">
        <div class="rem-cnt-container rem-cnt-inquiry-grid">
            {{-- Left Column: Heading & Key Handover Photo --}}
            <div class="rem-cnt-inquiry-left">
                <h2 class="rem-cnt-inquiry-heading">Send an inquiry.</h2>

                <div class="rem-cnt-keys-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=85"
                        alt="Handing over property keys at a table"
                        class="rem-cnt-keys-img"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: Inquiry Form --}}
            <div class="rem-cnt-inquiry-right">
                @if (session('inquiry_success'))
                    <div class="rem-cnt-alert rem-cnt-alert--success">
                        {{ session('inquiry_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-cnt-alert rem-cnt-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('contact.inquiry.store') ?? url('/contact/inquiry') }}"
                    method="POST"
                    id="remCntInquiryForm"
                    class="rem-cnt-form"
                >
                    @csrf

                    <div class="rem-cnt-field">
                        <label for="cnt_full_name" class="rem-cnt-sr-only">Full Name</label>
                        <input
                            id="cnt_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-cnt-input"
                        >
                    </div>

                    <div class="rem-cnt-field">
                        <label for="cnt_email" class="rem-cnt-sr-only">Email Address</label>
                        <input
                            id="cnt_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email Address"
                            class="rem-cnt-input"
                        >
                    </div>

                    <div class="rem-cnt-field">
                        <label for="cnt_phone" class="rem-cnt-sr-only">Phone Number</label>
                        <input
                            id="cnt_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-cnt-input"
                        >
                    </div>

                    <div class="rem-cnt-field">
                        <label for="cnt_subject" class="rem-cnt-sr-only">Subject</label>
                        <input
                            id="cnt_subject"
                            name="subject"
                            type="text"
                            value="{{ old('subject', $preselectedPlan ? 'Plan Inquiry: ' . $preselectedPlan : '') }}"
                            placeholder="Subject"
                            class="rem-cnt-input"
                        >
                    </div>

                    <div class="rem-cnt-field rem-cnt-select-wrap">
                        <label for="cnt_category" class="rem-cnt-sr-only">Inquiry Category</label>
                        <select
                            id="cnt_category"
                            name="inquiry_category"
                            class="rem-cnt-input rem-cnt-select"
                        >
                            <option value="" disabled {{ old('inquiry_category') ? '' : 'selected' }}>Inquiry Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('inquiry_category') === $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="rem-cnt-field">
                        <label for="cnt_message" class="rem-cnt-sr-only">Message</label>
                        <textarea
                            id="cnt_message"
                            name="message"
                            rows="2"
                            required
                            placeholder="Message"
                            class="rem-cnt-input rem-cnt-textarea"
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="rem-cnt-submit-wrap">
                        <button type="submit" class="rem-cnt-btn-submit">
                            SUBMIT
                        </button>
                    </div>

                    <p class="rem-cnt-feedback" id="remCntFormFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         4. MAP PLACEHOLDER BAND (info2.png)
    ====================================================================== --}}
    <section class="rem-cnt-map-section" aria-label="Office location map">
        <div class="rem-cnt-container">
            <div class="rem-cnt-map-box" id="remCntMapBox">
                <span class="rem-cnt-map-label">MAP PLACEHOLDER &mdash; SV. KIRIL I METODIJ 3, SKOPJE</span>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. FOOTER (info2.png)
    ====================================================================== --}}
    <footer class="rem-cnt-footer">
        <div class="rem-cnt-container">
            <div class="rem-cnt-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-cnt-logo">
                        <span class="rem-cnt-logo-main">REM</span>
                        <span class="rem-cnt-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-cnt-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-cnt-footer-heading">EXPLORE</h3>
                    <ul class="rem-cnt-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-cnt-footer-heading">SERVICES</h3>
                    <ul class="rem-cnt-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services/cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-cnt-footer-heading">CONTACT</h3>
                    <ul class="rem-cnt-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-cnt-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Contact JavaScript --}}
    <script src="{{ asset('js/contact.js') }}"></script>
</body>
</html>