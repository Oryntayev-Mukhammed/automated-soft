<?php

return [
    'nav' => [
        'home' => 'Home',
        'language' => 'Language',
    ],
    'hero' => [
        'kicker' => 'Core module scaffold',
        'title' => 'Localization-ready base for the marketing site',
        'subtitle' => 'Shared layout, locale middleware (EN/DE), and Vite wiring to pull module assets.',
        'cta' => 'Continue to frontend work',
        'points' => [
            'locales' => 'Locale-aware routes with automatic redirect to /en or /de.',
            'layout' => 'Shared layout, header, and footer components with Vite assets.',
            'vite' => 'Central Vite entry can import JS/CSS from all modules.',
        ],
    ],
    'seo' => [
        'default_title' => ':app — modular marketing site',
        'default_description' => 'Core module provides localization, shared layout, and Vite entry points.',
    ],
    'footer' => [
        'credits' => '© :year :app. Core module ready for EN/DE.',
        'locale_note' => 'Current locale: :locale',
    ],
];
