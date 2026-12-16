<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'INTERN UNAMA TOURNAMENT 2026 — Universitas Dinamika Bangsa')</title>
    <meta name="description" content="Turnamen Internal Universitas Dinamika Bangsa (UNAMA) 2026 — Futsal & Mobile Legends: Bang Bang. Satu Kampus, Satu Semangat, Raih Kemenangan!">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,700;0,800;1,700;1,800;1,900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="arena-bg min-h-screen flex flex-col font-sans text-white antialiased selection:bg-[#E50914] selection:text-white">
    {{-- Ambient Stadium Crowd Silhouette at Bottom --}}
    <div class="pointer-events-none fixed inset-x-0 bottom-0 h-40 z-0 opacity-15 bg-[radial-gradient(ellipse_at_bottom,rgba(229,9,20,0.25),transparent_70%)]"></div>

    <div class="relative z-10 flex flex-col min-h-screen">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
