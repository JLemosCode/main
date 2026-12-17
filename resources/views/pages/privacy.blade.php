<x-page-layout title="Política de privacidade" :profile="$profile" :description="'Como '.$profile->name.' trata dados pessoais neste site, conforme a LGPD.'">
    <p class="muted">Última atualização: {{ now()->format('d/m/Y') }}</p>

    <h2>Quais dados coletamos</h2>
    <ul>
        <li><b>Formulário e chat de contato:</b> nome, e-mail, tipo de projeto e mensagem que você digitar.</li>
        <li><b>Comentários:</b> o nome e o texto que você enviar.</li>
        <li><b>Visitas:</b> contagem anônima de acessos por dia, sem identificar você.</li>
        <li><b>Sessão:</b> um cookie técnico que lembra, por exemplo, que você curtiu um post.</li>
        <li><b>Clima da cena:</b> a localização só é usada se você clicar em “Usar minha localização”; ela não é guardada.</li>
    </ul>

    <h2>Para que usamos</h2>
    <p>Para responder ao seu contato e orçar o projeto. Não vendemos nem compartilhamos seus dados para publicidade.</p>

    <h2>Base legal e prazo</h2>
    <p>O tratamento se baseia no seu consentimento ao enviar a mensagem e na necessidade de responder ao pedido (LGPD, art. 7º). Guardamos o contato enquanto durar a conversa comercial e por até 2 anos depois.</p>

    <h2>Seus direitos</h2>
    <p>Você pode pedir acesso, correção ou exclusão dos seus dados a qualquer momento pela página de <a href="{{ route('pages.contact') }}">contato</a>.</p>

    <h2>Serviços de terceiros</h2>
    <p>O clima vem da Open-Meteo e as fontes de texto de fonts.bunny.net; esses serviços podem receber seu endereço IP ao carregar a página.</p>
</x-page-layout>
