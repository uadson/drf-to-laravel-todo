# CHG-001: Inclusão do micro-framework PHP Slim 4 (`apps/slim-todo`)

- **Status:** ACCEPTED / IMPLEMENTED (Etapa 3B)
- **Data:** 2026-12-15
- **Responsável:** Uadson Feitosa

## Motivação

Para um desenvolvedor Python, o contraste entre **Django REST Framework** e **Laravel** ilustra dois frameworks *batteries-included* (com ORM, migrations e convenções integradas). Incluir o **Slim 4** adiciona ao projeto o paralelo direto com micro-frameworks explícitos (como **FastAPI/Flask** em Python), permitindo estudar **PSR-7** (HTTP messages), **PSR-11** (DI Container via PHP-DI), **PSR-15** (Middlewares), **PDO puro + Repository Pattern**, **Phinx** para migrações e **Twig** (sintaxe irmã de Django Templates/Jinja2).

## Escopo da mudança

1. Adicionar a terceira aplicação `apps/slim-todo` na porta `8102`, mantendo **100% de paridade** com `specs/features/001-todo-app/api-contract.md`.
2. Provisionar os bancos isolados `slim_todo` e `slim_todo_test` no mesmo serviço PostgreSQL 16 (`:5433`).
3. Criar `infra/docker/Dockerfile.slim` e o serviço `slim-todo` em `infra/docker/docker-compose.yml`.
4. Atualizar a especificação (`spec.md`, `api-contract.md`, `plan.md`, `tasks.md`, `verification.md`), governança, glossário DRF → Laravel → Slim 4 e documentação duradoura.

## Impactos

- `docs/architecture/decisions/ADR-005-inclusao-slim-framework.md`
- `specs/features/001-todo-app/*`
- `.ai/context/*`, `.ai/governance/coding-standards.md`, `.ai/skills/drf-to-laravel-translation/SKILL.md`
- `docs/*`, `infra/docker/*`, `apps/slim-todo/*`, `AGENTS.md`, `README.md`

## Critérios de conclusão

- [x] `ADR-005` registrado e fontes canônicas atualizadas.
- [ ] Container `slim-todo` ativo na porta `8102` com bancos `slim_todo` e `slim_todo_test`.
- [ ] `GET /api/v1/health` retornando `{"status": "ok", "framework": "slim"}` (`200`) com teste `PHPUnit` verde (TDD).
- [ ] `python3 scripts/validate.py` passando.
