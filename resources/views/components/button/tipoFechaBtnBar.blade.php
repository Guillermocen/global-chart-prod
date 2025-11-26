@props([
    'elementos',
    'elementoActivo',
    'nombreVariable'
])

<div  {{ $attributes->merge(['class' => 'flex gap-2 p-2 mt-auto text-font-color lg:w-fit']) }}>

    <span class="flex items-center text-sm font-bold">Rango: </span>

    <ul class="flex gap-1">
        @foreach($elementos as $elemento)
            <li x-on:click="$wire.set('{{ $nombreVariable }}', '{{ $elemento['value'] }}')"
                @class([
                    'flex items-center justify-center w-10 h-10 rounded-lg cursor-pointer select-none',
                    'font-bold bg-color-complementary' => ($elemento['value'] == $elementoActivo) 
                ])
            >
                {{ $elemento['symbol'] }}
            </li>
        @endforeach
    </ul>
    
</div>