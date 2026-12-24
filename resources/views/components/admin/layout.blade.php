<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Universitas Maritim Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex">

@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $nav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'show' => true],
        ['label' => 'Kelola Berita', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*', 'show' => true],
        ['label' => 'Kelola Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*', 'show' => true],
        ['label' => 'Pelatihan Bahari', 'icon' => 'workspace_premium', 'route' => 'admin.courses.index', 'active' => 'admin.courses.*', 'show' => true],
        ['label' => 'Jadwal Kapal Latih', 'icon' => 'directions_boat', 'route' => 'admin.schedules.index', 'active' => 'admin.schedules.*', 'show' => true],
        ['label' => 'Hero Slider', 'icon' => 'view_carousel', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*', 'show' => $isAdmin],
        ['label' => 'Sambutan & Visi Misi', 'icon' => 'description', 'route' => 'admin.pages.index', 'active' => 'admin.pages.*', 'show' => $isAdmin],
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'show' => $isAdmin],
        ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'show' => $isAdmin],
        ['label' => 'Kapal Latih', 'icon' => 'sailing', 'route' => 'admin.training-ships.index', 'active' => 'admin.training-ships.*', 'show' => $isAdmin],
        ['label' => 'Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'show' => $isAdmin],
    ];
    $initials = collect(preg_split('/\s+/', trim((string) ($user?->name ?? 'U')), -1, PREG_SPLIT_NO_EMPTY))
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<aside class="w-64 shrink-0 bg-light-surface-container-lowest border-r border-light-outline-variant/70 min-h-screen flex flex-col justify-between p-gutter-lg">
    <div class="flex flex-col gap-gutter-xl">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-full bg-sea-teal text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">sailing</span>
            </span>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-dark-teal leading-tight">UMN Admin</span>
                <span class="font-label text-label-sm text-light-primary">Panel Akademik</span>
            </div>
        </a>

        <nav aria-label="Menu Admin" class="flex flex-col gap-1">
            @foreach ($nav as $item)
                @if ($item['show'])
                    @php $active = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors {{ $active ? 'bg-sea-soft text-on-sea-soft' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-dark-teal' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="pt-gutter-md border-t border-light-outline-variant/60 flex flex-col gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-coral-soft text-on-coral-soft font-label flex items-center justify-center text-label-md">{{ $initials }}</span>
            <div class="min-w-0">
                <p class="font-title text-body-md text-dark-teal font-semibold truncate">{{ $user?->name }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant capitalize">{{ $user?->role }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-error hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>

<main class="flex-1 p-gutter-xl flex flex-col gap-gutter-xl min-w-0">
    <header class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <p class="font-label text-label-md text-light-primary uppercase tracking-wide">@yield('eyebrow', 'Panel Admin')</p>
            <h1 class="font-headline text-headline-lg text-dark-teal">@yield('heading')</h1>
            @hasSection('subheading')
                <p class="font-body text-body-md text-light-on-surface-variant mt-1">@yield('subheading')</p>
            @endif
        </div>
        <div class="flex items-center gap-gutter-sm">
            @yield('header_actions')
        </div>
    </header>

    @if (session('status'))
        <div class="rounded-md border border-success/30 bg-success-container text-on-success-container px-gutter-md py-3 font-body text-body-md">
            {{ session('status') }}
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>
