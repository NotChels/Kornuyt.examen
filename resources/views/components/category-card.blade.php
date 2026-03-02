<a href="{{ $link }}" class="group block text-center
                                ">
    
    
    <div class="overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
        <img src="{{ asset($image) }}" 
             alt="{{ $title }}" 
             class="h-full w-full object-cover">
    </div>
    <p class="mt-4 text-lg font-medium text-gray-900">
        {{ $title }}
    </p>
</a>