# Deploy e publicação

## Ambientes

O projeto adota deploy containerizado com Docker e Docker Compose seguindo a estrutura canônica em `/infra`:

```text
infra/
├── docker/
│   ├── docker-compose.yml
│   ├── env-example
│   ├── Dockerfile.drf        # (ou subpastas por app definidas na Etapa 3)
│   └── Dockerfile.laravel
└── maintenance/
    ├── docker-cleanup.service
    ├── docker-cleanup.sh
    ├── docker-cleanup.timer
    └── readme.md
```

- **Development:** containers locais com reload/debug habilitados e bancos isolados no PostgreSQL.
- **Staging / Production:** builds reproduzíveis a partir de imagens Docker, variáveis via `.env` não versionado, `DJANGO_DEBUG=False` e `APP_DEBUG=false`, com `config:cache` e `collectstatic`.

## Pipeline

1. Executar validação SDD (`python3 scripts/validate.py`).
2. Executar suítes completas (`pytest` e `php artisan test`).
3. Construir imagens Docker (`docker compose build`).
4. Aplicar migrações (`manage.py migrate` e `php artisan migrate --force`).

## Aprovações necessárias

Qualquer operação de deploy em staging/produção, alteração de banco produtivo ou rotação de credenciais exige autorização humana explícita conforme `.ai/governance/security-policy.md`.

## Rollback

- Reverter para a tag Git anterior (`vX.Y.Z`) e reconstruir/subir os containers da versão estável.
- Migrações destrutivas devem ter plano explícito de reversão antes da aplicação.

## Verificações pós-deploy

- Checar saúde dos containers (`docker compose ps`), acesso às páginas iniciais (`/`) e resposta dos endpoints `/api/v1/health` (quando definidos na Etapa 2).
