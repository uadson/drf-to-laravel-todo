<?php

declare(strict_types=1);

namespace App\Application;

use Slim\App;
use Slim\Factory\AppFactory as SlimAppFactory;

/**
 * Fábrica da aplicação Slim 4 pronta para execução HTTP ou testes PSR-7.
 */
final class AppFactory
{
    /**
     * Constrói e configura uma instância da aplicação Slim 4.
     */
    public static function create(): App
    {
        $containerFactory = require __DIR__ . '/../../config/container.php';
        $container = $containerFactory();

        SlimAppFactory::setContainer($container);
        $app = SlimAppFactory::create();

        $registerMiddleware = require __DIR__ . '/../../config/middleware.php';
        $registerMiddleware($app);

        $registerRoutes = require __DIR__ . '/../../config/routes.php';
        $registerRoutes($app);

        return $app;
    }
}
