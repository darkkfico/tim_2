<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service II — 3D Rendering &amp; Visualization | REM Real Estate Management</title>

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Custom REM Service II CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sv2.css') }}">
</head>
<body class="rem-sv2-body">

    @php
        $includesList =$includes ?? [
            'Photorealistic 3D renders of each key room',
            'Layout and furniture placement tested before purchase',
            'Material, colour, and finish options compared side by side',
            'Revision rounds until the concept is approved',
            'Renders double as marketing visuals',
            'Shortlist and shopping plan ready for execution',
        ];

        $benefitsList =$benefits ?? [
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

        $stepsList =$steps ?? [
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
         1. HEADER + HERO SECTION (src1.jpg)
    ====================================================================== --}}
    <section class="rem-sv2-hero">
        <div class="rem-sv2-hero-overlay"></div>

        <header class="rem-sv2-navbar">
            <div class="rem-sv2-container rem-sv2-nav-inner">
                <a href="{{ url('/') }}" class="rem-sv2-logo" aria-label="REM Real Estate Management">
                    <span class="rem-sv2-logo-main">REM</span>
                    <span class="rem-sv2-logo-sub">REAL ESTATE MANAGEMENT</span>
                </a>

                <nav class="rem-sv2-nav-links" id="remSv2NavLinks">
                    <a href="{{ url('/about') }}" class="rem-sv2-nav-link">About Us</a>
                    <a href="{{ url('/properties') }}" class="rem-sv2-nav-link">Properties</a>
                    <a href="{{ url('/services') }}" class="rem-sv2-nav-link is-active">Services</a>
                    <a href="{{ url('/pricing') }}" class="rem-sv2-nav-link">Pricing</a>
                    <a href="{{ url('/contact') }}" class="rem-sv2-nav-link">Contact</a>
                </nav>

                <div class="rem-sv2