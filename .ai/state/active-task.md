# Estado da tarefa ativa

> Arquivo operacional. Atualize ao iniciar, pausar ou concluir uma etapa.

- **Task ID:** ETAPA-03
- **Feature:** `FEAT-001` — Infraestrutura Docker (`/infra`) e Bootstrap DRF + Laravel (`TASK-001`..`TASK-003`)
- **Status:** COMPLETED (aguardando aprovação do usuário para Etapa 4)
- **Responsável/agente:** Arquiteto e Engenheiro Python/PHP

## Objetivo atual

Disponibilizar a infraestrutura Docker Compose + PostgreSQL 16 (bancos isolados) e inicializar `apps/drf-todo` (porta `8100`) e `apps/laravel-todo` (porta `8101`) com `GET /api/v1/health` validado em TDD.

## Contexto carregado

- `infra/docker/docker-compose.yml` (`postgres` `:5433`, `drf-todo` `:8100`, `laravel-todo` `:8101`)
- `apps/drf-todo/` (Django 5.2 + DRF 3.18 + `uv` + `CustomUser`)
- `apps/laravel-todo/` (Laravel 13 + Sanctum 4.5 + `PHPUnit` + `JsonResource::withoutWrapping()`)

## Concluído

- `TASK-001`: `/infra/docker/` e `/infra/maintenance/` criados e containers em execução saudável.
- `TASK-002`: Bootstrap DRF, `CustomUser` migrado no Postgres `drf_todo`, `GET /api/v1/health` verde em TDD (`pytest` + `ruff`).
- `TASK-003`: Bootstrap Laravel via Composer no Docker, Sanctum instalado, migrado no Postgres `laravel_todo`, `GET /api/v1/health` verde em TDD (`PHPUnit`).

## Próximas ações

- Aguardar aprovação explícita do usuário para iniciar a **Etapa 4** (`TASK-004` a `TASK-007`: Models `Category` e `Task`, migrations e regras de persistência com TDD).

## Bloqueios e decisões pendentes

- Portas do host ajustadas para `8100` (DRF), `8101` (Laravel) e `5433` (PostgreSQL) devido a serviços pré-existentes nas portas `8000` e `5432`.
