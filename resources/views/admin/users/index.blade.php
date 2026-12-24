@extends('components.admin.layout')

@section('title', 'Kelola Pengguna')
@section('heading', 'Manajemen Pengguna')
@section('subheading', 'Daftar akun admin dan editor portal. Modul CRUD lengkap akan dikerjakan pada Tahap 3.')

@section('content')
    <div class="bg-light-surface-container-lowest rounded-xl shadow-sm border border-light-outline-variant/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant/60">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Email</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Peran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant/50">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-gutter-lg py-3 font-body text-body-md text-dark-teal">{{ $user->name }}</td>
                            <td class="px-gutter-lg py-3 font-body text-body-md text-light-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-gutter-lg py-3">
                                <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $user->isAdmin() ? 'bg-sea-soft text-on-sea-soft' : 'bg-light-surface-container text-light-on-surface-variant' }} capitalize">{{ $user->role }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-gutter-lg py-6 font-body text-body-md text-light-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant/60">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
