<x-app-layout>
    @section('title', 'Projekte - Santos Facility Management')

   
    <x-hero-section
       title="Unsere Projekte"
        subtitle="Erfolgreiche Kundenprojekte zeigen unsere Fähigkeiten und Commitment zu Qualität"
        :images="[
                    '/images/hero-img1.JPEG',
                    '/images/hero-img2.JPEG',
                    '/images/hero-img3.JPEG'
                ]"
    />

    <section class="section section-container">
        <!-- Filter (optional) -->
        <div class="mb-12 flex flex-wrap gap-3 justify-center">
            <button class="px-6 py-2 rounded-full bg-primary-600 text-white font-semibold">Alle</button>
            <button class="px-6 py-2 rounded-full bg-gray-200 text-gray-900 font-semibold hover:bg-gray-300">Büros</button>
            <button class="px-6 py-2 rounded-full bg-gray-200 text-gray-900 font-semibold hover:bg-gray-300">Industrie</button>
            <button class="px-6 py-2 rounded-full bg-gray-200 text-gray-900 font-semibold hover:bg-gray-300">Gastronomie</button>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects ?? [] as $project)
                <x-project-card
                    image="{{ $project->image ?? '/placeholder.svg?height=300&width=400' }}"
                    title="{{ $project->title }}"
                    location="{{ $project->location }}"
                    category="{{ $project->category }}"
                    link="/projetos/{{ $project->id }}"
                />
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-600">Projekte werden in Kürze hinzugefügt...</p>
                </div>
            @endforelse
        </div>
    </section>

    <x-cta-section
        title="Ihr Projekt ist unser Nächstes"
        button_text="Jetzt anfragen"
        button_link="/orcamento"
    />
</x-app-layout>
