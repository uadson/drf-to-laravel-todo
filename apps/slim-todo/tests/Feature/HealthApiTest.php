<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Testes de contrato para o endpoint de saúde da API Slim 4 (FR-001 / AC-001).
 */
final class HealthApiTest extends TestCase
{
    /**
     * Garante que GET /api/v1/health retorna 200 com identificação do Slim 4.
     */
    public function testHealthCheckRetornaStatusOkEFrameworkSlim(): void
    {
        $result = $this->requestJson('GET', '/api/v1/health');
        $response = $result['response'];

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('application/json', $response->getHeaderLine('Content-Type'));
        $this->assertSame([
            'status' => 'ok',
            'framework' => 'slim',
        ], $result['json']);
    }
}
