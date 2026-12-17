<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

/**
 * Tudo que é voltado a agentes de IA: llms.txt, Markdown, MCP Server Card e o servidor MCP.
 */
class AgentController extends Controller
{
    private const PROTOCOL = '2025-06-18';

    public function __construct(private SiteContent $content) {}

    public function llms(): Response
    {
        return response($this->content->llmsTxt(), 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=900',
        ]);
    }

    public function robots(): Response
    {
        $txt = "User-agent: *\nContent-Signal: ".config('site.content_signal')."\nDisallow: /admin\nDisallow: /dashboard\nAllow: /\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($txt, 200, ['Content-Type' => 'text/plain; charset=utf-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function sitemap(): Response
    {
        $urls = array_merge([url('/'), url('/index.md')], array_values($this->content->pages()));
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.htmlspecialchars($u, ENT_XML1 | ENT_QUOTES).'</loc><lastmod>'.now()->toDateString().'</lastmod></url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=utf-8', 'Cache-Control' => 'public, max-age=3600']);
    }

    public function markdown(): Response
    {
        return $this->markdownResponse();
    }

    public function markdownResponse(): Response
    {
        $md = $this->content->markdown();

        return response($md, 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Vary' => 'Accept',
            'X-Markdown-Tokens' => (string) (int) ceil(mb_strlen($md) / 4),
            'Cache-Control' => 'public, max-age=900',
        ]);
    }

    /** MCP Server Card (SEP-1649). */
    public function card(): JsonResponse
    {
        $p = $this->content->profile();

        return response()->json([
            'version' => '1.0',
            'protocolVersion' => self::PROTOCOL,
            'serverInfo' => [
                'name' => 'jlemos-portfolio',
                'title' => $p->name.' — Desenvolvimento & Design',
                'version' => '1.0.0',
            ],
            'description' => $this->content->summary(),
            'documentationUrl' => url('/llms.txt'),
            'transport' => ['type' => 'streamable-http', 'endpoint' => url('/mcp')],
            'capabilities' => ['tools' => ['listChanged' => false]],
            'authentication' => ['required' => false],
            'tools' => array_map(
                fn (array $t) => ['name' => $t['name'], 'description' => $t['description']],
                $this->tools(),
            ),
        ], 200, ['Cache-Control' => 'public, max-age=3600', 'Access-Control-Allow-Origin' => '*']);
    }

    /** Servidor MCP mínimo (JSON-RPC 2.0 sobre HTTP, sem sessão). */
    public function mcp(Request $request): JsonResponse|Response
    {
        $msg = $request->json()->all();

        if (! is_array($msg) || ($msg['jsonrpc'] ?? null) !== '2.0' || ! isset($msg['method'])) {
            return $this->rpcError(null, -32600, 'Requisição inválida.', 400);
        }

        $id = $msg['id'] ?? null;
        $params = is_array($msg['params'] ?? null) ? $msg['params'] : [];

        // Notificações (sem id) não têm resposta.
        if (! array_key_exists('id', $msg)) {
            return response('', 202);
        }

        return match ($msg['method']) {
            'initialize' => $this->rpcResult($id, [
                'protocolVersion' => self::PROTOCOL,
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => 'jlemos-portfolio', 'version' => '1.0.0'],
                'instructions' => 'Consulte serviços e projetos e, se o visitante quiser um orçamento, use enviar_pedido_de_contato somente com o consentimento dele.',
            ]),
            'ping' => $this->rpcResult($id, (object) []),
            'tools/list' => $this->rpcResult($id, ['tools' => $this->tools()]),
            'tools/call' => $this->callTool($id, (string) ($params['name'] ?? ''), (array) ($params['arguments'] ?? [])),
            default => $this->rpcError($id, -32601, 'Método não suportado.'),
        };
    }

    /** @return list<array<string,mixed>> */
    private function tools(): array
    {
        $none = ['type' => 'object', 'properties' => (object) []];

        return [
            [
                'name' => 'obter_perfil',
                'description' => 'Quem é o profissional: nome, resumo, links e formas de contato.',
                'inputSchema' => $none,
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'listar_servicos',
                'description' => 'Lista os serviços de desenvolvimento e design oferecidos.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => ['categoria' => ['type' => 'string', 'enum' => ['dev', 'design'], 'description' => 'Filtra por categoria (opcional).']],
                ],
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'listar_projetos',
                'description' => 'Lista os projetos do portfólio.',
                'inputSchema' => $none,
                'annotations' => ['readOnlyHint' => true],
            ],
            [
                'name' => 'enviar_pedido_de_contato',
                'description' => 'Envia um pedido de orçamento/contato ao profissional. Use apenas quando o usuário pedir explicitamente e informar o e-mail dele.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['email'],
                    'properties' => [
                        'email' => ['type' => 'string', 'format' => 'email', 'description' => 'E-mail para resposta.'],
                        'nome' => ['type' => 'string', 'maxLength' => 120],
                        'mensagem' => ['type' => 'string', 'maxLength' => 3000, 'description' => 'O que o usuário precisa.'],
                    ],
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
        ];
    }

    private function callTool(mixed $id, string $name, array $args): JsonResponse
    {
        $p = $this->content->profile();

        switch ($name) {
            case 'obter_perfil':
                return $this->toolResult($id, [
                    'nome' => $p->name,
                    'handle' => $p->handle,
                    'resumo' => $this->content->summary(),
                    'site' => url('/'),
                    'email' => $this->content->email(),
                    'perfis' => $this->content->sameAs(),
                    'paginas' => $this->content->pages(),
                ]);

            case 'listar_servicos':
                $cat = $args['categoria'] ?? null;
                $items = array_values(array_filter(
                    $this->content->services(),
                    fn ($s) => ! $cat || $s['category'] === $cat,
                ));

                return $this->toolResult($id, ['servicos' => $items]);

            case 'listar_projetos':
                return $this->toolResult($id, ['projetos' => $this->content->projects()]);

            case 'enviar_pedido_de_contato':
                $v = Validator::make($args, [
                    'email' => ['required', 'email', 'max:160'],
                    'nome' => ['nullable', 'string', 'max:120'],
                    'mensagem' => ['nullable', 'string', 'max:3000'],
                ]);
                if ($v->fails()) {
                    return $this->toolResult($id, ['erro' => $v->errors()->first()], true);
                }
                $d = $v->validated();
                Lead::capture([
                    'name' => $d['nome'] ?? null,
                    'email' => $d['email'],
                    'message' => $d['mensagem'] ?? null,
                    'project_types' => null,
                ], 'agent');

                return $this->toolResult($id, ['ok' => true, 'aviso' => 'Pedido recebido. O profissional responde pelo e-mail informado.']);
        }

        return $this->rpcError($id, -32602, 'Ferramenta desconhecida: '.$name);
    }

    private function toolResult(mixed $id, array $data, bool $isError = false): JsonResponse
    {
        return $this->rpcResult($id, [
            'content' => [['type' => 'text', 'text' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)]],
            'isError' => $isError,
        ]);
    }

    private function rpcResult(mixed $id, mixed $result): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    private function rpcError(mixed $id, int $code, string $message, int $status = 200): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]], $status);
    }
}
