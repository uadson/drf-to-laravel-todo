<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela `categories` com unicidade case-insensitive por usuário.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('color', 7)->default('#6c757d');
            $table->timestamps();
        });

        DB::statement('CREATE UNIQUE INDEX uq_categories_user_lower_name ON categories (user_id, LOWER(name))');
    }

    /**
     * Remove a tabela `categories`.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
