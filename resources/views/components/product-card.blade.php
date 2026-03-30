@props([
    'image',
    'title',
    'price',
])
<!-- Product kaart + styling -->

<div class="bg-white rounded-5xl shadow p-4 w-48 shrink-0">
    <img src="{{ asset($image) }}"
         class="w-full h-32 object-cover rounded-2xl mb-4"
         alt="{{ $title }}" />

    <h3 class="text-sm font-semibold">
        {{ $title }}
    </h3>

    <p class="text-sm text-gray-600 mb-3">
        €{{ $price }}
    </p>

    <button class="bg-red-600 text-white text-xs px-3 py-1 rounded-full">
        In winkelwagen
    </button>
</div>