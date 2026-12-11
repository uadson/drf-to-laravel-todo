# `drf-to-laravel-todo` — Tradução Pedagógica de DRF para Laravel

Monorepo didático desenvolvido com **Desenvolvimento Orientado a Especificações (SDD)** para ajudar desenvolvedores Python/Django REST Framework a compreender PHP/Laravel na prática, construindo a mesma aplicação de **lista de tarefas (TODO)** em ambos os ecossistemas com **paridade de contrato REST**.

## Visão geral das duas aplicações

| Aspecto | Aplicação Python (`apps/drf-todo`) | Aplicação PHP (`apps/laravel-todo`) |
|---|---|---|
| **Framework** | Django + Django REST Framework | Laravel |
| **Autenticação API** | DRF Token Authentication | Laravel Sanctum (Personal Access Tokens) |
| **ORM & Migrações** | Django ORM (`makemigrations` / `migrate`) | Eloquent ORM (`make:migration` / `migrate`) |
| **Serialização & Validação** | `ModelSerializer` | `FormRequest` + `JsonResource` |
| **Roteamento** | `urls.py` + `DefaultRouter` + `ModelViewSet` | `routes/api.php` + `Route::apiResource` + `Controller` |
| **Frontend** | Django Templates + Alpine.js + Bootstrap 5 | Blade + Alpine.js + Bootstrap 5 |
| **Banco de dados** | PostgreSQL (banco `drf_todo`) | PostgreSQL (banco `laravel_todo`) |
| **Testes (TDD)** | `pytest` + `pytest-django` | `PHPUnit` (via container Docker) |
| **Porta local padrão** | `8100` (parametrizável via `DRF_PORT`) | `8101` (parametrizável via `LARAVEL_PORT`) |

## Escopo funcional do TODO

Ambas as aplicações implementarão exatamente o mesmo conjunto de recursos:

- Autenticação por token (registro, login, perfil do usuário autenticado e logout com revogação);
- Categorias por usuário autenticado (relacionamento `1:N` com tarefas);
- CRUD completo de tarefas (`title`, `description`, `status`, `priority`, `due_date`, `category_id`);
- Filtros combinados (`status`, `priority`, `category`), busca textual, ordenação e paginação;
- Isolamento estrito de dados por usuário autenticado.

## Estrutura do projeto

```text
drf-to-laravel-todo/
├── AGENTS.md                   # Instruções canônicas e mapa atualizado do monorepo
├── README.md                   # Este documento
├── CONTRIBUTING.md             # Fluxo de contribuição, TDD e Git
├── .ai/                        # Governança, contexto, glossário DRF→Laravel, skills e workflows SDD
├── docs/                       # Visão, arquitetura, stack, setup, segurança e docs/pedagogia/
├── specs/                      # Especificações, planos, tarefas e verificações por funcionalidade
├── changes/                    # Propostas de mudança e arquivo histórico
├── scripts/validate.py         # Validador estrutural dos artefatos SDD
├── apps/
│   ├── drf-todo/               # Aplicação Django + DRF (a partir da Etapa 3)
│   └── laravel-todo/           # Aplicação Laravel (a partir da Etapa 3)
└── infra/
    ├── docker/                 # Dockerfiles, docker-compose.yml e env-example (a partir da Etapa 3)
    └── maintenance/            # Scripts e serviços systemd de limpeza Docker (a partir da Etapa 3)
```

## Roteiro pedagógico (1 etapa por vez)

1. **Etapa 1:** Fundação do projeto, adaptação do `sdd-standard` e glossário DRF → Laravel *(concluída)*.
2. **Etapa 2:** Especificação `FEAT-001`, contrato único da API REST e ADRs arquiteturais *(concluída)*.
3. **Etapa 3 (atual):** Infraestrutura Docker (`/infra`) e bootstrap das duas aplicações (`manage.py` vs `artisan`) com `/api/v1/health` em TDD *(concluída)*.
4. **Etapa 4:** Camada de dados, migrations e modelos com TDD (`Django ORM` vs `Eloquent`).
5. **Etapa 5:** Camada de API REST com TDD (`Serializer/ViewSet` vs `FormRequest/Resource/Controller` + Token/Sanctum).
6. **Etapa 6:** Frontend integrado com Alpine.js + Bootstrap 5 (`Django Templates` vs `Blade`).
7. **Etapa 7:** Verificação completa (`verification.md`), guia comparativo final e entrega versionada.

## Validação estrutural do framework SDD

Execute na raiz do repositório:

```bash
python3 scripts/validate.py
```

Consulte [docs/pedagogia/README.md](docs/pedagogia/README.md) para acompanhar o guia didático e [.ai/context/glossary.md](.ai/context/glossary.md) para o dicionário de equivalências DRF → Laravel.
