<textarea {{ $attributes }} ></textarea>

@script
<script>
    tinymce.init({
        selector: "#{{ $attributes->get('wire:model') }}",
        language: 'es_MX',
        directionality: 'ltr',
        
        height: 300,
        min_height: 200,
    
        // plugins: 'code table lists',
        menubar: false,
        // toolbar: '',
        // | bullist numlist
        toolbar: 'blocks | bold italic | alignleft aligncenter alignright | indent outdent',
        statusbar: false,
    
        setup: function (editor) {
            
            editor.on('init change', function () {
                editor.save();
            });
    
            editor.on('change', function (e) {
                $wire.set("{{ $attributes->get('wire:model') }}", editor.getContent());
            });
        }
    });

    $wire.on("resetEditor_{{ $attributes->get('wire:model') }}", () => {
        tinymce.activeEditor.setContent('');
    });
    
    $wire.on("setEditorData_{{ $attributes->get('wire:model') }}", () => {
        tinymce.activeEditor.setContent($wire.{{ $attributes->get('wire:model') }});
    });
</script>
@endscript