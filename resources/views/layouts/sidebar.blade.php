<div class="flex flex-col w-full h-full gap-4 py-4 overflow-hidden text-sm text-font-color bg-color-primary lg:py-8 ">
    <div class="flex justify-between w-full px-8 lg:justify-center">
        <x-application-logo class="w-[120px] lg:hidden" />

        <!--  ---------------- burgerBtn --------------------  -->
        <div class="flex items-end justify-end w-1/3 lg:hidden">
            <div class="z-40 flex justify-end w-1/2 mt-3 lg:hidden">
                <button id="burgerBtn" class="flex flex-col gap-3 group" type="button">
                    <span id="burgerBar" class="burgerBar"></span>
                    <span id="burgerText" class="burgerText">MENU</span>
                </button>
            </div>
        </div>
    </div>

    <!-- sidebar links lg -->
    <div id="burger-menu" class="flex-col hidden px-8 justify- lg:flex lg:h-screen lg:px-0">
        <ul class="flex items-center justify-between w-full">
            <li class="lg:px-4 lg:hidden">
                <x-topnavbar.auth-user-card />
            </li>
            <li class="flex justify-end gap-3 lg:hidden">
                <x-button.darkMode />
                {{-- <x-button.logout withIcon title="Cerrar sesión" /> --}}
                <livewire:manage-logout />
            </li>
        </ul>

        <div class="flex flex-col w-full space-y-2 lg:mt-4">
            {{-- <x-sidebar.link-title  text="USUARIO"/> <hr> --}}
                {{-- <x-sidebar.link text="Inicio" route="dashboard"  class="ml-2"/> --}}

            <x-sidebar.dropdown text="CONSULTAS"> 
                <x-sidebar.link text="Potencial por distritos" route="potencial-por-distritos" class="ml-2" />
                <x-sidebar.link text="Potencial por macollas" route="potencial-por-macollas" class="ml-2" />
                <x-sidebar.link text="Lista de taladros" route="lista-taladros" class="ml-2" />
                <x-sidebar.link text="Lista de servicios" route="lista-servicios" class="ml-2" />
            </x-sidebar.dropdown>
            
            <x-sidebar.dropdown text="GRÁFICAS"> 
                <x-sidebar.link text="Pozos rehabilitados" route="grafica-pozos-rehabilitados" class="ml-2" />
                <x-sidebar.link text="Potencial diario" route="grafica-potencial-diario" class="ml-2" />
                <x-sidebar.link text="Potencial acumulado" route="grafica-potencial-acumulado" class="ml-2" />
            </x-sidebar.dropdown>

            @hasanyrole('Administrador|Operador')
                <x-sidebar.dropdown text="REGISTRO">
                    <x-sidebar.link text="Taladro" route="registro-taladros" class="ml-2" />
                    <x-sidebar.link text="Pozo" route="registro-pozos" class="ml-2" />
                    <x-sidebar.link text="Servicio" route="registro-servicios" class="ml-2" />
                    <x-sidebar.link text="Piezas de pozo" route="registro-piezas-pozos" class="ml-2" />
                </x-sidebar.dropdown>      
                
                <x-sidebar.dropdown text="DEFINICIONES">
                    <x-sidebar.link text="Planes" route="planes" class="ml-2" />
                    <x-sidebar.link text="Taladros" route="taladros" class="ml-2" />
                    <x-sidebar.link text="Pozos" route="pozos" class="ml-2" />
                    <x-sidebar.link text="Macollas" route="macollas" class="ml-2" />
                    <x-sidebar.link text="Distritos" route="distritos" class="ml-2" />
                    {{-- <x-sidebar.link text="Divisiones" route="divisiones" class="ml-2" /> --}}
                </x-sidebar.dropdown>
            @endhasanyrole
            
            @hasrole('Administrador')
                <x-sidebar.link-title  text="Administrador"/> <hr>
                    <x-sidebar.link text="Usuarios" route="usuarios"  class="ml-2"/>
            @endhasrole
        </div>

        <!-- logout -->
        {{-- <div class="flex flex-col w-full mt-auto ">
            <x-sidebar.link-logout withIcon="fas fa-power-off">
                Cerrar sesión
            </x-sidebar.link-logout>
        </div> --}}
    </div>
</div>
