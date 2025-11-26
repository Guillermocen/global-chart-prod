<div x-cloak x-show="{{ $showActiveSectionName }} == '{{ $sectionValue }}'" class="w-full p-5 bg-color-complementary">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $showActiveSectionName }} = 'main'"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>

    <h2 class="text-[20px] w-full mb-5 uppercase text-font-color  lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-bold p-4 bg-color-primary rounded-md shadow-md">
        Pozo {{ $activePozo->nombre }}
    </h2>

    <section class="grid w-full grid-cols-1 gap-4 my-4 lg:grid-cols-4">
        <!-- fecha -->
        <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
            <div class="flex flex-col w-full">
                <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Fecha de registro</p>
            </div>

            <p class="w-full text-lg md:text-xl text-font-color">
                {{  $dates['latest'] }}
            </p>
        </div>

        <!-- potencial diario -->
        <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
            <div class="flex flex-col w-full">
                <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Potencial diario</p>
            </div>
            <p class="w-full text-lg md:text-xl text-font-color">
                @if(is_null($registroPozos->firstWhere('pozo_id', $activePozo->id)))
                    0
                @else
                    {{ Number::format(
                        $registroPozos->firstWhere('pozo_id', $activePozo->id)->potencial_diario, 
                        locale: 'es'
                    ) }}
                @endif
            </p>
        </div>

        <!-- potencial acumulado -->
        <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md shadow-md lg:p-2 bg-color-primary">
            <div class="flex flex-col w-full">
                <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Potencial acumulado</p>
                <p class="w-full !leading-none text-font-color text-xs italic ">(MBND)</p>
            </div>
            <p class="w-full text-lg md:text-xl text-font-color">
                @if(is_null($registroPozos->firstWhere('pozo_id', $activePozo->id)))
                    0
                @else
                    {{ Number::format(
                        $registroPozos->firstWhere('pozo_id', $activePozo->id)->potencial_acumulado / 1000, 
                        locale: 'es'
                    ) }}
                @endif
            </p>
        </div>
    </section>

    <section class="w-full p-2 my-8 rounded-md shadow-md bg-color-primary lg:p-4">
        <!-- botones -->
        <div class="flex gap-4 my-4">
            <x-button.only-icon wire:click="viewPiezasPozo({{ $activePozo->id }})" title="Editar" class="px-4">
                <i class="fas fa-project-diagram" title="Piezas"></i>
                &nbsp; Ver Piezas
            </x-button.only-icon>
        
            <x-button.only-icon wire:click="viewServiciosPozo({{ $activePozo->id }})" title="Editar" class="px-4">
                <i class="far fa-clipboard-list" title="Servicios"></i>
                &nbsp; Ver Servicios
            </x-button.only-icon>
        </div>
    
        <!-- piezas activas -->
        @if($activePozo->id)
            <section class="my-4 space-y-2">
                <p>Estatus:</p>
                <p>
                    @if ($registroPozos->isEmpty() || is_null($registroPozos->firstWhere('pozo_id', $activePozo->id)))
                        <span class="inline-block w-4 h-4 bg-gray-700 border rounded-full"></span>
                        &nbsp; &nbsp; Sin registro
                    @elseif($registroPozos->firstWhere('pozo_id', $activePozo->id)->is_active)
                        <span class="inline-block w-4 h-4 bg-green-700 border rounded-full"></span>
                        &nbsp; &nbsp; Activo
                    @else
                        <span class="inline-block w-4 h-4 bg-red-700 border rounded-full"></span>
                        &nbsp; &nbsp; Inactivo
                    @endif
                </p>
                
                <p>Obeservación:</p>
                <p>
                    @if(!is_null($registroPozos->firstWhere('pozo_id', $activePozo->id)))
                        {{ $registroPozos->firstWhere('pozo_id', $activePozo->id)->observacion }}
                    @endif
                </p>
            </section>
        @endif
    </section>

</div>