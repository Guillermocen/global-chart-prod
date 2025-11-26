@props(['text' => ' '])

<p {!! $attributes->merge(['class' => 'px-4 py-2 font-bold uppercase']) !!}>
    {{ $text }}
</p>