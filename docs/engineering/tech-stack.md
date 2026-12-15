# Stack tecnológica

| Camada | Python / DRF (`apps/drf-todo`) | PHP / Laravel (`apps/laravel-todo`) | PHP / Slim 4 (`apps/slim-todo`) | Justificativa pedagógica |
|---|---|---|---|---|
| **Linguagem** | Python `3.13` | PHP `8.3+` (via Docker) | PHP `8.3+` (via Docker) | Comparar tipagem gradual moderna (`type hints` vs tipos nativos PHP 8+). |
| **Framework Backend** | Django + Django REST Framework | Laravel 13 (full-stack + Sanctum) | Slim 4 (`slim/slim` + `php-di`) | Contrastar *batteries-included* (DRF/Laravel) vs *micro-framework PSR* (Slim). |
| **Autenticação API** | `rest_framework.authtoken` (`Bearer`) | Laravel Sanctum (`PersonalAccessToken`) | `BearerAuthMiddleware` (PSR-15) + tabela `api_tokens` (SHA-256) | Equivalência prática entre tokens prontos de framework e middleware PSR explícito. |
| **Persistência & Migrações** | Django ORM (`makemigrations` / `migrate`) | Eloquent ORM (`make:migration` / `migrate`) | **PDO puro + Repository Pattern + Phinx** | Contrastar Active Record/ORM declarativo e imperativo com SQL explícito. |
| **Validação & Serialização** | DRF `ModelSerializer` | `FormRequest` + `JsonResource` | Validadores explícitos + `JsonResponder` (PSR-7) | Mostrar desde serialização acoplada até pipeline HTTP puro. |
| **Frontend** | Django Templates + Alpine.js + Bootstrap 5 | Blade + Alpine.js + Bootstrap 5 | **Twig** (`slim/twig-view`) + Alpine.js + Bootstrap 5 | Comparar os três template engines com o mesmo código cliente Alpine.js. |
| **Banco de dados** | PostgreSQL `16` (`drf_todo`) | PostgreSQL `16` (`laravel_todo`) | PostgreSQL `16` (`slim_todo` / `slim_todo_test`) | Mesmo SGBD relacional isolado por banco, garantindo paridade real. |
| **Gerenciador de pacotes** | `uv` (`pyproject.toml` / `uv.lock`) | `Composer` (`composer.json` / `composer.lock`) | `Composer` (`composer.json` / `composer.lock`) | Padrão moderno e determinístico em cada ecossistema. |
| **Infraestrutura** | Docker + Docker Compose (`/infra/docker/`) | Docker + Docker Compose (`/infra/docker/`) | Docker + Docker Compose (`/infra/docker/`) | Ambiente padronizado e execução das stacks PHP sem PHP no host. |
| **Testes (TDD)** | `pytest` + `pytest-django` | `PHPUnit` (via `docker compose exec`) | `PHPUnit` + PSR-7 (`$app->handle()`) | Garantir paridade comportamental via testes antes do código. |

## Restrições e políticas

- **Dependências permitidas:** apenas bibliotecas estáveis e estritamente necessárias ao escopo da especificação (sem introduzir frameworks SPA pesados no frontend).
- **Política de atualização:** versões travadas via `uv.lock` (Python) e `composer.lock` (PHP).
- **Licenças:** utilizar exclusivamente dependências open-source permissivas compatíveis (MIT, BSD, Apache-2.0).
