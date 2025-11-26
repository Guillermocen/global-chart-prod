{{-- <div class="h-[100px] w-full bg-black"></div> --}}
<footer class="w-full h-[100px] fixed bottom-0 z-10 bg-[#000000]/80 text-gray-global px-2 lg:px-12 transition-all duration-150 ease-in-out">
	<div class="flex items-center">
		<div class="flex-grow w-auto ">
			{{-- <a href="{{ url('/') }}"> --}}
				<img src="{{ asset('images/logo-entero.png') }}" alt="Logo Global Energy" title="Global Energy"
					class="h-[50px]" />
			{{-- </a> --}}
		</div>

		<div class="flex items-center justify-center redes align-center">
			{{-- <ul class="flex flex-grow w-auto">
				<li title="Instagram Global Energy"class="w-[20px] h-[20px] bg-[url('\.\./images/insta.png')]  bg-cover hover:bg-bottom transition-all  ease-linear"></li>
				<li title="Linkeding Global Energy"class="w-[20px] h-[20px] bg-[url('\.\./images/linke.png')]  bg-cover hover:bg-bottom transition-all  ease-linear ml-2 sm:ml-4"></li>
			</ul> --}}
		</div>

		<div class="flex justify-end flex-grow w-auto">
			<img src="{{asset('images/mapa2.png')}}" alt="imagen mapa mundi" class="w-auto h-[65px] mt-[5px]" />
		</div>
	</div>

	<div class="flex justify-between">
		<div class="flex flex-col w-4/6">
			<div class="text-[10px]">
				<p class="">
					Copyright © {{ date('Y') }} All rights reserved.
				</p>
			</div>

			<div class="text-[10px] flex items-center">
				<span class="">Created by &nbsp;</span>
				<img src="{{ asset('images/logo-gac-gris.png') }}"  alt="Logo GCentenos" title="Contact Email: Gcentenos{!!'@'!!}gmail.com"
					class="w-[72px] h-[8px]"/>
			</div>
		</div>

		<div class="flex justify-end w-2/6 text-2xl">
			{{-- <span class="mr-3 sm:mr-6" title="Sitio web adaptable">
				<i class="icofont-responsive"></i>
			</span> --}}

			{{-- <i class="icofont-envelope text-[#262626]"></i> --}}
			
			{{-- <a href="https://webmail.solutionsglobal.com/" target="_blank" >
				<i class="icofont-envelope text-[#262626]"></i>
			</a> --}}
		</div>
	</div>
</footer>