<x-admin.page :title="$post->exists ? 'Editar post' : 'Novo post'">
    <form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="space-y-5 max-w-2xl">
        @csrf @if ($post->exists) @method('PUT') @endif
        <div>
            <x-input-label for="type" value="Tipo" />
            <select id="type" name="type" class="mt-1 border-gray-300 rounded-md shadow-sm">
                <option value="post" @selected(old('type', $post->type) === 'post')>Post</option>
                <option value="reel" @selected(old('type', $post->type) === 'reel')>Reel</option>
            </select>
        </div>
        <x-admin.field name="title" label="Título" :value="$post->title" />
        <x-admin.field name="caption" label="Legenda" type="textarea" :value="$post->caption" />
        @if ($post->image_url)<img src="{{ $post->image_url }}" class="w-40 rounded" alt="">@endif
        <x-admin.field name="image" label="Imagem" type="file" help="JPG, PNG ou WebP até 4 MB. Proporção recomendada 4:5." />
        <div class="grid grid-cols-2 gap-4">
            <x-admin.field name="likes" label="Curtidas iniciais" type="number" :value="$post->likes ?? 0" />
            <x-admin.field name="sort" label="Ordem" type="number" :value="$post->sort ?? 0" />
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="published" value="1" class="rounded" @checked(old('published', $post->published))> Publicado</label>
        <x-primary-button>Salvar</x-primary-button>
    </form>

    @if ($post->exists && $post->allComments->isNotEmpty())
        <h3 class="font-semibold text-gray-800 mt-10 mb-3">Comentários</h3>
        @foreach ($post->allComments as $c)
            <div class="flex justify-between border-t py-2 text-sm">
                <span><b>{{ $c->author }}</b> {{ $c->body }} <span class="text-gray-400">· {{ $c->created_at->diffForHumans() }}</span></span>
                <x-admin.delete :action="route('admin.comments.destroy', $c)" confirm="Remover este comentário?" />
            </div>
        @endforeach
    @endif
</x-admin.page>
