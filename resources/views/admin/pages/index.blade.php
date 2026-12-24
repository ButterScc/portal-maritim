@extends('components.admin.layout')

@section('title', 'Kelola Sambutan & Visi Misi')
@section('eyebrow', 'Profil Institusi')
@section('heading', 'Kelola Sambutan & Visi Misi')
@section('subheading', 'Perbarui sambutan pimpinan serta profil, visi, misi, dan nilai institusi.')

@section('header_actions')
    <a href="{{ route('profile') }}" class="px-gutter-md py-2.5 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label hover:bg-sea-soft text-label-md">Lihat Halaman Profil</a>
@endsection

@section('content')
@if ($errors->any())
    <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-2 gap-gutter-xl items-start">
    <section class="bg-light-surface-container-lowest rounded-2xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-md" aria-label="Sambutan Pimpinan">
        <div>
            <h2 class="font-headline text-title-lg text-dark-teal">Sambutan Pimpinan</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Tampil di beranda dan halaman profil.</p>
        </div>
        <form method="POST" action="{{ route('admin.pages.update', 'sambutan-pimpinan') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf @method('PUT')
            <input type="hidden" name="key" value="sambutan-pimpinan">
            <x-admin.field name="title" label="Judul Halaman" :value="old('title', $leader?->title ?? 'Sambutan Pimpinan')" required />
            <x-admin.field name="content[name]" label="Nama Pimpinan" :value="old('content.name', $leader?->content['name'] ?? '')" required />
            <x-admin.field name="content[role]" label="Jabatan" :value="old('content.role', $leader?->content['role'] ?? '')" required />
            <x-admin.image-upload name="content[photo]" label="Foto Pimpinan" :preview-url="$leader?->photo_url" :required="! $leader?->photo_url" />
            <x-admin.textarea name="content[quote]" label="Kutipan Sambutan" :value="old('content.quote', $leader?->content['quote'] ?? '')" :rows="4" required />
            <x-admin.textarea name="content[message]" label="Pesan Sambutan" :value="old('content.message', $leader?->content['message'] ?? '')" :rows="5" required />
            <div class="pt-gutter-sm flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">Simpan Sambutan</span></button>
            </div>
        </form>
    </section>

    <section class="bg-light-surface-container-lowest rounded-2xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-md" aria-label="Profil & Visi Misi">
        <div>
            <h2 class="font-headline text-title-lg text-dark-teal">Profil &amp; Visi Misi</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Tampil di halaman profil kampus.</p>
        </div>
        @php
            $profileContent = is_array($profile?->content) ? $profile->content : [];
            $missionsText = old('missions_text', isset($profileContent['missions']) ? implode("\n", $profileContent['missions']) : '');
            $valuesText = old('values_text', isset($profileContent['values']) ? collect($profileContent['values'])->map(fn ($v) => ($v['title'] ?? '').'|'.($v['description'] ?? ''))->implode("\n") : '');
        @endphp
        <form method="POST" action="{{ route('admin.pages.update', 'profil-visi-misi') }}" class="flex flex-col gap-gutter-md">
            @csrf @method('PUT')
            <input type="hidden" name="key" value="profil-visi-misi">
            <x-admin.field name="title" label="Judul Halaman" :value="old('title', $profile?->title ?? 'Profil & Visi Misi')" required />
            <x-admin.textarea name="content[about]" label="Tentang Institusi" :value="old('content.about', $profileContent['about'] ?? '')" :rows="4" required />
            <x-admin.textarea name="content[vision]" label="Visi" :value="old('content.vision', $profileContent['vision'] ?? '')" :rows="3" required />
            <x-admin.textarea name="missions_text" label="Misi (satu misi per baris)" :value="$missionsText" :rows="6" required />
            <x-admin.textarea name="values_text" label="Nilai (Judul|Deskripsi per baris)" :value="$valuesText" :rows="5" required hint="Contoh: Integritas|Menjunjung kejujuran dan tanggung jawab." />
            <div class="pt-gutter-sm flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">Simpan Profil &amp; Visi Misi</span></button>
            </div>
        </form>
    </section>
</div>
@endsection
