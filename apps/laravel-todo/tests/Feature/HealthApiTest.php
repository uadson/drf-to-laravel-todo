<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Testes de contrato para o endpoint de saúde da API Laravel (FR-001 / AC-001).
 */
class HealthApiTest extends TestCase
{
    /**
     * Garante que GET /api/v1/health retorna 200 com identificação do Laravel.
     */
    public function test_health_check_retorna_status_ok_e_framework_laravel(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response
            ->assertStatus(200)
            ->assertExactJson([
                'status' => 'ok',
                'framework' => 'laravel',
            ]);
    }
}
