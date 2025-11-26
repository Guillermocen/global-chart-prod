@props(['forProperty' => ' '])
@error($forProperty)
    <p class="pl-2 text-sm text-red-600">
        {{ $message }}
    </p>
@enderror
