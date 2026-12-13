@php
    $services = [
        ['title' => 'Furnishing / Renovating', 'img' => 'furnishing.jpg', 'text' => 'Full furnishing or renovating, coordinated from design direction to delivery.'],
        ['title' => '3D Rendering & Visualization', 'img' => 'rendering.jpg', 'text' => 'Photorealistic renders of the future interior before a single item is bought.'],
        ['title' => 'Unoccupied Property Management', 'img' => 'unoccupied.jpg', 'text' => 'Inspections, cleaning and maintenance while you are away.'],
        ['title' => 'Rental Management', 'img' => 'rental.jpg', 'text' => 'Tenant search, contracts, rent collection and day-to-day support.'],
        ['title' => 'Selling Plots & Properties', 'img' => 'selling.jpg', 'text' => 'Valuation, listing and viewings handled from first call to signed contract.'],
        ['title' => 'Cleaning Services', 'img' => 'cleaning.jpg', 'text' => 'Regular and one-off cleaning for apartments, houses and common areas.'],
        ['title' => 'Property Inspections', 'img' => 'inspections.jpg', 'text' => 'Scheduled visits with a photo report on the condition of your property.'],
        ['title' => 'Utilities & Paperwork', 'img' => 'paperwork.jpg', 'text' => 'Bills, registrations and municipal paperwork handled on your behalf.'],
        ['title' => 'Investment Advice', 'img' => 'investment.jpg', 'text' => 'Guidance on buying, holding and growing a property portfolio in Skopje.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>REM Real Estate Management | Skopje</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

{{-- HEADER --}}
<header class="header" id="header">
    <a href="{{ route('home') }}" class="logo" aria-label="REM Real Estate Management">
        <span class="logo__mark">REM</span>
        <span class="logo__sub">Real Estate Management</span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span>
    </button>

    <nav class="nav" id="nav">
        <a href="{{ route('about') }}">About Us</a>
        <a href="{{ route('properties') }}">Properties</a>
        <a href="{{ route('services') }}">Services</a>
        <a href="#contact">Pricing</a>
        <a href="#contact">Contact</a>
        <a href="http://localhost:8081" target="_blank" rel="noopener">Investor Portal</a>
    </nav>

    <div class="header__right">
        <div class="lang" id="lang">
            <button class="lang__btn" aria-haspopup="true" aria-expanded="false">EN <i>▾</i></button>
            <ul class="lang__menu">
                <li><a href="?lang=en">EN</a></li>
                <li><a href="?lang=mk">MK</a></li>
            </ul>
        </div>
        <a href="#contact" class="btn btn--solid btn--sm">Inquire now</a>
    </div>
</header>

<main id="top">

    {{-- HERO --}}
    <section class="hero" style="--img: url('{{ asset('images/hero.jpg') }}')">
        <div class="hero__inner">
            <p class="eyebrow">REM Real Estate · Skopje</p>
            <h1>Property care, end to end.</h1>
            <p class="hero__text">Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.</p>
            <div class="hero__actions">
                <a href="{{ route('properties') }}" class="btn">Explore properties</a>
                <a href="{{ route('about') }}" class="btn">Discover REM</a>
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section class="about" id="about">
        <div class="about__image">
            <img src="{{ asset('images/about.jpg') }}" alt="Entrance of a modern brick and timber house at dusk" loading="lazy">
        </div>
        <div class="about__text">
            <p class="eyebrow">About REM</p>
            <h2>A quieter way to own property.</h2>
            <p>From the first walk-through to long-term operation, REM handles every stage so your property runs the way it should. Diaspora-friendly, with remote onboarding for owners abroad.</p>
            <a href="{{ route('about') }}" class="btn">Discover REM</a>
        </div>
    </section>

    {{-- SERVICES --}}
    <section class="services" id="services">
        <p class="eyebrow">Services</p>
        <h2>Nine ways we look after your property.</h2>

        <div class="slider">
            <button class="slider__arrow slider__arrow--prev" id="prev" aria-label="Previous services">←</button>

            <div class="slider__track" id="track">
                @foreach ($services as $service)
                    <article class="card">
                        <img src="{{ asset('images/services/' . $service['img']) }}" alt="{{ $service['title'] }}" loading="lazy">
                        <h3>{{ $service['title'] }}</h3>
                        <p>{{ $service['text'] }}</p>
                        <a href="{{ route('services') }}" class="card__link">Explore service →</a>
                    </article>
                @endforeach
            </div>

            <button class="slider__arrow slider__arrow--next" id="next" aria-label="Next services">→</button>
        </div>
    </section>

    {{-- CONTACT --}}
    <section class="contact-banner" style="--img: url('{{ asset('images/contact-office.jpg') }}')" role="img" aria-label="Office with a view over the city at dusk"></section>

    <section class="contact" id="contact">
        <div class="contact__left">
            <p class="eyebrow eyebrow--gold">Contact</p>
            <h2>Let’s discuss your property.</h2>
            <p class="contact__lead">Tell us what you need. We reply with a clear next step.</p>
            <img src="{{ asset('images/contact-villa.jpg') }}" alt="Modern villa with a pool at sunset" loading="lazy">
        </div>

        <form class="form" id="contactForm" method="POST" action="{{ route('contact.submit') }}" novalidate>
            @csrf

            @if (session('success'))
                <p class="form__notice form__notice--ok">{{ session('success') }}</p>
            @endif

            <label class="field">
                <span>Full Name</span>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <label class="field">
                <span>Email Address</span>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <label class="field">
                <span>Phone Number</span>
                <input type="tel" name="phone" value="{{ old('phone') }}">
                @error('phone') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <label class="field field--select">
                <span>Subject / Inquiry Type</span>
                <select name="subject" required>
                    <option value="" hidden></option>
                    @foreach (['Furnishing / Renovating', '3D Rendering', 'Property Management', 'Rental Management', 'Selling Plots & Properties', 'Cleaning Services', 'Other'] as $option)
                        <option value="{{ $option }}" @selected(old('subject') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('subject') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <label class="field">
                <span>Message</span>
                <textarea name="message" rows="2" required>{{ old('message') }}</textarea>
                @error('message') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <button type="submit" class="btn btn--solid">Submit inquiry</button>
        </form>
    </section>
</main>

{{-- FOOTER --}}
<footer class="footer">
    <div class="footer__grid">
        <div class="footer__brand">
            <span class="logo__mark logo__mark--lg">REM</span>
            <span class="logo__sub">Real Estate Management</span>
            <p>Trusted property management for owners, investors, and growing portfolios in Skopje and the surrounding region.</p>
        </div>

        <div>
            <h4>Explore</h4>
            <ul>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('properties') }}">Properties</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="#contact">Pricing</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="http://localhost:8081" target="_blank" rel="noopener">Investor Portal</a></li>
            </ul>
        </div>

        <div>
            <h4>Services</h4>
            <ul>
                <li><a href="{{ route('services') }}">Furnishing / Renovating</a></li>
                <li><a href="{{ route('services') }}">3D Rendering</a></li>
                <li><a href="{{ route('services') }}">Property Management</a></li>
                <li><a href="{{ route('services') }}">Rental Management</a></li>
                <li><a href="{{ route('services') }}">Selling Plots &amp; Properties</a></li>
                <li><a href="{{ route('services') }}">Cleaning Services</a></li>
            </ul>
        </div>

        <div>
            <h4>Contact</h4>
            <ul>
                <li><a href="tel:+38970886624">+389 70 886 624</a></li>
                <li><a href="mailto:info@rem.mk">info@rem.mk</a></li>
                <li><a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener">Instagram @remrealestate.mk</a></li>
                <li>Sv. Kiril i Metodij 3, Skopje</li>
            </ul>
        </div>
    </div>

    <div class="footer__bottom">
        <small>© {{ date('Y') }} REM Real Estate Management. All rights reserved.</small>
        <a href="https://instagram.com/remrealestate.mk" target="_blank" rel="noopener">Instagram</a>
    </div>
</footer>

<script src="{{ asset('js/home.js') }}"></script>
</body>
</html>