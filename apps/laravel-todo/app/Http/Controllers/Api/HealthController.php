<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Controller responsável pela verificação de saúde da API Laravel.
 *
 * Equivalente pedagógico no DRF: `config.views.health_check`.
 */
class HealthController extends Controller
{
    /**
     * Retorna o status de disponibilidade da API Laravel.
     */
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'framework' => 'laravel',
        ]);
    }
}
