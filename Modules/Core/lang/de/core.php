<?php

return [
    'nav' => [
        'home' => 'Startseite',
        'language' => 'Sprache',
    ],
    'hero' => [
        'kicker' => 'Core-Modul Geruest',
        'title' => 'Basis mit Lokalisierung fuer die Marketing-Seite',
        'subtitle' => 'Gemeinsames Layout, Locale-Middleware (EN/DE) und Vite-Setup fuer Modul-Assets.',
        'cta' => 'Weiter zur Frontend-Arbeit',
        'points' => [
            'locales' => 'Routen kennen die Sprache und leiten auf /en oder /de weiter.',
            'layout' => 'Geteiltes Layout, Header und Footer mit Vite-Assets.',
            'vite' => 'Zentraler Vite-Einstieg kann JS/CSS aus allen Modulen laden.',
        ],
    ],
    'seo' => [
        'default_title' => ':app — modulare Marketing-Seite',
        'default_description' => 'Das Core-Modul liefert Lokalisierung, gemeinsames Layout und Vite-Einstiegspunkte.',
    ],
    'footer' => [
        'credits' => '© :year :app. Core-Modul bereit fuer EN/DE.',
        'locale_note' => 'Aktuelle Sprache: :locale',
    ],
];
