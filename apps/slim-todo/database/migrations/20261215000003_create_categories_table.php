<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Cria a tabela `categories` com unicidade case-insensitive por usuário.
 */
final class CreateCategoriesTable extends AbstractMigration
{
    public function up(): void
    {
        $table = $this->table('categories');
        $table
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('name', 'string', ['limit' => 80, 'null' => false])
            ->addColumn('color', 'string', ['limit' => 7, 'default' => '#6c757d', 'null' => false])
            ->addColumn('created_at', 'timestamp', ['timezone' => true, 'default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['timezone' => true, 'default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
            ->create();

        $this->execute('CREATE UNIQUE INDEX uq_categories_user_lower_name ON categories (user_id, LOWER(name))');
    }

    public function down(): void
    {
        $this->table('categories')->drop()->save();
    }
}
