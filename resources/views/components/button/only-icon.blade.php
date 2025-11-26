<button {{ $attributes->merge(['type' => 'buttom', 'class' =>' rounded-md px-3 py-2 text-white bg-blue-global hover:bg-blue-globalHover  focus:bg-blue-globalHover']) }}>
    {{ $slot }}
</button>