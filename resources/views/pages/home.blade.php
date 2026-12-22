<x-layouts.app :title="null">
    {{-- HERO --}}
    @php
        $sliderSlides = collect($slides)->map(fn ($s) => array_merge($s, [
            'image_url' => asset($s['image']),
            'primary_route_url' => route($s['primary_route']),
            'secondary_route_url' => route($s['secondary_route']),
        ]))->values()->all();
    @endphp
    <section class="pt-8 sm:pt-10 pb-10 px-4 sm:px-6 lg:px-8" x-data="heroSlider(@js($sliderSlides))">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-6 flex flex-col gap-6">
                    <div>
                        <span class="chip bg-coral-soft text-on-coral-soft border border-coral/10">
                            <span class="w-1.5 h-1.5 rounded-full bg-coral" aria-hidden="true"></span>
                            <span x-text="slides[current]?.eyebrow">{{ $slides[0]['eyebrow'] }}</span>
                        </span>
                    </div>
                    <div class="space-y-4 min-h-[180px] sm:min-h-[160px]">
                        <h1 class="font-extrabold text-[34px] sm:text-[48px] leading-[1.1] tracking-tight text-dark-teal text-balance" x-text="slides[current]?.title">
                            {{ $slides[0]['title'] }}
                        </h1>
                        <p class="text-base sm:text-lg leading-relaxed text-on-surface-variant max-w-xl text-pretty" x-text="slides[current]?.description">
                            {{ $slides[0]['description'] }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <a :href="slides[current]?.primary_route_url || '{{ route('courses.index') }}'" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5a17.92 17.92 0 0 1-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418"/></svg>
                            <span x-text="slides[current]?.primary_label">{{ $slides[0]['primary_label'] }}</span>
                        </a>
                        <a :href="slides[current]?.secondary_route_url || '{{ route('schedules.index') }}'" class="btn-tertiary">
                            <span x-text="slides[current]?.secondary_label">{{ $slides[0]['secondary_label'] }}</span>
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @foreach($stats as $stat)
                            <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-surface-lowest border border-outline-variant/70 shadow-sm">
                                <span class="w-8 h-8 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center" aria-hidden="true">
                                    @if($stat['icon'] === 'academic')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342"/></svg>
                                    @elseif($stat['icon'] === 'ship')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18h18M5 14l7-9 7 9M12 5v13M7 14h10"/></svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.745 3.745 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                                    @endif
                                </span>
                                <span class="font-mono text-sm font-medium text-dark-teal tabular-nums">{{ $stat['value'] }}</span>
                                <span class="text-xs text-on-surface-variant">{{ $stat['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative bg-surface-lowest p-3 rounded-[28px] shadow-lg border border-outline-variant/60">
                        <div class="relative overflow-hidden rounded-2xl">
                            <img :src="slides[current]?.image_url" src="{{ asset($slides[0]['image']) }}" :alt="slides[current]?.image_alt" alt="{{ $slides[0]['image_alt'] }}" class="w-full h-[320px] sm:h-[420px] object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-teal/25 via-transparent to-transparent pointer-events-none"></div>
                        </div>

                        <div class="absolute bottom-7 left-7 right-7 bg-surface-lowest/95 backdrop-blur rounded-xl px-4 py-3 shadow-md border border-outline-variant/60 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-10 h-10 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-dark-teal truncate" x-text="slides[current]?.caption_title">{{ $slides[0]['caption_title'] }}</p>
                                    <p class="text-xs text-on-surface-variant truncate" x-text="slides[current]?.caption_sub">{{ $slides[0]['caption_sub'] }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click="prev()" class="w-9 h-9 rounded-full border border-outline-variant/70 text-dark-teal hover:bg-sea-soft transition-colors flex items-center justify-center" aria-label="Slide sebelumnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                                </button>
                                <button type="button" @click="next()" class="w-9 h-9 rounded-full border border-outline-variant/70 text-dark-teal hover:bg-sea-soft transition-colors flex items-center justify-center" aria-label="Slide berikutnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-center gap-2 mt-4" aria-label="Indikator slide">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button type="button" @click="go(index)" class="h-2.5 rounded-full transition-all duration-200" :class="current === index ? 'w-8 bg-sea-teal' : 'w-2.5 bg-outline-variant hover:bg-outline'" :aria-label="'Ke slide ' + (index + 1)" :aria-current="current === index ? 'true' : 'false'"></button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="text-surface-low" aria-hidden="true">
        <svg class="wave-divider" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor"><path d="M0,24 C120,48 240,48 360,36 C480,24 600,0 720,8 C840,16 960,48 1080,44 C1200,40 1320,16 1440,24 L1440,48 L0,48 Z"></path></svg>
    </div>

    {{-- SAMBUTAN PIMPINAN --}}
    <section class="bg-surface-low px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-28 h-28 bg-coral/15 rounded-3xl" aria-hidden="true"></div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-sea-teal/10 rounded-full" aria-hidden="true"></div>
                    <img src="{{ asset($leader['photo']) }}" alt="Foto {{ $leader['name'] }}" class="relative w-full h-[420px] object-cover rounded-[28px] shadow-lg border border-outline-variant/50">
                </div>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-5">
                <x-section-heading eyebrow="Sambutan Pimpinan" title="Mengarungi Masa Depan Maritim Indonesia" description="Pesan dari pimpinan Universitas Maritim Nusantara untuk calon taruna, mahasiswa, dan mitra." />
                <blockquote class="text-lg leading-relaxed text-on-surface-variant border-l-4 border-coral pl-5 italic">
                    “{{ $leader['quote'] }}”
                </blockquote>
                <p class="text-base leading-relaxed text-on-surface-variant">{{ $leader['message'] }}</p>
                <div>
                    <p class="font-bold text-dark-teal">{{ $leader['name'] }}</p>
                    <p class="text-sm text-sea-teal font-medium">{{ $leader['role'] }}</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('profile') }}" class="btn-secondary">Kenali Profil Kampus</a>
                </div>
            </div>
        </div>
    </section>

    <div class="text-surface" aria-hidden="true">
        <svg class="wave-divider bg-surface-low" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor"><path d="M0,32 C180,8 300,0 480,16 C660,32 780,56 960,40 C1140,24 1320,0 1440,16 L1440,48 L0,48 Z"></path></svg>
    </div>

    {{-- BERITA & PENGUMUMAN --}}
    <section class="px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10">
                <x-section-heading eyebrow="Kabar Kampus" title="Berita & Pengumuman" description="Informasi terbaru seputar kegiatan akademik, pelayaran, dan pengumuman resmi kampus." />
                <a href="{{ route('posts.index') }}" class="btn-tertiary shrink-0">Lihat Semua Berita</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($news as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
                <div class="flex flex-col gap-5">
                    <div class="card-surface p-6">
                        <div class="flex items-center gap-2 mb-5">
                            <span class="w-9 h-9 rounded-full bg-coral-soft text-coral flex items-center justify-center" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.467a23.849 23.849 0 0 1 0 3.467m0-3.467a23.849 23.849 0 0 0 0 3.467"/></svg>
                            </span>
                            <h3 class="font-bold text-lg text-dark-teal">Pengumuman</h3>
                        </div>
                        <div class="space-y-5">
                            @foreach($announcements as $item)
                                <a href="{{ route('posts.show', $item['slug']) }}" class="block group">
                                    <p class="text-xs text-outline font-medium tabular-nums mb-1">{{ $item['date'] }}</p>
                                    <p class="text-sm font-semibold text-dark-teal group-hover:text-sea-teal transition-colors leading-snug">{{ $item['title'] }}</p>
                                </a>
                                @if(! $loop->last)
                                    <div class="border-t border-outline-variant/50"></div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-sea-teal rounded-2xl p-6 text-white">
                        <p class="text-xs font-semibold tracking-wide uppercase text-white/70 mb-2">Layanan Cepat</p>
                        <h3 class="font-bold text-xl leading-snug mb-2">Butuh informasi pelatihan?</h3>
                        <p class="text-sm text-white/80 leading-relaxed mb-5">Lihat katalog pelatihan bahari dan jadwal kapal latih terbaru.</p>
                        <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 bg-white text-dark-teal px-5 py-2.5 rounded-full text-sm font-semibold hover:bg-sea-soft transition-colors">
                            Jelajahi Pelatihan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- PELATIHAN BAHARI UNGGULAN --}}
    <section class="bg-surface-low px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10">
                <x-section-heading eyebrow="Pelatihan Bahari" title="Program Pelatihan Unggulan" description="Tingkatkan kompetensi maritim melalui pelatihan praktis yang dirancang sesuai kebutuhan industri pelayaran." />
                <a href="{{ route('courses.index') }}" class="btn-tertiary shrink-0">Lihat Semua Pelatihan</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($featuredCourses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
        </div>
    </section>

    <div class="text-surface" aria-hidden="true">
        <svg class="wave-divider bg-surface-low" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor"><path d="M0,16 C160,40 320,48 480,32 C640,16 800,0 960,16 C1120,32 1280,48 1440,32 L1440,48 L0,48 Z"></path></svg>
    </div>

    {{-- JADWAL KAPAL LATIH TERDEKAT --}}
    <section class="px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10">
                <x-section-heading eyebrow="Armada Latih" title="Jadwal Kapal Latih Terdekat" description="Pantau rencana pelayaran praktik taruna dan ikuti pergerakan kapal latih secara langsung." />
                <a href="{{ route('schedules.index') }}" class="btn-tertiary shrink-0">Lihat Semua Jadwal</a>
            </div>

            <div class="card-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left">
                        <thead class="bg-surface-low border-b border-outline-variant/60">
                            <tr>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Kapal</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Pelatihan / Tujuan</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Berangkat</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Kembali</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Status</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/50">
                            @forelse($upcomingSchedules as $schedule)
                                <tr class="hover:bg-surface-low/60 transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-sm text-dark-teal">{{ $schedule['ship_name'] }}</p>
                                        <p class="text-xs text-outline font-mono tabular-nums mt-0.5">{{ $schedule['ship_code'] }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="text-sm text-dark-teal font-medium">{{ $schedule['course_title'] }}</p>
                                        <p class="text-xs text-on-surface-variant mt-0.5">{{ $schedule['departure_port'] }} → {{ $schedule['destination'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['departure_date_label'] }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['return_date_label'] }}</td>
                                    <td class="px-5 py-4">
                                        <x-schedule-status-badge :status="$schedule['status']" />
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($schedule['status'] === 'berlayar')
                                            <a href="{{ route('tracking.index', ['kapal' => $schedule['ship_slug']]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">
                                                <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse" aria-hidden="true"></span>
                                                Lacak kapal
                                            </a>
                                        @else
                                            <span class="text-sm text-outline">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada jadwal terdekat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA PELACAKAN --}}
    <section class="px-4 sm:px-6 lg:px-8 pb-4">
        <div class="max-w-7xl mx-auto bg-dark-teal rounded-[28px] p-8 sm:p-10 lg:p-12 text-white relative overflow-hidden">
            <div class="absolute right-0 top-0 w-72 h-72 bg-sea-teal/20 rounded-full -translate-y-1/3 translate-x-1/4" aria-hidden="true"></div>
            <div class="absolute left-10 bottom-0 w-40 h-40 bg-coral/10 rounded-full translate-y-1/3" aria-hidden="true"></div>
            <div class="relative flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold text-coral mb-2">Pelacakan Kapal Latih</p>
                    <h2 class="font-bold text-2xl sm:text-[36px] leading-tight tracking-tight mb-3">Pantau Posisi Armada Latih Secara Langsung</h2>
                    <p class="text-white/75 leading-relaxed">Lihat posisi kapal latih di peta interaktif, lengkap dengan jejak rute, informasi kecepatan, dan status pelayaran.</p>
                </div>
                <a href="{{ route('tracking.index') }}" class="btn-primary shrink-0">
                    Buka Peta Pelacakan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
