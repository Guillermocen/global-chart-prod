<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Usuarios
    </h2>

    <div class="w-full p-0 lg:p-8">
        <div x-data="{showCreateSection: @entangle('showCreateSection')}" 
            class="p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px] ">   
        
            @include('livewire.users.create-edit-user', ['actionSectionName' => 'showCreateSection']) 

            <div  x-show="!showCreateSection" x-cloak>
                <h2 class="w-full my-8 text-4xl text-center lg:my-4 text-font-color">Lista de usuarios</h2>

                <div class="flex flex-col-reverse w-full gap-4 lg:flex-row lg:justify-between">
                    <div class="w-full lg:w-5/12 xl:w-4/12 xxl:w-3/12">
                        <x-custom.input wire:model.live="searchString" type="text"  class="w-full" placeholder="Buscar..."/>
                    </div>

                    <div class="flex justify-end w-full lg:w-4/12">
                        <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                    </div>
                </div>
             
                <div class="mt-5 ">
                    <table class="w-full overflow-hidden border rounded-md">
                        <thead >
                            <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                <th class="w-5/12 px-1 text-left lg:w-7/12 md:px-3 lg:py-1">Usuario</th>
                                <th class="w-5/12 px-1 text-left lg:flex lg:w-3/12 md:px-3 lg:py-1">Rol</th>
                                <th class="w-2/12 px-1 lg:w-2/12 md:px-3 lg:py-1">Detalle</th>
                            </tr>
                        </thead>
                        
                        <tbody class="text-sm lg:text-base">
                            @forelse ($users as $user)
                                <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                                    <!-- nombre -->
                                    <td class="flex flex-col w-5/12 px-1 lg:w-7/12 md:px-3 lg:py-1 lg:justify-center">
                                        <p class="w-full">
                                            {{ $user->usuario }}   
                                            {{-- <strong class="font-semibold lg:hidden">({{ $user->usuario }})</strong> --}}
                                        </p>
                                        {{-- <p class="w-full text-md lg:hidden">
                                            <strong class="font-semibold">Rol: </strong>
                                            {{ $user->getRoleNames()->first() }}
                                        </p> --}}
                                        
                                    </td>

                                    <!-- rol -->
                                    <td class="w-5/12 px-1 lg:flex lg:w-3/12 md:px-3 lg:py-1 lg:items-center">
                                        {{ $user->getRoleNames()->first() }}
                                    </td>
                                    
                                    <!-- edit -->
                                    <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                                        <x-button.only-icon wire:click="createEdit({{ $user->id }})" title="Editar">
                                            <i class="far fa-money-check-edit" title="Editar"></i>
                                        </x-button.only-icon>
                                    </td>
                                    
                                    <!-- boton collapse -->
                                    {{-- <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1 lg:hidden">
                                        <div @click="expanded = ! expanded">
                                            <i x-show="!expanded" class="text-3xl text-blue-global fas fa-arrow-circle-down"></i>
                                            <i x-show="expanded" class="text-3xl text-blue-global fas fa-arrow-circle-up"></i>
                                        </div>    
                                    </td> --}}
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
