<?php

declare(strict_types=1);

namespace Tests;

use App\Application\AppFactory;
use PHPUnit\Framework\TestCase as BaseTestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Factory\StreamFactory;

/**
 * Classe base para testes automatizados da aplicação Slim 4 sobre PSR-7.
 *
 * Equivalente pedagógico: `TestCase` do Laravel e `APIClient` do DRF.
 */
abstract class TestCase extends BaseTestCase
{
    protected App $app;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = AppFactory::create();
    }

    /**
     * Cria uma requisição HTTP PSR-7 com corpo JSON opcional.
     *
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    protected function createJsonRequest(
        string $method,
        string $path,
        array $payload = [],
        array $headers = []
    ): ServerRequestInterface {
        $request = (new ServerRequestFactory())->createServerRequest($method, $path);
        $request = $request->withHeader('Accept', 'application/json');

        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        if ($payload !== []) {
            $stream = (new StreamFactory())->createStream((string) json_encode($payload, JSON_UNESCAPED_UNICODE));
            $request = $request
                ->withHeader('Content-Type', 'application/json')
                ->withBody($stream);
        }

        return $request;
    }

    /**
     * Executa uma requisição JSON no pipeline do Slim e retorna resposta + payload decodificado.
     *
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     * @return array{response: ResponseInterface, json: array<string, mixed>}
     */
    protected function requestJson(
        string $method,
        string $path,
        array $payload = [],
        array $headers = []
    ): array {
        $request = $this->createJsonRequest($method, $path, $payload, $headers);
        $response = $this->app->handle($request);
        $decoded = json_decode((string) $response->getBody(), true);

        return [
            'response' => $response,
            'json' => is_array($decoded) ? $decoded : [],
        ];
    }
}
