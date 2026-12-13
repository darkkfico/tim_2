<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Properties — Curated, never crowded. | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Properties CSS --}}
    <link rel="stylesheet" href="{{ asset('css/properties.css') }}">
</head>
<body class="rem-prp-body">

    @php
        $ownerCards =$ownerCards ?? [
            [
                'eyebrow'   => 'SELL',
                'title'     => 'Sell your property',
                'price'     => 'Listing and presentation',
                'summary'   => 'Photography, listing strategy, buyer screening and negotiation.',
                'image'     => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Handing over keys for property sale',
                'service'   => 'Selling Plots & Properties',
                'url'       => url('/services/selling-plots-and-properties'),
            ],
            [
                'eyebrow'   => 'SHORT-TERM',
                'title'     => 'Rent it short-term',
                'price'     => 'You keep 70% of every booking',
                'summary'   => 'Listings, guests and turnover handled by REM.',
                'image'     => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Double-height loft apartment for short-term stays',
                'service'   => 'Short-Term Rental Management',
                'url'       => url('/services/short-term-rental-management'),
            ],
            [
                'eyebrow'   => 'LONG-TERM',
                'title'     => 'Rent it long-term',
                'price'     => 'Fixed €50 per month',
                'summary'   => 'Tenant communication, rent collection and repairs.',
                'image'     => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Bright living room with arched windows for long-term rent',
                'service'   => 'Long-Term Rent Management',
                'url'       => url('/services/unoccupied-property-management'),
            ],
            [
                'eyebrow'   => 'MANAGEMENT',
                'title'     => "Managed while you're away",
                'price'     => '€25 per month',
                'summary'   => 'Inspections, cleaning and maintenance coordination.',
                'image'     => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Modern residence exterior and courtyard',
                'service'   => 'Unoccupied Property Management',
                'url'       => url('/services/unoccupied-property-management'),
            ],
            [
                'eyebrow'   => 'FURNISHING',
                'title'     => 'Furnish or renovate first',
                'price'     => 'Scope-based quote',
                'summary'   => 'Coordinated from design direction to delivery.',
                'image'     => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Furnished living room with fireplace and warm tones',
                'service'   => 'Furnishing / Renovating',
                'url'       => url('/services/furnishing-renovating'),
            ],
            [
                'eyebrow'   => 'CLEANING',
                'title'     => 'Keep it immaculate',
                'price'     => 'From €100 per month in Centar',
                'summary'   => 'Regular, deep and turnover cleaning by vetted teams.',
                'image'     => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1000&q=85',
                'alt'       => 'Clean bathroom with freestanding tub and natural light',
                'service'   => 'Cleaning Services',
                'url'       => url('/services/cleaning-services'),
            ],
        ];

        $listings =$listings ?? [
            [
                'id'        => 1,
                'intent'    => 'Buy',
                'location'  => 'Centar, Skopje',
                'type'      => 'Apartment',
                'bedrooms'  => '2',
                'size'      => '78 m²',
                'title'     => 'Centar Residence — Bright 2BR with Balcony',
                'price'     => '€168,000',
                'image'     => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'id'        => 2,
                'intent'    => 'Rent',
                'location'  => 'Debar Maalo, Skopje',
                'type'      => 'Penthouse',
                'bedrooms'  => '3',
                'size'      => '124 m²',
                'title'     => 'Debar Maalo Duplex — Terraced Living',
                'price'     => '€1,150 / mo',
                'image'     => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'id'        => 3,
                'intent'    => 'Invest',
                'location'  => 'Aerodrom, Skopje',
                'type'      => 'Apartment',
                'bedrooms'  => '1',
                'size'      => '52 m²',
                'title'     => 'Turnkey Short-Term Rental Suite',
                'price'     => '€94,500',
                'image'     => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=85',
            ],
        ];