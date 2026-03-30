<!-- Met layouts.app gebruik ik dezelfde content op een andere pagina, en hier gebruik ik het dan wer-->
@extends('layouts.app') 

@section('content')
 
<x-usp-bar/>

<body>
<!-- Categorie kaartjes -->
   <section class='w-full bg-white py-4'>
    <div class="mx-auto max-w-5xl">
    
    
    <div class="flex justify-center gap-12">

      

        <div class='flex gap-18 overflow-x-auto px-12'>
            <!-- Components gebruikt zodat ik niet telkens hoeft te copy en pasten -->
            <x-category-card
                image='injectietechnieken.jpg'
                title='Injectie Technieken'/>
            <x-category-card
                image='vochtbestrijding3.jpg'
                title='Vastgoed Onderhoud'/>
            <x-category-card
                image='coatingvloeren.jpg'
                title='Bouwmaterialen'/>
            <x-category-card
                image='onderhoudgietvloer.png'
                title='Gevel Renovatie'/>
            <x-category-card
                image='vloercoating3.jpg'
                title='Vloerafwerking'/>

        </div>
      </div>
    </div>
</section>

   

   <section class="relative h-90 sm:h-115 md:h-140 lg:h-160 overflow-hidden">

    <!-- VIDEO BACKGROUND -->
    <video autoplay muted loop playsinline
        class="absolute inset-0 w-full h-full object-cover">
        <source src="{{ asset('video.mp4') }}" type="video/mp4">
    </video>


  <!-- Kaart boven op de foto-->
    <div
      class="
        absolute
        left-4 right-4 sm:left-8 sm:right-auto
        top-1/2 -translate-y-1/2
        bg-white shadow-lg
        rounded-2xl sm:rounded-1xl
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

        <div class='mt-6 flex flex-wrap gap-4 '>
        <a
          href="#"
          class="inline-flex items-center gap-2 bg-red-600 text-white font-medium
                 text-sm sm:text-base
                 px-5 py-3 sm:px-6 sm:py-3.5
                 rounded-full shadow-sm hover:brightness-95 transition"
        >
          Bestel nu →
        </a>
        <a
          href="#"
          class="inline-flex items-center gap-2 bg-red-600 text-white font-medium
                 text-sm sm:text-base
                 px-5 py-3 sm:px-6 sm:py-3.5
                 rounded-full shadow-sm hover:brightness-95 transition"
        >
          Diensten
        </a>
      </div>
    </div>
  </section>
</body>
 


<section class="py-10 bg-gray-1004">
    <div class='flex gap-6 overflow-x-auto px-6  '>
        <!-- product kaart component, zelfde als categorie. -->
        <x-product-card 
        image='Sika Master Emaco T 907.png'
        title='Sika Master Emaco T 907'
        price='0,85'/>
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/>
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/>
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/>
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/>
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/> 
        <x-product-card 
        image='C:\Users\peter\OneDrive - ROC Ter AA\Stage Examen\Kornut.examen\public\gpgo8pt1uHze1uL91qgSOKY5qubcGAUyIBkbARqr.jpeg'
        title='Sika Master Emaco T 907'
        price='0,85'/> 
        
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