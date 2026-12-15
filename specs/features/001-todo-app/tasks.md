# Tarefas de implementação: Aplicação TODO com Paridade REST (`FEAT-001`)

- **Especificação:** `FEAT-001` (`specs/features/001-todo-app/spec.md`)
- **Plano:** `specs/features/001-todo-app/plan.md`

---

## Etapa 3 & 3B — Infraestrutura Docker (`/infra`) e Bootstrap das Três Aplicações

- [x] **TASK-001** — Criar infraestrutura Docker (`/infra/docker/docker-compose.yml`, `env-example`, Dockerfiles e scripts init para criar os bancos isolados no PostgreSQL) e `/infra/maintenance/` (`docker-cleanup.*`) (requisitos: NFR-006; depende de: nenhuma)
  - Resultado esperado: Serviços `postgres`, `drf-todo` (`:8100`) e `laravel-todo` (`:8101`) sobem com `docker compose up`.
  - Verificação: `docker compose -f infra/docker/docker-compose.yml config` e saúde do container Postgres (`OK` na Etapa 3).

- [x] **TASK-002** — Inicializar projeto Django + DRF com `uv` em `apps/drf-todo` (`pytest`, `pytest-django`, `psycopg`, `djangorestframework`, `CustomUser`) e endpoint `GET /api/v1/health` com TDD (requisitos: FR-001, NFR-006; depende de: TASK-001)
  - Resultado esperado: Estrutura Django inicializada com `uv`, banco conectado ao `drf_todo`, `pytest` rodando.
  - Verificação: `uv run pytest` e `ruff check .` passando para `/api/v1/health` (`OK` na Etapa 3).

- [x] **TASK-003** — Inicializar projeto Laravel + Sanctum em `apps/laravel-todo` via container Docker e endpoint `GET /api/v1/health` com TDD (requisitos: FR-001, NFR-006; depende de: TASK-001)
  - Resultado esperado: Estrutura Laravel inicializada via Composer no container, banco conectado ao `laravel_todo`, `PHPUnit` rodando.
  - Verificação: `docker compose -f infra/docker/docker-compose.yml exec laravel-todo php artisan test` passando para `/api/v1/health` (`OK` na Etapa 3).

- [x] **TASK-003B** — Incorporar Slim 4 (`apps/slim-todo`, porta `8102`, bancos `slim_todo` / `slim_todo_test`) ao SDD (`CHG-001`, `ADR-005`), Docker Compose (`Dockerfile.slim`) e bootstrap com PHP-DI + PDO + Phinx + Twig + endpoint `GET /api/v1/health` em TDD (requisitos: FR-001, NFR-006; depende de: TASK-001)
  - Resultado esperado: Container `slim-todo` ativo na porta `8102`, Phinx conectado ao `slim_todo` / `slim_todo_test` e `PHPUnit` (PSR-7) verde para `/api/v1/health`.
  - Verificação: `docker compose exec -T slim-todo vendor/bin/phpunit` (`OK (1 test, 3 assertions)`) e `curl http://127.0.0.1:8102/api/v1/health` (`HTTP 200`, `OK` na Etapa 3B).

---

## Etapa 4 — Camada de Dados: Models/Repositories, Migrations e Persistência (TDD)

- [ ] **TASK-004** — Escrever testes TDD de modelos e regras de persistência (`Category` única por usuário, `ON DELETE SET NULL`, transição automática de `completed_at`) em `pytest` (`apps/drf-todo`) (requisitos: FR-010, BR-003, BR-006, NFR-005; depende de: TASK-002)
  - Resultado esperado: Testes unitários/modelo falhando antes da implementação (fase Red).
  - Verificação: `uv run pytest tests/test_models.py` (falha esperada antes da implementação).

- [ ] **TASK-005** — Implementar modelos `Category` e `Task`, `QuerySet`s e migrations em `apps/drf-todo` (requisitos: FR-006, FR-007, FR-010, BR-003..BR-007; depende de: TASK-004)
  - Resultado esperado: Migrations aplicadas em `drf_todo` e testes de modelo passando (fase Green).
  - Verificação: `uv run python manage.py migrate` e `uv run pytest tests/test_models.py`.

