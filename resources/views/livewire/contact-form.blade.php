<div class="w-full">
    @if($submitted)
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800">
            <div class="flex gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="font-semibold">Nachricht erfolgreich gesendet!</p>
                    <p class="text-sm mt-1">Vielen Dank für Ihre Kontaktaufnahme. Wir werden uns in Kürze bei Ihnen melden.</p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="submit" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('Vollständiger Name') }} *
            </label>
            <input 
                type="text" 
                id="name"
                wire:model="name" 
                placeholder="João Santos"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('name') border-red-500 @enderror"
            >
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('E-Mail Adresse') }} *
            </label>
            <input 
                type="email" 
                id="email"
                wire:model="email" 
                placeholder="seu.email@empresa.de"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
            >
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('Telefonnummer') }} *
            </label>
            <input 
                type="tel" 
                id="phone"
                wire:model="phone" 
                placeholder="+49 123 456789"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('phone') border-red-500 @enderror"
            >
            @error('phone')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Subject -->
        <div>
            <label for="subject" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('Betreff') }} *
            </label>
            <input 
                type="text" 
                id="subject"
                wire:model="subject" 
                placeholder="Anfrage zu Services"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition @error('subject') border-red-500 @enderror"
            >
            @error('subject')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Message -->
        <div>
            <label for="message" class="block text-sm font-semibold text-gray-900 mb-2">
                {{ __('Nachricht') }} *
            </label>
            <textarea 
                id="message"
                wire:model="message" 
                placeholder="Ihre Nachricht hier..."
                rows="6"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition resize-none @error('message') border-red-500 @enderror"
            ></textarea>
            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- GDPR Consent -->
        <div class="flex items-start gap-3">
            <input 
                type="checkbox" 
                id="consent" 
                required
                class="mt-1 w-4 h-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
            >
            <label for="consent" class="text-sm text-gray-700">
                Ich akzeptiere die <a href="/datenschutz" class="text-primary-600 hover:underline">Datenschutzerklärung</a> und stimme zu, dass meine Daten für die Bearbeitung meiner Anfrage verwendet werden.
            </label>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit"
            wire:loading.attr="disabled"
            class="w-full btn btn-primary disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span wire:loading.remove>{{ __('Nachricht senden') }}</span>
            <span wire:loading class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ __('Wird gesendet...') }}
            </span>
        </button>
    </form>
</div>
