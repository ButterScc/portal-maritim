<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <x-section-heading eyebrow="Pusat Pelatihan" :title="$title" description="Temukan pelatihan maritim untuk meningkatkan kompetensi keselamatan, navigasi, teknik, dan logistik pelabuhan." />
                    <form method="GET" action="{{ route('courses.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                        <label class="sr-only" for="q">Cari pelatihan</label>
                        <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari pelatihan..." class="input-field sm:w-64">
                        <label class="sr-only" for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="select-field sm:w-48">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" @selected($activeCategory === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-secondary !py-2.5">Cari</button>
                    </form>
                </div>
            </div>

            @if($search !== '' || $activeCategory)
                <div class="mb-6 flex items-center justify-between gap-4 flex-wrap">
                    <p class="text-sm text-on-surface-variant">
                        Menampilkan hasil
                        @if($search !== '') untuk <span class="font-semibold text-dark-teal">"{{ $search }}"</span>@endif
                        @if($activeCategory) pada kategori <span class="font-semibold text-dark-teal">{{ $activeCategory }}</span>@endif
                        <span class="text-outline">({{ $courses->total() }} pelatihan)</span>
                    </p>
                    <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">Reset filter</a>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($courses as $course)
                    <x-course-card :course="$course" />
                @empty
                    <div class="md:col-span-2 lg:col-span-3 card-surface p-10 text-center">
                        <p class="font-semibold text-dark-teal mb-1">Pelatihan tidak ditemukan</p>
                        <p class="text-sm text-on-surface-variant">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
