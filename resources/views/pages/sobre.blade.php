<x-app-layout>
    @section('title', 'Über Santos Facility Management - Erfahrung & Kompetenz')

    <x-hero-section
        title="Über Santos Facility Management"
        subtitle="Ihr kompetenter Partner für professionelle Facility Management Lösungen seit über 15 Jahren"
        :images="[
                    '/images/hero-img1.JPEG',
                    '/images/hero-img2.JPEG',
                    '/images/hero-img3.JPEG'
                ]"
        />

    <!-- Company Info -->
    <section class="section section-container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Wer wir sind</h2>
                <p class="text-gray-700 mb-4">
                    Santos Facility Management ist ein modernes, zuverlässiges Unternehmen mit umfassender Erfahrung in der Facility Management Branche. Wir spezialisieren uns auf professionelle Reinigungslösungen und Gebäudewartung für Unternehmen unterschiedlichster Größe und Branchen.
                </p>
                <p class="text-gray-700 mb-4">
                    Gegründet mit dem Ziel, der deutsche Markt mit innovativen und qualitativ hochwertigen Lösungen zu revolutionieren, haben wir uns als vertrauenswürdiger Partner für hunderte von Kunden etabliert.
                </p>
                <p class="text-gray-700">
                    Unsere Stärke liegt in der Kombination aus operativer Exzellenz, kundenorientiertem Service und ständiger Innovation.
                </p>
            </div>

            <div class="bg-gray-100 rounded-xl p-8 h-96 flex items-center justify-center">
                <img src="/placeholder.svg?height=400&width=500" alt="Team" class="w-full h-full object-cover rounded-lg">
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section bg-gray-50 section-container">
        <x-section-header 
            title="Unsere Werte"
            subtitle="Prinzipien die unsere tägliche Arbeit leiten"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <x-card>
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Qualität</h3>
                <p class="text-gray-600">Höchste Standards in jeder Aufgabe, mit präzisem Fokus auf Details und Kundenzufriedenheit.</p>
            </x-card>

            <x-card>
                <div class="text-4xl mb-4">🤝</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Zuverlässigkeit</h3>
                <p class="text-gray-600">Pünktlichkeit, Konsistenz und Vertrauenswürdigkeit sind das Fundament unserer Beziehungen.</p>
            </x-card>

            <x-card>
                <div class="text-4xl mb-4">💡</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Innovation</h3>
                <p class="text-gray-600">Moderne Technologien und kontinuierliche Verbesserungen für bessere Ergebnisse.</p>
            </x-card>

            <x-card>
                <div class="text-4xl mb-4">👥</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Partnerschaft</h3>
                <p class="text-gray-600">Langfristige Beziehungen basierend auf gegenseitigem Respekt und gemeinsamen Zielen.</p>
            </x-card>
        </div>
    </section>

    <!-- Team -->
    <section class="section section-container">
        <x-section-header 
            title="Unser Team"
            subtitle="Erfahrene Fachleute mit Leidenschaft für Exzellenz"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <x-card class="text-center">
                <img src="/placeholder.svg?height=300&width=300" alt="CEO" class="w-full h-64 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-900">João Santos</h3>
                <p class="text-primary-600 font-semibold mb-3">Geschäftsführer</p>
                <p class="text-gray-600">20+ Jahre Erfahrung in Facility Management und Unternehmensführung.</p>
            </x-card>

            <x-card class="text-center">
                <img src="/placeholder.svg?height=300&width=300" alt="Operations" class="w-full h-64 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-900">Maria Silva</h3>
                <p class="text-primary-600 font-semibold mb-3">Operations Manager</p>
                <p class="text-gray-600">Koordination und Optimierung aller Projektabläufe und Kundenbetreuung.</p>
            </x-card>

            <x-card class="text-center">
                <img src="/placeholder.svg?height=300&width=300" alt="Technical" class="w-full h-64 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-900">Klaus Müller</h3>
                <p class="text-primary-600 font-semibold mb-3">Technischer Leiter</p>
                <p class="text-gray-600">Sicherstellung von Qualitätsstandards und technischen Best Practices.</p>
            </x-card>
        </div>
    </section>

    <x-cta-section
        title="Möchten Sie unser Team kennenlernen?"
        button_text="Kontakt aufnehmen"
        button_link="/contato"
    />
</x-app-layout>
