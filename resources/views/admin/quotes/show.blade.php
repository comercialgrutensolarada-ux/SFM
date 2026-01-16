<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Angebotsanfrage Details</h1>
        <a href="{{ route('admin.quotes') }}" class="text-gray-600 hover:text-gray-900 transition">← Zurück</a>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-8 max-w-3xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Unternehmensname</h2>
                <p class="text-xl text-gray-900">{{ $quote->company_name }}</p>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Kontaktperson</h2>
                <p class="text-xl text-gray-900">{{ $quote->contact_name }}</p>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">E-Mail</h2>
                <p class="text-xl"><a href="mailto:{{ $quote->email }}" class="text-primary-600 hover:underline">{{ $quote->email }}</a></p>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Telefon</h2>
                <p class="text-xl"><a href="tel:{{ $quote->phone }}" class="text-primary-600 hover:underline">{{ $quote->phone }}</a></p>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Service</h2>
                <p class="text-xl text-gray-900">{{ $quote->service->name ?? 'Nicht spezifiziert' }}</p>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Status</h2>
                <span class="px-3 py-1 rounded-full text-sm font-semibold 
                    {{ $quote->status === 'new' ? 'bg-blue-100 text-blue-800' : 
                       ($quote->status === 'quoted' ? 'bg-yellow-100 text-yellow-800' : 
                       ($quote->status === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                    {{ ucfirst($quote->status) }}
                </span>
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-600 mb-2">Eingegangen am</h2>
                <p class="text-xl text-gray-900">{{ $quote->created_at->format('d.m.Y H:i') }}</p>
            </div>
        </div>

        <div class="border-t pt-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Beschreibung/Anforderungen</h2>
            <p class="text-gray-700 whitespace-pre-wrap">{{ $quote->description }}</p>
        </div>

        <div class="border-t mt-8 pt-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">IP-Adresse</h2>
            <p class="text-gray-700 font-mono">{{ $quote->ip_address }}</p>
        </div>

        <div class="flex gap-4 mt-8 pt-8 border-t">
            <a href="mailto:{{ $quote->email }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">E-Mail beantworten</a>
            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $quote->phone) }}" target="_blank" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium transition">WhatsApp</a>
            <a href="{{ route('admin.quotes') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Zurück zur Liste</a>
        </div>
    </div>
</x-admin-layout>
