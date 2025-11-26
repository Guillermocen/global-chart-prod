<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-2 rounded-lg lg:p-4 bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        @if ($activeRegistroPozo->id)
            Editando
        @else
            Nuevo
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='confirmationMSG' class="space-y-6">     
            <!-- creator / date -->   
            <div class="grid w-full grid-cols-1 gap-4">
                 <!-- date -->   
                 <div class="w-full">
                    <x-custom.input value="{{ $date }}" label="Fecha" disabled />
                </div>

                <!-- user -->
                <div class="w-full">
                    <x-custom.input value="{{ $creator }}" label="Registrado por" disabled />
                </div>  
            </div>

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
                
            <!-- datos registro pozo -->
            <div x-data="{isActive: $wire.entangle('activeRegistroPozo.is_active')}" class="flex flex-col space-y-4">
                <!-- estatus -->
                <div class="flex flex-col w-full gap-4">
                    <!-- estatus -->
                    <div class="w-full lg:w-4/12">
                        <x-custom.checkswitch wire:model="activeRegistroPozo.is_active" label="Estatus" textRight />
                    </div>
                </div>

                <!-- potencial diario / acumulado -->
                <div class="flex flex-col w-full gap-4">
                    <div  class="w-full lg:w-4/12">
                        <x-custom.input wire:model="activeRegistroPozo.potencial_diario" 
                            class="w-full" label="Potencial diario" withError />       
                    </div>

                    <div  class="w-full lg:w-4/12">
                        <x-custom.input wire:model="activeRegistroPozo.potencial_acumulado" 
                            class="w-full" label="Potencial acumulado" withError />       
                    </div>
                </div>  

                <!-- observacion -->
                <div x-cloak x-show="!isActive" class="flex flex-col w-full">
                    <x-custom.textarea wire:model="activeRegistroPozo.observacion" label="Observación" 
                        id="textarea" cols="20" rows="3" class="resize-none" withError
                    ></x-custom.textarea>
                </div>
              
            </div>

           <!-- Buttoms -->
            <div class="flex w-full ">                  
                <div class="flex w-full">
                    <x-button.primary class="my-5">Aceptar</x-button.primary>
                </div>
            </div>
            
        </form>
    </div>
    
</div>

