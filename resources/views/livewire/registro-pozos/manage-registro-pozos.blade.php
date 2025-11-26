<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Registro diario de pozos
    </h2>

    <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" class="w-full p-0 lg:p-8">
    
        <div class="p-4 overflow-hidden lg:min-h-[700px] ">   
        
            @include('livewire.registro-pozos.create-edit-registro-pozo', ['actionSectionName' => 'showCreateEditSection']) 
        

            <div x-show="!showCreateEditSection" x-cloak class="flex flex-col w-full gap-8">

                <!-- selectores / division / distrito / macolla -->
                <section class="grid w-full grid-cols-2 gap-4 p-4 my-2 rounded-lg lg:grid-cols-4 bg-color-primary">
                    <div class="w-full">
                        <!-- fecha creacion-->
                        <x-custom.flatpicker wire:model.live="dates.latest" label="Fecha de creación"
                            dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                            defaultDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}"
                            minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                            maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                        />

                        <!-- loader -->
                        <x-custom.dateLoader wire:target="dates.latest" />
                    </div>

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
                            {{-- $distritos->where('division_id', $selectedDivision) --}}
                            @foreach ($this->distritos as $distrito)
                                <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                            @endforeach
                        </x-custom.select>
                    </div>

                    <!-- macolla -->
                    <div class="w-full">
                        <x-custom.select wire:model.live="selectedMacolla" label="Macolla"> 
                            <option value="">--- Seleccione ---</option>
                            {{-- $macollas->where('distrito_id', $selectedDistrito) --}}
                            @foreach ($this->macollas as $macolla)
                                <option value="{{ $macolla->id }}" class="flex justify-between">
                                    {{ $macolla->nombre }}
                                </option>
                            @endforeach
                        </x-custom.select>
                    </div>

                </section>
                
                <section class="grid w-full grid-cols-2 gap-3 p-2 rounded-lg lg:p-4 bg-color-primary sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 xxl:grid-cols-6 lg:mt-4">   
                    @forelse ($this->pozos as $pozo)
                        <article wire:click="createEdit({{ $pozo->id }})"
                            class="flex flex-col overflow-hidden border rounded-lg cursor-pointer "
                        >                    
                            <p class="px-4 py-2 text-xl font-semibold text-font-color">{{ $pozo->nombre }}</p>
                            <hr>
                            
                            <div class="flex justify-between w-full gap-2 px-4 py-2">
                                <p class="text-sm italic text-font-color">
                                    Registrado:
                                    @if($this->registeredPozos->contains($pozo->id))
                                        Si
                                    @else
                                        No
                                    @endif
                                </p>
                                <div>
                                    @if($this->registeredPozos->contains($pozo->id))
                                        <span class="inline-block w-4 h-4 bg-green-600 rounded-full"></span>
                                    @else
                                        <span class="inline-block w-4 h-4 bg-gray-600 rounded-full"></span>
                                    @endif
                                </div>
                            </div>
                            
                        </article>
                    @empty
                        <p class="w-full col-span-10 text-lg text-center text-font-color">
                            No hay registros para mostrar
                        </p>
                    @endforelse
                </section>
            </div>
        </div>
    </div>
</div>

