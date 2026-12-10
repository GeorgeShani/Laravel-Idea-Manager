@props(['label', 'name'])

<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name) }}"
        {{ $attributes->merge([
            'type' => 'text',
            'class' => 'input',
        ]) }}
    />

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
