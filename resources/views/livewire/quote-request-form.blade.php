<div class="w-full">
    @if($submitted)
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800">
            <div class="flex gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="font-semibold">Anfrage erfolgreich eingereicht!</p>
                    <p class="text-sm mt-1">Vielen Dank! Wir werden Ihre Anfrage prüfen und Ihnen schnellstmöglich ein Angebot zukommen lassen.</p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="submit" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Company Name -->
            <div>
                <label for="company_name" class="block text-sm font-semibold text-gray-900 mb-2">
                    {{ __('Unternehmensname') }} *
                </label>
                <input 
                    type="text" 
                    id="company_name"
                    wire:model="company_name" 
                    placeholder="Ihr Unternehmen"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('company_name') border-red-500 @enderror"
                >
                @error('company_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contact Name -->
            <div>
                <label for="contact_name" class="block text-sm font-semibold text-gray-900 mb-2">
                    {{ __('Kontaktperson') }} *
                </label>
                <input 
                    type="text" 
                    id="contact_name"
                    wire:model="contact_name" 
                    placeholder="Vollständiger Name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('contact_name') border-red-500 @enderror"
                >
                @error('contact_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                    {{ __('E-Mail') }} *
                </label>
                <input 
                    type="email" 
                    id="email"
                    wire:model="email" 
                    placeholder="info@unternehmen.de"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                >
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">
                    {{ __('Telefon') }} *
                </label>
                <input 
                    type="tel" 
                    id="phone"
                    wire:model="phone" 
                    placeholder="+49 123 456789"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('phone') border-red-500 @enderror"
                >
                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Service Type -->
            <div class="md:col-span-2">
                <label for="service_id" class="block text-sm font-semibold text-gray-900 mb-2">
                    {{ __('Art der Services') }} *
                </label>
                <select 
                    id="service_id"
                    wire:model="service_id"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('service_id') border-red-500 @enderror"
                >
                    <option value="">-- Bitte wählen --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                    @endforeach
                </select>
                @error('service_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('Weitere Details / Besonderheiten') }}
            </label>
            <textarea 
                id="description"
                wire:model="description" 
                placeholder="Beschreiben Sie Ihre speziellen Anforderungen..."
                rows="4"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
            ></textarea>
        </div>

        <!-- GDPR Consent -->
        <div class="flex items-start gap-3">
            <input 
                type="checkbox" 
                id="consent" 
                required
                class="mt-1 w-4 h-4 border-gray-300 rounded text-blue-600 focus:ring-blue-500"
            >
            <label for="consent" class="text-sm text-gray-700">
                Ich akzeptiere die <a href="/datenschutz" class="text-blue-600 hover:underline">Datenschutzerklärung</a> und <a href="/termos" class="text-blue-600 hover:underline">Nutzungsbedingungen</a>.
            </label>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit"
            wire:loading.attr="disabled"
            class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition disabled:opacity-50"
        >
            <span wire:loading.remove>{{ __('Anfrage absenden') }}</span>
            <span wire:loading>Wird verarbeitet...</span>
        </button>
    </form>
</div>
