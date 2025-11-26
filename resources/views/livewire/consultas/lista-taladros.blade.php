<div x-data="{showDetailSection: $wire.entangle('showDetailSection')}">
    <section class="flex flex-col w-full p-2 bg-color-complementary lg:p-4">
        <h2 class="text-20px w-full mb-5 uppercase text-font-color bg-color-primary lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-kanit p-4 rounded-lg">
            Lista de taladros
        </h2>


        <!-- valores potencial-->
        <section class="grid w-full grid-cols-2 gap-4 my-2 lg:grid-cols-4">
            <!-- fecha -->
            <div class="flex flex-col justify-between gap-4 p-2 font-black text-center rounded-md bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-sm">Último registro</p>
                </div>
                <p class="w-full text-lg md:text-xl xl:text-2xl text-font-color">{{ $dates['latest'] }}</p>
            </div>

            <!-- taladros total -->
            <div class="flex flex-col justify-between gap-4 p-2 font-black text-center rounded-md bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-sm">Taladros</p>
                </div>
                <p class="w-full text-lg md:text-xl xl:text-2xl text-font-color">{{ $totalTaladrosByStatus->total_taladros }}</p>
            </div>

            <!-- taladros activos -->
            <div class="flex flex-col justify-between gap-4 p-2 font-black text-center rounded-md bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-sm">Taladros activos</p>
                </div>
                <p class="w-full text-lg md:text-xl xl:text-2xl text-font-color">{{ $totalTaladrosByStatus->total_taladros_activos }}</p>
            </div>

            <!-- taladros inactivos -->
            <div class="flex flex-col justify-between gap-4 p-2 font-black text-center rounded-md bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-sm">Taladros inactivos</p>
                </div>
                <p class="w-full text-lg md:text-xl xl:text-2xl text-font-color">
                    {{ $totalTaladrosByStatus->total_taladros_inactivos }}
                </p>
            </div>

        </section>

        <section  class="flex flex-col w-full px-4 py-3 my-3 rounded-lg bg-color-primary">
            <div class="w-full lg:w-4/12 xl:w-3/12">
                <!-- fecha consulta-->
                <x-custom.flatpicker wire:model="dates.latest" label="Fecha de consulta"
                    dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                    defaultDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}"
                    minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                    maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                />
            </div>
            <x-custom.dateLoader wire:target="dates.latest" />
        </section>

        <div x-cloak x-show="!showDetailSection" class="flex flex-col w-full px-4 py-2 rounded-lg bg-color-primary"> 

            <!-- taladros -->
            <section x-show="!showDetailSection" 
                class="grid w-full grid-cols-1 gap-3 p-3 my-1 overflow-hidden rounded-lg bg-color-primary lg:grid-cols-2 xxl:grid-cols-3 "
            >
                @forelse ($registroTaladros as $registroTaladro)
                    <article class="flex flex-col w-full px-4 py-2 overflow-hidden border rounded-lg shadow-md text-font-color">
                        <!-- nombre -->
                        <div class="flex w-full gap-3">
                            <p class="font-semibold">Nombre:</p>
                            <p class="w-9/12">{{ $registroTaladro->tal_nombre }}</p>
                        </div>
                        <!-- status -->
                        <div class="flex w-full gap-3">
                            <p class="font-semibold">Estatus:</p>
                            <p class="flex items-center w-10/12">
                                @if($registroTaladro->is_active)
                                    <span class="inline-block w-4 h-4 bg-green-600 border rounded-full"></span>
                                    &nbsp; Activo
                                @else
                                    <span class="inline-block w-4 h-4 bg-red-600 border rounded-full"></span>
                                    &nbsp; Inactivo
                                @endif
                            </p>
                        </div>
                        <!-- ubicacion -->
                        <div class="flex w-full gap-3">
                            <p class="font-semibold">Ubicación:</p>
                            <p class="w-9/12">
                                {{ $registroTaladro->dis_nombre }}
                                , 
                                {{ $registroTaladro->mac_nombre }}
                            </p>
                        </div>
                        <!-- observacion -->
                        <div class="flex flex-col w-full">
                            <p class="font-semibold">Observación:</p>
                            <p class="w-full pl-2 text-sm italic break-all">{{ $registroTaladro->observacion }}</p>
                        </div>
                    </article>
                @empty
                    <p class="w-full col-span-10 text-center text-font-color">No hay registros para mostrar</p>
                @endforelse
            </section>
            
        </div>
        
    </section>
</div>
