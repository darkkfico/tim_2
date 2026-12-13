<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $property->title ?? 'Villa All Seasons Residence' }} — REM Real Estate Management</title>

    {{-- Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN (replace with Vite @vite(['resources/css/app.css', 'resources/js/app.js']) if preferred) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FAF6EE',
                        creamDark: '#E6E0D6',
                        taupe: '#9C8A6E',
                        charcoal: '#39424B',
                        charcoalHover: '#2B3239',
                        navy: '#0D1B34',
                        footerBg: '#0D0F12',
                        ink: '#111315',
                        muted: '#6E7278',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        .underline-input {
            background-color: transparent;
            border: 0;
            border-bottom: 1px solid #C9C3B8;
            border-radius: 0;
            padding-left: 0;
            padding-right: 0;
        }
        .underline-input:focus {
            outline: none;
            box-shadow: none;
            border-bottom-color: #39424B;
        }
    </style>
</head>

<body
    class="bg-cream text-ink font-sans antialiased selection:bg-charcoal selection:text-white"
    x-data="{
        inquiryType: '{{ old('inquiry_type', 'General Inquiry') }}',
        selectInquiry(type) {
            this.inquiryType = type;
            const el = document.getElementById('inquiry-section');
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }
    }"
>
    @php
        $propTitle       = $property->title ?? 'Villa All Seasons Residence';
        $propCategory    = strtoupper($property->category ?? 'HOUSE');
        $propLocation    = strtoupper($property->location_label ?? 'SKOPJE SUBURBS');
        $propPrice       = $property->price_display ?? 'Price on request';
        $propDescription = $property->description ?? 'A REM-managed short-term residence in the Skopje suburbs, with three bedrooms, three bathrooms and 600 m². The exact address is shared during inquiry. [Full description to be supplied by REM]';
        $propSize        = $property->size ?? '600 m²';
        $propRooms       = $property->rooms_summary ?? '3 bed · 3 bath';
        $propType        = $property->type ?? 'House';
        $propStatus      = $property->status ?? 'Short-term rental';
        $propAmenities   = $property->amenities_text ?? '[Amenities to be confirmed by REM]';
        $mapCaption      = $property->map_placeholder ?? 'MAP PLACEHOLDER — SKOPJE SUBURBS, EXACT ADDRESS ON REQUEST';

        $galleryMain = $property->main_image ?? 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1400&q=85';
        $gallerySide = $property->side_images ?? [
            'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=80',
        ];

        $relatedItems = $relatedProperties ?? [
            (object) [
                'id'          => 1,
                'slug'        => 'renovated-imperial-suite',
                'category'    => 'APARTMENT',
                'price'       => 'On request',
                'title'       => 'Renovated Imperial Suite',
                'meta'        => 'Skopje · 110 m² · 3 bedrooms',
                'excerpt'     => 'Managed by REM. Views in the city center; exact address on request.',
                'image'       => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
            ],
            (object) [
                'id'          => 2,
                'slug'        => 'digital-nomad-penthouse',
                'category'    => 'PENTHOUSE',
                'price'       => 'On request',
                'title'       => 'Digital Nomad Penthouse',
                'meta'        => 'Skopje · 250 m² · 5 bedrooms',
                'excerpt'     => 'Managed by REM. A full penthouse, 4 bathrooms.',
                'image'       => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=900&q=80',
            ],
            (object) [
                'id'          => 3,
                'slug'        => 'villa-sole',
                'category'    => 'HOUSE',
                'price'       => 'On request',
                'title'       => 'Villa Sole',
                'meta'        => 'Kvarner Bay, Croatia · 280 m² · 3 bedrooms',
                'excerpt'     => 'Managed by REM. An architectural coastal house.',
                'image'       => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=900&q=80',
            ],
        ];
    @endphp

    {{-- =====================================================================
         1. TOP NAVIGATION BAR (detail1.jpg)
    ====================================================================== --}}
    <header class="bg-charcoal text-white sticky top-0 z-40">
        <div class="max-w-[1380px] mx-auto px-6 lg:px-10 h-16 flex items-center justify-between">
            {{-- Brand Mark --}}
            <a href="{{ url('/') }}" class="flex flex-col leading-none group">
                <span class="font-display text-2xl font-light tracking-[0.14em] text-white">REM</span>
                <span class="text-[7px] tracking-[0.18em] text-white/75 uppercase mt-0.5">REAL ESTATE MANAGEMENT</span>
            </a>

            {{-- Center Nav Links --}}
            <nav class="hidden md:flex items-center gap-8 text-xs text-white/80">
                <a href="{{ url('/about') }}" class="hover:text-white transition">About Us</a>
                <a href="{{ url('/properties') }}" class="text-white underline underline-offset-4 decoration-white/70">Properties</a>
                <a href="{{ url('/services') }}" class="hover:text-white transition">Services</a>
                <a href="{{ url('/pricing') }}" class="hover:text-white transition">Pricing</a>
                <a href="{{ url('/contact') }}" class="hover:text-white transition">Contact</a>
            </nav>

            {{-- Right Locale & CTA --}}
            <div class="flex items-center gap-6">
                <div class="relative text-xs text-white/90 cursor-pointer select-none">
                    <span>{{ strtoupper(app()->getLocale() ?: 'EN') }}</span>
                    <span class="text-[9px] ml-0.5">▾</span>
                </div>
                <button
                    type="button"
                    @click="selectInquiry('General Inquiry')"
                    class="bg-[#2F3740] hover:bg-[#232930] text-white text-[10px] font-medium tracking-[0.16em] uppercase px-4 py-2.5 transition"
                >
                    INQUIRE NOW
                </button>
            </div>
        </div>
    </header>

    {{-- =====================================================================
         2. HERO PHOTO COLLAGE (detail1.jpg)
    ====================================================================== --}}
    <section class="max-w-[1380px] mx-auto px-6 lg:px-10 pt-5 pb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">
            {{-- Large Left Photo --}}
            <div class="lg:col-span-7 aspect-[16/11] lg:aspect-auto lg:h-[470px] overflow-hidden bg-creamDark">
                <img
                    src="{{ $galleryMain }}"
                    alt="{{ $propTitle }}"
                    class="w-full h-full object-cover hover:scale-[1.01] transition duration-500"
                >
            </div>

            {{-- 2x2 Right Photo Grid --}}
            <div class="lg:col-span-5 grid grid-cols-2 grid-rows-2 gap-3 lg:h-[470px]">
                @foreach (array_slice($gallerySide, 0, 4) as $index => $imgUrl)
                    <div class="overflow-hidden bg-creamDark h-44 sm:h-52 lg:h-full">
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $propTitle }} view {{ $index + 2 }}"
                            class="w-full h-full object-cover hover:scale-[1.03] transition duration-500"
                        >
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. PROPERTY TITLE, SPECS, MAP & ACTION SIDEBAR (d2.png)
    ====================================================================== --}}
    <main class="max-w-[1380px] mx-auto px-6 lg:px-10 pt-2 pb-20">
        {{-- Top Title & Price Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-10">
            <div>
                <p class="text-[11px] font-medium tracking-[0.18em] uppercase text-taupe mb-2">
                    {{ $propCategory }} &middot; {{ $propLocation }}
                </p>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-normal tracking-tight text-ink">
                    {{ $propTitle }}
                </h1>
            </div>
            <div class="text-lg sm:text-xl font-normal text-[#2D3136]">
                {{ $propPrice }}
            </div>
        </div>

        {{-- Main 2-Column Content + Sticky Right Card --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            {{-- Left Column (Description, Specifications, Amenities, Location) --}}
            <div class="lg:col-span-7 space-y-12">
                {{-- Description --}}
                <div>
                    <h2 class="text-[11px] font-semibold tracking-[0.18em] uppercase text-taupe mb-4">
                        DESCRIPTION
                    </h2>
                    <p class="text-sm sm:text-[15px] leading-relaxed text-[#25282C]">
                        {{ $propDescription }}
                    </p>
                </div>

                {{-- Specifications --}}
                <div>
                    <h2 class="text-[11px] font-semibold tracking-[0.18em] uppercase text-taupe mb-4">
                        SPECIFICATIONS
                    </h2>
                    <dl class="divide-y divide-[#E7E1D6] text-xs sm:text-sm">
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <dt class="text-muted">Size</dt>
                            <dd class="font-medium text-ink text-right">{{ $propSize }}</dd>
                        </div>
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <dt class="text-muted">Rooms</dt>
                            <dd class="font-medium text-ink text-right">{{ $propRooms }}</dd>
                        </div>
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <dt class="text-muted">Type</dt>
                            <dd class="font-medium text-ink text-right">{{ $propType }}</dd>
                        </div>
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <dt class="text-muted">Status</dt>
                            <dd class="font-medium text-ink text-right">{{ $propStatus }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Amenities & Features --}}
                <div>
                    <h2 class="text-[11px] font-semibold tracking-[0.18em] uppercase text-taupe mb-3">
                        AMENITIES &amp; FEATURES
                    </h2>
                    <p class="text-xs sm:text-sm text-[#25282C]">
                        {{ $propAmenities }}
                    </p>
                </div>

                {{-- Location / Map Placeholder --}}
                <div>
                    <h2 class="text-[11px] font-semibold tracking-[0.18em] uppercase text-taupe mb-4">
                        LOCATION
                    </h2>
                    <div class="w-full h-64 sm:h-72 bg-[#E8E3DA] flex items-center justify-center p-6 text-center">
                        <span class="text-[10px] sm:text-[11px] tracking-[0.16em] uppercase text-taupe">
                            {{ $mapCaption }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Right Column ("Make it yours." CTA Box) --}}
            <aside class="lg:col-span-4 lg:col-start-9 lg:sticky lg:top-24 pt-1">
                <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-muted mb-2">
                    INTERESTED?
                </p>
                <h2 class="font-display text-3xl sm:text-[32px] font-normal text-ink mb-6">
                    Make it yours.
                </h2>

                <div class="space-y-3 max-w-xs">
                    <button
                        type="button"
                        @click="selectInquiry('Rent This Property')"
                        class="w-full bg-charcoal hover:bg-charcoalHover text-white text-[10px] font-medium tracking-[0.18em] uppercase py-3.5 px-5 transition cursor-pointer"
                    >
                        RENT THIS PROPERTY
                    </button>

                    <button
                        type="button"
                        @click="selectInquiry('Invest in This Property')"
                        class="w-full bg-charcoal hover:bg-charcoalHover text-white text-[10px] font-medium tracking-[0.18em] uppercase py-3.5 px-5 transition cursor-pointer"
                    >
                        INVEST IN THIS PROPERTY
                    </button>

                    <button
                        type="button"
                        @click="selectInquiry('Inquire About This Property')"
                        class="w-full bg-charcoal hover:bg-charcoalHover text-white text-[10px] font-medium tracking-[0.18em] uppercase py-3.5 px-5 transition cursor-pointer"
                    >
                        INQUIRE ABOUT THIS PROPERTY
                    </button>
                </div>
            </aside>
        </div>
    </main>

    {{-- =====================================================================
         4. RELATED PROPERTIES SECTION (d3.jpg)
    ====================================================================== --}}
    <section class="bg-navy text-white py-20">
        <div class="max-w-[1380px] mx-auto px-6 lg:px-10">
            <h2 class="font-display text-2xl sm:text-3xl font-normal tracking-tight text-white mb-9">
                Related properties
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach ($relatedItems as $item)
                    <article class="group flex flex-col">
                        {{-- Card Image --}}
                        <a href="{{ url('/properties/' . ($item->slug ?? $item->id)) }}" class="block aspect-[16/10] overflow-hidden bg-white/5 mb-4">
                            <img
                                src="{{ $item->image }}"
                                alt="{{ $item->title }}"
                                class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-500"
                            >
                        </a>

                        {{-- Category & Price --}}
                        <div class="flex items-center justify-between text-[10px] tracking-[0.16em] uppercase mb-1.5">
                            <span class="text-[#C7A97B]">{{ strtoupper($item->category) }}</span>
                            <span class="text-white/75 normal-case tracking-normal text-xs">{{ $item->price }}</span>
                        </div>

                        {{-- Title --}}
                        <h3 class="font-display text-lg sm:text-xl font-normal text-white mb-1.5">
                            <a href="{{ url('/properties/' . ($item->slug ?? $item->id)) }}" class="hover:text-[#E5D3B3] transition">
                                {{ $item->title }}
                            </a>
                        </h3>

                        {{-- Specs Line --}}
                        <p class="text-[11px] text-white/60 mb-2.5">
                            {{ $item->meta }}
                        </p>

                        {{-- Summary --}}
                        <p class="text-xs leading-relaxed text-white/75 mb-5 flex-1">
                            {{ $item->excerpt }}
                        </p>

                        {{-- View Details Link --}}
                        <div>
                            <a
                                href="{{ url('/properties/' . ($item->slug ?? $item->id)) }}"
                                class="inline-flex items-center gap-2 text-[10px] font-medium tracking-[0.18em] uppercase text-white/90 hover:text-white transition"
                            >
                                <span>VIEW DETAILS</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         5. INQUIRY FORM SECTION (d4.png)
    ====================================================================== --}}
    <section id="inquiry-section" class="bg-cream py-20">
        <div class="max-w-[1380px] mx-auto px-6 lg:px-10">
            <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-taupe mb-2">
                INQUIRY
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-normal tracking-tight text-ink mb-10">
                Tell us what you have in mind.
            </h2>

            @if (session('inquiry_success'))
                <div class="mb-8 p-4 bg-white border border-taupe/40 text-xs sm:text-sm text-ink">
                    {{ session('inquiry_success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-8 p-4 bg-white border border-red-400 text-xs sm:text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('inquiries.store') ?? url('/inquiry') }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="property_title" value="{{ $propTitle }}">
                <input type="hidden" name="inquiry_type" x-model="inquiryType">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                    {{-- Left Column --}}
                    <div class="space-y-8">
                        <div>
                            <label for="full_name" class="sr-only">Full Name</label>
                            <input
                                id="full_name"
                                name="full_name"
                                type="text"
                                required
                                value="{{ old('full_name') }}"
                                placeholder="Full Name"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>

                        <div>
                            <label for="email" class="sr-only">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="Email"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>

                        <div>
                            <label for="phone" class="sr-only">Phone Number</label>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone') }}"
                                placeholder="Phone Number"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>

                        <div>
                            <label for="contact_method" class="sr-only">Preferred Contact Method</label>
                            <select
                                id="contact_method"
                                name="contact_method"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-[#7C7A75] focus:text-ink"
                            >
                                <option value="" selected disabled>Preferred Contact Method</option>
                                <option value="Email" {{ old('contact_method') === 'Email' ? 'selected' : '' }}>Email</option>
                                <option value="Phone Call" {{ old('contact_method') === 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                                <option value="WhatsApp" {{ old('contact_method') === 'WhatsApp' ? 'selected' : '' }}>WhatsApp</option>
                            </select>
                        </div>
                    </div>

                    {{-- Right Column --}}
                    <div class="space-y-8">
                        <div>
                            <label for="rental_investment_details" class="sr-only">Desired Rental / Investment Details</label>
                            <input
                                id="rental_investment_details"
                                name="rental_investment_details"
                                type="text"
                                x-bind:value="inquiryType !== 'General Inquiry' ? inquiryType + ' — {{ addslashes($propTitle) }}' : '{{ old('rental_investment_details') }}'"
                                placeholder="Desired Rental / Investment Details"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>

                        <div>
                            <label for="preferred_date" class="sr-only">Preferred Date</label>
                            <input
                                id="preferred_date"
                                name="preferred_date"
                                type="date"
                                value="{{ old('preferred_date') }}"
                                aria-label="Preferred Date"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-[#7C7A75] focus:text-ink"
                            >
                        </div>

                        <div>
                            <label for="additional_info" class="sr-only">Additional Information</label>
                            <input
                                id="additional_info"
                                name="additional_info"
                                type="text"
                                value="{{ old('additional_info') }}"
                                placeholder="Additional Information"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>

                        <div>
                            <label for="message" class="sr-only">Message</label>
                            <input
                                id="message"
                                name="message"
                                type="text"
                                value="{{ old('message') }}"
                                placeholder="Message"
                                class="w-full underline-input py-2.5 text-xs sm:text-sm text-ink placeholder:text-[#7C7A75]"
                            >
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="bg-charcoal hover:bg-charcoalHover text-white text-[10px] font-medium tracking-[0.18em] uppercase px-6 py-3.5 transition cursor-pointer"
                    >
                        SEND INQUIRY
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- =====================================================================
         6. FOOTER (d4.png)
    ====================================================================== --}}
    <footer class="bg-footerBg text-white pt-16 pb-10">
        <div class="max-w-[1380px] mx-auto px-6 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-16">
                {{-- Brand & Tagline --}}
                <div class="lg:col-span-4">
                    <a href="{{ url('/') }}" class="inline-flex flex-col leading-none mb-4">
                        <span class="font-display text-2xl font-light tracking-[0.14em] text-white">REM</span>
                        <span class="text-[7px] tracking-[0.18em] text-white/60 uppercase mt-0.5">REAL ESTATE MANAGEMENT</span>
                    </a>
                    <p class="text-xs leading-relaxed text-white/65 max-w-[260px]">
                        Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.
                    </p>
                </div>

                {{-- Explore --}}
                <div class="lg:col-span-2">
                    <h3 class="text-[10px] font-semibold tracking-[0.18em] uppercase text-white/50 mb-4">
                        EXPLORE
                    </h3>
                    <ul class="space-y-2.5 text-xs text-white/75">
                        <li><a href="{{ url('/about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ url('/properties') }}" class="hover:text-white transition">Properties</a></li>
                        <li><a href="{{ url('/services') }}" class="hover:text-white transition">Services</a></li>
                        <li><a href="{{ url('/pricing') }}" class="hover:text-white transition">Pricing</a></li>
                        <li><a href="{{ url('/contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                {{-- Services --}}
                <div class="lg:col-span-3">
                    <h3 class="text-[10px] font-semibold tracking-[0.18em] uppercase text-white/50 mb-4">
                        SERVICES
                    </h3>
                    <ul class="space-y-2.5 text-xs text-white/75">
                        <li><a href="{{ url('/services#furnishing') }}" class="hover:text-white transition">Furnishing / Renovating</a></li>
                        <li><a href="{{ url('/services#rendering') }}" class="hover:text-white transition">3D Rendering</a></li>
                        <li><a href="{{ url('/services#property-management') }}" class="hover:text-white transition">Property Management</a></li>
                        <li><a href="{{ url('/services#rental-management') }}" class="hover:text-white transition">Rental Management</a></li>
                        <li><a href="{{ url('/services#sales') }}" class="hover:text-white transition">Selling Plots &amp; Properties</a></li>
                        <li><a href="{{ url('/services#cleaning') }}" class="hover:text-white transition">Cleaning Services</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div class="lg:col-span-3">
                    <h3 class="text-[10px] font-semibold tracking-[0.18em] uppercase text-white/50 mb-4">
                        CONTACT
                    </h3>
                    <ul class="space-y-2.5 text-xs text-white/75">
                        <li><a href="tel:+38970886624" class="hover:text-white transition">+389 70 886 624</a></li>
                        <li><a href="mailto:info@rem.mk" class="hover:text-white transition">info@rem.mk</a></li>
                        <li>
                            <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">
                                Instagram @remrealestate.mk
                            </a>
                        </li>
                        <li class="text-white/75">Sv. Kiril i Metodij 3, Skopje</li>
                    </ul>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-white/45">
                <p>&copy; {{ date('Y') }} REM Real Estate Management. All rights reserved.</p>
                <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener noreferrer" class="text-white/65 hover:text-white transition">
                    Instagram
                </a>
            </div>
        </div>
    </footer>
</body>
</html>