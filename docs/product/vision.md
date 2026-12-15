# Visão do produto (`drf-to-laravel-todo`)

## Problema

Desenvolvedores Python habituados ao ecossistema Django e Django REST Framework (DRF) sentem dificuldade ao aprender PHP moderno porque tutoriais convencionais raramente conectam os conceitos do Python aos seus equivalentes em PHP — tanto em frameworks *batteries-included* (**Laravel**) quanto em micro-frameworks baseados em PSR (**Slim 4**, análogo a FastAPI/Flask).

## Público/usuários

- **Público primário:** Desenvolvedores Python/DRF que desejam dominar o ecossistema PHP (Laravel + Slim 4) por meio de comparação prática e código executável.
- **Público secundário:** Desenvolvedores PHP interessados em entender a arquitetura equivalente em Django REST Framework.

## Proposta de valor

Construir **três aplicações completas e funcionais de Lista de Tarefas (TODO)** — em **DRF (`apps/drf-todo`)**, **Laravel (`apps/laravel-todo`)** e **Slim 4 (`apps/slim-todo`)** — que compartilham exatamente o mesmo contrato REST, o mesmo banco relacional (PostgreSQL) e a mesma experiência de frontend (`Alpine.js + Bootstrap 5`), documentando cada decisão e tradução passo a passo via SDD e TDD.

## Objetivos e indicadores de sucesso

1. **Paridade funcional 100%:** todos os endpoints (autenticação por token, categorias, tarefas, filtros, busca e paginação) cumprem o mesmo contrato HTTP/JSON nas três stacks.
2. **Rastreabilidade pedagógica:** cada camada implementada possui mapeamento explícito em `.ai/context/glossary.md` e `docs/pedagogia/`.
3. **Qualidade verificada por TDD:** 100% dos requisitos funcionais cobertos por testes (`pytest` no Python e `PHPUnit` nas duas stacks PHP).
4. **Reprodutibilidade:** ambiente executável integralmente com `uv` + Docker Compose.

## Não objetivos

- Não é um produto SaaS multi-tenant para produção comercial.
- Não é um benchmark de desempenho comparando velocidade de Python vs PHP.
- Não força padrões de um framework dentro de outro (cada stack usa suas convenções idiomáticas).
