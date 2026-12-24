@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'required' => false,
])

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-dark-teal">{{ $label }} @if($required)<span class="text-light-error">*</span>@endif</span>
    <select name="{{ $name }}" @if($required) required @endif
        class="w-full rounded-md bg-light-surface border border-light-outline-variant px-gutter-md py-2.5 text-body-md text-dark-teal focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</label>
