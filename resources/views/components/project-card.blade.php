@props(['image', 'title', 'location', 'category', 'link' => null])

<x-card class="overflow-hidden">
    @if($image)
        <div class="relative h-48 mb-4 -m-6 mb-4">
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover">
            <div class="absolute top-4 right-4">
                <span class="bg-primary-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $category }}
                </span>
            </div>
        </div>
    @endif

    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $title }}</h3>
    
    <div class="flex items-center gap-2 text-gray-600 mb-4">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
        </svg>
        <span>{{ $location }}</span>
    </div>

    @if($link)
        <a href="{{ $link }}" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-semibold">
            {{ __('Ver Detalhes') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    @endif
</x-card>
