
<section id="dev" class="sec" data-name="Desenvolvimento">
    <div class="wrap two">
        <div>
            <p class="kick rv">Desenvolvimento</p>
            <h2 data-fx="flip">Sistemas sob medida que fazem o negócio andar sozinho</h2>
            <p class="lead rv" style="--d:.16s">Do back-end em Laravel às integrações e automações: código limpo, testado e pronto para crescer junto com a sua empresa.</p>
            <div class="cards" data-fx="fall">
                <?php $__currentLoopData = $devServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="card">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $s->icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                        <h3><?php echo e($s->title); ?></h3>
                        <p><?php echo e($s->description); ?></p>
                        <div class="tags"><?php $__currentLoopData = $s->tags ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($t); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="term" data-fx="term">
            <div class="term-bar"><i></i><i></i><i></i><span>~/cliente-app</span></div>
            <pre id="termTxt" aria-label="Terminal de exemplo"></pre>
        </div>
    </div>
</section>


<section id="design" class="sec" data-name="Design">
    <div class="wrap two">
        <div class="mock" data-fx="assemble" aria-hidden="true">
            <div class="mock-bar"><i></i><i></i><i></i></div>
            <?php $__currentLoopData = [[4,12,92,8,'#1f1d1c',0],[4,24,56,34,'#ff8a2a',.15],[62,24,34,34,'#3d82ff',.3],[4,62,28,18,'#e9e2d6',.45],[36,62,28,18,'#e9e2d6',.55],[68,62,28,18,'#e9e2d6',.65],[8,44,22,6,'#1f1d1c',.8]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$x,$y,$w,$h,$c,$d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <i class="blk" style="left:<?php echo e($x); ?>%;top:<?php echo e($y); ?>%;width:<?php echo e($w); ?>%;height:<?php echo e($h); ?>%;--c:<?php echo e($c); ?>;--d:<?php echo e($d + .3); ?>s"></i>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = ['#ff8a2a','#3d82ff','#1f1d1c','#ffcf33']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <i class="sw" style="right:<?php echo e(4 + $i * 11); ?>%;--c:<?php echo e($c); ?>;--d:<?php echo e(1.4 + $i * .12); ?>s"></i>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <svg class="cursor" viewBox="0 0 24 24"><path d="M4 3l15 8-7 2-3 7z" fill="#111" stroke="#fff" stroke-width="1.5"/></svg>
        </div>
        <div>
            <p class="kick rv">Design</p>
            <h2 data-fx="scatter">Interfaces bonitas que também vendem</h2>
            <p class="lead rv" style="--d:.16s">Pesquisa, wireframe, protótipo e visual final. Cada tela pensada para o usuário entender rápido e agir.</p>
            <div class="cards" data-fx="deal">
                <?php $__currentLoopData = $designServices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="card">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $s->icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                        <h3><?php echo e($s->title); ?></h3>
                        <p><?php echo e($s->description); ?></p>
                        <div class="tags"><?php $__currentLoopData = $s->tags ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($t); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>


<section id="processo" class="sec proc" data-name="Processo">
    <div class="wrap">
        <p class="kick rv">Processo</p>
        <h2 class="rv" style="--d:.08s">Cinco etapas, entregas a cada sprint</h2>
        <div class="proc-words" aria-hidden="true">
            <?php $__currentLoopData = ['Code.', 'Build.', 'Automate.', 'Scale.', 'Succeed.']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="proc-word"><?php echo e($w); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="steps">
            <i class="steps-line"><b></b></i>
            <?php $__currentLoopData = [['code','Code','Arquitetura limpa e código testável.'],['layers','Build','Do protótipo ao produto em sprints curtos.'],['gear','Automate','Rotinas, integrações e deploy no automático.'],['trend','Scale','Infra e performance prontas para crescer.'],['rocket','Succeed','Métricas claras e evolução contínua.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$ic, $t, $d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="step">
                    <div class="step-n"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $ic]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ic)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
                    <div><h3><?php echo e($t); ?></h3><p><?php echo e($d); ?></p></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section id="projetos" class="sec" data-name="Projetos">
    <div class="wrap">
        <div class="proj-head">
            <div>
                <p class="kick rv">Projetos</p>
                <h2 data-fx="flip">Ideias que viraram produto</h2>
            </div>
            <div class="car-nav">
                <button data-car="-1" aria-label="Anterior"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-left']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-left']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                <button data-car="1" aria-label="Próximo"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
            </div>
        </div>
        <div class="car" id="car" tabindex="0">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="pj">
                    <div class="pj-img"><?php if($p->image_url): ?><img src="<?php echo e($p->image_url); ?>" alt="<?php echo e($p->title); ?>" loading="lazy"><?php endif; ?></div>
                    <div class="pj-tx">
                        <h3><?php echo e($p->title); ?></h3>
                        <p><?php echo e($p->description); ?></p>
                        <div class="tags"><?php $__currentLoopData = $p->tags ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($t); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                        <?php if($p->url): ?><a href="<?php echo e($p->url); ?>" target="_blank" rel="noopener" class="pj-link">Ver projeto <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'external']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section id="contato" class="sec contact" data-name="Contato">
    <div class="wrap two">
        <div>
            <p class="kick rv">Contato</p>
            <h2 data-fx="drop">Mande <?php echo e($profile->dm_keyword); ?> e vamos tirar seu projeto do papel</h2>
            <p class="lead rv" style="--d:.16s">Conte rapidinho o que você precisa. Respondo com um caminho, prazo e estimativa.</p>
            <button class="btn-or rv" style="--d:.5s" @click="$store.dm.open()">Abrir conversa no DM</button>
        </div>

        <form class="form" data-fx="lid" x-data="contactForm" @submit.prevent="submit">
            <template x-if="sent">
                <div class="form-ok">
                    <b>Recebido!</b>
                    <p>Obrigado, <span x-text="name || 'tudo certo'"></span>. Retorno no seu e-mail em breve.</p>
                    <button type="button" class="btn-ghost" @click="sent = false">Enviar outro</button>
                </div>
            </template>
            <template x-if="!sent">
                <div class="form-fields">
                    <label>Nome<input x-model="name" autocomplete="name" maxlength="120"></label>
                    <label>E-mail<input x-model="email" type="email" required autocomplete="email" maxlength="160"></label>
                    <div>
                        <span class="form-lb">Tipo de projeto</span>
                        <div class="chips">
                            <template x-for="o in options" :key="o">
                                <button type="button" class="chip" :class="types.includes(o) && 'on'" @click="toggle(o)" x-text="o"></button>
                            </template>
                        </div>
                    </div>
                    <label>Mensagem<textarea x-model="message" maxlength="3000"></textarea></label>
                    <input type="text" x-model="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <p class="form-err" x-show="error" x-text="error"></p>
                    <button class="btn-or" :disabled="busy" x-text="busy ? 'Enviando…' : 'Enviar <?php echo e($profile->dm_keyword); ?>'"></button>
                </div>
            </template>
        </form>
    </div>
    <footer class="wrap foot">© <?php echo e(date('Y')); ?> <?php echo e($profile->name); ?> · <a href="<?php echo e(route('login')); ?>">Área do administrador</a></footer>
</section>
<?php /**PATH F:\Work\MyProject\main\main\resources\views/site/sections.blade.php ENDPATH**/ ?>