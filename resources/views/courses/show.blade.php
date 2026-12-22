<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    Kembali ke daftar pelatihan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <article class="lg:col-span-8 card-surface overflow-hidden">
                    <img src="{{ asset($course['image']) }}" alt="{{ $course['title'] }}" class="w-full h-[280px] sm:h-[420px] object-cover">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="chip bg-sea-soft text-on-sea-soft">{{ $course['category'] }}</span>
                            <span class="inline-flex items-center gap-1.5 text-sm text-on-surface-variant">
                                <svg class="w-4 h-4 text-sea-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                <span class="tabular-nums font-medium">{{ $course['duration_days'] }}</span> hari
                            </span>
                        </div>
                        <h1 class="font-bold text-3xl sm:text-[40px] leading-tight tracking-tight text-dark-teal text-balance mb-5">{{ $course['title'] }}</h1>
                        <p class="text-on-surface-variant leading-relaxed mb-8">{{ $course['description'] }}</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-surface-low rounded-2xl p-5 border border-outline-variant/50">
                                <p class="text-xs font-semibold tracking-wide uppercase text-outline mb-2">Durasi</p>
                                <p class="font-semibold text-dark-teal tabular-nums">{{ $course['duration_days'] }} hari</p>
                            </div>
                            <div class="bg-surface-low rounded-2xl p-5 border border-outline-variant/50">
                                <p class="text-xs font-semibold tracking-wide uppercase text-outline mb-2">Kategori</p>
                                <p class="font-semibold text-dark-teal">{{ $course['category'] }}</p>
                            </div>
                        </div>

                        <div class="mt-6 bg-coral-soft/50 rounded-2xl p-5 border border-coral/10">
                            <p class="text-xs font-semibold tracking-wide uppercase text-on-coral-soft mb-2">Persyaratan</p>
                            <p class="text-sm text-on-surface leading-relaxed">{{ $course['requirements'] }}</p>
                        </div>
                    </div>
                </article>

                <aside class="lg:col-span-4 space-y-6">
                    <div class="bg-dark-teal rounded-2xl p-6 text-white">
                        <p class="text-xs font-semibold tracking-wide uppercase text-white/70 mb-2">Informasi Pendaftaran</p>
                        <h2 class="font-bold text-xl mb-2">Tertarik mengikuti pelatihan ini?</h2>
                        <p class="text-sm text-white/75 leading-relaxed mb-5">Hubungi layanan informasi kampus untuk jadwal kelas, kuota, dan persyaratan pendaftaran.</p>
                        <p class="text-sm text-white/90 font-medium">(021) 550-2026</p>
                        <p class="text-sm text-white/75">informasi@maritimnusantara.ac.id</p>
                    </div>

                    <div class="card-surface p-6">
                        <h2 class="font-bold text-lg text-dark-teal mb-4">Pelatihan Lainnya</h2>
                        <div class="space-y-4">
                            @foreach($related as $item)
                                <a href="{{ route('courses.show', $item['slug']) }}" class="flex gap-4 group">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="w-20 h-20 rounded-xl object-cover shrink-0" loading="lazy">
                                    <div class="min-w-0">
                                        <p class="text-xs text-outline mb-1">{{ $item['category'] }}</p>
                                        <p class="text-sm font-semibold text-dark-teal group-hover:text-sea-teal transition-colors leading-snug">{{ $item['title'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.app>
