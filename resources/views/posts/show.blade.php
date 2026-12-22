<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    Kembali ke daftar berita
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <article class="lg:col-span-8 card-surface overflow-hidden">
                    <img src="{{ asset($post['image']) }}" alt="{{ $post['title'] }}" class="w-full h-[280px] sm:h-[420px] object-cover">
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="chip {{ $post['category'] === 'Pengumuman' ? 'bg-coral-soft text-on-coral-soft' : 'bg-sea-soft text-on-sea-soft' }}">{{ $post['category'] }}</span>
                            <time class="text-sm text-outline tabular-nums" datetime="{{ $post['date_iso'] }}">{{ $post['date'] }}</time>
                            <span class="text-sm text-outline">Oleh {{ $post['author'] }}</span>
                        </div>
                        <h1 class="font-bold text-3xl sm:text-[40px] leading-tight tracking-tight text-dark-teal text-balance mb-6">{{ $post['title'] }}</h1>
                        <div class="space-y-4 text-on-surface-variant leading-relaxed">
                            @foreach($post['body'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </article>

                <aside class="lg:col-span-4 space-y-6">
                    <div class="card-surface p-6">
                        <h2 class="font-bold text-lg text-dark-teal mb-4">Berita Lainnya</h2>
                        <div class="space-y-5">
                            @foreach($related as $item)
                                <a href="{{ route('posts.show', $item['slug']) }}" class="flex gap-4 group">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="w-20 h-20 rounded-xl object-cover shrink-0" loading="lazy">
                                    <div class="min-w-0">
                                        <p class="text-xs text-outline tabular-nums mb-1">{{ $item['date'] }}</p>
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
