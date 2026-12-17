@php
    $profileSite = \App\Models\Profile::current();
    $unreadLeads = \App\Models\Lead::query()->whereNull('read_at')->count();
    $user = Auth::user();
    $nav = [
        ['dashboard', 'dashboard', 'Painel', 'bars'],
        ['admin.posts.index', 'admin.posts.*', 'Posts', 'grid'],
        ['admin.highlights.index', 'admin.highlights.*', 'Destaques', 'reel'],
        ['admin.services.index', 'admin.services.*', 'Serviços', 'gear'],
        ['admin.projects.index', 'admin.projects.*', 'Projetos', 'layers'],
        ['admin.leads.index', 'admin.leads.*', 'Contatos', 'comment'],
        ['admin.profile-settings.edit', 'admin.profile-settings.*', 'Perfil do site', 'users'],
    ];
    $tabs = [$nav[0], $nav[1], $nav[5], $nav[3]];
    $more = [$nav[2], $nav[4], $nav[6]];
    $initial = mb_strtoupper(mb_substr($profileSite->name ?: 'L', 0, 1));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <meta name="theme-color" content="#141210">
        <title>Painel — {{ $profileSite->name }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body class="adm" x-data="{ more: false }" @keydown.escape.window="more = false">
        {{-- Barra lateral (desktop) --}}
        <aside class="adm-side">
            <a href="{{ route('dashboard') }}" class="adm-brand">
                <span class="adm-logo">{{ $initial }}</span>
                <span><b>{{ $profileSite->handle }}</b><small>~/painel</small></span>
            </a>
            <nav class="adm-nav" aria-label="Painel">
                @foreach ($nav as [$route, $pattern, $label, $icon])
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                        <x-icon :name="$icon" /> {{ $label }}
                        @if ($route === 'admin.leads.index' && $unreadLeads) <span class="adm-badge">{{ $unreadLeads }}</span> @endif
                    </a>
                @endforeach
                <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="external" /> Ver site</a>
            </nav>
            <div class="grow"></div>
            <div class="adm-user">
                <div class="who">
                    <span>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div><b>{{ $user->name }}</b><small>Administrador</small></div>
                </div>
                <div class="btns">
                    <a href="{{ route('profile.edit') }}"><x-icon name="gear" /> Conta</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="out"><x-icon name="logout" /> Sair</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="adm-main">
            {{-- Topo (celular) --}}
            <header class="adm-top">
                <a href="{{ route('dashboard') }}" class="adm-brand">
                    <span class="adm-logo">{{ $initial }}</span>
                    <span><b>{{ $profileSite->handle }}</b><small>~/painel</small></span>
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="site">Ver site <x-icon name="external" style="width:18px;height:18px" /></a>
            </header>

            @isset($header)
                <header class="adm-head">{{ $header }}</header>
            @endisset

            <main class="adm-content">
                @if (session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent']))
                    <div class="mb-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm" role="status">{{ session('status') }}</div>
                @endif
                {{ $slot }}
            </main>
        </div>

        {{-- Barra inferior (celular) --}}
        <nav class="adm-tabs" aria-label="Painel">
            @foreach ($tabs as [$route, $pattern, $label, $icon])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">
                    <x-icon :name="$icon" /> {{ $label }}
                    @if ($route === 'admin.leads.index' && $unreadLeads) <span class="adm-badge">{{ $unreadLeads }}</span> @endif
                </a>
            @endforeach
            <button type="button" @click="more = true" :class="more && 'on'" aria-haspopup="dialog"><x-icon name="menu" /> Mais</button>
        </nav>

        <div class="adm-sheet" x-show="more" x-transition.opacity x-cloak @click.self="more = false" role="dialog" aria-label="Mais opções">
            <div>
                <div class="grip"></div>
                <nav class="adm-nav">
                    @foreach ($more as [$route, $pattern, $label, $icon])
                        <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}"><x-icon :name="$icon" /> {{ $label }}</a>
                    @endforeach
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="external" /> Ver site</a>
                    <a href="{{ route('profile.edit') }}"><x-icon name="gear" /> Minha conta</a>
                </nav>
                <hr>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="out"><x-icon name="logout" /> Sair</button>
                </form>
            </div>
        </div>
    </body>
</html>
