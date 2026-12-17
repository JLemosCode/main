<x-admin.page title="Projetos" :action="route('admin.projects.create')" action-label="Novo projeto">
    <table class="adm-tbl">
        <thead><tr><th>Imagem</th><th>Título</th><th>Tags</th><th>Ordem</th><th></th></tr></thead>
        <tbody>
            @foreach ($projects as $p)
                <tr>
                    <td>@if ($p->image_url)<img src="{{ $p->image_url }}" class="w-16 h-12 object-cover" alt="">@endif</td>
                    <td class="first">{{ $p->title }}</td>
                    <td data-l="Tags">{{ implode(', ', $p->tags ?? []) }}</td>
                    <td data-l="Ordem">{{ $p->sort }}</td>
                    <td class="act"><a href="{{ route('admin.projects.edit', $p) }}">Editar</a><x-admin.delete :action="route('admin.projects.destroy', $p)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
