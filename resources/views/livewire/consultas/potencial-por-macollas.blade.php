<div x-data="{showDetailSection: $wire.entangle('showDetailSection')}">
    <div class="flex flex-col w-full p-2 bg-color-complementary lg:p-4">
        <h2 class="text-20px w-full mb-5 uppercase text-font-color bg-color-primary lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-kanit p-4 rounded-lg">
            Lista de macollas
        </h2>

        <!-- valores total potencial-->
        <section class="grid w-full grid-cols-2 gap-4 lg:grid-cols-4">
            <!-- fecha -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Fecha de registro</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">
                    {{  $dates['latest'] }}
                </p>
            </div>

            <!-- brent -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Precio Brent</p>
                    <p class="w-full !leading-none text-font-color text-xs italic ">(Ref. Google Finance)</p>
                </div>

                <p class="w-full text-lg md:text-xl text-font-color">{{ $brentPrice }}</p>
            </div>

            <!-- potencial diaria -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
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

            <!-- potencial acumulada -->
            <div class="flex flex-col justify-between gap-4 p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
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
        </section>

         <!-- valores totales definiciones div dis mac poz -->
        <section class="grid w-full grid-cols-2 gap-4 my-2 lg:grid-cols-4">
            <!-- div dis -->
            <div class="flex justify-between p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
                <!-- total divisiones -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Divisiones</p>
                    </div>
    
                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $countDivDisMacPoz['divisiones'] }}
                    </p>
                </div>
                
                <!-- total distritos -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Distritos</p>
                    </div>
    
                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $countDivDisMacPoz['distritos'] }}
                    </p>
                </div>
            </div>

            <!-- mac poz -->
            <div class="flex justify-between p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
                <!-- total macollas -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Macollas</p>
                    </div>
    
                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $countDivDisMacPoz['macollas'] }}
                    </p>
                </div>
                
                <!-- total pozos -->
                <div class="flex flex-col justify-between w-1/2 gap-4 font-black text-center">
                    <div class="flex flex-col w-full">
                        <p class="w-full !leading-none text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">Pozos</p>
                    </div>
    
                    <p class="w-full text-lg md:text-xl text-font-color">
                        {{ $countDivDisMacPoz['pozos'] }}
                    </p>
                </div>
            </div>

            <div class="flex justify-between p-1 font-black text-center rounded-md lg:p-2 bg-color-primary">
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

        <!-- selectores / data macollas -->
        <div x-cloak x-show="!showDetailSection" class="flex flex-col w-full">
           
            <!-- selectores: division / distrito -->
            <section class="flex flex-col w-full gap-2 px-4 py-4 my-2 rounded-lg lg:flex-row lg:gap-4 bg-color-primary ">
                
                <!-- division -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model.live="selectedDivision" label="División" withError> 
                        <option value="">--- Todos ---</option>
                        @foreach ($divisiones as $division)
                            <option value="{{ $division->id }}">{{ $division->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <!-- distrito -->
                <div class="w-full lg:w-4/12 xl:w-3/12">
                    <x-custom.select wire:model.live="selectedDistrito" wire:key="{{ $selectedDivision }}" label="Distrito" withError> 
                        <option value="">--- Todos ---</option>
                        @foreach ($distritos->where('division_id', $selectedDivision) as $distrito)
                            <option value="{{ $distrito->id }}">{{ $distrito->nombre }}</option>
                        @endforeach
                    </x-custom.select>
                </div>

                <!-- selector fecha -->
                <div class="w-full lg:w-4/12 xl:w-3/12 ">
                    <!-- fecha consulta-->
                    <x-custom.flatpicker wire:model="dates.latest" label="Fecha de consulta"
                        dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                        defaultDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}"
                        minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                        maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                    />
                    
                    <!-- loader -->
                    <x-custom.dateLoader wire:loading wire:target="dates.latest, selectedDivision, selectedDistrito" />
                </div>

            </section>
            
            <!-- macollas -->
            <section class="relative flex flex-col w-full my-1 overflow-hidden rounded-lg bg-color-primary">
                <div class="flex flex-col w-full space-y-4 overflow-hidden bg-color-primary">
                    @forelse($this->nombreDivisiones as $division)
                        @foreach ($this->nombreDistritos->where('division_id', $division->id) as $distrito)
                            <p class="w-full p-2 text-xl font-semibold text-center text-white bg-blue-global">
                                Div. {{ $division->nombre }} - Dtto. {{ $distrito->nombre }}
                            </p>
            
                            <div class="grid w-full grid-cols-1 gap-2 p-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 xxl:grid-cols-7 border-color-complementary">
                                @foreach ($this->macollas->where('distrito_id', $distrito->id) as $macolla)
                                    <section wire:click="showDetailMacolla({{ $macolla->id }})"
                                        class="flex flex-col overflow-hidden border rounded-lg cursor-pointer "
                                    >
                                            <!-- nombre mac -->
                                        <p class="w-full text-sm font-semibold text-center text-white bg-blue-global">
                                            {{ $macolla->nombre }}
                                        </p>
                                        <hr>
                                        
                                            <!-- datos mac -->
                                        <div class="flex flex-col w-full">
                                            @forelse ($latestTotalPot_ByMac->where('macolla_id', $macolla->id) as $latestTPByMac)
                                                <div class="flex flex-col w-full">
                                                    <!-- potencial title -->
                                                    <div class="flex w-full bg-[#A5DD9B] text-black italic text-xs text-center font-semibold">
                                                        <p class="w-1/2 p-1 border">
                                                            Potencial D <br class="hidden lg:block">
                                                            <span class="text-[10px]">(MBND)</span>
                                                        </p> 
                                                        <p class="w-1/2 p-1 border">
                                                            Potencial A <br class="hidden lg:block">
                                                            <span class="text-[10px]">(MMBND)</span>
                                                        </p>
                                                    </div>
                                                    <!-- potencial values -->
                                                    <div class="flex w-full text-xs">
                                                        <div class="flex items-center justify-between w-1/2 p-1 font-semibold text-center border text-font-color">
                                                            <p>{{ Number::format($latestTPByMac->total_pot_diario / 1000, locale: 'es') }}</p>
                                                            <span>
                                                                @if($latestTPByMac->total_pot_diario > $formerTotalPot_ByMac->firstWhere('macolla_id', $macolla->id)->total_pot_diario)
                                                                    <i class="inline-block text-[16px] text-green-700 fas fa-arrow-alt-up"></i>
                                                                @elseif ($latestTPByMac->total_pot_diario < $formerTotalPot_ByMac->firstWhere('macolla_id', $macolla->id)->total_pot_diario)
                                                                    <i class="inline-block text-[16px] text-red-700 fas fa-arrow-alt-down"></i>
                                                                @else
                                                                    <i class="text-[12px] inline-block text-gray-500 fas fa-rectangle-wide"></i>
                                                                @endif
                                                            </span>
                                                        </div>

                                                        <div class="flex items-center justify-between w-1/2 p-1 font-semibold text-center border text-font-color">
                                                            <p>{{ Number::format($latestTPByMac->total_pot_acumulado / 1000000, locale:'es') }}</p>
                                                            <span>
                                                                @if($latestTPByMac->total_pot_acumulado > $formerTotalPot_ByMac->firstWhere('macolla_id', $macolla->id)->total_pot_acumulado)
                                                                    <i class="inline-block text-[16px] text-green-700 fas fa-arrow-alt-up"></i>
                                                                @else
                                                                    <i class="text-[12px] inline-block text-gray-500 fas fa-rectangle-wide"></i>
                                                                @endif
                                                            </span>
                                                        </div>
                                                        
                                                    </div>
                                                </div>

                                                <div class="flex flex-col w-full">
                                                    <!-- pozos title -->
                                                    <div class="flex w-full bg-[#F6F193] text-xs italic text-center text-black font-semibold">
                                                        <p class="w-1/3 p-1 border">Pozos R</p> 
                                                        <p class="w-1/3 p-1 border">Pozos A</p> 
                                                        <p class="w-1/3 p-1 border">Pozos I</p>
                                                    </div>
                                                    <!-- pozos values -->
                                                    <div class="flex w-full text-xs font-semibold text-center text-font-color">
                                                        <p class="w-1/3 p-1 border">
                                                            {{ $totalPozosStatusByMac->firstWhere('macolla_id', $macolla->id)->total_poz_rehabilitados }}
                                                        </p>
                                                        <p class="w-1/3 p-1 border">
                                                            {{ $totalPozosStatusByMac->firstWhere('macolla_id', $macolla->id)->total_poz_activos }}
                                                        </p>
                                                        <p class="w-1/3 p-1 border">
                                                            {{ $totalPozosStatusByMac->firstWhere('macolla_id', $macolla->id)->total_poz_inactivos }}
                                                        </p>
                                                    </div>
                                                </div>  

                                            @empty
                                                <div class="flex flex-col w-full">
                                                    <div class="flex w-full bg-[#A5DD9B] text-black italic text-xs text-center font-semibold">
                                                        <p class="w-1/2 p-1 border">
                                                            Potencial D <br class="hidden lg:block">
                                                            <span class="text-[10px]">(MBND)</span>
                                                        </p> 
                                                        <p class="w-1/2 p-1 border">
                                                            Potencial A <br class="hidden lg:block">
                                                            <span class="text-[10px]">(MMBND)</span>
                                                        </p>
                                                    </div>
            
                                                    <div class="flex w-full text-xs font-semibold text-center text-font-color">
                                                        <p class="flex items-center justify-center w-1/2 p-1 border ">
                                                            0
                                                        </p>

                                                        <p class="flex items-center justify-center w-1/2 p-1 border">
                                                            0
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex flex-col w-full">
                                                    <div class="flex w-full bg-[#F6F193] text-xs italic text-center text-black font-semibold">
                                                        <p class="w-1/3 p-1 border">Pozos R</p> 
                                                        <p class="w-1/3 p-1 border">Pozos A</p> 
                                                        <p class="w-1/3 p-1 border">Pozos I</p>
                                                    </div>
                                                    
                                                    <div class="flex w-full text-xs font-semibold text-center text-font-color">
                                                        <p class="w-1/3 p-1 border ">
                                                            0
                                                        </p>
                                                        <p class="w-1/3 p-1 border">
                                                            0
                                                        </p>
                                                        <p class="w-1/3 p-1 border">
                                                            0
                                                        </p>
                                                    </div>
                                                </div>  
                                            @endforelse
                                        </div>
                                    </section>
                                @endforeach
                            </div>
                            
                        @endforeach
                        
                    @empty
                        <p class="w-full text-lg text-font-color">No hay registros para mostrar</p>      
                    @endforelse
                </div>
            </section>
        </div>

        <!-- seccion detalle pozos inactivos by macolla-->
        <article x-cloak x-show="showDetailSection" class="flex flex-col w-full p-5 overflow-hidden rounded-lg bg-color-primary">
            <div class="w-full mb-10">
                <x-button.back x-on:click="showDetailSection = false"> 
                    <i class="mr-2 fas fa-arrow-left"></i> 
                    Volver
                </x-button.back>
            </div>
            
                <h2 class="w-full my-4 text-2xl text-center uppercase text-font-color font-kanit">
                    Pozos inactivos de la macolla {{ $this->activeMacolla->nombre }}
                </h2>

                <div class="grid w-full grid-cols-1 gap-4 p-4 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 xxl:grid-cols-6 border-color-complementary">
                    @forelse ($listInactivePozosByMacolla as $inactivePozoByMacolla)
                        <section class="flex flex-col w-full overflow-hidden border rounded-lg">
                            <!-- pozo -->
                            <p class="w-full p-1 font-semibold text-center text-white bg-red-700"> 
                                {{ $loop->index + 1 }}. &nbsp;
                                {{ $inactivePozoByMacolla->pozo->nombre }}
                            </p>
                            
                            <p class="p-2 text-sm italic break-all text-font-color lg:p-4">
                                {{ $inactivePozoByMacolla->observacion }}
                            </p>
                        </section>
                    @empty
                        <p class="w-full col-span-10 text-lg text-center text-font-color">No hay registros para mostrar</p>
                    @endforelse
                </div>
        </article>

    </div>
</div>
