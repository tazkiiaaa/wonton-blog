<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Standard SEO Meta Tags -->
    <title>@yield('title', 'Wonton Chili Oil — Kedai Wonton Premium & Chili Oil')</title>
    <meta name="description" content="@yield('meta_description', 'Nikmati kelezatan wonton premium dengan paduan pedas gurih chili oil buatan rumah yang otentik. Dibuat segar setiap hari dengan resep warisan keluarga.')">
    <meta name="keywords" content="@yield('meta_keywords', 'wonton, chili oil, wonton chili oil, wonton premium, wonton pedas, kuliner sragen, resep wonton')">
    <meta name="author" content="Wonton Chili Oil">
    <meta name="robots" content="index, follow">

    <!-- Open Graph (OG) Meta Tags for Social Media (Facebook, WhatsApp, LinkedIn, etc.) -->
    <meta property="og:title" content="@yield('title', 'Wonton Chili Oil — Kedai Wonton Premium & Chili Oil')">
    <meta property="og:description" content="@yield('meta_description', 'Nikmati kelezatan wonton premium dengan paduan pedas gurih chili oil buatan rumah yang otentik. Dibuat segar setiap hari dengan resep warisan keluarga.')">
    <meta property="og:image" content="@yield('og_image', asset('images/hero_wonton_chili.webp'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Wonton Chili Oil">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Wonton Chili Oil — Kedai Wonton Premium & Chili Oil')">
    <meta name="twitter:description" content="@yield('meta_description', 'Nikmati kelezatan wonton premium dengan paduan pedas gurih chili oil buatan rumah yang otentik. Dibuat segar setiap hari dengan resep warisan keluarga.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero_wonton_chili.webp'))">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-charcoal-grey bg-warm-cream min-h-screen flex flex-col">
    <!-- Navbar -->
    <x-navbar />

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <x-footer />
</body>
</html>
