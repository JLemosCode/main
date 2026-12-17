<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;

/**
 * Fonte única do conteúdo público para humanos e agentes:
 * JSON-LD, Markdown, llms.txt e ferramentas MCP saem todos daqui.
 */
class SiteContent
{
    public function profile(): Profile
    {
        return Profile::current();
    }

    /** @return list<array{category:string,title:string,description:?string,tags:list<string>}> */
    public function services(): array
    {
        return Service::query()->orderBy('category')->orderBy('sort')->get()
            ->map(fn (Service $s) => [
                'category' => $s->category,
                'title' => $s->title,
                'description' => $s->description,
                'tags' => array_values($s->tags ?? []),
            ])->all();
    }

    /** @return list<array{title:string,tagline:?string,category:?string,description:?string,tags:list<string>,stack:list<string>,url:?string,page:string}> */
    public function projects(): array
    {
        return Project::query()->orderBy('sort')->get()
            ->map(fn (Project $p, int $i) => [
                'title' => $p->title,
                'tagline' => $p->tagline,
                'category' => $p->category,
                'description' => $p->description,
                'tags' => array_values($p->tags ?? []),
                'stack' => array_values($p->stack ?: ($p->tags ?? [])),
                'url' => $p->url,
                'page' => url('/#projeto-'.$p->slug),
            ])->all();
    }

    /** @return array<string,string> */
    public function pages(): array
    {
        return [
            'sobre' => route('pages.about'),
            'contato' => route('pages.contact'),
            'termos' => route('pages.terms'),
            'privacidade' => route('pages.privacy'),
        ];
    }

    /** E-mail público: o do painel (Perfil do site) ou SITE_CONTACT_EMAIL. */
    public function email(): ?string
    {
        return $this->profile()->contact_email ?: (config('site.email') ?: null);
    }

    public function tagline(): string
    {
        return 'Desenvolvimento de software (APIs, SaaS, automação) e design de interfaces.';
    }

    /** Descrição do negócio em uma frase, usada em meta, JSON-LD e llms.txt. */
    public function summary(): string
    {
        $p = $this->profile();

        return trim(($p->category ? $p->category.'. ' : '').$this->tagline());
    }

    /** @return list<string> */
    public function sameAs(): array
    {
        $links = config('site.same_as', []);
        $own = $this->profile()->link_url;
        if ($own && str_starts_with($own, 'http')) {
            $links[] = $own;
        }

        return array_values(array_unique($links));
    }

    /**
     * Grafo JSON-LD. Sempre inclui a entidade e o site; com $full, serviços e projetos.
     *
     * @return array<string,mixed>
     */
    public function jsonLd(string $pageUrl, string $pageName, bool $full = false): array
    {
        $p = $this->profile();
        $base = url('/');
        $orgId = $base.'#organization';

        $org = array_filter([
            '@type' => ['ProfessionalService', 'Organization'],
            '@id' => $orgId,
            'name' => $p->name,
            'alternateName' => '@'.$p->handle,
            'description' => $this->summary(),
            'url' => $base,
            'logo' => $p->avatar_url,
            'image' => asset('images/scene/scene.jpg'),
            'email' => $this->email(),
            'areaServed' => 'BR',
            'knowsLanguage' => 'pt-BR',
            'sameAs' => $this->sameAs() ?: null,
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'url' => route('pages.contact'),
                'availableLanguage' => ['pt-BR'],
                'email' => $this->email(),
            ],
        ]);

        if ($full) {
            $offers = array_map(fn (array $s) => [
                '@type' => 'Offer',
                'itemOffered' => array_filter([
                    '@type' => 'Service',
                    'name' => $s['title'],
                    'description' => $s['description'],
                    'category' => $s['category'] === 'dev' ? 'Desenvolvimento' : 'Design',
                    'provider' => ['@id' => $orgId],
                ]),
            ], $this->services());
            if ($offers) {
                $org['hasOfferCatalog'] = [
                    '@type' => 'OfferCatalog',
                    'name' => 'Serviços de desenvolvimento e design',
                    'itemListElement' => $offers,
                ];
            }
        }

        $graph = [
            $org,
            [
                '@type' => 'WebSite',
                '@id' => $base.'#website',
                'url' => $base,
                'name' => $p->name,
                'inLanguage' => 'pt-BR',
                'publisher' => ['@id' => $orgId],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $pageUrl.'#webpage',
                'url' => $pageUrl,
                'name' => $pageName,
                'isPartOf' => ['@id' => $base.'#website'],
                'about' => ['@id' => $orgId],
                'inLanguage' => 'pt-BR',
            ],
        ];

