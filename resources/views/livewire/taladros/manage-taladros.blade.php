<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Definición de taladros
    </h2>

    <div class="w-full p-0 lg:p-8">
        <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] "
        >   
        
            @include('livewire.taladros.create-edit-taladro', ['actionSectionName' => 'showCreateEditSection']) 

            <div  x-show="!showCreateEditSection" x-cloak class="flex flex-col w-full gap-8"> 
                <!-- table -->
                <section class="flex flex-col w-full">
                    <div class="flex flex-col-reverse w-full gap-4 lg:flex-row lg:justify-between">
                        <div class="flex items-center justify-end w-full ">
                            <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                        </div>
                    </div>
                 
                    <div class="mt-3 "> 
                        @if (count($this->taladros))
                            <div class="my-4">
                                {{ $this->taladros->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                        <table class="w-full overflow-hidden border rounded-md">
                            <thead>
                                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                    <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}" 
                                        class="w-7/12 px-1 text-left md:px-3 lg:py-1"
                                    >
                                        Nombre
                                    </x-table.th>
                                    <x-table.th class="w-3/12 px-1 text-left md:px-3 lg:py-1">Fecha de creación</x-table.th>
                                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                                </tr>
                            </thead>
                            
                            <tbody class="text-sm lg:text-base">
                                @forelse ($this->taladros as $taladro)
                                    <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                        <!-- nombre -->
                                        <td class="w-7/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $taladro->nombre }}
                                        </td>
                                  
                                        <!-- # -->
                                        <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                                            {{ $taladro->createdAtToFormatedDate() }}
                                        </td>
                                        
                                        <!-- edit -->
                                        <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                            <x-button.only-icon wire:click="createEdit({{ $taladro->id }})" title="Editar">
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
    
                        @if (count($this->taladros))
                            <div class="my-4">
                                {{ $this->taladros->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif
                        
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

