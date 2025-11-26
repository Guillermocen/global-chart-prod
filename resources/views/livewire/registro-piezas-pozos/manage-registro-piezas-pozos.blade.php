<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Registro de piezas de pozo
    </h2>

    <div x-data="{showActiveSection: @entangle('showActiveSection')}" class="w-full p-0 lg:p-8">
    
        <div class="p-4 overflow-hidden lg:min-h-[700px] ">   
        
            @include('livewire.registro-piezas-pozos.view-historial-piezas-pozo', [
                'showActiveSectionName' => 'showActiveSection', 
                'sectionValue' => 'showHistorialPiezasPozoSelected'
            ]) 

            @include('livewire.registro-piezas-pozos.create-edit-piezas-pozo', [
                'showActiveSectionName' => 'showActiveSection', 
                'sectionValue' => 'createEditPiezasPozoSelected'
            ]) 

            <div x-show="showActiveSection == 'main'" x-cloak class="flex flex-col w-full gap-8">

                <!-- selectores / division / distrito / macolla / pozo -->
                <section class="grid w-full grid-cols-1 gap-4 p-4 my-2 rounded-lg lg:grid-cols-4 bg-color-primary">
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
                                <option value="{{ $macolla->id }}" class="flex justify-between">
                                    {{ $macolla->nombre }}
                                </option>
                            @endforeach
                        </x-custom.select>
                    </div>
                </section>

                <!-- vista de tabla -->
                <section class="w-full p-2 rounded-lg lg:p-4 bg-color-primary">
                    <!-- table -->
                    <section class="flex flex-col w-full">
                        <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de pozos</h2>
                        
                        @if (count($this->pozosWithRegistroPiezasActives))
                            <div class="my-4">
                                {{ $this->pozosWithRegistroPiezasActives->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                        <table class="w-full overflow-hidden border rounded-md">
                            <thead>
                                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                    <x-table.th class="flex w-3/12 px-1 md:px-3 lg:py-1">Pozo</x-table.th>
                                    <x-table.th class="justify-center w-2/12 px-1 text-left md:px-3 lg:py-1">
                                        Bomba
                                    </x-table.th>
                                    <x-table.th class="justify-center w-2/12 px-1 text-left md:px-3 lg:py-1">
                                        Cabezal
                                    </x-table.th>
                                    <x-table.th class="justify-center w-2/12 px-1 text-left md:px-3 lg:py-1">
                                        Variador
                                    </x-table.th>
                                    <x-table.th class="flex justify-center w-3/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                                </tr>
                            </thead>
                            
                            <tbody class="text-xs lg:text-base">
                                @forelse ($this->pozosWithRegistroPiezasActives as $pozo)
                                    <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                        <!-- nombre pozo -->
                                        <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                            {{ $pozo->nombre }}
                                        </td>
                                        <!-- bomba -->
                                        <td class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1 lg:items-center">
                                            {{-- @if($pozo->piezasPozos->firstWhere('tipo_pieza', $activePiezasPozo::BOMBA)) --}}
                                            @if(
                                                $pozo->piezasPozos->whereNull('fecha_averia')
                                                ->firstWhere('tipo_pieza', $activePiezasPozo::BOMBA)
                                            )
                                                <span class="inline-block w-6 h-6 bg-green-600 rounded-full"></span>
                                            @else
                                                <span class="inline-block w-6 h-6 bg-red-600 rounded-full"></span>
                                            @endif
                                        </td>
                                        <!-- cabezal -->
                                        <td class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1 lg:items-center">
                                            {{-- @if($pozo->piezasPozos->firstWhere('tipo_pieza', $activePiezasPozo::CABEZAL)) --}}
                                            @if(
                                                $pozo->piezasPozos->whereNull('fecha_averia')
                                                ->firstWhere('tipo_pieza', $activePiezasPozo::CABEZAL)
                                            )
                                                <span class="inline-block w-6 h-6 bg-green-600 rounded-full"></span>
                                            @else
                                                <span class="inline-block w-6 h-6 bg-red-600 rounded-full"></span>
                                            @endif
                                        </td>
                                        <!-- variador -->
                                        <td class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1 lg:items-center">
                                            {{-- @if($pozo->piezasPozos->firstWhere('tipo_pieza', $activePiezasPozo::VARIADOR)) --}}
                                            @if(
                                                $pozo->piezasPozos->whereNull('fecha_averia')
                                                ->firstWhere('tipo_pieza', $activePiezasPozo::VARIADOR)
                                            )
                                                <span class="inline-block w-6 h-6 bg-green-600 rounded-full"></span>
                                            @else
                                                <span class="inline-block w-6 h-6 bg-red-600 rounded-full"></span>
                                            @endif
                                        </td>

                                        <!-- historial edit -->
                                        <td class="flex items-center justify-center w-3/12 gap-2 px-1 lg:gap-5 md:px-3 lg:py-1">
                                            <x-button.only-icon wire:click="viewHistorialPiezasPozoSection({{ $pozo->id }})" title="Historial">
                                                <i class="fas fa-history" title="Historial"></i>
                                            </x-button.only-icon>

                                            <x-button.only-icon wire:click="createEdit({{ $pozo->id }})" title="Editar">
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
        
                        @if (count($this->pozosWithRegistroPiezasActives))
                            <div class="my-4">
                                {{ $this->pozosWithRegistroPiezasActives->links('vendor.livewire.tailwind') }}
                            </div>
                        @endif

                    </section>
                </section>
                
            </div>
        </div>
    </div>
</div>

