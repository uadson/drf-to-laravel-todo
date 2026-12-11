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
| **Etapa 2** | Especificação (`FEAT-001`), contrato JSON único e ADRs | Pendente (próxima etapa) |
| **Etapa 3** | Docker (`/infra`) e anatomia dos projetos (`manage.py` vs `artisan`, `uv` vs `composer`) | Pendente |
| **Etapa 4** | Persistência com TDD: `Django ORM + makemigrations` vs `Eloquent + migrations imperativas` | Pendente |
| **Etapa 5** | API REST + Auth com TDD: `Serializer/ViewSet/TokenAuth` vs `FormRequest/Resource/Controller/Sanctum` | Pendente |
| **Etapa 6** | Frontend integrado: `Django Templates` vs `Blade`, ambos com `Alpine.js + Bootstrap 5` | Pendente |
| **Etapa 7** | Verificação SDD (`verification.md`), revisão comparativa final e entrega | Pendente |

## O que aprendemos na Etapa 1 (Arquitetura SDD e Mapeamento Mental)

Antes de escrever a primeira linha de Django ou Laravel, estabelecemos dois pontos fundamentais:

1. **Django divide por domínio (apps); Laravel divide por camada técnica:**
   No Django você tende a agrupar `models.py`, `serializers.py` e `views.py` dentro de um app (`tasks/`). No Laravel, você encontrará `app/Models/Task.php`, `app/Http/Requests/StoreTaskRequest.php`, `app/Http/Resources/TaskResource.php` e `app/Http/Controllers/Api/TaskController.php` organizados por responsabilidade técnica.
2. **O `Serializer` do DRF se divide em dois no Laravel:**
   No DRF, um `ModelSerializer` valida a entrada **e** formata a saída JSON. No Laravel, validar a entrada é responsabilidade do `FormRequest`, enquanto formatar o JSON de saída é responsabilidade do `JsonResource`.

Consulte o mapa completo de equivalências em [.ai/context/glossary.md](../../.ai/context/glossary.md).
