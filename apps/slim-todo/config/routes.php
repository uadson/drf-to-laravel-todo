<?php

declare(strict_types=1);

use App\Http\Actions\HealthAction;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

/**
 * Registra as rotas HTTP da aplicação Slim 4.
 *
 * Equivalente pedagógico: `urls.py` (Django) e `routes/api.php` / `routes/web.php` (Laravel).
 */
return static function (App $app): void {
    $app->group('/api/v1', function (RouteCollectorProxy $group): void {
        $group->get('/health', HealthAction::class);
    });
};
