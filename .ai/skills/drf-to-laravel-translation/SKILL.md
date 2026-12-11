---
name: drf-to-laravel-translation
description: "Procedimento pedagógico para traduzir especificações e código entre Django REST Framework (Python) e Laravel (PHP) mantendo paridade de contrato e idioma próprio de cada stack."
---

# Tradução Pedagógica DRF → Laravel

## Quando utilizar

- Ao especificar novas funcionalidades em `specs/features/` que devem existir nas duas aplicações.
- Ao implementar módulos, modelos, endpoints, permissões, testes ou templates em `apps/drf-todo` e `apps/laravel-todo`.
- Ao documentar comparações didáticas em `docs/pedagogia/` e `.ai/context/glossary.md`.

## Procedimento

1. **Partir do contrato único:** confirme na especificação (`spec.md`) as rotas, payloads JSON, códigos HTTP, validações e regras de negócio antes de escrever código em qualquer linguagem.
2. **Consultar o glossário:** verifique em `.ai/context/glossary.md` o equivalente idiomático em Laravel para cada conceito DRF (ex.: `ModelSerializer` → `FormRequest` + `JsonResource`).
3. **Escrever testes primeiro (TDD):**
   - Em `apps/drf-todo`: escreva os testes em `pytest` cobrindo casos positivos, negativos e de autorização.
   - Em `apps/laravel-todo`: escreva os testes equivalentes em `PHPUnit` (Feature/Unit) cobrindo exatamente os mesmos cenários.
4. **Implementar de forma idiomática:**
   - Em Python: siga PEP 8, type hints, docstrings Google Style em PT-BR e `uv`.
   - Em PHP: siga PSR-12, `declare(strict_types=1);`, tipagem forte, PHPDoc em PT-BR e comandos via container Docker.
5. **Validar paridade:** compare manualmente ou via testes de contrato que ambos os endpoints retornam mesma estrutura JSON, mesmos códigos HTTP e mesmas regras de acesso.
6. **Registrar o aprendizado:** adicione na seção correspondente de `docs/pedagogia/` o paralelo "como funciona no DRF vs como funciona no Laravel" e quais armadilhas foram evitadas.

## Restrições

- Nunca force padrões de Python dentro do PHP (ex.: não tente simular `ModelSerializer` único no Laravel; use `FormRequest` + `JsonResource`).
- Nunca avance para a próxima etapa sem aprovação explícita do usuário.
