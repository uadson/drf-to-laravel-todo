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
| **Etapa 3** | Docker (`/infra`) e bootstrap DRF + Laravel (`manage.py` vs `artisan`, `uv` vs `composer`) | **Concluída** |
| **Etapa 3B** | Incorporação e bootstrap do **Slim 4** (`PSR-7/11/15`, `PHP-DI`, `PDO`, `Phinx`, `Twig`) | **Concluída** |
| **Etapa 4** | Persistência com TDD: `Django ORM` vs `Eloquent` vs `PDO + Repository + Phinx` | **Concluída** |
| **Etapa 5** | API REST + Auth com TDD: `DRF` vs `Laravel` vs `Slim 4` | Pendente (próxima etapa) |
| **Etapa 6** | Frontend integrado: `Django Templates` vs `Blade` vs `Twig` (`Alpine.js + Bootstrap 5`) | Pendente |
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

## O que aprendemos na Etapa 3B (Micro-framework PHP Slim 4 + PSR-7/11/15 vs Full-stack Laravel e DRF)

Ao adicionar `apps/slim-todo` na porta `8102`, passamos a enxergar os **dois lados do ecossistema PHP** em comparação direta com Python:

1. **Django/DRF ↔ Laravel (Full-stack) vs FastAPI/Flask ↔ Slim 4 (Micro-framework):**
   - Enquanto o Laravel entrega ORM, migrations, validação e Auth prontos por convenção, o Slim 4 entrega apenas o roteador e o pipeline HTTP **PSR-7 / PSR-15**. Todo o resto (container de DI, banco, migrations, templates) é composto explicitamente.
2. **Injeção de Dependências explícita (PSR-11 com PHP-DI):**
   - No Laravel, o Service Container resolve dependências quase sem configuração visível; no Slim 4, `config/container.php` declara explicitamente como criar `PDO` (`ConnectionFactory`) e `Twig`.
3. **Armadilha pedagógica descoberta na prática — `Closure::bind` no Slim 4:**
   - Ao registrar o manipulador de erros em `config/middleware.php`, uma `static function` falhou no `CallableResolver` do Slim porque o container tenta fazer `Closure::bind` no callable (o que é proibido em closures `static`). Usar uma closure não estática resolveu imediatamente.
4. **Testes em memória sem servidor HTTP (`$app->handle($request)`):**
   - Como o Slim implementa PSR-7 (`ServerRequestInterface` → `ResponseInterface`), o `PHPUnit` consegue testar o pipeline inteiro criando uma requisição `ServerRequestFactory` e chamando `$this->app->handle($request)` — análogo ao `TestClient(app)` do FastAPI/Starlette em Python.

## O que aprendemos na Etapa 4 (Persistência comparada: Django ORM vs Eloquent vs PDO + Repository + Phinx)

Ao modelar `Category` e `Task` nos três bancos PostgreSQL isolados com TDD, comparamos quatro aspectos centrais da camada de dados:

1. **Migrations declarativas vs imperativas:**
   - *Django:* você altera `todos/models.py` e `manage.py makemigrations` infere o arquivo `0001_initial.py` comparando o estado atual do modelo.
   - *Laravel & Slim 4 (Phinx):* o schema nasce explicitamente nas migrations (`Schema::create` no Laravel; `$this->table(...)->create()` no Phinx), enquanto `Model` (Eloquent) ou `Pdo*Repository` (Slim) espelham e manipulam essas tabelas.
2. **Índice único funcional case-insensitive no PostgreSQL:**
   - Para impedir que o mesmo usuário cadastre `"Trabalho"` e `"trabalho"`, usamos índice funcional sobre `(user_id, LOWER(name))`:
     - *DRF:* `models.UniqueConstraint(Lower("name"), "user", name="uq_categories_user_lower_name")` dentro de `Meta.constraints`.
     - *Laravel & Phinx:* DDL explícito via `DB::statement('CREATE UNIQUE INDEX ...')` / `$this->execute('CREATE UNIQUE INDEX ...')`.
3. **Ciclo de vida de `completed_at` (`FR-010`):**
   - *DRF:* sobrescrevendo `Task.save()` (`timezone.now()`).
   - *Laravel:* registrando `static::saving(...)` em `Task::booted()` (`now()->utc()`).
   - *Slim 4:* lógica explícita em `PdoTaskRepository::create()` e `updateForUser()`.
   Em todas as três abordagens, a regra de negócio fica protegida na camada de persistência, independentemente de qual controller/view altere o status.
4. **Ordenação semântica de prioridade e prevenção de N+1:**
   - Ordenar alfabeticamente `"high"`, `"low"`, `"medium"` produz ordem errada; por isso mapeamos `low=1, medium=2, high=3`:
     - *DRF:* `Case(When(...))` + `select_related("category")` e `annotate(tasks_count=Count("tasks"))`.
     - *Laravel:* `orderByRaw("CASE priority ... END")` + `with("category")` e `withCount("tasks")`.
     - *Slim 4 (PDO):* `CASE t.priority ... END` e `LEFT JOIN` + `COUNT(t.id)` diretamente no SQL parametrizado.

Consulte o mapa completo de equivalências em [.ai/context/glossary.md](../../.ai/context/glossary.md).
