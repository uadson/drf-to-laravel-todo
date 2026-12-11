# Estado da tarefa ativa

> Arquivo operacional. Atualize ao iniciar, pausar ou concluir uma etapa.

- **Task ID:** ETAPA-02
- **Feature:** `FEAT-001` — Especificação, Contrato Único da API REST e ADRs
- **Status:** COMPLETED (aguardando aprovação do usuário para Etapa 3)
- **Responsável/agente:** Arquiteto e Engenheiro Python/PHP

## Objetivo atual

Especificar integralmente o domínio TODO (`FEAT-001`), definir o contrato HTTP/JSON unificado entre DRF e Laravel, decompor plano e tarefas e registrar os ADRs fundacionais (`ADR-001` a `ADR-004`).

## Contexto carregado

- `specs/features/001-todo-app/spec.md` (`FR-001`..`FR-015`, `AC-001`..`AC-015`)
- `specs/features/001-todo-app/api-contract.md` (15 endpoints, `Bearer`, sem trailing slash, `422` unificado, paginação `{items, meta}`, `404` anti-IDOR)
- `docs/architecture/decisions/ADR-001..004`

## Concluído

- Criação de `spec.md`, `api-contract.md`, `plan.md`, `tasks.md` e `verification.md` em `specs/features/001-todo-app/`.
- Criação de `ADR-001` a `ADR-004` e índice em `docs/architecture/decisions/README.md`.
- Atualização de `AGENTS.md`, `docs/pedagogia/README.md` (5 pontos de divergência padrão DRF vs Laravel) e `.ai/context/project-context.md`.

## Próximas ações

- Aguardar aprovação explícita do usuário para iniciar a **Etapa 3** (Infraestrutura Docker `/infra` e bootstrap de `apps/drf-todo` e `apps/laravel-todo`).

## Bloqueios e decisões pendentes

- Nenhum bloqueio. Repositório remoto GitHub (`origin`) ativo e sincronizado.
