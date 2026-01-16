<x-app-layout>
    @section('title', 'Kontakt - Santos Facility Management')

    
       <x-hero-section
            title="Kontaktieren Sie uns"
            subtitle="Wir freuen uns auf Ihre Anfrage und beantworten gerne alle Ihre Fragen" 
            :images="[
                    '/images/hero-img1.JPEG',
                    '/images/hero-img2.JPEG',
                    '/images/hero-img3.JPEG'
                ]"
        />

    <section class="section section-container">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Contact Info -->
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Direktkontakt</h3>
                
                <div class="space-y-6">
                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Telefon</p>
                        <a href="tel:+49123456789" class="text-primary-600 hover:text-primary-700 text-lg font-semibold">
                            +49 123 456 789
                        </a>
                    </div>

                    <div>
                        <p class="text-gray-600 font-semibold mb-1">E-Mail</p>
                        <a href="mailto:info@santos-fm.de" class="text-primary-600 hover:text-primary-700 text-lg font-semibold">
                            info@santos-fm.de
                        </a>
                    </div>

                    <div>
                        <p class="text-gray-600 font-semibold mb-1">WhatsApp</p>
                        <a href="https://wa.me/49123456789" target="_blank" class="text-primary-600 hover:text-primary-700 text-lg font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.781 1.149c-1.488.774-2.982 1.924-4.123 3.325-1.142 1.401-2.076 3.06-2.514 4.71-.437 1.65-.3 3.497.384 5.092.685 1.595 1.927 2.913 3.568 3.567 1.64.653 3.453.78 5.063.tackHandler-.032.006-.063.009-.095.009 2.905 0 5.597-1.246 7.478-3.276s3.097-4.961 3.097-8.15c0-2.19-.748-4.29-2.212-6.053-1.464-1.764-3.537-2.972-5.8-3.276"/>
                            </svg>
                            +49 123 456 789
                        </a>
                    </div>

                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Geschäftszeiten</p>
                        <p class="text-gray-700">Montag - Freitag: 08:00 - 18:00</p>
                        <p class="text-gray-700">Samstag: 09:00 - 13:00</p>
                        <p class="text-gray-700">Sonntag: Geschlossen</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Nachricht senden</h3>
                @livewire('contact-form')
            </div>
        </div>

        <!-- Map -->
        <div class="bg-gray-200 rounded-xl overflow-hidden h-96">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2540.0797916333826!2d7.4474!3d51.4556!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTHCsDI3JzIwLjEiTiA3wrA0NScyNy4zIkU!5e0!3m2!1sde!2sde!4v1234567890"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>
</x-app-layout>
