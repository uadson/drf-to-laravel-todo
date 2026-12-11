#!/usr/bin/env bash
set -euo pipefail

# Inicializa bancos de dados isolados para as aplicações DRF e Laravel (e testes do Laravel).
psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<-EOSQL
    SELECT 'CREATE DATABASE laravel_todo'
    WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'laravel_todo')\gexec

    SELECT 'CREATE DATABASE laravel_todo_test'
    WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'laravel_todo_test')\gexec

    GRANT ALL PRIVILEGES ON DATABASE laravel_todo TO "$POSTGRES_USER";
    GRANT ALL PRIVILEGES ON DATABASE laravel_todo_test TO "$POSTGRES_USER";
EOSQL
