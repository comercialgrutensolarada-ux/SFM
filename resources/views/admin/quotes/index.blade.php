<x-admin-layout>
    @section('header', 'Solicitações de Orçamento')

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Empresa</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Contacto</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Serviço</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Data</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($quotes as $quote)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $quote->company_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $quote->contact_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <a href="mailto:{{ $quote->email }}" class="text-primary-600 hover:underline">{{ $quote->email }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ ucfirst($quote->service_type) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $quote->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $quote->status === 'new' ? 'bg-blue-100 text-blue-800' : 
                                   ($quote->status === 'quoted' ? 'bg-yellow-100 text-yellow-800' : 
                                   ($quote->status === 'accepted' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                                {{ ucfirst($quote->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button onclick="showQuote({{ $quote->id }})" class="text-primary-600 hover:text-primary-700 font-semibold text-sm">Ver Detalhes</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                            Nenhuma solicitação de orçamento encontrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($quotes->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $quotes->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
