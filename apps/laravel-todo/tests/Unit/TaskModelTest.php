<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Testes de unidade e persistência para os modelos Eloquent `Category` e `Task` (TDD).
 */
class TaskModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Garante default `#6c757d`, unicidade case-insensitive por usuário e isolamento.
     */
    public function test_category_usa_cor_padrao_e_exige_unicidade_case_insensitive_por_usuario(): void
    {
        $userA = User::factory()->create(['email' => 'alice@exemplo.com']);
        $userB = User::factory()->create(['email' => 'bob@exemplo.com']);

        $catA = Category::create([
            'user_id' => $userA->id,
            'name' => 'Trabalho',
        ])->fresh();

        $this->assertNotNull($catA);
        $this->assertSame('#6c757d', $catA->color);

        // Outro usuário pode criar categoria com mesmo nome.
        $catB = Category::create([
            'user_id' => $userB->id,
            'name' => 'trabalho',
            'color' => '#0d6efd',
        ]);
        $this->assertNotSame($catA->id, $catB->id);

        // Mesmo usuário não pode duplicar nome ignorando caixa.
        $this->expectException(QueryException::class);
        Category::create([
            'user_id' => $userA->id,
            'name' => 'trabalho',
        ]);
    }

    /**
     * Garante que `withCount('tasks')` contabiliza tarefas agregadas no banco.
     */
    public function test_category_with_count_retorna_contagem_agregada(): void
    {
        $user = User::factory()->create();
        $catEstudos = Category::create(['user_id' => $user->id, 'name' => 'Estudos']);
        Category::create(['user_id' => $user->id, 'name' => 'Casa']);

        Task::create(['user_id' => $user->id, 'category_id' => $catEstudos->id, 'title' => 'Ler docs DRF']);
        Task::create(['user_id' => $user->id, 'category_id' => $catEstudos->id, 'title' => 'Ler docs Laravel']);

        $contagens = Category::query()
            ->where('user_id', $user->id)
            ->withCount('tasks')
            ->orderBy('name')
            ->pluck('tasks_count', 'name')
            ->all();

        $this->assertSame(['Casa' => 0, 'Estudos' => 2], $contagens);
    }

    /**
     * Garante defaults da tarefa e que excluir categoria mantém a tarefa com category_id=null.
     */
    public function test_task_defaults_e_on_delete_set_null_ao_excluir_categoria(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'Temporária']);

        $task = Task::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Tarefa vinculada',
        ])->fresh();

        $this->assertNotNull($task);
        $this->assertSame('', $task->description);
        $this->assertSame(TaskStatus::Pending, $task->status);
        $this->assertSame(TaskPriority::Medium, $task->priority);
        $this->assertNull($task->due_date);
        $this->assertNull($task->completed_at);

        $category->delete();
        $task->refresh();

        $this->assertNull($task->category_id);
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    /**
     * Garante preenchimento, preservação e limpeza de `completed_at` conforme FR-010.
     */
    public function test_task_gerencia_completed_at_automaticamente_nas_transicoes(): void
    {
        $user = User::factory()->create();

        // 1. Criada já concluída -> preenche completed_at automaticamente.
        $doneOnCreate = Task::create([
            'user_id' => $user->id,
            'title' => 'Já concluída',
            'status' => TaskStatus::Done,
        ])->fresh();
        $this->assertNotNull($doneOnCreate?->completed_at);

        // 2. Pendente -> concluída -> preenche completed_at.
        $task = Task::create([
            'user_id' => $user->id,
            'title' => 'Fluxo completo',
        ])->fresh();
        $this->assertNotNull($task);
        $this->assertNull($task->completed_at);

        $task->update(['status' => TaskStatus::Done]);
        $task->refresh();
        $this->assertNotNull($task->completed_at);

        // 3. Edita título mantendo status done -> preserva timestamp original.
        $originalCompletedAt = $task->completed_at->subHours(2)->startOfSecond();
        Task::query()->where('id', $task->id)->update(['completed_at' => $originalCompletedAt]);
        $task->refresh();

        $task->update(['title' => 'Fluxo completo atualizado']);
        $task->refresh();
        $this->assertSame($originalCompletedAt->toIso8601ZuluString(), $task->completed_at?->utc()->toIso8601ZuluString());

        // 4. Volta de done para in_progress -> limpa completed_at.
        $task->update(['status' => TaskStatus::InProgress]);
        $task->refresh();
        $this->assertNull($task->completed_at);
    }

    /**
     * Garante scopes de filtro, busca case-insensitive e ordenação semântica de prioridade.
     */
    public function test_task_scopes_filtros_busca_e_ordenacao_semantica_de_prioridade(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $catBackend = Category::create(['user_id' => $user->id, 'name' => 'Backend']);

        $tLow = Task::create([
            'user_id' => $user->id,
            'category_id' => $catBackend->id,
            'title' => 'Configurar Docker',
            'description' => 'Ambiente local',
            'status' => TaskStatus::Pending,
            'priority' => TaskPriority::Low,
            'due_date' => '2026-12-30',
        ]);
        $tHigh = Task::create([
            'user_id' => $user->id,
            'category_id' => null,
            'title' => 'Estudar Eloquent',
            'description' => 'Comparar com docker compose',
            'status' => TaskStatus::Pending,
            'priority' => TaskPriority::High,
            'due_date' => '2026-12-20',
        ]);
        $tMed = Task::create([
            'user_id' => $user->id,
            'category_id' => $catBackend->id,
            'title' => 'Criar migrations',
            'description' => 'Phinx e Eloquent',
            'status' => TaskStatus::InProgress,
            'priority' => TaskPriority::Medium,
            'due_date' => '2026-12-25',
        ]);
        Task::create(['user_id' => $other->id, 'title' => 'Docker de outro usuário']);

        // Filtro por usuário + status + category=none
        $semCategoria = Task::query()
            ->forUser($user->id)
            ->withStatus('pending')
            ->withCategory('none')
            ->pluck('id')
            ->all();
        $this->assertSame([$tHigh->id], $semCategoria);

        // Filtro por categoria numérica + prioridade
        $porCat = Task::query()
            ->forUser($user->id)
            ->withCategory((string) $catBackend->id)
            ->withPriority('low')
            ->pluck('id')
            ->all();
        $this->assertSame([$tLow->id], $porCat);

        // Busca case-insensitive em title e description
        $busca = Task::query()
            ->forUser($user->id)
            ->search('DOCKER')
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $this->assertSame([$tLow->id, $tHigh->id], $busca);

        // Ordenação semântica de prioridade (low < medium < high)
        $asc = Task::query()
            ->forUser($user->id)
            ->orderByContract('priority')
            ->pluck('id')
            ->all();
        $this->assertSame([$tLow->id, $tMed->id, $tHigh->id], $asc);

        $desc = Task::query()
            ->forUser($user->id)
            ->orderByContract('-priority')
            ->pluck('id')
            ->all();
        $this->assertSame([$tHigh->id, $tMed->id, $tLow->id], $desc);
    }
}
