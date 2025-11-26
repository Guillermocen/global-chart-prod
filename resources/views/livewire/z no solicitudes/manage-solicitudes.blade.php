<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Solicitudes
    </h2>

    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 lg:p-8">
        <div x-data="{showCreateSection: @entangle('showCreateSection')}" class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] ">   
            @include('livewire.solicitudes.nueva-solicitud', ['actionSectionName' => 'showCreateSection']) 

            <div  x-show="!showCreateSection" x-cloak>
                <h2 class="w-full my-4 text-4xl text-center">Lista de solicitudes</h2>
                <div class="flex justify-between w-full">
                    <div class="w-8/12">
                        {{-- <x-custom.input wire:model.live="searchString" type="text"  class="w-full" placeholder="Buscar..."/> --}}
                    </div>

                    <div class="flex justify-end w-4/12">
                        <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                    </div>
                </div>
             
                <div class="mt-5 ">
                    <p class="w-full text-sm text-gray-600 text-end"> </p>
                    <table class="w-full border rounded-md overflow-hidden">
                        <thead >
                            <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                <th class="w-1/12 px-1 md:px-3 lg:block lg:py-2">#</th>
                                <th class="w-9/12 px-1 lg:w-5/12 md:px-3 lg:py-2">Tipo</th>
                                <th class="hidden w-2/12 px-1 lg:flex lg:w-2/12 md:px-3 lg:py-2">Prioridad</th>
                                <th class="hidden px-1 lg:w-2/12 lg:flex md:px-3 lg:py-2">Fecha</th>
                                <th class="hidden px-1 lg:w-2/12 lg:flex md:px-3 lg:py-2">Estatus</th>
                               
                                <th class="w-2/12 px-1 text-left md:px-3 lg:py-2 lg:hidden">Detalle</th>
                            </tr>
                        </thead>
                        
                        <tbody class="text-sm lg:text-base">
                            @forelse ($solicitudes as $solicitud)
                                <tr x-data="{ expanded: false }" class="flex w-full py-2 text-font-color border">
                                    <td class="w-1/12 px-1 md:px-3 lg:block lg:py-2">{{ $loop->index + 1 }}</td>

                                    <td class="flex flex-col w-9/12 px-1 lg:w-5/12 md:px-3 lg:flex-row lg:py-2">
                                        <p class="w-full">{{ $solicitud->tipo->name }}</p>
                                        
                                        <div x-show="expanded" x-collapse class="flex flex-col items-start w-full gap-1 mt-2 ">
                                            <p class="w-6/12 text-md">
                                                <strong class="font-bold">Prioridad: </strong>
                                                {{ $solicitud->prioridad->name }}
                                            </p>
                                            <p class="w-6/12 text-md">
                                                <strong class="font-bold">Fecha:</strong>
                                                {{ $solicitud->created_at->format('d/m/Y') }}
                                            </p>
                                            <p class="w-6/12 text-md">
                                                <strong class="font-bold">Estatus</strong>
                                                {{ $solicitud->estatuses->last()->name }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="hidden px-1 lg:flex lg:w-2/12 md:px-3 lg:py-2">
                                        {{ $solicitud->prioridad->name }}
                                    </td>
                                    <td class="hidden px-1 lg:w-2/12 lg:flex md:px-3 lg:py-2">
                                        {{ $solicitud->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="hidden px-1 lg:w-2/12 lg:flex md:px-3 lg:py-2">
                                        {{ $solicitud->estatuses->last()->name }}
                                    </td>
                                    
                                    <!-- boton collapse -->
                                    <td class="flex justify-center w-2/12 px-1 text-left md:px-3 lg:py-2 lg:hidden">
                                        <div @click="expanded = ! expanded">
                                            {{-- <i class="mr-2 fas fa-arrow-left" ></i>  --}}
                                            <i x-show="!expanded" class="fa-lg text-blue-global fas fa-arrow-circle-down"></i>
                                            <i x-show="expanded" class="fa-lg text-blue-global fas fa-arrow-circle-up"></i>
                                        </div>    
                                    </td>
                                </tr>
                            @empty
                                <tr class="flex w-full">
                                    <td class="w-full px-1 text-left text-font-color md:px-3 lg:py-2 " colspan="3">
                                        No hay registros para mostrar
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- @if (count($posts))
                        <div class="my-4">
                            {{ $posts->links('vendor.livewire.tailwind') }}
                        </div>
                    @endif --}}
                </div>
                
            </div>

        </div>
    </div>
    
</div>