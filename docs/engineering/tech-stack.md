# Stack tecnológica

| Camada | Python / DRF (`apps/drf-todo`) | PHP / Laravel (`apps/laravel-todo`) | Justificativa pedagógica |
|---|---|---|---|
| **Linguagem** | Python `3.13` | PHP `8.3+` (via Docker) | Comparar tipagem gradual moderna (`type hints` vs tipos nativos PHP 8+). |
| **Framework Backend** | Django + Django REST Framework | Laravel (com API routing e Sanctum) | Foco central do projeto: tradução direta DRF → Laravel. |
| **Autenticação API** | `rest_framework.authtoken` | Laravel Sanctum (`PersonalAccessToken`) | Equivalência direta de tokens opacos persistidos em banco com revogação. |
| **ORM & Migrações** | Django ORM (`makemigrations` / `migrate`) | Eloquent ORM (`make:migration` / `migrate`) | Contrastar abordagem declarativa (Django) vs imperativa (Laravel). |
| **Validação & Serialização** | DRF `ModelSerializer` | `FormRequest` + `JsonResource` | Mostrar a separação entre entrada e saída adotada pelo Laravel. |
| **Frontend** | Django Templates + Alpine.js + Bootstrap 5 | Blade + Alpine.js + Bootstrap 5 | Mesmo comportamento reativo no cliente comparando as sintaxes de template. |
| **Banco de dados** | PostgreSQL `16` (banco `drf_todo`) | PostgreSQL `16` (banco `laravel_todo`) | Mesmo SGBD relacional isolado por banco, garantindo paridade real. |
| **Gerenciador de pacotes** | `uv` (`pyproject.toml` / `uv.lock`) | `Composer` (`composer.json` / `composer.lock`) | Padrão moderno e determinístico em cada ecossistema. |
| **Infraestrutura** | Docker + Docker Compose (`/infra/docker/`) | Docker + Docker Compose (`/infra/docker/`) | Ambiente padronizado e execução do Laravel sem PHP no host. |
| **Testes (TDD)** | `pytest` + `pytest-django` | `PHPUnit` (via `docker compose exec`) | Garantir paridade comportamental via testes antes do código. |

## Restrições e políticas

- **Dependências permitidas:** apenas bibliotecas estáveis e estritamente necessárias ao escopo da especificação (sem introduzir frameworks SPA pesados no frontend nem ORMs alternativos).
- **Política de atualização:** versões travadas via `uv.lock` (Python) e `composer.lock` (PHP).
- **Licenças:** utilizar exclusivamente dependências open-source permissivas compatíveis (MIT, BSD, Apache-2.0).
