@extends('components.admin.layout')

@section('title', $tipe === 'pengumuman' ? 'Kelola Pengumuman' : 'Kelola Berita')
@section('eyebrow', 'Publikasi')
@section('heading', $tipe === 'pengumuman' ? 'Kelola Pengumuman' : 'Kelola Berita Kampus')
@section('subheading', $tipe === 'pengumuman' ? 'Terbitkan dan perbarui pengumuman resmi Universitas Maritim Nusantara.' : 'Publikasikan artikel baru atau perbarui liputan yang tampil di portal publik.')

@section('header_actions')
    <a href="{{ route('posts.index', ['kategori' => $tipe === 'pengumuman' ? 'Pengumuman' : 'Berita']) }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Pratinjau Halaman</a>
@endsection

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" :index-route="$indexRoute" form-title="Tambah / Sunting {{ $tipe === 'pengumuman' ? 'Pengumuman' : 'Berita' }}">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Judul</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Tanggal Terbit</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Status</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            @php $isPublished = $item->published_at !== null && $item->published_at->lessThanOrEqualTo(now()); @endphp
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4">
                    <p class="font-title text-body-md text-dark-teal">{{ $item->title }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $item->author }} A� {{ $item->slug }}</p>
                </td>
                <td class="px-gutter-lg py-4 font-mono text-mono-md tabular-nums text-light-on-surface-variant">{{ $item->published_at?->format('d M Y H:i') ?? '-' }}</td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $isPublished ? 'bg-success-container text-on-success-container' : 'bg-coral-soft text-on-coral-soft' }}">{{ $isPublished ? 'Terbit' : 'Draf' }}</span>
                </td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route($editRoute, $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    <form method="POST" action="{{ route($destroyRoute, $item) }}" class="inline" onsubmit="return confirm('Hapus {{ $tipe }} ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada {{ $tipe }}.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php
            $p = $editing;
            $bodyText = old('body_text', is_array($p?->body) ? implode("\n\n", $p->body) : '');
        @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $p ? route($updateRoute, $p) : route($storeRoute) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @if($p) @method('PUT') @endif
            <x-admin.field name="title" label="Judul" :value="$p?->title" required />
            <x-admin.field name="slug" label="Slug" :value="$p?->slug" required hint="Kosongkan saat membuat baru untuk membuat slug otomatis." />
            <x-admin.field name="author" label="Penulis" :value="$p?->author ?? 'Humas UMN'" required />
            <x-admin.image-upload name="image" label="Gambar" :preview-url="$p?->image_url" :required="! $p" />
            <x-admin.textarea name="excerpt" label="Ringkasan" :value="$p?->excerpt" :rows="3" required />
            <x-admin.textarea name="body_text" label="Isi (satu paragraf per baris)" :value="$bodyText" :rows="6" required hint="Setiap baris disimpan sebagai paragraf pada kolom body JSON." />
            <x-admin.field name="published_at" label="Tanggal Terbit" type="datetime-local" :value="old('published_at', $p?->published_at?->format('Y-m-d\TH:i'))" hint="Kosongkan untuk menyimpan sebagai draf." />
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $p ? 'Simpan Perubahan' : 'Simpan' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
