<x-page-layout title="Termos de uso" :profile="$profile" :description="'Condições de uso do site e de contratação dos serviços de '.$profile->name.'.'">
    <p class="muted">Última atualização: {{ now()->format('d/m/Y') }}</p>

    <h2>1. O site</h2>
    <p>Este site apresenta o portfólio e os serviços de {{ $profile->name }}. As informações têm caráter informativo e podem mudar sem aviso.</p>

    <h2>2. Uso permitido</h2>
    <p>Você pode navegar, compartilhar o endereço e enviar mensagens de contato. Não é permitido tentar burlar a segurança do site, enviar spam ou automatizar o envio de formulários de forma abusiva.</p>

    <h2>3. Propriedade intelectual</h2>
    <p>Textos, imagens, ilustrações e código do site pertencem a {{ $profile->name }}, salvo indicação em contrário. A reprodução depende de autorização. Mecanismos de busca e de IA seguem a política declarada em <a href="{{ url('/robots.txt') }}">robots.txt</a> (busca e uso como resposta permitidos; treinamento de modelos não).</p>

    <h2>4. Contratação de serviços</h2>
    <p>Um orçamento enviado por este site não é contrato. Escopo, prazos, valores e direitos sobre a entrega são definidos em proposta ou contrato escrito entre as partes.</p>

    <h2>5. Limitação de responsabilidade</h2>
    <p>Fazemos o possível para manter o site disponível e correto, mas não garantimos funcionamento ininterrupto. Links externos são de responsabilidade de seus donos.</p>

    <h2>6. Foro e contato</h2>
    <p>Aplica-se a lei brasileira. Dúvidas: <a href="{{ route('pages.contact') }}">contato</a>.</p>
</x-page-layout>
