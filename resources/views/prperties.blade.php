@php
    $properties = [
        ['id' => 1, 'type' => 'Apartment', 'title' => 'Renovated Imperial Suite', 'place' => 'Skopje', 'region' => 'Skopje', 'size' => 110, 'beds' => 3, 'img' => 'imperial-suite.jpg', 'text' => 'Managed by REM. City center views; exact address on request.'],
        ['id' => 2, 'type' => 'House', 'title' => 'Villa All Seasons Residence', 'place' => 'Skopje Suburbs', 'region' => 'Skopje', 'size' => 600, 'beds' => 3, 'img' => 'villa-all-seasons.jpg', 'text' => 'Managed by REM. Exact address shared on inquiry.'],
        ['id' => 3, 'type' => 'Penthouse', 'title' => 'Digital Nomad Penthouse', 'place' => 'Skopje', 'region' => 'Skopje', 'size' => 250, 'beds' => 5, 'img' => 'nomad-penthouse.jpg', 'text' => 'Managed by REM. A full penthouse with 4 bathrooms.'],
        ['id' => 4, 'type' => 'Apartment', 'title' => 'Duplex Loft Center Skyline', 'place' => 'Skopje Center', 'region' => 'Skopje', 'size' => 90, 'beds' => 3, 'img' => 'duplex-loft.jpg', 'text' => 'Managed by REM. Exact address on request.'],
        ['id' => 5, 'type' => 'House', 'title' => 'Villa Sole', 'place' => 'Kvarner Bay, Croatia', 'region' => 'Kvarner Bay, Croatia', 'size' => 280, 'beds' => 3, 'img' => 'villa-sole.jpg', 'text' => 'Managed by REM. An architectural coastal house.'],
        ['id' => 6, 'type' => 'House', 'title' => 'Villa Infinity', 'place' => 'Kvarner Bay, Croatia', 'region' => 'Kvarner Bay, Croatia', 'size' => 320, 'beds' => 4, 'img' => 'villa-infinity.jpg', 'text' => 'Managed by REM. Gated oceanfront panorama.'],
        ['id' => 7, 'type' => 'Apartment', 'title' => 'Charming Boutique Apartment', 'place' => 'Skopje Center', 'region' => 'Skopje', 'size' => 70, 'beds' => 2, 'img' => 'boutique-apartment.jpg', 'text' => 'Managed by REM. Exact address on request.'],
        ['id' => 8, 'type' => 'Apartment', 'title' => 'Modern Business Suite Diamond', 'place' => 'Skopje', 'region' => 'Skopje', 'size' => 60, 'beds' => 2, 'img' => 'business-suite.jpg', 'text' => 'Managed by REM. Exact address on request.'],
        ['id' => 9, 'type' => 'Penthouse', 'title' => 'The Presidential Suite', 'place' => 'Skopje', 'region' => 'Skopje', 'size' => 103, 'beds' => 3, 'img' => 'presidential-suite.jpg', 'text' => 'Managed by REM. Exact address on request.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Properties | REM Real Estate Management</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/properties.css') }}">
</head>
<body>

{{-- HEADER --}}
<header class="header is-solid" id="header">
    <a href="{{ route('home') }}" class="logo" aria-label="REM Real Estate Management">
        <span class="logo__mark">REM</span>
        <span class="logo__sub">Real Estate Management</span>
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span>
    </button>

    <nav class="nav" id="nav">
        <a href="{{ route('about') }}">About Us</a>
        <a href="{{ route('properties') }}" aria-current="page" class="is-active">Properties</a>
        <a href="{{ route('services') }}">Services</a>
        <a href="{{ route('home') }}#contact">Pricing</a>
        <a href="{{ route('home') }}#contact">Contact</a>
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
        <a href="{{ route('home') }}#contact" class="btn btn--solid btn--sm">Inquire now</a>
    </div>
</header>

