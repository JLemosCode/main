{{-- Cena principal: a imagem original + camadas animadas recortadas dela (coordenadas 1344x756) --}}
<section id="inicio" class="sec scene-sec" data-name="Início">
    <div class="scene-fill" style="background-image:url('{{ asset('images/scene/scene.jpg') }}')"></div>

    <div id="stage" class="stage">
        <div id="stageInner" class="stage-inner">
            <img class="layer" src="{{ asset('images/scene/scene.jpg') }}" width="1344" height="756" alt="Estúdio à noite: desenvolvedor no notebook, pug com óculos VR e placa neon Develop Innovate Grow">

            {{-- planta: folhas recortadas, deformadas na GPU sobre o fundo parado --}}
            <img id="plantImg" class="cut" style="left:0;top:150px;width:225px;height:328px" src="{{ asset('images/scene/plant.png') }}" alt="">
            <canvas id="plantGl" class="warp"></canvas>

            {{-- luzes --}}
            <div class="glow neon-frame"></div>
            <div class="glow neon-logo"></div>
            <div class="glow lamp-bulb"></div>
            <div class="glow globe"></div>
            <div class="glow screen-light"></div>
            <canvas id="dust" class="dust"></canvas>

            {{-- vapor do café --}}
            <svg class="steam" viewBox="0 0 100 90" aria-hidden="true">
                <path d="M30 88 q-10 -15 0 -30 q10 -15 0 -30"/>
                <path d="M50 86 q-10 -15 0 -30 q10 -15 0 -30"/>
                <path d="M70 88 q-10 -15 0 -30 q10 -15 0 -30"/>
            </svg>

            {{-- personagem: pálpebras e dedos deformados na GPU (recortes idênticos ao fundo) --}}
            <canvas id="handGl" class="warp"></canvas>
            <canvas id="faceGl" class="warp"></canvas>

            {{-- pug: só a cabeça segue o mouse, o pescoço curva junto --}}
            <img id="dogImg" class="cut" style="left:1040px;top:420px;width:175px;height:140px" src="{{ asset('images/scene/dog.png') }}" alt="">
            <canvas id="dogGl" class="warp"></canvas>

            {{-- áreas clicáveis da cena --}}
            <button class="hot" style="left:765px;top:150px;width:235px;height:300px" data-hot="person" aria-label="Falar com o desenvolvedor"></button>
            <button class="hot" style="left:712px;top:372px;width:175px;height:110px" data-hot="laptop" aria-label="Ver projetos"></button>
            <button class="hot" style="left:1062px;top:425px;width:140px;height:300px" data-hot="dog" aria-label="Fazer carinho no pug"></button>
            <button class="hot" style="left:930px;top:15px;width:188px;height:235px" data-hot="neon" aria-label="Ver serviços de desenvolvimento"></button>
            <button class="hot" style="left:105px;top:605px;width:110px;height:105px" data-hot="mug" aria-label="Café"></button>
            <button class="hot" style="left:240px;top:662px;width:205px;height:94px" data-hot="notebook" aria-label="Ver o processo"></button>
            <button class="hot" style="left:555px;top:665px;width:190px;height:80px" data-hot="plate" aria-label="Sobre mim"></button>

            <div id="bubblePerson" class="bubble" style="left:905px;top:95px"><span></span></div>
            <div id="bubbleDog" class="bubble" style="left:1150px;top:378px"><span>Au! Au!</span></div>

            @include('site.panel')
        </div>
    </div>

    <div class="dive" id="dive" aria-hidden="true"></div>
    <div class="dive dive-out" id="diveOut" aria-hidden="true"></div>
    <div id="hint" class="scene-hint">Passe o mouse perto do pug · clique nos destaques e posts do perfil</div>
    <a href="#dev" class="scroll-hint"><i></i>Role para ver os serviços</a>
</section>
