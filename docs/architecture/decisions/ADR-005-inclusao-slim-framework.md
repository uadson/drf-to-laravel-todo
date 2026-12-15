# ADR-005: Inclusão do Slim 4 (PDO + Repository + Phinx + Twig)

- **Status:** ACCEPTED
- **Data:** 2026-12-15
- **Responsáveis:** Uadson Feitosa

## Contexto

Com `apps/drf-todo` (Django REST Framework) e `apps/laravel-todo` (Laravel 13), o projeto já compara dois frameworks *batteries-included*. Para enriquecer a jornada pedagógica de desenvolvedores Python que também conhecem micro-frameworks explícitos (FastAPI/Flask), o projeto passou a incluir um micro-framework PHP moderno: **Slim 4** (`apps/slim-todo`), cumprindo exatamente o mesmo contrato REST definido em `ADR-002`.

## Decisão

1. **Micro-framework e padrões PSR:** adotar **Slim 4** (`slim/slim`) com **`slim/psr7`** (PSR-7), **`php-di/php-di`** (PSR-11) e middlewares **PSR-15**, na porta **`8102`** (`SLIM_PORT=8102`).
2. **Persistência sem ORM:** utilizar **PDO puro** (PostgreSQL via `pdo_pgsql`) encapsulado pelo **Repository Pattern** com *prepared statements* obrigatórios e migrações imperativas gerenciadas pelo **Phinx** (`robmorgan/phinx`), nos bancos isolados `slim_todo` e `slim_todo_test`.
3. **Autenticação por token:** implementar `BearerAuthMiddleware` (PSR-15) validando tokens opacos persistidos em tabela `api_tokens` (hash SHA-256) e injetando o usuário autenticado como atributo da requisição PSR-7.
4. **Template engine:** utilizar **Twig (`slim/twig-view`)** para servir o shell Alpine.js + Bootstrap 5, completando a tríade `Django Templates` ↔ `Blade` ↔ `Twig`.
5. **Testes (TDD):** utilizar **PHPUnit** executando testes in-memory sobre o pipeline PSR-7 (`$app->handle($request)`) contra o banco `slim_todo_test`.

## Alternativas consideradas

- **Doctrine ORM + Doctrine Migrations:** aproxima-se do padrão Data Mapper (SQLAlchemy), porém introduz alta complexidade de configuração e oculta o SQL explícito que diferencia pedagogicamente o Slim do Eloquent/Django ORM.
- **Eloquent standalone (`illuminate/database`):** reutilizaria o ORM do Laravel, reduzindo o ganho pedagógico de contrastar ORM vs SQL/Repository explícito.
- **PHP-View (`slim/php-view`):** evitaria instalar o Twig, mas perderia a comparação didática direta entre `Django Templates`, `Blade` e `Twig`.

## Consequências

- **Positivas:** visão completa do ecossistema PHP (full-stack Laravel vs micro-framework Slim 4), entendimento prático das PSRs (7, 11 e 15), domínio de SQL explícito com PDO e comparação direta entre três template engines.
- **Negativas / custos:** exige manter três aplicações em sincronia com o mesmo contrato REST e escrever queries/hidratação manualmente nos repositórios do Slim 4.

## Referências

- `changes/archive/CHG-001-incluir-slim-framework.md`
- `specs/features/001-todo-app/api-contract.md`
- `.ai/context/glossary.md`
