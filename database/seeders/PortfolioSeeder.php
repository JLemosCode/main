<?php
namespace Database\Seeders;

use App\Models\Highlight;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Conteúdo inicial do site. Tudo pode ser editado depois em /dashboard.
 * Textos de projetos são exemplos: troque pelos seus cases reais.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(['id' => 1], [
            'handle' => 'jlemos',
            'name' => 'Jorge Lemos',
            'category' => 'Estúdio de design & software',
            'bio' => "🚀 Desenvolvedor | Designer \n🧩 Web Apps | APIs | SaaS | Layouts \n📈 Vamos escalar sua demanda com tecnologia\n💬 Mande \"BUILD\" no DM para projetos",
            'link_label' => 'linkedin',
            'link_url' => 'https://www.linkedin.com/in/lemosjorge',
            'followers' => 0,
            'following' => 0,
            'dm_keyword' => 'BUILD',
            'verified' => false,
        ]);

        $highlights = [
            ['projetos', 'Projetos', '#ff8a2a', [
                ['Plataforma SaaS de agendamento', 'Que tal um sistema na nuvem que permite seu cliente marcar horários, aulas, salas ou serviços online de forma automática?'],
                ['Integração ERP ↔ e-commerce', 'Estoque e pedidos sincronizados a cada minuto, tchau planilhas.'],
                ['Portal do cliente', 'Segunda via, chamados e relatórios num só lugar.'],
            ]],
            ['servicos', 'Serviços', '#3d82ff', [
                ['Web Apps', 'Sistemas sob medida, rápidos e seguros.'],
                ['APIs & Integrações', 'REST, webhooks, filas e conectores com qualquer serviço.'],
                ['Design de interfaces', 'UI/UX, páginas web e identidade visual.'],
            ]],
            ['resultados', 'Resultados', '#16a34a', [
                ['O que eu meço', 'Tempo economizado, erros evitados e conversão das páginas web.'],
                ['Como eu mostro', 'Relatório simples ao fim de cada sprint, com o antes e o depois.'],
            ]],
            ['dicas', 'Dicas', '#eab308', [
                ['Dica 1', 'Comece pelo processo que mais dói. Automatize um de cada vez.'],
                ['Dica 2', 'Valide com um protótipo clicável antes de codar tudo.'],
                ['Dica 3', 'Logs e monitoramento desde o dia 1 economizam semanas.'],
            ]],
            ['clientes', 'Clientes', '#9b5cff', [
                ['Para quem eu trabalho', 'Pequenas e médias empresas, startups e agências que precisam de um time técnico sob demanda.'],
                ['Quer ser o próximo?', 'Mande BUILD no DM.'],
            ]],
            ['sobre', 'Sobre', '#ff8a2a', [
                ['Oi, eu sou o Lemos', 'Desenvolvedor de software e designer. Transformo ideias em sistemas que funcionam.'],
                ['Minha stack', 'PHP, React, Tailwind, jQuery, MySQL, Redis, Docker e Figma.'],
                ['Bora construir?', 'Toque em Contato ou mande BUILD no DM.'],
            ]],
        ];

        foreach ($highlights as $i => [$slug, $name, $color, $slides]) {
            $h = Highlight::query()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'color' => $color,
                'icon_path' => $slug === 'sobre' ? null : "images/seed/hl-{$slug}.png",
                'visible' => $slug !== 'sobre', // "sobre" abre pelo avatar
                'sort' => $i,
            ]);
            $h->slides()->delete();
            foreach ($slides as $j => [$title, $body]) {
                $h->slides()->create(['title' => $title, 'body' => $body, 'sort' => $j]);
            }
        }

        Post::query()->delete();
        $posts = [
            ['post', 'Das ideias a soluções poderosas', 'Todo projeto começa com uma conversa e termina com um sistema rodando. Do rascunho ao deploy.', 'post-1.jpg', 48],
            ['post', 'Sistemas inteligentes, negócios melhores', 'Painéis que mostram o que importa: vendas, estoque e operação em tempo real.', 'post-2.jpg', 61],
            ['post', 'Automatize. Escale. Tenha sucesso.', 'Tarefas repetitivas viram jobs em fila. Sua equipe foca no que gera resultado.', 'post-3.jpg', 73],
            ['post', 'Develop. Innovate. Grow.', 'O lema do estúdio, em breve esta versão na parede.', 'post-4.jpg', 39],
            ['post', 'Code. Build. Automate. Scale. Succeed.', 'O método que guia cada projeto, do primeiro commit ao resultado.', 'post-5.jpg', 55],
            ['post', 'Conheça o mascote do estúdio', 'Revisor oficial de pull requests. Aprova tudo em troca de petisco.', 'post-6.jpg', 82],
            ['reel', 'Um dia de código', 'Bastidores: café e muito deploy.', 'reel-1.jpg', 120],
            ['reel', 'Combustível do dev', 'Nenhuma feature sai sem café.', 'reel-2.jpg', 94],
            ['reel', 'O estúdio à noite', 'Luz baixa, foco alto.', 'reel-3.jpg', 101],
        ];

        foreach ($posts as $i => [$type, $title, $caption, $img, $likes]) {
            Post::create(['type' => $type, 'title' => $title, 'caption' => $caption, 'image_path' => "images/seed/{$img}", 'likes' => $likes, 'sort' => $i]);
        }

        Service::query()->delete();
        $services = [
            ['dev', 'code', 'Web Apps', 'Sistemas internos, portais e áreas de cliente.', ['Frontend', 'Backend', 'Database']],
            ['dev', 'api', 'APIs & Integrações', 'ERP, pagamentos, CRM e WhatsApp conectados.', ['REST', 'Webhooks', 'OAuth']],
            ['dev', 'layers', 'SaaS sob medida', 'Multiempresa, planos e cobrança recorrente.', ['Multi-tenant', 'Assinaturas', 'Redis']],
            ['dev', 'gear', 'Automação', 'Filas, rotinas agendadas e relatórios automáticos.', ['Fila', 'Scheduler', 'CronJobs']],
            ['design', 'layout', 'UI/UX', 'Fluxos claros, wireframes e protótipos navegáveis.', ['Figma', 'Pesquisa', 'Styled Components']],
            ['design', 'rocket', 'Landing pages', 'Páginas rápidas e focadas em conversão.', ['SEO', 'Copy']],
            ['design', 'palette', 'Identidade visual', 'Logo, cores e tipografia que contam sua história.', ['Branding']],
            ['design', 'phone', 'Social media', 'Templates e posts consistentes com a marca.', ['Carrosséis', 'Reels']],
        ];

        foreach ($services as $i => [$cat, $icon, $title, $desc, $tags]) {
            Service::create(['category' => $cat, 'icon' => $icon, 'title' => $title, 'description' => $desc, 'tags' => $tags, 'sort' => $i]);
        }

        Project::query()->delete();
        $projects = [
            ['Agenda SaaS', 'Agendamento online multiempresa com cobrança recorrente.', ['Frontend', 'Backend', 'Database'], 'post-2.jpg', [
                'tagline' => 'Seu cliente marca horário sozinho, você recebe no automático',
                'category' => 'SaaS', 'year' => '2025', 'role' => 'Design e desenvolvimento',
                'body' => "Plataforma na nuvem para negócios que vivem de agenda: clínicas, estúdios, escolas e salas.\n\nCada empresa tem o seu espaço, com serviços, profissionais e horários próprios. O cliente final marca, remarca e paga pelo celular, sem ligação e sem planilha.",
                'features' => ['Multiempresa com domínio próprio', 'Cobrança recorrente e lembretes automáticos', 'App web instalável para o cliente final', 'Painel com agenda, faturamento e faltas'],
                'stack' => ['Vue', 'MySQL', 'Redis', 'Stripe'],
            ]],
            ['Hub de integrações', 'ERP, loja virtual e marketplace sincronizados.', ['API', 'Fila', 'Webhooks'], 'post-1.jpg', [
                'tagline' => 'Estoque e pedidos sincronizados a cada minuto',
                'category' => 'Integração', 'year' => '2025', 'role' => 'Arquitetura e desenvolvimento',
                'body' => "Camada de integração entre o ERP, a loja virtual e os marketplaces.\n\nPedidos, estoque e preços circulam por filas com reprocessamento automático, então uma queda de um sistema não derruba os outros.",
                'features' => ['Sincronização em minutos, sem planilhas', 'Filas com nova tentativa automática', 'Webhooks com assinatura e histórico', 'Alertas quando algo foge do normal'],
                'stack' => ['Redis', 'Horizon', 'REST', 'Docker'],
            ]],
            ['Painel de crescimento', 'Indicadores de vendas e operação em tempo real.', ['Dashboards', 'Redis'], 'post-3.jpg', [
                'tagline' => 'Os números do negócio num lugar só, ao vivo',
                'category' => 'Dashboard', 'year' => '2024', 'role' => 'Design e desenvolvimento',
                'body' => "Painel que reúne vendas, atendimento e operação em tempo real.\n\nO time enxerga o que importa logo cedo e decide com dado fresco, não com relatório de ontem.",
                'features' => ['Indicadores atualizados em tempo real', 'Metas por equipe e por período', 'Exportação e envio agendado por e-mail'],
                'stack' => ['Laravel', 'Redis', 'Chart.js', 'MySQL'],
            ]],
            ['Marca do estúdio', 'Identidade visual, sinalização neon e social media.', ['Branding', 'Design'], 'post-4.jpg', [
                'tagline' => 'Uma marca com cara de tecnologia e calor humano',
                'category' => 'Branding', 'year' => '2024', 'role' => 'Direção de arte',
                'body' => "Identidade visual completa: logotipo, paleta, sinalização em neon e peças para redes sociais.\n\nO laranja quente contra o grafite virou a assinatura do estúdio.",
                'features' => ['Logotipo e manual de uso', 'Sinalização neon', 'Modelos para redes sociais'],
                'stack' => ['Figma', 'Illustrator'],
            ]],
            ['Método de entrega', 'Processo em cinco etapas com entregas a cada sprint.', ['Processo', 'Gestão'], 'post-5.jpg', [
                'tagline' => 'Do briefing ao lançamento, sem surpresa no caminho',
                'category' => 'Processo', 'year' => '2025', 'role' => 'Gestão de projeto',
                'body' => "Método simples em cinco etapas, com entrega e aprovação a cada sprint.\n\nVocê acompanha o andamento de perto e ajusta a rota antes que vire retrabalho.",
                'features' => ['Escopo, prazo e valor por escrito', 'Entregas e aprovações a cada sprint', 'Suporte depois do lançamento'],
                'stack' => ['Notion', 'Figma', 'GitHub'],
            ]],
        ];

        foreach ($projects as $i => [$title, $desc, $tags, $img, $extra]) {
            Project::create(['title' => $title, 'description' => $desc, 'tags' => $tags, 'image_path' => "images/seed/{$img}", 'sort' => $i] + $extra);
        }
    }
}
