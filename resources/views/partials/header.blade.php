<header
    x-data="{ open: false, cartOpen: false }"
    x-init="window.addEventListener('resize', () => { if (window.innerWidth >= 768) open = false })"
    class="sticky top-0 z-50 w-full bg-black text-white shadow-md"
>
    <div class="mx-auto max-w-7xl px-4 py-4">

        <!-- Desktop / Tablet layout -->
        <div class="grid grid-cols-12 items-center gap-4">

            <!-- Logo -->
            <a href="/home" class="col-span-6 md:col-span-2 inline-flex items-center">
                <img alt="Kornuyt logo" class="h-10 w-auto" src="{{ asset('kornuyt_logo.webp') }}">
            </a>

            <!-- Desktop nav -->
            <nav class="hidden md:flex md:col-span-5 items-center justify-center gap-5">
                <a href="/home" class="hover:text-gray-300 font-medium">Home</a>
                <a href="/products" class="hover:text-gray-300 font-medium">Products</a>
                <a href="/categorieen" class="hover:text-gray-300 font-medium">Diensten</a>
                <a href='/referenties' class='hover:text-gray-300 font-medium'>Referenties</a>
                <a href="/contact" class="hover:text-gray-300 font-medium">Contact</a>
                <a href='/nieuws' class='hover:text-gray-300 font-medium'>Nieuws</a>
            
                </nav>

            <!-- Desktop search (pas vanaf lg, anders wordt het te krap) -->
            <form action="/search" method="GET" class="hidden lg:block lg:col-span-3">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        placeholder="Waar bent u naar op zoek?"
                        class="w-full rounded-full bg-gray-600/60 px-4 py-2 pr-10 text-sm text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-white/20"
                    >
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m22 21-4.3-4.3m1.8-5.2a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Right actions -->
            <div class="col-span-6 md:col-span-5 lg:col-span-2 flex items-center justify-end gap-4">
    <a href='/telefoonnummer' class="hidden md:inline whitespace-nowrap">0492-534596</a>

    <div class="relative hidden md:block">
        <button
            type="button"
            @click="cartOpen = !cartOpen"
            class="inline-flex w-10 h-10 rounded-full border border-white/40 items-center justify-center hover:bg-white/10"
        >
            <x-bi-cart class="w-5 h-5 text-white" />
        </button>

        <div
            x-show="cartOpen"
            @click.outside="cartOpen = false"
            x-transition
            class="absolute right-0 top-12 w-80 rounded-2xl bg-white text-black shadow-2xl p-4 z-50"
        >
            <h3 class="text-lg font-semibold">Winkelmandje</h3>

            <p class="mt-2 text-sm text-gray-600">
                Er zitten momenteel nog geen producten in je winkelmandje.
            </p>

            <a
                href="/cart"
                class="mt-4 block text-center rounded-full bg-red-600 px-4 py-2 text-white font-medium hover:brightness-110"
            >
                Bekijk winkelmandje
            </a>
        </div>
    </div>

    <!-- Hamburger (mobile) -->
    <button
        type="button"
        @click="open = !open"
        class="md:hidden inline-flex items-center justify-center p-2 rounded-md hover:bg-white/10"
    >
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>
</div>

        <!-- Mobile dropdown menu -->
        <div x-show="open" x-transition class="md:hidden mt-4 space-y-3">
            <a href="/home" class="block font-medium hover:text-gray-300">Home</a>
            <a href="/products" class="block font-medium hover:text-gray-300">Products</a>
            <a href="/diensten" class="block font-medium hover:text-gray-300">Diensten</a>
            <a href="/referenties" class="block font-medium hover:text-gray-300">Referenties</a>
            <a href="/nieuws" class="block font-medium hover:text-gray-300">Nieuws</a>
            <a href="/contact" class="block font-medium hover:text-gray-300">Contact</a>

            <!-- Mobile search -->
            <form action="/search" method="GET" class="pt-3">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        placeholder="Waar bent u naar op zoek?"
                        class="w-full rounded-full bg-gray-800/80 px-4 py-2 pr-10 text-sm placeholder:text-gray-400 outline-none ring-1 ring-white/10 focus:ring-2 focus:ring-white/20"
                    />
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        

    </div>
</header>