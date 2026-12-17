<x-page-layout title="Contato" :profile="$profile" :description="'Peça um orçamento de desenvolvimento ou design com '.$profile->name.'.'">
    <p class="lead">Conte o que você precisa. Respondemos pelo e-mail informado, normalmente em até 2 dias úteis.</p>

    <ul class="doc-cta">
        <li><a class="btn-or" href="{{ route('home') }}#contato">Abrir o formulário de contato</a></li>
        @if ($profile->contact_email)
            <li>E-mail: <a href="mailto:{{ $profile->contact_email }}">{{ $profile->contact_email }}</a></li>
        @endif
        <li>Instagram do estúdio: <b>&#64;{{ $profile->handle }}</b></li>
    </ul>

    <h2>Para agentes de IA</h2>
    <p>Este site tem <a href="{{ url('/llms.txt') }}">llms.txt</a>, uma <a href="{{ url('/index.md') }}">versão em Markdown</a>, um <a href="{{ url('/.well-known/mcp/server-card.json') }}">MCP Server Card</a> e ferramentas WebMCP. O envio de um pedido de contato só deve ser feito a pedido explícito do usuário.</p>

    <p class="muted">Ao enviar uma mensagem você concorda com a <a href="{{ route('pages.privacy') }}">política de privacidade</a>.</p>
</x-page-layout>
