@php
    $counts = array_column($days, 'count');
    $max = max(1, max($counts ?: [1]));
    $peakKey = array_search(max($counts ?: [0]), $counts);
    $last7 = array_sum(array_slice($counts, -7));
    $prev7 = array_sum(array_slice($counts, -14, 7));
    $delta = $prev7 > 0 ? round(($last7 - $prev7) / $prev7 * 100) : null;
    $fmt = fn ($d) => \Illuminate\Support\Carbon::parse($d)->format('d/m');
    $first = explode(' ', trim(Auth::user()->name))[0];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2>Painel do site</h2>
    </x-slot>

    <div class="dash">
        <section class="dash-hero">
            <p class="pr" aria-hidden="true"><b>~/{{ $profile->handle }}</b> <i>$</i> status</p>
            <h3><span x-data="{ g: 'Olá' }" x-init="g = (h => h < 5 || h >= 18 ? 'Boa noite' : h < 12 ? 'Bom dia' : 'Boa tarde')(new Date().getHours())" x-text="g">Olá</span>, <em>{{ $first }}</em>.</h3>
            <p class="sub">
                @if ($unread)
                    Você tem <b>{{ $unread }}</b> {{ $unread === 1 ? 'contato novo' : 'contatos novos' }} esperando resposta.
                @else
                    Tudo em dia: nenhum contato novo no momento.
                @endif
            </p>
            <div class="dash-actions">
                <a href="{{ route('admin.posts.create') }}" class="adm-btn"><x-icon name="plus" /> Novo post</a>
                <a href="{{ route('admin.leads.index') }}" class="adm-btn ghost"><x-icon name="comment" /> Contatos</a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn ghost"><x-icon name="external" /> Ver site</a>
            </div>
        </section>

        <section class="stats" aria-label="Resumo">
            <div class="stat">
                <div class="ic"><x-icon name="trend" /></div>
                <p>Visitas (30 dias)</p>
                <strong>{{ number_format($views, 0, ',', '.') }}</strong>
                @if ($delta !== null)
                    <small class="{{ $delta >= 0 ? 'up' : 'down' }}">{{ $delta >= 0 ? '▲' : '▼' }} {{ abs($delta) }}% nos últimos 7 dias</small>
                @else
                    <small>{{ number_format($last7, 0, ',', '.') }} nos últimos 7 dias</small>
                @endif
            </div>
            <div class="stat {{ $unread ? 'hot' : '' }}">
                <div class="ic"><x-icon name="comment" /></div>
                <p>Contatos não lidos</p>
                <strong>{{ number_format($unread, 0, ',', '.') }}</strong>
                <small>{{ $unread ? 'Responda enquanto o interesse está quente' : 'Nada pendente' }}</small>
            </div>
            <div class="stat">
                <div class="ic"><x-icon name="heart" /></div>
                <p>Curtidas</p>
                <strong>{{ number_format($likes, 0, ',', '.') }}</strong>
                <small>Em todos os posts e reels</small>
            </div>
            <div class="stat">
                <div class="ic"><x-icon name="users" /></div>
                <p>Comentários</p>
                <strong>{{ number_format($comments, 0, ',', '.') }}</strong>
                <small>Moderação em Posts</small>
            </div>
        </section>

        <div class="dash-grid">
            <section class="adm-card">
                <div class="chart-h">
                    <h3>Visitas por dia</h3>
                    <span>Pico: {{ number_format(max($counts ?: [0]), 0, ',', '.') }}@if ($peakKey !== false) em {{ $fmt($days[$peakKey]['day']) }}@endif</span>
                </div>
                <div class="bars" role="img" aria-label="Gráfico de visitas dos últimos 30 dias">
                    @foreach ($days as $i => $d)
                        <i class="{{ $loop->last ? 'today' : '' }}" style="height: {{ max(3, $d['count'] / $max * 100) }}%; --n: {{ $i }}" data-tip="{{ $fmt($d['day']) }} · {{ $d['count'] }}"></i>
                    @endforeach
                </div>
                <div class="axis"><span>{{ $fmt($days[0]['day']) }}</span><span>{{ $fmt($days[(int) (count($days) / 2)]['day']) }}</span><span>Hoje</span></div>
            </section>

            <section class="adm-card">
                <div class="chart-h">
                    <h3>Últimos contatos</h3>
                    <a href="{{ route('admin.leads.index') }}" style="color: var(--or); font-weight: 700; font-size: 14px">Ver todos</a>
                </div>
                <div class="recent">
                    @forelse ($leads as $lead)
                        <a href="{{ route('admin.leads.show', $lead) }}" class="{{ $lead->read_at ? '' : 'new' }}">
                            <span class="av">{{ mb_strtoupper(mb_substr($lead->name ?: $lead->email, 0, 1)) }}</span>
                            <span style="min-width: 0">
                                <b>{{ $lead->name ?: $lead->email }}</b>
                                <small><span class="pill {{ $lead->source === 'dm' ? 'dm' : ($lead->source === 'agent' ? 'agent' : 'form') }}">{{ $lead->sourceLabel() }}</span>{{ \Illuminate\Support\Str::limit($lead->message ?: $lead->email, 34) }}</small>
                            </span>
                            <time>{{ $lead->created_at->diffForHumans(null, true, true) }}</time>
                        </a>
                    @empty
                        <p class="empty">Nenhum contato ainda. Os pedidos do formulário, do DM e dos agentes de IA aparecem aqui.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
