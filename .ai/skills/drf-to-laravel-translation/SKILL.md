---
name: drf-to-laravel-translation
description: "Procedimento pedagógico para traduzir especificações e código entre Django REST Framework (Python), Laravel (PHP full-stack) e Slim 4 (PHP micro-framework PSR), mantendo paridade de contrato e idioma próprio de cada stack."
---

# Tradução Pedagógica DRF → Laravel → Slim 4

## Quando utilizar

- Ao especificar novas funcionalidades em `specs/features/` que devem existir nas três aplicações.
- Ao implementar módulos, modelos/repositórios, endpoints, permissões, testes ou templates em `apps/drf-todo`, `apps/laravel-todo` e `apps/slim-todo`.
- Ao documentar comparações didáticas em `docs/pedagogia/` e `.ai/context/glossary.md`.

## Procedimento

1. **Partir do contrato único:** confirme na especificação (`spec.md` e `api-contract.md`) as rotas, payloads JSON, códigos HTTP, validações e regras de negócio antes de escrever código em qualquer linguagem.
2. **Consultar o glossário:** verifique em `.ai/context/glossary.md` o equivalente idiomático em **Laravel** (full-stack) e **Slim 4** (micro-framework PSR) para cada conceito DRF.
3. **Escrever testes primeiro (TDD):**
   - Em `apps/drf-todo`: testes em `pytest` (`APIClient`).
   - Em `apps/laravel-todo`: testes equivalentes em `PHPUnit` (`getJson`, `Sanctum::actingAs`).
   - Em `apps/slim-todo`: testes equivalentes em `PHPUnit` sobre PSR-7 (`$app->handle($request)`).
4. **Implementar de forma idiomática:**
   - Em Python/DRF: PEP 8, type hints, docstrings Google Style em PT-BR e `uv`.
   - Em PHP/Laravel: PSR-12, `declare(strict_types=1);`, `FormRequest` + `JsonResource` + `Policy` + Eloquent.
   - Em PHP/Slim 4: PSR-12, `declare(strict_types=1);`, PSR-7/11/15, `PDO` + Repository Pattern + Phinx + Twig.
5. **Validar paridade:** confirme que os três backends (`:8100`, `:8101`, `:8102`) retornam exatamente a mesma estrutura JSON, mesmos códigos HTTP e mesmas regras de acesso.
6. **Registrar o aprendizado:** adicione na seção correspondente de `docs/pedagogia/` o paralelo DRF ↔ Laravel ↔ Slim 4.

## Restrições

- Nunca force padrões de um framework dentro do outro (ex.: não tente simular `ModelSerializer` no Laravel nem Active Record no Slim com PDO puro).
- Nunca avance para a próxima etapa sem aprovação explícita do usuário.
