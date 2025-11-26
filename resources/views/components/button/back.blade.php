<button {{ $attributes->merge(['type' => 'button', 'class' => 'min-w-24 px-8 py-2 text-white bg-gray-500 focus:bg-bg-gray-500']) }}>
    {{ $slot }}
</button>