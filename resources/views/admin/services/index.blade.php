<x-admin.page title="Serviços" :action="route('admin.services.create')" action-label="Novo serviço">
    <table class="adm-tbl">
        <thead><tr><th>Seção</th><th>Ícone</th><th>Título</th><th>Descrição</th><th></th></tr></thead>
        <tbody>
            @foreach ($services as $s)
                <tr>
                    <td data-l="Seção">{{ $s->category === 'dev' ? 'Desenvolvimento' : 'Design' }}</td>
                    <td data-l="Ícone"><x-icon :name="$s->icon" class="w-6 h-6" style="color: var(--or)" /></td>
                    <td class="first">{{ $s->title }}</td>
                    <td data-l="Descrição">{{ $s->description }}</td>
                    <td class="act"><a href="{{ route('admin.services.edit', $s) }}">Editar</a><x-admin.delete :action="route('admin.services.destroy', $s)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
