<section class=" hero-div row-vh mask min-h-[800px] h-screen overflow-hidden">
	<img src="{{ asset('images/fotos/index-002.jpg')}}" class="absolute z-0 object-cover w-full h-full object-x75" alt="img index-001" />

	<div class="absolute w-full flex flex-col justify-center gap-10 text-center lg:mt-[100px] mt-[50px] z-10 sm:px-4">
		
		<div class="
			h-[450px] min-w-[360px] 
			w-8/12 md:w-[450px] mx-auto bg-white/5 backdrop-blur-md  
			shadow-[2px_2px_8px_2px_rgba(20,20,20,0.4),inset_2px_2px_12px_1px_rgba(255,255,255,0.6),inset_-2px_-2px_12px_1px_rgba(0,0,0,0.6)] 
			rounded-3xl p-5 pt-3 flex flex-col gap-4 justify-center
		">

			<div class="flex justify-center">
				<x-application-logo class="w-[120px] sm:w-[160px] lg:w-[220px]" />
			</div>
			
			<!-- Session Status -->
			<x-auth-session-status class="mb-2" :status="session('status')" />
			
			<div class="flex w-8/12 h-8 mx-auto my-2">
				<x-input-error :messages="$errors->get('usuario')" class="mt-2 text-white border-b-2 border-b-red-600" />
			</div>
			
			<div class="flex flex-col items-center justify-center w-full h-60">
				<form wire:submit="login" wire:loading.remove class="flex flex-col w-8/12 gap-3 mx-auto sm:gap-6">
					<!-- usuario Address -->
					<div class="flex flex-col items-start">
						<x-input-label for="usuario" :value="__('Usuario')" class="text-sm text-left text-white lg:text-base" />
						<x-custom.input wire:model="usuario" id="usuario" class="block w-full mt-1 text-lg text-white" 
							type="text" 
							name="usuario" 
							required autofocus autocomplete="off" />
					</div>
			
					<!-- Password -->
					<div class="flex flex-col justify-start">
						<x-input-label for="password" :value="__('Password')" class="text-sm text-left text-white lg:text-base" />
			
						<x-custom.input wire:model="password" id="password" class="block w-full mt-1 text-white"
							type="password"
							name="password"
							required autocomplete="current-password" />
					</div>
					
					<!-- button -->
					<div class="flex items-center justify-center">
						<x-button.primary class="w-full min-w-50">
							Ingresar
						</x-button.primary>
					</div>
				</form>

				<div class="flex justify-center w-full">
					<x-custom.spinner wire:loading class="w-20 h-20 border-[10px] border-gray-200  border-t-blue-global" />
				</div>
			</div>
			
		</div>
	</div>
</section>