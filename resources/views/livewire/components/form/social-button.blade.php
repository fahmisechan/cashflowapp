<button {{ $attributes->merge(['type' => 'button', 'class' => 'w-full h-11 flex items-center justify-center gap-2.5 bg-white border border-gray-200 rounded-lg text-gray-700 text-sm font-normal hover:bg-gray-50 hover:border-gray-300 active:scale-[0.98] transition-all mb-2.5']) }}>
    {{ $slot }}
</button>