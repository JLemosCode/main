{{-- ===== Desenvolvimento ===== --}}
<section id="dev" class="sec" data-name="Desenvolvimento">
    <div class="wrap two">
        <div>
            <p class="kick rv">Desenvolvimento</p>
            <h2 data-fx="flip">Sistemas sob medida que fazem o negócio andar sozinho</h2>
            <p class="lead rv" style="--d:.16s">Integrações e automações: código limpo, testado e pronto para crescer junto com a sua empresa.</p>
            <div class="cards" data-fx="fall">
                @foreach ($devServices as $i => $s)
                <article class="card">
                    <x-icon :name="$s->icon" />
                    <h3>{{ $s->title }}</h3>
                    <p>{{ $s->description }}</p>
                    <div class="tags">@foreach ($s->tags ?? [] as $t)<span>{{ $t }}</span>@endforeach</div>
                </article>
                @endforeach
            </div>
        </div>
        <div class="term" data-fx="term">
            <div class="term-bar"><i></i><i></i><i></i><span>~/cliente-app</span></div>
            <pre id="termTxt" aria-label="Terminal de exemplo"></pre>
        </div>
    </div>
</section>

{{-- ===== Design ===== --}}
<section id="design" class="sec" data-name="Design">
    <div class="wrap two">
        <div class="mock" data-fx="assemble" aria-hidden="true">
            <div class="mock-bar"><i></i><i></i><i></i></div>
            @foreach ([[4,12,92,8,'#1f1d1c',0],[4,24,56,34,'#ff8a2a',.15],[62,24,34,34,'#3d82ff',.3],[4,62,28,18,'#e9e2d6',.45],[36,62,28,18,'#e9e2d6',.55],[68,62,28,18,'#e9e2d6',.65],[8,44,22,6,'#1f1d1c',.8]] as [$x,$y,$w,$h,$c,$d])
            <i class="blk" style="left:{{ $x }}%;top:{{ $y }}%;width:{{ $w }}%;height:{{ $h }}%;--c:{{ $c }};--d:{{ $d + .3 }}s"></i>
            @endforeach
            @foreach (['#ff8a2a','#3d82ff','#1f1d1c','#ffcf33'] as $i => $c)
            <i class="sw" style="right:{{ 4 + $i * 11 }}%;--c:{{ $c }};--d:{{ 1.4 + $i * .12 }}s"></i>
            @endforeach
            <svg class="cursor" viewBox="0 0 24 24">
                <path d="M4 3l15 8-7 2-3 7z" fill="#111" stroke="#fff" stroke-width="1.5" />
            </svg>
        </div>
        <div>
            <p class="kick rv">Design</p>
            <h2 data-fx="scatter">Interfaces bonitas que também vendem</h2>
            <p class="lead rv" style="--d:.16s">Pesquisa, wireframe, protótipo e visual final. Cada tela pensada para o usuário entender rápido e agir.</p>
            <div class="cards" data-fx="deal">
                @foreach ($designServices as $i => $s)
                <article class="card">
                    <x-icon :name="$s->icon" />
                    <h3>{{ $s->title }}</h3>
                    <p>{{ $s->description }}</p>
                    <div class="tags">@foreach ($s->tags ?? [] as $t)<span>{{ $t }}</span>@endforeach</div>
                </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== Processo (fixado na tela enquanto o scroll troca as etapas) ===== --}}
<section id="processo" class="sec proc" data-name="Processo">
    <div class="wrap">
        <p class="kick rv">Processo</p>
        <h2 class="rv" style="--d:.08s">Cinco etapas, entregas a cada sprint</h2>
        <div class="proc-words" aria-hidden="true">
            @foreach (['Code.', 'Build.', 'Automate.', 'Scale.', 'Succeed.'] as $w)
            <span class="proc-word">{{ $w }}</span>
            @endforeach
        </div>
        <div class="steps">
            <i class="steps-line"><b></b></i>
            @foreach ([['code','Code','Arquitetura limpa e código testável.'],['layers','Build','Do protótipo ao produto em sprints curtos.'],['gear','Automate','Rotinas, integrações e deploy no automático.'],['trend','Scale','Infra e performance prontas para crescer.'],['rocket','Succeed','Métricas claras e evolução contínua.']] as $i => [$ic, $t, $d])
            <div class="step">
                <div class="step-n"><x-icon :name="$ic" /></div>
                <div>
                    <h3>{{ $t }}</h3>
                    <p>{{ $d }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== Projetos ===== --}}
@php
    $cats = array_values(array_unique(array_filter(array_column($projects, 'category'))));
