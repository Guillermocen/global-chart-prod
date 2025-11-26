@props([
    'label' => null,
    'placeHolder' => 'Seleccione fecha',

    'enableTime' => false,
    'locale' => 'es', 
    'dateFormat' => null,
    'defaultDate' => null,
    'minDate' => null,
    'maxDate' => null
])

<div x-data 
    x-init="
        flatpickr($refs.flatpick, {
            locale: '{{ $locale }}',
            disableMobile: true,
            enableTime: '{{ $enableTime }}',
            dateFormat: '{{ $dateFormat }}',
            defaultDate:'{{ $defaultDate }}',
            minDate: '{{ $minDate }}',
            maxDate: '{{ $maxDate }}'
        });
    " 
    class="relative w-full"
>  
    <x-custom.input {{ $attributes->merge(['class' => 'w-full']) }}
        x-ref="flatpick"  placeholder="{{ $placeHolder }}" label="{{ $label }}" 
    />       
</div>