        if ($full && ($projects = $this->projects())) {
            $graph[] = [
                '@type' => 'ItemList',
                'name' => 'Projetos',
                'itemListElement' => array_map(fn (array $pj, int $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'item' => array_filter([
                        '@type' => 'CreativeWork',
                        'name' => $pj['title'],
                        'description' => $pj['description'],
                        'keywords' => $pj['tags'] ? implode(', ', $pj['tags']) : null,
                        'url' => $pj['url'],
                        'creator' => ['@id' => $orgId],
                    ]),
                ], $projects, array_keys($projects)),
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** Página inicial em Markdown (barata em tokens para agentes). */
    public function markdown(): string
    {
        $p = $this->profile();
        $out = ["# {$p->name} — Desenvolvimento & Design", '', '> '.$this->summary(), ''];

        if ($lines = $p->bioLines()) {
            $out[] = implode("\n", array_map(fn ($l) => "- $l", $lines));
            $out[] = '';
        }

        foreach (['dev' => 'Serviços de desenvolvimento', 'design' => 'Serviços de design'] as $cat => $title) {
            $items = array_filter($this->services(), fn ($s) => $s['category'] === $cat);
            if (! $items) {
                continue;
            }
            $out[] = "## $title";
            $out[] = '';
            foreach ($items as $s) {
                $tags = $s['tags'] ? ' ('.implode(', ', $s['tags']).')' : '';
                $out[] = "- **{$s['title']}**".($s['description'] ? " — {$s['description']}" : '').$tags;
            }
            $out[] = '';
        }

        if ($projects = $this->projects()) {
            $out[] = '## Projetos';
            $out[] = '';
            foreach ($projects as $pj) {
                $tags = $pj['tags'] ? ' ('.implode(', ', $pj['tags']).')' : '';
                $link = $pj['url'] ? " — {$pj['url']}" : '';
                $out[] = "- **{$pj['title']}**".($pj['description'] ? ": {$pj['description']}" : '').$tags.$link;
            }
            $out[] = '';
        }

        $out[] = '## Contato';
        $out[] = '';
        $out[] = '- Formulário: '.url('/').'#contato';
        if ($email = $this->email()) {
            $out[] = '- E-mail: '.$email;
        }
        foreach ($this->pages() as $label => $url) {
            $out[] = '- '.ucfirst($label).': '.$url;
        }

        return implode("\n", $out)."\n";
    }

    /** Conteúdo do /llms.txt (https://llmstxt.org). */
    public function llmsTxt(): string
    {
        $p = $this->profile();
        $pages = $this->pages();

        $out = [
            "# {$p->name}",
            '',
            '> '.$this->summary(),
            '',
            'Site pessoal e portfólio em português do Brasil. A página inicial é uma cena interativa; todo o conteúdo também está disponível em Markdown.',
            '',
            '## Principais páginas',
            '',
            '- ['.$p->name.' — início]('.url('/index.md').'): serviços e projetos em Markdown',
            "- [Sobre]({$pages['sobre']}): quem somos e como trabalhamos",
            "- [Contato]({$pages['contato']}): como pedir um orçamento",
            "- [Termos de uso]({$pages['termos']}): condições de uso do site e dos serviços",
            "- [Privacidade]({$pages['privacidade']}): como tratamos dados pessoais (LGPD)",
            '',
            '## Serviços',
            '',
        ];
        foreach ($this->services() as $s) {
            $out[] = "- {$s['title']}".($s['description'] ? ": {$s['description']}" : '');
        }

        if ($email = $this->email()) {
            $out[] = '';
            $out[] = '## Contato';
            $out[] = '';
            $out[] = "- E-mail: {$email}";
            $out[] = '- Formulário: '.url('/').'#contato';
        }

        $out[] = '';
        $out[] = '## Para agentes';
        $out[] = '';
        $out[] = '- [Servidor MCP]('.url('/mcp').'): consulta de serviços e projetos e envio de pedido de contato';
        $out[] = '- [MCP Server Card]('.url('/.well-known/mcp/server-card.json').'): descrição do servidor MCP';
        $out[] = '';
        $out[] = '## Opcional';
        $out[] = '';
        $out[] = '- Política de uso do conteúdo: '.config('site.content_signal');

        return implode("\n", $out)."\n";
    }
}
