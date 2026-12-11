# Guia Pedagógico: Tradução do Django REST Framework para o Laravel

Bem-vindo à trilha de aprendizado do projeto **`drf-to-laravel-todo`**. Este guia acompanha o desenvolvimento em **7 etapas** e traduz cada bloco arquitetural do Python/DRF para o PHP/Laravel.

## Metodologia

Para cada etapa:

1. **Conceito no DRF:** como o desenvolvedor Python já resolve o problema.
2. **Equivalente idiomático no Laravel:** qual ferramenta do Laravel desempenha aquele papel (sem forçar padrões Python em PHP).
3. **Contrato e TDD primeiro:** escrevemos testes equivalentes nos dois mundos antes de codificar.
4. **Código real lado a lado:** comparamos arquivos criados em `apps/drf-todo` e `apps/laravel-todo`.

## Mapa das 7 etapas

| Etapa | Foco técnico e pedagógico | Estado |
|---|---|---|
| **Etapa 1** | Fundação SDD, governança e Glossário DRF → Laravel | **Concluída** |
| **Etapa 2** | Especificação (`FEAT-001`), contrato JSON único e ADRs | **Concluída** |
| **Etapa 3** | Docker (`/infra`) e anatomia dos projetos (`manage.py` vs `artisan`, `uv` vs `composer`) | **Concluída** |
| **Etapa 4** | Persistência com TDD: `Django ORM + makemigrations` vs `Eloquent + migrations imperativas` | Pendente (próxima etapa) |
| **Etapa 5** | API REST + Auth com TDD: `Serializer/ViewSet/TokenAuth` vs `FormRequest/Resource/Controller/Sanctum` | Pendente |
| **Etapa 6** | Frontend integrado: `Django Templates` vs `Blade`, ambos com `Alpine.js + Bootstrap 5` | Pendente |
| **Etapa 7** | Verificação SDD (`verification.md`), revisão comparativa final e entrega | Pendente |

## O que aprendemos na Etapa 1 (Arquitetura SDD e Mapeamento Mental)

Antes de escrever a primeira linha de Django ou Laravel, estabelecemos dois pontos fundamentais:

1. **Django divide por domínio (apps); Laravel divide por camada técnica:**
   No Django você tende a agrupar `models.py`, `serializers.py` e `views.py` dentro de um app (`tasks/`). No Laravel, você encontrará `app/Models/Task.php`, `app/Http/Requests/StoreTaskRequest.php`, `app/Http/Resources/TaskResource.php` e `app/Http/Controllers/Api/TaskController.php` organizados por responsabilidade técnica.
2. **O `Serializer` do DRF se divide em dois no Laravel:**
   No DRF, um `ModelSerializer` valida a entrada **e** formata a saída JSON. No Laravel, validar a entrada é responsabilidade do `FormRequest`, enquanto formatar o JSON de saída é responsabilidade do `JsonResource`.

## O que aprendemos na Etapa 2 (Por que DRF e Laravel divergem por padrão e como convergir)

Ao definir o contrato único em `specs/features/001-todo-app/api-contract.md` (`ADR-002`), mapeamos **5 diferenças padrão** importantes entre os dois frameworks:

1. **Trailing slash nas rotas:**
   - *Padrão DRF:* gera URLs com barra final (`/api/v1/tasks/`).
   - *Padrão Laravel:* não usa barra final (`/api/v1/tasks`).
   - *Convergência:* configurar `DefaultRouter(trailing_slash=False)` no DRF.
2. **Prefixo do token no cabeçalho `Authorization`:**
   - *Padrão DRF (`TokenAuthentication`):* espera `Authorization: Token <key>`.
   - *Padrão Laravel (`Sanctum`):* espera `Authorization: Bearer <token>`.
   - *Convergência:* criar uma subclasse `BearerTokenAuthentication` no DRF definindo `keyword = "Bearer"`.
3. **Código HTTP e formato dos erros de validação:**
   - *Padrão DRF:* retorna HTTP `400` com `{"campo": ["erro"]}`.
   - *Padrão Laravel:* retorna HTTP `422` com `{"message": "...", "errors": {"campo": ["erro"]}}`.
   - *Convergência:* adicionar um `custom_exception_handler` no DRF para traduzir `ValidationError` para o formato `422` unificado.
4. **Envelope JSON (`data`) e estrutura de paginação:**
   - *Padrão DRF:* objeto único sem wrapper; paginação retorna `{count, next, previous, results}`.
   - *Padrão Laravel (`JsonResource`):* envolve em `{"data": ...}` e pagina com `{data, links, meta}`.
   - *Convergência:* usar `JsonResource::withoutWrapping()` no Laravel e padronizar a listagem em ambos como `{"items": [...], "meta": {"current_page", "per_page", "total", "last_page"}}`.
5. **Isolamento por usuário (anti-IDOR com `404`):**
   - *DRF:* filtrar `get_queryset()` por `self.request.user` faz com que IDs de outros usuários retornem `404` naturalmente.
   - *Laravel:* uma `Policy` retorna `403` por padrão quando falha; para evitar vazar a existência de IDs alheios, usamos `Response::denyAsNotFound()` junto ao escopo por usuário.

## O que aprendemos na Etapa 3 (Anatomia dos projetos e bootstrap: DRF vs Laravel)

Ao inicializar `apps/drf-todo` e `apps/laravel-todo` lado a lado e implementar `GET /api/v1/health` em TDD, comparamos quatro pilares de anatomia:

1. **CLI administrativa (`manage.py` vs `artisan`):**
   - `python manage.py makemigrations / migrate / runserver` ↔ `php artisan migrate / install:api / serve / test`.
   - No Laravel, `artisan` também inclui scaffolding rápido de API (`php artisan install:api`), que já instala o Sanctum, cria `routes/api.php` e registra o roteamento em `bootstrap/app.php`.
2. **Dependências (`uv` vs `Composer`):**
   - `pyproject.toml` + `uv.lock` (`uv sync`) ↔ `composer.json` + `composer.lock` (`composer install`).
   - Ambos trabalham com resolução determinística por lockfile; no projeto, `uv` roda no host e no container Python, enquanto `Composer` roda isolado no container PHP 8.3.
3. **Configuração (`settings.py` vs `config/*.php` + `bootstrap/app.php`):**
   - No Django, quase toda a configuração fica centralizada em `config/settings.py` e no `config/urls.py`.
   - No Laravel 13, a configuração é modularizada em `config/*.php` + `.env`, e roteamento/exceções/middlewares ficam em `bootstrap/app.php` (onde `shouldRenderJsonWhen` já garante JSON em `api/*`) e `app/Providers/AppServiceProvider.php` (onde aplicamos `JsonResource::withoutWrapping()`).
4. **Usuário autenticado (`CustomUser` vs `User` + `HasApiTokens`):**
   - No Django, definimos `AUTH_USER_MODEL = "accounts.CustomUser"` **antes** da primeira migration para autenticar por `email` (equivalente nativo da tabela `users` do Laravel).
   - No Laravel 13, `App\Models\User` já traz login por `email`, usa atributos PHP modernos (`#[Fillable]`, `#[Hidden]`) e ganha tokens de API adicionando o trait `HasApiTokens` do Sanctum.

Consulte o mapa completo de equivalências em [.ai/context/glossary.md](../../.ai/context/glossary.md).
