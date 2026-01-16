@props(['stats'])

<section class="section bg-gray-50">
    <div class="section-container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($stats as $stat)
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-bold text-primary-600 mb-2">
                        {{ $stat['number'] }}
                    </div>
                    <p class="text-gray-700 font-semibold">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
