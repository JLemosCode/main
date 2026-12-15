{{-- Celular: perfil com cara de app, aberto pela aba "Perfil" da barra inferior (no desktop fica escondido) --}}
<section id="perfil" class="m-prof" data-name="Perfil" x-data="panel" x-show="$store.ui.profile" x-cloak
         x-transition:enter="m-slide" x-transition:enter-start="m-slide-from" x-transition:leave="m-slide" x-transition:leave-end="m-slide-from"
         x-effect="document.documentElement.classList.toggle('m-lock', $store.ui.profile)">
    <header class="m-top">
        <button @click="$store.ui.go('inicio')" aria-label="Voltar"><x-icon name="arrow-left" /></button>
        <b>{{ $profile->handle }}</b>
        <button @click="$store.dm.open()" aria-label="Novo projeto"><x-icon name="plus" /></button>
        <button @click="$store.dash.open()" aria-label="Atividade"><x-icon name="heart" /></button>
        <button @click="$store.ui.menu = true" aria-label="Menu"><x-icon name="menu" /></button>
    </header>

    <div class="m-head">
        <button class="ig-av m-av" @click="$store.story.open('sobre')" aria-label="Ver story sobre mim">
            <img src="{{ $profile->avatar_url }}" alt="{{ $profile->name }}">
        </button>
        <div class="m-stats">
            <button @click="tab = 'posts'; $refs.grid.scrollIntoView({ behavior: 'smooth' })"><b>{{ $postCount }}</b><span>posts</span></button>
            <button @click="toggleFollow()"><b x-text="followers">{{ $profile->followers }}</b><span>seguidores</span></button>
            <button @click="$store.story.open('clientes')"><b>{{ $profile->following }}</b><span>seguindo</span></button>
        </div>
    </div>

    <div class="m-bio">
        <div class="ig-name">{{ $profile->name }} @if ($profile->verified)<i>✓</i>@endif</div>
        @if ($profile->category)<div class="ig-cat">{{ $profile->category }}</div>@endif
        @foreach ($profile->bioLines() as $line)
            <p>{{ $line }}</p>
        @endforeach
        @if ($profile->link_label)
            <a href="{{ $profile->link_url ?: '#contato' }}" target="_blank" rel="noopener"><x-icon name="link" />{{ $profile->link_label }}</a>
        @endif
    </div>

    <button class="m-dash" @click="$store.dash.open()">
        <span><b>Painel profissional</b><small><span x-text="views.toLocaleString('pt-BR')"></span> visualizações nos últimos 30 dias</small></span>
        <x-icon name="arrow-right" />
    </button>

    <div class="m-btns">
        <button :class="following ? '' : 'pri'" @click="toggleFollow()" x-text="following ? 'Seguindo' : 'Seguir'"></button>
        <button @click="$store.dm.open()">Mensagem</button>
        <button @click="share()" aria-label="Compartilhar perfil"><x-icon name="send" /></button>
    </div>

    <div class="m-hl">
        <template x-for="h in highlights" :key="h.slug">
            <button @click="$store.story.open(h.slug)">
                <span class="ig-hl-c" :style="`--c:${h.color}`">
                    <template x-if="h.icon"><img :src="h.icon" alt=""></template>
                    <template x-if="!h.icon"><b x-text="h.name[0]"></b></template>
                </span>
                <span x-text="h.name"></span>
            </button>
        </template>
    </div>

    <div class="ig-tabs m-tabs" role="tablist" x-ref="grid">
        <button :class="tab === 'posts' && 'on'" @click="tab = 'posts'" aria-label="Posts"><x-icon name="grid" /></button>
        <button :class="tab === 'reels' && 'on'" @click="tab = 'reels'" aria-label="Reels"><x-icon name="reel" /></button>
        <button :class="tab === 'tag' && 'on'" @click="tab = 'tag'" aria-label="Marcações"><x-icon name="tag" /></button>
    </div>
    <div class="m-grid">
        <template x-for="(p, i) in (tab === 'tag' ? [] : tab === 'reels' ? reels : posts)" :key="tab + p.id">
            <button class="ig-post" :class="p.type === 'reel' && 'reel'" :style="`animation-delay:${i * 50}ms`" @click="$store.post.open(p)" :aria-label="p.title">
                <img :src="p.image" :alt="p.title" loading="lazy">
                <template x-if="p.type === 'reel'"><svg class="ig-play" viewBox="0 0 24 24"><path d="M7 4l13 8-13 8z" fill="#fff"/></svg></template>
            </button>
        </template>
        <p class="ig-empty" x-show="tab === 'tag'">As marcações de clientes aparecem aqui quando houver depoimentos reais.</p>
    </div>

    <button class="m-next" @click="$store.ui.go('dev')">Ver meus serviços <x-icon name="chevron" /></button>
</section>

{{-- Celular: barra de navegação inferior --}}
<nav class="m-nav" id="mNav" x-data aria-label="Navegação">
    <button data-go="inicio" :class="!$store.ui.profile && $store.ui.sec === 'inicio' && 'on'" @click="$store.ui.go('inicio')"><x-icon name="rocket" /><span>Início</span></button>
    <button data-go="dev" :class="!$store.ui.profile && $store.ui.sec === 'dev' && 'on'" @click="$store.ui.go('dev')"><x-icon name="code" /><span>Serviços</span></button>
    <button class="m-nav-dm" @click="$store.dm.open()" aria-label="Mandar mensagem"><x-icon name="send" /></button>
    <button data-go="projetos" :class="!$store.ui.profile && $store.ui.sec === 'projetos' && 'on'" @click="$store.ui.go('projetos')"><x-icon name="layers" /><span>Projetos</span></button>
    <button :class="$store.ui.profile && 'on'" @click="$store.ui.profile = true"><img src="{{ $profile->avatar_url }}" alt=""><span>Perfil</span></button>
</nav>
