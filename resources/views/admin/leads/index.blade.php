<x-admin.page title="Contatos recebidos">
    <table class="adm-tbl">
        <thead><tr><th>Quem</th><th>E-mail</th><th>Projeto</th><th>Origem</th><th>Quando</th><th></th></tr></thead>
        <tbody>
            @forelse ($leads as $lead)
                <tr class="{{ $lead->read_at ? '' : 'unread' }}">
                    <td class="first">{{ $lead->name ?: $lead->email }}</td>
                    <td data-l="E-mail">{{ $lead->email }}</td>
                    <td data-l="Projeto">{{ implode(', ', $lead->project_types ?? []) ?: '—' }}</td>
                    <td data-l="Origem">{{ $lead->sourceLabel() }}</td>
                    <td data-l="Quando">{{ $lead->created_at->format('d/m/Y H:i') }}</td>
                    <td class="act"><a href="{{ route('admin.leads.show', $lead) }}">Abrir</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-row" style="color: var(--mute)">Nenhum contato ainda.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-4">{{ $leads->links() }}</div>
</x-admin.page>
