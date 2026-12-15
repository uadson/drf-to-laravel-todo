# `drf-to-laravel-todo` — Tradução Pedagógica de DRF para Laravel e Slim 4

Monorepo didático desenvolvido com **Desenvolvimento Orientado a Especificações (SDD)** para ajudar desenvolvedores Python/Django REST Framework a compreender o ecossistema PHP moderno na prática — comparando um framework *batteries-included* (**Laravel 13**) e um micro-framework baseado em PSR (**Slim 4**) — por meio da mesma aplicação de **lista de tarefas (TODO)** com **paridade de contrato REST**.

## Visão geral das três aplicações

| Aspecto | Python (`apps/drf-todo`) | PHP Full-stack (`apps/laravel-todo`) | PHP Micro-framework (`apps/slim-todo`) |
|---|---|---|---|
| **Framework** | Django + DRF | Laravel 13 | Slim 4 (`PSR-7` + `PHP-DI` + `PSR-15`) |
| **Autenticação API** | DRF Token Auth (`Bearer`) | Laravel Sanctum | `BearerAuthMiddleware` + `api_tokens` |
| **Persistência & Migrações** | Django ORM (`makemigrations`) | Eloquent ORM (`make:migration`) | PDO puro + Repository Pattern + Phinx |
| **Validação & Serialização** | `ModelSerializer` | `FormRequest` + `JsonResource` | Validadores explícitos + `JsonResponder` |
| **Roteamento** | `urls.py` + `DefaultRouter` + `ViewSet` | `routes/api.php` + `Controller` | `config/routes.php` + *Invokable Actions* |
| **Frontend** | Django Templates + Alpine + Bootstrap | Blade + Alpine + Bootstrap | Twig + Alpine + Bootstrap |
| **Banco de dados** | PostgreSQL (`drf_todo`) | PostgreSQL (`laravel_todo`) | PostgreSQL (`slim_todo`) |
| **Testes (TDD)** | `pytest` + `pytest-django` | `PHPUnit` (Docker) | `PHPUnit` sobre PSR-7 (Docker) |
| **Porta local padrão** | `8100` (`DRF_PORT`) | `8101` (`LARAVEL_PORT`) | `8102` (`SLIM_PORT`) |

## Escopo funcional do TODO

As três aplicações implementarão exatamente o mesmo conjunto de recursos:

- Autenticação por token Bearer (registro, login, perfil do usuário autenticado e logout com revogação);
- Categorias por usuário autenticado (relacionamento `1:N` com tarefas);
- CRUD completo de tarefas (`title`, `description`, `status`, `priority`, `due_date`, `category_id`);
- Filtros combinados (`status`, `priority`, `category`, `category=none`), busca textual, ordenação e paginação;
- Isolamento estrito de dados por usuário autenticado.

## Estrutura do projeto

```text
drf-to-laravel-todo/
├── AGENTS.md                   # Instruções canônicas e mapa atualizado do monorepo
├── README.md                   # Este documento
├── CONTRIBUTING.md             # Fluxo de contribuição, TDD e Git
├── .ai/                        # Governança, contexto, glossário DRF→Laravel→Slim, skills e workflows
├── docs/                       # Visão, arquitetura, stack, setup, segurança, ADRs e docs/pedagogia/
├── specs/                      # Especificações, planos, tarefas e verificações por funcionalidade
├── changes/                    # Propostas de mudança e arquivo histórico (CHG-001)
├── scripts/validate.py         # Validador estrutural dos artefatos SDD
├── apps/
│   ├── drf-todo/               # Aplicação Django + DRF (porta 8100)
│   ├── laravel-todo/           # Aplicação Laravel 13 (porta 8101)
│   └── slim-todo/              # Aplicação Slim 4 + PDO + Phinx + Twig (porta 8102)
└── infra/
    ├── docker/                 # Dockerfiles, docker-compose.yml e env-example
    └── maintenance/            # Scripts e serviços systemd de limpeza Docker
```

## Roteiro pedagógico (1 etapa por vez)

1. **Etapa 1:** Fundação do projeto, adaptação do `sdd-standard` e glossário *(concluída)*.
2. **Etapa 2:** Especificação `FEAT-001`, contrato único da API REST e ADRs arquiteturais *(concluída)*.
3. **Etapa 3:** Infraestrutura Docker (`/infra`) e bootstrap de DRF + Laravel com `/api/v1/health` em TDD *(concluída)*.
4. **Etapa 3B (atual):** Incorporação e bootstrap do **Slim 4** (`PDO`, `Phinx`, `PHP-DI`, `Twig`) com `/api/v1/health` em TDD *(concluída)*.
5. **Etapa 4:** Camada de dados, migrations e modelos/repositórios com TDD (`Django ORM` vs `Eloquent` vs `PDO + Phinx`).
6. **Etapa 5:** Camada de API REST com TDD (`DRF` vs `Laravel` vs `Slim 4` + Token/Sanctum/PSR-15).
7. **Etapa 6:** Frontend integrado com Alpine.js + Bootstrap 5 (`Django Templates` vs `Blade` vs `Twig`).
8. **Etapa 7:** Verificação completa (`verification.md`), guia comparativo final e entrega versionada.

## Validação estrutural do framework SDD

Execute na raiz do repositório:

```bash
python3 scripts/validate.py
```

Consulte [docs/pedagogia/README.md](docs/pedagogia/README.md) para acompanhar o guia didático e [.ai/context/glossary.md](.ai/context/glossary.md) para o dicionário de equivalências DRF → Laravel → Slim 4.
