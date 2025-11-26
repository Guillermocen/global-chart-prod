<div>
    <section class="flex flex-col items-center p-2 py-3 mx-auto galg:px-2 xl:px-3 lg:p-4">
        <h2 class="text-20px w-full mb-5 uppercase text-font-color bg-color-primary lg:text-[28px] xl:text-[34px] xxl:text-[44px] text-center font-kanit p-4 rounded-lg">
            Lista de distritos
        </h2>   

        <section class="grid w-full grid-cols-1 gap-4 my-2 overflow-hidden lg:grid-cols-3 xl:gap-4">
            <!-- t potencial -->
            <div class="flex flex-col gap-2 p-1 rounded-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none underline text-center text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">
                        Total potencial 
                        <br class="block xl:hidden">
                        acumulado
                    </p>
                </div>

                @foreach ($divisiones as $division)
                    <div class="flex flex-col gap-2 p-3 font-bold leading-none">
                        <p class="font-bold leading-none text-center text-font-color">
                            DIV. {{ $division->nombre }}
                        </p>
                        <p class="text-sm text-center text-font-color">   
                            {{ 
                                Number::format(
                                    $latestTotalesPotencialByDivision[$division->id], 
                                    precision: 4, 
                                    locale: 'es'
                                ) 
                            }}

                            MMBND / 

                            {{ $numPozosByDivision[$division->id] }}

                            POZOS
                        </p>
                    </div>
                @endforeach
            </div>

            <!-- t taladros -->
            <div class="flex flex-col gap-2 p-1 rounded-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none underline text-center text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">
                        {{ $taladros->count() }} Taladros (cabilleros) 
                    </p>
                </div>

                @foreach ($locationTaladrosByDistrito as $locationTBD)
                    <div class="flex flex-col gap-2 p-3 font-bold leading-none">
                        <p class="font-bold leading-none text-center text-font-color">
                            {{ $locationTBD->count_taladros }} &nbsp; DTTO. {{ $locationTBD->dis_nombre }} 
                        </p>
                    </div>
                @endforeach
            </div>

            <!-- t potencial diferido -->
            <div class="flex flex-col gap-2 p-1 rounded-md lg:p-2 bg-color-primary">
                <div class="flex flex-col w-full">
                    <p class="w-full !leading-none underline text-center text-font-color font-bold italic xs:text-xs lg:text-sm xl:text-base">
                        Total potencial diferido 
                    </p>
                </div>
                @foreach ($divisiones as $division)
                    <div class="flex flex-col gap-2 p-3 font-bold leading-none">
                        <p class="font-bold leading-none text-center text-font-color">
                            DIV. {{ $division->nombre }}
                        </p>
                        <p class="text-sm text-center text-font-color">   
                            {{ 
                                Number::format(
                                    $latestTotalesPotencialDiferidoByDivision[$division->id], 
                                    precision: 4, 
                                    locale: 'es'
                                ) 
                            }}
                            MBND
                        </p>
                    </div>
                @endforeach
            </div>      
        </section>

        <section class="flex flex-col w-full gap-2 px-4 py-4 my-2 rounded-lg lg:flex-row lg:gap-4 bg-color-primary">
                
            <!-- selector fecha -->
            <div class="w-full lg:w-4/12 xl:w-3/12 ">
                <!-- fecha consulta-->
                <x-custom.flatpicker wire:model.live="dates.latest" label="Fecha de consulta"
                    dateFormat="{{ env('GLOBAL_FLATPICKER_FORMAT_DATE') }}" 
                    defaultDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}"
                    minDate="{{ env('GLOBAL_FLATPICKER_MINDATE') }}"
                    maxDate="{{ now()->format(env('GLOBAL_FLATPICKER_FORMAT_DATE')) }}" 
                />
                
                <!-- loader -->
                <x-custom.dateLoader wire:loading wire:target="dates.latest" />
            </div>
        </section>
        
        
        <!-- card distritos -->
        <section class="flex flex-col w-full gap-2 pb-5 my-2 overflow-hidden bg-color-primary rounded-xl lg:gap-4">
            @foreach ($divisiones as $division)
                <h2 class="w-full py-2 mb-4 text-center text-white uppercase bg-blue-global lg:text-xl font-kanit">
                    división {{ $division->nombre }}
                </h2>
                
                <section class="grid w-full grid-cols-1 p-2 xl:px-3 lg:px-4 md:gap-5 sm:grid-cols-2 md:grid-cols-2 xl:grid-cols-3 xxl:grid-cols-4">
                    @foreach ($distritos->where('division_id', $division->id) as $distrito)
                        <div class="flex flex-col overflow-hidden border rounded-lg bg-color-primary">
                            <h4 class="py-2 text-center text-white uppercase border font-kanit bg-blue-global">
                                distrito {{ $distrito->nombre }}
                            </h4>
                            
                            <div class="flex flex-col border">
                                <div class="flex text-sm italic font-semibold text-center border bg-[#A5DD9B] lg:text-base">
                                    <p class="w-1/2 py-2 text-black border">Pot. diario</p>
                                    <p class="w-1/2 py-2 text-black border">Pot. acumulado</p>
                                </div>
                                <div class="flex text-xl text-center border text-font-color">
                                    <p class="w-1/2 py-2 border">
                                        {{-- {{ Number::format($latestTotalesPotencialByDistrito->firstWhere('distrito_id', $distrito->id)->sum_pot_diario, locale: 'es') }}  --}}
                                        {{ Number::format($latestTotalesPotencialByDistrito[$distrito->id]->sum_pot_diario, locale: 'es') }} 
                                    </p>
                                    <p class="w-1/2 py-2 border">
                                        {{ Number::format($latestTotalesPotencialByDistrito[$distrito->id]->sum_pot_acumulado, locale: 'es') }} 
                                        {{-- {{ Number::format($latestTotalesPotencialByDistrito->firstWhere('distrito_id', $distrito->id)->sum_pot_acumulado, locale: 'es') }}  --}}
                                    </p>
                                </div>
                            </div>

                            <!-- cant mac poz -->
                            <div class="flex flex-col border">
                                <div class="flex text-sm italic font-semibold text-center border bg-[#F6F193] lg:text-base">
                                    <p class="w-1/2 py-2 text-black border">Nro. macollas</p>
                                    <p class="w-1/2 py-2 text-black border">Nro. pozos</p>
                                </div>
                                <div class="flex text-xl text-center border text-font-color">
                                    <p class="w-1/2 py-2 border">
                                        {{ $numMacollasByDistrito[$distrito->id] }}
                                    </p>
                                    <p class="w-1/2 py-2 border">
                                        {{ $numPozosByDistrito[$distrito->id] }}
                                    </p>
                                </div>
                            </div>
        
                        </div>
                    @endforeach
                </section>

            @endforeach
            
        </section>

    </section>
</div>


