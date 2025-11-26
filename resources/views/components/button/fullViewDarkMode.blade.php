@props(['withLabel' => null])

<div {{ $attributes }} class="flex flex-col items-end justify-center w-full mt-auto lg:w-fit" title="tema">
    <div class="flex flex-col">
        @if($withLabel)
            <label for="" class="ml-2 text-font-color">
                {{ $withLabel }}
            </label>
        @endif
        
        <span class="flex items-center justify-center h-10 gap-1 px-2 rounded-lg cursor-pointer w-fit text-font-color bg-color-complementary hover:bg-color-complementaryHover"
            x-on:click=" 
                fullViewDarkMode = !fullViewDarkMode; 
                $dispatch('darkModeSwitchRefreshChart');
            "
        >
            <i x-show="fullViewDarkMode" x-cloak class="text-xl cursor-pointer fas fa-sun"></i>
            <i x-show="!fullViewDarkMode" x-cloak class="text-xl cursor-pointer fas fa-moon"></i>
            Modo    
        </span>
        
    </div>
</div>