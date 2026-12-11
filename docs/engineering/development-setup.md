# Ambiente de desenvolvimento

## Pré-requisitos

Verificados no ambiente host:

- `Python 3.13+` e `uv` (gerenciamento do projeto Python/DRF);
- `Docker` e `Docker Compose` (`docker compose`);
- `Git`.

> **Observação importante:** `php` e `composer` **não** precisam estar instalados no sistema operacional host. A partir da Etapa 3, toda execução PHP/Laravel (`composer`, `php artisan`, `phpunit`) ocorrerá dentro do container definido em `/infra/docker/docker-compose.yml`.

## Instalação e inicialização (previsto a partir da Etapa 3)

1. Copiar `infra/docker/env-example` para `infra/docker/.env` e preencher valores locais de desenvolvimento.
2. Subir os serviços com Docker Compose (`postgres`, `drf-todo`, `laravel-todo`).
3. Para o projeto Python local com `uv`: executar `uv sync` em `apps/drf-todo`.

## Configuração e variáveis de ambiente

Nunca armazene segredos reais no repositório. As seguintes variáveis serão documentadas em `infra/docker/env-example` a partir da Etapa 3:

- **PostgreSQL:** `POSTGRES_USER`, `POSTGRES_PASSWORD`, `POSTGRES_HOST`, `POSTGRES_PORT`, `DRF_DB_NAME`, `LARAVEL_DB_NAME`
- **DRF (`apps/drf-todo`):** `DJANGO_SECRET_KEY`, `DJANGO_DEBUG`, `DJANGO_ALLOWED_HOSTS`, `DATABASE_URL`
- **Laravel (`apps/laravel-todo`):** `APP_KEY`, `APP_ENV`, `APP_DEBUG`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

## Executar localmente

- Aplicação DRF prevista em: `http://localhost:8000`
- Aplicação Laravel prevista em: `http://localhost:8001`

## Testes e verificações

- **Validação estrutural SDD (já disponível na Etapa 1):**
  ```bash
  python3 scripts/validate.py
  ```
- **Testes Python (a partir da Etapa 3/4):** `uv run pytest` dentro de `apps/drf-todo`.
- **Testes Laravel (a partir da Etapa 3/4):** `docker compose -f infra/docker/docker-compose.yml exec laravel-todo php artisan test`.
