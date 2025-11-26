<div x-show="{{ $actionSectionName }}" x-cloak class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-4xl text-center">
        Nueva solicitud
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='storeUpdate' class="space-y-6">        
           
            <!-- date -->
            <div class="flex flex-col-reverse w-full gap-3 lg:gap-0 lg:justify-between">
                <div class="w-full sm:w-4/12 ">
                    @if ($this->solicitud->estatuses->last())
                        <x-custom.input value="{{ $this->solicitud->estatuses->last()->name }}" label="Estatus" readonly />        
                    @else
                        <x-custom.input value="Pendiente" label="Estatus" readonly />
                    @endif
                </div>


                <div class="w-full sm:w-4/12 ">
                    @if (is_null($solicitud->created_at))
                        <x-custom.input type="text" value="{{ date('d/m/Y') }}" label="Fecha" readonly />
                    @else
                        <x-custom.input type="text" wire:model="solicitud.created_at" label="Fecha" readonly />
                    @endif
                </div>
            </div>

            <div class="flex flex-col w-full lg:flex-row lg:justify-between">   
                <!-- tipo -->
                <div  class="w-full lg:w-7/12">
                    <x-custom.select wire:model="solicitud.tipo_id" label="Tipo" id="tipo" withError>
                        <option value="">-- Seleccione --</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
                
                <!-- prioridad -->
                <div  class="w-full lg:w-4/12">
                    <x-custom.select wire:model="solicitud.prioridad_id" label="Prioridad" withError>
                        <option value="">-- Seleccione --</option>
                        @foreach ($prioridades as $prioridad)
                            <option value="{{ $prioridad->id }}">{{ $prioridad->name }}</option>
                        @endforeach
                    </x-custom.select>
                </div>
            </div>

            <div  class="w-full">
                <x-custom.textarea wire:model="solicitud.detalle" class="w-full resize-none" label="Detalle" withError rows="10" />       
            </div>

           <!-- Buttoms -->
            <div class="flex flex-col-reverse justify-start w-full lg:flex-row">     
                <div class="w-full lg:w-6/12">
                    {{-- @if ($currentPost && $currentPost->id)  
                        <x-button.secondary wire:click="delete('{{ $currentPost->slug }}')" wire:confirm="Seguro deseas eliminar esta publicación?" class="w-full my-5 text-red-600 lg:w-4/12"> 
                            Eliminar 
                        </x-button.secondary>
                    @endif --}}
                </div>
                
                <div class="flex w-full lg:w-6/12 lg:justify-end">
                    <x-button.primary class="w-full my-5 lg:w-4/12"> 
                        Nuevo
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