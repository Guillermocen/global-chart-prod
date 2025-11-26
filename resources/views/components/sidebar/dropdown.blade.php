@props(['text' => ' '])

<div x-data="{ expanded: false }" class="w-full cursor-pointer">
    <hr>
    <p @click="expanded = ! expanded" {!! $attributes->merge(['class' => ' w-full px-4 py-2 font-bold uppercase flex justify-between items-center']) !!}>
        {{ $text }}

        <span class="">
            <i x-cloak x-show="!expanded" x-cloak x-transition:enter.duration.200ms
                class="text-xl far fa-chevron-down"
            ></i>
            
            <i x-cloak x-show="expanded" x-cloak x-transition:enter.duration.200ms 
                class="text-xl far fa-chevron-up"
            ></i>
        </span>
    </p>
    <hr>
    
    <div x-cloak x-show="expanded" x-collapse class="w-full">
        {{ $slot }}
    </div>
</div>