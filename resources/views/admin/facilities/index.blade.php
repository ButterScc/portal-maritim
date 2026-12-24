@extends('components.admin.layout')

@section('title', 'Kelola Fasilitas')
@section('eyebrow', 'Sarana Kampus')
@section('heading', 'Kelola Fasilitas')
@section('subheading', 'Kelola fasilitas praktik dan sarana maritim yang tampil di portal publik.')

@section('header_actions')
    <a href="{{ route('facilities') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Fasilitas</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Fasilitas" index-route="admin.facilities.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Nama</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Ikon</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Urutan</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->name }}</p>
                    <p class="text-body-sm text-light-on-surface-variant line-clamp-1">{{ $item->description }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md text-light-on-surface-variant">{{ $item->icon }}</td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->sort_order }}</td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.facilities.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada fasilitas.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $f = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $f ? route('admin.facilities.update', $f) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @if($f) @method('PUT') @endif
            <x-admin.field name="name" label="Nama Fasilitas" :value="$f?->name" required />
            <x-admin.textarea name="description" label="Deskripsi" :value="$f?->description" :rows="4" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="icon" label="Ikon" :value="$f?->icon" required />
                <x-admin.field name="sort_order" label="Urutan" type="number" :value="$f?->sort_order ?? 0" required />
            </div>
            <x-admin.image-upload name="image" label="Gambar" :preview-url="$f?->image_url" :required="! $f" />
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $f ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
