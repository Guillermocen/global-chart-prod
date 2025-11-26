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

    <!-- table -->
    <section class="flex flex-col w-full p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px]">
        
        <div class="mt-3 ">
            <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de servicios</h2>
            
            @if (count($this->serviciosPozo))
                <div class="my-4">
                    {{ $this->serviciosPozo->links('vendor.livewire.tailwind') }}
                </div>
            @endif

            <table class="w-full overflow-hidden border rounded-md ">
                <thead>
                    <tr class="flex w-full font-bold text-black bg-gray-200 ">
                        <x-table.th wire:click="sortBy('nombrePozo')" sortable direction="{{ $sortDirection }}" 
                            class="w-4/12 px-1 text-left md:px-3 lg:py-1"
                        >
                            Tipo de servicio
                        </x-table.th>
                        <x-table.th class="flex w-2/12 px-1 md:px-3 lg:py-1">Estatus</x-table.th>
                        <x-table.th class="flex w-3/12 px-1 md:px-3 lg:py-1">Fecha de Inicio</x-table.th>
                        <x-table.th class="flex w-3/12 px-1 md:px-3 lg:py-1">Fecha de finalización</x-table.th>
                    </tr>
                </thead>
                
                <tbody class="text-sm lg:text-base">
                    @forelse ($this->serviciosPozo as $registroServicio)
                        <tr x-data="{ expanded: false }" class="flex w-full py-1 text-sm border text-font-color">
                            <!-- nombre -->
                            <td class="w-4/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                                {{ $registroServicio->servicio->nombre }}
                            </td>

                            <td class="flex items-center w-2/12 px-1 md:px-3 lg:py-1">
                                @if($registroServicio->fecha_fin)
                                    Finalizado
                                @else
                                    En curso
                                @endif
                            </td>
                            <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                                {{ $registroServicio->fecha_inicio->format('d/m/Y H:i') }}
                            </td>

                            <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                                @if($registroServicio->fecha_fin)
                                    {{ $registroServicio->fecha_fin->format('d/m/Y H:i') }}
                                @endif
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

            @if (count($this->serviciosPozo))
                <div class="my-4">
                    {{ $this->serviciosPozo->links('vendor.livewire.tailwind') }}
                </div>
            @endif
            
        </div>
    </section>

</div>