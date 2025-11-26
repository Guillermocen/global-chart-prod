@props([
    'titleBlue',
    'globalIcon',
    'text',
])

<section class="w-full py-24 border-b-[10px] border-blue-global">

	<article {{ $attributes->merge(['class' => 'banner-content']) }}>
        <div class="flex flex-col gap-5 items-center">
            @if (isset($globalIcon))
                <img src="{{ asset('images/globo-gg.png') }}" alt="imagen Globo" class=" h-[60px] lg:h-[80px]">
            @endif
            
            @if (isset($titleBlue))
                <h2 {{ $titleBlue->attributes->class(['titulo text-blue-global']) }}>
                    {{ $titleBlue }}
                </h2>
            @endif		
        </div>
            

            @if (isset($text))
                <div {{ $text->attributes->class(['w-full xl:w-11/12 xxl:w-5/6 texto text-black ']) }}>
                    {{ $text }}
                </div>
            @endif

            {{ $slot }}
	</article>
</section>