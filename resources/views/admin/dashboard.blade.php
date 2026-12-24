@extends('components.admin.layout')

@section('title', 'Dashboard Admin')
@section('eyebrow', 'Ringkasan')
@section('heading', 'Ringkasan Portal Maritim')
@section('subheading', 'Pemantauan harian berita kampus, pendaftaran pelatihan bahari, dan operasional kapal latih.')

@section('header_actions')
    <a href="{{ route('home') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Portal Publik</a>
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-gutter-lg">
        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita Terbit</span>
                <span class="w-9 h-9 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['published_posts'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Publikasi berita aktif</span>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Pengumuman</span>
                <span class="w-9 h-9 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['published_announcements'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Pengumuman terbit</span>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Pelatihan Aktif</span>
                <span class="w-9 h-9 rounded-full bg-coral-soft text-on-coral-soft flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">workspace_premium</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['active_courses'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Program pelatihan bahari</span>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Jadwal Mendatang</span>
                <span class="w-9 h-9 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_month</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['upcoming_schedules'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Belum lewat</span>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Kapal Aktif</span>
                <span class="w-9 h-9 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">directions_boat</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['active_ships'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Siap operasi</span>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-md text-light-on-surface-variant">Pengguna</span>
                <span class="w-9 h-9 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">group</span>
                </span>
            </div>
            <p class="font-headline text-headline-md text-dark-teal tabular-nums">{{ $metrics['total_users'] }}</p>
            <span class="font-body text-body-sm text-light-on-surface-variant">Admin & editor</span>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-7 bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-md">
                <h2 class="font-headline text-title-lg text-dark-teal">Keberangkatan Kapal Latih Terdekat</h2>
                <a href="{{ route('admin.schedules.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola Jadwal</a>
            </div>
            <div class="divide-y divide-light-outline-variant/50">
                @forelse ($upcomingSchedules as $schedule)
                    <div class="py-3 flex items-center justify-between gap-gutter-md">
                        <div>
                            <p class="font-title text-title-md text-dark-teal">{{ $schedule->trainingShip?->name ?? 'Kapal' }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                {{ $schedule->departure_port }} → {{ $schedule->destination }} · {{ $schedule->maritimeCourse?->title ?? '-' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="font-mono text-mono-md tabular-nums text-dark-teal">{{ $schedule->departure_date?->format('d M Y') }}</span>
                            <p class="font-label text-label-sm text-light-on-surface-variant capitalize">{{ $schedule->status }}</p>
                        </div>
                    </div>
                @empty
                    <p class="py-6 font-body text-body-md text-light-on-surface-variant">Belum ada jadwal mendatang.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-md">
                <h2 class="font-headline text-title-lg text-dark-teal">Berita Terbaru</h2>
                <a href="{{ route('admin.posts.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola Berita</a>
            </div>
            <div class="flex flex-col gap-gutter-md">
                @forelse ($latestPosts as $post)
                    <div class="flex items-start gap-gutter-sm">
                        @php $isPublished = $post->published_at !== null && $post->published_at->lessThanOrEqualTo(now()); @endphp
                        <span class="mt-1 w-2 h-2 rounded-full {{ $isPublished ? 'bg-success' : 'bg-warning' }} shrink-0"></span>
                        <div>
                            <p class="font-title text-body-md text-dark-teal">{{ $post->title }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                {{ $isPublished ? 'Terbit' : 'Draf' }} · {{ $post->published_at?->format('d M Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
