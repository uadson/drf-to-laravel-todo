# Plano de implementação: Aplicação TODO Bilíngue (`FEAT-001`)

- **Especificação:** `FEAT-001` (`specs/features/001-todo-app/spec.md`)
- **Status:** APPROVED

## 1. Abordagem

Construir a aplicação TODO de forma paralela e incremental em `apps/drf-todo` (Python/Django/DRF), `apps/laravel-todo` (PHP/Laravel) e `apps/slim-todo` (PHP/Slim 4), partindo sempre da infraestrutura reproduzível (Etapas 3 e 3B), seguida pela camada de persistência com TDD (Etapa 4), camada de API REST e autenticação com TDD (Etapa 5), frontend Alpine.js + Bootstrap 5 (Etapa 6) e verificação consolidada (Etapa 7).

Cada componente é traduzido respeitando o idioma nativo de cada framework, mantendo paridade absoluta com `specs/features/001-todo-app/api-contract.md`.

## 2. Componentes afetados

| Camada | Python / DRF (`apps/drf-todo`) | PHP / Laravel (`apps/laravel-todo`) | PHP / Slim 4 (`apps/slim-todo`) | Infra / Docs |
|---|---|---|---|---|
| **Infraestrutura** | `pyproject.toml`, `uv.lock`, `manage.py`, `config/` | `composer.json`, `composer.lock`, `artisan`, `bootstrap/`, `config/` | `composer.json`, `composer.lock`, `phinx.php`, `config/`, `public/` | `/infra/docker/` e `/infra/maintenance/` |
| **Autenticação & Usuário** | `accounts/models.py` (`CustomUser`), `accounts/authentication.py` (`BearerTokenAuthentication`), `accounts/views.py` | `app/Models/User.php` (`HasApiTokens`), `app/Http/Controllers/Api/AuthController.php`, `app/Http/Requests/Auth/*` | `src/Infrastructure/Persistence/PdoUserRepository.php`, `PdoTokenRepository.php`, `src/Http/Middleware/BearerAuthMiddleware.php`, `src/Http/Actions/Auth/*` | `ADR-002`, `ADR-005` |
| **Domínio & Persistência** | `todos/models.py` (`Category`, `Task` + `QuerySet`), `todos/migrations/` | `app/Models/Category.php`, `app/Models/Task.php`, `database/migrations/` | `src/Infrastructure/Persistence/PdoCategoryRepository.php`, `PdoTaskRepository.php`, `database/migrations/` (Phinx) | PostgreSQL (`drf_todo`, `laravel_todo`, `slim_todo`) |
| **Validação & Serialização** | `todos/serializers.py` (`CategorySerializer`, `TaskSerializer`) | `app/Http/Requests/*`, `app/Http/Resources/*` | `src/Http/Validation/*`, `src/Http/Support/JsonResponder.php` | `api-contract.md` |
| **Controladores & Rotas** | `todos/views.py` (`ModelViewSet`), `todos/urls.py` (`DefaultRouter`), `config/exceptions.py` | `app/Http/Controllers/Api/*`, `routes/api.php` | `src/Http/Actions/*` (`__invoke`), `config/routes.php`, `config/middleware.php` | `ADR-002`, `ADR-005` |
| **Autorização** | `get_queryset()` filtrado por `request.user` + validação de `category` | `app/Policies/CategoryPolicy.php`, `TaskPolicy.php` (`denyAsNotFound`) | Filtro `WHERE user_id = :user_id` nos repositórios SQL + resposta `404` | `threat-model.md` |
| **Frontend** | `templates/base.html`, `templates/todos/index.html`, `static/js/todo-app.js` | `resources/views/layouts/app.blade.php`, `resources/views/todos/index.blade.php`, `public/js/todo-app.js` | `templates/layout.twig`, `templates/todos/index.twig`, `public/js/todo-app.js` | `ADR-004`, `ADR-005` |
| **Testes (TDD)** | `tests/` (`pytest` + `pytest-django` + `APIClient`) | `tests/Unit/` e `tests/Feature/` (`PHPUnit` + `RefreshDatabase`) | `tests/Unit/` e `tests/Feature/` (`PHPUnit` + PSR-7 `$app->handle()`) | `verification.md` |

## 3. Dados e persistência

### Modelo relacional comum (PostgreSQL 16)

1. **`users`**
   - `id` (PK), `name` (`varchar(120)`), `email` (`varchar(255)`, `UNIQUE`), `password` (hash), `created_at`, `updated_at` (no Django `CustomUser`: `AbstractBaseUser` + `PermissionsMixin`, `USERNAME_FIELD = "email"`).
2. **Tokens**
   - DRF: `authtoken_token` (`key`, `user_id` FK, `created`).
   - Laravel: `personal_access_tokens` (Sanctum: `tokenable_id`, `token`, `abilities`, `last_used_at`, `expires_at`, timestamps).
   - Slim 4: `api_tokens` (`id`, `user_id` FK → `users.id` `ON DELETE CASCADE`, `token_hash` `varchar(64) UNIQUE`, `last_used_at`, `created_at`).
3. **`categories`**
   - `id` (PK), `user_id` (FK → `users.id`, `ON DELETE CASCADE`), `name` (`varchar(80)`), `color` (`varchar(7)`, default `'#6c757d'`), `created_at`, `updated_at`.
   - Restrição única composta: `(user_id, name)` (ou índice funcional `LOWER(name)` por usuário para impedir duplicidades diferenciadas só por caixa).
