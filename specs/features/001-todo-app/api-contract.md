# Contrato Único da API REST — `FEAT-001` (`api-contract.md`)

Este documento define o **contrato HTTP/JSON obrigatório** para `apps/drf-todo` (porta `8100`), `apps/laravel-todo` (porta `8101`) e `apps/slim-todo` (porta `8102`). As três aplicações devem produzir respostas estruturalmente idênticas.

---

## 1. Convenções globais

- **Prefixo base:** `/api/v1`
- **Trailing slash:** **sem** barra final (ex.: `/api/v1/tasks`, `/api/v1/tasks/1`).
  - *DRF:* configurar `DefaultRouter(trailing_slash=False)` e rotas explícitas sem `/`.
  - *Laravel:* padrão nativo de `routes/api.php`.
- **Headers padrão de requisição:**
  - `Accept: application/json`
  - `Content-Type: application/json` (em requisições com corpo)
  - `Authorization: Bearer <token>` (em todas as rotas protegidas)
- **Formatos temporais:**
  - `created_at`, `updated_at`, `completed_at`: ISO-8601 UTC com sufixo `Z` (ex.: `"2026-12-11T14:30:00Z"`).
  - `due_date`: data sem hora `"YYYY-MM-DD"` ou `null`.
- **Objeto único:** retornado diretamente na raiz do JSON (sem envelope `{"data": ...}`).
  - *Laravel:* `JsonResource::withoutWrapping()`.
- **Listagem paginada:**
  ```json
  {
    "items": [],
    "meta": {
      "current_page": 1,
      "per_page": 10,
      "total": 0,
      "last_page": 1
    }
  }
  ```
  Parâmetros de paginação: `page` (inteiro `>= 1`, padrão `1`) e `per_page` (inteiro `1..50`, padrão `10`).

---

## 2. Formato padrão de erros

### `401 Unauthorized` (não autenticado ou credenciais inválidas)
```json
{
  "message": "Não autenticado."
}
```
*(No login com e-mail/senha inválidos, retornar `"message": "Credenciais inválidas."` com status `401`.)*

### `404 Not Found` (recurso inexistente ou de outro usuário)
```json
{
  "message": "Recurso não encontrado."
}
```

### `422 Unprocessable Entity` (erro de validação)
```json
{
  "message": "Os dados fornecidos são inválidos.",
  "errors": {
    "title": [
      "Este campo é obrigatório."
    ]
  }
}
```
> **Nota pedagógica:** por padrão, o DRF retorna HTTP `400` sem `message` global, enquanto o Laravel retorna HTTP `422` com `{message, errors}`. Um `custom_exception_handler` no DRF converte erros de validação (`ValidationError`) para este formato `422`.

---

## 3. Mapa de endpoints

| Método | Rota | Auth | Status sucesso | Descrição |
|---|---|---|---|---|
| `GET` | `/api/v1/health` | Pública | `200` | Verifica saúde da API e framework |
| `POST` | `/api/v1/auth/register` | Pública | `201` | Registra usuário e emite token |
| `POST` | `/api/v1/auth/login` | Pública | `200` | Autentica por e-mail/senha e emite token |
| `GET` | `/api/v1/auth/me` | Bearer | `200` | Retorna perfil do usuário autenticado |
| `POST` | `/api/v1/auth/logout` | Bearer | `204` | Revoga o token atual |
| `GET` | `/api/v1/categories` | Bearer | `200` | Lista categorias paginadas do usuário |
| `POST` | `/api/v1/categories` | Bearer | `201` | Cria categoria |
| `GET` | `/api/v1/categories/{id}` | Bearer | `200` | Detalha categoria própria |
| `PUT` / `PATCH` | `/api/v1/categories/{id}` | Bearer | `200` | Atualiza categoria própria |
| `DELETE` | `/api/v1/categories/{id}` | Bearer | `204` | Exclui categoria (`SET NULL` nas tarefas) |
| `GET` | `/api/v1/tasks` | Bearer | `200` | Lista tarefas com filtros, busca, ordenação e paginação |
| `POST` | `/api/v1/tasks` | Bearer | `201` | Cria tarefa |
| `GET` | `/api/v1/tasks/{id}` | Bearer | `200` | Detalha tarefa própria |
| `PUT` / `PATCH` | `/api/v1/tasks/{id}` | Bearer | `200` | Atualiza tarefa própria |
| `DELETE` | `/api/v1/tasks/{id}` | Bearer | `204` | Exclui tarefa própria |