- [ ] **TASK-006** — Escrever testes TDD equivalentes de modelos Eloquent (`Category`, `Task`, `completed_at`, `ON DELETE SET NULL`) em `PHPUnit` (`apps/laravel-todo`) (requisitos: FR-010, BR-003, BR-006, NFR-005; depende de: TASK-003)
  - Resultado esperado: Testes PHPUnit falhando antes da implementação (fase Red).
  - Verificação: `docker compose exec laravel-todo php artisan test --filter=TaskModelTest`.

- [ ] **TASK-007** — Implementar migrations imperativas e Models Eloquent (`Category`, `Task`, relacionamentos, `$fillable`, `$casts`, scopes) em `apps/laravel-todo` (requisitos: FR-006, FR-007, FR-010, BR-003..BR-007; depende de: TASK-006)
  - Resultado esperado: Migrations aplicadas em `laravel_todo` e testes de modelo passando (fase Green).
  - Verificação: `docker compose exec laravel-todo php artisan migrate` e `php artisan test --filter=TaskModelTest`.

- [ ] **TASK-007B** — Escrever testes TDD e implementar migrations Phinx (`users`, `api_tokens`, `categories`, `tasks`) + repositórios PDO (`PdoUserRepository`, `PdoTokenRepository`, `PdoCategoryRepository`, `PdoTaskRepository`) em `apps/slim-todo` (requisitos: FR-006, FR-007, FR-010, BR-003..BR-007, NFR-005; depende de: TASK-003B)
  - Resultado esperado: Migrations Phinx aplicadas em `slim_todo` / `slim_todo_test` e testes de repositório passando (Red → Green).
  - Verificação: `docker compose exec slim-todo vendor/bin/phinx migrate` e `vendor/bin/phpunit --testsuite=Unit`.

---

## Etapa 5 — API REST: Autenticação, Categorias, Tarefas e Paridade (TDD)

- [ ] **TASK-008** — Escrever testes TDD de API de Autenticação (`/api/v1/auth/register`, `login`, `me`, `logout`) no DRF, no Laravel e no Slim 4 (requisitos: FR-002..FR-005, BR-001, BR-002, AC-002..AC-005, NFR-001, NFR-002; depende de: TASK-005, TASK-007, TASK-007B)
  - Resultado esperado: Suítes `test_auth_api.py` (DRF) e `AuthApiTest.php` (Laravel e Slim) falhando antes da implementação.
  - Verificação: execução das suítes de autenticação nas três stacks (fase Red).

- [ ] **TASK-009** — Implementar autenticação `Bearer` e erro `422` unificado no DRF (`BearerTokenAuthentication`, `custom_exception_handler`), no Laravel (`AuthController`, Sanctum) e no Slim 4 (`BearerAuthMiddleware`, `AuthActions`, `ValidationException`) (requisitos: FR-002..FR-005, FR-015, AC-002..AC-005; depende de: TASK-008)
  - Resultado esperado: Fluxo completo de registro, login, `/me` e logout funcionando nos 3 backends com paridade de JSON e status HTTP.
  - Verificação: testes de autenticação passando em `pytest`, Laravel `PHPUnit` e Slim `PHPUnit`.

- [ ] **TASK-010** — Escrever testes TDD de API de Categorias (`/api/v1/categories`, CRUD, unicidade por usuário, `tasks_count`, anti-IDOR `404`) no DRF, no Laravel e no Slim 4 (requisitos: FR-006, BR-003, BR-004, NFR-001, NFR-003, AC-006, AC-009; depende de: TASK-009)
  - Resultado esperado: Suítes de categorias falhando antes da implementação.
  - Verificação: execução das suítes de categorias nas três stacks (fase Red).

- [ ] **TASK-011** — Implementar CRUD de Categorias no DRF (`CategorySerializer`, `CategoryViewSet`), no Laravel (`FormRequests`, `CategoryResource`, `CategoryPolicy`, `CategoryController`) e no Slim 4 (`CategoryActions`, `PdoCategoryRepository`) (requisitos: FR-006, FR-015, AC-006, AC-009; depende de: TASK-010)
  - Resultado esperado: Endpoints de categorias respondendo em paridade com `api-contract.md`.
  - Verificação: testes de categorias passando nas três stacks.

