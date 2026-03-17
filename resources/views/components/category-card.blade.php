@props(['title', 'image', 'link'])

<a href="{{ $link }}" class="group flex flex-col items-center text-center">

    <div class="relative overflow-hidden rounded-full bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105 w-24 h-24">
        
        <!-- categorie afbeelding-->
        <img src="{{ asset($image) }}" 
             alt="{{ $title }}" 
             class="h-full w-full object-cover">

        <!-- pijltje -->
        <span class="absolute bottom-2 right-2 flex h-7 w-7 items-center justify-center
                     rounded-full bg-white/90 text-gray-900 opacity-0 translate-y-1
                     transition-all duration-200 group-hover:opacity-100 group-hover:translate-y-0">
            →
        </span>

    </div>

    <p class="mt-4 text-sm font-medium text-gray-900">
        {{ $title }}
    </p>
    

</a>