# Relatório de verificação: Aplicação TODO Bilíngue (`FEAT-001`)

- **Especificação:** `FEAT-001` (`specs/features/001-todo-app/spec.md`)
- **Data:** 2026-12-15 *(atualizado na Etapa 3B; execuções completas serão preenchidas nas Etapas 4–7)*
- **Responsável:** Uadson Feitosa

## Rastreabilidade

| Requisito / Critério | Verificação / Evidência prevista | Resultado | Observações |
|---|---|---|---|
| FR-001 / AC-001 | `test_health_api.py` (`pytest`: 1 passed), Laravel `HealthApiTest` (`PHPUnit`: 3 passed), Slim `HealthApiTest` (`PHPUnit`: 1 passed) + `curl` `:8100`, `:8101`, `:8102` | PASS | Concluído nas Etapas 3 e 3B (`TASK-002`, `TASK-003`, `TASK-003B`) |
| FR-002 / AC-002 | Teste `POST /api/v1/auth/register` (`pytest` & `PHPUnit`) | NOT_RUN | Previsto na Etapa 5 (`TASK-008`, `TASK-009`) |
| FR-003 / AC-003 | Teste `POST /api/v1/auth/login` válido e inválido (`pytest` & `PHPUnit`) | NOT_RUN | Previsto na Etapa 5 (`TASK-008`, `TASK-009`) |
| FR-004 / AC-004 | Teste `GET /api/v1/auth/me` com e sem token | NOT_RUN | Previsto na Etapa 5 (`TASK-008`, `TASK-009`) |
| FR-005 / AC-005 | Teste `POST /api/v1/auth/logout` + invalidação do token | NOT_RUN | Previsto na Etapa 5 (`TASK-008`, `TASK-009`) |
| FR-006 / AC-006 | Teste CRUD de categorias, unicidade e `tasks_count` | NOT_RUN | Previsto na Etapa 5 (`TASK-010`, `TASK-011`) |
| FR-007 / AC-007 | Teste `POST /api/v1/tasks` com defaults e `category_id` | NOT_RUN | Previsto na Etapa 5 (`TASK-012`, `TASK-013`) |
| FR-008 / AC-008 | Teste `GET /api/v1/tasks` com paginação `items`/`meta` | NOT_RUN | Previsto na Etapa 5 (`TASK-012`, `TASK-013`) |
| FR-009 / AC-009 | Teste CRUD individual e anti-IDOR (`404`) entre usuários A e B | NOT_RUN | Previsto na Etapa 5 (`TASK-010`..`TASK-013`) |
| FR-010 / AC-010 | Teste unitário/API de transição automática de `completed_at` | NOT_RUN | Previsto nas Etapas 4 e 5 (`TASK-004`..`TASK-013`) |
| FR-011 / AC-011 | Teste de filtros combinados (`status`, `priority`, `category`, `none`) | NOT_RUN | Previsto na Etapa 5 (`TASK-012`, `TASK-013`) |
| FR-012 / AC-012 | Teste de busca case-insensitive (`search`) | NOT_RUN | Previsto na Etapa 5 (`TASK-012`, `TASK-013`) |
| FR-013 / AC-013 | Teste de ordenação whitelist (`ordering`) e paginação (`page`, `per_page`) | NOT_RUN | Previsto na Etapa 5 (`TASK-012`, `TASK-013`) |
| FR-014 / AC-014 | Teste de renderização das views `/` e checagem integrada Alpine/Bootstrap | NOT_RUN | Previsto na Etapa 6 (`TASK-014`, `TASK-015`) |
| FR-015 / AC-015 | Comparação direta de respostas HTTP/JSON entre `:8100`, `:8101` e `:8102` | NOT_RUN | Previsto na Etapa 7 (`TASK-016`) |

## Quality gates

| Verificação | Resultado | Comando / Evidência |
|---|---|---|
| Validação estrutural SDD | PASS | `python3 scripts/validate.py` (`VALIDAÇÃO: OK`) |
| Testes unitários e API (DRF) | PASS (parcial Etapa 3) | `pytest` (`1 passed` para `FR-001` no container `drf-todo`) |
| Testes unitários e Feature (Laravel) | PASS (parcial Etapa 3) | `php artisan test` (`3 passed, 4 assertions` incluindo `HealthApiTest`) |
| Testes unitários e Feature (Slim 4) | PASS (parcial Etapa 3B) | `vendor/bin/phpunit --display-warnings` (`1 test, 3 assertions`, 0 warnings) |
| Análise estática / Lint | PASS (DRF Etapa 3) | `ruff check .` (`All checks passed!` no container `drf-todo`) |
| Segurança (anti-IDOR, validação, XSS) | NOT_RUN | Testes automatizados e revisão na Etapa 5–7 |

## Divergências e pendências

- Etapas 3 e 3B concluídas com `FR-001 / AC-001` aprovado nos 3 backends (`drf-todo`, `laravel-todo`, `slim-todo`); demais requisitos previstos para as Etapas 4 a 7.

## Conclusão

PASS_WITH_LIMITATIONS — Etapas 3 e 3B concluídas (`FR-001` verificado com TDD nas três stacks); requisitos `FR-002`..`FR-015` aguardam implementação nas próximas etapas.