---

## 4. Detalhamento dos contratos

### 4.1 Saúde (`GET /api/v1/health`)
**Resposta `200 OK`:**
```json
{
  "status": "ok",
  "framework": "drf"
}
```
*(Na aplicação Laravel: `"framework": "laravel"`; na aplicação Slim 4: `"framework": "slim"`.)*

---

### 4.2 Autenticação

#### `POST /api/v1/auth/register`
**Request (`application/json`):**
```json
{
  "name": "Maria Silva",
  "email": "maria@exemplo.com",
  "password": "Password123!",
  "password_confirmation": "Password123!"
}
```
- Validações: `name` (obrigatório, máx 120), `email` (obrigatório, formato e-mail, único), `password` (obrigatório, mín 8), `password_confirmation` (obrigatório, igual a `password`).

**Resposta `201 Created`:**
```json
{
  "user": {
    "id": 1,
    "name": "Maria Silva",
    "email": "maria@exemplo.com"
  },
  "token": "1|aBcDeFgHiJkLmNoPqRsTuVwXyZ"
}
```

#### `POST /api/v1/auth/login`
**Request:**
```json
{
  "email": "maria@exemplo.com",
  "password": "Password123!"
}
```
**Resposta `200 OK`:** mesmo formato de `register` (`{"user": {...}, "token": "..."}`).  
**Resposta `401 Unauthorized`:** `{"message": "Credenciais inválidas."}`.

#### `GET /api/v1/auth/me`
**Resposta `200 OK`:**
```json
{
  "id": 1,
  "name": "Maria Silva",
  "email": "maria@exemplo.com"
}
```

#### `POST /api/v1/auth/logout`
**Resposta:** `204 No Content` (corpo vazio).

---

### 4.3 Categorias (`/api/v1/categories`)

#### Schema de resposta de uma `Category`
```json
{
  "id": 3,
  "name": "Estudos PHP",
  "color": "#0d6efd",
  "tasks_count": 4,
  "created_at": "2026-12-11T14:00:00Z",
  "updated_at": "2026-12-11T14:00:00Z"
}
```

#### `GET /api/v1/categories`
- Query params: `page`, `per_page`.
- Ordenação padrão: `name` ascendente.
- **Resposta `200 OK`:**
```json
{
  "items": [
    {
      "id": 3,
      "name": "Estudos PHP",
      "color": "#0d6efd",
      "tasks_count": 4,
      "created_at": "2026-12-11T14:00:00Z",
      "updated_at": "2026-12-11T14:00:00Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 1,
    "last_page": 1
  }
}
```

#### `POST /api/v1/categories`
**Request:**
```json
{
  "name": "Estudos PHP",
  "color": "#0d6efd"
}
```
- `name`: obrigatório, string não vazia após `trim`, máx 80 caracteres, único para o mesmo usuário.
- `color`: opcional (padrão `#6c757d`), regex `^#[0-9A-Fa-f]{6}$`.
- **Resposta `201 Created`:** objeto `Category` (`tasks_count: 0`).

#### `GET /api/v1/categories/{id}`, `PUT/PATCH /api/v1/categories/{id}`, `DELETE /api/v1/categories/{id}`
- `GET` → `200 OK` (objeto `Category`) ou `404`.
- `PUT` / `PATCH` → `200 OK` (objeto `Category` atualizado) ou `422` / `404`.
- `DELETE` → `204 No Content` (ou `404`); tarefas vinculadas passam a `category_id = null`.

---

### 4.4 Tarefas (`/api/v1/tasks`)

