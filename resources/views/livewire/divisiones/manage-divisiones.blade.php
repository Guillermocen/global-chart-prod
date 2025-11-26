<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Divisiones
    </h2>

    <div class="w-full p-0 lg:p-8">
        <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] ">   
        
            @include('livewire.divisiones.create-edit-division', ['actionSectionName' => 'showCreateEditSection']) 
           
            <div  x-show="!showCreateEditSection" x-cloak>

                <div class="flex flex-col-reverse w-full gap-4 lg:flex-row lg:justify-between">
                    <div class="w-full lg:w-5/12 xl:w-4/12 xxl:w-3/12">
                        <x-custom.input wire:model.live="searchString" type="text"  class="w-full" placeholder="Buscar..."/>
                    </div>

                    <div class="flex items-center justify-end w-full lg:w-4/12">
                        <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                    </div>
                </div>
             
                <div class="mt-3 ">
                    <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de pozos</h2>

                    <table class="w-full border rounded-md overflow-hidden">
                        <thead >
                            <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                <x-table.th class="w-1/12 px-1 text-left md:px-3 lg:py-1">#</x-table.th>
                                <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}" 
                                    class="w-9/12 px-1 text-left md:px-3 lg:py-1"
                                >Nombre</x-table.th>
                                <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                            </tr>
                        </thead>
                        
                        <tbody class="text-sm lg:text-base">
                            @forelse ($divisiones as $division)
                                <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                   <!-- # -->
                                    <td class="flex items-center w-1/12 px-1 md:px-3 lg:py-1">{{ $loop->index + 1 }}</td>
                                    <!-- nombre -->
                                    <td class="hidden px-1 lg:flex lg:w-9/12 md:px-3 lg:py-1 lg:items-center">
                                        {{ $division->nombre }}
                                    </td>
                                    
                                    <!-- edit -->
                                    <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                        <x-button.only-icon wire:click="createEdit({{ $division->id }})" title="Editar">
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

                    @if (count($divisiones))
                        <div class="my-4">
                            {{ $divisiones->links('vendor.livewire.tailwind') }}
                        </div>
                    @endif
                </div>
                
            </div>
        </div>
    </div>
</div>

