@props(['text' => '', 'route' => null, 'withIcon' => null, 'target' => 'self'])

@php
    $isActive = is_null($route)
        ? false 
        : request()->routeIs($route);

    $classes = $isActive
        ? 'text-gray-900 bg-gray-global'
        : 'hover:bg-gray-global transition-all';
@endphp

<a href="{{ ( is_null($route) || !(Route::has($route)) ) ? '#' : route($route) }}" target="{{ $target }}" x-init="{{ $isActive ? 'expanded = true' : '' }}"
    class="flex items-center w-full gap-3 px-4 py-2 outline-none {{ $classes }}">
    @if ($withIcon)
        <i class="{{ $withIcon }} text-xl min-w-8 text-center"></i>
    @endif

    <p {!! $attributes->merge(['class' => 'uppercase']) !!}>
        {{ $text }}
    </p>
</a>
