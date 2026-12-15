<x-admin.page title="Projetos" :action="route('admin.projects.create')" action-label="Novo projeto">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Imagem</th><th>Título</th><th>Tags</th><th>Ordem</th><th></th></tr></thead>
        <tbody>
            @foreach ($projects as $p)
                <tr class="border-b">
                    <td class="py-2">@if ($p->image_url)<img src="{{ $p->image_url }}" class="w-16 h-12 object-cover rounded" alt="">@endif</td>
                    <td class="font-medium text-gray-900">{{ $p->title }}</td>
                    <td>{{ implode(', ', $p->tags ?? []) }}</td>
                    <td>{{ $p->sort }}</td>
                    <td class="text-right space-x-3 whitespace-nowrap"><a href="{{ route('admin.projects.edit', $p) }}" class="text-indigo-600 hover:underline">Editar</a><x-admin.delete :action="route('admin.projects.destroy', $p)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
