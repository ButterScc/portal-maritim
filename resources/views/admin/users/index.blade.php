@extends('components.admin.layout')

@section('title', 'Kelola Pengguna')
@section('eyebrow', 'Akses & Peran')
@section('heading', 'Manajemen Pengguna')
@section('subheading', 'Kelola akun admin dan editor beserta hak aksesnya.')

@section('content')
<x-admin.crud-shell :items="$items" :editing="$editing" form-title="Tambah / Sunting Pengguna" index-route="admin.users.index">
    <x-slot:thead>
        <tr>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Nama</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Email</th>
            <th scope="col" class="px-gutter-lg py-3.5 font-label text-label-md text-dark-teal">Peran</th>
            <th scope="col" class="px-gutter-lg py-3.5 text-right font-label text-label-md text-dark-teal">Aksi</th>
        </tr>
    </x-slot:thead>

    <x-slot:rows>
        @forelse($items as $item)
            <tr class="hover:bg-light-surface-container-low/60 transition-colors">
                <td class="px-gutter-lg py-4 font-title text-body-md text-dark-teal">{{ $item->name }}</td>
                <td class="px-gutter-lg py-4 text-body-sm text-light-on-surface-variant">{{ $item->email }}</td>
                <td class="px-gutter-lg py-4">
                    <span class="px-2.5 py-1 rounded-full font-label text-label-sm {{ $item->isAdmin() ? 'bg-sea-soft text-on-sea-soft' : 'bg-light-surface-container text-light-on-surface-variant' }} capitalize">{{ $item->role }}</span>
                </td>
                <td class="px-gutter-lg py-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.users.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                    @unless($item->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.users.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="ml-3 font-label text-label-md text-light-error hover:underline">Hapus</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-gutter-lg py-6 text-body-md text-light-on-surface-variant">Belum ada pengguna.</td></tr>
        @endforelse
    </x-slot:rows>

    <x-slot:form>
        @php $u = $editing; @endphp
        @if ($errors->any())
            <div class="rounded-md border border-light-error/20 bg-light-error-container text-light-on-error-container px-gutter-md py-3 font-body text-body-sm" role="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ $u ? route('admin.users.update', $u) : route('admin.users.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @if($u) @method('PUT') @endif
            <x-admin.field name="name" label="Nama Lengkap" :value="$u?->name" required />
            <x-admin.field name="email" label="Email" type="email" :value="$u?->email" required />
            <x-admin.select name="role" label="Peran" :options="['admin' => 'Admin', 'editor' => 'Editor']" :value="$u?->role ?? 'editor'" required />
            <x-admin.field name="password" label="Kata Sandi" type="password" :required="! $u" :hint="$u ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.'" />
            <x-admin.field name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" :required="! $u" />
            <div class="pt-gutter-sm flex items-center justify-end gap-gutter-sm">
                <button type="reset" class="px-gutter-md py-2.5 rounded-full bg-light-surface text-light-on-surface-variant border border-light-outline-variant font-label hover:bg-sea-soft text-label-md">Atur Ulang</button>
                <button type="submit" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-coral text-on-coral font-label shadow-sm hover:opacity-95 transition-opacity duration-state-change"><span class="text-label-lg font-label">{{ $u ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span></button>
            </div>
        </form>
    </x-slot:form>
</x-admin.crud-shell>
@endsection
