<x-admin.page title="Contato">
    <dl class="grid grid-cols-1 sm:grid-cols-[140px_1fr] gap-x-4 gap-y-1 sm:gap-y-4 text-base max-w-2xl">
        <dt class="text-gray-500 mt-3 sm:mt-0">Nome</dt><dd>{{ $lead->name ?: '—' }}</dd>
        <dt class="text-gray-500 mt-3 sm:mt-0">E-mail</dt><dd><a href="mailto:{{ $lead->email }}" class="text-indigo-600 font-semibold">{{ $lead->email }}</a></dd>
        <dt class="text-gray-500 mt-3 sm:mt-0">Projeto</dt><dd>{{ implode(', ', $lead->project_types ?? []) ?: '—' }}</dd>
        <dt class="text-gray-500 mt-3 sm:mt-0">Origem</dt><dd>{{ $lead->sourceLabel() }}</dd>
        <dt class="text-gray-500 mt-3 sm:mt-0">Recebido em</dt><dd>{{ $lead->created_at->format('d/m/Y H:i') }}</dd>
        <dt class="text-gray-500 mt-3 sm:mt-0">Mensagem</dt><dd class="whitespace-pre-line">{{ $lead->message ?: '—' }}</dd>
    </dl>
    <div class="mt-8 flex flex-wrap gap-3 items-center">
        <a href="mailto:{{ $lead->email }}" class="adm-btn"><x-icon name="send" /> Responder por e-mail</a>
        <a href="{{ route('admin.leads.index') }}" class="adm-btn ghost">← Voltar</a>
        <x-admin.delete :action="route('admin.leads.destroy', $lead)" confirm="Remover este contato?" />
    </div>
</x-admin.page>
