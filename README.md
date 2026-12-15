# Lemos Dev Studio — site portfólio

Site em página única (fullpage), montado sobre a ilustração do estúdio. As partes animadas foram recortadas da própria imagem:

- **Planta:** só as folhas, recortadas do fundo, balançam ao vento (deformação na GPU, com WebGL), com rajadas aleatórias. O fundo fica parado.
- **Pug:** a cabeça acompanha o mouse e o pescoço curva junto, sem se descolar do corpo. Clicando nele, ele late e sacode a cabeça.
- **Personagem:** cada dedo aperta as teclas separadamente, com pausas, e a pálpebra desce de verdade quando ele pisca. Tudo é deformação suave da própria imagem, sem recortes visíveis. A luz da tela tremula no rosto.
- **Luzes e café:** a placa neon falha de vez em quando, as luminárias pulsam, há poeira na luz e vapor sai do café.

**Clima e horário reais:** a janela mostra dia, tarde ou noite pelo relógio do visitante. O clima (sol, nublado, chuva ou tempestade) é o da cidade do estúdio, ou o do visitante se ele permitir. Há chuva escorrendo no vidro, relâmpagos e feixes de sol. O neon falha e apaga o reflexo na parede, e o mergulho do scroll tem profundidade 3D em camadas. Detalhes na seção 9 da documentação.

**Painel de perfil funcional.** Ele fica em cima do painel da imagem:

- **Perfil:** seguir, compartilhar e "Painel profissional", com as visitas reais dos últimos 30 dias.
- **Destaques:** abrem stories com barra de progresso. O avatar abre o story "sobre".
- **Posts e reels:** curtir, inclusive com toque duplo, e comentar. Tudo é salvo no banco.
- **DM:** o visitante digita **BUILD**, escolhe o tipo de projeto e deixa o e-mail, que vira um contato no painel.

**Efeitos de scroll** (GSAP), um diferente por seção:

- **Início:** mergulho no notebook.
- **Desenvolvimento:** cards caindo.
- **Design:** mockup se montando.
- **Processo:** seção fixa com palavras girando.
- **Projetos:** anel 3D.
- **Contato:** letras caindo.

**Painel administrativo (Breeze)** em `/dashboard`. Nele você edita o perfil, os posts e comentários, os destaques, os serviços e os projetos, e lê os contatos recebidos.

> **Documentação completa:** [`docs/DOCUMENTACAO.md`](docs/DOCUMENTACAO.md). Ela explica como os efeitos foram feitos, como configurar o e-mail dos contatos, como o chat funciona e como melhorá-lo, e como atualizar o conteúdo.

## Stack

- **Laravel 13** (PHP 8.4+)
- **Blade + Tailwind CSS + Alpine.js**
- **SQLite** (desenvolvimento) / **MySQL** (produção)
- **Laravel Breeze** (autenticação)

## Requisitos

- PHP 8.4+
- Composer
- Node.js 18+ e npm
- Extensões PHP: `pdo_sqlite` ou `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # no Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build                          # ou: npm run dev
php artisan serve
```

Abra `http://localhost:8000`.

**Primeiro acesso ao painel:** crie sua conta em `/register`. O cadastro fecha sozinho assim que existe um usuário. Para reabrir, use `ALLOW_REGISTRATION=true` no `.env`.

## Produção (MySQL)

No `.env`:

```
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=...
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
MAIL_MAILER=smtp        # para receber os contatos por e-mail
```

Depois rode `php artisan migrate --seed --force`, `php artisan storage:link`, `npm run build` e `php artisan optimize`.

Em **Perfil do site**, no painel, informe o e-mail que recebe os contatos. Cada pedido do formulário ou do DM dispara uma notificação.

## Deploy na Hostinger

Gera a pasta `dist/hostinger/` e o ZIP `dist/lemos-dev-studio-hostinger.zip` (mesmo padrão do HomeCare / Leva Já):

```powershell
.\scripts\pack-hostinger.bat
# ou:
.\scripts\pack-hostinger.ps1
```

Envie o conteúdo do ZIP para `public_html`, configure o `.env` (há um `.env.example` de produção no pacote) e finalize no SSH conforme `deploy/hostinger/INSTALL.md` (também vai dentro do ZIP).

## Onde mexer

| O quê | Arquivo |
| --- | --- |
| Cena, camadas e áreas clicáveis | `resources/views/site/scene.blade.php` |
| Painel de perfil | `resources/views/site/panel.blade.php` |
| Seções (dev, design, processo, projetos, contato) | `resources/views/site/sections.blade.php` |
| Stories, post, DM e gráfico | `resources/views/site/overlays.blade.php` |
| Animações da cena (vento, pug, piscar, poeira) | `resources/js/site/scene.js` |
| Deformação das camadas na GPU (planta, pug, piscar, dedos) | `resources/js/site/warp.js` |
| Estado e chamadas à API (Alpine stores) | `resources/js/site/stores.js` |
| Efeitos de scroll | `resources/js/site/effects.js` |
| Navegação, terminal e carrossel | `resources/js/site/fullpage.js` |
| Estilos do site | `resources/css/site.css` |
| Rotas | `routes/web.php` |
| Conteúdo inicial | `database/seeders/PortfolioSeeder.php` |

### Coordenadas da cena

Tudo dentro de `#stage` usa o sistema de pixels da imagem original (1344 × 756). Para posicionar algo novo, pegue a coordenada na imagem e use `left`/`top` em px. O painel de perfil é projetado sobre o painel da imagem com um `matrix3d`, em `.ig` no `site.css`.

### Trocar a imagem

As camadas (`public/images/scene`) são geradas a partir de `tools/scene/source.jpg` por `tools/scene/make_layers.py`. Esse script usa Python com rembg e OpenCV. Se trocar a ilustração, ajuste as coordenadas no script e na cena.

## Testes

```bash
php artisan test
```

`tests/Feature/SiteTest.php` cobre a home, seguir, curtir, comentar, os contatos (formulário e DM), as visitas, o acesso ao painel e o fechamento do cadastro.
