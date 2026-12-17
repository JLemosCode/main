<x-page-layout title="Sobre" :profile="$profile" :description="'Quem é '.$profile->name.', o que faz e como trabalha: desenvolvimento de software e design de interfaces.'">
    <p class="lead">{{ $profile->name }} (&#64;{{ $profile->handle }}) desenvolve software e desenha interfaces para quem quer tirar uma ideia do papel com qualidade e prazo claro.</p>

    <h2>O que fazemos</h2>
    <ul>
        <li><b>Desenvolvimento:</b> sites e sistemas em Laravel, APIs, SaaS, integrações e automações.</li>
        <li><b>Design:</b> interfaces, identidade visual e protótipos navegáveis.</li>
    </ul>

    <h2>Como trabalhamos</h2>
    <ol>
        <li><b>Conversa:</b> você conta o objetivo e respondemos com dúvidas e um caminho.</li>
        <li><b>Proposta:</b> escopo, prazo e valor por escrito antes de começar.</li>
        <li><b>Entrega em etapas:</b> você acompanha e aprova cada parte.</li>
        <li><b>Suporte:</b> ajustes e evolução depois do lançamento.</li>
    </ol>

    <h2>Fale com a gente</h2>
    <p>Veja a página de <a href="{{ route('pages.contact') }}">contato</a> ou use o formulário na <a href="{{ route('home') }}#contato">página inicial</a>.</p>
</x-page-layout>
