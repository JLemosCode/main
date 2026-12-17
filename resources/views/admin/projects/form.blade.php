<x-admin.page :title="$project->exists ? 'Editar projeto' : 'Novo projeto'">
    <form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="space-y-5 max-w-2xl">
        @csrf @if ($project->exists) @method('PUT') @endif
        <x-admin.field name="title" label="Título" :value="$project->title" />
        <x-admin.field name="tagline" label="Frase de destaque" :value="$project->tagline" help="Uma linha que aparece abaixo do título (ex.: Agendamento online para quem atende clientes)." />
        <x-admin.field name="description" label="Descrição curta (cartão)" type="textarea" :value="$project->description" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <x-admin.field name="category" label="Categoria" :value="$project->category" help="Ex.: SaaS, Web App, Branding." />
            <x-admin.field name="year" label="Ano" :value="$project->year" help="4 dígitos." />
            <x-admin.field name="client" label="Cliente" :value="$project->client" />
            <x-admin.field name="role" label="Seu papel" :value="$project->role" help="Ex.: Design e desenvolvimento." />
        </div>
        <x-admin.field name="body" label="Sobre o projeto" type="textarea" :value="$project->body" help="Texto completo da ficha. Separe parágrafos com uma linha em branco." />
        <x-admin.field name="features" label="Destaques" type="textarea" :value="implode(PHP_EOL, $project->features ?? [])" help="Um por linha (aparecem com um check)." />
        <x-admin.field name="stack" label="Tecnologias" :value="implode(', ', $project->stack ?? [])" help="Separe por vírgula. Se ficar vazio, usa as tags." />
        <x-admin.field name="tags" label="Tags (filtros e cartão)" :value="implode(', ', $project->tags ?? [])" help="Separe por vírgula." />
        <div>
            <label class="block font-medium text-sm" for="accent">Cor de destaque</label>
            <input id="accent" name="accent" type="color" value="{{ $project->accent ?: '#ff8a2a' }}" style="width:72px;min-height:48px;padding:4px">
            <p class="text-sm text-gray-500 mt-1">Pinta o brilho do cartão e os botões da ficha.</p>
        </div>
        <x-admin.field name="url" label="Link (opcional)" type="url" :value="$project->url" />
        @if ($project->image_url)<img src="{{ $project->image_url }}" class="w-48 rounded" alt="">@endif
        <x-admin.field name="image" label="Imagem" type="file" help="Proporção recomendada 16:10." />
        @if (! empty($project->gallery))
            <div class="flex flex-wrap gap-2">@foreach ($project->galleryUrls() as $g)<img src="{{ $g }}" class="w-24 rounded" alt="">@endforeach</div>
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="clear_gallery" value="1"> Remover todas as capturas atuais</label>
        @endif
        <div>
            <label class="block font-medium text-sm" for="gallery">Capturas de tela</label>
            <input id="gallery" name="gallery[]" type="file" accept="image/*" multiple>
            <p class="text-sm text-gray-500 mt-1">Pode escolher várias. Entram depois das que já existem.</p>
        </div>
        <x-admin.field name="sort" label="Ordem" type="number" :value="$project->sort ?? 0" />
        <x-primary-button>Salvar</x-primary-button>
    </form>
</x-admin.page>
