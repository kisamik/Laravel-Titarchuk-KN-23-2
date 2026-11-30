@props(['label', 'name'])
<fieldset class="fieldset">
    <legend class="fieldset-legend">{{ $label }}</legend>
    {{ $slot }}
    @error($name)
        <p class="label text-error">{{ $message }}</p>
    @enderror
</fieldset>
