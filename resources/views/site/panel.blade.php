{{-- Painel de perfil funcional, posicionado exatamente sobre o painel da imagem (matrix3d) --}}
<div class="ig" x-data="panel" @keydown.escape.window="notif = false">
    <div class="ig-top">
        <b x-text="handle"></b>
        <button @click="$store.dm.open()" aria-label="Novo projeto"><x-icon name="plus" /></button>
        <button @click.stop="notif = !notif; seen = true" aria-label="Notificações">
            <x-icon name="heart" /><span class="ig-dot" x-show="!seen"></span>
        </button>
        <button @click="$store.ui.menu = true" aria-label="Menu"><x-icon name="menu" /></button>

        <div class="ig-notif" x-show="notif" x-transition @click.outside="notif = false" x-cloak>
            <small>Atividade recente</small>
            <template x-for="p in posts.slice(0, 4)" :key="p.id">
                <button @click="notif = false; $store.post.open(p)">
                    <img :src="p.image" alt="">
                    <span><b x-text="p.likes"></b> curtidas em <i x-text="p.title"></i></span>
                </button>
            </template>
        </div>
    </div>

    <div class="ig-body">
        <div class="ig-prof">
            <button class="ig-av" @click="$store.story.open('sobre')" aria-label="Ver story sobre mim">
                <img src="{{ $profile->avatar_url }}" alt="{{ $profile->name }}">
                <span class="ig-plus">+</span>
            </button>
            <button class="ig-st" @click="tab = 'posts'"><b>{{ $postCount }}</b><span>Posts</span></button>
            <button class="ig-st" @click="toggleFollow()"><b x-text="followers">{{ $profile->followers }}</b><span>Seguidores</span></button>
            <button class="ig-st" @click="$store.story.open('clientes')"><b>{{ $profile->following }}</b><span>Seguindo</span></button>
        </div>

        <div class="ig-name">{{ $profile->name }} @if ($profile->verified)<i>✓</i>@endif</div>
        @if ($profile->category)<div class="ig-cat">{{ $profile->category }}</div>@endif
        <div class="ig-bio">
            @foreach ($profile->bioLines() as $line)
                <p>{{ $line }}</p>
            @endforeach
            @if ($profile->link_label)
                <a href="{{ $profile->link_url ?: '#contato' }}" target="_blank" rel="noopener"><x-icon name="link" />{{ $profile->link_label }}</a>
            @endif
        </div>

        <button class="ig-dash" @click="$store.dash.open()">
            <b>Painel profissional</b>
            <small><em>↗</em> <span x-text="views.toLocaleString('pt-BR')"></span> visualizações nos últimos 30 dias.</small>
        </button>

        <div class="ig-btns">
            <button :class="following ? '' : 'pri'" @click="toggleFollow()" x-text="following ? 'Seguindo' : 'Seguir'"></button>
            <button @click="share()">Compartilhar</button>
            <button @click="$store.dm.open()">Contato</button>
            <button @click="more = !more" aria-label="Mais"><x-icon name="chevron" ::style="more && 'transform:rotate(180deg)'" /></button>
        </div>
        <div class="ig-more" x-show="more" x-transition x-cloak>
            <a href="#dev">Desenvolvimento</a><a href="#design">Design</a><a href="#processo">Processo</a><a href="#projetos">Projetos</a><a href="#contato">Contato</a>
        </div>

        <div class="ig-hl">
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

        <div class="ig-tabs" role="tablist">
            <button :class="tab === 'posts' && 'on'" @click="tab = 'posts'" aria-label="Posts"><x-icon name="grid" /></button>
            <button :class="tab === 'reels' && 'on'" @click="tab = 'reels'" aria-label="Reels"><x-icon name="reel" /></button>
            <button :class="tab === 'tag' && 'on'" @click="tab = 'tag'" aria-label="Marcações"><x-icon name="tag" /></button>
        </div>

        <div class="ig-grid">
            <template x-for="(p, i) in (tab === 'tag' ? [] : tab === 'reels' ? reels : posts)" :key="tab + p.id">
                <button class="ig-post" :style="`animation-delay:${i * 60}ms`" @click="$store.post.open(p)" :aria-label="p.title">
                    <img :src="p.image" :alt="p.title" loading="lazy">
                    <template x-if="p.type === 'reel'"><svg class="ig-play" viewBox="0 0 24 24"><path d="M7 4l13 8-13 8z" fill="#fff"/></svg></template>
                    <span class="ig-post-ov"><span>♥ <b x-text="p.likes"></b></span><span>💬 <b x-text="p.comments_count"></b></span></span>
                </button>
            </template>
            <p class="ig-empty" x-show="tab === 'tag'">As marcações de clientes aparecem aqui quando houver depoimentos reais.</p>
        </div>
    </div>
</div>
