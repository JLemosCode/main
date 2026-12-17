# Documentação do sistema — Lemos Dev Studio

Este documento explica como o site foi montado, como os efeitos funcionam e como ajustá-los. Também mostra como configurar o envio dos contatos, como o chat funciona e como atualizar o conteúdo.

**Sumário**

1. [Visão geral](#1-visão-geral)
2. [Como os efeitos da cena foram feitos](#2-como-os-efeitos-da-cena-foram-feitos)
3. [Efeitos de scroll](#3-efeitos-de-scroll)
4. [Mensagens de contato: como configurar o envio](#4-mensagens-de-contato-como-configurar-o-envio)
5. [O chat (DM): como funciona, se é real e como melhorar](#5-o-chat-dm-como-funciona-se-é-real-e-como-melhorar)
6. [Como atualizar o conteúdo da tela](#6-como-atualizar-o-conteúdo-da-tela)
7. [Testes, publicação e problemas comuns](#7-testes-publicação-e-problemas-comuns)
8. [Versão para celular](#8-versão-para-celular)
9. [Clima, horário, luz viva e profundidade](#9-clima-horário-luz-viva-e-profundidade)

---

## 1. Visão geral

| Camada | Tecnologia | Onde fica |
| --- | --- | --- |
| Back-end | Laravel 13 (PHP 8.4+) | `app/`, `routes/`, `database/` |
| Páginas | Blade | `resources/views/` |
| Interatividade (painel, stories, DM, formulário) | Alpine.js (stores e componentes) | `resources/js/site/stores.js` |
| Cena animada | WebGL + Canvas 2D + CSS | `resources/js/site/scene.js`, `resources/js/site/warp.js` |
| Efeitos de scroll | GSAP + ScrollTrigger | `resources/js/site/effects.js` |
| Estilos | Tailwind (admin) + CSS próprio (site) | `resources/css/app.css`, `resources/css/site.css` |
| Autenticação e painel | Laravel Breeze | `/login`, `/dashboard`, `/admin/*` |
| Banco | SQLite (dev) / MySQL (produção) | `database/migrations/` |

### Fluxo de uma visita

```
Navegador ──GET /──▶ HomeController
                      ├─ registra a visita do dia (profile_visits)
                      ├─ carrega perfil, posts, destaques, serviços e projetos
                      └─ entrega home.blade.php + window.__PANEL__ (dados do painel em JSON)

Alpine.js lê window.__PANEL__ e monta o painel de perfil.
Interações chamam rotas JSON:
  POST /follow                 seguir / deixar de seguir
  POST /posts/{id}/like        curtir (1 por sessão)
  GET  /posts/{id}/comments    listar comentários
  POST /posts/{id}/comments    comentar
  POST /leads                  contato (formulário ou DM)
  GET  /stats/views            visitas dos últimos 30 dias
```

Todas as rotas de interação têm limite de requisições: 30 por minuto, sendo 6 comentários e 5 contatos por minuto. O CSRF é enviado em todas as chamadas pelo `resources/js/site/api.js`.

### Tabelas

| Tabela | Para quê |
| --- | --- |
| `profiles` | Dados do perfil: nome, @, bio, link, seguidores, palavra do DM e e-mail que recebe contatos |
| `posts` | Posts e reels (`type` = `post` ou `reel`) |
| `comments` | Comentários dos visitantes |
| `highlights` / `highlight_slides` | Destaques (stories) e seus slides |
| `services` | Cards das seções Desenvolvimento e Design |
| `projects` | Cards da seção Projetos |
| `leads` | Contatos recebidos (formulário e DM) |
| `profile_visits` | Contador de visitas por dia |

---

## 2. Como os efeitos da cena foram feitos

### 2.1 A ideia principal: a imagem fica parada e só alguns recortes se mexem

A cena é a sua ilustração original (`public/images/scene/scene.jpg`, 1344 × 756). Tudo dentro de `#stage` usa esse sistema de coordenadas em pixels. A cena é escalada para caber na tela (`fit()` em `scene.js`), mas o cenário nunca se move.

Para algo se mexer sem "quebrar" a imagem, usamos uma técnica de **deformação na GPU (WebGL)**:

1. Recortamos da imagem só a parte que vai se mexer (folhas, cabeça do pug, rosto, mão).
2. Desenhamos esse recorte num `<canvas>` exatamente em cima do mesmo lugar.
3. Um *shader* (programa da placa de vídeo) **desloca os pixels de forma suave**, com um "peso" que vai de 0 a 1. Nas bordas e nas partes que devem ficar presas, o peso é 0 e o deslocamento é zero. Por isso não existe emenda: em repouso, o recorte é idêntico ao fundo.

É a mesma ideia da ferramenta "dobrar/liquify" de editores de imagem, só que em tempo real. Tudo fica em `resources/js/site/warp.js`, que tem 4 modos:

| Modo | Camada | O que o shader faz |
| --- | --- | --- |
| `0` planta | `plant.png` (folhas recortadas) | Balanço com ondas de baixa frequência que variam com a altura e a posição de cada folha. O peso é 0 no vaso e máximo nas pontas. Rajadas aleatórias somam uma segunda onda. |
| `1` pug | `dog.png` (cabeça + pescoço) | Gira e inclina em torno de um pivô na base do pescoço. O peso vai de 1 (cabeça) a 0 (corpo), então **o pescoço curva junto** e a cabeça nunca se descola. |
| `2` piscar | `face.png` (faixa dos olhos) | Uma "borda de pálpebra" curva desce sobre cada olho. Acima da borda, aparece pele (a faixa logo acima do olho esticada e misturada com a pele abaixo). Na borda, uma linha escura faz os cílios. |
| `3` digitar | `hand.png` (mão direita) | Cada um dos 4 dedos tem uma área de influência elíptica. Quando uma "tecla" é pressionada, só aquele dedo afunda ~1,7 px, e a mão inteira acompanha de leve. |

### 2.2 Como os recortes foram gerados

O script `tools/scene/make_layers.py` (Python) faz tudo a partir de `tools/scene/source.jpg`:

1. **Recorte do pug:** o modelo de IA de remoção de fundo *rembg / IS-Net* recorta a cabeça e o pescoço do pug.
2. **Recorte das folhas:** *alpha matting* (biblioteca *pymatting*). Partimos de um mapa com "certamente folha", "certamente fundo" e "dúvida", e o algoritmo calcula a transparência fina de cada folha. Também estimamos a cor "pura" da folha, sem o fundo misturado.
3. **Fundo limpo:** onde ficavam as folhas e a cabeça do pug, o fundo é reconstruído com *inpainting* (OpenCV) e suavizado. Esse fundo fica escondido atrás das camadas e só aparece nos poucos pixels revelados pelo movimento.
4. **Rosto e mão:** são apenas recortes retangulares da imagem (`face.png`, `hand.png`), porque o deslocamento é zero nas bordas.

Observação: a cena atual usa a **sua versão do `scene.jpg`, sem o painel antigo**. As camadas `face`, `hand`, `neon-*`, `foreground`, `mid` e `scene-back` foram geradas a partir dela. Já `plant.png` e `dog.png` vêm da ilustração original (`tools/scene/source.jpg`), porque nela a planta e a cabeça do pug ainda estão inteiras.

Para trocar a ilustração, rode o script com a nova imagem e ajuste as coordenadas dele e de `resources/views/site/scene.blade.php`.

```bash
pip install rembg onnxruntime opencv-python pillow numpy pymatting
python tools/scene/make_layers.py
```

> Os recortes `face.png` e `hand.png` são gerados direto da `scene.jpg`, com as coordenadas da tabela abaixo.

### 2.3 Onde ajustar cada movimento

Todos os valores estão em `resources/js/site/scene.js`:

| Efeito | Trecho | O que mudar |
| --- | --- | --- |
| Força do vento | `plant?.draw(sec, [2.6, gust, 318, 0])` | `2.6` = amplitude em px nas pontas. `318` = altura (local) do vaso, onde o movimento é zero. |
| Rajadas | `gustTarget = Math.random() < 0.35 ? 0.25 + …` | Chance e intensidade das rajadas. |
| Pug: inclinação | `clamp(dx / 900, -0.2, 0.2)` | Limite em radianos (0,2 ≈ 11°). |
| Pug: virar / olhar | `clamp(dx / 90, -4, 4)` e `clamp(dy / 120, -2.5, 2.5)` | Deslocamento máximo da cabeça em px. |
| Pug: suavidade | `* 0.07` | Quanto maior, mais rápido a cabeça segue o mouse. |
| Pug: pescoço | `[NECK.x, NECK.y, 124, 82]` | Pivô e faixa em que o peso vai de 0 (y=124, corpo) a 1 (y=82, cabeça). |
| Piscar: frequência | `2400 + Math.random() * 3800` | Intervalo entre piscadas, em ms. `0.2` = chance de piscar duas vezes. |
| Piscar: velocidade | `blinkValue()` | 70 ms fechando, 40 ms fechado, 130 ms abrindo. |
| Digitação: ritmo | `nextKey = now + 85 + Math.random() * 150` | Intervalo entre teclas. |
| Digitação: pausas | `700 + Math.random() * 1900` e `1500 + Math.random() * 3500` | Duração das pausas e das rajadas de digitação. |
| Força da tecla | `vec2(-.5, 1.7)` em `warp.js` (modo 3) | Quanto o dedo afunda (x, y) em px. |

Ganchos para testar no console do navegador:

```js
window.__blink()                 // pisca agora
window.__blinkHold = 1           // mantém o olho fechado (0 a 1); use null para voltar
window.__pressHold = [1,0,0,0]   // força a pressão dos 4 dedos; use null para voltar
```

### 2.4 Os outros efeitos da cena

| Efeito | Como | Onde |
| --- | --- | --- |
| Placa neon falhando | Brilho gerado **a partir dos próprios tubos de neon da imagem** (`neon-glow.png`, `logo-glow.png`): segue o contorno exato do quadro. Fica sobreposto com `mix-blend-mode: screen` e a animação `neon` faz a falha. | `.neon-frame`, `.neon-logo` em `site.css` |
| Profundidade (mesa na frente do painel) | `foreground.png`: recorte da mesa, caderno, caneca e placa "Lemos", desenhado **por cima** do painel de perfil. O painel fica "atrás" da mesa, como na foto. | `.fg` em `scene.blade.php` |
| Luminárias pulsando | Gradientes radiais com animação `pulse` | `.lamp-bulb`, `.globe` |
| Luz da tela no rosto | Gradiente azul com `soft-light` e tremulação | `.screen-light` |
| Poeira na luz | Canvas 2D com partículas que só brilham dentro do cone de luz | `drawDust()` em `scene.js` |
| Vapor do café | SVG com 3 curvas subindo | `.steam` |
| Áreas clicáveis | Botões transparentes posicionados na imagem | `data-hot` em `scene.blade.php` e `actions` em `scene.js` |

### 2.5 O painel de perfil sobre a imagem

O painel da ilustração está levemente em perspectiva. O painel HTML (`.ig`) é desenhado num retângulo de 451 × 635 e "projetado" sobre os 4 cantos do painel da imagem com uma matriz `matrix3d` em `site.css`. É uma homografia calculada a partir dos cantos TL(240,17), TR(691,40), BR(692,638) e BL(240,652).

Por isso **o painel não pode ser movido nem ficar transparente**: ele cobre o painel original da imagem. A mesa e a placa "Lemos" vêm depois do painel no HTML (camada `.fg`) para ficarem na frente dele.

### 2.6 Navegação lateral (desktop)

Os pontos à direita ficam numa cápsula de vidro:
- a seção atual vira uma barra laranja com o nome;
- a próxima pulsa e mostra "Próximo · nome";
- passando o mouse, todos os nomes aparecem;
- a seta laranja embaixo leva para a próxima seção.

O código fica em `fullpage.js` (função `mark`), e os estilos, em `.dots` no `site.css`.

### 2.7 Sem WebGL ou com "reduzir movimento"

- **Sem WebGL:** as camadas aparecem como imagens paradas (`.cut`), sem buraco na cena.
- **Com "reduzir movimento" ligado no sistema:** nenhuma animação roda e o conteúdo aparece direto.

---

## 3. Efeitos de scroll

Arquivo: `resources/js/site/effects.js` (GSAP + ScrollTrigger). Cada seção tem um efeito diferente:

| Seção | Efeito | Tipo |
| --- | --- | --- |
| Início | **Mergulho no notebook:** a seção fica fixa, a câmera dá zoom no notebook, a tela acende em azul e escurece até a cor da próxima seção. | fixo + acompanha o scroll |
| Desenvolvimento | Título vira **letra por letra** em 3D. Os cards **caem do topo e quicam**. O terminal **gira em 3D** até ficar de frente e começa a digitar. | ao entrar / acompanha o scroll |
| Design | As letras do título vêm **espalhadas e giradas** e se juntam. O mockup **se monta** com as peças voando para o lugar. Os cards são **distribuídos como cartas**. | acompanha o scroll / ao entrar |
| Processo | Seção **fixa**: a palavra gigante troca (Code → Build → Automate → Scale → Succeed) com giro 3D, a linha se preenche e as etapas acendem. A cor de fundo muda a cada etapa. | fixo + acompanha o scroll |
| Projetos | **Anel 3D** de cards que gira com o scroll. As setas levam ao próximo card. | fixo + acompanha o scroll |
| Contato | As letras do título **caem na tela** e quicam. O formulário **abre como a tampa de um notebook**. | ao entrar |

**Glossário:**
- **Acompanha o scroll** (*scrub*): a animação segue a barra de rolagem; ao voltar, ela volta junto.
- **Ao entrar:** a animação toca quando o elemento entra na tela e volta ao sair.
- **Fixo** (*pin*): a seção fica parada enquanto o scroll avança a animação.

**No celular** (largura < 900 px), as seções não ficam fixas. O anel de projetos vira carrossel com arraste, o processo vira lista vertical, e as letras e os cards continuam animados.

### Como reutilizar um efeito

Os efeitos são ligados por atributos no HTML:

```html
<h2 data-fx="flip">…</h2>      <!-- letras viram em 3D -->
<h2 data-fx="scatter">…</h2>   <!-- letras espalhadas se juntam com o scroll -->
<h2 data-fx="drop">…</h2>      <!-- letras caem e quicam -->
<div data-fx="fall">…</div>    <!-- filhos caem do topo -->
<div data-fx="deal">…</div>    <!-- filhos distribuídos como cartas -->
<div data-fx="term">…</div>    <!-- gira em 3D até ficar de frente -->
<div data-fx="assemble">…</div><!-- peças .blk/.sw voam até o lugar -->
<form data-fx="lid">…</form>   <!-- abre como tampa -->
```

Para criar um efeito novo, adicione um bloco em `initEffects()` seguindo o mesmo padrão. Duas regras evitam bugs:

- **Não use `transition: transform` no CSS** de um elemento que o GSAP anima. A transição do CSS "briga" com o GSAP e o elemento fica parado no meio do caminho, com cards tortos e sobrepostos. Para o efeito de hover, use a propriedade independente `translate` (ex.: `.card:hover { translate: 0 -6px }`).
- **Seções fixas (`pin`) são criadas antes dos demais efeitos** (primeiro bloco de `initEffects()`), porque elas adicionam espaço à página. Uma seção fixa nova deve entrar nesse bloco. A documentação do GSAP está em https://gsap.com/docs/v3/Plugins/ScrollTrigger/. Elementos com a classe `.rv` continuam usando a revelação simples por CSS.

---

## 4. Mensagens de contato: como configurar o envio

### 4.1 O caminho de uma mensagem

```
Formulário (seção Contato)  ─┐
                              ├─▶ POST /leads ─▶ InteractionController@lead
Conversa no DM               ─┘        │
                                        ├─ valida (e-mail obrigatório, anti-spam "honeypot")
                                        ├─ grava na tabela leads (origem: form ou dm)
                                        └─ se houver "E-mail que recebe os contatos" no perfil:
                                             envia a notificação App\Notifications\NewLead
```

Os contatos **sempre ficam salvos** no painel, em **Contatos**. O e-mail é um aviso a mais.

### 4.2 Passo a passo

1. Em `/admin/perfil`, preencha **"E-mail que recebe os contatos"**.
2. No `.env`, configure o envio. Alguns exemplos:

**Para testar sem enviar** (a mensagem vai para `storage/logs/laravel.log`):

```env
MAIL_MAILER=log
```

**SMTP genérico** (Hostinger, Locaweb, Zoho, o provedor do seu domínio):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.seudominio.com.br
MAIL_PORT=587
MAIL_USERNAME=contato@seudominio.com.br
MAIL_PASSWORD=sua-senha
MAIL_FROM_ADDRESS=contato@seudominio.com.br
MAIL_FROM_NAME="Lemos Dev Studio"
```

**Gmail / Google Workspace:** use uma *senha de app*, não a senha normal. Ela é criada em Conta Google › Segurança › Senhas de app.

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=voce@gmail.com
MAIL_PASSWORD=senha-de-app-de-16-letras
MAIL_FROM_ADDRESS=voce@gmail.com
```

**Serviços transacionais** (Resend, Postmark, Mailgun, Amazon SES): são mais confiáveis para não cair no spam. Instale o pacote indicado na documentação do Laravel (https://laravel.com/docs/mail) e troque `MAIL_MAILER`.

> Na porta **587** o TLS é ativado sozinho (deixe `MAIL_SCHEME` vazio). Se o provedor usar a porta **465**, defina `MAIL_SCHEME=smtps`.

3. Rode `php artisan config:clear` e envie um contato de teste pelo site.

### 4.3 Para não deixar o visitante esperando

Hoje o e-mail é enviado na hora, dentro da própria requisição. Se o SMTP for lento, o formulário demora a responder. Para mandar em segundo plano:

1. Em `app/Notifications/NewLead.php`, troque `class NewLead extends Notification` por `class NewLead extends Notification implements ShouldQueue`. Adicione também `use Illuminate\Bus\Queueable;`, `use Illuminate\Contracts\Queue\ShouldQueue;` e `use Queueable;` dentro da classe.
2. Mantenha `QUEUE_CONNECTION=database` no `.env`.
3. Deixe um processo `php artisan queue:work` rodando no servidor. Use Supervisor ou o agendador da hospedagem.

> Sem o `queue:work` rodando, os e-mails ficam parados na fila. Por isso o padrão é enviar na hora.

### 4.4 Proteção contra spam já incluída

- **Campo invisível ("honeypot"):** robôs que preenchem o campo `website` são recusados.
- **Limite:** 5 contatos por minuto por IP.
- **Validação:** o e-mail precisa ser válido e a mensagem tem até 3.000 caracteres.

Se o spam aumentar, dá para adicionar o Cloudflare Turnstile (gratuito). Ele é um widget no formulário com validação no `InteractionController@lead`.

---

## 5. O chat (DM): como funciona, se é real e como melhorar

### 5.1 Ele é real?

**É um assistente roteirizado, não um chat ao vivo.** As respostas são automáticas e seguem um roteiro fixo, escrito em `resources/js/site/stores.js` (store `dm`). Ninguém responde em tempo real.

O resultado, porém, **é real**: no fim da conversa, os dados viram um contato salvo no banco (origem "DM") e você recebe o e-mail, se estiver configurado.

### 5.2 O roteiro atual

| Etapa | O bot diz | O visitante responde |
| --- | --- | --- |
| 0 | "Manda BUILD…" | Precisa digitar a palavra-chave (configurável em **Perfil do site › Palavra do DM**) |
| 1 | "Que tipo de projeto?" (botões) | Web App, API / Integração, SaaS, Automação, Design |
| 2 | "Conta em uma frase o que você precisa" | Texto livre (vira a mensagem do contato) |
| 3 | "Qual o seu e-mail?" | E-mail validado; o envio é feito para `POST /leads` com `source: dm` |
| 4 | "Recebido!" | O botão "Ver serviços" leva à seção Desenvolvimento |

Para mudar os textos ou as opções, edite as frases e a lista `TYPES` em `stores.js`. Depois rode `npm run build`.

### 5.3 Como melhorar (do mais simples ao mais completo)

1. **Salvar a conversa inteira.** Hoje só o tipo de projeto, a frase e o e-mail são salvos. Dá para enviar `msgs` junto e guardar numa coluna `transcript` (JSON) em `leads`.

2. **Aviso instantâneo no celular.** No `InteractionController@lead`, além do e-mail, envie uma mensagem para você pelo Telegram (Bot API, gratuito) ou pela API oficial do WhatsApp Business (Cloud API). Assim você responde em minutos.

3. **Chat ao vivo de verdade (você responde pelo painel).**
   - **Banco:** tabelas `conversations` (visitante, status) e `messages` (conversa, autor, texto).
   - **Tempo real:** use **Laravel Reverb**, o servidor WebSocket oficial e gratuito, com **Laravel Echo** no navegador. Configure com `php artisan install:broadcasting`.
   - **Site:** o DM passa a enviar mensagens para `POST /chat/{conversa}/messages` e a ouvir novas mensagens pelo canal da conversa.
   - **Painel:** uma tela "Conversas" no admin para você ler e responder. Quando você estiver offline, o bot atual assume e coleta o contato.

4. **Assistente com IA** (responde dúvidas sobre serviços, prazos e tecnologias).
   - **Servidor:** uma rota `POST /chat/ai` chama a API de um modelo de linguagem, por exemplo a API do Claude, da Anthropic. Um texto de instrução descreve seus serviços, faixas de preço e o que **não** prometer.
   - **Segurança:** a chave da API fica **só no `.env` do servidor** e nunca no JavaScript. Limite as mensagens por visitante e o tamanho das respostas.
   - **Coleta do contato:** quando a conversa amadurece, o assistente pede o e-mail e grava o contato como hoje.
   - **Transparência:** deixe claro na interface que é um assistente automático.

5. **Integração com CRM.** Envie cada contato para Pipedrive, HubSpot, RD Station ou Notion pela API deles, dentro do mesmo controller ou num *job* em fila.

---

## 6. Como atualizar o conteúdo da tela

Entre em `/login` com sua conta. O primeiro cadastro é feito em `/register`, que fecha depois.

| O que aparece no site | Onde editar no painel | Observações |
| --- | --- | --- |
| @, nome, categoria, bio, link, seguidores, seguindo, selo de verificado | **Perfil do site** | A bio aceita uma linha por item (pode ter emoji). |
| Foto do perfil (avatar) | **Perfil do site › Foto do perfil** | Quadrada, mínimo 240 × 240. |
| Palavra do DM (BUILD) | **Perfil do site › Palavra do DM** | Muda o chat, os botões e os títulos que a citam. |
| Posts e reels (imagem, título, legenda, curtidas iniciais, ordem, rascunho) | **Posts** | Imagem 4:5 de até 4 MB. Comentários podem ser apagados na edição do post. |
| Destaques (stories) | **Destaques** | Um slide por linha: `Título \| Texto`. O destaque `sobre` abre pelo avatar e o `projetos` pelo notebook da cena. |
| Cards de Desenvolvimento e Design | **Serviços** | Escolha a seção, o ícone, o título, a descrição e as tags (separadas por vírgula). |
| Projetos (anel 3D) | **Projetos** | Imagem 16:10, tags e link opcional. Funciona melhor com 4 a 8 projetos. |
| Contatos recebidos | **Contatos** | Os não lidos aparecem em negrito; ao abrir, viram lidos. |
| Visitas dos últimos 30 dias | **Painel** e o botão "Painel profissional" do site | Contadas uma vez por sessão. |

### Textos que ficam no código

Estes textos são fixos e devem ser editados direto nos arquivos. Depois rode `npm run build` se mexer em JS ou CSS.

| Texto | Arquivo |
| --- | --- |
| Títulos e parágrafos das seções (Desenvolvimento, Design, Contato) | `resources/views/site/sections.blade.php` |
| As 5 etapas do Processo e as palavras gigantes | `resources/views/site/sections.blade.php` |
| Linhas do terminal | `TERM` em `resources/js/site/fullpage.js` |
| Falas do personagem ao clicar | `lines` em `resources/js/site/scene.js` |
| Roteiro do DM | `resources/js/site/stores.js` |
| Opções do formulário (Web App, API…) | `options` em `contactForm`, `stores.js` |

---

## 7. Testes, publicação e problemas comuns

### Testes

```bash
php artisan test
```

`tests/Feature/SiteTest.php` cobre:
- a home;
- seguir, curtir e comentar;
- contato pelo formulário e pelo DM, inclusive o anti-spam;
- as visitas;
- as páginas do painel;
- a edição de perfil e de destaques;
- o fechamento do cadastro.

### Checklist de publicação

1. Configure o `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, o banco MySQL e o e-mail.
2. Rode, nesta ordem:
   - `composer install --no-dev --optimize-autoloader`
   - `php artisan migrate --force`
   - `php artisan db:seed --force` (só na primeira vez)
   - `php artisan storage:link`
   - `npm ci && npm run build`
   - `php artisan optimize`
3. Aponte o domínio para a pasta `public/`.
4. Crie sua conta em `/register` e confira que o cadastro fechou.

### Problemas comuns

| Sintoma | Causa provável | Solução |
| --- | --- | --- |
| Imagens enviadas pelo painel não aparecem | Falta o link do storage | `php artisan storage:link` |
| Contato salvo, mas o e-mail não chega | `MAIL_*` não configurado, ou e-mail do perfil vazio | Seção 4. Veja também `storage/logs/laravel.log` |
| Planta, pug, olhos e dedos parados | Navegador sem WebGL ou "reduzir movimento" ligado | Comportamento esperado; a cena continua íntegra |
| Cards ou letras parados tortos no meio da animação | `transition: transform` no CSS do elemento | Use `translate` no hover (veja a seção 3) |
| Efeitos de scroll "pulando" | Alturas mudaram depois do carregamento | Já há `ScrollTrigger.refresh()` no `load`; após mudanças grandes, recarregue |
| `/register` dá 404 | Já existe um usuário (proteção) | `ALLOW_REGISTRATION=true` no `.env` temporariamente |
| Mudança em JS/CSS não aparece | Assets não recompilados | `npm run build` (ou deixe `npm run dev` rodando) |

---

## 8. Versão para celular

Abaixo de **768 px** de largura, o site muda de layout. O desktop continua igual.

| Parte | Como fica no celular | Arquivo |
| --- | --- | --- |
| Home | A cena ocupa a tela inteira, enquadrada em você e no pug: da cabeça (y 190) às patas (y 735). O `fit()` calcula a escala para caber entre a barra do topo e a chamada de baixo. A barra do topo tem o seu @ e os ícones; embaixo ficam a chamada e os botões "Mandar BUILD" e "Ver perfil". | `scene.blade.php` (`.m-herobar`, `.m-caption`) e `fit()` em `scene.js` |
| Pug no celular | A cabeça segue a **inclinação do aparelho** (giroscópio, evento `deviceorientation`). A primeira leitura vira o "centro". Se não houver sensor, ele segue o toque e, parado, olha em volta sozinho. | `scene.js` (bloco "o pug segue a inclinação do aparelho") |
| Perfil (estilo Instagram) | Abre como uma tela por cima, pela aba **Perfil** da barra inferior ou pelo botão "Ver perfil". A seta no topo volta para o início. | `resources/views/site/mobile-profile.blade.php` |
| Navegação | Barra inferior fixa: Início, Serviços, botão de DM em destaque, Projetos e Perfil (com a sua foto). A aba da seção visível fica acesa. | `mobile-profile.blade.php` (`.m-nav`), `ui.go()` em `stores.js` e `fullpage.js` |
| Janelas | Stories, posts e DM abrem em tela cheia. O painel profissional e o menu sobem de baixo. | bloco `CELULAR` em `site.css` |
| Seções | Sem seções fixas. Os cards de serviço sobem com um leve giro, sem passar por cima do título. O processo vira lista e os projetos viram carrossel com arraste. | `effects.js` |

### Giroscópio: o que saber

| Plataforma | Como funciona |
| --- | --- |
| **Android** | Funciona direto, mas **o site precisa estar em HTTPS**. Em `http://` (ou num IP da rede local) o navegador não envia os dados do sensor. |
| **iPhone / iPad** | A Apple exige que a pessoa toque num botão e aceite a permissão. Por isso aparece o botão "Toque para o pug seguir o celular". Depois de aceita, a dica some sozinha. |
| **Sem sensor ou permissão negada** | O pug segue o toque na tela e, parado por 3 s, olha em volta sozinho. |

Para testar no computador, use as DevTools do Chrome (⋮ › More tools › Sensors › Orientation) ou rode no console:

```js
dispatchEvent(Object.assign(new Event('deviceorientation'), { gamma: 30, beta: 45 }))
```

Para mudar a sensibilidade, ajuste `tilt.x * 9` e `tilt.y * 6` no `loop` de `scene.js`.

Regras seguidas:
- **Toque:** todos os alvos de toque têm pelo menos 44 px e os botões ficam afastados entre si.
- **Telas com notch:** a barra inferior respeita a área segura do iPhone (`env(safe-area-inset-bottom)`).

Para mudar o ponto de quebra, troque `767px` no bloco `CELULAR` de `site.css`, em `phone` (`scene.js`) e em `effects.js`.

---

## 9. Clima, horário, luz viva e profundidade

### 9.1 O que muda na cena

| Situação | O que acontece |
| --- | --- |
| **Dia** | Céu azul na janela, prédios mais claros, cena um pouco mais luminosa. As luminárias ficam fracas. Com sol, entram feixes de luz pela janela. |
| **Tarde** (e amanhecer) | Céu rosa e dourado, luz quente na cena e feixes dourados com sol. |
| **Noite** | Céu escuro com estrelas, cidade escurecida e cena mais escura. Neon e luminárias ficam no máximo. |
| **Nublado** | Céu cinza e nuvens passando devagar. |
| **Chuva** | Nuvens, gotas caindo lá fora e gotas paradas e escorrendo no vidro, com rastro. A cena fica menos saturada. |
| **Tempestade** | Chuva forte, nuvens mais rápidas e relâmpagos que iluminam a janela. |

O horário vem do **relógio de quem visita**:
- **Tarde:** das 2h30 antes do pôr do sol até 25 min depois, e no amanhecer, que tem a mesma luz dourada.
- **Noite:** depois disso, até 40 min antes do nascer do sol.
- **Dia:** o resto.

Os horários de nascer e pôr do sol vêm da API do clima. Sem a API, valem 6h e 18h30.

### 9.2 De onde vem o clima

```
Navegador ──GET /ambiente──▶ InteractionController@ambient ──▶ App\Services\WeatherService ──▶ Open-Meteo
                                (cache de 15 min por coordenada)
```

- **Padrão:** o clima da **cidade do estúdio**, configurada em **Painel › Perfil do site** (cidade, latitude e longitude; o padrão é São Paulo).
- **Visitante:** no seletor da cena há o botão **"Usar minha localização"**. O navegador pede permissão e, se o visitante aceitar, a cena passa a mostrar o clima dele. Nada disso é salvo.
- **Escolha manual:** no mesmo seletor dá para escolher **Dia, Tarde ou Noite** e **Sol, Nublado, Chuva ou Tempestade**. Isso também serve para mostrar a um cliente. "Voltar ao automático" desfaz a escolha.
- **Se a API falhar:** a cena continua funcionando, com o horário pelo relógio e o clima limpo.

Conversão dos códigos meteorológicos (WMO): `0–1` céu limpo · `2–3`, neblina e neve viram nublado · `51–67` e `80–82` chuva · `95–99` tempestade (`WeatherService::condition`).

**Licença da Open-Meteo:** o uso gratuito é **não comercial**. Como o site é de uma empresa, o recomendado é assinar o plano comercial e colocar a chave no `.env`:

```env
OPEN_METEO_API_KEY=sua-chave
```

Com a chave, o serviço passa a usar o servidor comercial (`customer-api.open-meteo.com`) automaticamente.

### 9.3 Como foi feito

| Camada | Técnica | Arquivo |
| --- | --- | --- |
| Céu, estrelas e nuvens | Gradientes e uma textura de nuvens recortados pela **máscara do céu** (`mask-sky.png`, só o céu atrás dos prédios) | `.amb-sky`, `.amb-stars`, `.amb-clouds` em `site.css` |
| Cidade e relâmpago | Camada recortada pela **máscara do vidro** (`mask-glass.png`: só os vidros, sem esquadria, vaso e folhas) | `.amb-city`, `.amb-flash` |
| Chuva no vidro | Canvas 2D: gotas caindo e gotas escorrendo, recortadas pela máscara do vidro | `initAmbientScene()` em `resources/js/site/ambient.js` |
| Feixes de sol | SVG desfocado com `mix-blend-mode: screen` | `.amb-beams` em `scene.blade.php` |
| Cor da cena por horário e clima | Filtro CSS (`--grade`) aplicado nas camadas da imagem (`.grade`) | `GRADE` e `WGRADE` em `ambient.js` |
| Estado | `#inicio` recebe `data-time` e `data-weather`; o CSS reage a esses atributos | `ambient.js` (store `amb`) |

### 9.4 Luz viva

- **O neon falha de verdade.** Em intervalos aleatórios, o tubo apaga: uma camada com o formato exato do tubo (`neon-off.png`) o escurece. O brilho, o reflexo laranja na parede (`.wall-spill`) e a luz no rosto (`.rim-light`) somem junto.
- **Controle pelo JavaScript.** As falhas são comandadas pela variável `--neon`, de 0 a 1, em `ambient.js`.
- **Intensidade por horário.** As luminárias e o neon variam com o horário pela variável `--lights`: 0,4 de dia, 0,75 à tarde e 1 à noite.

### 9.5 Profundidade no mergulho

A cena agora tem 4 camadas que avançam em **velocidades diferentes** quando o visitante rola a página, como uma câmera entrando no ambiente:

| Camada | Conteúdo | Zoom no fim do mergulho |
| --- | --- | --- |
| `.ly-back` | Parede, janela, clima, planta e luzes | 2,3× |
| `.ly-ui` | Painel de perfil e áreas clicáveis | 2,3× (acompanha o fundo) |
| `.ly-mid` | Você, a poltrona e o pug (`mid.png`, recortado com IA) | 3,3× |
| `.ly-front` | Mesa, caderno, caneca e placa | 5× (passa pela câmera e some) |

**Como as camadas se separam sem buraco:**
- **Em repouso:** a cena usa a imagem original (`scene.jpg`).
- **Ao começar o mergulho:** ela dá lugar a `scene-back.jpg`, uma versão sem você, sem o pug e sem a mesa, com o fundo preenchido. Assim as camadas se separam sem deixar buracos.
- **Ajustes:** as velocidades ficam no início de `initEffects()` (`effects.js`).

### 9.6 Celular

No celular a janela fica fora do enquadramento. Por isso aparecem a **cor da cena** (dia, tarde ou noite), os **feixes de sol** no chão e o **seletor de clima**, que fica abaixo do seu @.

Uma ideia para depois: "gotas na lente" sobre a cena inteira quando chover.

---

## 10. Leitura por agentes de IA (JSON-LD, llms.txt, Markdown, MCP, WebMCP)

O site foi preparado para que ferramentas como ChatGPT e Claude consigam entender e usar o conteúdo. Tudo sai de uma única classe, `app/Services/SiteContent.php`, que lê perfil, serviços e projetos do banco. **Ao editar o conteúdo no painel admin, todos os itens abaixo se atualizam sozinhos.**

| O quê | Onde | Para que serve |
|---|---|---|
| JSON-LD | `<head>` de toda página (`components/site-layout.blade.php`) | Diz ao agente quem você é: `ProfessionalService`, `WebSite`, `WebPage`, catálogo de serviços (`OfferCatalog`) e projetos (`ItemList`). |
| `sameAs` | `.env` → `SITE_SAME_AS` | Perfis externos (LinkedIn, GitHub, Instagram, Behance), separados por vírgula. O link do perfil (`link_url`) entra automaticamente. |
| Páginas institucionais | `/sobre`, `/contato`, `/termos`, `/privacidade` (`resources/views/pages/`) | Sobre, contato e legal, linkados no rodapé. **Revise os textos de Termos e Privacidade com seu advogado** antes de publicar. |
| llms.txt | `/llms.txt` | Resumo do site com links das páginas principais, no formato llmstxt.org. |
| Markdown | `/index.md`, ou `/` com `Accept: text/markdown` | Versão leve da página inicial. Navegadores continuam recebendo HTML. |
| Cabeçalho `Link` | Resposta de `/` (middleware `AgentHeaders`) | Aponta llms.txt, Markdown e o MCP Server Card (RFC 8288). |
| Content Signals | Cabeçalho `Content-Signal` e `public/robots.txt` | Política de uso do conteúdo. Padrão: `search=yes, ai-input=yes, ai-train=no`. Mude em `SITE_CONTENT_SIGNAL` e no `robots.txt`. |
| MCP Server Card | `/.well-known/mcp/server-card.json` | Descreve o servidor MCP (nome, versão, endpoint, capacidades). |
| Servidor MCP | `POST /mcp` (`AgentController`) | JSON-RPC: `obter_perfil`, `listar_servicos`, `listar_projetos`, `enviar_pedido_de_contato`. |
| WebMCP | `resources/js/site/webmcp.js` | Registra as mesmas ferramentas em `navigator.modelContext` para agentes dentro do navegador, mais `ir_para_secao` na home. |

### O que configurar

1. `APP_URL` no `.env` **precisa** ser o endereço público (`https://seudominio.com.br`), porque os links do JSON-LD, do llms.txt e do server card usam esse valor.
2. `SITE_SAME_AS=https://www.linkedin.com/in/...,https://github.com/...` com seus perfis reais.
3. `contact_email` no painel (Perfil do site): aparece no JSON-LD e recebe aviso de cada pedido feito por agentes.
4. Depois de publicar, rode a verificação de agentes de novo.

### Segurança do servidor MCP

- As ferramentas de leitura só expõem o que já é público no site.
- `enviar_pedido_de_contato` cria um *lead* com origem `agent` (aparece em Admin → Leads), com validação, limite de 60 requisições por minuto no `/mcp` e o mesmo e-mail de aviso do formulário. A descrição da ferramenta orienta o agente a só usá-la quando o usuário pedir.
- `/mcp` fica fora da proteção CSRF (agentes não têm cookie). Não coloque nessa rota nada que mude dados sensíveis.

### Testar na mão

```
curl -s https://seudominio.com.br/llms.txt
curl -s -H "Accept: text/markdown" https://seudominio.com.br/
curl -sI https://seudominio.com.br/ | grep -i "^link\|content-signal"
curl -s https://seudominio.com.br/.well-known/mcp/server-card.json
curl -s -X POST https://seudominio.com.br/mcp -H "Content-Type: application/json" \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/list"}'
```

O WebMCP só aparece em navegadores que já implementam `navigator.modelContext`; nos demais o código simplesmente não faz nada.
