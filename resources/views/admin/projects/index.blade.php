<x-admin-layout>
    @section('header', 'Gerenciar Projetos')

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Projetos</h2>
        <a href="/admin/projects/create" class="btn btn-primary">
            + Novo Projeto
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Título</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Localização</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Serviço</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Destaque</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($projects as $project)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $project->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $project->location }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $project->service?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $project->is_featured ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $project->is_featured ? 'Sim' : 'Não' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $project->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $project->is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="/admin/projects/{{ $project->id }}/edit" class="text-primary-600 hover:text-primary-700 font-semibold text-sm mr-4">Editar</a>
                            <form action="/admin/projects/{{ $project->id }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">Deletar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-600">
                            Nenhum projeto encontrado. <a href="/admin/projects/create" class="text-primary-600 hover:underline">Criar novo</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($projects->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
