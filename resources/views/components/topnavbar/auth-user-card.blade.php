<div class="flex w-full px-2">
    @if(auth()->user())
        <p class="font-bold lg:mx-auto lg:text-center text-font-color">
            {{ auth()->user()->fullName() }}
        </p>
    @endif
</div>