<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-6">     
            <!-- creator / date -->   
            <section class="flex flex-col-reverse w-full gap-3 lg:flex-row lg:gap-0 lg:justify-between">
                <!-- user -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.input value="{{ $creator }}" label="Registrado por" disabled />
                </div>  
                <!-- date -->   
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.input value="{{ $date }}" label="Registrado por" disabled />
                </div>
            </section>

            
            <!-- selectores: division / distrito / macolla -->
            <section class="flex flex-col w-full gap-2 lg:flex-row lg:gap-4">
                <!-- division -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model.live="selectedDivision" label="División" disabled > 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($divisiones as $division)
                            <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                <!-- distrito -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model.live="selectedDistrito" wire:key="{{ $selectedDivision }}" label="Distrito" disabled > 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($distritos->where('division_id', $selectedDivision) as $distrito)
                            <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                <!-- macolla -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model.live="selectedMacolla" wire:key="{{ $selectedDistrito }}" label="Macolla" disabled > 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($macollas->where('distrito_id', $selectedDistrito) as $macolla)
                            <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                <!-- pozo -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model="selectedPozo" wire:key="{{ $selectedMacolla }}" label="Pozo" disabled > 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($pozos->where('macolla_id', $selectedMacolla) as $pozo)
                            <option value="{{ $pozo->id }}">{{ $pozo->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
            </section>
                
            <!-- datos registro servicio -->
            <div class="flex flex-col gap-2 lg:gap-4 lg:flex-row">
                <!-- tipo servicio -->
                <div class="w-full lg:w-5/12 xl:w-3/12">
                    <x-custom.select wire:model="selectedTipoServicio" label="Tipo de servicio" disabled > 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($tipoServicios as $tipoServicio)
                            <option value="{{ $tipoServicio->id }}">{{ $tipoServicio->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                            
                <!-- selector fecha inicio-->
                <div class="w-full lg:w-5/12 xl:w-3/12">
                    <div x-data disabled
                        x-init="
                            flatpickr($refs.flatpick, {
                                locale: 'es',
                                disableMobile: true,
                                enableTime: true,
                                dateFormat: 'd/m/Y H:i',
                                defaultDate:'{{ $dates['fechaInicio'] }}',
                                minDate: '01/01/2024 00:00:00',
                                maxDate: '{{ now()->format('d/m/Y H:i') }}'
                            });
                        " 
                        class="w-full rounded-lg bg-color-primary"
                    >  
                        <div  class="flex flex-col w-full ">
                            <x-custom.input wire:model.live="dates.fechaInicio" x-ref="flatpick"  placeholder="Seleccione fecha" class="w-full" label="Fecha de registro"  />       
                        </div>
                    </div>
                </div>

                <!-- estatus -->
                <div class="w-full lg:w-5/12 xl:w-3/12">
                    <x-custom.checkswitch wire:model.live="isFinished" label="Finalizado"  
                        textRight stateText="Si,No" disabled
                    />
                </div>
                
                <!-- selector fecha fin-->
                <div class="w-full lg:w-5/12 xl:w-3/12">
                    <div x-data disabled
                        x-init="
                            flatpickr($refs.flatpick, {
                                locale: 'es',
                                disableMobile: true,
                                enableTime: true,
                                dateFormat: 'd/m/Y H:i',
                                {{-- defaultDate:'{{ $dates['fechaInicio'] }}', --}}
                                minDate: '{{ $dates['fechaInicio'] }}',
                                maxDate: '{{ now()->format('d/m/Y H:i') }}'
                            });
                        " 
                        class="flex flex-col w-full rounded-lg bg-color-primary"
                    >  
                        <x-custom.input wire:model="dates.fechaFin" x-ref="flatpick"  placeholder="Seleccione fecha" 
                            class="w-full" label="Fecha de registro"  
                        />       
                    </div>
                </div>
            </div>

            <!-- observacion -->
            <div class="flex flex-col w-full">
                <x-custom.textarea wire:model="activeRegistroServicio.observacion" label="Observación" 
                    id="textarea" cols="20" rows="3" class="resize-none" disabled 
                ></x-custom.textarea>
            </div>
            
        </form>
    </div>
    
</div>

