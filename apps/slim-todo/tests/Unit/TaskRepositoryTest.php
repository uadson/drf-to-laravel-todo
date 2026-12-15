<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Enums\TaskPriority;
use App\Domain\Enums\TaskStatus;
use App\Infrastructure\Persistence\PdoCategoryRepository;
use App\Infrastructure\Persistence\PdoTaskRepository;
use App\Infrastructure\Persistence\PdoTokenRepository;
use App\Infrastructure\Persistence\PdoUserRepository;
use PDOException;
use Tests\DatabaseTestCase;

/**
 * Testes de unidade e persistência para os repositórios PDO do Slim 4 (TDD).
 */
final class TaskRepositoryTest extends DatabaseTestCase
{
    private PdoUserRepository $users;
    private PdoTokenRepository $tokens;
    private PdoCategoryRepository $categories;
    private PdoTaskRepository $tasks;

    protected function setUp(): void
    {
        parent::setUp();
        $this->users = new PdoUserRepository($this->pdo);
        $this->tokens = new PdoTokenRepository($this->pdo);
        $this->categories = new PdoCategoryRepository($this->pdo);
        $this->tasks = new PdoTaskRepository($this->pdo);
    }

    /**
     * Garante criação de usuário com e-mail normalizado e unicidade no PostgreSQL.
     */
    public function testUserRepositoryNormalizaEmailEImpedeDuplicacao(): void
    {
        $user = $this->users->create('Alice Silva', '  ALICE@Exemplo.COM ', password_hash('Password123!', PASSWORD_BCRYPT));

        $this->assertSame('alice@exemplo.com', $user['email']);
        $this->assertSame('Alice Silva', $user['name']);
        $this->assertNotNull($this->users->findByEmail('alice@exemplo.com'));
        $this->assertNotNull($this->users->findById((int) $user['id']));

        $this->expectException(PDOException::class);
        $this->users->create('Outra Alice', 'alice@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
    }

    /**
     * Garante emissão, validação por hash SHA-256 e revogação de tokens opacos.
     */
    public function testTokenRepositoryCriaValidaERevogaToken(): void
    {
        $user = $this->users->create('Bob', 'bob@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
        $plainToken = $this->tokens->createForUser((int) $user['id']);

        $this->assertNotEmpty($plainToken);

        // O token em texto plano nunca deve ser salvo puro na tabela api_tokens.
        $stmt = $this->pdo->prepare('SELECT token_hash FROM api_tokens WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $user['id']]);
        $savedHash = (string) $stmt->fetchColumn();
        $this->assertSame(hash('sha256', $plainToken), $savedHash);
        $this->assertNotSame($plainToken, $savedHash);

        $foundUser = $this->tokens->findUserByPlainToken($plainToken);
        $this->assertNotNull($foundUser);
        $this->assertSame((int) $user['id'], (int) $foundUser['id']);

        $this->tokens->revokePlainToken($plainToken);
        $this->assertNull($this->tokens->findUserByPlainToken($plainToken));
    }

    /**
     * Garante default `#6c757d`, unicidade case-insensitive por usuário e `tasks_count`.
     */
    public function testCategoryRepositoryUnicidadeCaseInsensitiveEContagem(): void
    {
        $alice = $this->users->create('Alice', 'alice@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
        $bob = $this->users->create('Bob', 'bob@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));

        $catAlice = $this->categories->create((int) $alice['id'], 'Trabalho');
        $this->assertSame('#6c757d', $catAlice['color']);

        // Outro usuário pode usar o mesmo nome.
        $catBob = $this->categories->create((int) $bob['id'], 'trabalho', '#0d6efd');
        $this->assertNotSame($catAlice['id'], $catBob['id']);

        // Listagem com contagem agregada via LEFT JOIN.
        $catCasa = $this->categories->create((int) $alice['id'], 'Casa');
        $this->tasks->create((int) $alice['id'], ['title' => 'T1', 'category_id' => $catAlice['id']]);
        $this->tasks->create((int) $alice['id'], ['title' => 'T2', 'category_id' => $catAlice['id']]);

        $lista = $this->categories->paginateForUser((int) $alice['id'], 1, 10);
        $porNome = [];
        foreach ($lista['items'] as $item) {
            $porNome[$item['name']] = $item['tasks_count'];
        }
        $this->assertSame(['Casa' => 0, 'Trabalho' => 2], $porNome);
        $this->assertNotNull($catCasa['id']);

        // Mesmo usuário não pode duplicar nome ignorando maiúsculas/minúsculas.
        $this->expectException(PDOException::class);
        $this->categories->create((int) $alice['id'], 'trabalho');
    }

    /**
     * Garante defaults da tarefa e que apagar categoria aplica `ON DELETE SET NULL`.
     */
    public function testTaskRepositoryDefaultsEOnDeleteSetNull(): void
    {
        $user = $this->users->create('Dan', 'dan@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
        $category = $this->categories->create((int) $user['id'], 'Temporária');

        $task = $this->tasks->create((int) $user['id'], [
            'title' => 'Tarefa vinculada',
            'category_id' => (int) $category['id'],
        ]);

        $this->assertSame('', $task['description']);
        $this->assertSame(TaskStatus::Pending->value, $task['status']);
        $this->assertSame(TaskPriority::Medium->value, $task['priority']);
        $this->assertNull($task['due_date']);
        $this->assertNull($task['completed_at']);

        $deleted = $this->categories->deleteForUser((int) $category['id'], (int) $user['id']);
        $this->assertTrue($deleted);

        $reloaded = $this->tasks->findForUser((int) $task['id'], (int) $user['id']);
        $this->assertNotNull($reloaded);
        $this->assertNull($reloaded['category_id']);
        $this->assertNull($reloaded['category']);
    }

    /**
     * Garante preenchimento, preservação e limpeza de `completed_at` conforme FR-010.
     */
    public function testTaskRepositoryGerenciaCompletedAtNasTransicoes(): void
    {
        $user = $this->users->create('Eva', 'eva@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));

        // 1. Criada já concluída -> preenche completed_at.
        $doneOnCreate = $this->tasks->create((int) $user['id'], [
            'title' => 'Já concluída',
            'status' => TaskStatus::Done->value,
        ]);
        $this->assertNotNull($doneOnCreate['completed_at']);

        // 2. Pendente -> concluída -> preenche completed_at.
        $task = $this->tasks->create((int) $user['id'], ['title' => 'Fluxo completo']);
        $this->assertNull($task['completed_at']);

        $updatedDone = $this->tasks->updateForUser((int) $task['id'], (int) $user['id'], [
            'status' => TaskStatus::Done->value,
        ]);
        $this->assertNotNull($updatedDone['completed_at']);

        // 3. Edita título mantendo status done -> preserva timestamp original.
        $originalTs = '2026-12-01T10:00:00Z';
        $stmt = $this->pdo->prepare('UPDATE tasks SET completed_at = :ts WHERE id = :id');
        $stmt->execute(['ts' => $originalTs, 'id' => $task['id']]);

        $updatedTitle = $this->tasks->updateForUser((int) $task['id'], (int) $user['id'], [
            'title' => 'Fluxo completo atualizado',
        ]);
        $this->assertSame($originalTs, $updatedTitle['completed_at']);

        // 4. Volta de done para in_progress -> limpa completed_at.
        $reopened = $this->tasks->updateForUser((int) $task['id'], (int) $user['id'], [
            'status' => TaskStatus::InProgress->value,
        ]);
        $this->assertNull($reopened['completed_at']);
    }

    /**
     * Garante filtros combinados, busca `ILIKE`, ordenação semântica e isolamento anti-IDOR.
     */
    public function testTaskRepositoryFiltrosBuscaOrdenacaoEIsolamento(): void
    {
        $user = $this->users->create('Frank', 'frank@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
        $other = $this->users->create('Grace', 'grace@exemplo.com', password_hash('Password123!', PASSWORD_BCRYPT));
        $catBackend = $this->categories->create((int) $user['id'], 'Backend');

        $tLow = $this->tasks->create((int) $user['id'], [
            'category_id' => (int) $catBackend['id'],
            'title' => 'Configurar Docker',
            'description' => 'Ambiente local',
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::Low->value,
            'due_date' => '2026-12-30',
        ]);
        $tHigh = $this->tasks->create((int) $user['id'], [
            'category_id' => null,
            'title' => 'Estudar PDO',
            'description' => 'Comparar com docker compose',
            'status' => TaskStatus::Pending->value,
            'priority' => TaskPriority::High->value,
            'due_date' => '2026-12-20',
        ]);
        $tMed = $this->tasks->create((int) $user['id'], [
            'category_id' => (int) $catBackend['id'],
            'title' => 'Criar migrations',
            'description' => 'Phinx e PDO',
            'status' => TaskStatus::InProgress->value,
            'priority' => TaskPriority::Medium->value,
            'due_date' => '2026-12-25',
        ]);
        $otherTask = $this->tasks->create((int) $other['id'], ['title' => 'Docker de outro usuário']);

        // Isolamento anti-IDOR
        $this->assertNull($this->tasks->findForUser((int) $otherTask['id'], (int) $user['id']));

        // Filtro combinado status + category=none
        $semCategoria = $this->tasks->paginateForUser((int) $user['id'], [
            'status' => 'pending',
            'category' => 'none',
        ]);
        $this->assertSame(1, $semCategoria['meta']['total']);
        $this->assertSame((int) $tHigh['id'], $semCategoria['items'][0]['id']);

        // Busca case-insensitive
        $busca = $this->tasks->paginateForUser((int) $user['id'], [
            'search' => 'DOCKER',
            'ordering' => 'due_date',
        ]);
        $this->assertSame(
            [(int) $tHigh['id'], (int) $tLow['id']],
            array_column($busca['items'], 'id')
        );

        // Ordenação semântica de prioridade
        $asc = $this->tasks->paginateForUser((int) $user['id'], ['ordering' => 'priority']);
        $this->assertSame(
            [(int) $tLow['id'], (int) $tMed['id'], (int) $tHigh['id']],
            array_column($asc['items'], 'id')
        );

        $desc = $this->tasks->paginateForUser((int) $user['id'], ['ordering' => '-priority']);
        $this->assertSame(
            [(int) $tHigh['id'], (int) $tMed['id'], (int) $tLow['id']],
            array_column($desc['items'], 'id')
        );
    }
}
