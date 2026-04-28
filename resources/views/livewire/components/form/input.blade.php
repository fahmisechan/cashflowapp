@props(['disabled' => false, 'type' => 'text', 'placeholder' => ''])

<input
    {{ $disabled ? 'disabled' : '' }}
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    {!! $attributes->merge(['class' => 'w-full h-11 px-3.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900 placeholder-gray-300 outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-900/5 focus:bg-white transition-all mb-2.5']) !!}
>