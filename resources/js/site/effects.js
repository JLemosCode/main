/**
 * Efeitos de scroll (GSAP + ScrollTrigger). Cada seção tem um efeito diferente:
 *
 *  Início       mergulho 3D: fundo, você+pug e mesa avançam em velocidades diferentes até entrar no notebook
 *  Dev          título vira letra por letra, cards CAEM do topo e quicam, terminal gira em 3D
 *  Design       a tela do mockup se MONTA com as peças voando, cards são "distribuídos" como cartas
 *  Processo     seção FIXA: o scroll troca a palavra gigante e acende as etapas uma a uma
 *  Projetos     ANEL 3D de cards que gira com o scroll (no celular vira carrossel normal)
 *  Contato      as letras do título CAEM na tela, o formulário abre como a tampa de um notebook
 *  Celular      home = cena em tela cheia (você + pug); perfil estilo app abre pela barra inferior
 *
 * Com "reduzir movimento" ligado no sistema, nada disso roda e o conteúdo aparece direto.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
// a barra de endereço do celular aparece/some ao rolar: não recalcular tudo a cada mudança de altura
ScrollTrigger.config({ ignoreMobileResize: true });

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const rnd = gsap.utils.random;

/** Quebra o texto em letras (mantendo palavras inteiras na quebra de linha). */
function split(el) {
    if (el.dataset.split) return $$('.ch', el);
    el.dataset.split = '1';
    el.setAttribute('aria-label', el.textContent.trim());
    el.innerHTML = el.textContent.trim().split(/(\s+)/).map((w) =>
        /^\s+$/.test(w) ? ' ' : `<span class="wd" aria-hidden="true">${[...w].map((c) => `<span class="ch">${c}</span>`).join('')}</span>`,
    ).join('');
    return $$('.ch', el);
}

