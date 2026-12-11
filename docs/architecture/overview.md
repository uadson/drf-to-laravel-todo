# Visão arquitetural (`drf-to-laravel-todo`)

## Estilo arquitetural

Monorepo didático contendo **duas aplicações monolíticas modulares independentes** (backend REST + renderização do shell HTML pelo respectivo template engine), alinhadas por um **contrato único de API REST** especificado via SDD.

## Contexto do sistema

```text
+-----------------------------------------------------------------------+
|                       Navegador (Usuário Final)                       |
|            Alpine.js + Bootstrap 5 (consumindo /api/v1/*)             |
+-------------------+-------------------------------+-------------------+
                    | HTTP :8000                    | HTTP :8001
                    v                               v
+-----------------------------------+   +-------------------------------+
|    apps/drf-todo (Python 3.13)    |   |  apps/laravel-todo (PHP 8.3+) |
|  - Django Templates (shell HTML)  |   |  - Blade (shell HTML)         |
|  - DRF ViewSets + Serializers     |   |  - Controllers + FormRequests |
|  - DRF TokenAuthentication        |   |  - JsonResources + Sanctum    |
|  - Django ORM                     |   |  - Eloquent ORM               |
+-----------------+-----------------+   +---------------+---------------+
                  |                                     |
                  v                                     v
          +---------------------------------------------------+
          |        PostgreSQL 16 (infra/docker Compose)       |
          |    Banco: drf_todo     |     Banco: laravel_todo  |
          +---------------------------------------------------+
```

## Módulos e responsabilidades

- **`apps/drf-todo` (porta `8000`):** implementação de referência no ecossistema Python/Django. Expõe a página principal via Django Templates e a API `/api/v1/` via DRF.
- **`apps/laravel-todo` (porta `8001`):** tradução idiomática no ecossistema PHP/Laravel. Expõe a página principal via Blade e a API `/api/v1/` via Controllers, FormRequests, JsonResources e Sanctum.
- **`infra/docker` e `infra/maintenance`:** orquestração de containers (PostgreSQL, aplicação PHP/Laravel, aplicação Python/DRF) e rotinas de limpeza Docker.
- **`specs/` e `docs/pedagogia/`:** fonte única do contrato REST e guias comparativos etapa a etapa.

## Fluxos principais

1. **Autenticação por Token:** usuário se registra ou faz login (`/api/v1/auth/register`, `/api/v1/auth/login`), recebe um token pessoal e o frontend Alpine.js passa a enviá-lo no cabeçalho `Authorization`.
2. **Gestão de Categorias:** usuário autenticado cria, lista, atualiza e remove suas próprias categorias (`/api/v1/categories/`).
3. **Gestão de Tarefas:** usuário autenticado gerencia tarefas vinculadas opcionalmente a uma categoria (`/api/v1/tasks/`), aplicando filtros (`status`, `priority`, `category`), busca textual (`search`), ordenação e paginação.

## Integrações e dependências externas

- **PostgreSQL 16** (via Docker Compose, dois bancos isolados no mesmo container de banco).
- **Bootstrap 5 e Alpine.js** (carregados no frontend servido pelos templates Django e Blade).

## Restrições arquiteturais

- Nenhuma aplicação acessa o banco da outra; a consistência decorre exclusivamente do contrato REST e das especificações em `specs/`.
- PHP e Composer não estão disponíveis no host e devem rodar via container Docker.
