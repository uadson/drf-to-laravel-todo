<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

/**
 * Provedor principal de serviços da aplicação Laravel TODO.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra quaisquer serviços da aplicação.
     */
    public function register(): void
    {
        //
    }

    /**
     * Inicializa configurações globais da aplicação.
     */
    public function boot(): void
    {
        // Remove o envelope padrão {"data": ...} para manter paridade com o DRF.
        JsonResource::withoutWrapping();
    }
}
