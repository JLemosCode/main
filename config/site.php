<?php

return [
    // Perfis externos (LinkedIn, GitHub, Instagram, Behance...) separados por vírgula.
    // Entram no JSON-LD como "sameAs" para agentes confirmarem que é a mesma entidade.
    'same_as' => array_values(array_filter(array_map('trim', explode(',', (string) env('SITE_SAME_AS', ''))))),

    // Como seu conteúdo pode ser usado por IAs (Content Signals, https://contentsignals.org).
    'content_signal' => env('SITE_CONTENT_SIGNAL', 'search=yes, ai-input=yes, ai-train=no'),
];
