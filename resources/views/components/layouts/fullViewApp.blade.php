<!DOCTYPE html>
<html 
    x-data="{ fullViewDarkMode: localStorage.getItem('fullViewDarkMode') === 'true' }" 
    x-init="$watch('fullViewDarkMode', (value) => localStorage.setItem('fullViewDarkMode', value))"
    x-ref="htmlRoot" 
    :data-theme="fullViewDarkMode ? 'dark' : 'light' " 
    :data-label-color="fullViewDarkMode ? 'white' : 'black' " 

    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Page Title' }}</title>
        <link rel="icon" href="{{ asset('images/favicon.png') }}" />
        
        <!-- font awesome -->
        <link rel="stylesheet" href="{{ asset('fonts/font-awesome-pro_v5.15/css/all.min.css') }}">

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        

        <script src="{{ asset('js/app.js') }}" defer></script>
    </head>
    <body >
        <div class="w-full h-screen min-h-screen bg-color-complementary">

            <div class="w-full overflow-hidden">
                {{ $slot }}
            </div>
        </div>

        <!-- chartjs -->
        {{-- <script src="{{ asset('js/chartjs/chartJs-v4.4.3.min.js') }}" ></script>
        <script src="{{ asset('js/chartjs/chartjs-plugin-datalabels-v2.2.0.min.js') }}"></script>
        <script src="{{ asset('js/moment-v2.30.1.min.js') }}"></script>
        <script src="{{ asset('js/chartjs/chartjs-adapter-moment-v1.0.1.min.js') }}"></script> --}}
        
        {{-- <script src="https://cdn.jsdelivr.net/npm/echarts@5.5.1/dist/echarts.min.js"></script> --}}
        <script src="{{ asset('js/echarts-v5.5.1.min.js') }}"></script>
       
       
        @livewireChartsScripts
    </body>
</html>
