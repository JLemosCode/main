<x-admin.page :title="$service->exists ? 'Editar serviço' : 'Novo serviço'">
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-5 max-w-2xl" x-data="{ icon: @js(old('icon', $service->icon)) }">
        @csrf @if ($service->exists) @method('PUT') @endif
        <div>
            <x-input-label for="category" value="Seção do site" />
            <select id="category" name="category" class="mt-1 border-gray-300 rounded-md shadow-sm">
                <option value="dev" @selected(old('category', $service->category) === 'dev')>Desenvolvimento</option>
                <option value="design" @selected(old('category', $service->category) === 'design')>Design</option>
            </select>
        </div>
        <div>
            <x-input-label value="Ícone" />
            <input type="hidden" name="icon" :value="icon">
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach (\App\Models\Service::ICONS as $ic)
                    <button type="button" @click="icon = @js($ic)" class="w-11 h-11 grid place-items-center rounded-md border" :class="icon === @js($ic) ? 'border-orange-500 bg-orange-50 text-orange-600' : 'border-gray-200 text-gray-600'"><x-icon :name="$ic" class="w-6 h-6" /></button>
                @endforeach
            </div>
        </div>
        <x-admin.field name="title" label="Título" :value="$service->title" />
        <x-admin.field name="description" label="Descrição curta" :value="$service->description" />
        <x-admin.field name="tags" label="Tags" :value="implode(', ', $service->tags ?? [])" help="Separe por vírgula." />
        <x-admin.field name="sort" label="Ordem" type="number" :value="$service->sort ?? 0" />
        <x-primary-button>Salvar</x-primary-button>
    </form>
</x-admin.page>
