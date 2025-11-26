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
		<section class=" hero-div row-vh mask min-h-[800px] h-screen overflow-hidden">
			<img src="{{ asset('images/fotos/index-002.jpg')}}" class="absolute z-0 object-cover w-full h-full object-x75" alt="img index-001" />

			<div class="absolute w-full flex flex-col justify-center gap-10 text-center lg:mt-[100px] mt-[50px] z-10 sm:px-4">
				
				<div class="
					h-[450px] min-w-[360px] 
					w-8/12 md:w-[450px] mx-auto bg-white/5 backdrop-blur-md  
					shadow-[2px_2px_8px_2px_rgba(20,20,20,0.4),inset_2px_2px_12px_1px_rgba(255,255,255,0.6),inset_-2px_-2px_12px_1px_rgba(0,0,0,0.6)] 
					rounded-3xl p-5 pt-3 flex flex-col gap-6 justify-center
				">

					<div class="flex justify-center">
						<x-application-logo class="w-[120px] sm:w-[160px] lg:w-[220px]" />
					</div>
					
					
					<div x-data class="flex flex-col items-center justify-center w-full h-64 gap-4">
						<button x-on:click="window.open('{{ route('fullview-gpotencial-diario') }}', '_blank', 'menubar=no');"
							class="flex items-center h-10 px-4 py-6 text-xl text-white hover:bg-blue-globalHover bg-blue-global" 
							>
							Potencial diario
						</button>
						
						<button x-on:click="window.open('{{ route('fullview-gpotencial-acumulado') }}', '_blank', 'menubar=no')"
							class="flex items-center h-10 px-4 py-6 text-xl text-white hover:bg-blue-globalHover bg-blue-global" 
							>
							Potencial acumulado
						</button>
						<button x-on:click="window.open('{{ route('fullview-gpozos-rehabilitados') }}', '_blank', 'menubar=no')"
							class="flex items-center h-10 px-4 py-6 text-xl text-white hover:bg-blue-globalHover bg-blue-global" 
						>
							Pozos rehabilitados
						</button>

						<a href="{{ route('login') }}" target="_blank"
							class="flex items-center h-10 px-4 py-6 text-xl text-white hover:bg-blue-globalHover bg-blue-global" 
						>
							Login
						</a>
					</div>
					
				</div>
			</div>
		</section>
    </main>

    <x-custom.static-footer />

    <!-- font awesome -->
    <script src="{{ asset('fonts/font-awesome-pro_v5.15/js/pro.min.js') }}"></script>

    @livewireScripts
    <!-- //////////////////////////////////////// -->
    @stack('scripts')
</body>
</html>