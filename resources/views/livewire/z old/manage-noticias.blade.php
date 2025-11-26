@php
    $limit = 8;
@endphp
<div class="py-12">
    <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 lg:min-h-[700px]">
        <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" class="p-4 overflow-hidden bg-white shadow-sm sm:rounded-lg">
            
            @includeWhen(($posts->total() < $limit), 'nuevo', ['actionSectionName' => 'showCreateEditSection'])

            <div  x-show="!showCreateEditSection" x-cloak>
                <h2 class="w-full my-4 text-4xl text-center">Lista de noticias</h2>
                <div class="flex justify-between w-full">
                    <div class="w-8/12">
                        {{-- <x-custom.input wire:model.live="searchString" type="text"  class="w-full" placeholder="Buscar..."/> --}}
                    </div>

                    <div class="flex justify-end w-4/12">
                        @if ($posts->total() >= $limit)
                            <div class="flex flex-col items-start">
                                <x-button.primary class="cursor-not-allowed opacity-90" title="Desabilitado">Nuevo</x-button.primary>
                                <p class="hidden text-sm text-red-600 lg:block">Máximo de {{ $limit }} noticias</p>
                            </div>
                        @else
                            <x-button.primary wire:click="createEdit()">Nuevo</x-button.primary>
                        @endif
                    </div>
                </div>
             
                <div class="mt-5 ">
                    <p class="w-full text-sm text-gray-600 text-end">
                        {{ $posts->total() ?? '0' }} noticias de {{ $limit }} disponibles
                    </p>
                    <table class="w-full border rounded-md overflow-hidden">
                        <thead >
                            <tr class="flex w-full font-bold text-black bg-gray-200 ">
                                <th class="hidden w-1/12 px-1 text-left md:px-3 lg:block lg:py-2">#</th>
                                <th class="w-7/12 px-1 text-left md:px-3 lg:py-2">Título</th>
                                <th class="w-3/12 px-1 text-left lg:w-2/12 md:px-3 lg:py-2">Publicado</th>
                                <th class="w-2/12 px-1 text-left md:px-3 lg:py-2">Acción</th>
                            </tr>
                        </thead>
                        
                        <tbody class="text-sm lg:text-base">
                            @forelse ($posts as $post)
                                <tr class="flex w-full text-font-color border">
                                    <td class="hidden px-1 lg:flex lg:items-center md:px-3 lg:py-2 lg:w-1/12">{{ $loop->index + 1 }}</td>
                                    <td class="flex items-center w-7/12 px-1 md:px-3 lg:flex-row lg:py-2">{{ $post->title_es }}</td>
                                    <td class="flex items-center w-3/12 px-1 py-2 lg:w-2/12 md:px-3">{{ $post->created_at->format('d/m/Y') }}</td>
                                    <td class="flex w-2/12 px-1 md:px-3 lg:py-2">
                                        <button wire:click="createEdit('{{ $post->slug }}')" title="Editar"
                                            class="flex justify-center px-4 py-2 text-blue-global hover:underline" 
                                        >
                                            <i class="text-2xl fas fa-money-check-edit"></i>
                                        </button>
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

                    @if (count($posts))
                        <div class="my-4">
                            {{ $posts->links('vendor.livewire.tailwind') }}
                        </div>
                    @endif
                </div>
                
            </div>
        </div>
    </div>
</div>