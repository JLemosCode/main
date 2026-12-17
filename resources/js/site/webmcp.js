/**
 * WebMCP: expõe ferramentas do site a agentes que rodam no navegador
 * (navigator.modelContext). Os dados vêm do próprio servidor MCP em /mcp,
 * então site, agentes externos e agentes do navegador enxergam o mesmo conteúdo.
 */
async function rpc(name, args = {}) {
    const res = await fetch('/mcp', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ jsonrpc: '2.0', id: 1, method: 'tools/call', params: { name, arguments: args } }),
    });
    const json = await res.json();
    if (json.error) throw new Error(json.error.message);
    return json.result;
}

const tools = [
    {
        name: 'obter_perfil',
        description: 'Quem é o profissional: nome, resumo, links e formas de contato.',
        inputSchema: { type: 'object', properties: {} },
        annotations: { readOnlyHint: true },
    },
    {
        name: 'listar_servicos',
        description: 'Lista os serviços de desenvolvimento e design oferecidos.',
        inputSchema: {
            type: 'object',
            properties: { categoria: { type: 'string', enum: ['dev', 'design'], description: 'Filtra por categoria (opcional).' } },
        },
        annotations: { readOnlyHint: true },
    },
    {
        name: 'listar_projetos',
        description: 'Lista os projetos do portfólio.',
        inputSchema: { type: 'object', properties: {} },
        annotations: { readOnlyHint: true },
    },
    {
        name: 'enviar_pedido_de_contato',
        description: 'Envia um pedido de orçamento ao profissional. Use apenas quando o usuário pedir explicitamente e informar o e-mail dele.',
        inputSchema: {
            type: 'object',
            required: ['email'],
            properties: {
                email: { type: 'string', format: 'email', description: 'E-mail para resposta.' },
                nome: { type: 'string', maxLength: 120 },
                mensagem: { type: 'string', maxLength: 3000, description: 'O que o usuário precisa.' },
            },
        },
        annotations: { readOnlyHint: false, destructiveHint: false },
    },
];

export function initWebMcp() {
    const mc = typeof navigator !== 'undefined' ? navigator.modelContext : null;
    if (!mc || typeof mc.registerTool !== 'function') return;
    if (document.body.classList.contains('adm')) return; // nada de ferramentas públicas no painel

    const all = [...tools];

    // Só na página inicial: levar o visitante a uma seção da cena.
    if (document.getElementById('inicio')) {
        const ids = [...document.querySelectorAll('main section[id]')].map((s) => s.id);
        all.push({
            name: 'ir_para_secao',
            description: 'Rola a página até uma seção (' + ids.join(', ') + ').',
            inputSchema: { type: 'object', required: ['secao'], properties: { secao: { type: 'string', enum: ids } } },
            annotations: { readOnlyHint: true },
        });
    }

    for (const t of all) {
        try {
            mc.registerTool({
                ...t,
                async execute(args = {}) {
                    if (t.name === 'ir_para_secao') {
                        const el = document.getElementById(args.secao);
                        if (!el) return { content: [{ type: 'text', text: 'Seção não encontrada.' }], isError: true };
                        el.scrollIntoView({ behavior: 'smooth' });
                        return { content: [{ type: 'text', text: 'Rolando até ' + args.secao + '.' }] };
                    }
                    return rpc(t.name, args);
                },
            });
        } catch (e) {
            console.warn('[webmcp] não registrou', t.name, e);
        }
    }
}
