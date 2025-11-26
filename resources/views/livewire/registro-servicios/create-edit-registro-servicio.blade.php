<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if ($activeRegistroServicio->id)
            Editando
        @else
            Nuevo
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-6">     
            <!-- creator / date -->   
            <section class="grid w-full grid-cols-1 gap-4">
                <!-- date -->   
                <div class="w-full">
                    <x-custom.input value="{{ $date }}" label="Fecha" disabled />
                </div>

                <!-- user -->
                <div class="w-full">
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
                    <x-custom.select wire:model.live="selectedMacolla" wire:key="{{ $selectedDistrito }}" label="Macolla" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($macollas->where('distrito_id', $selectedDistrito) as $macolla)
                            <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                <!-- pozo -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedPozo" wire:key="{{ $selectedMacolla }}" label="Pozo" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($pozos->where('macolla_id', $selectedMacolla) as $pozo)
                                <option value="{{ $pozo->id }}">{{ $pozo->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
            </section>
                
            <!-- datos registro servicio -->
            <div x-data="{show: $wire.entangle('estaFinalizado').live}" class="grid w-full grid-cols-1 gap-4">
                <!-- tipo servicio -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedTipoServicio" label="Tipo de servicio" withError> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($tipoServicios as $tipoServicio)
                            <option value="{{ $tipoServicio->id }}">{{ $tipoServicio->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                            
                <!-- selector fecha inicio-->
                <div class="w-full">
                    <x-custom.flatpicker wire:model="dates.fechaInicio" label="Fecha de inicio"
                        enableTime="true"
                        dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME') }}" 
                        minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                        maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}"
                        withError
                    />
                </div>

                <!-- estatus -->
                <div class="w-full">
                    <x-custom.checkswitch wire:model.live="estaFinalizado" label="Finalizado"  
                        textRight stateText="Si,No" isLive="true"
                    />
                </div>
                
                <!-- selector fecha fin-->
                <div x-cloak x-show="show" class="w-full">
                    <x-custom.flatpicker wire:model="dates.fechaFin" label="Fecha de finalización"
                        enableTime="true"
                        dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME') }}" 
                        minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                        maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}"
                        withError
                    />
                </div>
            </div>

            <!-- observacion -->
            <div class="flex flex-col w-full">
                <x-custom.textarea wire:model="activeRegistroServicio.observacion" label="Observación" 
                    id="textarea" cols="20" rows="3" class="resize-none" withError
                ></x-custom.textarea>
            </div>


           <!-- Buttoms -->
            <div class="flex w-full">                  
                <div class="grid w-full grid-cols-2">
                    <div>
                        @if(is_null($activeRegistroServicio->fecha_fin))
                            <x-button.primary class="my-5">Aceptar</x-button.primary>
                        @endif
                    </div>
                    <div class="flex justify-end">
                        @if($activeRegistroServicio->id)
                            <x-button.secondary wire:click="confirmDeleteMSG()" class="my-5">Eliminar</x-button.secondary>
                        @endif
                    </div>
                </div>
            </div>  
        </form>
    </div>
    
</div>

