<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 rounded-lg shadow-md bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $showActiveSectionName }} = 'main'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-2xl text-center text-font-color">
        Pozos del plan {{ $activePlan->nombre }}
    </h2>

    {{-- <div class="grid w-full grid-cols-1 lg:grid-cols-4">
        <div  class="w-full">
            <x-custom.input wire:model="activePlan.nombre" 
                class="w-full" label="Nombre" withError />       
        </div>
    </div> --}}

    <h2 class="w-full my-3 text-2xl text-center text-font-color">
        Lista de pozos para seleccionar
    </h2>   
    
    <div class="w-full">
        <!-- selectores / division / distrito / macolla -->
        <section class="grid w-full grid-cols-1 gap-4 lg:grid-cols-5">
            <!-- division -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedDivision" label="División" > 
                    <option value="">--- Seleccione ---</option>
                    @foreach ($this->divisiones as $division)
                        <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- distrito -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedDistrito" label="Distrito" > 
                    <option value="">--- Seleccione ---</option>
                    @foreach ($this->distritos as $distrito)
                        <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- macolla -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedMacolla" label="Macolla"> 
                    <option value="">--- Seleccione ---</option>
                    @foreach ($this->macollas as $macolla)
                        <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
        </section>
            {{ $listaPozosAsociados }}
        @if (count($this->pozos))
            <div class="my-4">
                {{ $this->pozos->links('vendor.livewire.tailwind') }}
            </div>
        @endif
        <!-- table -->
        <section class="grid w-full grid-cols-2 gap-3 p-2 rounded-lg lg:p-4 bg-color-primary sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 xxl:grid-cols-6 lg:mt-4">      
            @forelse ($this->pozos as $pozo)
                <div wire:click="togglePozoToList({{ $pozo->id }})"
                    class="flex overflow-hidden border rounded-lg cursor-pointer "
                >       
                    <div class="flex items-center w-3/12 px-3 border-r">
                        @if($listaPozosAsociados->contains($pozo->id))
                            <span class="inline-block w-6 h-6 bg-green-600 rounded-full"></span>
                        @else
                            <span class="inline-block w-6 h-6 bg-red-600 rounded-full"></span>
                        @endif
                    </div>

                    <p class="w-9/12 px-4 py-2 text-xl font-semibold select-none text-font-color">{{ $pozo->nombre }}</p>
                </div>
            @empty
                <p class="w-full col-span-10 text-lg text-center text-font-color">
                    No hay registros para mostrar
                </p>
            @endforelse
        </section>
        
        @if (count($this->pozos))
            <div class="my-4">
                {{ $this->pozos->links('vendor.livewire.tailwind') }}
            </div>
        @endif
    </div>
    <!-- Buttoms -->
    <section class="flex flex-col-reverse justify-center w-full lg:flex-row"> 

        <div class="flex w-full lg:w-12/12 lg:justify-center">
            @if($selectedMacolla) 
                <x-button.primary class="my-5" wire:click="saveAsociarPozosPlan({{ $activePlan->id }})">Aceptar</x-button.primary>
            @else
                <x-button.primary class="my-5 cursor-not-allowed " disabled>Aceptar</x-button.primary>
            @endif
        </div>
    </section>
</div>
