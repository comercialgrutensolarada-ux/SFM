<x-admin-layout>
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Service bearbeiten</h1>
        <a href="{{ route('admin.services') }}" class="text-gray-600 hover:text-gray-900 transition">← Zurück</a>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Removed Portuguese fields, kept only German fields -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="slug" class="block text-sm font-semibold text-gray-900 mb-2">Slug *</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $service->slug) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('slug') border-red-500 @enderror">
                    @error('slug') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="order" class="block text-sm font-semibold text-gray-900 mb-2">Reihenfolge</label>
                    <input type="number" id="order" name="order" value="{{ old('order', $service->order) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Beschreibung *</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $service->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="icon" class="block text-sm font-semibold text-gray-900 mb-2">Icon</label>
                    <input type="file" id="icon" name="icon" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @if($service->icon)
                        <img src="{{ $service->icon }}" alt="Icon" class="mt-2 h-12 w-12">
                    @endif
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-900 mb-2">Bild</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @if($service->image)
                        <img src="{{ $service->image }}" alt="Bild" class="mt-2 h-32 w-full object-cover rounded-lg">
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 pt-4">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 border-gray-300">
                <label for="is_active" class="text-sm font-medium text-gray-900">Aktiv</label>
            </div>

            <div class="flex gap-4 pt-6 border-t">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">Service aktualisieren</button>
                <a href="{{ route('admin.services') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium transition">Abbrechen</a>
            </div>
        </form>
    </div>
</x-admin-layout>
