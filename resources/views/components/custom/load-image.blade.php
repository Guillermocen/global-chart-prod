@props(['image' => null, 'nullable' => false, 'backupUrl' => null])

@php
    if (is_object($image) && collect(['jpg', 'png'])->contains($image->extension())) {
        $imageUrl = $image->temporaryUrl();
    } elseif (is_string($image)) {
        $imageUrl = asset('storage/' . $image);
    } else {
        $imageUrl = asset('images/default-image.jpg');
    }

    $respHeight = '300px';
@endphp

<div class="flex flex-col w-full space-y-1 " x-data="{ imageUrl: @entangle($attributes->whereStartsWith('wire:model')->first()).live }">

    <div class="relative w-full border-2 border-gray-100">
        <img wire:loading.remove wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" src="{{ $imageUrl }}"
            alt="imagen" class="w-full h-[{{ $respHeight }}] max-h-[{{ $respHeight }}]" height="{{ $respHeight }}"
        />

        <div class="absolute flex justify-center gap-2 top-1.5 right-1.5">
            @if ($backupUrl)    
                <span wire:loading.remove wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" x-on:click="imageUrl = '{{ $backupUrl }}'" 
                    title="Quitar" class="load-image-icon"
                >
                    <i class="far fa-trash-undo"></i>
                </span>
            @endif
            
            @if ($nullable)    
                <span wire:loading.remove wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" x-on:click="imageUrl = null" 
                    title="Quitar" class="load-image-icon"
                >
                    <i class="fas fa-trash-alt"></i>
                </span>
            @endif
            
            <span wire:loading.remove wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" x-on:click="$refs.inputImage.click()" 
                title="Subir imagen" class="load-image-icon"
            >
                <i class="fas fa-upload"></i>
            </span>
        </div>
        
        <!-- para evento loading -->
        <img wire:loading wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" src="{{ asset('images/preloader.svg') }}"
            alt="imagen spiner" class="w-full h-[300px] max-h-[{{ $respHeight }}]" height="{{ $respHeight }}"
        />

        <label wire:loading wire:target="{{ $attributes->whereStartsWith('wire:model')->first() }}" class="w-full text-center"> 
            "Cargando image, espere..."
        </label>
    </div>

    <input {{ $attributes }} x-ref="inputImage" type="file" accept=".jpg, .png" class="hidden">
    <x-custom.error-inline modelName="{{ $attributes->whereStartsWith('wire:model')->first() }}" />
</div>
