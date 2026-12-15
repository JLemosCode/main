<x-admin.page title="Contatos recebidos">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Quem</th><th>E-mail</th><th>Projeto</th><th>Origem</th><th>Quando</th><th></th></tr></thead>
        <tbody>
            @forelse ($leads as $lead)
                <tr class="border-b {{ $lead->read_at ? '' : 'font-semibold' }}">
                    <td class="py-2">{{ $lead->name ?: '—' }}</td>
                    <td>{{ $lead->email }}</td>
                    <td>{{ implode(', ', $lead->project_types ?? []) }}</td>
                    <td>{{ $lead->source === 'dm' ? 'DM' : 'Formulário' }}</td>
                    <td class="text-gray-500">{{ $lead->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-right"><a href="{{ route('admin.leads.show', $lead) }}" class="text-indigo-600 hover:underline">Abrir</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-gray-500">Nenhum contato ainda.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $leads->links() }}</div>
</x-admin.page>
