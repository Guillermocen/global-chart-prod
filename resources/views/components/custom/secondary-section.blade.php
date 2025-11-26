<div x-cloak x-show="{{ $actionSectionName }}" {{ $attributes->merge(['class' => 'w-full p-5']) }} >
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    {{ $slot }}
</div>