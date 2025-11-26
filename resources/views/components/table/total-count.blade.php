@props(['value' => collect([])])

<span class="w-full px-4">
    @if($value == 0 || $value >= 2 )
        {{ $value }} registros en total
    @else
        {{ $value }} registro en total
    @endif
</span>