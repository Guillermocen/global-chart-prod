<nav class="hidden w-full p-2 lg:flex lg:px-5 bg-color-primary">
    <div class="flex w-3/12">
        <x-application-logo class="lg:w-[160px]" />
    </div>

    <ul class="flex items-center justify-end w-9/12 gap-2 px-2 lg:gap-4 lg:px-4">
        <li>
            <x-topnavbar.auth-user-card />
        </li>
        <li>
            <x-button.darkMode />
        </li>
        <li>
            <livewire:manage-logout />
            {{-- <x-button.logout withIcon title="Cerrar sesión" /> --}}
        </li>
    </ul>
   
</nav>