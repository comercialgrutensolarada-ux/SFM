<x-app-layout>
    @section('title', 'Santos Facility Management - Professionelle Gebäudereinigung & Facility Management')
    @section('meta_description', 'Ihr zuverlässiger Partner für Facility Management, Unterhaltsreinigung und Industriereinigung in Deutschland')

    <!-- Hero Section with Auto-Rotating Image Slider -->
    <x-hero-section
        title="Ihr zuverlässiger Partner für Facility Management"
        subtitle="Professionelle Reinigungslösungen und Gebäudewartung für Unternehmen, Industriebetriebe und Hausverwaltungen in ganz Deutschland"
        :images="[
            '/images/hero-img1.JPEG',
            '/images/hero-img2.JPEG',
            '/images/hero-img3.JPEG'
        ]"
        cta_text="Kostenlose Beratung anfordern"
        cta_link="/orcamento"
    />

    <!-- Stats Section -->
    <x-stats-section :stats="[
        ['number' => '15+', 'label' => 'Jahre Erfahrung'],
        ['number' => '500+', 'label' => 'Zufriedene Kunden'],
        ['number' => '100%', 'label' => 'Qualitätsgarantie'],
    ]" />

    <!-- Services Preview -->
    <section class="section section-container">
        <x-section-header 
            title="Unsere Dienstleistungen"
            subtitle="Umfassende Lösungen für alle Ihre Facility-Management-Bedürfnisse"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Unterhaltsreinigung"
                description="Regelmäßige Reinigung und Wartung Ihrer Räumlichkeiten mit professionellen Standards."
                link="/servicos#unterhaltsreinigung"
            />

            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Industriereinigung"
                description="Spezialisierte Reinigung für Industrieanlagen und Produktionsstätten."
                link="/servicos#industriereinigung"
            />

            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Facility Management"
                description="Koordination und Verwaltung aller Facility-Services an einem Ort."
                link="/servicos#facility-management"
            />

            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Büro & Praxisreinigung"
                description="Hochwertige Reinigung für Büros, Ärztliche Praxen und Kanzleien."
                link="/servicos#büroreinigung"
            />

            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Gastronomiereinigung"
                description="Professionelle Reinigung und Hygiene für Restaurants und Gaststätten."
                link="/servicos#gastronomiereinigung"
            />

            <x-service-card
                icon="/placeholder.svg?height=32&width=32"
                title="Sonderreinigungen"
                description="Spezialisierte Reinigungen für besondere Anforderungen und Projekte."
                link="/servicos#sonderreinigungen"
            />
        </div>

        <div class="text-center mt-12">
            <a href="/servicos" class="btn btn-outline">
                Alle Services ansehen
            </a>
        </div>
    </section>

   

    {{-- Added "Como Trabalhamos" section --}}
    <x-how-we-work />

    {{-- Added "Liderança" section --}}
    <x-leadership />

    <!-- Projects Section -->
    <section class="section section-container">
        <x-section-header 
            title="Ausgefuhrt Projekte"
            subtitle="Einblicke in unsere erfolgreichen Kundenprojekte"
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featured_projects ?? [] as $project)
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

        <div class="text-center mt-12">
            <a href="/projetos" class="btn btn-primary">
                Alle Projekte ansehen
            </a>
        </div>
    </section>

    {{-- Added contact form section before CTA --}}
    <section class="section bg-gray-50 section-container">
        <div class="max-w-3xl mx-auto">
            <x-section-header 
                title="Kontaktieren Sie uns"
                subtitle="Senden Sie uns eine Nachricht und wir werden Ihnen schnell antworten"
            />
            @livewire('contact-form')
        </div>
    </section>

    <!-- CTA Section -->
    <x-cta-section
        title="Bereit für professionelles Facility Management?"
        subtitle="Kontaktieren Sie uns noch heute für eine kostenlose Beratung und individuelles Angebot"
        button_text="Kostenlose Beratung anfordern"
        button_link="/orcamento"
    />
</x-app-layout>
