<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <x-section-heading eyebrow="Kampus & Armada" :title="$title" description="Fasilitas pembelajaran dan praktik yang mendukung pengalaman maritim nyata bagi taruna." />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($facilities as $facility)
                    <article class="card-surface overflow-hidden flex flex-col h-full">
                        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['name'] }}" class="w-full h-52 object-cover" loading="lazy">
                        <div class="p-6 flex flex-col gap-3">
                            <div class="w-10 h-10 rounded-xl bg-sea-soft text-sea-teal flex items-center justify-center" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                            </div>
                            <h3 class="font-bold text-lg text-dark-teal">{{ $facility['name'] }}</h3>
                            <p class="text-sm text-on-surface-variant leading-relaxed">{{ $facility['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
