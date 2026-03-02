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
            <button href="#" class='bg-red-600 text-white text-xs px-3 py-2 rounded-full mt-6'> 
                Bestel nu -> 
            </button>
        </div>
    </section>   

   <section class='w-full bg-white py-12 pb-24'>
    <div class='mx-auto max-w-7xl px-4'>

        <h2 class='text-4xl font-extrabold text-gray-900'>
            Kies uw categorie
        </h2>

        <div class='<div class="mt-10 grid grid-cols-2 gap-8 md:grid-cols-3 lg:grid-cols-5 mb-24">'>
            <x-category-card
                image='injectietechnieken.jpg'
                title='injectietechnieken'/>
            <x-category-card
                image='vochtbestrijding3.jpg'
                title='vastgoedonderhoud'/>
            <x-category-card
                image='coatingvloeren.jpg'
                title='bouwmaterialen'/>
            <x-category-card
                image='onderhoudgietvloer.png'
                title='gevelrenovatie'/>
            <x-category-card
                image='vloercoating3.jpg'
                title='vloerafwerking'/>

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
        <!-- product kaart -->
        <x-product-card />
        <x-product-card />
        <x-product-card />
        <x-product-card />

        </div>
    </div>
</section>


</body>
@endsection