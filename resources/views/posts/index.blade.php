<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <x-section-heading eyebrow="Kabar Kampus" :title="$title" description="Berita terbaru kegiatan kampus dan pengumuman resmi Universitas Maritim Nusantara." />
                    <form method="GET" action="{{ route('posts.index') }}" class="flex flex-wrap items-center gap-2">
                        <label class="sr-only" for="kategori-berita">Kategori</label>
                        <select id="kategori-berita" name="kategori" class="select-field !w-auto min-w-[180px]">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-secondary !py-2.5">Filter</button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($posts as $post)
                    <x-news-card :post="$post" />
                @empty
                    <div class="md:col-span-2 lg:col-span-3 card-surface p-10 text-center text-on-surface-variant">
                        Belum ada berita untuk kategori ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
