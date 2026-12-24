@props([
    'name',
    'label',
    'previewUrl' => null,
    'required' => false,
    'hint' => 'JPG, JPEG, PNG, atau WebP. Maks 2 MB. Kosongkan saat menyunting untuk mempertahankan gambar lama.',
])

<div class="flex flex-col gap-gutter-xs" x-data="{preview: null, fileName: ''}">
    <span class="font-label text-label-md text-dark-teal">{{ $label }} @if($required)<span class="text-light-error">*</span>@endif</span>

    <div x-show="preview" class="rounded-lg overflow-hidden border border-light-outline-variant/60 bg-light-surface-container-low">
        <img :src="preview" alt="Pratinjau gambar baru" class="w-full max-h-48 object-contain bg-light-surface">
    </div>

    <div x-show="!preview" class="rounded-lg overflow-hidden border border-light-outline-variant/60 bg-light-surface-container-low">
        @if($previewUrl)
            <img src="{{ $previewUrl }}" alt="Gambar saat ini" class="w-full max-h-48 object-contain bg-light-surface">
        @else
            <div class="border border-dashed border-light-outline-variant px-gutter-md py-6 text-center">
                <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada gambar dipilih.</p>
            </div>
        @endif
    </div>

    <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
        @if($required) required @endif
        x-on:change="const f = $event.target.files[0]; if (f) { fileName = f.name; preview = URL.createObjectURL(f); } else { fileName = ''; preview = null; }"
        {{ $attributes->except(['name', 'label', 'previewUrl', 'required', 'hint']) }}
        class="w-full rounded-md bg-light-surface border border-light-outline-variant px-gutter-md py-2.5 text-body-md text-light-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-sea-soft file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-sea-soft focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 outline-none">

    <p class="font-body text-body-sm text-light-on-surface-variant" x-show="fileName" x-text="'Berkas dipilih: ' + fileName"></p>

    @if($hint)
        <span class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
    @endif
    @php $errorKey = str_replace(['[', ']'], ['.', ''], $name); @endphp
    @error($errorKey)
        <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
    @enderror
</div>
