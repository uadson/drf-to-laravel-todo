# ADR-001: Escolha do Django REST Framework em paralelo com Laravel

- **Status:** ACCEPTED
- **Data:** 2026-12-11
- **Responsáveis:** Uadson Feitosa

## Contexto

Em projetos Python de produção deste ambiente, há preferência padrão pelo uso de FastAPI para construção de APIs. Contudo, o propósito específico deste monorepo é **pedagógico**: proporcionar ao desenvolvedor Python/DRF uma tradução clara e simétrica para PHP/Laravel por meio de uma aplicação TODO com ORM integrado, migrações, autenticação por token, serialização, permissões e templates.

## Decisão

Adotar **Django + Django REST Framework (`apps/drf-todo`)** em monorepo único ao lado de **Laravel (`apps/laravel-todo`)**, utilizando **exceção técnica justificada pelo objetivo pedagógico**.

## Alternativas consideradas

- **FastAPI + SQLAlchemy + Laravel:** atende melhor preferências gerais de microsserviços Python, mas perde a equivalência estrutural direta (`Django ORM` vs `Eloquent`, `makemigrations` vs `make:migration`, `DefaultRouter` vs `Route::apiResource`, `Django Templates` vs `Blade`).
- **Dois repositórios separados:** dificultaria comparar código, contrato único e especificações SDD lado a lado.

## Consequências

- **Positivas:** mapeamento direto 1-para-1 de quase todas as camadas entre DRF e Laravel; única fonte de especificação em `specs/features/001-todo-app/`.
- **Negativas / custos:** manter dois ambientes (Python `uv` e PHP Docker) no mesmo repositório, mitigado pelo isolamento em `apps/drf-todo/` e `apps/laravel-todo/`.

## Referências

- `specs/features/001-todo-app/spec.md`
- `.ai/context/glossary.md`
