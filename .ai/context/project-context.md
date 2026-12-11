# Contexto do projeto

> Mantenha este arquivo curto. Ele é o resumo de orientação inicial do monorepo.

## Identificação

- **Nome:** `drf-to-laravel-todo`
- **Descrição:** Monorepo pedagógico com duas aplicações equivalentes de lista de tarefas (TODO) — uma em Django REST Framework (Python) e outra em Laravel (PHP) — ambas com frontend em Alpine.js + Bootstrap 5.
- **Estágio:** Etapa 2 — Especificação `FEAT-001`, Contrato Único da API REST e ADRs concluídos
- **Responsável:** Uadson Feitosa

## Problema e objetivo

Desenvolvedores experientes em Python e Django REST Framework frequentemente enfrentam atrito ao migrar para PHP/Laravel por desconhecerem como os mesmos conceitos (ORM, migrations, validação, serialização, roteamento, autenticação por token e testes) se organizam no ecossistema PHP. O objetivo é ensinar Laravel por meio de uma tradução prática, passo a passo, implementando o mesmo produto nos dois frameworks.

## Usuários e domínio

- **Ator principal:** Usuário autenticado que gerencia suas próprias categorias e tarefas.
- **Conceitos de domínio:** Usuário (`User`), Token de Acesso (`Token` / `PersonalAccessToken`), Categoria (`Category`), Tarefa (`Task` com título, descrição, status, prioridade, data limite e timestamps).

## Arquitetura em uma frase

Monorepo com duas aplicações web/API independentes (`apps/drf-todo` e `apps/laravel-todo`) que compartilham o mesmo contrato REST e a mesma interface Alpine.js + Bootstrap 5 (via Django Templates vs Blade), persistindo em bancos isolados no mesmo serviço PostgreSQL via Docker Compose.

## Stack principal

- **Linguagens:** Python 3.13 (`uv`) e PHP 8.3+ (`Composer` via Docker)
- **Backend:** Django + Django REST Framework vs Laravel
- **Autenticação API:** DRF Token Authentication vs Laravel Sanctum
- **Frontend:** Django Templates vs Blade, ambos com Alpine.js + Bootstrap 5
- **Banco de dados:** PostgreSQL 16 (bancos isolados `drf_todo` e `laravel_todo`)
- **Infraestrutura:** Docker e Docker Compose em `/infra/docker/` e manutenção em `/infra/maintenance/`
- **Testes:** `pytest` + `pytest-django` (Python) e `PHPUnit` (PHP via Docker)

## Restrições relevantes

- **Ambiente local:** `php` e `composer` não estão instalados no host Linux; toda execução PHP/Laravel ocorrerá dentro de containers Docker.
- **Ritmo pedagógico:** avançar rigorosamente uma etapa por vez, sempre após aprovação do usuário.
- **Compatibilidade de contrato:** payloads JSON, status codes, filtros e paginação devem ser equivalentes entre DRF e Laravel.

## Estado atual

- **Concluído:** Etapa 1 (adaptação do `sdd-standard`, governança e glossário) e Etapa 2 (`specs/features/001-todo-app/spec.md`, `api-contract.md`, `plan.md`, `tasks.md`, `verification.md` e `ADR-001`..`ADR-004`).
- **Próxima entrega:** Etapa 3 — Infraestrutura Docker (`/infra`) e bootstrap das duas aplicações (`apps/drf-todo` e `apps/laravel-todo`).

## Links internos importantes

Consulte `.ai/context/context-map.md` e `.ai/context/glossary.md`.
