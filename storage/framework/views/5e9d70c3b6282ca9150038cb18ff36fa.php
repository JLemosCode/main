<?php if (isset($component)) { $__componentOriginald956570c5321d7185b887a45463f814f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald956570c5321d7185b887a45463f814f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-layout','data' => ['title' => $profile->name.' — Desenvolvimento & Design','description' => 'Desenvolvimento de software em Laravel, APIs, SaaS, automação e design de interfaces.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($profile->name.' — Desenvolvimento & Design'),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Desenvolvimento de software em Laravel, APIs, SaaS, automação e design de interfaces.')]); ?>

    
    <div id="progress" class="progress"></div>
    <header id="topbar" class="topbar">
        <a href="#inicio" class="topbar-logo"><?php echo e($profile->handle); ?></a>
        <a href="#contato" class="topbar-cta">Mande <?php echo e($profile->dm_keyword); ?></a>
    </header>
    <nav id="dots" class="dots" aria-label="Seções"></nav>

    <main x-data>
        <?php echo $__env->make('site.mobile-profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('site.scene', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('site.sections', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </main>

    <?php echo $__env->make('site.overlays', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <script>
        window.__PANEL__ = <?php echo \Illuminate\Support\Js::from($panel)->toHtml() ?>;
        window.__ROUTES__ = {
            follow: <?php echo \Illuminate\Support\Js::from(route('follow'))->toHtml() ?>,
            like: <?php echo \Illuminate\Support\Js::from(url('/posts/__ID__/like'))->toHtml() ?>,
            comments: <?php echo \Illuminate\Support\Js::from(url('/posts/__ID__/comments'))->toHtml() ?>,
            leads: <?php echo \Illuminate\Support\Js::from(route('leads.store'))->toHtml() ?>,
            views: <?php echo \Illuminate\Support\Js::from(route('stats.views'))->toHtml() ?>,
            ambient: <?php echo \Illuminate\Support\Js::from(route('ambient'))->toHtml() ?>,
        };
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald956570c5321d7185b887a45463f814f)): ?>
<?php $attributes = $__attributesOriginald956570c5321d7185b887a45463f814f; ?>
<?php unset($__attributesOriginald956570c5321d7185b887a45463f814f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald956570c5321d7185b887a45463f814f)): ?>
<?php $component = $__componentOriginald956570c5321d7185b887a45463f814f; ?>
<?php unset($__componentOriginald956570c5321d7185b887a45463f814f); ?>
<?php endif; ?>
<?php /**PATH F:\Work\MyProject\main\main\resources\views/home.blade.php ENDPATH**/ ?>