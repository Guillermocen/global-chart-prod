<div>
    <h2 class="w-full px-4 py-1 mb-2 text-2xl font-semibold leading-tight text-font-color bg-color-primary">
        Registro diario de taladros
    </h2>

    <div x-data="{showCreateEditSection: @entangle('showCreateEditSection')}" class="w-full p-0 lg:p-8">
    
        <div class="p-4 overflow-hidden lg:min-h-[700px] ">   
            @include('livewire.registro-taladros.create-edit-registro-taladro', ['actionSectionName' => 'showCreateEditSection'])  

            <div x-show="!showCreateEditSection" x-cloak class="flex flex-col w-full">
                
                <section class="flex w-full px-4 py-3 my-3 rounded-lg bg-color-primary">
                    <div  class="w-full lg:w-4/12 xl:w-3/12">
                        <!-- fecha creacion-->
                        <x-custom.flatpicker wire:model.live="dates.latest" label="Fecha de creación"
                            dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                            defaultDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}"
                            minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                            maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                        />
                    </div>
                    
                    <!-- loader -->
                    <x-custom.dateLoader wire:target="dates.latest" />
                </section>
                {{-- <!-- selector fecha -->
                <section x-data
                    x-init=" // value : $wire.entangle('dates.latest')
                        flatpickr($refs.flatpick, {
                            locale: 'es',
                            disableMobile: true,
                            dateFormat: 'd/m/Y',
                            defaultDate:'{{ $dates['latest'] }}',
                            minDate: '{{ $dates['oldest'] }}',
                            maxDate: '{{ now()->format('d/m/Y') }}'
                        });
                    " 
                    class="flex px-4 py-2 rounded-lg lg:px-8 lg:py-4 bg-color-primary"
                >  
                    <div  class="flex flex-col w-full lg:w-4/12 xl:w-3/12">
                        <x-custom.input wire:model.live="dates.latest" x-ref="flatpick"  placeholder="Seleccione fecha" class="w-full" label="Fecha de registro" withError />       
                    </div>
                    
                    <!-- loader -->
                    <x-custom.dateLoader wire:target="dates.latest" />
                </section> --}}

                <section class="grid w-full grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 xxl:grid-cols-6 lg:mt-4">   
                    @forelse ($taladros as $taladro)
                        <article wire:click="createEdit({{ $taladro->id }})"
                            class="flex flex-col overflow-hidden border rounded-lg cursor-pointer bg-color-card"
                        >                    
                            <p class="px-2 py-2 text-xl font-semibold text-font-color">{{ $taladro->nombre }}</p>
                            <hr>
                            
                            <div class="flex justify-between w-full gap-3 px-2 py-2">
                                <p class="text-sm italic text-font-color">
                                    Estatus: 
                                    @if($registeredTaladros->contains($taladro->id))
                                        Registrado
                                    @else
                                        No registrado
                                    @endif
                                </p>
                                <div>
                                    @if($registeredTaladros->contains($taladro->id))
                                        <span class="inline-block w-4 h-4 bg-green-600 rounded-full"></span>
                                    @else
                                        <span class="inline-block w-4 h-4 bg-red-600 rounded-full"></span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="w-full text-lg text-center text-font-color">
                            No hay registros para mostrar
                        </p>
                    @endforelse
                </section>
            </div>

        </div>
    </div>
</div>

