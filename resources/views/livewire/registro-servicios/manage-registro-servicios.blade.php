<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Lista de Servicios en curso
    </h2>

    <div class="w-full p-0 lg:p-8">
        <div x-data="{showCreateEditSection: $wire.entangle('showCreateEditSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] "
        >   
        
            @include('livewire.registro-servicios.create-edit-registro-servicio', ['actionSectionName' => 'showCreateEditSection']) 

            <div  x-show="!showCreateEditSection" x-cloak class="flex flex-col w-full gap-8">
                
                <!-- table -->
                <section class="flex flex-col w-full">
                    <div class="grid w-full grid-cols-2 gap-4 lg:justify-between">
                        <div class=""> 
                            <x-custom.select wire:model.live="selectedStatusRegistroServicio" label="Estatus de servicio" 
                                class=" lg:w-4/12"
                            > 
                                @foreach ($statusRegistroServicios as $statusRegistroServicio)
                                    <option value="{{ $statusRegistroServicio['value'] }}">{{ $statusRegistroServicio['title'] }}</option>
                                @endforeach
                            </x-custom.select>
                        </div>
                        <div class="flex items-end justify-end">
                            <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                        </div>
                    </div>
                 
                    <div class="mt-3 ">
                        <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de servicios</h2>
                        @if (count($this->registroServicios))
                            <div class="my-4">
                                {{ $this->registroServicios->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                        <table class="w-full overflow-hidden border rounded-md">
                            <thead>
                                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                    <x-table.th class="flex w-5/12 px-1 lg:w-4/12 md:px-3 lg:py-1">Tipo de servicio</x-table.th>
                                    <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}" 
                                        class="hidden w-3/12 px-1 text-left lg:flex md:px-3 lg:py-1"
                                    >
                                        Pozo
                                    </x-table.th>
                                    <x-table.th wire:click="sortBy('fecha_inicio')" sortable direction="{{ $sortDirection }}" 
                                        class="w-5/12 px-1 text-left lg:w-3/12 md:px-3 lg:py-1"
                                    >
                                        Fecha de inicio
                                    </x-table.th>
                                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                                </tr>
                            </thead>
                            
                            <tbody class="text-sm lg:text-base">
                                @forelse ($this->registroServicios as $registroSEC)
                                    <tr x-data="{ expanded: false }" class="flex w-full py-1 text-sm border text-font-color lg:text-base">
                                        <!-- tipo servicio -->
                                        <td class="w-5/12 px-1 lg:w-4/12 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            <p>{{ $registroSEC->servicio->nombre }}</p>
                                            <p class="text-xs lg:hidden">{{ $registroSEC->pozo->nombre }}</p>
                                        </td>
                                        <!-- nombre -->
                                        <td class="hidden w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $registroSEC->pozo->nombre }}
                                        </td>
                                        <!-- fecha inicio -->
                                        <td class="w-5/12 px-1 lg:w-3/12 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $registroSEC->fecha_inicio->format('d/m/Y H:i') }}
                                        </td>
                                        
                                        <!-- edit -->
                                        <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                            <x-button.only-icon wire:click="createEdit({{ $registroSEC->id }})" title="Editar">
                                                <i class="far fa-money-check-edit" title="Editar"></i>
                                            </x-button.only-icon>
                                        </td>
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
                        
                    </div>
                </section>
                
            </div>
        </div>
    </div>
</div>

