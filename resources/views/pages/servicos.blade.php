<x-app-layout>
    @section('title', 'Services - Santos Facility Management')

    <x-hero-section
        title="Unsere Dienstleistungen"
        subtitle="Umfassende und professionelle Lösungen für alle Ihre Facility Management Bedürfnisse"
        :images="[
                    '/images/hero-img1.JPEG',
                    '/images/hero-img2.JPEG',
                    '/images/hero-img3.JPEG'
                ]"
    />

    <section class="section section-container">
        <!-- CHANGE: Loop through services from database instead of hardcoded content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            @forelse($services as $service)
                <div class="space-y-6" data-aos="fade-up">
                    @if($service->image)
                        <img src="{{ $service->image }}" alt="{{ $service->name }}" class="w-full rounded-xl mb-6 h-96 object-cover">
                    @else
                        <img src="/placeholder.svg?height=400&width=500" alt="{{ $service->name }}" class="w-full rounded-xl mb-6">
                    @endif
                    
                    <h2 class="text-3xl font-bold text-gray-900">{{ $service->name }}</h2>
                    <p class="text-gray-700">{{ $service->description }}</p>
                    <a href="/orcamento?service={{ $service->id }}" class="btn btn-primary inline-block">Angebot anfordern</a>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-600 text-lg">Keine Services verfügbar</p>
                </div>
            @endforelse
        </div>
    </section>

    <x-cta-section
        title="Benötigen Sie ein maßgeschneidertes Service-Paket?"
        button_text="Kostenlose Beratung anfordern"
        button_link="/orcamento"
    />
</x-app-layout>
