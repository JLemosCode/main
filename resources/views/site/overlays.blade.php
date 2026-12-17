{{-- ===== Stories ===== --}}
<div class="ov" x-data x-show="$store.story.h" x-transition.opacity @keydown.escape.window="$store.story.close()"
    @keydown.arrow-right.window="$store.story.h && $store.story.step(1)" @keydown.arrow-left.window="$store.story.h && $store.story.step(-1)"
    @click.self="$store.story.close()" x-cloak>
    <button class="ov-x" @click="$store.story.close()" aria-label="Fechar"><x-icon name="close" /></button>
    <template x-if="$store.story.h">
        <div class="story" :style="`--c:${$store.story.h.color}`"
            @pointerdown="$store.story.pause(true)" @pointerup="$store.story.pause(false)" @pointerleave="$store.story.pause(false)">
            <div class="story-bars">
                <template x-for="(s, j) in $store.story.h.slides" :key="j">
                    <i><b :style="`width:${j < $store.story.i ? 100 : j === $store.story.i ? $store.story.p : 0}%`"></b></i>
                </template>
            </div>
            <div class="story-head"><img :src="$store.panel.avatar" alt=""><b x-text="$store.panel.handle"></b><span x-text="$store.story.h.name"></span></div>
            <template x-for="(s, j) in $store.story.h.slides" :key="'s'+j">
                <div class="story-body" x-show="j === $store.story.i">
                    <template x-if="$store.story.h.icon"><img class="story-ic" :src="$store.story.h.icon" alt=""></template>
                    <h3 x-text="s.title"></h3>
                    <p x-text="s.body"></p>
                </div>
            </template>
            <button class="story-tap l" @click="$store.story.step(-1)" aria-label="Anterior"></button>
            <button class="story-tap r" @click="$store.story.step(1)" aria-label="Próximo"></button>
            <button class="story-cta" @click="$store.story.close(); $store.dm.open()">Responder com {{ $profile->dm_keyword }}</button>
        </div>
    </template>
</div>

{{-- ===== Post ===== --}}
<div class="ov" x-data x-show="$store.post.item" x-transition.opacity @keydown.escape.window="$store.post.close()" @click.self="$store.post.close()" x-cloak>
    <template x-if="$store.post.item">
        <div class="pm">
            <button class="ov-x" @click="$store.post.close()" aria-label="Fechar"><x-icon name="close" /></button>
            <div class="pm-img" @dblclick="$store.post.doubleLike()">
                <div class="pm-blur" :style="`background-image:url(${$store.post.item.image})`"></div>
                <img :src="$store.post.item.image" :alt="$store.post.item.title">
                <svg class="burst" :class="$store.post.burst && 'go'" viewBox="0 0 24 24">
                    <path d="M12 20s-7.5-4.6-9.2-9.3C1.8 7.6 3.9 4.5 7.2 4.5c2 0 3.6 1.1 4.8 2.8 1.2-1.7 2.8-2.8 4.8-2.8 3.3 0 5.4 3.1 4.4 6.2C19.5 15.4 12 20 12 20z" fill="#fff" />
                </svg>
            </div>
            <div class="pm-side">
                <div class="story-head"><img :src="$store.panel.avatar" alt=""><b x-text="$store.panel.handle"></b></div>
                <div class="pm-coms">
                    <p>
                        <strong x-text="$store.post.item.title"></strong><br><span x-text="$store.post.item.caption"></span>
                    </p>
                    <template x-for="c in $store.post.comments" :key="c.id">
                        <p><b x-text="c.author"></b> <span x-text="c.body"></span> <small x-text="c.when"></small></p>
                    </template>
                    <p class="muted" x-show="$store.post.loading">Carregando comentários…</p>
                </div>
                <div class="pm-acts">
                    <button :class="$store.post.item.liked && 'liked'" @click="$store.post.toggleLike()" aria-label="Curtir"><x-icon name="heart" /></button>
                    <button @click="$refs.cin.focus()" aria-label="Comentar"><x-icon name="comment" /></button>
                    <button @click="$store.ui.share()" aria-label="Compartilhar"><x-icon name="send" /></button>
                    <span></span>
                    <button :class="$store.post.saved && 'saved'" @click="$store.post.saved = !$store.post.saved; $store.ui.toast($store.post.saved ? 'Salvo na sua coleção' : 'Removido da coleção')" aria-label="Salvar"><x-icon name="save" /></button>
                </div>
                <b><span x-text="$store.post.item.likes"></span> curtidas</b>
                <small class="muted">Toque duas vezes na imagem para curtir</small>
                <form class="pm-form" @submit.prevent="$store.post.addComment()">
                    <input x-ref="cin" x-model="$store.post.draft" placeholder="Adicione um comentário…" maxlength="500" aria-label="Comentário">
                    <button :disabled="!$store.post.draft.trim()">Publicar</button>
                </form>
            </div>
        </div>
    </template>
