<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Painel do site</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([['Visitas (30 dias)', $views], ['Contatos não lidos', $unread], ['Curtidas', $likes], ['Comentários', $comments]] as [$label, $n])
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($n, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Visitas por dia</h3>
                @php $max = max(1, max(array_column($days, 'count'))); @endphp
                <div class="flex items-end gap-1 h-40">
                    @foreach ($days as $d)
                        <div class="flex-1 bg-orange-400 rounded-t" style="height: {{ max(2, $d['count'] / $max * 100) }}%" title="{{ \Illuminate\Support\Carbon::parse($d['day'])->format('d/m') }}: {{ $d['count'] }}"></div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-800">Últimos contatos</h3>
                    <a href="{{ route('admin.leads.index') }}" class="text-sm text-indigo-600 hover:underline">Ver todos</a>
                </div>
                @forelse ($leads as $lead)
                    <a href="{{ route('admin.leads.show', $lead) }}" class="flex justify-between py-3 border-t text-sm hover:bg-gray-50 px-2 -mx-2 rounded">
                        <span class="{{ $lead->read_at ? 'text-gray-600' : 'font-semibold text-gray-900' }}">{{ $lead->name ?: $lead->email }} <span class="text-gray-400">· {{ $lead->source === 'dm' ? 'DM' : 'Formulário' }}</span></span>
                        <span class="text-gray-400">{{ $lead->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="text-sm text-gray-500">Nenhum contato ainda. Os pedidos do formulário e do DM aparecem aqui.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
