<div x-data="{showActiveSection: $wire.entangle('showActiveSection')}" class="flex flex-col w-full p-2 bg-color-complementary lg:p-4">
    <div class="w-full mb-10">
        <x-button.back x-on:click="window.location.href ='{{ route('potencial-por-macollas') }}'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>

   @include('livewire.consultas.detalle-macolla.view-detalle-pozo', [
        'showActiveSectionName' => 'showActiveSection', 
        'sectionValue' => 'showDetallePozo'
    ]) 

    @include('livewire.consultas.detalle-macolla.view-servicios-pozo', [
        'showActiveSectionName' => 'showActiveSection', 
        'sectionValue' => 'showServiciosPozo'
    ]) 

    @include('livewire.consultas.detalle-macolla.view-piezas-pozo', [
        'showActiveSectionName' => 'showActiveSection', 
        'sectionValue' => 'showPiezasPozo'
    ]) 
    
    <div x-show="showActiveSection == 'main'" x-cloak class="w-full">
        <h2 class="text-20px w-full mb-5 uppercase text-font-color shadow-md bg-color-primary lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-kanit p-4 rounded-lg">
            Macolla {{ $macolla->nombre }}
        </h2>

        <!-- valores total potencial-->
        <section class="grid w-full grid-cols-2 gap-4 lg:grid-cols-4">
            <!-- fecha -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Fecha de registro</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">
                    {{  $dates['latest'] }}
                </p>
            </div>

            <!-- brent -->
            {{-- <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Precio Brent</p>
                    <p class="w-full !leading-none text-font-color text-xs italic ">(Ref. Google Finance)</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">{{ $brentPrice }}</p>
            </div> --}}

            <!-- potencial diario -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Potencial diario</p>
                    <p class="w-full !leading-none text-font-color text-xs italic ">(MBND)</p>
                </div>
                
                <p class="w-full text-lg md:text-xl text-font-color">
                    {{ Number::format(
                        $totalPotencial->diario / 1000, 
                        locale: 'es'
                    ) }}
                </p>
            </div>

            <!-- potencial acumulado -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Potencial acumulado</p>
                    <p class="w-full !leading-none text-font-color text-xs italic ">(MMBND)</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">
                    {{ Number::format(
                        $totalPotencial->acumulado / 1000000, 
                        locale: 'es'
                    ) }}
                </p>
            </div>

            <!-- potencial promedio -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Potencial promedio</p>
                    <p class="w-full !leading-none text-font-color text-xs italic ">(MBND)</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">
                    {{ Number::format(
                        ($totalPotencial->acumulado / $totalPozosByStatus->total_poz_rehabilitados) / 1000, 
                        locale: 'es'
                    ) }}
                </p>
            </div>

        </section>

        <!-- ubicacion div dis y cant estatus pozos -->
        <section class="grid w-full grid-cols-2 gap-4 my-2 lg:grid-cols-4">
            <!-- div dis -->
            <div class="flex justify-between gap-1 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <!-- total divisiones -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center xs:text-xs lg:text-sm">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic">División</p>
                    </div>

                    <p class="w-full text-font-color">
                        {{ $ubicacionMac->division }}
                    </p>
                </div>
                
                <!-- total distritos -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center xs:text-xs lg:text-sm ">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic ">Distrito</p>
                    </div>

                    <p class="w-full text-font-color">
                        {{ $ubicacionMac->distrito }}
                    </p>
                </div>
            </div>

            <div class="flex justify-between p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
                <!-- pozos activos -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Pozos Activos</p>
                    </div>

                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $totalPozosByStatus->total_poz_activos }}
                    </p>
                </div>
                
                <!-- pozos inactivos -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Pozos inactivos</p>
                    </div>

                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $totalPozosByStatus->total_poz_inactivos }}
                    </p>
                </div>
            </div>
        </section>
            

        <section class="grid w-full grid-cols-2 gap-3 p-2 mt-8 rounded-lg lg:p-4 bg-color-primary sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 xxl:grid-cols-6">   
            @forelse ($this->pozos as $pozo)
                <article wire:click="viewDetallePozo({{ $pozo->id }})"
                    class="flex flex-col overflow-hidden border rounded-lg cursor-pointer hover:bg-color-primaryHover"
                >                    
                    <p class="px-4 py-2 text-xl font-semibold text-font-color">{{ $pozo->nombre }}</p>
                    <hr>
                    
                    <div class="flex w-full gap-2 px-4 py-2">
                        <p class="text-sm italic text-font-color">
                            @if (is_null($registroPozos->firstWhere('pozo_id', $pozo->id)))
                                <span class="inline-block w-4 h-4 bg-gray-700 border rounded-full"></span>
                                &nbsp; &nbsp; Sin registro
                            @elseif($registroPozos->firstWhere('pozo_id', $pozo->id)->is_active)
                                <span class="inline-block w-4 h-4 bg-green-700 border rounded-full"></span>
                                &nbsp; &nbsp; Activo
                            @else
                                <span class="inline-block w-4 h-4 bg-red-700 border rounded-full"></span>
                                &nbsp; &nbsp; Inactivo
                            @endif
                        </p>  
                    </div>
                    
                </article>
            @empty
                <p class="w-full col-span-10 text-lg text-center text-font-color">
                    No hay registros para mostrar
                </p>
            @endforelse
        </section>

        <!-- table -->
        {{-- <section class="flex flex-col w-full p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px]">
            
            <div class="mt-3 ">
                <h2 class="w-full my-1 text-xl text-center text-font-color">Lista de pozos</h2>
                @if (count($this->pozos))
                    <div class="my-4">
                        {{ $this->pozos->links('vendor.livewire.tailwind') }}
                    </div>
                @endif

                <table class="w-full overflow-hidden border rounded-md ">
                    <thead>
                        <tr class="flex w-full font-bold text-black bg-gray-200 ">
                            <x-table.th wire:click="sortBy('nombrePozo')" sortable direction="{{ $sortDirection }}" 
                                class="w-4/12 px-1 text-left md:px-3 lg:py-1"
                            >
                                Nombre
                            </x-table.th>
                            <x-table.th class="flex w-4/12 px-1 md:px-3 lg:py-1">Estatus</x-table.th>
                            <!-- <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">piezas</x-table.th> -->
                            <!-- <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">servicios</x-table.th> -->
                        </tr>
                    </thead>
                    
                    <tbody class="text-sm lg:text-base">
                        @forelse ($this->pozos as $pozo)
                            <tr x-data="{ expanded: false }" wire:click="viewDetallePozo({{ $pozo->id }})" class="flex w-full py-1 border cursor-pointer hover:bg-color-primaryHover text-font-color">
                                <!-- nombre -->
                                <td class="flex items-center w-4/12 px-1 py-1 md:px-3">
                                    <p>{{ $pozo->nombre }}</p>
                                </td>

                                <!-- tiene registro -->
                                <td class="flex items-center w-4/12 px-1 md:px-3 lg:py-1">
                                    @if (is_null($registroPozos->firstWhere('pozo_id', $pozo->id)))
                                        <span class="w-4 h-4 bg-gray-700 border rounded-full"></span>
                                        &nbsp; &nbsp; Sin registro
                                    @elseif($registroPozos->firstWhere('pozo_id', $pozo->id)->is_active)
                                        <span class="w-4 h-4 bg-green-700 border rounded-full"></span>
                                        &nbsp; &nbsp; Activo
                                    @else
                                        <span class="w-4 h-4 bg-red-700 border rounded-full"></span>
                                        &nbsp; &nbsp; Inactivo
                                    @endif
                                </td>

                                <!-- ver piezas -->
                                <!-- <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                    <x-button.only-icon wire:click="viewPiezasPozo({{ $pozo->id }})" title="Editar" class="px-4">
                                        <i class="fas fa-project-diagram" title="Piezas"></i>
                                    </x-button.only-icon>
                                </td> -->

                                <!-- ver servicios -->
                                <!-- <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                    <x-button.only-icon wire:click="viewServiciosPozo({{ $pozo->id }})" title="Editar" class="px-4">
                                        <i class="far fa-clipboard-list" title="Servicios"></i>
                                    </x-button.only-icon>
                                </td> -->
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

                @if (count($this->pozos))
                    <div class="my-4">
                        {{ $this->pozos->links('vendor.livewire.tailwind') }}
                    </div>
                @endif
                
            </div>
        </section> --}}
    </div>    
</section>
