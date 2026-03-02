<header>
@extends('layouts.app')

@section('content')
</header>

<body>
    <section class='bg-cover bg-center h-125 relative' 
    style="background-image: url('{{ asset('kornuytvloer.gif') }}')"
    >

    <div class='absolute left-10 top-1/2 -translate-y-1/2 bg-white rounded-3xl p-5 w-150 shadow-lg '>
        <div class='flex flex-col items-start justify-center'>
            <h1 class='text-4xl font-bold'>
                Bouwen of verbouwen? Bij Kornuyt kunt u daarop vertrouwen.
            </h1>
            <p class='text-2xl mt-4 font-light'>
                Gespecialiseerde aanemer voor B2B
            </p>
            <button href="#" class='bg-red-600 text-white text-xs px-3 py-1 rounded-full'> 
                Bestel nu -> 
            </button>
        </div>
    </section>   

   <section class="w-full bg-white py-12">
    <div class="mx-auto max-w-7xl px-4">

        <!-- Titel + subtitel (links) -->
        <h2 class="text-4xl font-extrabold text-gray-900">
            Kies uw categorie
        </h2>

        <!-- Kaarten -->
        <div class="mt-10 grid grid-cols-2 gap-8 md:grid-cols-3 lg:grid-cols-5">
            <!-- Kaart -->
            <a href="#" class="group text-center">
                <div class="h-56 w-full overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('injectietechnieken.jpg') }}" alt="Injectie techniek" class="h-full w-full object-cover">
                </div>
                <p class="mt-4 text-lg font-medium text-gray-900">
                    Injectie techniek
                </p>
            </a>

            <a href="#" class="group text-center">
                <div class="h-56 w-full overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('vloercoating3.jpg') }}" alt="Vloer coating" class="h-full w-full object-cover">
                </div>
                <p class="mt-4 text-lg font-medium text-gray-900">
                    Vloer coating
                </p>
            </a>

            <a href="#" class="group text-center">
                <div class="h-56 w-full overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('vochtbestrijding3.jpg') }}" alt="Vochtbestrijding" class="h-full w-full object-cover">
                </div>
                <p class="mt-4 text-lg font-medium text-gray-900">
                    Vochtbestrijding
                </p>
            </a>

            <a href="#" class="group text-center">
                <div class="h-56 w-full overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('onderhoudgietvloer.png') }}" alt="Onderhoud" class="h-full w-full object-cover">
                </div>
                <p class="mt-4 text-lg font-medium text-gray-900">
                    Vloeren
                </p>
            </a>

            <a href="#" class="group text-center">
                <div class="h-56 w-full overflow-hidden rounded-3xl bg-gray-200 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('vastgoedonderhoud2.jpg') }}" alt="Onderhoud" class="h-full w-full object-cover">
                </div>
                <p class="mt-4 text-lg font-medium text-gray-900">
                    Vasthoed onderhoud
                </p>
            </a>
        </div>
    </div>
</section>

<section class='bg-gray-200 py-10'>
    <div class='flex gap-6 overflow-x-auto py-12 px-6'> 
        
        <!-- promo kaart -->
    <div class="relative w-28 shrink-0 rounded-3xl overflow-hidden shadow-md">
    <img src="{{ asset('vastgoedonderhoud2.jpg') }}"
         class="h-full w-full object-cover">

    <div class="absolute bottom-4 left-4 text-white text-sm font-semibold shadow-md">
        Bekijk ons assortiment →
    </div>
</div>

<section class="py-10">
    <div class='flex gap-6 overflow-x-auto px-6'>

        <!-- product kaart-->
        <div class='bg-white rounded-2xl shadow p-4 w-48 shrink-0'>
            <img src=' {{ asset('injectietechnieken.jpg') }}'
            class='w-full h-32 object-cover rounded-2xl mb-4' />

            <h3 class='text-sm font-semibold'>
                Lorem ipsum
            </h3>

            <p class='test-sm text-gray-600 mb-3'>
                14,87 
         </p>

            <button class='bg-red-600 text-white text-xs px-3 py-1 rounded-full'>
                In winkelwagen
            </button>
        </div>
</section>


</body>
@endsection