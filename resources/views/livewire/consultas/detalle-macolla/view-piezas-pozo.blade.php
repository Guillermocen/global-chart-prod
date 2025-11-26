<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 rounded-lg shadow-md bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $showActiveSectionName }} = 'showDetallePozo'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>

    <h2 class="text-[20px] w-full mb-5 uppercase text-font-color  lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-bold p-4 ">
        Pozo {{ $activePozo->nombre }}
    </h2>

    <!-- piezas activas -->
    <section class="my-4">
        <h2 class="w-full my-1 text-xl text-center text-font-color">Piezas activas</h2>
    </section>

    <!-- table -->
    <section class="flex flex-col w-full p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px]">
        
        <div class="mt-3 ">
            <h2 class="w-full my-1 text-xl text-center text-font-color">Historial de piezas</h2>
            
            @if (count($this->historialPiezasPozo))
                <div class="my-4">
                    {{ $this->historialPiezasPozo->links('vendor.livewire.tailwind') }}
                </div>
            @endif

            <table class="w-full overflow-hidden border rounded-md ">
                <thead>
                    <tr class="flex w-full font-bold text-black bg-gray-200 ">
                        <x-table.th wire:click="sortBy('nombrePozo')" sortable direction="{{ $sortDirection }}" 
                            class="w-3/12 px-1 text-left md:px-3 lg:py-1"
                        >
                            Tipo de Pieza
                        </x-table.th>
                        <x-table.th class="flex w-3/12 px-1 lg:w-2/12 md:px-3 lg:py-1">Condición</x-table.th>
                        <x-table.th class="hidden px-1 lg:flex lg:w-3/12 md:px-3 lg:py-1">Fecha de Instalación</x-table.th>
                        <x-table.th class="flex w-4/12 px-1 lg:w-3/12 md:px-3 lg:py-1">Fecha de Avería</x-table.th>
                        <x-table.th class="flex justify-center w-2/12 px-1 lg:w-1/12 md:px-3 lg:py-1">Acciones</x-table.th>
                    </tr>
                </thead>
                
                <tbody class="text-sm lg:text-base">
                    @forelse ($this->historialPiezasPozo as $piezaPozo)
                        <tr x-data="{ showExtraData: false }" class="flex flex-wrap w-full py-1 border text-font-color">
                            <!-- nombre -->
                            <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                {{ $piezaPozo->tipo_pieza }}
                            </td>
                            <!-- condicion -->
                            <td class="w-2/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                {{ $piezaPozo->condicion }}
                            </td>

                            <td class="items-center hidden px-1 lg:flex lg:w-3/12 md:px-3 lg:py-1">
                                {{ $piezaPozo->fecha_instalacion->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}
                            </td>

                            <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                                @if($piezaPozo->fecha_averia)
                                    {{ $piezaPozo->fecha_averia->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}
                                @endif
                            </td>

                            <!-- btn -->
                            <td  class="flex items-center justify-center w-1/12 px-1 py-1 text-xl select-none text-blue-global" title="Ver mas">
                                <div x-on:click="showExtraData= !showExtraData" x-bind:title="!showExtraData ? 'Expandir' : 'Contraer'"
                                    class="flex items-center justify-center cursor-pointer w-14 h-14"
                                >
                                    <i x-show="!showExtraData" class="fa-lg fas fa-caret-circle-down"></i>
                                    <i x-cloak x-show="showExtraData" class="fa-lg far fa-caret-circle-up"></i>
                                </div>
                            </td>
                            
                            <td x-cloak x-show="showExtraData" x-collapse.duration.100ms
                                class="flex flex-wrap w-full px-1 bg-color-complementary md:px-3 border-t-gray-100 lg:flex-row"
                            >
                                <!-- titulos -->
                                <ul class="grid w-6/12 grid-rows-4 mx-auto font-bold">
                                    <li>Fecha de Instalación</li>
                                    <li>Marca</li>
                                    <li>Modelo</li>
                                    <li>Serial</li>
                                    @if($piezaPozo->tipo_pieza == $piezaPozo::BOMBA)
                                        <li>Caudal</li>
                                    @else
                                        <li>Potencia</li>
                                    @endif
                                    <li>Proveedor</li>
                                </ul>
                                <!-- valores -->
                                <ul class="grid w-6/12 grid-rows-4 mx-auto">
                                    <li>{{ $piezaPozo->fecha_instalacion->format(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME')) }}</li>
                                    <li>{{ $piezaPozo->marca }}</li>
                                    <li>{{ $piezaPozo->modelo }}</li>
                                    <li>{{ $piezaPozo->serial }}</li>
                                    @if($piezaPozo->tipo_pieza == $piezaPozo::BOMBA)
                                        <li>{{ $piezaPozo->caudal }}</li>
                                    @else
                                        <li>{{ $piezaPozo->potencia }}</li>
                                    @endif
                                    <li>{{ $piezaPozo->proveedor }}</li>
                                </ul>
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

            @if (count($this->historialPiezasPozo))
                <div class="my-4">
                    {{ $this->historialPiezasPozo->links('vendor.livewire.tailwind') }}
                </div>
            @endif
            
        </div>
    </section>

</div>