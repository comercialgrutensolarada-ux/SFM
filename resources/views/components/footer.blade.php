<footer class="bg-gray-900 text-gray-100">
    <div class="section-container py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Empresa -->
            <div>
                <h4 class="text-white font-bold text-lg mb-4">Santos Facility Management</h4>
                <p class="text-gray-400 text-sm mb-4">Soluções profissionais em gestão de instalações e serviços de limpeza para empresas em toda a Alemanha.</p>
                <div class="flex gap-4">
                    <a href="tel:+49123456789" class="text-gray-400 hover:text-primary-400 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.058.319.23.635.484.919.312.339.825.645 1.599.645.774 0 1.287-.306 1.599-.645.254-.284.426-.6.484-.919l-1.548-.773a1 1 0 01-.54-1.06l.74-4.435A1 1 0 0110.153 2h2.153a1 1 0 011 1v2a1 1 0 11-2 0V4h-1v2a1 1 0 11-2 0V4H5v2a1 1 0 11-2 0V3z"/>
                        </svg>
                    </a>
                    <a href="mailto:info@santos-fm.de" class="text-gray-400 hover:text-primary-400 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Links Rápidos -->
            <div>
                <h5 class="text-white font-semibold mb-4">{{ __('Links Rápidos') }}</h5>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-primary-400 transition">{{ __('Início') }}</a></li>
                    <li><a href="/sobre" class="hover:text-primary-400 transition">{{ __('Sobre Nós') }}</a></li>
                    <li><a href="/servicos" class="hover:text-primary-400 transition">{{ __('Serviços') }}</a></li>
                    <li><a href="/projetos" class="hover:text-primary-400 transition">{{ __('Projetos') }}</a></li>
                    <li><a href="/contato" class="hover:text-primary-400 transition">{{ __('Contacto') }}</a></li>
                </ul>
            </div>

            <!-- Serviços -->
            <div>
                <h5 class="text-white font-semibold mb-4">{{ __('Serviços') }}</h5>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="/servicos#limpeza" class="hover:text-primary-400 transition">{{ __('Limpeza Profissional') }}</a></li>
                    <li><a href="/servicos#facility" class="hover:text-primary-400 transition">{{ __('Facility Management') }}</a></li>
                    <li><a href="/servicos#manutencao" class="hover:text-primary-400 transition">{{ __('Manutenção') }}</a></li>
                    <li><a href="/orcamento" class="hover:text-primary-400 transition">{{ __('Solicitar Orçamento') }}</a></li>
                </ul>
            </div>

            <!-- Contacto -->
            <div>
                <h5 class="text-white font-semibold mb-4">{{ __('Contacte-nos') }}</h5>
                <div class="space-y-3 text-sm text-gray-400">
                    <div>
                        <p class="font-semibold text-gray-300">{{ __('Telefone') }}</p>
                        <a href="tel:+49123456789" class="hover:text-primary-400 transition">+49 123 456 789</a>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-300">{{ __('Email') }}</p>
                        <a href="mailto:info@santos-fm.de" class="hover:text-primary-400 transition">info@santos-fm.de</a>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-300">{{ __('Horário') }}</p>
                        <p>{{ __('Seg-Sex: 08:00 - 18:00') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-400">
            <p>&copy; 2026 Santos Facility Management UG. {{ __('Todos os direitos reservados.') }}</p>
            <div class="flex gap-6">
                <a href="/impressum" class="hover:text-primary-400 transition">{{ __('Impressum') }}</a>
                <a href="/datenschutz" class="hover:text-primary-400 transition">{{ __('Datenschutz') }}</a>
                <a href="/cookies" class="hover:text-primary-400 transition">{{ __('Cookies') }}</a>
            </div>
        </div>
    </div>
</footer>
