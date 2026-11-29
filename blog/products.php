<?php
declare(strict_types=1);

const BLOG_PRODUCTS = [
    'truckspotting' => [
        'name' => 'Truckspotting',
        'data' => 'blog',
        'default' => 'da',
        'play' => 'dk.qdigital.truckspotting',
        'languages' => ['da' => 'Dansk', 'en' => 'English'],
        'descriptions' => [
            'da' => 'Guides og historier om at spotte og samle lastbiler.',
            'en' => 'Guides and stories about spotting and collecting trucks.',
        ],
    ],
    'pocketssh' => [
        'name' => 'Pocket SSH Terminal',
        'data' => 'pocketssh-blog',
        'default' => 'en',
        'play' => 'dk.pocketssh',
        'languages' => [
            'da' => 'Dansk', 'en' => 'English', 'de' => 'Deutsch',
            'fr' => 'Français', 'es' => 'Español', 'pt-BR' => 'Português do Brasil',
        ],
        'descriptions' => [
            'da' => 'Tips og guides til Pocket SSH, en SSH-terminal til Android.',
            'en' => 'Tips and guides for Pocket SSH, an SSH terminal for Android.',
            'de' => 'Tipps und Anleitungen für Pocket SSH, ein SSH-Terminal für Android.',
            'fr' => 'Conseils et guides pour Pocket SSH, un terminal SSH pour Android.',
            'es' => 'Consejos y guías para Pocket SSH, un terminal SSH para Android.',
            'pt-BR' => 'Dicas e guias sobre o Pocket SSH, um terminal SSH para Android.',
        ],
    ],
];

const BLOG_UI = [
    'da' => ['Alle artikler', 'Der er endnu ingen artikler.', 'Hent på Google Play'],
    'en' => ['All articles', 'No articles yet.', 'Get it on Google Play'],
    'de' => ['Alle Artikel', 'Es gibt noch keine Artikel.', 'Bei Google Play herunterladen'],
    'fr' => ['Tous les articles', 'Aucun article pour le moment.', 'Télécharger sur Google Play'],
    'es' => ['Todos los artículos', 'Todavía no hay artículos.', 'Descargar en Google Play'],
    'pt-BR' => ['Todos os artigos', 'Ainda não há artigos.', 'Baixar no Google Play'],
];
