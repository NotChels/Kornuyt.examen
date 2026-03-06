<header>
    <!-- Met layouts.app gebruik ik dezelfde content op een andere pagina, en hier gebruik ik het dan wer-->
@extends('layouts.app') 

@section('content')
</header>

<body>
<!-- Categorie kaartjes -->
   <section class='w-full bg-white py-12'>    
    
    <h2 class="mb-10 text-center text-3xl font-semibold text-black">
            Bekijk hier onze categorieën!
        </h2>
    <div class="flex justify-center gap-12">

      

        <div class='flex gap-10 overflow-x-auto'>
            <!-- Components gebruikt zodat ik niet telkens hoeft te copy en pasten -->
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

    <!-- Video banner -->
  <section
    class="relative bg-cover bg-center h-90 sm:h-115 md:h-140 lg:h-160 py-10"
    style="background-image: url('{{ asset('kornuytvloer.gif') }}')"
  >

  <!-- Kaart boven op de foto-->
    <div
      class="
        absolute
        left-4 right-4 sm:left-8 sm:right-auto
        top-1/2 -translate-y-1/2
        bg-white shadow-lg
        rounded-2xl sm:rounded-3xl
        p-5 sm:p-7 md:p-10
        w-full sm:w-130 md:w-160
      "
    >
      <div class="flex flex-col items-start justify-center">
        <h1 class="font-bold leading-tight text-2xl sm:text-3xl md:text-4xl lg:text-5xl">
          Bouwen of verbouwen? Bij Kornuyt kunt u daarop vertrouwen.
        </h1>

        <p class="mt-4 font-light text-base sm:text-lg md:text-2xl">
          Gespecialiseerde aannemer voor B2B
        </p>
        <a
          href="#"
          class="mt-6 inline-flex items-center gap-2 bg-red-600 text-white font-medium
                 text-sm sm:text-base
                 px-5 py-3 sm:px-6 sm:py-3.5
                 rounded-full shadow-sm hover:brightness-95 transition"
        >
          Bestel nu →
        </a>
      </div>
    </div>
  </section>
</body>
 



<section class='bg-gray-100 py-10'>
    <div class='flex gap-6 overflow-x-auto py-12 px-6 '> 
        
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
        <!-- product kaart component, zelfde als categorie. -->
        <x-product-card />
        <x-product-card />
        <x-product-card />
        <x-product-card />
        <x-product-card />
        <x-product-card /> 
        
        </div>
    </div>
</section>

<!-- ook hier een component gebruikt zodat de homepage overzichtelijk blijft -->

<section>
    <x-over-ons />
</section>

<section>
    <x-over-ons-2/>
</section>

<section>
  <x-banned-footer/>
</section>


<section>
  <x-footer/>
</section>


</body>
@endsection