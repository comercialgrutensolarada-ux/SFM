<x-admin-layout>
    @section('header', 'Gerenciar Serviços')

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Serviços</h2>
        <a href="/admin/services/create" class="btn btn-primary">
            + Novo Serviço
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nome</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Slug</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Ordem</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($services as $service)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $service->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $service->slug }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $service->is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $service->order }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="/admin/services/{{ $service->id }}/edit" class="text-primary-600 hover:text-primary-700 font-semibold text-sm mr-4">Editar</a>
                            <form action="/admin/services/{{ $service->id }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">Deletar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-600">
                            Nenhum serviço encontrado. <a href="/admin/services/create" class="text-primary-600 hover:underline">Criar novo</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($services->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
