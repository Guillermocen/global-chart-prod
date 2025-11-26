<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 rounded-lg shadow-md bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $showActiveSectionName }} = 'main'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    {{-- <h2 class="w-full my-4 text-2xl text-center text-font-color"> </h2> --}}

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-6">     
            <!-- selectores: division / distrito / macolla / pozo -->
            <section class="grid w-full grid-cols-1 gap-4">
                <!-- division -->
                <div class="w-full">
                    <x-custom.select wire:model.live="selectedDivision" label="División" disabled> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($this->divisiones as $division)
                            <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <!-- distrito -->
                <div class="w-full">
                    <x-custom.select wire:model.live="selectedDistrito" label="Distrito" disabled> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($this->distritos as $distrito)
                            <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                
                <!-- macolla -->
                <div class="w-full">
                    <x-custom.select wire:model="selectedMacolla" label="Macolla" disabled> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($this->macollas as $macolla)
                            <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                <!-- pozo -->
                <div  class="w-full">
                    <x-custom.input wire:model="activePozo.nombre" class="w-full" label="Pozo" disabled />       
                </div>
            </section>

            <hr>
            <!-- campos -->
            <div class="grid w-full grid-cols-1 gap-4">
                <!-- tipo pieza -->
                <div class="w-full">
                    <x-custom.select wire:model.live="tipoPiezaPozo" label="Tipo de pieza"> 
                        <option value="">--- Seleccione ---</option>
                        @foreach ($this->activePiezasPozo::PIEZAS as $pieza)
                            <option value="{{ $pieza }}">{{ $pieza }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <div  class="w-full">
                    <x-custom.input wire:model="activePiezasPozo.marca" 
                        class="w-full" label="Marca" withError />       
                </div>

                <div  class="w-full">
                    <x-custom.input wire:model="activePiezasPozo.modelo" 
                        class="w-full" label="Modelo" withError />       
                </div>

                <div  class="w-full">
                    @if($activePiezasPozo->id == null)
                        <x-custom.input wire:model="activePiezasPozo.serial" 
                            class="w-full" label="Serial" withError /> 
                    @else
                        <x-custom.input wire:model="activePiezasPozo.serial" 
                            class="w-full" label="Serial" withError  disabled  /> 
                    @endif      
                </div>

                <div  class="w-full">
                    <x-custom.input wire:model="activePiezasPozo.condicion" 
                        class="w-full" label="Condición" withError />       
                </div>

                <div  class="w-full">
                    <x-custom.input wire:model="activePiezasPozo.proveedor" 
                        class="w-full" label="Proveedor" withError />       
                </div>

                <div  class="w-full">
                    @if($activePiezasPozo->tipo_pieza == $activePiezasPozo::BOMBA)
                        <x-custom.input wire:model="activePiezasPozo.caudal" 
                            class="w-full" label="Caudal" withError />       
                    @else
                        <x-custom.input wire:model="activePiezasPozo.potencia" 
                            class="w-full" label="Potencia (hp)" withError />       
                    @endif
                </div>

            </div>  
            
            <!-- fechas -->
            <div class="grid w-full grid-cols-1 gap-4">
                <!-- selector fecha instalacion-->
                <div class="w-full">
                    <div x-data
                        x-init="
                            flatpickr($refs.flatpick, {
                                locale: 'es',
                                disableMobile: true,
                                enableTime: true,
                                dateFormat: 'd/m/Y H:i',
                                defaultDate:'{{ $dates['fechaInstalacion'] }}',
                                minDate: '01/01/2024 00:00:00',
                                maxDate: '{{ now()->format('d/m/Y H:i') }}'
                            });
                        " 
                        class="w-full rounded-lg bg-color-primary"
                    >  
                        <div  class="flex flex-col w-full ">
                            <x-custom.input wire:model.live="dates.fechaInstalacion" x-ref="flatpick"  placeholder="Seleccione fecha" class="w-full" label="Fecha de Instalación" withError />       
                        </div>
                    </div>
                </div>
                
                <!-- selector fecha averia-->
                <div class="w-full">
                    <div x-data  
                        x-init="
                            flatpickr($refs.flatpick, {
                                locale: 'es',
                                disableMobile: true,
                                enableTime: true,
                                dateFormat: 'd/m/Y H:i',
                                {{-- defaultDate:'{{ $dates['fechaInicio'] }}', --}}
                                minDate: '{{ $activePiezasPozo->id ? $dates['fechaInstalacion'] : '' }}',
                                maxDate: '{{ now()->format('d/m/Y H:i') }}'
                            });
                        " 
                        class="flex flex-col w-full rounded-lg bg-color-primary"
                    >  
                        <x-custom.input wire:model="dates.fechaAveria" x-ref="flatpick"  placeholder="Seleccione fecha" 
                            class="w-full" label="Fecha de avería" withError 
                        />       
                    </div>
                </div>
            </div>  


            <!-- observacion -->
            <div class="flex flex-col w-full">
                <x-custom.textarea wire:model="activePiezasPozo.observacion" label="Observación" 
                    id="textarea" cols="20" rows="3" class="resize-none" withError
                ></x-custom.textarea>
            </div>   

           <!-- Buttoms -->
            <section class="flex w-full"> 
                <div class="flex w-full">
                    <x-button.primary class="my-5">Aceptar</x-button.primary>
                </div>
            </section>
            
        </form>
    </div>
    
</div>

