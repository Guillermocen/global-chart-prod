@props([
    'bgImgUrl',
    'bgImgClass',
    'companyBtnUrl',
    'companyBtnText',
    'titleWhite',
    'titleBlue',
    'text',
    'isRus' => false
])

@php
    // para extraer el nombre de la imagen de la url
    $bgImgName = Str::of($bgImgUrl)->split('/\//')->last();
    $bgImgName = Str::substr($bgImgName, 0, -4); // quitamos el .jpg
@endphp

<section class="row-vh mask">
	<img src="{{ $bgImgUrl }}" class="absolute z-0 object-cover w-full h-full {{ $bgImgClass ?? '' }}" alt="Imagen {{ $bgImgName }}">

	<article {{ $attributes->merge(['class' => 'banner-content']) }}>
            @if (isset($titleWhite))
                <h2 {{ $titleWhite->attributes->class(['titulo text-white']) }}>
                    {{ $titleWhite }}
                </h2>
            @endif

            @if (isset($titleBlue))
                <h2 {{ $titleBlue->attributes->class(['titulo text-blue-global']) }}>
                    {{ $titleBlue }}
                </h2>
            @endif

            @if (isset($text))
                <div {{ $text->attributes->class(['w-full xl:w-11/12 xxl:w-5/6 texto']) }}>
                    {{ $text }}
                </div>
            @endif

            @if(isset($companyBtnUrl) && isset($companyBtnText))
                <a href="{{ $companyBtnUrl }}" class=" {{ $isRus ? 'w-56' : 'w-40' }} flex items-center justify-end h-12 px-4 py-1 mt-16 font-semibold text-white transition duration-150 ease-out bg-blue-global hover:bg-white hover:text-blue-global hover:ease-in">
                    <span class="text-xl">{{ $companyBtnText }}</span>
                    <i class="icofont icofont-curved-right w-1/6 text-5xl  text-start mr-2 mt-1.5"></i>
                </a>
            @endif

            {{ $slot }}
	</article>
</section>