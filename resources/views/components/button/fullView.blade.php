@props(['withLabel' => null])

<div {{ $attributes }} x-bind:title="fullView ? 'Vista normal' : 'Vista completa'"
    class="flex flex-col items-end justify-center w-full p-2 mt-auto lg:w-fit" >
    <div class="flex flex-col">
        @if($withLabel)
            <label for="" class="ml-2 text-font-color">
                {{ $withLabel }}
            </label>
        @endif
        
        <span class="flex items-center justify-center w-10 h-10 rounded-lg cursor-pointer text-font-color bg-color-complementary hover:bg-color-complementaryHover"
            x-on:click="fullView = !fullView"
        >
            <i x-show="fullView" x-cloak class="text-xl cursor-pointer fas fa-compress-wide"></i>
            <i x-show="!fullView" x-cloak class="text-xl cursor-pointer far fa-expand-wide"></i>
        </span>
    </div>
</div>