<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <x-section-heading eyebrow="Akademik" :title="$title" description="Program studi maritim yang dirancang untuk menjawab kebutuhan industri pelayaran, pelabuhan, dan logistik." />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($programs as $program)
                    <article class="card-surface p-6 sm:p-7 flex flex-col gap-4">
                        <div class="flex items-start justify-between gap-4">
                            <span class="w-12 h-12 rounded-2xl bg-sea-soft text-sea-teal flex items-center justify-center font-mono font-medium text-sm">{{ $program['code'] }}</span>
                            <span class="chip bg-success-container text-on-success-container">Akreditasi {{ $program['accreditation'] }}</span>
                        </div>
                        <div>
                            <p class="text-xs font-semibold tracking-wide uppercase text-outline mb-1">{{ $program['level'] }}</p>
                            <h3 class="font-bold text-xl text-dark-teal leading-snug">{{ $program['name'] }}</h3>
                        </div>
                        <p class="text-sm text-on-surface-variant leading-relaxed">{{ $program['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
