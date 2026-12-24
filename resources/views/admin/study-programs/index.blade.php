@extends('components.admin.layout')

@section('title', 'Kelola Program Studi')
@section('eyebrow', 'Profil Akademik')
@section('heading', 'Kelola Program Studi')
@section('subheading', 'Kelola daftar program studi yang tampil di halaman profil kampus.')

@section('header_actions')
    <a href="{{ route('study-programs') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Program Studi</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Program Studi" index-route="admin.study-programs.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Kode &amp; Nama</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Jenjang</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Akreditasi</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->name }}</p>
                    <p class="font-mono text-mono-md text-light-on-surface-variant">{{ $item->code }}</p>
                </td>
                <td class="px-gutter-lg py-4 text-body-sm text-light-on-surface-variant">{{ $item->level }}</td>
                <td class="px-gutter-lg py-4"><span class="px-2.5 py-1 rounded-full bg-sea-soft text-on-sea-soft font-label text-label-sm">{{ $item->accreditation }}</span></td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.study-programs.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada program studi.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $s = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $s ? route('admin.study-programs.update', $s) : route('admin.study-programs.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @if($s) @method('PUT') @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="code" label="Kode" :value="$s?->code" required />
                <x-admin.field name="level" label="Jenjang" :value="$s?->level" required />
            </div>
            <x-admin.field name="name" label="Nama Program Studi" :value="$s?->name" required />
            <x-admin.textarea name="description" label="Deskripsi" :value="$s?->description" :rows="4" required />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <x-admin.field name="accreditation" label="Akreditasi" :value="$s?->accreditation" required />
                <x-admin.field name="sort_order" label="Urutan" type="number" :value="$s?->sort_order ?? 0" required />
            </div>
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $s ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
