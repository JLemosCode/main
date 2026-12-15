/**
 * Clima e horário da cena.
 *
 * - Horário: relógio de quem visita. Dia, tarde ou noite, usando o nascer e o pôr do sol
 *   da cidade (vindos da API) quando disponíveis.
 * - Clima: GET /ambiente (Laravel → Open-Meteo). Por padrão é a cidade do estúdio,
 *   configurada no painel; o visitante pode trocar para a localização dele.
 * - O visitante também pode escolher manualmente no seletor.
 *
 * Resultado: #inicio recebe data-time="day|afternoon|night" e data-weather="clear|clouds|rain|storm".
 * O CSS troca céu, nuvens, cidade e feixes de sol; este arquivo desenha a chuva no vidro,
 * os relâmpagos, a gradação de cor da cena e as falhas do neon.
 */
import { api } from './api';

const TIME_LABEL = { day: 'Dia', afternoon: 'Tarde', night: 'Noite' };
const WEATHER_LABEL = { clear: 'Céu limpo', clouds: 'Nublado', rain: 'Chuva', storm: 'Tempestade' };
const ICONS = {
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
    moon: '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/>',
    cloud: '<path d="M7 18h10a4 4 0 0 0 .5-8A6 6 0 0 0 6 11a3.5 3.5 0 0 0 1 7z"/>',
    rain: '<path d="M7 15h10a4 4 0 0 0 .5-8A6 6 0 0 0 6 8a3.5 3.5 0 0 0 1 7z"/><path d="M8 18l-1 3M12 18l-1 3M16 18l-1 3"/>',
    storm: '<path d="M7 15h10a4 4 0 0 0 .5-8A6 6 0 0 0 6 8a3.5 3.5 0 0 0 1 7z"/><path d="M12 15l-2 4h3l-2 4"/>',
};
const svg = (k) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${ICONS[k]}</svg>`;

/** "2026-12-15T18:50" → minutos do dia (horário local daquela cidade). */
const toMin = (iso) => {
    const m = /T(\d{2}):(\d{2})/.exec(iso || '');
    return m ? +m[1] * 60 + +m[2] : null;
};

export function timeOfDay(now = new Date(), sunrise = null, sunset = null) {
    const t = now.getHours() * 60 + now.getMinutes();
    const sr = toMin(sunrise) ?? 6 * 60;
    const ss = toMin(sunset) ?? 18 * 60 + 30;
    if (t >= sr + 45 && t < ss - 150) return 'day';
    if ((t >= ss - 150 && t < ss + 25) || (t >= sr - 40 && t < sr + 45)) return 'afternoon'; // tarde e amanhecer: luz dourada
    return 'night';
}

export function registerAmbient(Alpine, routes) {
    Alpine.store('amb', {
        auto: true, time: timeOfDay(), weather: 'clear', temp: null, city: null, source: 'studio',
        sun: null, loading: false, error: '', coords: null,

        async load() {
            this.loading = true; this.error = '';
            const q = this.coords ? `?lat=${this.coords.lat.toFixed(3)}&lon=${this.coords.lon.toFixed(3)}` : '';
            try {
                const r = await api(routes.ambient + q);
                this.city = r.city; this.source = r.source;
                const w = r.weather;
                if (w) {
                    this.temp = w.temperature; this.sun = { rise: w.sunrise, set: w.sunset };
                    if (this.auto) this.weather = w.condition;
                } else if (this.auto) {
                    this.temp = null;
                }
            } catch {
                this.error = 'Não foi possível buscar o clima agora.';
            }
            if (this.auto) this.time = timeOfDay(new Date(), this.sun?.rise, this.sun?.set);
            this.loading = false;
            this.apply();
        },
        set(o) { this.auto = false; Object.assign(this, o); this.apply(); },
        reset() { this.auto = true; this.load(); },
        useMyLocation() {
            if (!navigator.geolocation) { this.error = 'Seu navegador não informa a localização.'; return; }
            this.loading = true;
            navigator.geolocation.getCurrentPosition(
                (p) => { this.coords = { lat: p.coords.latitude, lon: p.coords.longitude }; this.auto = true; this.load(); },
                () => { this.loading = false; this.error = 'Localização não autorizada. Seguimos com o clima do estúdio.'; },
                { timeout: 8000, maximumAge: 600000 },
            );
        },
        apply() {
            const el = document.getElementById('inicio');
            if (!el) return;
            el.dataset.time = this.time;
            el.dataset.weather = this.weather;
            document.dispatchEvent(new CustomEvent('ambient', { detail: { time: this.time, weather: this.weather } }));
        },
        icon() {
            if (this.weather === 'storm') return svg('storm');
            if (this.weather === 'rain') return svg('rain');
            if (this.weather === 'clouds') return svg('cloud');
            return svg(this.time === 'night' ? 'moon' : 'sun');
        },
        summary() { return `${WEATHER_LABEL[this.weather]} · ${TIME_LABEL[this.time]}`; },
        place() {
            if (this.source === 'visitor') return 'Na sua localização';
            return this.city ? `Agora em ${this.city}` : 'Clima da cena';
        },
    });
}

/** Desenho do clima na cena (chama depois do Alpine.start). */
export function initAmbientScene() {
    const store = window.Alpine.store('amb');
    store.apply();
    store.load();
    // relógio: reavalia o horário a cada minuto; clima a cada 15 minutos
    setInterval(() => { if (store.auto) { store.time = timeOfDay(new Date(), store.sun?.rise, store.sun?.set); store.apply(); } }, 60000);
    setInterval(() => { if (store.auto) store.load(); }, 15 * 60000);

    const sec = document.getElementById('inicio');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- gradação de cor da cena (filtro aplicado nas camadas .grade) ----------
    const GRADE = {
        day: 'brightness(1.1) saturate(1.04) contrast(.98)',
        afternoon: 'sepia(.14) saturate(1.15) brightness(1.03) hue-rotate(-5deg)',
        night: 'brightness(.84) saturate(.9) contrast(1.05)',
    };
    const WGRADE = { clear: '', clouds: ' saturate(.9) brightness(.97)', rain: ' saturate(.82) brightness(.93)', storm: ' saturate(.75) brightness(.88)' };
    const LIGHTS = { day: 0.4, afternoon: 0.75, night: 1 };
    const grade = () => {
        sec.style.setProperty('--grade', GRADE[store.time] + WGRADE[store.weather]);
        sec.style.setProperty('--lights', String(LIGHTS[store.time]));
    };
    document.addEventListener('ambient', grade);
    grade();

    // ---------- neon: falhas de verdade (o tubo apaga e o reflexo na parede some junto) ----------
    let neon = 1;
    const setNeon = (v) => { neon = v; sec.style.setProperty('--neon', String(v)); };
    const flicker = async () => {
        if (!reduced) {
            const seq = [[0.12, 70], [1, 60], [0.2, 120], [0.85, 50], [0.1, 90], [1, 0]];
            for (const [v, ms] of seq) { setNeon(v); await new Promise((r) => setTimeout(r, ms)); }
        }
        setTimeout(flicker, 5000 + Math.random() * 9000);
    };
    setNeon(1);
    setTimeout(flicker, 4000);

    // ---------- relâmpagos (tempestade) ----------
    const flash = sec.querySelector('.amb-flash');
    const lightning = async () => {
        if (store.weather === 'storm' && !reduced) {
            for (const [v, ms] of [[0.9, 60], [0.1, 80], [1, 90], [0, 0]]) {
                sec.style.setProperty('--flash', String(v));
                await new Promise((r) => setTimeout(r, ms));
            }
        }
        setTimeout(lightning, 4000 + Math.random() * 8000);
    };
    if (flash) setTimeout(lightning, 2500);

    // ---------- chuva na janela (canvas recortado pelo vidro) ----------
    const cv = document.getElementById('rainGl');
    if (!cv) return;
    const RW = 205, RH = 552, K = 2;
    cv.width = RW * K; cv.height = RH * K;
    const ctx = cv.getContext('2d');
    const mask = new Image();
    mask.src = document.querySelector('.layer').src.replace(/scene\.jpg.*$/, 'mask-glass.png');
    const rnd = (a, b) => a + Math.random() * (b - a);
    const streaks = Array.from({ length: 240 }, () => ({ x: rnd(-20, RW), y: rnd(0, RH), l: rnd(10, 26), v: rnd(9, 17), a: rnd(0.18, 0.45) }));
    const drops = Array.from({ length: 46 }, () => ({ x: rnd(0, RW), y: rnd(0, RH), r: rnd(0.7, 2.3), v: 0, hold: rnd(0, 400) }));
    let last = performance.now();

    const draw = (now) => {
        const dt = Math.min(50, now - last) / 16.7; last = now;
        const raining = store.weather === 'rain' || store.weather === 'storm';
        cv.style.opacity = raining ? '1' : '0';
        if (raining && mask.complete && !reduced) {
            const heavy = store.weather === 'storm';
            const n = heavy ? streaks.length : 150;
            const night = store.time === 'night';
            ctx.globalCompositeOperation = 'source-over';
            ctx.clearRect(0, 0, cv.width, cv.height);
            ctx.lineCap = 'round';
            // gotas caindo lá fora
            for (let i = 0; i < n; i++) {
                const s = streaks[i];
                s.y += s.v * dt * (heavy ? 1.25 : 1); s.x += s.v * 0.18 * dt;
                if (s.y > RH) { s.y = -s.l; s.x = rnd(-30, RW); }
                ctx.strokeStyle = night ? `rgba(170,190,220,${s.a * 0.8})` : `rgba(225,235,248,${s.a})`;
                ctx.lineWidth = K * 0.8;
                ctx.beginPath();
                ctx.moveTo(s.x * K, s.y * K);
                ctx.lineTo((s.x - s.l * 0.18) * K, (s.y - s.l) * K);
                ctx.stroke();
            }
            // gotas paradas e escorrendo no vidro
            for (const d of drops) {
                if (d.hold > 0) d.hold -= dt;
                else { d.v = Math.min(d.v + 0.04 * dt, 1.6); d.y += d.v * dt; }
                if (d.y > RH + 4) { d.y = rnd(-10, RH * 0.6); d.x = rnd(0, RW); d.v = 0; d.hold = rnd(60, 500); }
                const g = ctx.createRadialGradient(d.x * K - d.r * 0.4 * K, d.y * K - d.r * 0.4 * K, 0, d.x * K, d.y * K, d.r * K * 1.2);
                g.addColorStop(0, 'rgba(255,255,255,.55)');
                g.addColorStop(0.6, 'rgba(200,215,235,.18)');
                g.addColorStop(1, 'rgba(0,0,0,.28)');
                ctx.fillStyle = g;
                ctx.beginPath(); ctx.arc(d.x * K, d.y * K, d.r * K, 0, Math.PI * 2); ctx.fill();
                if (d.v > 0.3) { // rastro da gota escorrendo
                    ctx.strokeStyle = 'rgba(220,230,245,.16)'; ctx.lineWidth = d.r * K * 0.8;
                    ctx.beginPath(); ctx.moveTo(d.x * K, (d.y - 2) * K); ctx.lineTo(d.x * K, (d.y - 14 - d.v * 10) * K); ctx.stroke();
                }
            }
            // recorta pelo formato do vidro (sem vaso, sem folhas, sem esquadria)
            ctx.globalCompositeOperation = 'destination-in';
            ctx.drawImage(mask, 0, 0, 240 * K, 600 * K);
        }
        requestAnimationFrame(draw);
    };
    requestAnimationFrame(draw);
}
