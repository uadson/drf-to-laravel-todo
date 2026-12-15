# Estado da tarefa ativa

> Arquivo operacional. Atualize ao iniciar, pausar ou concluir uma etapa.

- **Task ID:** ETAPA-04
- **Feature:** `FEAT-001` — Camada de Dados (`TASK-004`..`TASK-007B`)
- **Status:** COMPLETED (aguardando aprovação do usuário para Etapa 5)
- **Responsável/agente:** Arquiteto e Engenheiro Python/PHP

## Objetivo atual

Implementar em TDD as tabelas, migrations, modelos/repositórios e regras de persistência (`Category`, `Task`, `completed_at`, `ON DELETE SET NULL`, unicidade case-insensitive por usuário, filtros/busca/ordenação semântica de prioridade) nos 3 frameworks.

## Contexto carregado

- `apps/drf-todo/todos/models.py` + `tests/test_models.py`
- `apps/laravel-todo/app/Models/*` + `app/Enums/*` + `database/migrations/*` + `tests/Unit/TaskModelTest.php`
- `apps/slim-todo/src/Infrastructure/Persistence/*` + `database/migrations/*` + `tests/Unit/TaskRepositoryTest.php`

## Concluído

- `TASK-004` & `TASK-005` (DRF): migrations + `Category`/`Task`/`QuerySet`s + `6 passed` (`pytest`) + `ruff` limpo.
- `TASK-006` & `TASK-007` (Laravel): Enums + migrations + `Category`/`Task`/Factories + `8 passed (28 assertions)` (`PHPUnit`).
- `TASK-007B` (Slim 4): Enums + 4 migrations Phinx + 4 repositórios PDO (`User`, `Token`, `Category`, `Task`) + `7 tests (39 assertions)` (`PHPUnit`).

## Próximas ações

- Aguardar aprovação explícita do usuário para iniciar a **Etapa 5** (`TASK-008` a `TASK-013`: API REST completa nos 3 frameworks com TDD).

## Bloqueios e decisões pendentes

- Nenhum bloqueio em aberto.
