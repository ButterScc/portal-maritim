@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
    'step' => null,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-dark-teal">{{ $label }} @if($required)<span class="text-light-error">*</span>@endif</span>
    <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
        @if($required) required @endif @if($step) step="{{ $step }}" @endif
        {{ $attributes->except(['name', 'label', 'type', 'value', 'required', 'hint', 'step']) }}
        class="w-full rounded-md bg-light-surface border border-light-outline-variant px-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
    @if($hint)
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
    @endif
    @error($name)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</label>
