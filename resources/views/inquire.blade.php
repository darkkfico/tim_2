<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book a Meeting — Let's Discuss Your Next Real Estate Move. | REM</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Calendar Page CSS --}}
    <link rel="stylesheet" href="{{ asset('css/calendar.css') }}">
</head>
<body class="rem-cal-body">

    @php
        $reasons = $reasons ?? [
            'Short-Term Rental Management',
            'Long-Term Rent Management',
            'Unoccupied Property Management',
            'Furnishing & Renovating',
            '3D Rendering & Visualization',
            'Selling Plots & Properties',
            'Cleaning Services',
            'Portfolio & Diaspora Consultation',
        ];

        $timeSlots = $timeSlots ?? ['09:30', '11:00', '13:00', '15:30', '17:00'];
    @endphp

    {{-- =====================================================================
         1. TOP NAVIGATION BAR (calendar1.png)
    ====================================================================== --}}
    <header class="rem-cal-header">
        <div class="rem-cal-container rem-cal-nav-inner">
            <a href="{{ url('/') }}" class="rem-cal-logo" aria-label="REM Real Estate Management">
                <span class="rem-cal-logo-main">REM</span>
                <span class="rem-cal-logo-sub">REAL ESTATE MANAGEMENT</span>
            </a>

            <nav class="rem-cal-nav-links" id="remCalNavLinks">
                <a href="{{ url('/about') }}" class="rem-cal-nav-link">About Us</a>
                <a href="{{ url('/properties') }}" class="rem-cal-nav-link">Properties</a>
                <a href="{{ url('/services') }}" class="rem-cal-nav-link">Services</a>
                <a href="{{ url('/pricing') }}" class="rem-cal-nav-link">Pricing</a>
                <a href="{{ url('/contact') }}" class="rem-cal-nav-link">Contact</a>
            </nav>

            <div class="rem-cal-nav-actions">
                <div class="rem-cal-lang" id="remCalLang">
                    <button type="button" class="rem-cal-lang-btn" id="remCalLangBtn" aria-expanded="false">
                        <span id="remCalCurrentLang">{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                        <span class="rem-cal-caret">&#9662;</span>
                    </button>
                    <ul class="rem-cal-lang-menu" id="remCalLangMenu">
                        <li><button type="button" data-lang="EN">EN</button></li>
                        <li><button type="button" data-lang="MK">MK</button></li>
                        <li><button type="button" data-lang="SQ">SQ</button></li>
                    </ul>
                </div>

                <a href="#rem-booking-form" class="rem-cal-btn-header">
                    INQUIRE NOW
                </a>

                <button type="button" class="rem-cal-mobile-toggle" id="remCalMobileToggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    {{-- =====================================================================
         2. MAIN BOOKING SPLIT SECTION (calendar1.png)
    ====================================================================== --}}
    <main class="rem-cal-main">
        <div class="rem-cal-container rem-cal-grid">
            {{-- Left Column: Intro Copy & Dusk Villa Photo --}}
            <div class="rem-cal-left">
                <p class="rem-cal-eyebrow">BOOK A MEETING</p>
                <h1 class="rem-cal-heading">Let's Discuss Your Next Real Estate Move.</h1>
                <p class="rem-cal-subcopy">
                    Schedule a consultation online or in person at our Skopje office.
                </p>

                <div class="rem-cal-photo-wrap" data-reveal>
                    <img
                        src="https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1200&q=85"
                        alt="Modern residence with pool terrace illuminated at dusk"
                        class="rem-cal-photo"
                        loading="lazy"
                    >
                </div>
            </div>

            {{-- Right Column: Booking Form + Interactive Calendar & Time Picker --}}
            <div class="rem-cal-right">
                @if (session('meeting_booked_success'))
                    <div class="rem-cal-alert rem-cal-alert--success">
                        {{ session('meeting_booked_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rem-cal-alert rem-cal-alert--error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('meetings.store') ?? url('/meetings/book') }}"
                    method="POST"
                    id="rem-booking-form"
                    class="rem-cal-form"
                >
                    @csrf

                    <div class="rem-cal-field">
                        <label for="cal_full_name" class="rem-cal-sr-only">Full Name</label>
                        <input
                            id="cal_full_name"
                            name="full_name"
                            type="text"
                            required
                            value="{{ old('full_name') }}"
                            placeholder="Full Name"
                            class="rem-cal-input"
                        >
                    </div>

                    <div class="rem-cal-field">
                        <label for="cal_email" class="rem-cal-sr-only">Email Address</label>
                        <input
                            id="cal_email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="Email Address"
                            class="rem-cal-input"
                        >
                    </div>

                    <div class="rem-cal-field">
                        <label for="cal_phone" class="rem-cal-sr-only">Phone Number</label>
                        <input
                            id="cal_phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Phone Number"
                            class="rem-cal-input"
                        >
                    </div>

                    <div class="rem-cal-field">
                        <label for="cal_company" class="rem-cal-sr-only">Company Name (optional)</label>
                        <input
                            id="cal_company"
                            name="company_name"
                            type="text"
                            value="{{ old('company_name') }}"
                            placeholder="Company Name (optional)"
                            class="rem-cal-input"
                        >
                    </div>

                    <div class="rem-cal-field rem-cal-select-wrap">
                        <label for="cal_reason" class="rem-cal-sr-only">Reason for the Meeting</label>
                        <select
                            id="cal_reason"
                            name="meeting_reason"
                            required
                            class="rem-cal-input rem-cal-select"
                        >
                            <option value="" disabled {{ old('meeting_reason') ? '' : 'selected' }}>Reason for the Meeting</option>
                            @foreach ($reasons as $reason)
                                <option value="{{ $reason }}" {{ old('meeting_reason') === $reason ? 'selected' : '' }}>
                                    {{ $reason }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Format Selector: ONLINE / IN PERSON --}}
                    <div class="rem-cal-format-group" role="group" aria-label="Meeting format">
                        <button
                            type="button"
                            class="rem-cal-format-btn is-selected"
                            data-format="online"
                            aria-pressed="true"
                        >
                            ONLINE
                        </button>
                        <button
                            type="button"
                            class="rem-cal-format-btn"
                            data-format="in_person"
                            aria-pressed="false"
                        >
                            IN PERSON
                        </button>
                        <input type="hidden" name="meeting_format" id="cal_meeting_format" value="{{ old('meeting_format', 'online') }}">
                    </div>

                    {{-- Calendar Widget: December 2026 --}}
                    <div class="rem-cal-widget">
                        <div class="rem-cal-widget-header">
                            <h2 class="rem-cal-month-title" id="remCalMonthTitle">December 2026</h2>
                        </div>

                        <div class="rem-cal-weekdays">
                            <span>MO</span>
                            <span>TU</span>
                            <span>WE</span>
                            <span>TH</span>
                            <span>FR</span>
                            <span>SA</span>
                            <span>SU</span>
                        </div>

                        <div class="rem-cal-days" id="remCalDaysGrid" role="grid" aria-label="December 2026 dates"></div>
                        <input type="hidden" name="meeting_date" id="cal_meeting_date" value="{{ old('meeting_date', '2026-12-17') }}">
                    </div>

                    {{-- Time Slots (Skopje Time) --}}
                    <div class="rem-cal-times-wrap">
                        <div class="rem-cal-slots" role="group" aria-label="Available meeting times">
                            @foreach ($timeSlots as $slot)
                                <button
                                    type="button"
                                    class="rem-cal-slot-btn {{ $slot === '11:00' ? 'is-selected' : '' }}"
                                    data-time="{{ $slot }}"
                                    aria-pressed="{{ $slot === '11:00' ? 'true' : 'false' }}"
                                >
                                    {{ $slot }}
                                </button>
                            @endforeach
                        </div>
                        <p class="rem-cal-timezone">AVAILABLE TIMES &middot; SKOPJE TIME</p>
                        <input type="hidden" name="meeting_time" id="cal_meeting_time" value="{{ old('meeting_time', '11:00') }}">
                    </div>

                    {{-- Additional Message --}}
                    <div class="rem-cal-field">
                        <label for="cal_message" class="rem-cal-sr-only">Additional Message</label>
                        <textarea
                            id="cal_message"
                            name="additional_message"
                            rows="2"
                            placeholder="Additional Message"
                            class="rem-cal-input rem-cal-textarea"
                        >{{ old('additional_message') }}</textarea>
                    </div>

                    {{-- Submit CTA --}}
                    <div class="rem-cal-submit-wrap">
                        <button type="submit" class="rem-cal-btn-submit">
                            BOOK A MEETING
                        </button>
                    </div>

                    <p class="rem-cal-feedback" id="remCalFeedback" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </main>

    {{-- =====================================================================
         3. FOOTER (calendar2.png)
    ====================================================================== --}}
    <footer class="rem-cal-footer">
        <div class="rem-cal-container">
            <div class="rem-cal-footer-grid">
                <div>
                    <a href="{{ url('/') }}" class="rem-cal-logo">
                        <span class="rem-cal-logo-main">REM</span>
                        <span class="rem-cal-logo-sub">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="rem-cal-footer-tagline">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                <div>
                    <h3 class="rem-cal-footer-heading">EXPLORE</h3>
                    <ul class="rem-cal-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/properties') }}">Properties</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-cal-footer-heading">SERVICES</h3>
                    <ul class="rem-cal-footer-list">
                        <li><a href="{{ url('/services/furnishing-renovating') }}">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services/3d-rendering-visualization') }}">3D Rendering</a></li>
                        <li><a href="{{ url('/services/unoccupied-property-management') }}">Property Management</a></li>
                        <li><a href="{{ url('/services/short-term-rental-management') }}">Rental Management</a></li>
                        <li><a href="{{ url('/services/selling-plots-and-properties') }}">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services/cleaning-services') }}">Cleaning Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="rem-cal-footer-heading">CONTACT</h3>
                    <ul class="rem-cal-footer-list">
                        <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                        <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram @remrealestate.mk</a></li>
                        <li>Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            <div class="rem-cal-footer-bottom">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer">Instagram</a>
            </div>
        </div>
    </footer>

    {{-- Custom REM Calendar Page JavaScript --}}
    <script src="{{ asset('js/calendar.js') }}"></script>
</body>
</html>