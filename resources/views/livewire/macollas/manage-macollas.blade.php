<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Definición de macollas
    </h2>

    <div class="w-full p-0 lg:p-8">
        <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] "
        >   
        
            @include('livewire.macollas.create-edit-macolla', ['actionSectionName' => 'showCreateEditSection']) 

            <div  x-show="!showCreateEditSection" x-cloak class="flex flex-col w-full gap-8">
                <!-- selectores division / distrito -->
                <section class="grid w-full grid-cols-2 gap-4 lg:grid-cols-4 ">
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
                </section>
                
                <!-- table -->
                <section class="flex flex-col w-full">
                    <div class="flex flex-col-reverse w-full gap-4 lg:flex-row lg:justify-between">
                        <div class="flex items-center justify-end w-full">
                            <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                        </div>
                    </div>
                 
                    <div class="mt-3 ">
                        {{-- <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de macollas</h2> --}}
                        @if (count($this->macollas))
                            <div class="my-4">
                                {{ $this->macollas->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                        <table class="w-full overflow-hidden border rounded-md">
                            <thead>
                                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                    <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}" 
                                        class="w-4/12 px-1 text-left md:px-3 lg:py-1"
                                    >
                                        Nombre
                                    </x-table.th>
                                    <x-table.th class="flex justify-center w-3/12 px-1 text-left md:px-3 lg:py-1">
                                        Pozos asociados
                                    </x-table.th>
                                    <x-table.th class="w-3/12 px-1 text-left md:px-3 lg:py-1">Fecha de creación</x-table.th>
                                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                                </tr>
                            </thead>
                            
                            <tbody class="text-sm lg:text-base">
                                @forelse ($this->macollas as $macolla)
                                    <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                        <td class="w-4/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $macolla->nombre }}
                                        </td>
                                        <td class="justify-center w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $macolla->pozos_count }}
                                        </td>
                                        <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                                            {{ $macolla->createdAtToFormatedDate() }}
                                        </td>
                                        
                                        <!-- edit -->
                                        <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                            <x-button.only-icon wire:click="createEdit({{ $macolla->id }})" title="Editar">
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
    
                        @if (count($this->macollas))
                            <div class="my-4">
                                {{ $this->macollas->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif
                        
                    </div>
                </section>
                
            </div>
        </div>
    </div>
</div>

