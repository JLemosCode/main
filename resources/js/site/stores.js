import { api } from './api';

export function registerStores(Alpine, panel, routes) {
    const url = (tpl, id) => tpl.replace('__ID__', id);

    Alpine.store('panel', { avatar: panel.avatar, handle: panel.handle });

    // ---------- interface geral ----------
    Alpine.store('ui', {
        menu: false,
        profile: false,   // celular: tela de perfil aberta pela barra inferior
        sec: 'inicio',    // celular: seção visível (acende a aba da barra)
        go(id) {
            this.profile = false;
            this.menu = false;
            requestAnimationFrame(() => document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' }));
        },
        msg: '',
        _t: null,
        toast(m) {
            this.msg = m;
            clearTimeout(this._t);
            this._t = setTimeout(() => (this.msg = ''), 2600);
        },
        async share() {
            const link = location.origin + location.pathname;
            try {
                if (navigator.share) await navigator.share({ title: document.title, url: link });
                else {
                    await navigator.clipboard.writeText(link);
                    this.toast('Link do perfil copiado');
                }
            } catch {
                this.toast('Copie o link na barra do navegador');
            }
        },
    });

    // ---------- stories ----------
    const DUR = 5000;
    Alpine.store('story', {
        h: null, i: 0, p: 0, paused: false, _last: 0, _raf: 0,
        open(slug) {
            const h = panel.highlights.find((x) => x.slug === slug);
            if (!h || !h.slides.length) return;
            this.h = h; this.i = 0; this.p = 0; this.paused = false;
            this._last = performance.now();
            cancelAnimationFrame(this._raf);
            const tick = (now) => {
                if (!this.h) return;
                if (!this.paused) {
                    this.p += ((now - this._last) / DUR) * 100;
                    if (this.p >= 100) this.step(1);
                }
                this._last = now;
                this._raf = requestAnimationFrame(tick);
            };
            this._raf = requestAnimationFrame(tick);
        },
        step(d) {
            if (!this.h) return;
            const n = this.i + d;
            if (n >= this.h.slides.length) return this.close();
            this.i = Math.max(0, n); this.p = 0;
        },
        pause(v) { this.paused = v; },
        close() { this.h = null; cancelAnimationFrame(this._raf); },
    });

    // ---------- post ----------
    Alpine.store('post', {
        item: null, comments: [], loading: false, draft: '', burst: false, saved: false,
        async open(p) {
            this.item = p; this.comments = []; this.draft = ''; this.saved = false; this.loading = true;
            try { this.comments = await api(url(routes.comments, p.id)); } catch { /* sem comentários */ }
            this.loading = false;
        },
        close() { this.item = null; },
        async toggleLike(onlyLike = false) {
            const p = this.item;
            if (!p) return;
            const prev = { liked: p.liked, likes: p.likes };
            if (onlyLike && p.liked) return;
            p.liked = !p.liked; p.likes += p.liked ? 1 : -1; // otimista
            try {
                const r = await api(url(routes.like, p.id), { method: 'POST', body: { only_like: onlyLike } });
                p.liked = r.liked; p.likes = r.likes;
            } catch (e) {
                Object.assign(p, prev);
                Alpine.store('ui').toast(e.message);
            }
        },
        doubleLike() {
            this.burst = false;
            requestAnimationFrame(() => (this.burst = true));
            setTimeout(() => (this.burst = false), 900);
            this.toggleLike(true);
        },
        async addComment() {
            const body = this.draft.trim();
            if (!body || !this.item) return;
            this.draft = '';
            try {
                const c = await api(url(routes.comments, this.item.id), { method: 'POST', body: { body, author: localName() } });
                this.comments.unshift(c);
                this.item.comments_count++;
            } catch (e) {
                this.draft = body;
                Alpine.store('ui').toast(e.message);
            }
        },
    });

    function localName() {
        try { return localStorage.getItem('visitor_name') || 'visitante'; } catch { return 'visitante'; }
    }

    // ---------- DM com palavra-chave ----------
    const KEY = (panel.keyword || 'BUILD').toUpperCase();
    const TYPES = ['Web App', 'API / Integração', 'SaaS', 'Automação', 'Design / Landing page'];
    Alpine.store('dm', {
        on: false, msgs: [], quick: [], draft: '', typing: false, stage: 0, lead: { project_types: [] },
        open() {
            this.on = true;
            if (!this.msgs.length) this.bot(`Oi! 👋 Manda "${KEY}" e eu te mostro como tirar seu projeto do papel.`, [KEY]);
        },
        bot(text, quick = [], delay = 900) {
            this.quick = []; this.typing = true;
            setTimeout(() => { this.typing = false; this.msgs.push({ text }); this.quick = quick; }, delay);
        },
        async send(raw) {
            const v = (raw || '').trim();
            if (!v) return;
            this.draft = '';
            this.msgs.push({ text: v, me: true });
            const up = v.toUpperCase();

            if (this.stage === 0) {
                if (up.includes(KEY)) { this.stage = 1; this.bot('Bora construir! Que tipo de projeto você tem em mente?', TYPES); }
                else this.bot(`Manda a palavra ${KEY} que eu já te direciono 😉`, [KEY]);
            } else if (this.stage === 1) {
                this.lead.project_types = [v.slice(0, 40)];
                this.stage = 2; this.bot(`Ótimo, ${v} é comigo mesmo. Conta em uma frase o que você precisa.`);
            } else if (this.stage === 2) {
                this.lead.message = v;
                this.stage = 3; this.bot('Perfeito. Qual o seu e-mail para eu te mandar um roteiro com prazo e estimativa?');
            } else if (this.stage === 3) {
                if (!/^\S+@\S+\.\S+$/.test(v)) return this.bot('Hmm, esse e-mail parece incompleto. Pode conferir?');
                this.typing = true;
                try {
                    await api(routes.leads, { method: 'POST', body: { ...this.lead, email: v, source: 'dm' } });
                    this.typing = false; this.stage = 4;
                    this.bot('Recebido! Já anotei tudo e te respondo por e-mail em breve. 🚀', ['Ver serviços'], 400);
                } catch (e) {
                    this.typing = false;
                    this.bot(e.message, [], 300);
                }
            } else {
                this.on = false;
                document.getElementById('dev')?.scrollIntoView({ behavior: 'smooth' });
            }
        },
    });

    // ---------- painel profissional ----------
    Alpine.store('dash', {
        on: false, days: [], max: 1, total: 0, ready: false,
        async open() {
            this.on = true; this.ready = false;
            try {
                this.days = await api(routes.views);
                this.max = Math.max(1, ...this.days.map((d) => d.count));
                this.total = this.days.reduce((a, d) => a + d.count, 0);
                requestAnimationFrame(() => requestAnimationFrame(() => (this.ready = true)));
            } catch (e) { Alpine.store('ui').toast(e.message); }
        },
    });

    // ---------- componentes ----------
    Alpine.data('panel', () => ({
        handle: panel.handle,
        followers: panel.followers,
        following: panel.following,
        views: panel.views,
        posts: panel.posts,
        reels: panel.reels,
        highlights: panel.highlights.filter((h) => h.visible),
        tab: 'posts', more: false, notif: false, seen: false,
        async toggleFollow() {
            try {
                const r = await api(routes.follow, { method: 'POST' });
                this.following = r.following; this.followers = r.followers;
                if (r.following) Alpine.store('ui').toast(`Agora você segue ${this.handle}`);
            } catch (e) { Alpine.store('ui').toast(e.message); }
        },
        share() { Alpine.store('ui').share(); },
    }));

    Alpine.data('contactForm', () => ({
        name: '', email: '', message: '', website: '', types: [], busy: false, sent: false, error: '',
        options: ['Web App', 'API', 'SaaS', 'Automação', 'Design'],
        toggle(o) { this.types = this.types.includes(o) ? this.types.filter((t) => t !== o) : [...this.types, o]; },
        async submit() {
            this.busy = true; this.error = '';
            try {
                await api(routes.leads, { method: 'POST', body: { name: this.name, email: this.email, message: this.message, project_types: this.types, website: this.website || undefined, source: 'form' } });
                try { if (this.name) localStorage.setItem('visitor_name', this.name.split(' ')[0]); } catch { /* opcional */ }
                this.sent = true; this.email = ''; this.message = ''; this.types = [];
            } catch (e) { this.error = e.message; }
            this.busy = false;
        },
    }));
}
