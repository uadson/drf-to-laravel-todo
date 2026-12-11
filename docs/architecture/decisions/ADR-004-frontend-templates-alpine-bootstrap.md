# ADR-004: Frontend com Django Templates e Blade + Alpine.js + Bootstrap 5

- **Status:** ACCEPTED
- **Data:** 2026-12-11
- **Responsáveis:** Uadson Feitosa

## Contexto

Ambas as aplicações precisam de uma interface web interativa com **Alpine.js + Bootstrap 5**, permitindo ao desenvolvedor Python comparar também como cada backend entrega HTML inicial e interage com sua API REST.

## Decisão

Cada aplicação servirá sua própria página inicial (`/`) usando o template engine nativo (**Django Templates** em `apps/drf-todo`; **Blade** em `apps/laravel-todo`), entregando o mesmo shell Bootstrap 5 e a mesma lógica reativa em Alpine.js (`fetch()` contra `/api/v1/*` com token armazenado no cliente e enviado via `Authorization: Bearer <token>`).

## Alternativas consideradas

- **Frontend estático único em pasta separada com seletor de API:** evitaria duplicar o HTML, mas exigiria configuração de CORS em ambos os backends e eliminaria a comparação pedagógica entre `Django Templates` (`{% extends %}`, `{% static %}`) e `Blade` (`@extends`, `@verbatim`, `asset()`).

## Consequências

- **Positivas:** zero problemas de CORS (mesma origem `:8000` e `:8001`); comparação prática entre Django Templates e Blade (incluindo o cuidado com `@verbatim` no Blade quando há chaves duplas).
- **Negativas:** duas cópias do template e do script Alpine.js para manter sincronizadas entre `apps/drf-todo` e `apps/laravel-todo`.

## Referências

- `specs/features/001-todo-app/spec.md` (`FR-014`)
- `.ai/context/glossary.md`
