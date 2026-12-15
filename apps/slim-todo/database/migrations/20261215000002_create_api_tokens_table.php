<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Cria a tabela `api_tokens` para autenticação Bearer no Slim 4.
 */
final class CreateApiTokensTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('api_tokens');
        $table
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('token_hash', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('last_used_at', 'timestamp', ['timezone' => true, 'null' => true])
            ->addColumn('created_at', 'timestamp', ['timezone' => true, 'default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE', 'update' => 'NO_ACTION'])
            ->addIndex(['token_hash'], ['unique' => true, 'name' => 'uq_api_tokens_hash'])
            ->addIndex(['user_id'], ['name' => 'idx_api_tokens_user_id'])
            ->create();
    }
}
