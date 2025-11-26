<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Lista de Servicios Ejecutados
    </h2>

    <div class="w-full p-0 lg:p-8">
            
        <!-- selectores: division / distrito / macolla -->
        <section class="grid flex-col w-full grid-cols-2 gap-2 px-2 py-2 mb-2 rounded-lg lg:flex-row lg:gap-4 bg-color-primary xl:grid-cols-5 lg:px-4 lg:py-4">
            <!-- division -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedDivision" label="División" withError> 
                    <option value="">Todos</option>
                    @foreach ($divisiones as $division)
                        <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- distrito -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedDistrito" wire:key="{{ $selectedDivision }}" label="Distrito" withError> 
                    <option value="">Todos</option>
                    @foreach ($distritos->where('division_id', $selectedDivision) as $distrito)
                        <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- macolla -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedMacolla" wire:key="{{ $selectedDistrito }}" label="Macolla" withError> 
                    <option value="">Todos</option>
                    @foreach ($macollas->where('distrito_id', $selectedDistrito) as $macolla)
                        <option value="{{ $macolla->id }}">{{ $macolla->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- pozo -->
            <div class="w-full">
                <x-custom.select wire:model="selectedPozo" wire:key="{{ $selectedMacolla }}" label="Pozo" withError> 
                    <option value="">Todos</option>
                    @foreach ($pozos->where('macolla_id', $selectedMacolla) as $pozo)
                        <option value="{{ $pozo->id }}">{{ $pozo->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
            <!-- tipo servicio -->
            <div class="w-full">
                <x-custom.select wire:model.live="selectedTipoServicio" label="Tipo de servicio" withError> 
                    <option value="">Todos</option>
                    @foreach ($tipoServicios as $tipoServicio)
                        <option value="{{ $tipoServicio->id }}">{{ $tipoServicio->nombre }}</option>
                    @endforeach
                </x-custom.select>
            </div>
        </section>



        <div x-data="{showCreateEditSection: $wire.entangle('showCreateEditSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] "
        >   
        
            {{-- @include('livewire.consultas.lista-servicios.view-registro-servicio', ['actionSectionName' => 'showCreateEditSection'])  --}}

            <div x-cloak x-show="!showCreateEditSection" class="flex flex-col w-full gap-8">
                <!-- table -->
                <section class="flex flex-col w-full">
                    {{-- <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de servicios ejecutados</h2> --}}
                       
                    @if (count($this->registroServicios))
                        <div class="my-4">
                            {{ $this->registroServicios->links('vendor.livewire.tailwind') }}
                        </div>
                    @endif

                    <table class="w-full overflow-hidden border rounded-md">
                        <thead>
                            <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                <x-table.th class="flex w-4/12 px-1 md:px-3 lg:py-1">Tipo de servicio</x-table.th>
                                <x-table.th direction="{{ $sortDirection }}" class="w-2/12 px-1 text-left md:px-3 lg:py-1">
                                    Pozo
                                </x-table.th>
                                <x-table.th direction="{{ $sortDirection }}" class="w-3/12 px-1 text-left md:px-3 lg:py-1">
                                    Fecha de inicio
                                </x-table.th>
                                <x-table.th wire:click="sortBy('fecha_fin')" sortable direction="{{ $sortDirection }}" 
                                    class="w-3/12 px-1 text-left md:px-3 lg:py-1"
                                >
                                    Fecha de fin
                                </x-table.th>
                                {{-- <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th> --}}
                            </tr>
                        </thead>
                        
                        <tbody class="text-xs lg:text-base">
                            @forelse ($this->registroServicios as $registroServicio)
                                <tr x-data="{ expanded: false }" class="flex w-full py-1 text-sm border text-font-color lg:text-base">
                                    <!-- tipo servicio -->
                                    <td class="w-4/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                        {{ $registroServicio->servicio->nombre }}
                                    </td>
                                    <!-- nombre -->
                                    <td class="w-2/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                        {{ $registroServicio->pozo->nombre }}
                                    </td>
                                    <!-- fecha inicio -->
                                    <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                        {{ $registroServicio->fecha_inicio->format('d/m/Y H:i') }}
                                    </td>
                                    <!-- fecha fin -->
                                    <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                        {{ $registroServicio->fecha_fin->format('d/m/Y H:i') }}
                                    </td>
                                    
                                    <!-- edit -->
                                    {{-- <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                        <x-button.only-icon wire:click="createEdit({{ $registroServicio->id }})" title="Editar">
                                            <i class="far fa-money-check-edit" title="Editar"></i>
                                        </x-button.only-icon>
                                    </td> --}}
                                </tr>
                            @empty
                                <tr class="flex w-full">
                                    <td class="w-full px-1 text-left text-font-color md:px-3 lg:py-1 " colspan="3">
                                        No hay registros para mostrar
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
    
                    @if (count($this->registroServicios))
                        <div class="my-4">
                            {{ $this->registroServicios->links('vendor.livewire.tailwind') }}
                        </div>
                    @endif
                </section>
            </div>

        </div>
    </div>
</div>


