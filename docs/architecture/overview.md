# Visão arquitetural (`drf-to-laravel-todo`)

## Estilo arquitetural

Monorepo didático contendo **três aplicações independentes** (backend REST + renderização do shell HTML pelo respectivo template engine), alinhadas por um **contrato único de API REST** especificado via SDD: duas *batteries-included* (DRF e Laravel) e um micro-framework PSR explícito (Slim 4).

## Contexto do sistema

```text
+--------------------------------------------------------------------------------------+
|                              Navegador (Usuário Final)                               |
|                   Alpine.js + Bootstrap 5 (consumindo /api/v1/*)                     |
+----------------+----------------------------------+----------------------------------+
                 | HTTP :8100                       | HTTP :8101                       | HTTP :8102
                 v                                  v                                  v
+--------------------------------+  +-------------------------------+  +-------------------------------+
|  apps/drf-todo (Python 3.13)   |  | apps/laravel-todo (PHP 8.3+)  |  |  apps/slim-todo (PHP 8.3+)    |
| - Django Templates             |  | - Blade                       |  | - Twig                        |
| - DRF ViewSets + Serializers   |  | - Controllers + FormRequests  |  | - Invokable Actions + PSR-7/15|
| - DRF TokenAuth (Bearer)       |  | - JsonResources + Sanctum     |  | - PHP-DI + BearerMiddleware   |
| - Django ORM                   |  | - Eloquent ORM                |  | - PDO puro + Repository/Phinx |
+----------------+---------------+  +---------------+---------------+  +---------------+---------------+
                 |                                  |                                  |
                 +----------------------------------+----------------------------------+
                                                    |
                                                    v
                      +-----------------------------------------------------------+
                      |          PostgreSQL 16 (infra/docker Compose :5433)       |
                      |   drf_todo      |      laravel_todo      |   slim_todo    |
                      +-----------------------------------------------------------+
```

## Módulos e responsabilidades

- **`apps/drf-todo` (porta `8100`):** implementação de referência em Python/Django. Expõe a página principal via Django Templates e a API `/api/v1/*` via DRF.
- **`apps/laravel-todo` (porta `8101`):** tradução idiomática full-stack em PHP/Laravel. Expõe a página principal via Blade e a API `/api/v1/*` via Controllers, FormRequests, JsonResources, Policies e Sanctum.
- **`apps/slim-todo` (porta `8102`):** tradução idiomática minimalista em PHP/Slim 4 (PSR-7, PSR-11, PSR-15). Expõe a página principal via Twig e a API `/api/v1/*` via Actions invocáveis, PDO puro, Repository Pattern e Phinx.
- **`infra/docker` e `infra/maintenance`:** orquestração dos 4 containers (`postgres`, `drf-todo`, `laravel-todo`, `slim-todo`) e rotinas de limpeza Docker.
- **`specs/` e `docs/pedagogia/`:** fonte única do contrato REST e guias comparativos etapa a etapa.

## Fluxos principais

1. **Autenticação por Token:** usuário se registra ou faz login (`/api/v1/auth/register`, `/api/v1/auth/login`), recebe um token pessoal e o frontend Alpine.js passa a enviá-lo via `Authorization: Bearer <token>`.
2. **Gestão de Categorias:** usuário autenticado cria, lista, atualiza e remove suas próprias categorias (`/api/v1/categories`).
3. **Gestão de Tarefas:** usuário autenticado gerencia tarefas vinculadas opcionalmente a uma categoria (`/api/v1/tasks`), aplicando filtros (`status`, `priority`, `category`), busca textual (`search`), ordenação e paginação.

## Integrações e dependências externas

- **PostgreSQL 16** (via Docker Compose, com bancos isolados por aplicação).
- **Bootstrap 5 e Alpine.js** (carregados no frontend servido pelos templates Django, Blade e Twig).

## Restrições arquiteturais

- Nenhuma aplicação acessa o banco de outra; a consistência decorre exclusivamente do contrato REST e das especificações em `specs/`.
- PHP e Composer não estão disponíveis no host e rodam via containers Docker.
