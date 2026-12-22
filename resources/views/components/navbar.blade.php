@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'route' => 'study-programs', 'active' => request()->routeIs('study-programs')],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
        ['label' => 'Berita', 'route' => 'posts.index', 'active' => request()->routeIs('posts.*')],
        ['label' => 'Pelatihan Bahari', 'route' => 'courses.index', 'active' => request()->routeIs('courses.*')],
        ['label' => 'Jadwal Kapal', 'route' => 'schedules.index', 'active' => request()->routeIs('schedules.*')],
        ['label' => 'Pelacakan Kapal', 'route' => 'tracking.index', 'active' => request()->routeIs('tracking.*')],
    ];
@endphp
<header class="sticky top-4 z-50 px-4 sm:px-6 lg:px-8" x-data="mobileNav()">
    <nav aria-label="Navigasi utama" class="max-w-7xl mx-auto bg-surface-lowest/95 backdrop-blur rounded-full px-4 sm:px-6 py-3 shadow-md border border-outline-variant/70 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <span class="w-10 h-10 rounded-full bg-sea-teal text-white flex items-center justify-center shadow-sm" aria-hidden="true">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18h18"/><path d="M5 14l7-9 7 9"/><path d="M12 5v13"/><path d="M7 14h10"/>
                </svg>
            </span>
            <span class="flex flex-col">
                <span class="font-bold text-base text-dark-teal leading-tight tracking-tight">Universitas Maritim Nusantara</span>
                <span class="text-[11px] font-semibold text-sea-teal tracking-wide">Portal Akademik &amp; Kepelautan</span>
            </span>
        </a>

        <div class="hidden xl:flex items-center gap-1 bg-surface-low rounded-full p-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @if($item['active']) aria-current="page" @endif
                   class="px-3 py-2 rounded-full text-[13px] font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-sea-teal text-white' : 'text-on-surface-variant hover:text-dark-teal hover:bg-sea-soft/70' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('courses.index') }}" class="hidden sm:inline-flex btn-primary !px-4 !py-2 !text-[13px]">Daftar Pelatihan</a>
            <button type="button" class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-full text-dark-teal hover:bg-sea-soft transition-colors"
                    @click="toggle()" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu navigasi">
                <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-show="open" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </nav>

    <div id="menu-mobile" x-show="open" x-cloak x-transition.origin.top @click.outside="close()" @keydown.escape.window="close()"
         class="xl:hidden max-w-7xl mx-auto mt-2 bg-surface-lowest rounded-2xl border border-outline-variant/70 shadow-lg p-3">
        <div class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   @click="close()"
                   @if($item['active']) aria-current="page" @endif
                   class="px-4 py-3 rounded-xl text-sm font-semibold transition-colors {{ $item['active'] ? 'bg-sea-teal text-white' : 'text-on-surface-variant hover:bg-sea-soft hover:text-dark-teal' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('courses.index') }}" class="sm:hidden mt-2 btn-primary w-full">Daftar Pelatihan</a>
        </div>
    </div>
</header>
