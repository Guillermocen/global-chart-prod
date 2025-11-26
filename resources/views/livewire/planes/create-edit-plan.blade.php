<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 rounded-lg shadow-md bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $showActiveSectionName }} = 'main'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if($this->activePlan->id)
            Editando
        @else
            Nuevo
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-4">  
            <div class="grid w-full grid-cols-1 gap-4">
                <!-- user -->
                <div class="w-full">
                    <x-custom.input wire:model="creator" label="Registrado por" disabled />
                </div>  
            </div>

            <!-- campos plan -->
            <div x-data="{isActive: $wire.entangle('isCompletado')}" 
                class="grid w-full grid-cols-1 gap-4"
            >
                <!-- fecha creacion-->
                <x-custom.flatpicker wire:model="fechaCreacion" label="Fecha de creación"
                    dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                    minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                    maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                />

                <!-- nombre -->
                <x-custom.input wire:model="nombre" class="w-full" label="Nombre" withError />       

                <x-custom.input wire:model="cantPozos" type="number" step="1" class="w-full" 
                    label="Cantidad de pozos" withError 
                />       

                 <!-- is completado -->
                <x-custom.checkswitch wire:model="isCompletado" label="Completado" textRight stateText="Si,No" />
            </div>    

            <!-- observacion -->
            <div class="flex flex-col w-full">
                <x-custom.textarea wire:model="observacion" label="Observación" 
                    id="textarea" cols="20" rows="3" class="resize-none" withError
                ></x-custom.textarea>
            </div> 

           <!-- Buttoms -->
           <div class="flex w-full">                  
                <div class="grid w-full grid-cols-2">
                    <div>
                        <x-button.primary class="my-5">Aceptar</x-button.primary>
                    </div>
                    <div class="flex justify-end">
                        @if($activePlan->id && ($activePlan->pozos->isEmpty()))
                            <x-button.secondary wire:click="confirmDeleteMSG()" class="my-5">Eliminar</x-button.secondary>
                        @endif
                    </div>
                </div>
            </div>       
        </form>
    </div>
    
</div>

