<head>
    @vite('resources/css/app.css')
</head>

<body>
<div class="bg-black text-white">
    <div class="flex items-center p-4 mx-auto max-w-7xl">

        <div class="flex-1">
            <img
                alt="Kornuyt logo"
                class="h-10 w-auto"
                src='kornuyt_logo.webp'
            />
        </div>

        <div class="flex-1 flex justify-center gap-6">
            <a href="/home" class="hover:text-gray-300 font-medium transition-colors duration-200">Home</a>
            <a href="/products" class="hover:text-gray-300 font-medium transition-colors duration-200">Products</a>
            <a href="/contact" class="hover:text-gray-300 font-medium transition-colors duration-200">Contact</a>
            <a href="/categorieen" class="hover:text-gray-300 font-medium transition-colors duration-200">Categorieën</a>
            <a href="/referenties" class="hover:text-gray-300 font-medium transition-colors duration-200">Referenties</a>
        </div>

        <form action="#" method="GET" class="relative">
            <input
                type="text"
                name="q"
                placeholder="Waar bent u naar op zoek?"
                class="w-80 rounded-full bg-gray-600/60 px-4 py-2 pr-10 text-sm text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-white/20"
            >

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

        <div class="flex-1 flex justify-end gap-6 items-center">
            <span>0492-534596</span>

            <div class="w-10 h-10 rounded-full border border-white/40 flex items-center justify-center hover:bg-white/10 transition-colors duration-200 cursor-pointer">
                <x-bi-cart class="w-5 h-5 text-white" />
            </div>
        </div>

    </div>
</div>
</body>
