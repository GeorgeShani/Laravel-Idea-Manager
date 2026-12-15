@props([
    'label' => false,
    'name',
    'type' => 'text',
    'value' => null
])

<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="label">{{ $label }}</label>
    @endif

    @if ($type === 'textarea')
        <textarea
            id="{{ $name }}"
            name="{{ $name }}"
            {{ $attributes->merge([
                'class' => 'textarea',
            ]) }}
        >{{ old($name, $value) }}</textarea>
    @else
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            {{ $attributes->merge([
                'type' => 'text',
                'class' => 'input',
            ]) }}
        />
    @endif

    <x-form.error name="{{ $name }}" />
</div>