#### Schema de resposta de uma `Task`
```json
{
  "id": 10,
  "title": "Estudar Eloquent ORM",
  "description": "Comparar QuerySet do Django com Eloquent e Scopes",
  "status": "in_progress",
  "priority": "high",
  "due_date": "2026-12-20",
  "completed_at": null,
  "category_id": 3,
  "category": {
    "id": 3,
    "name": "Estudos PHP",
    "color": "#0d6efd"
  },
  "created_at": "2026-12-11T14:10:00Z",
  "updated_at": "2026-12-11T14:15:00Z"
}
```
*(Quando `category_id` é `null`, `"category"` também é `null`.)*

#### `GET /api/v1/tasks`
Query params suportados:
- `status`: `pending` | `in_progress` | `done` (valor inválido → `422`)
- `priority`: `low` | `medium` | `high` (valor inválido → `422`)
- `category`: inteiro positivo (filtra por `category_id`) ou `"none"` (filtra onde `category_id IS NULL`) (valor inválido → `422`)
- `search`: texto livre; busca case-insensitive em `title` OR `description`
- `ordering`: `created_at`, `-created_at` (padrão), `due_date`, `-due_date`, `priority`, `-priority`, `title`, `-title` (valor inválido → `422`)
- `page`: inteiro `>= 1` (padrão `1`)
- `per_page`: inteiro `1..50` (padrão `10`)

**Resposta `200 OK`:** `{"items": [Task, ...], "meta": {...}}`.

#### `POST /api/v1/tasks`
**Request:**
```json
{
  "title": "Estudar Eloquent ORM",
  "description": "Comparar QuerySet do Django com Eloquent e Scopes",
  "status": "pending",
  "priority": "high",
  "due_date": "2026-12-20",
  "category_id": 3
}
```
- Obrigatório: `title` (máx 150 chars).
- Opcionais: `description` (padrão `""`), `status` (padrão `"pending"`), `priority` (padrão `"medium"`), `due_date` (`YYYY-MM-DD` ou `null`), `category_id` (inteiro de categoria pertencente ao próprio usuário ou `null`).
- **Resposta `201 Created`:** objeto `Task`. Se `status` já for `"done"` na criação, `completed_at` é preenchido automaticamente.

#### `GET /api/v1/tasks/{id}`, `PUT/PATCH /api/v1/tasks/{id}`, `DELETE /api/v1/tasks/{id}`
- `PUT` exige os campos obrigatórios (`title`); `PATCH` permite atualização parcial (ex.: apenas `{"status": "done"}`).
- Mudar `status` para `"done"` preenche `completed_at`; mudar de `"done"` para outro status limpa `completed_at` para `null`.
- `DELETE` → `204 No Content`.

---

## 5. Mapeamento pedagógico rápido do contrato (DRF vs Laravel vs Slim 4)

| Aspecto do contrato | Como implementar no DRF (`apps/drf-todo`) | Como implementar no Laravel (`apps/laravel-todo`) | Como implementar no Slim 4 (`apps/slim-todo`) |
|---|---|---|---|
| Rotas sem `/` final | `DefaultRouter(trailing_slash=False)` | Padrão nativo em `routes/api.php` | Padrão nativo em `config/routes.php` |
| `Authorization: Bearer` | Subclasse `BearerTokenAuthentication` (`keyword = "Bearer"`) | Laravel Sanctum (`auth:sanctum`) nativo | `BearerAuthMiddleware` (PSR-15) + tabela `api_tokens` (SHA-256) |
| Sem wrapper `data` | Padrão nativo do `ModelSerializer` | `JsonResource::withoutWrapping()` | `JsonResponder` escrevendo array direto no `Body` PSR-7 |
| Paginação `{items, meta}` | Subclasse `StandardPagination(PageNumberPagination)` | Helper/classe de resposta sobre `LengthAwarePaginator` | `Paginator` explícito com `COUNT(*)` + `LIMIT`/`OFFSET` |
| Erro `422` `{message, errors}` | `custom_exception_handler` traduzindo `ValidationError` | Padrão nativo do `FormRequest` / `ValidationException` | `ValidationException` tratada no `ErrorMiddleware` / handler JSON |
| Anti-IDOR (`404`) | `get_queryset()` filtrado por `self.request.user` | `Policy` com `Response::denyAsNotFound()` + escopo por usuário | `WHERE id = :id AND user_id = :user_id` no Repository + resposta `404` |
