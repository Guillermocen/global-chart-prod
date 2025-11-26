@props(['withIcon' => false])

<div x-data="{ expanded: false }" >
    <button @click="expanded = ! expanded" {{ $trigger->attributes }}>
        {{ $trigger }}
       
        @if ($withIcon)   
		    <i x-show="!expanded" class="fas fa-chevron-down fa-xs"></i>
		    <i x-show="expanded" class="fas fa-chevron-up fa-xs"></i>
        @endif
    </button>
 
    <div x-show="expanded" x-cloak x-collapse {{ $content->attributes }}>
        {{ $content }}
    </div>
</div>