@endphp
<section id="projetos" class="sec" data-name="Projetos" x-data="{ f: 'all' }">
    <div class="wrap">
        <div class="proj-head">
            <div>
                <p class="kick rv">Projetos</p>
                <h2 data-fx="flip">Ideias que viraram produto</h2>
                <p class="lead rv" style="--d:.12s">Toque em um projeto para ver a ficha completa.</p>
            </div>
        </div>

        @if (count($cats) > 1)
        <div class="pf" role="tablist" aria-label="Filtrar projetos">
            <button role="tab" :aria-selected="f === 'all'" :class="f === 'all' && 'on'" @click="f = 'all'">Todos <i>{{ count($projects) }}</i></button>
            @foreach ($cats as $c)
            <button role="tab" :aria-selected="f === '{{ addslashes($c) }}'" :class="f === '{{ addslashes($c) }}' && 'on'" @click="f = '{{ addslashes($c) }}'">{{ $c }}</button>
            @endforeach
        </div>
        @endif

        <div class="pg" id="pg">
            @foreach ($projects as $i => $p)
            <button type="button" class="pc" :class="{ big: f === 'all' && {{ $i }} === 0 }" style="--ac: {{ $p['accent'] }}" x-show="f === 'all' || f === '{{ addslashes($p['category']) }}'" x-transition.opacity.duration.250ms
                @click="$store.proj.open('{{ $p['slug'] }}', $el)" aria-haspopup="dialog" aria-label="Abrir projeto {{ $p['title'] }}">
                <span class="pc-cover">
                    @if ($p['image'])<img src="{{ $p['image'] }}" alt="" loading="lazy">@endif
                    <em class="pc-cat">{{ $p['category'] }}</em>
                    <span class="pc-go"><x-icon name="external" /></span>
                </span>
                <span class="pc-body">
                    <span class="pc-ic" aria-hidden="true">{{ mb_strtoupper(mb_substr($p['title'], 0, 1)) }}</span>
                    <span class="pc-tx">
                        <strong>{{ $p['title'] }}</strong>
                        <small>{{ $p['tagline'] }}</small>
                        <span class="pc-tags">@foreach (array_slice($p['tags'], 0, 3) as $t)<b>{{ $t }}</b>@endforeach</span>
                    </span>
                </span>
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== Contato ===== --}}
<section id="contato" class="sec contact" data-name="Contato">
    <div class="wrap two">
        <div>
            <p class="kick rv">Contato</p>
            <h2 data-fx="drop">Mande {{ $profile->dm_keyword }} e vamos tirar seu projeto do papel</h2>
            <p class="lead rv" style="--d:.16s">Conte rapidinho o que você precisa. Respondo com um caminho, prazo e estimativa.</p>
            <button class="btn-or rv" style="--d:.5s" @click="$store.dm.open()">Abrir conversa no DM</button>
        </div>

        <form class="form" data-fx="lid" x-data="contactForm" @submit.prevent="submit">
            <template x-if="sent">
                <div class="form-ok">
                    <b>Recebido!</b>
                    <p>Obrigado, <span x-text="name || 'tudo certo'"></span>. Retorno no seu e-mail em breve.</p>
                    <button type="button" class="btn-ghost" @click="sent = false">Enviar outro</button>
                </div>
            </template>
            <template x-if="!sent">
                <div class="form-fields">
                    <label>Nome<input x-model="name" autocomplete="name" maxlength="120"></label>
                    <label>E-mail<input x-model="email" type="email" required autocomplete="email" maxlength="160"></label>
                    <div>
                        <span class="form-lb">Tipo de projeto</span>
                        <div class="chips">
                            <template x-for="o in options" :key="o">
                                <button type="button" class="chip" :class="types.includes(o) && 'on'" @click="toggle(o)" x-text="o"></button>
                            </template>
                        </div>
                    </div>
                    <label>Mensagem<textarea x-model="message" maxlength="3000"></textarea></label>
                    <input type="text" x-model="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <p class="form-err" x-show="error" x-text="error"></p>
                    <button class="btn-or" :disabled="busy" x-text="busy ? 'Enviando…' : 'Enviar {{ $profile->dm_keyword }}'"></button>
                </div>
            </template>
        </form>
    </div>
    <footer class="wrap foot">
        <div class="flex w-full justify-between foot-top">
            <div>
                © {{ date('Y') }} {{ $profile->name }}
            </div>
            <div>
                <nav class="foot-links" aria-label="Institucional">
                    · <a href="{{ route('pages.about') }}">Sobre</a>
                    · <a href="{{ route('pages.contact') }}">Contato</a>
                    · <a href="{{ route('pages.terms') }}">Termos</a>
                    · <a href="{{ route('pages.privacy') }}">Privacidade</a>
                    @if ($email = app(\App\Services\SiteContent::class)->email())
                    · <a href="mailto:{{ $email }}">{{ $email }}</a>
                    @endif
                    · <a href="{{ route('login') }}">Admin</a>
                </nav>
            </div>
        </div>
    </footer>
</section>