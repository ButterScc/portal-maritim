<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Portal resmi Universitas Maritim Nusantara — pusat informasi akademik, pelatihan bahari, dan pelacakan kapal latih.' }}">
    <title>{{ isset($title) ? $title . ' — Universitas Maritim Nusantara' : 'Universitas Maritim Nusantara' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[100] focus:bg-surface-lowest focus:text-dark-teal focus:px-4 focus:py-2 focus:rounded-lg focus:shadow">Lewati ke konten utama</a>
    <x-navbar />
    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>
    <x-footer />
    @stack('scripts')
</body>
</html>
