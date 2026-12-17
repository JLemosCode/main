import { api } from "./api";

export function registerStores(Alpine, panel, routes) {
    const url = (tpl, id) => tpl.replace("__ID__", id);

    Alpine.store("panel", { avatar: panel.avatar, handle: panel.handle });

    // ---------- interface geral ----------
    Alpine.store("ui", {
        menu: false,
        profile: false, // celular: tela de perfil aberta pela barra inferior
        sec: "inicio", // celular: seção visível (acende a aba da barra)
        go(id) {
            this.profile = false;
            this.menu = false;
            requestAnimationFrame(() =>
                document
                    .getElementById(id)
                    ?.scrollIntoView({ behavior: "smooth" }),
            );
        },
        msg: "",
        _t: null,
        toast(m) {
            this.msg = m;
            clearTimeout(this._t);
            this._t = setTimeout(() => (this.msg = ""), 2600);
        },
        async share() {
            const link = location.origin + location.pathname;
            try {
                if (navigator.share)
                    await navigator.share({ title: document.title, url: link });
                else {
                    await navigator.clipboard.writeText(link);
                    this.toast("Link do perfil copiado");
                }
            } catch {
                this.toast("Copie o link na barra do navegador");
            }
        },
    });

    // ---------- projetos (ficha estilo loja de apps) ----------
    Alpine.store("proj", {
        list: window.__PROJECTS__ || [],
        slug: null,
        _from: null,
        get cur() {
            return this.list.find((p) => p.slug === this.slug) || null;
        },
        get idx() {
            return this.list.findIndex((p) => p.slug === this.slug);
        },
        others(p) {
            return this.list.filter((o) => o.slug !== p.slug).slice(0, 3);
        },
        _lock(on) {
            document.documentElement.classList.toggle("pv-lock", on);
        },
        open(slug, from) {
            if (!this.list.some((p) => p.slug === slug)) return;
            const first = !this.slug;
            if (from) this._from = from;
            this.slug = slug;
            this._lock(true);
            try {
                const h = "#projeto-" + slug;
                if (first) history.pushState({ pv: 1 }, "", h);
                else history.replaceState({ pv: 1 }, "", h);
            } catch {}
        },
        step(d) {
            const n = this.list.length;
            if (!n || !this.slug) return;
            this.slug = this.list[(this.idx + d + n) % n].slug;
            try {
                history.replaceState({ pv: 1 }, "", "#projeto-" + this.slug);
            } catch {}
        },
        close() {
            if (!this.slug) return;
            this._hide();
            try {
                if (history.state && history.state.pv) history.back();
                else history.replaceState(null, "", "#projetos");
            } catch {}
        },
        _hide() {
            this.slug = null;
            this._lock(false);
            const f = this._from;
            this._from = null;
            f && f.isConnected && f.focus({ preventScroll: true });
        },
        ask(p) {
            this._hide();
            try {
                history.replaceState(null, "", "#contato");
            } catch {}
            window.dispatchEvent(new CustomEvent("proj-ask", { detail: p }));
            requestAnimationFrame(() =>
                document
                    .getElementById("contato")
                    ?.scrollIntoView({ behavior: "smooth" }),
            );
        },
        async share(p) {
            const link = location.origin + location.pathname + "#projeto-" + p.slug;
            const ui = Alpine.store("ui");
            try {
                if (navigator.share)
                    await navigator.share({ title: p.title, text: p.tagline, url: link });
                else {
                    await navigator.clipboard.writeText(link);
                    ui.toast("Link do projeto copiado");
                }
            } catch {
                ui.toast("Copie o link na barra do navegador");
            }
        },
        init() {
            // link direto (#projeto-nome) e botão "voltar" do celular
            const fromHash = () => {
                const m = location.hash.match(/^#projeto-(.+)$/);
                if (m && this.list.some((p) => p.slug === m[1])) {
                    this.slug = m[1];
                    this._lock(true);
                } else if (this.slug) this._hide();
            };
            window.addEventListener("popstate", fromHash);
            if (location.hash.startsWith("#projeto-")) {
                fromHash();
                try {
                    history.replaceState({ pv: 1 }, "", location.hash);
                } catch {}
            }
        },
    });

    // ---------- painel profissional (visualizações) ----------
    Alpine.store("dash", {
        on: false,
        days: [],
        ready: false,
        get max() {
            return Math.max(1, ...this.days.map((d) => d.count));
        },
        get total() {
            return this.days.reduce((n, d) => n + d.count, 0);
        },
        async open() {
            this.on = true;
            this.ready = false;
            try {
                this.days = await api(routes.views);
            } catch {
                this.days = [];
            }
            requestAnimationFrame(() => (this.ready = true));
        },
    });

    // ---------- stories ----------
    const DUR = 5000;
    Alpine.store("story", {
        h: null,
        i: 0,
        p: 0,
        paused: false,
        _last: 0,
        _raf: 0,
        open(slug) {
            const h = panel.highlights.find((x) => x.slug === slug);
            if (!h || !h.slides.length) return;
            this.h = h;
            this.i = 0;
            this.p = 0;
            this.paused = false;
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
            this.i = Math.max(0, n);
            this.p = 0;
        },
        pause(v) {
            this.paused = v;
        },
        close() {
            this.h = null;
            cancelAnimationFrame(this._raf);
        },
    });

    // ---------- post ----------
    Alpine.store("post", {
        item: null,
        comments: [],
        loading: false,
        draft: "",
        burst: false,
        saved: false,
        async open(p) {
            this.item = p;
            this.comments = [];
            this.draft = "";
            this.saved = false;
            this.loading = true;
            try {
                this.comments = await api(url(routes.comments, p.id));
            } catch {
                /* sem comentários */
            }
            this.loading = false;
        },
        close() {
            this.item = null;
        },
        async toggleLike(onlyLike = false) {
            const p = this.item;
            if (!p) return;
            const prev = { liked: p.liked, likes: p.likes };
            if (onlyLike && p.liked) return;
            p.liked = !p.liked;
            p.likes += p.liked ? 1 : -1; // otimista
            try {
                const r = await api(url(routes.like, p.id), {
                    method: "POST",
                    body: { only_like: onlyLike },
                });
                p.liked = r.liked;
                p.likes = r.likes;
            } catch (e) {
                Object.assign(p, prev);
                Alpine.store("ui").toast(e.message);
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
            this.draft = "";
            try {
                const c = await api(url(routes.comments, this.item.id), {
                    method: "POST",
                    body: { body, author: localName() },
                });
                this.comments.unshift(c);
                this.item.comments_count++;
            } catch (e) {
                this.draft = body;
                Alpine.store("ui").toast(e.message);
            }
        },
    });

    function localName() {
        try {
            return localStorage.getItem("visitor_name") || "visitante";
        } catch {
            return "visitante";
        }
    }

    // ---------- assistente virtual de atendimento ----------
    const KEY = (panel.keyword || "BUILD").toUpperCase();

    const TYPES = [
        "Sistema ou aplicativo",
        "API / Integração",
        "SaaS",
        "Automação",
        "Design / Landing page",
        "Orçamento",
        "Outros",
    ];

    const FAQ = [
        {
            label: "Quanto custa desenvolver um sistema?",
            terms: [
                "preco",
                "preço",
                "valor",
                "custa",
                "orcamento",
                "orçamento",
            ],
            answer: "O investimento depende das funcionalidades, complexidade e integrações necessárias. Podemos registrar sua necessidade para nossa equipe preparar uma estimativa.",
        },
        {
            label: "Vocês desenvolvem aplicativos?",
            terms: ["aplicativo", "aplicativo mobile", "app", "android", "ios"],
            answer: "Sim! Podemos desenvolver aplicativos para Android e iOS, além de soluções web e sistemas personalizados.",
        },
        {
            label: "Quanto tempo demora um projeto?",
            terms: ["prazo", "demora", "tempo", "entrega"],
            answer: "O prazo depende do escopo e das funcionalidades. Primeiro identificamos sua necessidade para estimar o tempo de desenvolvimento.",
        },
        {
            label: "Vocês fazem integrações e APIs?",
            terms: ["api", "integracao", "integração", "integrar", "webhook"],
            answer: "Sim! Trabalhamos com APIs, integrações entre sistemas, automações e comunicação entre plataformas.",
        },
        {
            label: "Vocês oferecem manutenção?",
            terms: [
                "manutencao",
                "manutenção",
                "correcao",
                "correção",
                "suporte",
            ],
            answer: "Podemos avaliar manutenção, correções, melhorias e evolução de sistemas existentes.",
        },
    ];

    Alpine.store("dm", {
        on: false,
        msgs: [],
        quick: [],
        draft: "",
        typing: false,
        stage: 0,
        lead: { project_types: [] },
        open() {
            this.on = true;
            if (!this.msgs.length)
                this.bot(
                    `Oi! 👋 Manda "${KEY}" e eu te mostro como tirar seu projeto do papel.`,
                    [KEY],
                );
        },
        bot(text, quick = [], delay = 900) {
            this.quick = [];
            this.typing = true;
            setTimeout(() => {
                this.typing = false;
                this.msgs.push({ text });
                this.quick = quick;
            }, delay);
        },
        async send(raw) {
            const v = (raw || "").trim();
            if (!v) return;
            this.draft = "";
            this.msgs.push({ text: v, me: true });
            const up = v.toUpperCase();

            if (this.stage === 0) {
                if (up.includes(KEY)) {
                    this.stage = 1;
                    this.bot(
                        "Bora construir! Que tipo de projeto você tem em mente?",
                        TYPES,
                    );
                } else
                    this.bot(
                        `Manda a palavra ${KEY} que eu já te direciono 😉`,
                        [KEY],
                    );
            } else if (this.stage === 1) {
                this.lead.project_types = [v.slice(0, 40)];
                this.stage = 2;
                this.bot(
                    `Ótimo, ${v} é comigo mesmo. Conta em uma frase o que você precisa.`,
                );
            } else if (this.stage === 2) {
                this.lead.message = v;
                this.stage = 3;
                this.bot(
                    "Perfeito. Qual o seu e-mail para eu te mandar um roteiro com prazo e estimativa?",
                );
            } else if (this.stage === 3) {
                if (!/^\S+@\S+\.\S+$/.test(v))
                    return this.bot(
                        "Hmm, esse e-mail parece incompleto. Pode conferir?",
                    );
                this.typing = true;
                try {
                    await api(routes.leads, {
                        method: "POST",
                        body: { ...this.lead, email: v, source: "dm" },
                    });
                    this.typing = false;
                    this.stage = 4;
                    this.bot(
                        "Recebido! Já anotei tudo e te respondo por e-mail em breve. 🚀",
                        ["Ver serviços"],
                        400,
                    );
                } catch (e) {
                    this.typing = false;
                    this.bot(e.message, [], 300);
                }
            } else {
                this.on = false;
                document
                    .getElementById("dev")
                    ?.scrollIntoView({ behavior: "smooth" });
            }
        },
    });

    // ---------- componentes ----------
    Alpine.data("panel", () => ({
        handle: panel.handle,
        followers: panel.followers,
        following: panel.following,
        views: panel.views,
        posts: panel.posts,
        reels: panel.reels,
        highlights: panel.highlights.filter((h) => h.visible),
        tab: "posts",
        more: false,
        notif: false,
        seen: false,
        async toggleFollow() {
            try {
                const r = await api(routes.follow, { method: "POST" });
                this.following = r.following;
                this.followers = r.followers;
                if (r.following)
                    Alpine.store("ui").toast(`Agora você segue ${this.handle}`);
            } catch (e) {
                Alpine.store("ui").toast(e.message);
            }
        },
        share() {
            Alpine.store("ui").share();
        },
    }));

    Alpine.data("contactForm", () => ({
        name: "",
        email: "",
        message: "",
        website: "",
        types: [],
        busy: false,
        sent: false,
        error: "",
        options: [
            "Web App",
            "API",
            "SaaS",
            "Automação",
            "Design",
            "Duvidas",
            "Orçamento",
            "Outros",
        ],
        init() {
            // "Quero algo parecido" na ficha do projeto preenche o começo da mensagem
            window.addEventListener("proj-ask", (e) => {
                const t = e.detail?.title;
                if (!t) return;
                this.message = `Olá! Vi o projeto "${t}" e quero algo parecido. `;
                const tp = e.detail.category;
                if (tp && this.options.includes(tp) && !this.types.includes(tp))
                    this.types = [...this.types, tp];
            });
        },
        toggle(o) {
            this.types = this.types.includes(o)
                ? this.types.filter((t) => t !== o)
                : [...this.types, o];
        },
        async submit() {
            this.busy = true;
            this.error = "";
            try {
                await api(routes.leads, {
                    method: "POST",
                    body: {
                        name: this.name,
                        email: this.email,
                        message: this.message,
                        project_types: this.types,
                        website: this.website || undefined,
                        source: "form",
                    },
                });
                try {
                    if (this.name)
                        localStorage.setItem(
                            "visitor_name",
                            this.name.split(" ")[0],
                        );
                } catch {
                    /* opcional */
                }
                this.sent = true;
                this.email = "";
                this.message = "";
                this.types = [];
            } catch (e) {
                this.error = e.message;
            }
            this.busy = false;
        },
    }));

    // Normaliza texto para facilitar o reconhecimento de intenções.
    function normalizeText(value) {
        return String(value || "")
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .trim();
    }

    function greeting() {
        const hour = new Date().getHours();

        if (hour >= 5 && hour < 12) return "Bom dia";
        if (hour >= 12 && hour < 18) return "Boa tarde";
        return "Boa noite";
    }

    function findFAQ(value) {
        const text = normalizeText(value);

        return FAQ.find((item) =>
            item.terms.some((term) => {
                const keyword = normalizeText(term);
                return text.includes(keyword);
            }),
        );
    }

    function detectIntent(value) {
        const text = normalizeText(value);

        if (/\b(api|integracao|integrar|webhook)\b/.test(text))
            return "API / Integração";

        if (/\b(saas|assinatura|plataforma)\b/.test(text)) return "SaaS";

        if (/\b(automacao|automatizar|robotizar)\b/.test(text))
            return "Automação";

        if (/\b(design|landing page|site|pagina|pagina web)\b/.test(text))
            return "Design / Landing page";

        if (/\b(aplicativo|app|android|ios|mobile)\b/.test(text))
            return "Sistema ou aplicativo";

        if (/\b(sistema|software|programa|desenvolvimento)\b/.test(text))
            return "Sistema ou aplicativo";

        if (/\b(orcamento|orçamento|preco|preço|valor)\b/.test(text))
            return "Orçamento";

        return null;
    }

    function buildSummary(lead) {
        return [
            `Nome: ${lead.name}`,
            `Interesse: ${lead.project_types[0] || "Não informado"}`,
            `Descrição: ${lead.message || "Não informada"}`,
            `E-mail: ${lead.email || "Não informado"}`,
        ].join("\n");
    }

    Alpine.store("dm", {
        on: false,
        msgs: [],
        quick: [],
        draft: "",
        typing: false,
        busy: false,
        stage: "welcome",
        editField: "",
        lead: {
            name: "",
            email: "",
            project_types: [],
            message: "",
        },

        get summary() {
            return buildSummary(this.lead);
        },

        open() {
            this.on = true;

            if (this.msgs.length) return;

            this.stage = "name";

            this.bot(
                `${greeting()}! Seja bem-vindo!\n\nSou o assistente virtual e vou ajudar você a encontrar a melhor solução para seu projeto.\n\nAntes de começarmos, como posso chamar você?`,
                [],
                300,
            );
        },

        bot(text, quick = [], delay = 700) {
            this.quick = [];
            this.typing = true;

            setTimeout(() => {
                if (!this.on) return;

                this.typing = false;
                this.msgs.push({ text });
                this.quick = quick;
            }, delay);
        },

        menu() {
            this.stage = "menu";

            this.bot(
                `Prazer, ${this.lead.name}!\n\nO que você gostaria de fazer hoje? Você também pode escrever sua necessidade com suas próprias palavras.`,
                [
                    ...TYPES.slice(0, 5),
                    "Solicitar orçamento",
                    "Perguntas frequentes",
                    "Falar com a equipe",
                ],
            );
        },

        showFAQ() {
            this.stage = "faq";

            this.bot("Claro! Selecione uma dúvida ou escreva sua pergunta:", [
                ...FAQ.map((item) => item.label),
                "Voltar ao menu",
            ]);
        },

        async send(raw) {
            const value = String(raw || "").trim();

            if (!value || this.busy || this.typing) return;

            this.draft = "";
            this.msgs.push({ text: value, me: true });

            const text = normalizeText(value);

            // Identificação do visitante.
            if (this.stage === "name") {
                if (value.length < 2 || value.length > 120) {
                    return this.bot("Pode informar seu nome novamente?");
                }

                this.lead.name = value;
                return this.menu();
            }

            // Menu principal e reconhecimento de intenção.
            if (this.stage === "menu") {
                if (text.includes("perguntas frequentes")) {
                    return this.showFAQ();
                }

                if (text.includes("voltar ao menu")) {
                    return this.menu();
                }

                if (text.includes("falar com a equipe")) {
                    this.lead.project_types = ["Atendimento comercial"];
                    this.stage = "details";

                    return this.bot(
                        "Claro! Vou registrar seu contato para nossa equipe.\n\nConte um pouco sobre o assunto que deseja tratar.",
                    );
                }

                const intent = detectIntent(value);

                this.lead.project_types = [intent || value.slice(0, 40)];

                this.stage = "details";

                return this.bot(
                    `Entendi! Seu interesse é: ${this.lead.project_types[0]}.\n\nAgora, conte um pouco mais sobre o que você precisa. Pode escrever livremente.`,
                );
            }

            // Perguntas frequentes.
            if (this.stage === "faq") {
                if (text.includes("voltar ao menu")) {
                    return this.menu();
                }

                if (text.includes("solicitar orcamento")) {
                    this.lead.project_types = ["Orçamento"];
                    this.stage = "details";
                    return this.bot(
                        "Perfeito! Descreva o projeto ou serviço para o qual deseja um orçamento.",
                    );
                }

                if (text.includes("falar com a equipe")) {
                    this.lead.project_types = ["Atendimento comercial"];
                    this.stage = "details";
                    return this.bot(
                        "Claro! Conte como nossa equipe pode ajudar.",
                    );
                }

                const faq =
                    findFAQ(value) ||
                    FAQ.find((item) => normalizeText(item.label) === text);

                if (faq) {
                    return this.bot(
                        `${faq.answer}\n\nGostaria de saber mais ou falar com nossa equipe?`,
                        [
                            "Solicitar orçamento",
                            "Falar com a equipe",
                            "Voltar ao menu",
                        ],
                    );
                }

                this.bot(
                    "Não encontrei uma resposta cadastrada. Posso encaminhar sua dúvida para nossa equipe.",
                    ["Falar com a equipe", "Voltar ao menu"],
                );
                return;
            }

            // Descrição do projeto.
            if (this.stage === "details") {
                this.lead.message = value.slice(0, 3000);
                this.stage = "email";

                return this.bot(
                    "Ótimo! Agora, qual é o seu melhor e-mail para que nossa equipe possa entrar em contato?",
                );
            }

            // Validação do e-mail.
            if (this.stage === "email") {
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                    return this.bot(
                        "Esse e-mail parece estar incompleto. Pode conferir e informar novamente?",
                    );
                }

                this.lead.email = value;
                return this.showSummary();
            }

            // Revisão dos dados.
            if (this.stage === "edit") {
                if (text === "voltar ao resumo") {
                    return this.showSummary();
                }

                const fields = {
                    nome: "name",
                    tipo: "type",
                    projeto: "type",
                    descricao: "message",
                    "e-mail": "email",
                    email: "email",
                };

                const field = fields[text];

                if (!field) {
                    return this.bot(
                        "Selecione qual informação deseja corrigir:",
                        [
                            "Nome",
                            "Tipo de projeto",
                            "Descrição",
                            "E-mail",
                            "Voltar ao resumo",
                        ],
                    );
                }

                if (text === "voltar ao resumo") {
                    return this.showSummary();
                }

                this.editField = field;
                this.stage = "edit_value";

                return this.bot(`Informe o novo valor para ${value}:`, []);
            }

            // Atualização de um campo.
            if (this.stage === "edit_value") {
                if (
                    this.editField === "email" &&
                    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
                ) {
                    return this.bot(
                        "Esse e-mail parece incompleto. Pode conferir?",
                    );
                }

                if (this.editField === "name")
                    this.lead.name = value.slice(0, 120);
                if (this.editField === "type")
                    this.lead.project_types = [value.slice(0, 40)];
                if (this.editField === "message")
                    this.lead.message = value.slice(0, 3000);
                if (this.editField === "email") this.lead.email = value;

                this.editField = "";
                return this.showSummary();
            }

            // Confirmação do visitante.
            if (this.stage === "confirm") {
                if (
                    text === "corrigir informacoes" ||
                    text === "corrigir informações"
                ) {
                    this.stage = "edit";

                    return this.bot(
                        "Sem problemas! Qual informação deseja corrigir?",
                        [
                            "Nome",
                            "Tipo de projeto",
                            "Descrição",
                            "E-mail",
                            "Voltar ao resumo",
                        ],
                    );
                }

                if (text === "cancelar") {
                    this.stage = "menu";
                    return this.bot(
                        "Solicitação cancelada. Se precisar, podemos começar novamente.",
                        ["Voltar ao menu"],
                    );
                }

                if (
                    ![
                        "sim",
                        "confirmar",
                        "confirmar e enviar",
                        "pode enviar",
                    ].includes(text)
                ) {
                    return this.bot(
                        "Preciso da sua confirmação para encaminhar os dados.",
                        [
                            "Confirmar e enviar",
                            "Corrigir informações",
                            "Cancelar",
                        ],
                    );
                }

                return this.submitLead();
            }

            if (this.stage === "done" && text === "novo atendimento") {
                return this.reset();
            }

            if (this.stage === "confirm" && text === "tentar novamente") {
                return this.submitLead();
            }
        },

        showSummary() {
            this.stage = "confirm";

            this.bot(
                `Confira os dados da sua solicitação:\n\n${this.summary}\n\nEstá tudo correto? Posso encaminhar essas informações para nossa equipe?`,
                ["Confirmar e enviar", "Corrigir informações", "Cancelar"],
            );
        },

        async submitLead() {
            if (this.busy) return;

            this.busy = true;
            this.typing = true;

            try {
                await api(routes.leads, {
                    method: "POST",
                    body: {
                        ...this.lead,
                        message: this.summary,
                        source: "dm",
                    },
                });

                this.stage = "done";

                this.bot(
                    `Solicitação registrada com sucesso, ${this.lead.name}!\n\nAs informações foram encaminhadas para nossa equipe. Em breve entraremos em contato pelo e-mail informado.\n\nObrigado pela confiança!`,
                    ["Novo atendimento"],
                    400,
                );
            } catch (e) {
                this.stage = "confirm";

                this.bot(
                    `Não foi possível registrar sua solicitação neste momento.\n\n${e.message}\n\nSeus dados continuam disponíveis. Você pode tentar novamente.`,
                    ["Tentar novamente", "Corrigir informações"],
                    400,
                );
            } finally {
                this.busy = false;
                this.typing = false;
            }
        },

        close() {
            this.on = false;
        },

        reset() {
            this.msgs = [];
            this.quick = [];
            this.draft = "";
            this.typing = false;
            this.busy = false;
            this.stage = "welcome";
            this.editField = "";

            this.lead = {
                name: "",
                email: "",
                project_types: [],
                message: "",
            };

            this.open();
        },
    });
}
