# Estado da tarefa ativa

> Arquivo operacional. Atualize ao iniciar, pausar ou concluir uma etapa.

- **Task ID:** ETAPA-01
- **Feature:** Fundação do projeto e adaptação do `sdd-standard`
- **Status:** COMPLETED (aguardando aprovação do usuário para Etapa 2)
- **Responsável/agente:** Arquiteto e Engenheiro Python/PHP

## Objetivo atual

Concluir a estruturação do monorepo `drf-to-laravel-todo` com governança, glossário pedagógico DRF → Laravel, documentação duradoura inicial e versionamento Git (`v0.1.0`).

## Contexto carregado

- Decisões aprovadas pelo usuário: monorepo único, escopo TODO Avançado (CRUD + status/prioridade/prazo/filtros/busca/paginação + autenticação por token + categorias), PostgreSQL (2 bancos isolados via Docker), frontend Alpine.js + Bootstrap 5 servido por Django Templates e Blade.

## Concluído

- Extração de `sdd-standard.zip` para `/home/uadson/repos/drf-to-laravel-todo`.
- Criação dos diretórios `apps/drf-todo/`, `apps/laravel-todo/`, `infra/docker/`, `infra/maintenance/` e `docs/pedagogia/`.
- Adaptação de `AGENTS.md`, `README.md`, `CONTRIBUTING.md`, `.gitignore`, `.ai/governance/*`, `.ai/workflows/feature-development.md`, `.ai/context/*`, skill `drf-to-laravel-translation` e documentação em `docs/`.

## Próximas ações

- Aguardar aprovação explícita do usuário para iniciar a **Etapa 2** (`FEAT-001`: especificação completa do TODO, contrato único da API REST, plano, tarefas e ADRs).

## Bloqueios e decisões pendentes

- Nenhum repositório remoto Git configurado neste momento (tag `v0.1.0` mantida localmente até definição do remoto).
