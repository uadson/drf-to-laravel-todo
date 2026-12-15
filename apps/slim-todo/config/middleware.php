<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Exception\HttpNotFoundException;

/**
 * Registra a pilha de middlewares PSR-15 da aplicação Slim 4.
 *
 * Equivalente pedagógico: `MIDDLEWARE` em `settings.py` (Django) e `bootstrap/app.php` (Laravel).
 */
return static function (App $app): void {
    $app->addBodyParsingMiddleware();
    $app->addRoutingMiddleware();

    /** @var array{app: array{debug: bool}} $settings */
    $settings = $app->getContainer()?->get('settings') ?? ['app' => ['debug' => false]];
    $displayErrorDetails = $settings['app']['debug'];

    $errorMiddleware = $app->addErrorMiddleware($displayErrorDetails, true, true);
    $errorMiddleware->setDefaultErrorHandler(
        function (
            ServerRequestInterface $request,
            \Throwable $exception,
            bool $displayErrorDetails
        ) use ($app): ResponseInterface {
            $statusCode = 500;
            $message = 'Erro interno no servidor.';

            if ($exception instanceof HttpNotFoundException) {
                $statusCode = 404;
                $message = 'Recurso não encontrado.';
            } elseif (method_exists($exception, 'getCode') && is_int($exception->getCode())) {
                $code = $exception->getCode();
                if ($code >= 400 && $code < 600) {
                    $statusCode = $code;
                    $message = $exception->getMessage() ?: $message;
                }
            }

            $response = $app->getResponseFactory()->createResponse($statusCode);
            $payload = ['message' => $message];
            $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE));

            return $response->withHeader('Content-Type', 'application/json');
        }
    );
};
