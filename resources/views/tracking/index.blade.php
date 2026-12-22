<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <x-section-heading eyebrow="Armada Latih" :title="$title" description="Pantau posisi kapal latih Universitas Maritim Nusantara pada peta interaktif. Gunakan panel kapal untuk fokus ke armada yang dipilih." />
                    <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-lowest border border-outline-variant/60">
                            <span class="w-2 h-2 rounded-full bg-success animate-pulse" aria-hidden="true"></span>
                            Data contoh posisi kapal
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                <div class="xl:col-span-8">
                    <div id="map-wrap" class="card-surface overflow-hidden">
                        <div class="px-5 py-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-bold text-dark-teal">Peta Posisi Kapal</h2>
                                <p class="text-xs text-on-surface-variant mt-0.5">Lapisan: peta jalan, satelit, dan peta laut (OpenSeaMap).</p>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                                <span class="inline-flex items-center gap-2"><span class="w-4 h-0.5 bg-coral inline-block rounded"></span>Jejak rute</span>
                                <span class="inline-flex items-center gap-2"><span class="w-4 h-0.5 bg-outline inline-block rounded border-b border-dashed border-outline"></span>Rencana rute</span>
                            </div>
                        </div>
                        <div id="ship-map"
                             class="h-[420px] sm:h-[560px] w-full bg-surface-container"
                             data-ships='@json($mapPayload)'
                             aria-label="Peta pelacakan kapal latih"
                             role="application">
                        </div>
                        <div class="px-5 py-3 border-t border-outline-variant/60 bg-surface-low/50 flex flex-wrap items-center justify-between gap-3 text-xs text-on-surface-variant">
                            <p>Atribusi: &copy; OpenStreetMap kontributor, Citra &copy; Esri, Peta laut &copy; OpenSeaMap kontributor.</p>
                            <p class="tabular-nums">Koordinat perairan Indonesia</p>
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-4">
                    <div class="card-surface p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="font-bold text-lg text-dark-teal">Daftar Kapal</h2>
                            <span class="chip bg-sea-soft text-on-sea-soft tabular-nums">{{ count($ships) }} kapal</span>
                        </div>
                        <div class="space-y-3">
                            @foreach($ships as $ship)
                                @php $isSelected = $selected === $ship['slug']; @endphp
                                <button type="button"
                                        data-ship-focus="{{ $ship['slug'] }}"
                                        class="w-full text-left rounded-2xl border border-outline-variant/60 p-4 hover:bg-surface-low transition-colors {{ $isSelected ? 'ring-2 ring-sea-teal bg-sea-soft/60' : 'bg-surface-lowest' }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-dark-teal leading-snug">{{ $ship['name'] }}</p>
                                            <p class="text-xs text-outline font-mono tabular-nums mt-0.5">{{ $ship['code'] }}</p>
                                        </div>
                                        <span class="chip {{ $ship['position']['speed_knots'] > 0 ? 'bg-success-container text-on-success-container' : 'bg-surface-container text-on-surface-variant' }}">
                                            <span class="w-1.5 h-1.5 rounded-full bg-current {{ $ship['position']['speed_knots'] > 0 ? 'animate-pulse' : '' }}" aria-hidden="true"></span>
                                            {{ $ship['position']['speed_knots'] > 0 ? 'Bergerak' : 'Sandar' }}
                                        </span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <p class="text-outline">Kecepatan</p>
                                            <p class="font-medium text-dark-teal tabular-nums">{{ number_format($ship['position']['speed_knots'], 1) }} knot</p>
                                        </div>
                                        <div>
                                            <p class="text-outline">Arah</p>
                                            <p class="font-medium text-dark-teal tabular-nums">{{ $ship['position']['heading'] }}°</p>
                                        </div>
                                        <div class="col-span-2">
                                            <p class="text-outline">Pembaruan</p>
                                            <p class="font-medium text-dark-teal">{{ $ship['position']['recorded_at_label'] }}</p>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                        <p class="mt-4 text-xs text-on-surface-variant leading-relaxed">
                            Klik kartu kapal untuk memusatkan peta dan membuka informasi posisi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
