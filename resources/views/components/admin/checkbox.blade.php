@props([
    'name',
    'label',
    'checked' => false,
])

<label class="flex items-center gap-gutter-sm cursor-pointer">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="rounded border-light-outline-variant text-sea-teal focus:ring-sea-teal">
    <span class="font-label text-label-md text-dark-teal">{{ $label }}</span>
    @error($name)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</label>
