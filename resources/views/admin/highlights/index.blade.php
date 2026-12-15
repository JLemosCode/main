<x-admin.page title="Destaques (stories)" :action="route('admin.highlights.create')" action-label="Novo destaque">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-gray-500 border-b"><th class="py-2">Capa</th><th>Nome</th><th>Slides</th><th>Visível no perfil</th><th></th></tr></thead>
        <tbody>
            @foreach ($highlights as $h)
                <tr class="border-b">
                    <td class="py-2">@if ($h->icon_url)<img src="{{ $h->icon_url }}" class="w-10 h-10 rounded-full" alt="">@else<span class="w-10 h-10 rounded-full inline-grid place-items-center text-white font-bold" style="background: {{ $h->color }}">{{ mb_substr($h->name, 0, 1) }}</span>@endif</td>
                    <td class="font-medium text-gray-900">{{ $h->name }} <span class="text-gray-400">({{ $h->slug }})</span></td>
                    <td>{{ $h->slides_count }}</td>
                    <td>{{ $h->visible ? 'Sim' : 'Não' }}@if ($h->slug === 'sobre') <span class="text-gray-400">· abre ao clicar no avatar</span>@endif</td>
                    <td class="text-right space-x-3 whitespace-nowrap"><a href="{{ route('admin.highlights.edit', $h) }}" class="text-indigo-600 hover:underline">Editar</a><x-admin.delete :action="route('admin.highlights.destroy', $h)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
