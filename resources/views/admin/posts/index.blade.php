<x-admin.page title="Posts e reels" :action="route('admin.posts.create')" action-label="Novo post">
    <table class="adm-tbl">
        <thead><tr><th>Imagem</th><th>Título</th><th>Tipo</th><th>Curtidas</th><th>Comentários</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td><img src="{{ $post->image_url }}" class="w-16 h-12 object-cover" alt=""></td>
                    <td class="first">{{ $post->title }}</td>
                    <td data-l="Tipo">{{ $post->type === 'reel' ? 'Reel' : 'Post' }}</td>
                    <td data-l="Curtidas">{{ $post->likes }}</td>
                    <td data-l="Comentários">{{ $post->all_comments_count }}</td>
                    <td data-l="Status">{{ $post->published ? 'Publicado' : 'Rascunho' }}</td>
                    <td class="act"><a href="{{ route('admin.posts.edit', $post) }}">Editar</a><x-admin.delete :action="route('admin.posts.destroy', $post)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