</div>

{{-- ===== DM ===== --}}
<div class="ov" x-data x-show="$store.dm.on" x-transition.opacity @keydown.escape.window="$store.dm.on = false" @click.self="$store.dm.on = false" x-cloak>
    <div class="dm">
        <button class="ov-x" @click="$store.dm.on = false" aria-label="Fechar"><x-icon name="close" /></button>
        <div class="dm-head"><img :src="$store.panel.avatar" alt="">
            <div><b x-text="$store.panel.handle"></b><small>online agora</small></div>
        </div>
        <div class="dm-msgs" x-ref="msgs" x-effect="$store.dm.msgs.length; $nextTick(() => $refs.msgs.scrollTop = 1e6)">
            <template x-for="(m, i) in $store.dm.msgs" :key="i">
                <div class="dm-m" :class="m.me ? 'me' : 'them'" x-text="m.text"></div>
            </template>
            <div class="dm-m them dm-typing" x-show="$store.dm.typing"><span></span><span></span><span></span></div>
        </div>
        <div class="dm-qr">
            <template x-for="q in $store.dm.quick" :key="q"><button class="chip" @click="$store.dm.send(q)" x-text="q"></button></template>
        </div>
        <form class="dm-in" @submit.prevent="$store.dm.send($store.dm.draft)">
            <input x-model="$store.dm.draft" placeholder="Mensagem…" aria-label="Mensagem" maxlength="500" x-ref="dmIn" x-effect="$store.dm.on && $nextTick(() => $refs.dmIn.focus())">
            <button aria-label="Enviar"><x-icon name="send" /></button>
        </form>
    </div>
</div>

{{-- ===== Painel profissional ===== --}}
<div class="ov" x-data x-show="$store.dash.on" x-transition.opacity @keydown.escape.window="$store.dash.on = false" @click.self="$store.dash.on = false" x-cloak>
    <div class="box">
        <button class="ov-x" @click="$store.dash.on = false" aria-label="Fechar"><x-icon name="close" /></button>
        <h3>Painel profissional</h3>
        <small class="muted">Visualizações do perfil · últimos 30 dias</small>
        <div class="chart">
            <template x-for="(d, i) in $store.dash.days" :key="d.day">
                <i :style="`height:${$store.dash.ready ? Math.max(2, d.count / $store.dash.max * 100) : 0}%;transition-delay:${i * 18}ms`" :title="`${d.day}: ${d.count}`"></i>
            </template>
        </div>
        <p class="dash-total"><b x-text="$store.dash.total.toLocaleString('pt-BR')"></b> visualizações</p>
    </div>
</div>