export function initEffects() {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.documentElement.classList.add('fx');

    const mm = gsap.matchMedia();
    const desktop = '(min-width: 900px) and (min-height: 600px)';

    // Seções fixas (pin) PRIMEIRO: os efeitos criados depois já calculam suas posições
    // contando o espaço extra que elas ocupam. Criar na ordem errada fazia animações
    // dispararem no lugar errado e pararem pela metade.
    mm.add(desktop, () => {
        // ---------- mergulho no notebook ----------
        const hero = $('#inicio');
        gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: '+=90%', pin: true, scrub: 0.6 } })
            // profundidade: cada camada avança numa velocidade (fundo devagar, você e o pug médio, mesa rápido)
            .to('#sceneTop', { opacity: 0, duration: 0.08 }, 0.02)    // revela o fundo sem pessoa (só agora as camadas se separam)
            .to('.ly-back', { scale: 2.3, ease: 'power2.in' }, 0)
            .to('.ly-ui', { scale: 2.3, ease: 'power2.in' }, 0)               // o painel acompanha o fundo e continua opaco (cobre o painel original da imagem)
            .to('.ly-mid', { scale: 3.3, ease: 'power2.in' }, 0)
            .to('.ly-front', { scale: 5, yPercent: 25, opacity: 0, ease: 'power2.in' }, 0)
            .to('.scene-hint, .scroll-hint', { opacity: 0, duration: 0.2 }, 0)
            .to('#dive', { opacity: 1, duration: 0.35, ease: 'power2.in' }, 0.3)          // luz azul da tela
            .to('#diveOut', { opacity: 1, duration: 0.3, ease: 'power1.in' }, 0.7);       // escurece até a cor da próxima seção

        // ---------- processo fixo ----------
        const proc = $('#processo');
        const words = $$('.proc-word', proc);
        const steps = $$('.step', proc);
        gsap.set(words, { yPercent: 110, rotationX: -80, opacity: 0 });
        gsap.set(words[0], { yPercent: 0, rotationX: 0, opacity: 1 });
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: proc, start: 'top top', end: `+=${steps.length * 70}%`, pin: true, scrub: 0.5,
                onUpdate: (st) => {
                    const idx = Math.min(steps.length - 1, Math.floor(st.progress * steps.length));
                    steps.forEach((s, i) => s.classList.toggle('on', i <= idx));
                    proc.style.setProperty('--hue', String(idx * 40));
                },
            },
        });
        tl.to('.steps-line b', { scaleX: 1, ease: 'none', duration: words.length }, 0);
        words.forEach((w, i) => {
            if (!i) return;
            tl.to(words[i - 1], { yPercent: -110, rotationX: 80, opacity: 0, duration: 0.5 }, i - 0.25)
              .to(w, { yPercent: 0, rotationX: 0, opacity: 1, duration: 0.5 }, i - 0.25);
        });

        // ---------- anel 3D de projetos ----------
        const car = $('#car');
        const cards = $$('.pj', car);
        if (cards.length > 2) {
            car.classList.add('ring');
            const ring = document.createElement('div');
            ring.className = 'ring-inner';
            cards.forEach((c) => ring.appendChild(c));
            car.appendChild(ring);
            const step = 360 / cards.length;
            const radius = Math.round(190 / Math.tan(Math.PI / cards.length)) + 40;
            // rotateY antes de translateZ: cada card vai para sua posição na "roda"
            cards.forEach((c, i) => Object.assign(c.style, { position: 'absolute', left: '50%', top: '0', transform: `translateX(-50%) rotateY(${i * step}deg) translateZ(${radius}px)` }));
            gsap.set(ring, { z: -radius });
            const st = ScrollTrigger.create({
                trigger: '#projetos', start: 'top top', end: `+=${cards.length * 45}%`, pin: true, scrub: 0.7,
                animation: gsap.to(ring, { rotationY: -step * (cards.length - 1), ease: 'none' }),
                onUpdate: (s) => {
                    const front = Math.round(s.progress * (cards.length - 1));
                    cards.forEach((c, i) => c.classList.toggle('front', i === front));
                },
            });
            cards[0].classList.add('front');
            car.dataset.ring = '1';
            car._go = (d) => {
                const n = cards.length - 1;
                const cur = Math.round(st.progress * n);
                const to = gsap.utils.clamp(0, n, cur + d);
                scrollTo({ top: st.start + (st.end - st.start) * (to / n), behavior: 'smooth' });
            };
            return () => {
                cards.forEach((c) => { c.removeAttribute('style'); car.appendChild(c); });
                ring.remove(); car.classList.remove('ring'); delete car.dataset.ring; car._go = null;
            };
        }
    });

    // ---------- títulos ----------
    $$('[data-fx=flip]').forEach((h) => {
        gsap.from(split(h), {
            rotationX: -100, y: 30, opacity: 0, transformOrigin: '50% 100% -20px',
            duration: 0.8, ease: 'back.out(2)', stagger: 0.018,
            scrollTrigger: { trigger: h, start: 'top 85%', toggleActions: 'play none none reverse' },
        });
    });
    $$('[data-fx=scatter]').forEach((h) => {
        gsap.from(split(h), {
            x: () => rnd(-260, 260), y: () => rnd(-200, 200), rotation: () => rnd(-160, 160), scale: () => rnd(0.2, 2.2), opacity: 0,
            ease: 'power3.out', stagger: { each: 0.01, from: 'random' },
            scrollTrigger: { trigger: h, start: 'top 95%', end: 'top 45%', scrub: 0.8 },
        });
    });
    $$('[data-fx=drop]').forEach((h) => {
        gsap.from(split(h), {
            y: () => -rnd(400, 900), rotation: () => rnd(-120, 120), opacity: 0,
            duration: () => rnd(0.9, 1.5), ease: 'bounce.out', stagger: { each: 0.025, from: 'random' },
            scrollTrigger: { trigger: h, start: 'top 80%', toggleActions: 'play none none reverse' },
        });
    });

    // ---------- cards que caem e quicam (no celular: sobem com leve giro, sem passar por cima do título) ----------
    const phone = matchMedia('(max-width: 767px)').matches;
    $$('[data-fx=fall]').forEach((box) => {
        if (phone) {
            gsap.from(box.children, {
                y: 70, rotation: () => rnd(-5, 5), opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.12,
                scrollTrigger: { trigger: box, start: 'top 88%', toggleActions: 'play none none reverse' },
            });
            return;
        }
        gsap.from(box.children, {
            y: -160, rotation: () => rnd(-10, 10), opacity: 0,
            duration: 1, ease: 'bounce.out', stagger: 0.12, immediateRender: true,
            scrollTrigger: { trigger: box, start: 'top 80%', toggleActions: 'play none none none' },
        });
    });

    // ---------- cards distribuídos como cartas ----------
    $$('[data-fx=deal]').forEach((box) => {
        gsap.from(box.children, {
            x: -520, y: 120, rotationY: -90, rotation: () => rnd(-25, 25), opacity: 0, transformPerspective: 900,
            duration: 1, ease: 'power3.out', stagger: 0.12,
            scrollTrigger: { trigger: box, start: 'top 80%', toggleActions: 'play none none reverse' },
        });
    });

    // ---------- terminal girando em 3D ----------
    $$('[data-fx=term]').forEach((t) => {
        gsap.fromTo(t, { rotationY: -55, rotationX: 18, z: -300, opacity: 0.2, transformPerspective: 1200 }, {
            rotationY: 0, rotationX: 0, z: 0, opacity: 1, ease: 'none',
            scrollTrigger: { trigger: t, start: 'top bottom', end: 'top 30%', scrub: 0.6 },
        });
    });

    // ---------- mockup que se monta ----------
    $$('[data-fx=assemble]').forEach((m) => {
        const tl = gsap.timeline({ scrollTrigger: { trigger: m, start: 'top 90%', end: 'center 45%', scrub: 0.8 } });
        tl.from(m, { rotationY: 35, rotationX: 15, transformPerspective: 1100, ease: 'none' }, 0)
          .from($$('.blk', m), { x: () => rnd(-400, 400), y: () => rnd(-300, 300), rotation: () => rnd(-180, 180), scale: () => rnd(0.2, 0.6), opacity: 0, ease: 'power2.out', stagger: 0.05 }, 0)
          .from($$('.sw', m), { y: 200, scale: 0, ease: 'back.out(3)', stagger: 0.06 }, 0.35);
    });

    // ---------- formulário abrindo como tampa ----------
    // Toca uma vez só (sem "reverse"): com scroll rápido ou altura da página mudando, a tampa
    // ficava parada no meio. No celular não há giro 3D (a perspectiva esticava o formulário).
    $$('[data-fx=lid]').forEach((f) => {
        const st = { trigger: f, start: 'top 92%', once: true };
        if (phone) {
            gsap.from(f, { y: 40, opacity: 0, duration: 0.6, ease: 'power3.out', clearProps: 'transform,opacity', scrollTrigger: st });
            return;
        }
        gsap.from(f, {
            rotationX: -85, transformOrigin: '50% 100%', transformPerspective: 1000, y: 60, opacity: 0,
            duration: 1.2, ease: 'elastic.out(1, .6)', clearProps: 'transform,opacity',
            scrollTrigger: { ...st, start: 'top 85%' },
        });
    });

    mm.add('(max-width: 767px)', () => {
        // ---------- celular: a chamada da home entra ao abrir a página ----------
        gsap.from('.m-caption > *, .m-herobar', { y: 24, opacity: 0, stagger: 0.1, duration: 0.8, ease: 'power3.out', delay: 0.3 });
    });

    // recalcula depois que as imagens carregam (alturas mudam)
    addEventListener('load', () => ScrollTrigger.refresh());
}
