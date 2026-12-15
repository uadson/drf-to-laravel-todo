# Padrões de código (`drf-to-laravel-todo`)

## 1. Regras gerais

- Utilize **Português do Brasil (PT-BR)** em docstrings, PHPDocs, comentários explicativos (focados no *porquê*, não no *o quê*) e documentação.
- Mantenha funções, métodos e classes pequenos, coesos e sem duplicação de regra de negócio.
- Não introduza dependências externas sem justificativa registrada e aprovação na especificação/plano.
- Respeite o escopo estrito da etapa atual.

## 2. Python / Django / Django REST Framework (`apps/drf-todo`)

- **Estilo:** PEP 8 rigoroso, indentação com **4 espaços** (proibido usar tabs).
- **Tipagem:** type hints obrigatórios em todas as assinaturas de funções e métodos (`from __future__ import annotations` quando útil).
- **Docstrings:** formato **Google Style** em PT-BR para módulos, classes e funções públicas.
- **Gerenciamento de pacotes:** exclusivamente via `uv` (`pyproject.toml` e `uv.lock`).
- **Organização DRF:**
  - Models e QuerySets/Managers em `models.py`;
  - Serializers explícitos (`fields = (...)`, nunca `fields = "__all__"` sem controle) em `serializers.py`;
  - ViewSets e permissões customizadas em `views.py` / `permissions.py`;
  - Rotas registradas em `urls.py` via `DefaultRouter`.
- **Testes (TDD):** `pytest` + `pytest-django` com `APIClient`, escritos antes da implementação.

## 3. PHP / Laravel (`apps/laravel-todo`)

- **Estilo:** PSR-12 / Laravel Pint, indentação com **4 espaços**, `declare(strict_types=1);` nos arquivos PHP de domínio/aplicação.
- **Tipagem:** type hints explícitos em todos os parâmetros e tipos de retorno (PHP 8.3+).
- **Documentação:** blocos PHPDoc em PT-BR para classes, métodos e propriedades relevantes.
- **Gerenciamento e execução:** via container Docker (`/infra/docker/`) usando `composer` e `php artisan` (PHP/Composer não são exigidos no host).
- **Organização Laravel:**
  - Models Eloquent com `$fillable` explícito e `$casts` em `app/Models/`;
  - Validação de entrada separada em `app/Http/Requests/` (`FormRequest`);
  - Formatação de saída JSON separada em `app/Http/Resources/` (`JsonResource`);
  - Autorização via `app/Policies/` e `Controller`s enxutos em `app/Http/Controllers/Api/`;
  - Rotas da API em `routes/api.php` com `Route::apiResource`.
- **Testes (TDD):** `PHPUnit` (Feature e Unit tests) executado via `docker compose exec`, escritos antes da implementação.

## 4. PHP / Slim 4 (`apps/slim-todo`)

- **Estilo:** PSR-12 estrito, indentação com **4 espaços**, `declare(strict_types=1);` obrigatório no topo de todos os arquivos PHP.
- **Padrões PSR:** seguir rigorosamente **PSR-7** (`ServerRequestInterface`, `ResponseInterface`), **PSR-11** (PHP-DI Container) e **PSR-15** (`MiddlewareInterface` / `RequestHandlerInterface`).
- **Tipagem e documentação:** type hints explícitos em todos os parâmetros e retornos (PHP 8.3+) e blocos PHPDoc em PT-BR.
- **Persistência e SQL:** utilizar **PDO puro** via **Repository Pattern**; toda consulta com entrada variável deve usar *prepared statements* (`:param` ou `?`) — **proibida** qualquer interpolação de strings em SQL (exceto colunas/direções validadas via whitelist estrita no servidor para `ORDER BY`).
- **Migrações:** escritas em **Phinx** (`database/migrations/`) com criação explícita de chaves estrangeiras e índices.
- **Templates:** utilizar **Twig** (`slim/twig-view`) com autoescape ativo e `{% verbatim %}` ao redor de blocos Alpine.js quando necessário.
- **Testes (TDD):** `PHPUnit` testando repositórios e pipeline PSR-7 (`$app->handle($request)`) contra o banco `slim_todo_test` via container Docker.

## 5. Frontend (`Django Templates` / `Blade` / `Twig` + `Alpine.js` + `Bootstrap 5`)

- **Indentação:** **2 espaços** para HTML, templates Django/Blade, CSS e JavaScript.
- **Organização:** manter estado e chamadas `fetch()` encapsulados em componentes `Alpine.data(...)` claros, sem lógica de negócio duplicada no HTML.
- **Paridade:** ambas as interfaces devem consumir exatamente os mesmos endpoints e contratos JSON dos respectivos backends.
- **Segurança:** evitar `x-html` com conteúdo do usuário; usar `x-text` para prevenir XSS.

## 6. Infraestrutura (`/infra`)

- Todos os arquivos de container e manutenção devem seguir estritamente a estrutura:
  - `/infra/docker/` (`docker-compose.yml`, `env-example`, `Dockerfile`s);
  - `/infra/maintenance/` (`docker-cleanup.service`, `docker-cleanup.sh`, `docker-cleanup.timer`, `readme.md`).
