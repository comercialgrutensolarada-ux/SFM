@props(['icon', 'title', 'description', 'link' => null])

<x-card class="text-center">
    @if($icon)
        <div class="mb-4 inline-flex items-center justify-center w-16 h-16 bg-primary-100 rounded-lg">
            <img src="{{ $icon }}" alt="{{ $title }}" class="w-8 h-8">
        </div>
    @endif
    
    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $title }}</h3>
    <p class="text-gray-600 mb-4">{{ $description }}</p>
    
    @if($link)
        <a href="{{ $link }}" class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700 font-semibold">
            {{ __('Saber Mais') }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    @endif
</x-card>
