<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-2 rounded-lg lg:p-4 bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if ($activeRegistroTaladro->id)
            Editando registro 
        @else
            Nuevo registro 
        @endif
        taladro {{ $activeTaladro->nombre }}
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-6">     
            <!-- creator / date -->   
            <section class="grid w-full grid-cols-1 gap-4 ">
                <!-- date -->   
                <div class="w-ful">
                    <x-custom.input value="{{ $date }}" label="Fecha" disabled />
                </div>

                <!-- user -->
                <div class="w-ful">
                    <x-custom.input value="{{ $creator }}" label="Registrado por" disabled />
                </div>  
                
            </section>
            
            <!-- selectores: division / distrito / macolla -->
            <section class="grid w-full grid-cols-1 gap-4">
                <!-- division -->
                <div class="w-full">
                    <x-custom.select wire:model.live="selectedDivision" label="División" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($divisiones as $division)
                            <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <!-- distrito -->
                <div class="w-full">
                    <x-custom.select wire:model.live="selectedDistrito" wire:key="{{ $selectedDivision }}" label="Distrito" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($distritos->where('division_id', $selectedDivision) as $distrito)
                            <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <!-- macolla -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedMacolla" wire:key="{{ $selectedDistrito }}" label="Macolla" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($macollas->where('distrito_id', $selectedDistrito) as $macolla)
                            <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

            </section>
                
            <!-- datos registro taladro -->
            <section x-data="{isActive: $wire.entangle('activeRegistroTaladro.is_active')}" class="flex flex-col space-y-4">
                <!-- estatus -->
                <div class="grid w-full grid-cols-1 gap-4">
                    <!-- taladro -->
                    <div  class="w-full">
                        <x-custom.input wire:model="activeTaladro.nombre" class="w-full" label="Taladro" disabled />       
                    </div>

                    <!-- estatus -->
                    <div class="w-full">
                        <x-custom.checkswitch wire:model="activeRegistroTaladro.is_active" label="Estatus" textRight />
                    </div>
                </div>
                <!-- observacion -->
                <div class="flex flex-col w-full">
                    <x-custom.textarea wire:model="activeRegistroTaladro.observacion" label="Observación" 
                        id="textarea" cols="20" rows="4" class="resize-none" withError
                    ></x-custom.textarea>
                </div>
            </section>

           <!-- Buttoms -->
            <section class="flex w-full ">                  
                <div class="flex w-full">
                    <x-button.primary class="my-5 ">Aceptar</x-button.primary>
                </div>
            </section>
            
        </form>
    </div>
    
</div>

