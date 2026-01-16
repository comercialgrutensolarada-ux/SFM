@props(['title', 'subtitle' => null, 'align' => 'center'])

<div class="text-{{ $align }} mb-12">
    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-3">
        {!! $title !!}
    </h2>
    @if($subtitle)
        <p class="text-lg text-gray-600 max-w-2xl {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
