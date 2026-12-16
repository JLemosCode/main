{{-- Cena principal: a imagem original + camadas animadas recortadas dela (coordenadas 1344x756) --}}
<section id="inicio" class="sec scene-sec" data-name="Início">
    <div class="scene-fill" style="background-image:url('{{ asset('images/scene/scene.jpg') }}')"></div>

    <div id="stage" class="stage">
        <div id="stageInner" class="stage-inner">
            {{-- ================= FUNDO (afasta mais devagar no mergulho) ================= --}}
            <div class="ly ly-back">
                {{-- fundo sem pessoa/pug: só aparece quando as camadas se separam no mergulho --}}
                <img class="grade" src="{{ asset('images/scene/scene-back.jpg') }}" width="1344" height="756" alt="">
                <img class="layer grade" id="sceneTop" src="{{ asset('images/scene/scene.jpg') }}" width="1344" height="756" alt="Estúdio">

                {{-- clima na janela: céu, nuvens, cidade, chuva, relâmpago --}}
                <div class="amb amb-sky"></div>
                <div class="amb amb-stars"></div>
                <div class="amb amb-clouds"></div>
                <div class="amb amb-city"></div>
                <canvas id="rainGl" class="amb amb-rain"></canvas>
                <div class="amb amb-flash"></div>

                {{-- planta: folhas recortadas, deformadas na GPU --}}
                <img id="plantImg" class="cut grade" style="left:0;top:150px;width:225px;height:328px" src="{{ asset('images/scene/plant.png') }}" alt="">
                <canvas id="plantGl" class="warp grade"></canvas>

                {{-- sol entrando pela janela --}}
                <svg class="amb amb-beams" viewBox="0 0 1344 756" aria-hidden="true">
                    <defs>
                        <linearGradient id="beamG" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" style="stop-color:var(--beam);stop-opacity:.9" />
                            <stop offset="1" style="stop-color:var(--beam);stop-opacity:0" />
                        </linearGradient>
                        <filter id="beamBlur">
                            <feGaussianBlur stdDeviation="14" />
                        </filter>
                    </defs>
                    <g filter="url(#beamBlur)" fill="url(#beamG)">
                        <polygon points="0,60 52,70 560,756 250,756" />
                        <polygon points="76,90 200,110 980,756 640,756" />
                    </g>
                </svg>

                {{-- luzes: neon (brilho e "apagão" seguem o tubo da imagem), reflexo na parede, luminárias --}}
                <div class="glow wall-spill"></div>
                <img class="glow neon-frame" src="{{ asset('images/scene/neon-glow.png') }}" alt="">
                <img class="neon-off" src="{{ asset('images/scene/neon-off.png') }}" alt="">
                <img class="glow neon-logo" src="{{ asset('images/scene/logo-glow.png') }}" alt="">
                <div class="glow lamp-bulb"></div>
                <div class="glow lamp-floor"></div>
                <div class="glow globe"></div>
                <canvas id="dust" class="dust"></canvas>

                <svg class="steam" viewBox="0 0 100 90" aria-hidden="true">
                    <path d="M30 88 q-10 -15 0 -30 q10 -15 0 -30" />
                    <path d="M50 86 q-10 -15 0 -30 q10 -15 0 -30" />
                    <path d="M70 88 q-10 -15 0 -30 q10 -15 0 -30" />
                </svg>
            </div>

            {{-- ================= MEIO: você, a poltrona e o pug ================= --}}
            <div class="ly ly-mid">
                <img class="cut grade mid-cut" style="left:680px;top:130px;width:560px;height:626px" src="{{ asset('images/scene/mid.png') }}" alt="">
                <canvas id="handGl" class="warp grade"></canvas>
                <canvas id="faceGl" class="warp grade"></canvas>
                <img id="dogImg" class="cut grade" style="left:1040px;top:420px;width:175px;height:140px" src="{{ asset('images/scene/dog.png') }}" alt="">
                <canvas id="dogGl" class="warp grade"></canvas>
                <div class="glow screen-light"></div>
                <div class="glow rim-light"></div>
            </div>

            {{-- ================= INTERFACE (painel e áreas clicáveis) ================= --}}
            <div class="ly ly-ui">
                <button class="hot" style="left:765px;top:150px;width:235px;height:300px" data-hot="person" aria-label="Falar com o desenvolvedor"></button>
                <button class="hot"
                    style="left:712px;top:372px;width:175px;height:110px"
                    onclick="window.location.href='/login'"
                    aria-label="Login">
                </button>
                <button class="hot" style="left:1062px;top:425px;width:140px;height:300px" data-hot="dog" aria-label="Fazer carinho no pug"></button>
                <button class="hot" style="left:930px;top:15px;width:188px;height:235px" data-hot="neon" aria-label="Ver serviços de desenvolvimento"></button>
                <button class="hot" style="left:105px;top:605px;width:110px;height:105px" data-hot="mug" aria-label="Café"></button>
                <button class="hot" style="left:250px;top:692px;width:200px;height:64px" data-hot="notebook" aria-label="Ver o processo"></button>
                <button class="hot" style="left:228px;top:634px;width:175px;height:58px" data-hot="plate" aria-label="Sobre mim"></button>

                <div id="bubblePerson" class="bubble" style="left:905px;top:95px"><span></span></div>
                <div id="bubbleDog" class="bubble" style="left:1150px;top:378px"><span>Au! Au!</span></div>

                @include('site.panel')
            </div>

            {{-- ================= FRENTE: mesa, caderno, caneca e placa (passam mais rápido no mergulho) ================= --}}
            <div class="ly ly-front">
                <img class="fg grade" src="{{ asset('images/scene/foreground.png') }}" alt="">
            </div>
        </div>
    </div>

    {{-- seletor de clima e horário --}}
    @include('site.ambient')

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