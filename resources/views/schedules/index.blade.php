<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                    <x-section-heading eyebrow="Armada Latih" :title="$title" description="Jadwal pelayaran praktik kapal latih Universitas Maritim Nusantara. Pantau status pelayaran dan rute latihan taruna." />
                    <form method="GET" action="{{ route('schedules.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                        <label class="sr-only" for="status">Status</label>
                        <select id="status" name="status" class="select-field sm:w-44">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label class="sr-only" for="kapal">Kapal</label>
                        <select id="kapal" name="kapal" class="select-field sm:w-56">
                            <option value="">Semua Kapal</option>
                            @foreach($ships as $ship)
                                <option value="{{ $ship['slug'] }}" @selected($activeShip === $ship['slug'])>{{ $ship['name'] }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-secondary !py-2.5">Filter</button>
                    </form>
                </div>
            </div>

            @if($activeStatus || $activeShip)
                <div class="mb-6 flex items-center justify-between gap-4 flex-wrap">
                    <p class="text-sm text-on-surface-variant">
                        Filter aktif:
                        @if($activeStatus) <span class="font-semibold text-dark-teal">{{ $statuses[$activeStatus] ?? $activeStatus }}</span>@endif
                        @if($activeStatus && $activeShip) <span class="text-outline">•</span> @endif
                        @if($activeShip) <span class="font-semibold text-dark-teal">{{ collect($ships)->firstWhere('slug', $activeShip)['name'] ?? $activeShip }}</span>@endif
                        <span class="text-outline">({{ $schedules->total() }} jadwal)</span>
                    </p>
                    <a href="{{ route('schedules.index') }}" class="text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">Reset filter</a>
                </div>
            @endif

            <div class="card-surface overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[980px] text-left">
                        <thead class="bg-surface-low border-b border-outline-variant/60">
                            <tr>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Kapal</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Pelatihan</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Rute</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Berangkat</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Kembali</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Kuota</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Status</th>
                                <th class="px-5 py-4 text-xs font-semibold tracking-wide text-on-surface-variant uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/50">
                            @forelse($schedules as $schedule)
                                <tr class="hover:bg-surface-low/60 transition-colors align-top">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-sm text-dark-teal">{{ $schedule['ship_name'] }}</p>
                                        <p class="text-xs text-outline font-mono tabular-nums mt-0.5">{{ $schedule['ship_code'] }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="text-sm text-dark-teal font-medium">{{ $schedule['course_title'] }}</p>
                                        <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">{{ $schedule['notes'] }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="text-sm text-dark-teal">{{ $schedule['departure_port'] }}</p>
                                        <p class="text-xs text-on-surface-variant mt-0.5">→ {{ $schedule['destination'] }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['departure_date_label'] }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums whitespace-nowrap">{{ $schedule['return_date_label'] }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums">{{ $schedule['quota'] }}</td>
                                    <td class="px-5 py-4">
                                        <x-schedule-status-badge :status="$schedule['status']" />
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($schedule['status'] === 'berlayar')
                                            <a href="{{ route('tracking.index', ['kapal' => $schedule['ship_slug']]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors whitespace-nowrap">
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
                                    <td colspan="8" class="px-5 py-12 text-center">
                                        <p class="font-semibold text-dark-teal mb-1">Tidak ada jadwal yang cocok</p>
                                        <p class="text-sm text-on-surface-variant">Ubah filter status atau kapal untuk melihat jadwal lain.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-10">
                {{ $schedules->links() }}
            </div>
        </div>
    </section>
</x-layouts.app>
