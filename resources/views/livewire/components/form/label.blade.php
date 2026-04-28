@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs text-gray-400 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>