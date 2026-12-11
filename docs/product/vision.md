# Visão do produto (`drf-to-laravel-todo`)

## Problema

Desenvolvedores Python habituados ao ecossistema Django e Django REST Framework (DRF) sentem dificuldade ao aprender PHP e Laravel porque tutoriais convencionais raramente conectam os conceitos de um framework aos equivalentes diretos do outro — especialmente quando envolvem autenticação por token, relacionamentos ORM, validação, serialização, testes automatizados e frontend integrado.

## Público/usuários

- **Público primário:** Desenvolvedores Python/DRF que desejam dominar Laravel (PHP) por meio de comparação prática e código executável.
- **Público secundário:** Desenvolvedores PHP/Laravel interessados em entender a arquitetura equivalente em Django REST Framework.

## Proposta de valor

Construir **duas aplicações completas e funcionais de Lista de Tarefas (TODO)** — uma em DRF (`apps/drf-todo`) e outra em Laravel (`apps/laravel-todo`) — que compartilham exatamente o mesmo contrato REST, o mesmo banco relacional (PostgreSQL) e a mesma experiência de frontend (`Alpine.js + Bootstrap 5`), documentando cada decisão e tradução passo a passo via SDD e TDD.

## Objetivos e indicadores de sucesso

1. **Paridade funcional 100%:** todos os endpoints (autenticação por token, categorias, tarefas, filtros, busca e paginação) cumprem o mesmo contrato HTTP/JSON em ambas as stacks.
2. **Rastreabilidade pedagógica:** cada camada implementada possui mapeamento explícito em `.ai/context/glossary.md` e `docs/pedagogia/`.
3. **Qualidade verificada por TDD:** 100% dos requisitos funcionais cobertos por testes (`pytest` no Python e `PHPUnit` no PHP).
4. **Reprodutibilidade:** ambiente executável integralmente com `uv` + Docker Compose.

## Não objetivos

- Não é um produto SaaS multi-tenant para produção comercial.
- Não é um benchmark de desempenho comparando velocidade de Python vs PHP.
- Não força padrões de Python dentro do Laravel (cada framework usa suas próprias convenções idiomáticas).
