# ADR-002: Contrato Único de API REST entre DRF e Laravel

- **Status:** ACCEPTED
- **Data:** 2026-12-11
- **Responsáveis:** Uadson Feitosa

## Contexto

Por padrão, DRF e Laravel divergem em cinco aspectos de API REST:
1. DRF usa barra final nas URLs (`/tasks/`); Laravel não usa (`/tasks`).
2. DRF `TokenAuthentication` usa `Authorization: Token <key>`; Laravel Sanctum usa `Authorization: Bearer <token>`.
3. DRF retorna `400 Bad Request` com `{campo: [erros]}` na validação; Laravel retorna `422 Unprocessable Entity` com `{message, errors}`.
4. `JsonResource` do Laravel envolve objetos únicos e coleções em `{"data": ...}` e usa `{data, links, meta}` na paginação; DRF retorna objeto direto e `{count, next, previous, results}`.
5. Sem filtro explícito, políticas podem retornar `403` ou `404` ao acessar recurso de outro usuário.

Sem um contrato único, o mesmo frontend Alpine.js e testes de paridade exigiriam adaptadores diferentes para cada backend.

## Decisão

Padronizar o contrato em `specs/features/001-todo-app/api-contract.md`:
1. **Rotas sem trailing slash** (`/api/v1/tasks`, `/api/v1/tasks/{id}`): `DefaultRouter(trailing_slash=False)` no DRF; nativo no Laravel.
2. **Cabeçalho `Authorization: Bearer <token>`**: subclasse `BearerTokenAuthentication` (`keyword = "Bearer"`) no DRF; Sanctum nativo no Laravel.
3. **Login por `email` + `password`**: `CustomUser` (`USERNAME_FIELD = "email"`) no Django; `users` nativo no Laravel.
4. **Objeto único sem wrapper `data`** e **listagem paginada `{"items": [...], "meta": {"current_page", "per_page", "total", "last_page"}}`**: `StandardPagination` no DRF e `JsonResource::withoutWrapping()` + paginator padronizado no Laravel.
5. **Erros de validação em HTTP `422`** com `{"message": "...", "errors": {...}}`: `custom_exception_handler` no DRF; nativo no Laravel.
6. **Anti-IDOR com `404 Not Found`**: `get_queryset()` filtrado por `request.user` no DRF; `Policy` com `Response::denyAsNotFound()` + escopo no Laravel.

## Alternativas consideradas

- Manter os padrões divergentes de cada framework e adaptar o frontend Alpine.js com `if (backend === 'drf')`. Rejeitada por poluir o frontend e esconder o aprendizado sobre como configurar DRF e Laravel para cumprir contratos externos.

## Consequências

- **Positivas:** o código Alpine.js + Bootstrap 5 e os cenários de teste são 100% simétricos; o aluno vê claramente os pontos exatos de customização em cada framework.
- **Negativas:** exige pequena camada de adaptação no DRF (handler `422`, paginação, `Bearer`) e no Laravel (`withoutWrapping()`, formato `items/meta`, `denyAsNotFound()`).

## Referências

- `specs/features/001-todo-app/api-contract.md`
- `docs/pedagogia/README.md`
