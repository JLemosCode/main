/** Navegação: pontos laterais, barra de progresso, topo, terminal e botões do carrossel. Os efeitos de scroll ficam em effects.js. */
export function initFullpage() {
    const secs = [...document.querySelectorAll('.sec')];
    const dots = document.getElementById('dots');
    const top = document.getElementById('topbar');
    const bar = document.getElementById('progress');

    dots.innerHTML = secs.map((s) => `<button data-go="${s.id}" aria-label="${s.dataset.name}"><span>${s.dataset.name}</span><i></i></button>`).join('');
    dots.addEventListener('click', (e) => {
        const b = e.target.closest('button');
        if (b) document.getElementById(b.dataset.go).scrollIntoView({ behavior: 'smooth' });
    });

    const io = new IntersectionObserver((entries) => {
        for (const en of entries) {
            en.target.classList.toggle('in', en.isIntersecting);
            if (!en.isIntersecting) continue;
            dots.querySelectorAll('button').forEach((b) => b.classList.toggle('on', b.dataset.go === en.target.id));
            top.classList.toggle('show', en.target.id !== 'inicio');
            if (en.target.id === 'dev') typeTerminal();
        }
    }, { threshold: 0.35 });
    secs.forEach((s) => io.observe(s));

    addEventListener('scroll', () => {
        const h = document.documentElement;
        bar.style.width = `${(h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100}%`;
    }, { passive: true });

    // carrossel de projetos
    const car = document.getElementById('car');
    const move = (d) => car._go ? car._go(d) : car.scrollBy({ left: d * ((car.querySelector('.pj')?.offsetWidth ?? 320) + 18), behavior: 'smooth' });
    document.querySelectorAll('[data-car]').forEach((b) => b.addEventListener('click', () => move(+b.dataset.car)));
    car.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') move(1);
        if (e.key === 'ArrowLeft') move(-1);
    });
}

const TERM = [
    ['$ ', 'composer create-project laravel/laravel cliente-app'],
    ['', '  ✓ Aplicação criada', 'ok'],
    ['$ ', 'php artisan make:model Pedido -mcr'],
    ['', '  ✓ Model, migration e controller', 'ok'],
    ['$ ', 'php artisan make:job SincronizarEstoque'],
    ['', '  ✓ Job criado e rodando em fila', 'ok'],
    ['$ ', 'php artisan test'],
    ['', '  ✓ Testes passando', 'ok'],
    ['$ ', 'git push production main'],
    ['', '  # deploy automático via CI/CD', 'cm'],
    ['', '  ✓ Online', 'ok'],
];
let typed = false;
async function typeTerminal() {
    if (typed) return;
    typed = true;
    const pre = document.getElementById('termTxt');
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));
    const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
    let html = '';
    for (const [p, t, c] of TERM) {
        if (p) {
            html += `<span class="cm">${p}</span>`;
            for (let k = 1; k <= t.length; k++) {
                pre.innerHTML = `${html}${esc(t.slice(0, k))}<span class="cur"></span>`;
                await wait(20);
            }
            html += `${esc(t)}\n`;
        } else {
            await wait(260);
            html += `<span class="${c}">${esc(t)}</span>\n`;
        }
        pre.innerHTML = `${html}<span class="cur"></span>`;
    }
}
