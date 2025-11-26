@props(['withIcon' => false])

<form method="POST"  class="flex items-center" title="Cerrar sesión">
    {{-- action="{{ route('logout') }}" --}}
    @csrf
    <a  href="#"  wire:click.prevent="logout"
        class="flex items-center justify-center w-10 h-10 transition-all rounded-lg outline-none cursor-pointer text-font-color bg-color-complementary hover:bg-color-complementaryHover"
        {{--  href="route('logout')"  --}}
        {{-- onclick="
            event.preventDefault();
            this.closest('form').submit();
        " --}}
    >
        @if ($withIcon)
            <i class="text-xl text-center fas fa-power-off"></i>
        @endif

        <p class="text-lg font-semibold uppercase ">
            {{ $slot }}
        </p>
    </a>
</form>
