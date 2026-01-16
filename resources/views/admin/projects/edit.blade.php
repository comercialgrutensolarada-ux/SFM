<x-admin-layout>
    @section('header', 'Projekt bearbeiten')

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <form action="/admin/projects/{{ $project->id }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- CHANGE: Removed Portuguese title, kept only German -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">Titel (Deutsch) *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- CHANGE: Removed Portuguese location, kept only German -->
            <div>
                <label for="location" class="block text-sm font-semibold text-gray-900 mb-2">Standort (Deutsch) *</label>
                <input type="text" id="location" name="location" value="{{ old('location', $project->location) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('location') border-red-500 @enderror">
                @error('location') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-900 mb-2">Kategorie *</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $project->category) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('category') border-red-500 @enderror">
                    @error('category') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="service_id" class="block text-sm font-semibold text-gray-900 mb-2">Service</label>
                    <select id="service_id" name="service_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                        <option value="">-- Wählen Sie --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ old('service_id', $project->service_id) == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- CHANGE: Removed Portuguese description, kept only German -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Beschreibung (Deutsch) *</label>
                <textarea id="description" name="description" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('description') border-red-500 @enderror">{{ old('description', $project->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-gray-900 mb-2">Projektbild</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                @if($project->image)
                    <img src="{{ $project->image }}" alt="Projekt" class="mt-2 h-40 w-full object-cover rounded-lg">
                @endif
            </div>

            <div>
                <label for="order" class="block text-sm font-semibold text-gray-900 mb-2">Reihenfolge</label>
                <input type="number" id="order" name="order" value="{{ old('order', $project->order) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="space-y-3">
                <div class="flex items-center">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }} class="w-4 h-4 rounded text-primary-600">
                    <label for="is_featured" class="ml-2 text-sm text-gray-900">Auf Homepage hervorgehoben</label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-primary-600">
                    <label for="is_active" class="ml-2 text-sm text-gray-900">Aktiv</label>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="btn btn-primary">Projekt aktualisieren</button>
                <a href="/admin/projects" class="btn btn-secondary">Abbrechen</a>
            </div>
        </form>
    </div>
</x-admin-layout>
