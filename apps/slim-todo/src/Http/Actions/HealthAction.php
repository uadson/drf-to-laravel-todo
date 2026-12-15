<?php

declare(strict_types=1);

namespace App\Http\Actions;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Action responsável pela verificação de saúde da API Slim 4.
 *
 * Equivalente pedagógico: `config.views.health_check` (DRF) e `HealthController` (Laravel).
 */
final class HealthAction
{
    /**
     * Retorna o status de disponibilidade da API Slim 4.
     */
    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $payload = json_encode([
            'status' => 'ok',
            'framework' => 'slim',
        ], JSON_UNESCAPED_UNICODE);

        $response->getBody()->write((string) $payload);

        return $response
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json');
    }
}
