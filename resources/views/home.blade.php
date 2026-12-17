<x-site-layout :title="$profile->name.' — Desenvolvimento & Design'" :description="'Desenvolvimento de software, APIs, SaaS, automação e design de interfaces.'" :full="true">

    {{-- Barra de progresso, topo e navegação por pontos --}}
    <div id="progress" class="progress"></div>
    <header id="topbar" class="topbar">
        <a href="#inicio" class="topbar-logo">{{ $profile->handle }}</a>
        <a href="#contato" class="topbar-cta">Mande {{ $profile->dm_keyword }}</a>
    </header>
    <nav id="dots" class="dots" aria-label="Seções"></nav>

    <main x-data>
        <h1 class="sr-only">{{ $profile->name }} — Desenvolvimento de software e design de interfaces</h1>
        @include('site.mobile-profile')
        @include('site.scene')
        @include('site.sections')
    </main>

    @include('site.overlays')

    <script>
        window.__PANEL__ = @js($panel);
        window.__PROJECTS__ = @js($projects);
        window.__ROUTES__ = {
            follow: @js(route('follow')),
            like: @js(url('/posts/__ID__/like')),
            comments: @js(url('/posts/__ID__/comments')),
            leads: @js(route('leads.store')),
            views: @js(route('stats.views')),
            ambient: @js(route('ambient')),
        };
    </script>
</x-site-layout>
