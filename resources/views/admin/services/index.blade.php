<x-admin.page title="Serviços" :action="route('admin.services.create')" action-label="Novo serviço">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Seção</th><th>Ícone</th><th>Título</th><th>Descrição</th><th></th></tr></thead>
        <tbody>
            @foreach ($services as $s)
                <tr class="border-b">
                    <td class="py-2">{{ $s->category === 'dev' ? 'Desenvolvimento' : 'Design' }}</td>
                    <td><x-icon :name="$s->icon" class="w-6 h-6 text-orange-500" /></td>
                    <td class="font-medium text-gray-900">{{ $s->title }}</td>
                    <td class="text-gray-600">{{ $s->description }}</td>
                    <td class="text-right space-x-3 whitespace-nowrap"><a href="{{ route('admin.services.edit', $s) }}" class="text-indigo-600 hover:underline">Editar</a><x-admin.delete :action="route('admin.services.destroy', $s)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
