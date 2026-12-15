# Ambiente de desenvolvimento

## Pré-requisitos

Verificados no ambiente host:

- `Python 3.13+` e `uv` (gerenciamento do projeto Python/DRF);
- `Docker` e `Docker Compose` (`docker compose`);
- `Git`.

> **Observação importante:** `php` e `composer` **não** precisam estar instalados no sistema operacional host. A partir da Etapa 3, toda execução PHP/Laravel (`composer`, `php artisan`, `phpunit`) ocorrerá dentro do container definido em `/infra/docker/docker-compose.yml`.

## Instalação e inicialização

1. Copiar `infra/docker/env-example` para `infra/docker/.env` (já configurado com portas `8100`, `8101` e `5433` para evitar conflito com portas padrão `8000`/`5432`).
2. Subir os serviços com Docker Compose:
   ```bash
   docker compose -f infra/docker/docker-compose.yml up -d --build
   ```
3. Para desenvolvimento Python local fora do container com `uv`: executar `uv sync` em `apps/drf-todo`.

## Configuração e variáveis de ambiente

Nunca armazene segredos reais no repositório. As seguintes variáveis serão documentadas em `infra/docker/env-example` a partir da Etapa 3:

- **PostgreSQL:** `POSTGRES_USER`, `POSTGRES_PASSWORD`, `POSTGRES_HOST`, `POSTGRES_PORT`, `DRF_DB_NAME`, `LARAVEL_DB_NAME`
- **DRF (`apps/drf-todo`):** `DJANGO_SECRET_KEY`, `DJANGO_DEBUG`, `DJANGO_ALLOWED_HOSTS`, `DATABASE_URL`
- **Laravel (`apps/laravel-todo`):** `APP_KEY`, `APP_ENV`, `APP_DEBUG`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

## Executar localmente

- Aplicação DRF: `http://localhost:8100` (health: `http://localhost:8100/api/v1/health`)
- Aplicação Laravel: `http://localhost:8101` (health: `http://localhost:8101/api/v1/health`)
- Aplicação Slim 4: `http://localhost:8102` (health: `http://localhost:8102/api/v1/health`)
- PostgreSQL 16 exposto no host em: `127.0.0.1:5433` (bancos `drf_todo`, `laravel_todo`, `laravel_todo_test`, `slim_todo`, `slim_todo_test`)

## Testes e verificações

- **Validação estrutural SDD:**
  ```bash
  python3 scripts/validate.py
  ```
- **Testes e lint Python (DRF):**
  ```bash
  cd apps/drf-todo && uv run pytest && uv run ruff check .
  # ou dentro do container:
  docker compose -f infra/docker/docker-compose.yml exec -T drf-todo pytest
  ```
- **Testes PHP (Laravel via Docker):**
  ```bash
  docker compose -f infra/docker/docker-compose.yml exec -T laravel-todo php artisan test
  ```
- **Testes PHP (Slim 4 via Docker):**
  ```bash
  docker compose -f infra/docker/docker-compose.yml exec -T slim-todo vendor/bin/phpunit
  ```
