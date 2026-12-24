@extends('components.admin.layout')

@section('title', $title)
@section('heading', $title)
@section('subheading', $description)

@section('content')
    <div class="bg-light-surface-container-lowest rounded-xl p-gutter-xl shadow-sm border border-light-outline-variant/60 max-w-3xl">
        <div class="flex items-start gap-gutter-md">
            <span class="w-11 h-11 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">construction</span>
            </span>
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-title-lg text-dark-teal">Modul disiapkan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Halaman ini sudah dilindungi autentikasi dan hak akses sesuai peran. Fitur CRUD untuk modul ini akan dikerjakan pada Tahap 3.
                </p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Anda masuk sebagai <span class="font-semibold text-dark-teal capitalize">{{ auth()->user()->role }}</span>.</p>
            </div>
        </div>
    </div>
@endsection
