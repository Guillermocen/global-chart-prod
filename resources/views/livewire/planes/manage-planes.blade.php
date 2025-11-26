<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Planes
    </h2>

    <div x-data="{showActiveSection: @entangle('showActiveSection')}" class="w-full p-0 lg:p-8">
    
        <div class="p-4 overflow-hidden lg:min-h-[700px] ">   
        
            {{-- @include('livewire.planes.asociar-pozos-plan', [
                'showActiveSectionName' => 'showActiveSection', 
                'sectionValue' => 'viewAsociarPozosPlan'
            ])  --}}

            @include('livewire.planes.pozos-asociados-plan', [
                'showActiveSectionName' => 'showActiveSection', 
                'sectionValue' => 'viewPozosAsociadosPlan'
            ]) 

            @include('livewire.planes.create-edit-plan', [
                'showActiveSectionName' => 'showActiveSection', 
                'sectionValue' => 'createEditPlan'
            ]) 


            <div x-show="showActiveSection == 'main'" x-cloak class="flex flex-col w-full gap-8">

                <!-- vista de tabla -->
                <section class="w-full p-2 rounded-lg lg:p-4 bg-color-primary">
                    <div class="flex flex-col-reverse w-full gap-4 lg:flex-row lg:justify-between">
                        <div class="flex items-center justify-end w-full ">
                            <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                        </div>
                    </div>

                    <!-- table -->
                    <section class="flex flex-col w-full mt-3">

                        @if (count($this->planes))
                            <div class="my-4">
                                {{ $this->planes->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                        <table class="w-full overflow-hidden border rounded-md">
                            <thead>
                                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                    <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}"
                                        class="flex w-3/12 px-1 md:px-3 lg:py-1"
                                    >
                                        Plan
                                    </x-table.th>
                                    <x-table.th class="w-3/12 px-1 text-left md:px-3 lg:py-1">
                                        Fecha de creación
                                    </x-table.th>
                                    <x-table.th class="justify-center w-2/12 px-1 text-left md:px-3 lg:py-1">
                                        Pozos asociados
                                    </x-table.th>
                                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Completado</x-table.th>
                                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                                </tr>
                            </thead>

                            <tbody class="text-xs lg:text-base">
                                @forelse ($this->planes as $plan)
                                    <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                        <!-- plan -->
                                        <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                           {{ $plan->nombre}}
                                        </td>
                                        <!-- fecha -->
                                        <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $plan->createdAtToFormatedDate() }}
                                        </td>
                                        <!-- cant pozos -->
                                        <td class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1 lg:items-center">
                                            {{ $plan->pozos_count .'/'. $plan->cant_pozos }}
                                        </td>
                                        <!-- estatus -->
                                        <td class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                            {{ $plan->esta_completado ? 'SI ' : 'NO' }}
                                        </td>
                        
                                        <!-- historial edit -->
                                        <td class="flex items-center justify-center w-2/12 gap-3 px-1 md:px-3 lg:py-1">
                                             <!-- ver piezas -->
                                            <x-button.only-icon wire:click="viewPozosAsociadosPlan({{ $plan->id }})" title="Pozos asociados" >
                                                <i class="fas fa-project-diagram" title="Pozos asociados"></i>
                                            </x-button.only-icon>
                                            
                                            <x-button.only-icon wire:click="createEdit({{ $plan->id }})" title="Editar">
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
        
                        @if (count($this->planes))
                            <div class="my-4">
                                {{ $this->planes->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                    </section>
                </section>
                
            </div>
        </div>
    </div>
</div>

