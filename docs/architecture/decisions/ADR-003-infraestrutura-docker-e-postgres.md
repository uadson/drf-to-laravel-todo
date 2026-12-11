# ADR-003: Infraestrutura Docker Compose e PostgreSQL Isolado

- **Status:** ACCEPTED
- **Data:** 2026-12-11
- **Responsáveis:** Uadson Feitosa

## Contexto

No ambiente de desenvolvimento atual, Python `3.13` e `uv` estão disponíveis no host, mas `php` e `composer` não estão instalados localmente. Além disso, as diretrizes de engenharia do projeto exigem Docker e Docker Compose organizados sob `/infra/docker/` e scripts de manutenção sob `/infra/maintenance/`.

## Decisão

1. Orquestrar `postgres` (PostgreSQL 16), `drf-todo` (porta `8000`) e `laravel-todo` (porta `8001`) em `/infra/docker/docker-compose.yml`, com template `/infra/docker/env-example` e Dockerfiles dedicados.
2. Utilizar **um único serviço PostgreSQL** inicializado com **dois bancos isolados**: `drf_todo` e `laravel_todo`.
3. Executar todos os comandos do ecossistema PHP/Laravel (`composer`, `php artisan`, `PHPUnit`) dentro do container `laravel-todo`.
4. Manter rotinas de limpeza em `/infra/maintenance/` (`docker-cleanup.service`, `docker-cleanup.sh`, `docker-cleanup.timer`, `readme.md`).

## Alternativas consideradas

- **SQLite por aplicação:** mais leve, porém não exercita migrações/índices/tipos reais de PostgreSQL nem configuração multi-container em Compose.
- **Dois containers PostgreSQL separados:** consumo dobrado de memória sem ganho didático.

## Consequências

- **Positivas:** ambiente idêntico ao de staging/produção, zero poluição de PHP no host, bancos completamente isolados entre si.
- **Negativas:** dependência do daemon Docker ativo para executar comandos e testes do Laravel.

## Referências

- `docs/engineering/development-setup.md`
- `docs/engineering/deployment.md`
