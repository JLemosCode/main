@php $profileSite = \App\Models\Profile::current(); @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <meta name="theme-color" content="#141210">
        <title>Entrar — {{ $profileSite->name }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body class="adm">
        <div class="adm-gwrap">
            <a href="{{ route('home') }}" class="adm-brand">
                <span class="adm-logo">{{ mb_strtoupper(mb_substr($profileSite->name ?: 'L', 0, 1)) }}</span>
                <span><b>{{ $profileSite->handle }}</b><small>~/painel $ entrar</small></span>
            </a>
            <div class="adm-gcard">
                {{ $slot }}
            </div>
            <a href="{{ route('home') }}" class="adm-gback">← Voltar ao site</a>
        </div>
    </body>
</html>
