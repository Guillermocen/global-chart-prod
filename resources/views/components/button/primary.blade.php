<button {{ $attributes->merge(['type' => 'submit', 'class' => 'min-w-24 lg:px-4 xxl:px-8 py-2 text-white bg-blue-global hover:bg-blue-globalHover  focus:bg-blue-globalHover']) }}>
    {{ $slot }}
</button>