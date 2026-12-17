@props(['title', 'profile', 'description' => null])
<x-site-layout :title="$title.' — '.$profile->name" :description="$description">
    <div class="doc">
        <header class="doc-top wrap">
            <a href="{{ route('home') }}" class="doc-back">← {{ $profile->name }}</a>
            <nav aria-label="Institucional">
                <a href="{{ route('pages.about') }}">Sobre</a>
                <a href="{{ route('pages.contact') }}">Contato</a>
                <a href="{{ route('pages.terms') }}">Termos</a>
                <a href="{{ route('pages.privacy') }}">Privacidade</a>
            </nav>
        </header>
        <main class="wrap doc-body">
            <h1>{{ $title }}</h1>
            {{ $slot }}
        </main>
        <footer class="wrap foot">© {{ date('Y') }} {{ $profile->name }} · <a href="{{ route('home') }}">Voltar ao início</a></footer>
    </div>
</x-site-layout>
