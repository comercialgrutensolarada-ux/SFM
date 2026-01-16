<x-admin-layout>
    @section('header', 'Contactos Recebidos')

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Nome</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Telefone</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Assunto</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Data</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($contacts as $contact)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $contact->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <a href="mailto:{{ $contact->email }}" class="text-primary-600 hover:underline">{{ $contact->email }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <a href="tel:{{ $contact->phone }}" class="text-primary-600 hover:underline">{{ $contact->phone }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $contact->subject }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $contact->status === 'new' ? 'bg-blue-100 text-blue-800' : ($contact->status === 'read' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($contact->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button onclick="showMessage('{{ addslashes($contact->message) }}')" class="text-primary-600 hover:text-primary-700 font-semibold text-sm">Ver</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                            Nenhum contacto encontrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($contacts->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>

    <!-- Modal para ver mensagem -->
    <div id="messageModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Mensagem Completa</h3>
            <div id="messageContent" class="bg-gray-50 p-4 rounded-lg mb-6 text-gray-700 max-h-96 overflow-y-auto"></div>
            <button onclick="closeMessage()" class="btn btn-secondary">Fechar</button>
        </div>
    </div>

    <script>
        function showMessage(message) {
            document.getElementById('messageContent').textContent = message;
            document.getElementById('messageModal').classList.remove('hidden');
        }
        
        function closeMessage() {
            document.getElementById('messageModal').classList.add('hidden');
        }
    </script>
</x-admin-layout>
