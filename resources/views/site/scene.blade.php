{{-- Cena principal: a imagem original + camadas animadas recortadas dela (coordenadas 1344x756) --}}
<section id="inicio" class="sec scene-sec" data-name="Início">
    <div class="scene-fill" style="background-image:url('{{ asset('images/scene/scene.jpg') }}')"></div>

    <div id="stage" class="stage">
        <div id="stageInner" class="stage-inner">
            <img class="layer" src="{{ asset('images/scene/scene.jpg') }}" width="1344" height="756" alt="Estúdio">

            {{-- planta: folhas recortadas, deformadas na GPU sobre o fundo parado --}}
            <img id="plantImg" class="cut" style="left:0;top:150px;width:225px;height:328px" src="{{ asset('images/scene/plant.png') }}" alt="">
            <canvas id="plantGl" class="warp"></canvas>

            {{-- luzes --}}
            {{-- brilho gerado a partir dos próprios tubos de neon da imagem: segue o contorno exato do quadro --}}
            <img class="glow neon-frame" src="{{ asset('images/scene/neon-glow.png') }}" alt="">
            <img class="glow neon-logo" src="{{ asset('images/scene/logo-glow.png') }}" alt="">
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

            {{-- primeiro plano: mesa, caderno, caneca e a placa "Lemos" ficam NA FRENTE do painel (profundidade real) --}}
            <img class="fg" src="{{ asset('images/scene/foreground.png') }}" alt="">
        </div>
    </div>

    <div class="dive" id="dive" aria-hidden="true"></div>
    <div class="dive dive-out" id="diveOut" aria-hidden="true"></div>
    {{-- celular: barra do topo e chamada sobre a cena --}}
    <div class="m-herobar" x-data>
        <b>{{ $profile->handle }}</b>
        <button @click="$store.dash.open()" aria-label="Atividade"><x-icon name="heart" /></button>
        <button @click="$store.ui.menu = true" aria-label="Menu"><x-icon name="menu" /></button>
    </div>
    <div class="m-caption" x-data>
        <b>Prazer, {{ $profile->name }} 👋</b>
        <span>Desenvolvimento e design. O pug é o revisor oficial de pull requests.</span>
        <div class="m-cta">
            <button class="pri" @click="$store.dm.open()">Mandar {{ $profile->dm_keyword }}</button>
            <button @click="$store.ui.profile = true">Ver perfil</button>
        </div>
        <button class="m-motion" id="motionBtn" type="button"><x-icon name="phone" /><span>Incline o celular: o pug acompanha</span></button>
    </div>
    <div id="hint" class="scene-hint"></div>
    <a href="#dev" class="scroll-hint"><i></i>Role para ver os serviços</a>
</section>
