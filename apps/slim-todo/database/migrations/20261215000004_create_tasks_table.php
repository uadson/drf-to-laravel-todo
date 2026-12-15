<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Cria a tabela `tasks` com FKs (`ON DELETE SET NULL` em categoria) e índices compostos.
 */
final class CreateTasksTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('tasks');
        $table
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('category_id', 'integer', ['null' => true])
            ->addColumn('title', 'string', ['limit' => 150, 'null' => false])
            ->addColumn('description', 'text', ['default' => '', 'null' => false])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'pending', 'null' => false])
            ->addColumn('priority', 'string', ['limit' => 10, 'default' => 'medium', 'null' => false])
            ->addColumn('due_date', 'date', ['null' => true])
            ->addColumn('completed_at', 'timestamp', ['timezone' => true, 'null' => true])
            ->addColumn('created_at', 'timestamp', ['timezone' => true, 'default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['timezone' => true, 'default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
            ->addForeignKey('category_id', 'categories', 'id', ['delete' => 'SET_NULL', 'update' => 'NO_ACTION'])
            ->addIndex(['user_id', 'status'], ['name' => 'idx_tasks_user_status'])
            ->addIndex(['user_id', 'priority'], ['name' => 'idx_tasks_user_priority'])
            ->addIndex(['user_id', 'due_date'], ['name' => 'idx_tasks_user_due_date'])
            ->addIndex(['user_id', 'created_at'], ['name' => 'idx_tasks_user_created_at'])
            ->create();
    }
}