<main>

    {{-- PAGE HERO --}}
    <section class="page-hero" style="--img: url('{{ asset('images/properties-hero.jpg') }}')">
        <div class="page-hero__inner">
            <p class="eyebrow">Properties</p>
            <h1>Curated, never crowded.</h1>
            <p>Choose how you want to work with REM and the filters adapt.</p>
        </div>
    </section>

    {{-- MODE SWITCH --}}
    <section class="modes">
        <div class="modes__grid" role="tablist" aria-label="I am a">
            <button class="mode" role="tab" aria-selected="false" data-mode="owners">
                <h2>Property Owners</h2>
                <p>Sell, rent or hand over management of a property you own.</p>
            </button>
            <button class="mode is-active" role="tab" aria-selected="true" data-mode="buyers">
                <h2>Buyers &amp; Investors</h2>
                <p>Discover purchase, rental and investment opportunities.</p>
            </button>
        </div>
    </section>

    {{-- FILTERS --}}
    <section class="filters" id="filters" data-mode="buyers">
        <form class="filters__grid" id="filterForm" onsubmit="return false">
            <label class="select">
                <select name="location" aria-label="Location">
                    <option value="">Location</option>
                    <option>Skopje</option>
                    <option>Kvarner Bay, Croatia</option>
                </select>
            </label>
            <label class="select">
                <select name="type" aria-label="Property Type">
                    <option value="">Property Type</option>
                    <option>Apartment</option>
                    <option>House</option>
                    <option>Penthouse</option>
                </select>
            </label>
            <label class="select" data-buyers-only>
                <select name="price" aria-label="Price Range">
                    <option value="">Price Range</option>
                    <option>On request</option>
                </select>
            </label>
            <label class="select">
                <select name="beds" aria-label="Bedrooms">
                    <option value="">Bedrooms</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5+</option>
                </select>
            </label>
            <label class="select">
                <select name="size" aria-label="Size (m²)">
                    <option value="">Size (m²)</option>
                    <option value="0-80">Up to 80</option>
                    <option value="80-150">80 to 150</option>
                    <option value="150-300">150 to 300</option>
                    <option value="300-9999">300+</option>
                </select>
            </label>
            <label class="select">
                <select name="deal" aria-label="Sale / Rent">
                    <option value="">Sale / Rent</option>
                    <option>Sale</option>
                    <option>Rent</option>
                </select>
            </label>
            <label class="select" data-buyers-only>
                <select name="invest" aria-label="Investment Opportunity">
                    <option value="">Investment Opportunity</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </label>
            <label class="select">
                <select name="sort" aria-label="Sort">
                    <option value="newest">Sort: Newest</option>
                    <option value="size-desc">Sort: Largest first</option>
                    <option value="size-asc">Sort: Smallest first</option>
                </select>
            </label>

            <div class="filters__actions">
                <button type="submit" class="btn" id="applyFilters">Search</button>
                <button type="reset" class="filters__clear" id="clearFilters">Clear filters</button>
            </div>
        </form>
    </section>

    {{-- LISTINGS --}}
    <section class="listings">
        <div class="listings__grid" id="listings">
            @foreach ($properties as $i => $p)
                <article class="property"
                         data-order="{{ $i }}"
                         data-type="{{ $p['type'] }}"
                         data-region="{{ $p['region'] }}"
                         data-size="{{ $p['size'] }}"
                         data-beds="{{ $p['beds'] }}">
                    <img src="{{ asset('images/properties/' . $p['img']) }}" alt="{{ $p['title'] }}" loading="lazy">
                    <p class="property__meta">{{ $p['type'] }} <span>·</span> On request</p>
                    <h3>{{ $p['title'] }}</h3>
                    <p class="property__facts">{{ $p['place'] }} · {{ $p['size'] }} m² · {{ $p['beds'] }} bedrooms</p>
                    <p class="property__text">{{ $p['text'] }}</p>
                    <a href="{{ route('details', ['id' => $p['id']]) }}" class="card__link">View details →</a>
                </article>
            @endforeach
        </div>
        <p class="listings__empty" id="emptyState" hidden>No properties match these filters. Clear a filter or tell us what you need and we will search for you.</p>
    </section>

    {{-- PRIVATE SEARCH --}}
    <section class="private" style="--img: url('{{ asset('images/properties/duplex-loft.jpg') }}')">
        <div class="private__text">
            <p class="eyebrow eyebrow--line">Private search</p>
            <h2>Looking for something specific?</h2>
            <p>Tell us the location, size and style you have in mind. We’ll match you with a suitable home and share the exact address during inquiry.</p>
            <ul class="private__points">
                <li>Verified listings</li>
                <li>90+ managed locations</li>
                <li>Address on inquiry</li>
            </ul>
        </div>
        <aside class="private__panel">
            <p class="private__label">Tell us what you need</p>
            <a href="{{ route('home') }}#contact" class="btn">Inquire now</a>
            <hr>
            <p class="private__small">Prefer to talk?</p>
            <a href="tel:+38970886624" class="private__phone">+389 70 886 624</a>
        </aside>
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
                <li><a href="{{ route('home') }}#contact">Pricing</a></li>
                <li><a href="{{ route('home') }}#contact">Contact</a></li>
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
<script src="{{ asset('js/properties.js') }}"></script>
<script src="{{ asset('js/pscript.js') }}"></script>
</body>
</html>