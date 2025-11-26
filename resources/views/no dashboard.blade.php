<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Inicio
        </h2>
    </x-slot> 
    
    <section class="container flex flex-col items-center gap-8 p-4 mx-auto lg:flex-row">
        <div class="w-full p-2 lg:w-6/12 xl:w-4/12 xxl:w-3/12  text-white hover:text-gray-100 bg-blue-global min-h-[160px] rounded-lg shadow-md hover:bg-blue-globalHover">
            <a href="{{ route('solicitudes') }}" class="flex flex-col items-center justify-center w-full h-full">
                <h4 class="text-3xl uppercase font-kanit">solicitudes</h4>
            </a>
        </div>

        <div class="w-full p-2 lg:w-6/12 xl:w-4/12 xxl:w-3/12 text-white hover:text-gray-100  bg-blue-global min-h-[160px] rounded-lg shadow-md hover:bg-blue-globalHover">
            <a href="{{ route('activos-asignados') }}" class="flex flex-col items-center justify-center w-full h-full">
                <p class="text-3xl uppercase font-kanit">activos asignados</p>
            </a>
        </div>
        
        {{-- <livewire:manage-solicitudes /> --}}
    </section>
</x-app-layout>
