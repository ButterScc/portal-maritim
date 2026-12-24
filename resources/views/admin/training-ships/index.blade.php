@extends('components.admin.layout')

@section('title', 'Kelola Kapal Latih')
@section('eyebrow', 'Armada & Token API')
@section('heading', 'Manajemen Kapal Latih')
@section('subheading', 'Kelola kapal latih, rencana rute pelabuhan, dan token API perangkat GPS.')

@section('header_actions')
    <a href="{{ route('tracking.index') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Peta Kapal</a>
@endsection

@section('content')
@if($plainToken)
    <div class="rounded-xl border border-coral/30 bg-coral-soft text-on-coral-soft p-gutter-lg flex flex-col gap-gutter-sm" role="alert">
        <p class="font-headline text-title-md">Token API Baru — {{ $tokenShipName }}</p>
        <code class="block w-full break-all rounded-md bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-mono text-mono-md text-dark-teal">{{ $plainToken }}</code>
        <p class="font-body text-body-sm">Salin token ini sekarang. Token mentah hanya ditampilkan satu kali; sistem hanya menyimpan hash-nya.</p>
    </div>
@endif

<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Kapal Latih" index-route="admin.training-ships.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Nama Kapal</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Kode</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Token API</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Status</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->name }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $item->slug }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md text-light-on-surface-variant">{{ $item->code }}</td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->token_hash ? 'bg-success-container text-on-success-container' : 'bg-coral-soft text-on-coral-soft' }}">{{ $item->token_hash ? 'Terpasang' : 'Belum ada' }}</span>
                </td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.training-ships.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.training-ships.token', $item) }}" class="inline" onsubmit="return confirm('Buat ulang token API {{ $item->name }}? Token lama akan berhenti berfungsi.')">
                        @csrf
                        <button type="submit" class="ml-3 font-label text-label-md text-sea-teal hover:underline">Buat Ulang Token</button>
                    </form>
                    <form method="POST" action="{{ route('admin.training-ships.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus kapal latih ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada kapal latih.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $k = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $k ? route('admin.training-ships.update', $k) : route('admin.training-ships.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @if($k) @method('PUT') @endif
            <x-admin.field name="name" label="Nama Kapal" :value="$k?->name" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="slug" label="Slug" :value="$k?->slug" required hint="Kosongkan saat membuat baru." />
                <x-admin.field name="code" label="Kode Kapal" :value="$k?->code" required />
            </div>
            <x-admin.textarea name="planned_route_text" label="Rencana Rute ( latitude,longitude per baris )" :value="old('planned_route_text', is_array($k?->planned_route) ? collect($k->planned_route)->map(fn ($p) => $p[0].','.$p[1])->implode("\n") : '')" :rows="5" required hint="Minimal 2 titik, contoh: -6.1025,105.8850" />
            <x-admin.checkbox name="is_active" label="Kapal aktif" :checked="$k?->is_active ?? true" />
            <p class="font-body text-body-sm text-light-on-surface-variant">Token API dibuat otomatis saat kapal baru disimpan dan dapat dibuat ulang dari tabel.</p>
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $k ? 'Simpan Perubahan' : 'Simpan Kapal' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
