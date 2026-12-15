<x-admin.page :title="$project->exists ? 'Editar projeto' : 'Novo projeto'">
    <form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="space-y-5 max-w-2xl">
        @csrf @if ($project->exists) @method('PUT') @endif
        <x-admin.field name="title" label="Título" :value="$project->title" />
        <x-admin.field name="description" label="Descrição" type="textarea" :value="$project->description" />
        <x-admin.field name="tags" label="Tags" :value="implode(', ', $project->tags ?? [])" help="Separe por vírgula." />
        <x-admin.field name="url" label="Link (opcional)" type="url" :value="$project->url" />
        @if ($project->image_url)<img src="{{ $project->image_url }}" class="w-48 rounded" alt="">@endif
        <x-admin.field name="image" label="Imagem" type="file" help="Proporção recomendada 16:10." />
        <x-admin.field name="sort" label="Ordem" type="number" :value="$project->sort ?? 0" />
        <x-primary-button>Salvar</x-primary-button>
    </form>
</x-admin.page>
