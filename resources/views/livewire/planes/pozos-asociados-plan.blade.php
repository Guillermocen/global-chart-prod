<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 rounded-lg shadow-md bg-color-primary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="
            {{ $showActiveSectionName }} = 'main';
            $wire.resetPage();
        "> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <!-- table -->
    <section class="flex flex-col w-full p-4 overflow-hidden bg-color-primary shadow-sm sm:rounded-lg lg:min-h-[700px]">
        @if (count($this->activePlanPozos))
            <div class="my-4">
                {{ $this->activePlanPozos->links('vendor.livewire.tailwind') }}
            </div>
        @endif

        <table class="w-full overflow-hidden border rounded-md">
            <thead>
                <tr class="flex w-full font-bold text-black bg-gray-200 ">
                    <x-table.th wire:click="sortBy('nombre')" sortable direction="{{ $sortDirection }}" 
                        class="w-3/12 px-1 text-left md:px-3 lg:py-1"
                    >
                        Nombre
                    </x-table.th>
                    <x-table.th class="w-3/12 px-1 text-left md:px-3 lg:py-1">Fecha de creacion</x-table.th>
                    <x-table.th class="w-4/12 px-1 text-left md:px-3 lg:py-1">Plan</x-table.th>
                    <x-table.th class="flex justify-center w-2/12 px-1 md:px-3 lg:py-1">Acciones</x-table.th>
                </tr>
            </thead>
            
            <tbody class="text-sm lg:text-base">
                @forelse ($this->activePlanPozos as $pozo)
                    <tr x-data="{ expanded: false }" class="flex w-full py-1 border text-font-color">
                        <!-- nombre -->
                        <td class="w-3/12 px-1 lg:flex md:px-3 lg:py-1 lg:items-center">
                            {{ $pozo->nombre }}
                        </td>
                        <!-- fecha creacion -->
                        <td class="flex items-center w-3/12 px-1 md:px-3 lg:py-1">
                            {{ $pozo->createdAtToFormatedDate() }}
                        </td>
                        <!-- plan -->
                        <td class="flex items-center w-4/12 px-1 md:px-3 lg:py-1">
                            {{ $pozo->plan->nombre }}
                        </td>
                        
                        <!-- edit -->
                        <td class="flex items-center justify-center w-2/12 px-1 md:px-3 lg:py-1">
                            {{-- <x-button.only-icon title="Editar">
                                <i class="far fa-money-check-edit" title="Editar"></i>
                            </x-button.only-icon> --}}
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

        @if (count($this->activePlanPozos))
            <div class="my-4">
                {{ $this->activePlanPozos->links('vendor.livewire.tailwind') }}
            </div>
        @endif
    </section>
</div>