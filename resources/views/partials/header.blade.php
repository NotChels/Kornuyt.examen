<header class="bg-black text-white sticky top-0 z-50">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center gap-6 py-4">
            <!-- Logo -->
            <div class="flex-1">
                <a href="/home" class="inline-flex items-center">
                    <img alt="Kornuyt logo" class="h-10 w-auto" src="{{ asset('kornuyt_logo.webp') }}">
                </a>
            </div>

            <!-- Nav -->
            <nav class="hidden lg:flex flex-1 justify-center gap-6">
                <a href="/home" class="hover:text-gray-300 font-medium transition-colors duration-200">Home</a>
                <a href="/products" class="hover:text-gray-300 font-medium transition-colors duration-200">Products</a>
                <a href="/contact" class="hover:text-gray-300 font-medium transition-colors duration-200">Contact</a>
                <a href="/categorieen" class="hover:text-gray-300 font-medium transition-colors duration-200">Categorieën</a>
                <a href="/referenties" class="hover:text-gray-300 font-medium transition-colors duration-200">Referenties</a>
            </nav>

            <!-- Search desktop -->
            <form action="#" method="GET" class="relative hidden md:block">
                <input
                    type="text"
                    name="q"
                    placeholder="Waar bent u naar op zoek?"
                    class="w-80 rounded-full bg-gray-600/60 px-4 py-2 pr-10 text-sm text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-white/20"
                >
                <!-- Cart -->
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="2"
                         stroke="currentColor"
                         class="h-5 w-5 text-white/80">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m22 21-4.3-4.3m1.8-5.2a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </button>
            </form>

            <!-- Phone desktop -->
            <div class="flex-1 flex justify-end gap-6 items-center">
                <span class="hidden sm:inline">0492-534596</span>

                <button type="button"
                    class="w-10 h-10 rounded-full border border-white/40 flex items-center justify-center hover:bg-white/10 transition-colors duration-200">
                    <x-bi-cart class="w-5 h-5 text-white" />
                </button>
            </div>
        </div>

    <div class='pb-4 lg:hidden'>
        <form action='/search' method='GET'>
            <div class='relative'>
                <input
                type='text'
                name='q'
                placeholder='Waar bent u naar opzoek?'
                class='w-full rounded-full bg-gray-800/80 px-4 py-2 pr-10 text-sm placeholder:text-gray-400 outline-none ring-1 ring-white/10 focus:ring-2 focus:ring-white/20'
                />
                <button type='submit' class='absolute right-3 top-1/2 -translate-y-1/2text-gray-300 hover:text-white'>
                    <svg xmlns='https://www.w3.org/2000/svg' class='h-4 w-4' fill='none'viewbox='0 0 24 24' stroke='currentColor'>
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l -4.3-4.3m1.8-5.2a7 7 0 11-14 0 7 7 0 0114 0z' />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>     
</header>