<!-- loader -->
<section wire:loading  {{ $attributes->merge(['class' => 'fixed inset-0 w-full h-screen bg-white z-50']) }}>  
    <div class="flex flex-col items-center justify-center w-full h-screen gap-3 overflow-hidden">
        <h4 class="flex justify-center w-full text-2xl text-font-color">Cargando....</h4>
        <img src="{{ asset('images/preloader.svg') }}"
            alt="loading image"
            class="w-[100px] lg:w-[200px] h-auto" />
    </div>
</section>