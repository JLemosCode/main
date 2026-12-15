<x-admin.page title="Posts e reels" :action="route('admin.posts.create')" action-label="Novo post">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Imagem</th><th>Título</th><th>Tipo</th><th>Curtidas</th><th>Comentários</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @foreach ($posts as $post)
                <tr class="border-b">
                    <td class="py-2"><img src="{{ $post->image_url }}" class="w-16 h-12 object-cover rounded" alt=""></td>
                    <td class="font-medium text-gray-900">{{ $post->title }}</td>
                    <td>{{ $post->type === 'reel' ? 'Reel' : 'Post' }}</td>
                    <td>{{ $post->likes }}</td>
                    <td>{{ $post->all_comments_count }}</td>
                    <td>{{ $post->published ? 'Publicado' : 'Rascunho' }}</td>
                    <td class="text-right space-x-3 whitespace-nowrap"><a href="{{ route('admin.posts.edit', $post) }}" class="text-indigo-600 hover:underline">Editar</a><x-admin.delete :action="route('admin.posts.destroy', $post)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
