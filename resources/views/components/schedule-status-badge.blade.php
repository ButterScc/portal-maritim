@props(['status'])
@php
    $map = [
        'terjadwal' => ['label' => 'Terjadwal', 'class' => 'bg-sea-soft text-on-sea-soft'],
        'berlayar' => ['label' => 'Berlayar', 'class' => 'bg-success-container text-on-success-container'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-surface-container text-on-surface-variant'],
        'batal' => ['label' => 'Batal', 'class' => 'bg-danger-container text-on-danger-container'],
    ];
    $cfg = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-surface-container text-on-surface-variant'];
@endphp
<span {{ $attributes->merge(['class' => 'chip ' . $cfg['class']]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current {{ $status === 'berlayar' ? 'animate-pulse' : '' }}" aria-hidden="true"></span>
    {{ $cfg['label'] }}
</span>
