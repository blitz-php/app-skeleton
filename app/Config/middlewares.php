<?php

use App\Middlewares\EncryptCookies;
use App\Middlewares\VerifyCsrfToken;
use BlitzPHP\Http\MiddlewareQueue;
use BlitzPHP\Middlewares\BodyParser;
use BlitzPHP\Middlewares\Cors;
use BlitzPHP\Middlewares\FileViewer;
use BlitzPHP\Middlewares\ForceHTTPS;
use BlitzPHP\Middlewares\PageCache;
use BlitzPHP\Middlewares\PerformanceMetrics;
use BlitzPHP\Middlewares\SecureHeaders;

/**
 * ------------------------------------------------- -------------------------
 * Configuration du gestionnaire de middleware 
 * ------------------------------------------------- -------------------------
 */

return [
    /**
     * Configure les alias pour les classes Middleware afin de rendre la lecture plus agréable et plus simple.
     * 
     * @var array<string, string>
     */
    'aliases' => [
        'body-parser'    => BodyParser::class,
        'csrf'           => VerifyCsrfToken::class,
        'cors'           => Cors::class,
        'encryptcookies' => EncryptCookies::class,
        'fileviewer'     => FileViewer::class,           // Affichage des fichiers uploadés
        'forcehttps'     => ForceHTTPS::class,           // Forcer les requêtes sécurisées globales
        'performance'    => PerformanceMetrics::class,   // Mesures de performances
        'pagecache'      => PageCache::class,            // Mise en cache des pages Web
        'secureheaders'  => SecureHeaders::class,
    ],

    'groups' => [
        'api'   => [],
        'web'   => [
            'csrf',
            'fileviewer',
            'pagecache',
            'performance',
        ],
    ],

    /**
     * Liste des alias de middlewares toujours appliqués à chaque requête.
     * 
     * @var array<string|Closure|class-string>
     */
    'globals' => [
        'forcehttps',
        'encryptcookies',
        'web',
    ],

    /**
     * Configuration personnalisée du gestionnaire de middleware
     * 
     * @var Closure
     */
    'build' => function (MiddlewareQueue $queue) {},
];
