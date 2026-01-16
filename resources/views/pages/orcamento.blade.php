<x-app-layout>
    @section('title', 'Kostenlose Angebotsanfrage - Santos Facility Management')

    <x-hero-section
        title="Kostenlose Angebotsanfrage"
        subtitle="Füllen Sie das Formular aus und erhalten Sie ein individuelles Angebot für Ihre Anforderungen"
        :images="[
                    '/images/hero-img1.JPEG',
                    '/images/hero-img2.JPEG',
                    '/images/hero-img3.JPEG'
                ]"
    />

    <section class="section section-container">
        <div class="max-w-3xl mx-auto">
            <div class="bg-gray-50 rounded-xl p-8 lg:p-12 mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Ihre Anfrage</h2>
                @livewire('quote-request-form')
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-card class="text-center">
                    <div class="text-4xl mb-3">⚡</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Schnelle Bearbeitung</h3>
                    <p class="text-gray-600 text-sm">Wir bearbeiten Ihre Anfrage innerhalb von 24 Stunden.</p>
                </x-card>

                <x-card class="text-center">
                    <div class="text-4xl mb-3">💰</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Kostenlos</h3>
                    <p class="text-gray-600 text-sm">Vollständig kostenlos und unverbindlich mit keine versteckten Gebühren.</p>
                </x-card>

                <x-card class="text-center">
                    <div class="text-4xl mb-3">📊</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Individuell</h3>
                    <p class="text-gray-600 text-sm">Maßgeschneiderte Lösungen für Ihre spezifischen Bedürfnisse.</p>
                </x-card>
            </div>
        </div>
    </section>
</x-app-layout>
