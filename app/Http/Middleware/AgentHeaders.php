<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeçalhos para agentes de IA:
 *  - Content-Signal: como o conteúdo pode ser usado (search / ai-input / ai-train);
 *  - Link (RFC 8288) na página inicial: aponta llms.txt, a versão Markdown e o MCP Server Card.
 */
class AgentHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response->headers->has('Content-Signal')) {
            $response->headers->set('Content-Signal', (string) config('site.content_signal'));
        }

        if ($request->isMethod('GET') && $request->path() === '/') {
            $response->headers->set('Link', implode(', ', [
                '</llms.txt>; rel="describedby"; type="text/plain"',
                '</index.md>; rel="alternate"; type="text/markdown"',
                '</.well-known/mcp/server-card.json>; rel="mcp-server-card"; type="application/json"',
            ]));
            $response->headers->set('Vary', 'Accept', false);
        }

        return $response;
    }
}
