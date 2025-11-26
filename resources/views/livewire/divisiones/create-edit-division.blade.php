<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if (is_null($activeDivision->id))
            Nueva división
        @else
            Editando {{ $activeDivision->nombre }}
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='storeUpdate' class="space-y-6">        
            
            <div class="flex flex-col w-full gap-3 lg:flex-row lg:gap-0 lg:justify-between">
                <!-- user -->
                <div class="w-full sm:w-4/12 xl:w-3/12">
                    <x-custom.input wire:model="creator" label="Registrado por" readonly />
                </div>  
                <!-- date -->   
                <div class="w-full sm:w-4/12 xl:w-3/12">
                    <x-custom.input wire:model="date" label="Fecha" readonly />
                </div>
            </div>

            <!-- datos division -->
            <div class="flex flex-col gap-5 lg:flex-row">
                <div  class="flex flex-col w-full lg:w-4/12">
                    <x-custom.input wire:model="activeDivision.nombre" class="w-full" label="Nombre" withError />       
                </div>
            </div>

           <!-- Buttoms -->
            <div class="flex flex-col-reverse justify-start w-full lg:flex-row">                  
                <div class="flex w-full lg:w-6/12 lg:justify-end">
                    <x-button.primary class="w-full my-5 lg:w-4/12">Aceptar</x-button.primary>
                </div>
            </div>
            
        </form>
    </div>
    
</div>

