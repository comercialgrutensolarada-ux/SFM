{{-- Como Trabalhamos Section --}}
<section class="section section-container">
    <x-section-header 
        title="Como Trabalhamos"
        subtitle="Strukturierter Prozess mit außergewöhnlichen Ergebnissen in jedem Projekt"
    />

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mt-12">
        {{-- Step 1 --}}
        <div 
            class="group bg-white rounded-lg p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-center"
            data-aos="fade-up"
            data-aos-delay="0"
        >
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors">
                <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-4xl font-bold text-primary-600 mb-3">1</h3>
            <h4 class="text-xl font-bold text-gray-900 mb-3">Erstkontakt</h4>
            <p class="text-gray-700">Wir empfangen Ihre Anfrage und analysieren Ihre Anforderungen.</p>
        </div>

        {{-- Step 2 --}}
        <div 
            class="group bg-white rounded-lg p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-center"
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors">
                <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-4xl font-bold text-primary-600 mb-3">2</h3>
            <h4 class="text-xl font-bold text-gray-900 mb-3">Technische Inspektion</h4>
            <p class="text-gray-700">Vollständige technische Bewertung vor Ort.</p>
        </div>

        {{-- Step 3 --}}
        <div 
            class="group bg-white rounded-lg p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-center"
            data-aos="fade-up"
            data-aos-delay="200"
        >
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors">
                <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-4xl font-bold text-primary-600 mb-3">3</h3>
            <h4 class="text-xl font-bold text-gray-900 mb-3">Angebot</h4>
            <p class="text-gray-700">Personalisierte Lösung mit detailliertem Angebot.</p>
        </div>

        {{-- Step 4 --}}
        <div 
            class="group bg-white rounded-lg p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-center"
            data-aos="fade-up"
            data-aos-delay="300"
        >
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors">
                <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <h3 class="text-4xl font-bold text-primary-600 mb-3">4</h3>
            <h4 class="text-xl font-bold text-gray-900 mb-3">Installation</h4>
            <p class="text-gray-700">Professionelle Ausführung mit voller Garantie.</p>
        </div>

        {{-- Step 5 --}}
        <div 
            class="group bg-white rounded-lg p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-center"
            data-aos="fade-up"
            data-aos-delay="400"
        >
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary-600 transition-colors">
                <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h3 class="text-4xl font-bold text-primary-600 mb-3">5</h3>
            <h4 class="text-xl font-bold text-gray-900 mb-3">Support</h4>
            <p class="text-gray-700">Wartung und kontinuierliche Unterstützung.</p>
        </div>
    </div>
</section>
