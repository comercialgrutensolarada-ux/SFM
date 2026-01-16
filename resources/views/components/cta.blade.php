@props(['title', 'subtitle' => null, 'button_text', 'button_link'])

<section class="section bg-primary-600">
    <div class="section-container text-center text-white">
        <h2 class="text-3xl lg:text-4xl font-bold mb-3">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-lg text-primary-100 max-w-2xl mx-auto mb-8">{{ $subtitle }}</p>
        @endif
        <a href="{{ $button_link }}" class="inline-flex items-center gap-2 bg-white text-primary-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition">
            {{ $button_text }}
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
    </div>
</section>