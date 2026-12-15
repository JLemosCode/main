<x-admin.page :title="$highlight->exists ? 'Editar destaque' : 'Novo destaque'">
    <form method="POST" enctype="multipart/form-data" action="{{ $highlight->exists ? route('admin.highlights.update', $highlight) : route('admin.highlights.store') }}" class="space-y-5 max-w-2xl">
        @csrf @if ($highlight->exists) @method('PUT') @endif
        <div class="grid grid-cols-2 gap-4">
            <x-admin.field name="name" label="Nome" :value="$highlight->name" />
            <x-admin.field name="slug" label="Identificador" :value="$highlight->slug" help="Use 'sobre' para o story do avatar e 'projetos' para o do notebook." />
        </div>
        <div class="grid grid-cols-2 gap-4">
            <x-admin.field name="color" label="Cor do story" type="color" :value="$highlight->color" />
            <x-admin.field name="sort" label="Ordem" type="number" :value="$highlight->sort ?? 0" />
        </div>
        @if ($highlight->icon_url)<img src="{{ $highlight->icon_url }}" class="w-16 h-16 rounded-full" alt="">@endif
        <x-admin.field name="icon" label="Capa (circular)" type="file" help="Imagem quadrada, de preferência 240×240." />
        <x-admin.field name="slides" label="Slides" type="textarea" rows="7" :value="$highlight->slides?->map(fn ($s) => trim($s->title.' | '.$s->body, ' |'))->implode(PHP_EOL)" help="Um slide por linha, no formato: Título | Texto" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="visible" value="1" class="rounded" @checked(old('visible', $highlight->visible))> Mostrar na fileira de destaques</label>
        <x-primary-button>Salvar</x-primary-button>
    </form>
</x-admin.page>
