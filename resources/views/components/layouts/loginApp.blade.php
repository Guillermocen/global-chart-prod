<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" />
    <title>Global Energy</title>

    <!-- font awesome -->
    <link rel="stylesheet" href="{{ asset('fonts/font-awesome-pro_v5.15/css/all.min.css') }}">

    <!-- animate css -->
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    @livewireStyles
</head>
<body>
    <main class="min-w-[400px]">
        {{ $slot }}
    </main>

    <x-custom.static-footer />

    <!-- Scripts -->
    {{-- <script src="{{ asset('js/app.js') }}" ></script> --}}

    <!-- font awesome -->
    <script src="{{ asset('fonts/font-awesome-pro_v5.15/js/pro.min.js') }}"></script>

    @livewireScripts
    <!-- //////////////////////////////////////// -->
    @stack('scripts')
</body>
</html>
