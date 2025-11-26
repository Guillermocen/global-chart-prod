@props(['label' => null, 'textLeft' => false, 'textRight' => false, 'stateText' => 'Activo,Inactivo', 'isLive' => false])

@php
   $stateText = explode(',', $stateText);
   $isLive = $isLive ? '.live' : '';
@endphp

<div class="flex flex-col ">
    @if ($label)  
        <label for="{{ $attributes->whereStartsWith('wire:model')->first() }}" 
            class="ml-2 select-none text-font-color"
        >
            {{ $label }}
        </label>
    @endif

    <div x-data="{ isOn: $wire.entangle('{{ $attributes->whereStartsWith('wire:model')->first() }}'){{ $isLive }} }" 
        class="flex items-center h-full mt-1" 
    >

        @if($textLeft)        
            <span class="mr-3 font-medium select-none text-font-color">
                <span x-show="isOn">{{ $stateText[0] }}</span>
                <span x-show="!isOn">{{ $stateText[1] }}</span>
            </span>
        @endif

        <!-- Enabled: "bg-blue-global", Not Enabled: "bg-gray-200" -->
        <button 
            @click="isOn = !isOn"
            :aria-checked="isOn"
            :class="{'bg-blue-global': isOn, 'bg-color-complementary': !isOn }"
            class="relative inline-flex items-center flex-shrink-0 w-16 h-8 transition-colors duration-200 ease-in-out border-2 border-transparent rounded-full cursor-pointer bg-color-complementary focus:outline-none focus:ring-2 focus:ring-blue-global focus:ring-offset-2" 
            type="button"
            role="switch"
            {{ $attributes }}
        >
        
            <span class="sr-only">Use setting</span>
            <!-- Enabled: "translate-x-5", Not Enabled: "translate-x-0" -->
            <span 
                :class="{'translate-x-8': isOn, 'translate-x-0': !isOn }"
                class="relative inline-block transition duration-200 ease-in-out transform translate-x-0 bg-white rounded-full shadow pointer-events-none w-7 h-7 ring-0"
            >

                <!-- Enabled: "opacity-0 duration-100 ease-out", Not Enabled: "opacity-100 duration-200 ease-in" -->
                <span 
                    :class="{'opacity-0 duration-100 ease-out': isOn, 'opacity-100 duration-200 ease-in': !isOn}"
                    class="absolute inset-0 flex items-center justify-center w-full h-full transition-opacity duration-200 ease-in opacity-100" 
                    aria-hidden="true"
                >
                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 12 12">
                        <path d="M4 8l2-2m0 0l2-2M6 6L4 4m2 2l2 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                    <!-- Enabled: "opacity-100 duration-200 ease-in", Not Enabled: "opacity-0 duration-100 ease-out" -->
                <span 
                    :class="{'opacity-100 duration-200 ease-in ': isOn, 'opacity-0 duration-100 ease-out': !isOn }"
                    class="absolute inset-0 flex items-center justify-center w-full h-full transition-opacity duration-100 ease-out opacity-0" 
                    aria-hidden="true"
                >
                    <svg class="w-5 h-5 text-blue-global" fill="currentColor" viewBox="0 0 12 12">
                        <path d="M3.707 5.293a1 1 0 00-1.414 1.414l1.414-1.414zM5 8l-.707.707a1 1 0 001.414 0L5 8zm4.707-3.293a1 1 0 00-1.414-1.414l1.414 1.414zm-7.414 2l2 2 1.414-1.414-2-2-1.414 1.414zm3.414 2l4-4-1.414-1.414-4 4 1.414 1.414z" />
                    </svg>
                </span>
            </span>
        </button>

        @if($textRight)        
            <span class="ml-3 font-medium select-none text-font-color">
                <span x-show="isOn">{{ $stateText[0] }}</span>
                <span x-show="!isOn">{{ $stateText[1] }}</span>
            </span>
        @endif
        
    </div>
</div>

