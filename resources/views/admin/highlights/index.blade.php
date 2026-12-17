<x-admin.page title="Destaques (stories)" :action="route('admin.highlights.create')" action-label="Novo destaque">
    <table class="adm-tbl">
        <thead><tr><th>Capa</th><th>Nome</th><th>Slides</th><th>Visível no perfil</th><th></th></tr></thead>
        <tbody>
            @foreach ($highlights as $h)
                <tr>
                    <td>@if ($h->icon_url)<img src="{{ $h->icon_url }}" class="w-10 h-10 rounded-full" alt="">@else<span class="w-10 h-10 rounded-full inline-grid place-items-center text-white font-bold" style="background: {{ $h->color }}">{{ mb_substr($h->name, 0, 1) }}</span>@endif</td>
                    <td class="first">{{ $h->name }} <span style="color: var(--dim); font-weight: 500; font-size: 14px">({{ $h->slug }})</span></td>
                    <td data-l="Slides">{{ $h->slides_count }}</td>
                    <td data-l="Visível">{{ $h->visible ? 'Sim' : 'Não' }}@if ($h->slug === 'sobre') <span style="color: var(--dim)">· abre ao clicar no avatar</span>@endif</td>
                    <td class="act"><a href="{{ route('admin.highlights.edit', $h) }}">Editar</a><x-admin.delete :action="route('admin.highlights.destroy', $h)" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-admin.page>
