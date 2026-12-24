@extends('components.admin.layout')

@section('title', 'Kelola Kapal Latih')
@section('heading', 'Manajemen Kapal Latih')
@section('subheading', 'Daftar kapal latih. Pengelolaan kapal dan token API akan dikerjakan pada Tahap 3.')

@section('content')
    <div class="bg-light-surface-container-lowest rounded-xl shadow-sm border border-light-outline-variant/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant/60">
                    <tr>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Nama Kapal</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Kode</th>
                        <th class="px-gutter-lg py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant/50">
                    @forelse ($ships as $ship)
                        <tr>
                            <td class="px-gutter-lg py-3 font-body text-body-md text-dark-teal">{{ $ship->name }}</td>
                            <td class="px-gutter-lg py-3 font-mono text-mono-md text-light-on-surface-variant">{{ $ship->code }}</td>
                            <td class="px-gutter-lg py-3">
                                <span class="inline-flex items-center rounded-full px-3 py-1 font-label text-label-sm {{ $ship->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                                    {{ $ship->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-gutter-lg py-6 font-body text-body-md text-light-on-surface-variant">Belum ada kapal latih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ships->hasPages())
            <div class="px-gutter-lg py-gutter-md border-t border-light-outline-variant/60">
                {{ $ships->links() }}
            </div>
        @endif
    </div>
@endsection
