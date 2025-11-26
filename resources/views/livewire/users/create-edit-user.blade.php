<div x-cloak x-show="{{ $actionSectionName }}" class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-4xl text-center text-font-color">
        @if (is_null($currentUser->id))
            Usuario nuevo
        @else
            Usuario
        @endif
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='storeUpdate' class="space-y-6">        
        
            <!-- date -->
            <div class="flex flex-col-reverse w-full gap-3 lg:gap-0 lg:justify-between">  
                <div class="w-full sm:w-4/12 xl:w-3/12">
                    <x-custom.input type="text" wire:model="fecha" label="Fecha" readonly />
                </div>
            </div>

            <!-- nombres -->
            <div class="flex flex-col gap-5 lg:flex-row">
                <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.nombre1" class="w-full" label="Primer nombre" withError />       
                </div>
                <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.nombre2" class="w-full" label="Segundo nombre" withError />       
                </div>
            </div>

            <!-- apellidos -->
            <div class="flex flex-col gap-5 lg:flex-row">
                <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.apellido1" class="w-full" label="Primer apellido" withError />       
                </div>
                <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.apellido2" class="w-full" label="Segundo apellido" withError />       
                </div>
            </div>

            <!-- cedula indicador-->
            <div class="flex flex-col gap-5 lg:flex-row">
                {{-- <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.cedula" class="w-full" label="Cédula" withError />       
                </div> --}}

                <div  class="flex flex-col w-full lg:w-6/12">
                    <x-custom.input wire:model="currentUser.usuario" class="w-full" label="Usuario" withError />       
                </div>
            </div>
            
            @if ($this->currentUser->password)
                <!-- password-->
                <div class="flex flex-col gap-5 lg:flex-row">
                    <div  class="flex flex-col w-full lg:w-6/12">
                        <x-custom.input wire:model="currentUser.password" class="w-full" label="Contraseña" withError />       
                    </div>

                    <div class="flex w-full lg:w-6/12">
                        <div class="flex flex-col justify-end">
                            <x-button.primary wire:click="ChangePassword">
                                Cambiar
                            </x-button.primary>       
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- gerencia rol -->
                <div class="flex flex-col gap-5 lg:flex-row">
                    <div  class="flex flex-col w-full lg:w-6/12">
                        <x-custom.select wire:model="currentRol" label="Rol" id="rol" withError>
                            <option value="">-- Seleccione --</option>
                            @foreach ($roles as $rol)
                                <option value="{{ $rol->id }}">{{ $rol->name }}</option>
                            @endforeach
                        </x-custom.select>
                    </div>
                </div>
            

           <!-- Buttoms -->
            <div class="flex flex-col-reverse justify-start w-full lg:flex-row">     
                <div class="w-full lg:w-6/12">
                    {{-- @if ($currentPost && $currentPost->id)  
                        <x-button.secondary wire:click="delete()" wire:confirm="Seguro deseas eliminar esta publicación?" class="w-full my-5 text-red-600 lg:w-4/12"> 
                            Eliminar 
                        </x-button.secondary>
                    @endif --}}
                </div>
                
                <div class="flex w-full lg:w-6/12 lg:justify-end">
                    <x-button.primary class="w-full my-5 lg:w-4/12"> 
                        Aceptar
                    </x-button.primary>
                </div>
            </div>
            
        </form>
    </div>
    
</div>

@script
<script>

</script>
@endscript