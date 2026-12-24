@extends('components.admin.layout')

@section('title', 'Kelola Pelatihan Bahari')
@section('eyebrow', 'Pelatihan Bahari')
@section('heading', 'Kelola Pelatihan Bahari')
@section('subheading', 'Atur katalog pelatihan bahari, kategori, durasi, dan status publikasi.')

@section('header_actions')
    <a href="{{ route('courses.index') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Pelatihan</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Pelatihan" index-route="admin.courses.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Judul</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Kategori</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Durasi</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Status</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->title }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $item->slug }}</p>
                </td>
                <td class="px-gutter-lg py-4 text-body-sm text-light-on-surface-variant">{{ $item->category }}</td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->duration_days }} hari</td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->is_active ? 'bg-success-container text-on-success-container' : 'bg-coral-soft text-on-coral-soft' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.courses.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.courses.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pelatihan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada pelatihan bahari.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $c = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $c ? route('admin.courses.update', $c) : route('admin.courses.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @if($c) @method('PUT') @endif
            <x-admin.field name="title" label="Judul Pelatihan" :value="$c?->title" required />
            <x-admin.field name="slug" label="Slug" :value="$c?->slug" required hint="Kosongkan saat membuat baru untuk membuat slug otomatis." />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="category" label="Kategori" :value="$c?->category" required />
                <x-admin.field name="duration_days" label="Durasi (hari)" type="number" :value="$c?->duration_days ?? 1" required />
            </div>
            <x-admin.textarea name="description" label="Deskripsi" :value="$c?->description" :rows="4" required />
            <x-admin.textarea name="requirements" label="Persyaratan" :value="$c?->requirements" :rows="3" required />
            <x-admin.image-upload name="image" label="Gambar" :preview-url="$c?->image_url" :required="! $c" />
            <div class="flex flex-wrap items-center gap-gutter-lg">
                <x-admin.checkbox name="is_featured" label="Tampilkan sebagai unggulan" :checked="$c?->is_featured ?? false" />
                <x-admin.checkbox name="is_active" label="Aktif" :checked="$c?->is_active ?? true" />
            </div>
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $c ? 'Simpan Perubahan' : 'Simpan Pelatihan' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
