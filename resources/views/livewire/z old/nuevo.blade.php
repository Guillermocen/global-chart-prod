<div x-show="{{ $actionSectionName }}" x-cloak class="w-full p-5">
    <div class="w-full mb-10">
        <x-button.back x-on:click="{{ $actionSectionName }} = false"> 
            <i class="mr-2 fas fa-arrow-left"></i> 
            Volver
        </x-button.back>
    </div>
    
    <h2 class="w-full my-4 text-4xl text-center font-kanit">
        Noticia
    </h2>

    <div class="w-full">
        <form action="#" wire:submit='storeUpdate' class="space-y-6">        
            <div class="flex justify-end w-full">
                <div class="flex flex-col w-6/12 sm:w-4/12 lg:w-2/12">
                    <x-custom.input type="text" wire:model="date" label="Fecha" readonly />
                </div>
            </div>

            <!-- tab area -->
            <section x-data="{tabActive: 'ES'}" class="flex flex-col w-full my-4 ">
                <!-- tabs -->
                <nav class="flex w-full gap-1">
                    @foreach ($languageInputs as $L_input)
                        <a href="#" x-on:click.prevent="tabActive = '{{ $L_input['abrev'] }}' " 
                        x-bind:class="(tabActive == '{{ $L_input['abrev'] }}') ? 'bg-blue-global text-white' : 'bg-gray-50 hover:bg-gray-200' "
                            class="px-4 py-2 text-center border border-b-0 rounded-t-lg" 
                        >
                            {{ $L_input['lang'] }}
                        </a>
                    @endforeach
                </nav>
                <div class="w-full p-4 border-2 bg-gray-50">
                    <!-- tab section -->
                    @foreach ($languageInputs as $L_input)
                        <div x-cloak x-show="tabActive == '{{ $L_input['abrev'] }}'" class="space-y-5">
                            <div class="flex flex-col w-full">
                                <x-custom.input type="text" wire:model="{{ $L_input['title']['input'] }}" 
                                    label="{{ $L_input['title']['label'] }}" withError autocomplete="off"
                                    class="bg-white"
                                />
                            </div>
                
                            <div class="flex flex-col w-full">
                                <div wire:ignore>
                                    <label for="{{ $L_input['content']['input'] }}">{{ $L_input['content']['label'] }}</label>
                                    <textarea id="{{ $L_input['content']['input'] }}" wire:model="{{ $L_input['content']['input'] }}"></textarea>
                                </div>
                                <x-custom.error-inline forProperty="{{ $L_input['content']['input'] }}"/>
                            </div>
                        </div>
                    @endforeach

                </div>
            </section>
            
            <div class="flex flex-col w-full">     
                <x-custom.load-image wire:model="image" :image="$image" backupUrl="{{ $currentPost->image?? '' }}" nullable />
                <x-custom.error-inline forProperty="image"/>
            </div>

           <!-- Buttoms -->
            <div class="flex flex-col-reverse justify-start w-full lg:flex-row">     
                <div class="w-full lg:w-6/12">
                    @if ($currentPost && $currentPost->id)  
                        <x-button.secondary wire:click="delete('{{ $currentPost->slug }}')" wire:confirm="Seguro deseas eliminar esta publicación?" class="w-full my-5 text-red-600 lg:w-4/12"> 
                            Eliminar 
                        </x-button.secondary>
                    @endif
                </div>
                
                <div class="flex w-full lg:w-6/12 lg:justify-end">
                    <x-button.primary class="w-full my-5 lg:w-4/12"> 
                        {{ $currentPost && $currentPost->id ? 'Actualizar' : 'Crear' }} 
                    </x-button.primary>
                </div>
            </div>

            <div class="flex flex-col w-full">    
                <x-custom.validation-errors error="{{ $errors }}" /> 
            </div>
        </form>
    </div>
</div>

@script
<script>
    let editorList = @json(
        collect($languageInputs)->map(fn ($L_input) => $L_input['content']['input'])
    );

    editorList.map((editorId) => {
        tinymce.init({
            selector: '#' + editorId,
            language: 'es_MX',
            directionality: 'ltr',
            
            height: 300,
            min_height: 200,
        
            // plugins: 'code table lists',
            menubar: false,
            toolbar: 'blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist',
            statusbar: false,

            setup: function (editor) {
                
                editor.on('init change', function () {
                    editor.save();
                });

                editor.on('change', function () {
                    $wire.set(editorId, editor.getContent());
                });
            }
        });
    });

    $wire.on('resetAllEditor', () => {
        editorList.map((editorId) => {
            tinymce.get(editorId).setContent('');
        });
    });
        
    $wire.on('setAllEditorData', () => {
        editorList.map((editorId) => {
            tinymce.get(editorId).setContent($wire.get(editorId));
        });
    });
</script>
@endscript