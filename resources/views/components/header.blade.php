<header 
    x-data="{ scrolled: false }" 
    @scroll.window="scrolled = (window.pageYOffset > 50)"
    :class="scrolled ? 'bg-white shadow-md py-4' : 'bg-transparent py-6'"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-300"
>
    <nav class="section-container flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-lg">S</span>
            </div>
            <span :class="scrolled ? 'text-gray-900' : 'text-white'" class="hidden sm:inline font-bold transition-colors">
                Santos FM
            </span>
        </a>

        <div class="hidden md:flex items-center gap-8">
            @php $navItems = [
                ['label' => 'Início', 'link' => '/'],
                ['label' => 'Sobre', 'link' => '/sobre'],
                ['label' => 'Serviços', 'link' => '/servicos'],
                ['label' => 'Projetos', 'link' => '/projetos'],
                ['label' => 'Contacto', 'link' => '/contato'],
            ]; @endphp

            @foreach($navItems as $item)
                <a href="{{ $item['link'] }}" 
                   :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white hover:text-gray-200'"
                   class="font-medium transition-colors duration-300">
                    {{ __($item['label']) }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-4">
            <a href="/orcamento" class="btn btn-primary text-sm lg:text-base hover:text-gray-800">
                {{ __('Angebot anfordern') }}
            </a>
            
            <button id="mobile-menu-toggle" :class="scrolled ? 'text-gray-900' : 'text-white'" class="md:hidden p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>


    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="hidden md:hidden bg-gray-50 border-t border-gray-200">
        <div class="section-container py-4 flex flex-col gap-4">
            <a href="/" class="text-gray-700 hover:text-primary-600 font-medium">Início</a>
            <a href="/sobre" class="text-gray-700 hover:text-primary-600 font-medium">Sobre</a>
            <a href="/servicos" class="text-gray-700 hover:text-primary-600 font-medium">Serviços</a>
            <a href="/projetos" class="text-gray-700 hover:text-primary-600 font-medium">Projetos</a>
            <a href="/contato" class="text-gray-700 hover:text-primary-600 font-medium">Contacto</a>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-toggle').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
