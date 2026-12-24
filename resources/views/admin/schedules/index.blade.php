@extends('components.admin.layout')

@section('title', 'Kelola Jadwal Kapal Latih')
@section('eyebrow', 'Operasional Armada')
@section('heading', 'Kelola Jadwal Kapal Latih')
@section('subheading', 'Atur pelayaran praktik taruna, kapal, pelatihan, kuota, dan status pelayaran.')

@section('header_actions')
    <a href="{{ route('schedules.index') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Jadwal Publik</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Jadwal" index-route="admin.schedules.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Kapal &amp; Rute</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Berangkat</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Kuota</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Status</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->trainingShip?->name ?? '-' }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $item->departure_port }} → {{ $item->destination }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->departure_date?->format('d M Y') }} – {{ $item->return_date?->format('d M Y') }}</td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->quota }}</td>
                <td class="px-gutter-lg py-4"><x-schedule-status-badge :status="$item->status" /></td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.schedules.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.schedules.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada jadwal kapal latih.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $j = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $j ? route('admin.schedules.update', $j) : route('admin.schedules.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @if($j) @method('PUT') @endif
            <x-admin.select name="training_ship_id" label="Kapal Latih" :options="$ships" :value="$j?->training_ship_id" required />
            <x-admin.select name="maritime_course_id" label="Pelatihan Bahari" :options="$courses" :value="$j?->maritime_course_id" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="departure_port" label="Pelabuhan Berangkat" :value="$j?->departure_port" required />
                <x-admin.field name="destination" label="Tujuan" :value="$j?->destination" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="departure_date" label="Tanggal Berangkat" type="date" :value="old('departure_date', $j?->departure_date?->toDateString())" required />
                <x-admin.field name="return_date" label="Tanggal Kembali" type="date" :value="old('return_date', $j?->return_date?->toDateString())" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="quota" label="Kuota" type="number" :value="$j?->quota ?? 1" required />
                <x-admin.select name="status" label="Status" :options="$statuses" :value="$j?->status ?? 'terjadwal'" required />
            </div>
            <x-admin.textarea name="notes" label="Catatan" :value="$j?->notes" :rows="3" />
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $j ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
