# Contexto do projeto

> Mantenha este arquivo curto. Ele é o resumo de orientação inicial do monorepo.

## Identificação

- **Nome:** `drf-to-laravel-todo`
- **Descrição:** Monorepo pedagógico com três aplicações equivalentes de lista de tarefas (TODO) — em Django REST Framework (Python), Laravel (PHP full-stack) e Slim 4 (PHP micro-framework PSR) — todas com frontend em Alpine.js + Bootstrap 5.
- **Estágio:** Etapa 4 — Camada de Dados (`Category`, `Task`, migrations e repositórios) concluída em TDD nos 3 frameworks
- **Responsável:** Uadson Feitosa

## Problema e objetivo

Desenvolvedores experientes em Python e Django REST Framework frequentemente enfrentam atrito ao migrar para PHP moderno por desconhecerem como os mesmos conceitos (ORM vs SQL explícito, migrations, validação, serialização, roteamento, middlewares, autenticação por token e testes) se organizam tanto em frameworks *batteries-included* (**Laravel**) quanto em micro-frameworks PSR (**Slim 4**).

## Usuários e domínio

- **Ator principal:** Usuário autenticado que gerencia suas próprias categorias e tarefas.
- **Conceitos de domínio:** Usuário (`User`), Token de Acesso (`Token` / `PersonalAccessToken` / `api_tokens`), Categoria (`Category`), Tarefa (`Task` com título, descrição, status, prioridade, data limite e timestamps).

## Arquitetura em uma frase

Monorepo com três aplicações independentes (`apps/drf-todo`, `apps/laravel-todo` e `apps/slim-todo`) cumprindo o mesmo contrato REST e interface Alpine.js + Bootstrap 5 (via Django Templates, Blade e Twig), persistindo em bancos isolados no PostgreSQL 16 via Docker Compose.

## Stack principal

- **Linguagens:** Python 3.13 (`uv`) e PHP 8.3+ (`Composer` via Docker)
- **Backend:** Django + DRF (`:8100`) vs Laravel 13 (`:8101`) vs Slim 4 + PHP-DI (`:8102`)
- **Persistência:** Django ORM vs Eloquent ORM vs PDO puro + Repository Pattern + Phinx
- **Autenticação API:** DRF TokenAuthentication (`Bearer`) vs Laravel Sanctum vs `BearerAuthMiddleware` PSR-15
- **Frontend:** Django Templates vs Blade vs Twig, todos com Alpine.js + Bootstrap 5
- **Banco de dados:** PostgreSQL 16 (`drf_todo`, `laravel_todo`, `slim_todo`)
- **Infraestrutura:** Docker e Docker Compose em `/infra/docker/` e manutenção em `/infra/maintenance/`
- **Testes:** `pytest` + `pytest-django` (Python) e `PHPUnit` (Laravel e Slim via Docker)

## Restrições relevantes

- **Ambiente local:** `php` e `composer` não estão instalados no host Linux; toda execução PHP/Laravel/Slim ocorrerá dentro de containers Docker.
- **Ritmo pedagógico:** avançar rigorosamente uma etapa por vez, sempre após aprovação do usuário.
- **Compatibilidade de contrato:** payloads JSON, status codes, filtros e paginação devem ser idênticos nos três backends.

## Estado atual

- **Concluído:** Etapas 1, 2, 3, 3B e 4 (infraestrutura completa + camada de dados validada em TDD nos 3 frameworks: DRF, Laravel e Slim 4).
- **Próxima entrega:** Etapa 5 — API REST (`Auth Bearer`, CRUD de categorias e tarefas, filtros, busca, ordenação e paginação) com TDD nos 3 frameworks.

## Links internos importantes

Consulte `.ai/context/context-map.md`, `.ai/context/glossary.md` e `docs/architecture/decisions/ADR-005-inclusao-slim-framework.md`.