- [ ] **TASK-012** — Escrever testes TDD de API de Tarefas (CRUD, `category_id` ownership `422`, `completed_at`, filtros `status`/`priority`/`category`/`none`, `search`, `ordering`, paginação `items`/`meta`, anti-IDOR `404`) no DRF, no Laravel e no Slim 4 (requisitos: FR-007..FR-013, BR-005..BR-007, AC-007..AC-013; depende de: TASK-011)
  - Resultado esperado: Suítes de tarefas falhando antes da implementação.
  - Verificação: execução das suítes de tarefas nas três stacks (fase Red).

- [ ] **TASK-013** — Implementar CRUD, filtros, busca, ordenação semântica de prioridade e paginação `{items, meta}` de Tarefas no DRF, no Laravel e no Slim 4 (requisitos: FR-007..FR-013, FR-015, NFR-003, NFR-004; depende de: TASK-012)
  - Resultado esperado: Todos os testes da API de tarefas passando nas três stacks e contrato JSON validado.
  - Verificação: `pytest`, Laravel `PHPUnit` e Slim `PHPUnit` 100% verdes + teste comparativo de paridade HTTP (`AC-015`).

---

## Etapa 6 — Frontend com Alpine.js + Bootstrap 5 e Integração

- [ ] **TASK-014** — Escrever testes de renderização das views HTML (`GET /`) no Django, no Laravel e no Slim 4 (requisitos: FR-014, AC-014; depende de: TASK-013)
  - Resultado esperado: Testes verificando status `200` e presença dos containers Alpine/Bootstrap na página inicial.
  - Verificação: `test_frontend_views.py` e `WebViewTest.php` (Laravel e Slim).

- [ ] **TASK-015** — Implementar shell HTML (`Django Templates`, `Blade` e `Twig`) e módulo reativo `Alpine.js + Bootstrap 5` consumindo `/api/v1/*` (login/registro, CRUD de categorias, CRUD de tarefas, filtros/busca/paginação) (requisitos: FR-014, AC-014; depende de: TASK-014)
  - Resultado esperado: Interface funcional e idêntica nas portas `8100`, `8101` e `8102`, protegida contra XSS (`x-text`).
  - Verificação: testes de view passando + verificação dos fluxos contra as três APIs em execução.

---

## Etapa 7 — Verificação SDD, Guia Comparativo Final e Entrega

- [ ] **TASK-016** — Executar suítes completas (`pytest`, Laravel `PHPUnit`, Slim `PHPUnit`), linters/análise estática e validar paridade ponta a ponta entre `:8100`, `:8101` e `:8102` (requisitos: FR-015, NFR-005, AC-015; depende de: TASK-015)
  - Resultado esperado: Zero falhas nos testes e quality gates aprovados.
  - Verificação: logs de execução anexados em `verification.md`.

- [ ] **TASK-017** — Preencher `specs/features/001-todo-app/verification.md` com evidências reais ligando cada `FR`/`AC` aos respectivos testes (requisitos: NFR-005; depende de: TASK-016)
  - Resultado esperado: Matriz de rastreabilidade 100% preenchida (`PASS`).
  - Verificação: revisão de `verification.md` e `python3 scripts/validate.py`.

- [ ] **TASK-018** — Consolidar guia pedagógico comparativo final em `docs/pedagogia/` referenciando os arquivos reais implementados (DRF ↔ Laravel ↔ Slim 4), atualizar `AGENTS.md` e finalizar release Git (`main` + tag) (requisitos: todos; depende de: TASK-017)
  - Resultado esperado: Documentação didática completa pronta para estudo e repositório sincronizado no GitHub.
  - Verificação: `python3 scripts/validate.py` e `git status` limpo.

## Pendências e bloqueios

- Execução das tarefas `TASK-004` a `TASK-018` condicionada à aprovação sequencial das Etapas 4 a 7 pelo usuário.
