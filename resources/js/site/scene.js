/**
 * Cena animada sobre a imagem original (sistema de coordenadas 1344x756).
 * - encaixe responsivo (o cenário fica parado)
 * - vento na planta (só a camada das folhas é deformada, na GPU)
 * - cabeça do pug seguindo o mouse, com o pescoço curvando junto
 * - piscadas e pausas de digitação
 * - poeira na luz da luminária
 * - áreas clicáveis
 */
const W = 1344;
const H = 756;
import { createWarp } from './warp';

const asset = (f) => document.querySelector('.layer').src.replace(/scene\.jpg.*$/, f);

const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
const $ = (s) => document.querySelector(s);

export function initScene() {
    const sec = $('#inicio');
    const stage = $('#stage');
    let scale = 1;
    const view = { tx: 0, ty: 0, w: 0, top: 52 }; // posição atual da cena na tela (usada pelos balões)
    const phone = matchMedia('(max-width: 767px)');
    phone.addEventListener('change', () => fit());

    // ---------- encaixe ----------
    const fit = () => {
        stage.style.transformOrigin = '0 0'; // as contas abaixo assumem o canto; nenhum CSS pode mudar isso
        const w = sec.clientWidth;
        const h = sec.clientHeight;
        let cx = W / 2;
        if (phone.matches) {
            // celular: cena em tela cheia com você e o pug (de y 190, cabeça, a y 735, patas)
            // enquadrados entre a barra do topo e a chamada de baixo
            const navH = document.getElementById('mNav')?.offsetHeight || 64;
            const capH = document.querySelector('.m-caption')?.offsetHeight || 220;
            const topPad = Math.max(44, (document.querySelector('.m-herobar')?.offsetHeight || 56) - 8);
            const avail = h - navH - capH + 40;           // a chamada pode cobrir um pouco do chão
            const S0 = 160, S1 = 735;          // cabelo (160) até as patas (735)
            scale = Math.min(w / 580, (avail - topPad) / (S1 - S0)); // 580 = largura de você + poltrona + pug (x 670 a 1250)
            const ty = topPad + Math.max(0, (avail - topPad - (S1 - S0) * scale) / 2) - S0 * scale;
            const tx = w / 2 - 960 * scale;
            Object.assign(view, { tx, ty, w, top: topPad });
            stage.style.transform = `translate(${tx}px, ${ty}px) scale(${scale})`;
            return;
        }
        if (w / h >= 1.05) {
            scale = Math.max(w / W, h / H); // cobre a tela…
            scale = Math.min(scale, h / 668); // …sem cortar o painel
        } else {
            scale = Math.min(h / H, w / 480); // celular: centraliza no painel
            cx = 466;
        }
        let tx = w / 2 - cx * scale;
        if (W * scale >= w) tx = clamp(tx, w - W * scale, 0);
        const ty = (h - H * scale) / 2;
        Object.assign(view, { tx, ty, w, top: 0 });
        stage.style.transform = `translate(${tx}px, ${ty}px) scale(${scale})`;
    };
    new ResizeObserver(fit).observe(sec);
    fit();
    // no celular a altura muda com a barra do navegador e quando as fontes carregam: reencaixa
    addEventListener('resize', fit);
    addEventListener('orientationchange', () => setTimeout(fit, 300));
    addEventListener('load', fit);
    window.visualViewport?.addEventListener('resize', fit);
    document.fonts?.ready.then(fit);

    // ---------- mouse ----------
    let sx = W / 2, sy = H / 2, lastMove = 0;
    const aim = (e) => {
        const r = stage.getBoundingClientRect();
        sx = (e.clientX - r.left) / scale;
        sy = (e.clientY - r.top) / scale;
        lastMove = performance.now();
    };
    addEventListener('pointermove', aim, { passive: true });
    addEventListener('pointerdown', aim, { passive: true }); // no celular, o pug olha para onde você toca

    // ---------- celular: o pug segue a inclinação do aparelho ----------
    // gamma = inclinar para os lados (-90..90), beta = para frente/trás. A primeira leitura vira o "centro".
    let tilt = null, base0 = null;
    const onTilt = (e) => {
        if (e.gamma == null) return;
        base0 ??= { b: e.beta ?? 45 };
        tilt = { x: clamp(e.gamma, -35, 35), y: clamp((e.beta ?? 45) - base0.b, -25, 25) };
        lastMove = performance.now();
    };
    const motionBtn = $('#motionBtn');
    const label = motionBtn?.querySelector('span');
    let gotTilt = false;
    addEventListener('deviceorientation', (e) => {
        if (e.gamma == null) return;
        onTilt(e);
        if (!gotTilt && motionBtn) { gotTilt = true; label.textContent = 'Incline o celular: o pug acompanha'; motionBtn.classList.add('ok'); }
    });
    // iPhone/iPad: o sensor só libera depois de um toque e da permissão do usuário.
    // Em Android os eventos chegam direto (o site precisa estar em HTTPS) e o botão vira só uma dica.
    const needsAsk = typeof DeviceOrientationEvent !== 'undefined' && typeof DeviceOrientationEvent.requestPermission === 'function';
    if (needsAsk && label) label.textContent = 'Toque para o pug seguir o celular';
    motionBtn?.addEventListener('click', async () => {
        if (!needsAsk) return;
        try { await DeviceOrientationEvent.requestPermission(); } catch { /* recusou: segue com toque e olhar automático */ }
    });

    // ---------- camadas deformadas (planta e pug) ----------
    const plant = createWarp($('#plantGl'), { src: $('#plantImg').src, x: 0, y: 150, w: 225, h: 328, pad: 12, mode: 0 });
    const dogGl = createWarp($('#dogGl'), { src: $('#dogImg').src, x: 1040, y: 420, w: 175, h: 140, pad: 16, mode: 1 });
    let gust = 0, gustTarget = 0;
    setInterval(() => { gustTarget = Math.random() < 0.35 ? 0.25 + Math.random() * 0.35 : 0; }, 2600);
    const face = createWarp($('#faceGl'), { src: asset('face.png'), x: 815, y: 212, w: 80, h: 36, pad: 0, mode: 2, scale: 3 });
    const hand = createWarp($('#handGl'), { src: asset('hand.png'), x: 870, y: 428, w: 70, h: 52, pad: 0, mode: 3, scale: 3 });
    const swap = (gl, img) => { if (gl?.ready) $(img).classList.add('hide'); };

    // ---------- poeira na luz ----------
    const dust = $('#dust');
    const dctx = dust.getContext('2d');
    const DX = 1000, DY = 285, DW = 280, DH = 330;
    Object.assign(dust.style, { left: `${DX}px`, top: `${DY}px`, width: `${DW}px`, height: `${DH}px` });
    dust.width = DW * 2; dust.height = DH * 2;
    const motes = Array.from({ length: 34 }, () => ({ x: Math.random() * DW, y: Math.random() * DH, r: 0.4 + Math.random() * 1.1, vx: (Math.random() - 0.5) * 0.05, vy: -0.02 - Math.random() * 0.05, a: Math.random() * 6 }));
    const drawDust = () => {
        dctx.clearRect(0, 0, DW * 2, DH * 2);
        for (const m of motes) {
            m.x += m.vx + Math.sin((m.a += 0.01)) * 0.03; m.y += m.vy;
            if (m.y < 0) { m.y = DH; m.x = Math.random() * DW; }
            // só brilha dentro do cone de luz (aprox. triângulo a partir da lâmpada)
            const t = (m.y) / DH, half = 20 + t * 140, cxl = 115 - t * 40;
            const inside = Math.abs(m.x - cxl) < half;
            const al = inside ? (0.25 + 0.35 * Math.sin(m.a * 3) ** 2) * (1 - t * 0.6) : 0;
            if (!al) continue;
            dctx.beginPath();
            dctx.fillStyle = `rgba(255,214,160,${al})`;
            dctx.arc(m.x * 2, m.y * 2, m.r * 2, 0, Math.PI * 2);
            dctx.fill();
        }
    };

    // ---------- piscar ----------
    // fecha em 70ms, segura 40ms, abre em 130ms; às vezes pisca duas vezes
    let blinkAt = performance.now() + 1500;
    const blinkValue = (now) => {
        if (window.__blinkHold != null) return window.__blinkHold; // teste: força um valor
        const e = now - blinkAt;
        if (e < 0) return 0;
        if (e < 70) return (e / 70) ** 2;
        if (e < 110) return 1;
        if (e < 240) return 1 - ((e - 110) / 130) ** 0.6;
        blinkAt = now + (Math.random() < 0.2 ? 180 : 2400 + Math.random() * 3800);
        return 0;
    };

    window.__blink = () => (blinkAt = performance.now()); // útil para testar

    // ---------- digitação ----------
    // cada tecla escolhe um dedo; rajadas de digitação com pausas para "pensar"
    const keys = [];
    let nextKey = performance.now() + 800, burstEnd = nextKey + 2500;
    const typing = (now) => {
        if (window.__pressHold) return window.__pressHold; // teste: força a pressão dos dedos
        if (now >= nextKey) {
            if (now > burstEnd) {
                nextKey = now + 700 + Math.random() * 1900;        // pausa
                burstEnd = nextKey + 1500 + Math.random() * 3500;  // próxima rajada
            } else {
                const r = Math.random();
                keys.push({ f: r < 0.32 ? 0 : r < 0.62 ? 1 : r < 0.88 ? 2 : 3, at: now, dur: 110 + Math.random() * 60, depth: 0.65 + Math.random() * 0.35 });
                nextKey = now + 85 + Math.random() * 150;
            }
        }
        const pr = [0, 0, 0, 0];
        for (let i = keys.length - 1; i >= 0; i--) {
            const k = keys[i], e = (now - k.at) / k.dur;
            if (e >= 1) { keys.splice(i, 1); continue; }
            pr[k.f] = Math.max(pr[k.f], Math.sin(Math.PI * e) * k.depth);
        }
        return pr;
    };

    // ---------- pug ----------
    // pivô na base do pescoço (coordenadas locais da camada 175x140)
    const NECK = { x: 88, y: 128 };
    const dh = { r: 0, x: 0, y: 0, shake: 0 };

    // ---------- loop ----------
    const loop = (t) => {
        const sec = t / 1000;

        // sem mouse/toque por 3s (comum no celular): o pug olha em volta sozinho
        let tx = sx, ty = sy;
        if (tilt) { tx = 1128 + tilt.x * 9; ty = 490 + tilt.y * 6; }
        else if (t - lastMove > 3000) { tx = 1128 + Math.sin(t / 1700) * 260 + Math.sin(t / 640) * 40; ty = 430 + Math.sin(t / 2300) * 90; }
        const dx = tx - 1128, dy = ty - 490;
        const shake = dh.shake > 0 ? Math.sin(t * 0.045) * 0.12 * dh.shake : 0;
        dh.shake = Math.max(0, dh.shake - 0.012);
        dh.r += (clamp(dx / 900, -0.2, 0.2) - dh.r) * 0.07;   // inclinação (rad)
        dh.x += (clamp(dx / 90, -4, 4) - dh.x) * 0.07;        // virar para o lado
        dh.y += (clamp(dy / 120, -2.5, 2.5) - dh.y) * 0.07;   // olhar para cima/baixo
        if (dogGl?.draw(sec, [dh.r + shake, dh.x, dh.y, 0], [NECK.x, NECK.y, 124, 82])) swap(dogGl, '#dogImg');

        gust += (gustTarget - gust) * 0.02;
        if (plant?.draw(sec, [2.6, gust, 318, 0])) swap(plant, '#plantImg');

        face?.draw(sec, [blinkValue(t), 0, 0, 0]);
        const pr = typing(t);
        const sum = pr[0] + pr[1] + pr[2] + pr[3];
        hand?.draw(sec, pr, [Math.sin(sec * 0.7) * 0.25, sum * 0.25, 0, 0]);

        drawDust();
        requestAnimationFrame(loop);
    };
    if (!reduced) requestAnimationFrame(loop);

    // ---------- áreas clicáveis ----------
    // No celular o balão é reposicionado: ao lado/acima da cabeça, sempre dentro da tela.
    const bubble = (id, text, ms = 2000, anchor = null) => {
        const b = $(id);
        if (text) b.querySelector('span').textContent = text;
        if (phone.matches && anchor) {
            b.classList.add('m');
            const bw = b.offsetWidth, bh = b.offsetHeight;
            const minX = (8 - view.tx) / scale, maxX = (view.w - 8 - view.tx) / scale;
            const minY = (view.top + 4 - view.ty) / scale;
            let x = anchor.side === 'right' ? anchor.x + 70 : anchor.x - bw / 2;
            let y = anchor.side === 'right' ? anchor.y - bh / 2 : anchor.y - bh - 24;
            x = clamp(x, minX, Math.max(minX, maxX - bw));
            y = Math.max(y, minY);
            b.style.left = `${x}px`;
            b.style.top = `${y}px`;
        } else if (!phone.matches) {
            b.classList.remove('m');
        }
        b.classList.add('on');
        clearTimeout(b._t);
        b._t = setTimeout(() => b.classList.remove('on'), ms);
    };
    const lines = ['Calma, ja estou criando seu app!', 'Deploy em 3, 2, 1…', 'Bora de BUILD', 'Que tal um cafézinho?'];
    let li = 0;
    const go = (id) => document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
    const actions = {
        person: () => bubble('#bubblePerson', lines[li++ % lines.length], 2600, { x: 860, y: 215, side: 'right' }),
        laptop: () => window.Alpine.store('story').open('projetos'),
        dog: () => { bubble('#bubbleDog', null, 1800, { x: 1130, y: 440, side: 'top' }); dh.shake = 1; },
        neon: () => go('dev'),
        mug: () => window.Alpine.store('ui').toast('Café é combustível de deploy ☕'),
        notebook: () => go('processo'),
        plate: () => window.Alpine.store('story').open('sobre'),
    };
    document.querySelectorAll('[data-hot]').forEach((b) => b.addEventListener('click', () => actions[b.dataset.hot]?.()));

    setTimeout(() => $('#hint')?.classList.add('off'), 6500);
}
