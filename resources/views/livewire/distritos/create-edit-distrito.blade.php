<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if ($activeDistrito->id)
            Editando
        @else
            Nuevo
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-4">        
            <div class="grid w-full grid-cols-1 gap-4 ">
                <!-- user -->
                <div class="w-full">
                    <x-custom.input wire:model="creator" label="Registrado por" disabled />
                </div>  
            </div>
            
            <section class="grid w-full grid-cols-1 gap-4">
                <!-- division -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedDivision" label="División" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($divisiones as $division)
                            <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
            
                <div class="w-full"> 
                    <!-- fecha creacion-->
                    <x-custom.flatpicker wire:model="fechaCreacion" label="Fecha de creación"
                         dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                         minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                         maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                     />
                </div> 

                <div class="w-full">   
                    <!-- nombre -->
                    <x-custom.input wire:model="nombre" class="w-full" label="Nombre" withError />       
                </div>
            </section>
            
            <!-- Buttoms -->
            <div class="flex">                  
                <div class="grid w-full grid-cols-2">
                    <div>
                        <x-button.primary class="my-5">Aceptar</x-button.primary>
                    </div>
                    <div class="flex justify-end">
                        @if($activeDistrito->id && ($activeDistrito->macollas->isEmpty()))
                            <x-button.secondary wire:click="confirmDeleteMSG()" class="my-5">Eliminar</x-button.secondary>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div> 
</div>

