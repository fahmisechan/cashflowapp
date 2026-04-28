<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full h-11 flex items-center justify-center bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-700 active:scale-[0.98] transition-all']) }}>
    {{ $slot }}
</button>