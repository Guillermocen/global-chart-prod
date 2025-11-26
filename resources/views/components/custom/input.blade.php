@props(['label' => null, 'withError' => false])

<div class="flex flex-col w-full">
    @if ($label)  
        <label for="{{ $attributes->whereStartsWith('wire:model')->first() }}" class="ml-2 select-none text-font-color">{{ $label }}</label>
    @endif

    <input id="{{ $attributes->whereStartsWith('wire:model')->first() }}" autocomplete="off"
        {{ 
            $attributes->merge([
                'type' => 'text', 
                'class' => '
                    bg-color-complementary text-font-color h-10
                    rounded-md py-2 font-normal border border-gray-300
                    focus:border-gray-300 fosuc:shadow-none focus:ring-gray-300
                '
            ]) 
        }} 
    />

    @if ($withError)  
        <x-custom.error-inline forProperty="{{ $attributes->whereStartsWith('wire:model')->first() }}" />
    @endif
</div>