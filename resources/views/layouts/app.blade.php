<!DOCTYPE html>
<html 
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" 
    x-init="$watch('darkMode', (value) => localStorage.setItem('darkMode', value))"
    x-ref="htmlRoot" 
    :data-theme="darkMode ? 'dark' : 'light' " 
    :data-label-color="darkMode ? 'white' : 'black' " 
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        <link rel="icon" href="{{ asset('images/favicon.png') }}" />
        <title>{{ config('app.name', 'Global Energy') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">

        <!-- font awesome -->
        <link rel="stylesheet" href="{{ asset('fonts/font-awesome-pro_v5.15/css/all.min.css') }}">

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- flatpick -->
        <link rel="stylesheet" type="text/css" href="{{ asset('css/flatpick.css') }}">


        <script src="{{ asset('js/app.js') }}" defer></script>
        @livewireStyles
    </head>
    <body class="h-screen min-h-screen font-sans antialiased bg-color-complementary ">
        <div class="min-h-screen bg-color-complementary">
            {{-- <livewire:layout.navigation /> --}}
            @include('layouts.topnav')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow lg:flex">
                    <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif
            
            <section class="w-full min-w-[380px] flex flex-col lg:flex-row min-h-screen h-full">
                <aside class="flex w-full lg:flex lg:w-3/12 xl:w-2/12">
                    @include('layouts.sidebar')
                </aside>
                <!-- Page Content -->
                <main class="w-full mx-auto lg:w-9/12 xl:w-10/12">
                    {{ $slot }}
                </main>   
            </section>
        </div>
                
        @livewireScripts
        <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
        <x-livewire-alert::scripts />
        <!-- font awesome -->
        <script src="{{ asset('fonts/font-awesome-pro_v5.15/js/pro.min.js') }}"></script>
        
        <!-- flatpick -->
        <script src="{{ asset('js/flatpick/moment-with-locales.js') }}"></script>
        <script src="{{ asset('js/flatpick/flatpick.js') }}"></script>
        <script src="{{ asset('js/flatpick/es-language.js') }}"></script>

        <!-- tiny MCE WYSIWYG-->
        {{-- <script src="{{ asset('js/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script> --}}
        
        <!-- chartjs -->
        {{-- <script src="{{ asset('js/chartjs/chartjs-v4.4.3.min.js') }}" ></script>
        <script src="{{ asset('js/chartjs/chartjs-plugin-datalabels-v2.2.0.min.js') }}"></script>
        <script src="{{ asset('js/moment-v2.30.1.min.js') }}"></script>
        <script src="{{ asset('js/chartjs/chartjs-adapter-moment-v1.0.1.min.js') }}"></script> --}}
       
        <!-- echarts js -->
        <script src="{{ asset('js/echarts-v5.5.1.min.js') }}"></script>


        <!-- stacks scripts -->
        @stack('script')

         <!-- ///////////////////custom scripts ///////////////////// -->
        <script>
            const burgerBtn = document.querySelector('#burgerBtn');
            const burgerBar = document.querySelector('#burgerBar');
            const burgerMenu = document.querySelector('#burger-menu');
            const movilWidth = 992; // lg

            burgerBtn.addEventListener("click", () => {
                burgerMenu.classList.toggle('hidden');
                burgerBar.classList.toggle('open');
            });

            window.onresize = () => {
                if (window.innerWidth >= movilWidth) {
                    // burgerMenu.classList.toggle('hidden');
                }
            };
        </script>        
    </body>
</html>
