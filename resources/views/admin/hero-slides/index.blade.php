@extends('components.admin.layout')

@section('title', 'Kelola Hero Slider')
@section('eyebrow', 'Konten Beranda')
@section('heading', 'Kelola Hero Slider')
@section('subheading', 'Atur slide utama yang tampil di beranda portal publik.')

@section('header_actions')
    <a href="{{ route('home') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Beranda</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Slide" index-route="admin.hero-slides.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Judul</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Urutan</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Status</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->title }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $item->eyebrow }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->sort_order }}</td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->is_active ? 'bg-success-container text-on-success-container' : 'bg-coral-soft text-on-coral-soft' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.hero-slides.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.hero-slides.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus slide ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada slide hero.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $s = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $s ? route('admin.hero-slides.update', $s) : route('admin.hero-slides.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @if($s) @method('PUT') @endif
            <x-admin.field name="eyebrow" label="Eyebrow" :value="$s?->eyebrow" required />
            <x-admin.field name="title" label="Judul Slide" :value="$s?->title" required />
            <x-admin.textarea name="description" label="Deskripsi" :value="$s?->description" :rows="3" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="image" label="Gambar (path)" :value="$s?->image" required hint="Contoh: images/hero-1.png" />
                <x-admin.field name="image_alt" label="Alt Gambar" :value="$s?->image_alt" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="caption_title" label="Judul Keterangan" :value="$s?->caption_title" required />
                <x-admin.field name="caption_sub" label="Sub Keterangan" :value="$s?->caption_sub" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="primary_label" label="Label Tombol Utama" :value="$s?->primary_label" required />
                <x-admin.select name="primary_route" label="Rute Tombol Utama" :options="$publicRoutes" :value="$s?->primary_route" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="secondary_label" label="Label Tombol Kedua" :value="$s?->secondary_label" required />
                <x-admin.select name="secondary_route" label="Rute Tombol Kedua" :options="$publicRoutes" :value="$s?->secondary_route" required />
            </div>
            <x-admin.field name="sort_order" label="Urutan" type="number" :value="$s?->sort_order ?? 0" required />
            <x-admin.checkbox name="is_active" label="Tampilkan di beranda" :checked="$s?->is_active ?? true" />
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $s ? 'Simpan Perubahan' : 'Simpan Slide' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
