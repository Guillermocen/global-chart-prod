<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if ($activePozo->id)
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

            <!-- selectores division distrito macolla -->
            <section class="grid w-full grid-cols-1 gap-4 ">
                    <!-- division -->
                    <div class="w-full">
                        <x-custom.select wire:model.live="selectedDivision" label="División" withError> 
                            <option value="">--- Seleccione ---</option>
                            @foreach ($this->divisiones as $division)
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

                <!-- fecha creacion-->
                <x-custom.flatpicker wire:model="fechaCreacion" label="Fecha de creación"
                    enableTime="true"
                    dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME') }}" 
                    minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                    maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}" 
                />
            </section>

            <!-- datos pozo -->
            <div class="grid w-full grid-cols-1 gap-4 ">
                <x-custom.input wire:model="nombre" class="w-full" label="Nombre" withError />       

                <!-- planes -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedPlan" label="Plan" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($this->planes as $plan)
                            @if($plan->esta_completado || ($plan->pozos_count >= $plan->cant_pozos))
                                <option value="" disabled>{{ $plan->nombre }}</option>
                            @else
                                <option value="{{ $plan->id }}">{{ $plan->nombre }}</option> 
                            @endif
                        @endforeach
                    </x-custom.select>
                </div>
            </div>

           <!-- Buttoms -->
            <div class="flex w-full ">                  
                <div class="grid w-full grid-cols-2">
                    <div>
                        <x-button.primary class="my-5">Aceptar</x-button.primary>
                    </div>
                    <div class="flex justify-end">
                        @if($activePozo->id && ($activePozo->registroPozos->isEmpty()))
                            <x-button.secondary wire:click="confirmDeleteMSG()" class="my-5">Eliminar</x-button.secondary>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
    
</div>