4. **`tasks`**
   - `id` (PK), `user_id` (FK → `users.id`, `ON DELETE CASCADE`), `category_id` (FK nullable → `categories.id`, `ON DELETE SET NULL`), `title` (`varchar(150)`), `description` (`text`, default `''`), `status` (`varchar(20)`, default `'pending'`), `priority` (`varchar(10)`, default `'medium'`), `due_date` (`date`, nullable), `completed_at` (`timestamptz`, nullable), `created_at`, `updated_at`.
   - Índices recomendados: `(user_id, status)`, `(user_id, priority)`, `(user_id, due_date)`, `(user_id, created_at)`.

## 4. APIs e contratos

Todos os 15 endpoints, códigos HTTP, query params, payloads e formatos de erro seguem rigorosamente `specs/features/001-todo-app/api-contract.md`.

Pontos críticos de harmonização:
- **Ordenação de `priority`:** como valores textuais (`low`, `medium`, `high`) não ordenam semanticamente em ordem alfabética (`high < low < medium`), ambas as apps devem traduzir `ordering=priority` / `-priority` usando `Case/When` no Django ORM e `ORDER BY CASE ... END` no Eloquent.
- **Paginação:** ambos retornam `{"items": [...], "meta": {"current_page", "per_page", "total", "last_page"}}`.
- **Exceções `422`:** `custom_exception_handler` no DRF espelha o formato nativo `{message, errors}` do Laravel.

## 5. Segurança e privacidade

- Isolamento estrito por usuário (`NFR-001`): qualquer consulta por ID sem posse do usuário retorna `404`.
- Prevenção de *mass assignment*: campos explícitos em Serializers (DRF) e `$fillable` + `$request->validated()` (Laravel).
- Prevenção de XSS no Alpine.js: usar exclusivamente `x-text` para renderizar `title`, `description`, `category.name` e `user.name`.
- Senhas e tokens nunca registrados em logs ou retornados após emissão inicial.

## 6. Observabilidade

- Endpoint `GET /api/v1/health` verificando conectividade básica e identificando o framework (`"drf"`, `"laravel"` ou `"slim"`).
- Logs de aplicação direcionados a `stdout`/`stderr` nos containers Docker para inspeção via `docker compose logs`.

## 7. Estratégia de testes

Ciclo TDD obrigatório em ambas as stacks (escrever teste que falha → implementar → validar passagem):

| Escopo de teste | `apps/drf-todo` (`pytest`) | `apps/laravel-todo` (`PHPUnit`) | `apps/slim-todo` (`PHPUnit` PSR-7) | Requisitos cobertos |
|---|---|---|---|---|
| Modelos/Repositórios, constraints e `completed_at` | `tests/test_models.py` | `tests/Unit/TaskModelTest.php` | `tests/Unit/TaskRepositoryTest.php` | `BR-003`..`BR-007`, `FR-010` |
| Auth (register, login, me, logout) | `tests/test_auth_api.py` | `tests/Feature/AuthApiTest.php` | `tests/Feature/AuthApiTest.php` | `FR-001`..`FR-005`, `AC-001`..`AC-005` |
| Categorias CRUD, unicidade e `SET NULL` | `tests/test_categories_api.py` | `tests/Feature/CategoryApiTest.php` | `tests/Feature/CategoryApiTest.php` | `FR-006`, `BR-003`..`BR-006`, `AC-006`, `AC-009` |
| Tarefas CRUD, filtros, busca, ordenação, paginação e anti-IDOR | `tests/test_tasks_api.py` | `tests/Feature/TaskApiTest.php` | `tests/Feature/TaskApiTest.php` | `FR-007`..`FR-013`, `FR-015`, `AC-007`..`AC-013`, `AC-015` |
| Renderização do template shell `/` | `tests/test_frontend_views.py` | `tests/Feature/WebViewTest.php` | `tests/Feature/WebViewTest.php` | `FR-014`, `AC-014` |

## 8. Riscos e trade-offs

| Risco / alternativa | Impacto | Mitigação / decisão |
|---|---|---|
| Divergência sutil nos formatos de erro (`400` DRF vs `422` Laravel) | Quebra o frontend único e testes de paridade | Padronizar `422` `{message, errors}` via handler customizado no DRF (`ADR-002`). |
| Diferença entre `Token` único (DRF `authtoken`) vs múltiplos tokens (Sanctum) | Comportamento diferente ao fazer login em dois navegadores | Na especificação atual, `logout` revoga o token atual (no DRF remove o token; no Sanctum usa `currentAccessToken()->delete()`), mantendo o comportamento observável compatível. |
| Ausência de `php` e `composer` no host | Impede rodar Laravel fora de container | Executar todas as tarefas Laravel via `docker compose exec` (`ADR-003`). |
| Ordenação alfabética incorreta de `priority` (`high`, `low`, `medium`) | Ordem semântica errada na listagem | Mapear explicitamente `low=1, medium=2, high=3` via `Case/When` no ORM/SQL. |

## 9. Decisões pendentes

- Nenhuma decisão arquitetural pendente; todas as escolhas estruturais foram consolidadas em `ADR-001` a `ADR-005`.
