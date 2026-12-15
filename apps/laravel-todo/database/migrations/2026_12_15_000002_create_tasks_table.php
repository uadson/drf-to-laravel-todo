<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela `tasks` com FKs e índices compostos por usuário.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 150);
            $table->text('description')->default('');
            $table->string('status', 20)->default('pending');
            $table->string('priority', 10)->default('medium');
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'idx_tasks_user_status');
            $table->index(['user_id', 'priority'], 'idx_tasks_user_priority');
            $table->index(['user_id', 'due_date'], 'idx_tasks_user_due_date');
            $table->index(['user_id', 'created_at'], 'idx_tasks_user_created_at');
        });
    }

    /**
     * Remove a tabela `tasks`.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
