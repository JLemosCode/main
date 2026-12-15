<x-admin.page title="Contato">
    <dl class="grid grid-cols-[140px_1fr] gap-y-3 text-sm max-w-2xl">
        <dt class="text-gray-500">Nome</dt><dd>{{ $lead->name ?: '—' }}</dd>
        <dt class="text-gray-500">E-mail</dt><dd><a href="mailto:{{ $lead->email }}" class="text-indigo-600">{{ $lead->email }}</a></dd>
        <dt class="text-gray-500">Projeto</dt><dd>{{ implode(', ', $lead->project_types ?? []) ?: '—' }}</dd>
        <dt class="text-gray-500">Origem</dt><dd>{{ $lead->source === 'dm' ? 'Conversa no DM' : 'Formulário de contato' }}</dd>
        <dt class="text-gray-500">Recebido em</dt><dd>{{ $lead->created_at->format('d/m/Y H:i') }}</dd>
        <dt class="text-gray-500">Mensagem</dt><dd class="whitespace-pre-line">{{ $lead->message ?: '—' }}</dd>
    </dl>
    <div class="mt-8 flex gap-4 items-center">
        <a href="{{ route('admin.leads.index') }}" class="text-sm text-gray-600 hover:underline">← Voltar</a>
        <x-admin.delete :action="route('admin.leads.destroy', $lead)" confirm="Remover este contato?" />
    </div>
</x-admin.page>
