/** Navegação: pontos laterais, barra de progresso, topo, terminal e botões do carrossel. Os efeitos de scroll ficam em effects.js. */
export function initFullpage() {
    const secs = [...document.querySelectorAll(".sec")];
    const dots = document.getElementById("dots");
    const top = document.getElementById("topbar");
    const bar = document.getElementById("progress");

    // pontos: a seção atual vira uma cápsula laranja com o nome; a próxima pulsa e mostra "Próximo · nome";
    // passando o mouse, todos os nomes aparecem. A seta laranja embaixo leva para a próxima seção.
    dots.innerHTML =
        secs
            .map(
                (s) =>
                    `
                    <button data-go="${s.id}" aria-label="Ir para ${s.dataset.name}">
                    <span>${s.dataset.name}</span><i></i></button>
                    `,
            )
            .join("") +
        '<button class="dots-go" data-go="__next" aria-label="Próxima seção"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button>';
    let current = 0;
    const mark = (idx) => {
        current = idx;
        dots.querySelectorAll("button[data-go]:not(.dots-go)").forEach(
            (b, i) => {
                b.classList.toggle("on", i === idx);
                b.classList.toggle("next", i === idx + 1);
            },
        );
        dots.querySelector(".dots-go").style.visibility =
            idx >= secs.length - 1 ? "hidden" : "";
    };
    mark(0);
    dots.addEventListener("click", (e) => {
        const b = e.target.closest("button");
        if (!b) return;
        const id =
            b.dataset.go === "__next"
                ? secs[Math.min(secs.length - 1, current + 1)].id
                : b.dataset.go;
        document.getElementById(id).scrollIntoView({ behavior: "smooth" });
    });

    // barra inferior do celular: informa qual seção está visível
    const group = {
        inicio: "inicio",
        dev: "dev",
        design: "dev",
        processo: "dev",
        projetos: "projetos",
        contato: "contato",
    };
    const navIo = new IntersectionObserver(
        (entries) => {
            for (const en of entries) {
                if (en.isIntersecting && window.Alpine)
                    window.Alpine.store("ui").sec = group[en.target.id] ?? "";
            }
        },
        { rootMargin: "-45% 0px -45% 0px" },
    );
    secs.forEach((s) => navIo.observe(s));

    const io = new IntersectionObserver(
        (entries) => {
            for (const en of entries) {
                en.target.classList.toggle("in", en.isIntersecting);
                if (!en.isIntersecting) continue;
                mark(secs.indexOf(en.target));
                top.classList.toggle("show", en.target.id !== "inicio");
                if (en.target.id === "dev") typeTerminal();
            }
        },
        { threshold: 0.35 },
    );
    secs.forEach((s) => io.observe(s));

    addEventListener(
        "scroll",
        () => {
            const h = document.documentElement;
            bar.style.width = `${(h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100}%`;
        },
        { passive: true },
    );

    // carrossel de projetos
    const car = document.getElementById("car");
    const move = (d) =>
        car._go
            ? car._go(d)
            : car.scrollBy({
                  left:
                      d * ((car.querySelector(".pj")?.offsetWidth ?? 320) + 18),
                  behavior: "smooth",
              });
    document
        .querySelectorAll("[data-car]")
        .forEach((b) =>
            b.addEventListener("click", () => move(+b.dataset.car)),
        );
    car.addEventListener("keydown", (e) => {
        if (e.key === "ArrowRight") move(1);
        if (e.key === "ArrowLeft") move(-1);
    });
}

const TERM = [
    ["$ ", "composer create-project laravel/laravel cliente-app"],
    ["", "  ✓ Aplicação criada", "ok"],
    ["$ ", "php artisan make:model Pedido -mcr"],
    ["", "  ✓ Model, migration e controller", "ok"],
    ["$ ", "php artisan make:job SincronizarEstoque"],
    ["", "  ✓ Job criado e rodando em fila", "ok"],
    ["$ ", "php artisan test"],
    ["", "  ✓ Testes passando", "ok"],
    ["$ ", "git push production main"],
    ["", "  # deploy automático via CI/CD", "cm"],
    ["", "  ✓ Online", "ok"],
];
let typed = false;
async function typeTerminal() {
    if (typed) return;
    typed = true;
    const pre = document.getElementById("termTxt");
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));
    const esc = (s) => s.replace(/&/g, "&amp;").replace(/</g, "&lt;");
    let html = "";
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