{{-- ===== Ficha do projeto ===== --}}
<div class="pv" x-data x-show="$store.proj.cur" x-cloak
    x-transition:enter="pv-in" x-transition:enter-start="pv-from" x-transition:enter-end="pv-to"
    x-transition:leave="pv-out" x-transition:leave-start="pv-to" x-transition:leave-end="pv-from"
    @keydown.escape.window="$store.proj.close()" @keydown.arrow-right.window="$store.proj.cur && $store.proj.step(1)" @keydown.arrow-left.window="$store.proj.cur && $store.proj.step(-1)"
    @click.self="$store.proj.close()" role="dialog" aria-modal="true" aria-label="Ficha do projeto">
    <template x-for="p in ($store.proj.cur ? [$store.proj.cur] : [])" :key="p.slug">
        <article class="pv-sheet" :style="`--ac:${p.accent}`" x-init="$nextTick(() => { $el.scrollTop = 0; $refs.x && $refs.x.focus({ preventScroll: true }) })">
            <div class="pv-bar">
                <button class="pv-b" x-ref="x" @click="$store.proj.close()" aria-label="Fechar"><x-icon name="close" /></button>
                <span class="pv-pos" x-text="($store.proj.idx + 1) + ' / ' + $store.proj.list.length"></span>
                <span class="pv-nav">
                    <button class="pv-b" @click="$store.proj.step(-1)" aria-label="Projeto anterior"><x-icon name="arrow-left" /></button>
                    <button class="pv-b" @click="$store.proj.step(1)" aria-label="Próximo projeto"><x-icon name="arrow-right" /></button>
                </span>
            </div>

            <header class="pv-hero">
                <img x-show="p.image" :src="p.image" alt="">
                <i class="pv-fade"></i>
            </header>

            <div class="pv-main">
                <div class="pv-id">
                    <span class="pv-ic" x-text="p.title.charAt(0).toUpperCase()" aria-hidden="true"></span>
                    <div>
                        <p class="pv-cat" x-text="[p.category, p.year].filter(Boolean).join(' · ')"></p>
                        <h3 x-text="p.title"></h3>
                        <p class="pv-tag" x-text="p.tagline"></p>
                    </div>
                </div>

                <div class="pv-cta">
                    <a class="pv-btn pri" x-show="p.url" :href="p.url" target="_blank" rel="noopener">Ver projeto <x-icon name="external" /></a>
                    <button class="pv-btn" @click="$store.proj.ask(p)">Quero algo parecido</button>
                    <button class="pv-btn ico" @click="$store.proj.share(p)" aria-label="Compartilhar"><x-icon name="share" /></button>
                </div>

                <dl class="pv-stats">
                    <template x-for="s in [['Categoria', p.category], ['Ano', p.year], ['Meu papel', p.role], ['Cliente', p.client], ['Tecnologias', p.stack.length ? p.stack.length + ' no projeto' : '']].filter(r => r[1])" :key="s[0]">
                        <div><dt x-text="s[0]"></dt><dd x-text="s[1]"></dd></div>
                    </template>
                </dl>

                <section class="pv-sec" x-show="p.image || p.gallery.length">
                    <h4>Telas</h4>
                    <div class="pv-shots">
                        <template x-for="(g, i) in (p.gallery.length ? p.gallery : [p.image])" :key="i">
                            <img :src="g" :alt="p.title + ' — tela ' + (i + 1)" loading="lazy">
                        </template>
                    </div>
                </section>

                <section class="pv-sec">
                    <h4>Sobre o projeto</h4>
                    <template x-for="(t, i) in (p.body || p.description).split(/\n\s*\n/)" :key="i"><p class="pv-p" x-text="t"></p></template>
                </section>

                <section class="pv-sec" x-show="p.features.length">
                    <h4>Destaques</h4>
                    <ul class="pv-feat">
                        <template x-for="f in p.features" :key="f"><li><x-icon name="check" /><span x-text="f"></span></li></template>
                    </ul>
                </section>

                <section class="pv-sec" x-show="p.stack.length">
                    <h4>Tecnologias</h4>
                    <div class="pv-chips"><template x-for="t in p.stack" :key="t"><span x-text="t"></span></template></div>
                </section>

                <section class="pv-sec" x-show="$store.proj.others(p).length">
                    <h4>Veja também</h4>
                    <div class="pv-rel">
                        <template x-for="o in $store.proj.others(p)" :key="o.slug">
                            <button @click="$store.proj.open(o.slug)" :style="`--ac:${o.accent}`">
                                <img :src="o.image" alt="" loading="lazy">
                                <span><strong x-text="o.title"></strong><small x-text="o.category"></small></span>
                            </button>
                        </template>
                    </div>
                </section>
            </div>

            <footer class="pv-dock">
                <a class="pv-btn pri" x-show="p.url" :href="p.url" target="_blank" rel="noopener">Ver projeto <x-icon name="external" /></a>
                <button class="pv-btn" :class="!p.url && 'pri'" @click="$store.proj.ask(p)">Quero algo parecido</button>
            </footer>
        </article>
    </template>
</div>

{{-- ===== Menu ===== --}}
<div class="ov" x-data x-show="$store.ui.menu" x-transition.opacity @keydown.escape.window="$store.ui.menu = false" @click.self="$store.ui.menu = false" x-cloak>
    <nav class="box menu">
        <button class="ov-x" @click="$store.ui.menu = false" aria-label="Fechar"><x-icon name="close" /></button>
        <h3>Navegar</h3>
        @foreach (['inicio' => 'Início', 'dev' => 'Desenvolvimento', 'design' => 'Design', 'processo' => 'Processo', 'projetos' => 'Projetos', 'contato' => 'Contato'] as $id => $label)
        <a href="#{{ $id }}" @click="$store.ui.menu = false">{{ $label }}</a>
        @endforeach
    </nav>
</div>

<div class="toast" x-data :class="$store.ui.msg && 'on'" x-text="$store.ui.msg" role="status"></div>