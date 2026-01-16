@props(['title', 'subtitle' => null, 'image' => null, 'images' => null, 'cta_text' => null, 'cta_link' => null])

<!-- Rewritten slider with improved Alpine.js data initialization and safer syntax -->
<section class="relative min-h-screen lg:min-h-[600px] overflow-hidden flex items-center justify-center bg-gradient-to-r from-primary-600 to-primary-800"
         x-data="heroSlider()" 
         x-init="init()">

    <!-- Image slider background -->
    @if($images && count($images) > 0)
        <div class="absolute inset-0 z-0">
            <template x-for="(img, index) in images" :key="index">
                <div class="absolute inset-0 transition-opacity duration-1000"
                     :style="{ 'opacity': currentSlide === index ? '1' : '0' }">
                    <img :src="img" alt="Hero Slide" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-0 bg-black/30"></div>
                </div>
            </template>
        </div>
    @elseif($image)
        <div class="absolute inset-0 z-0">
            <img src="{{ $image }}" alt="Hero" class="w-full h-full object-cover object-top">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>
    @else
        <div class="absolute inset-0 z-0"></div>
    @endif

    <!-- Content overlay -->
    <div class="relative z-10 section-container text-center text-white py-20 lg:py-32">
        <h1 class="text-4xl lg:text-5xl font-bold mb-4 text-white text-balance">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-lg lg:text-xl text-gray-100 max-w-3xl mx-auto mb-8 text-balance">{{ $subtitle }}</p>
        @endif
        @if($cta_text && $cta_link)
            <a href="{{ $cta_link }}" class="inline-flex items-center gap-2 bg-white text-primary-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition">
                {{ $cta_text }}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        @endif
    </div>

    <!-- Slide indicators at bottom -->
    @if($images && count($images) > 1)
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex gap-2">
            <template x-for="(img, index) in images" :key="'indicator-' + index">
                <button @click="goToSlide(index)"
                        type="button"
                        class="rounded-full transition-all duration-300"
                        :class="currentSlide === index ? 'bg-white w-8 h-3' : 'bg-white/50 w-3 h-3 hover:bg-white/75'"
                        :aria-label="'Slide ' + (index + 1)"
                        :aria-current="currentSlide === index">
                </button>
            </template>
        </div>
    @endif
</section>

<script>
    function heroSlider() {
        return {
            currentSlide: 0,
            images: @json($images ?? []),
            intervalId: null,
            
            init() {
                if (this.images && this.images.length > 1) {
                    this.startAutoSlide();
                }
            },
            
            startAutoSlide() {
                this.intervalId = setInterval(() => {
                    this.currentSlide = (this.currentSlide + 1) % this.images.length;
                }, 4000);
            },
            
            goToSlide(index) {
                this.currentSlide = index;
                // Restart interval when manually navigating
                clearInterval(this.intervalId);
                this.startAutoSlide();
            },
            
            destroy() {
                if (this.intervalId) {
                    clearInterval(this.intervalId);
                }
            }
        }
    }
</script>
