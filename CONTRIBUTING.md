# Contribuindo

Este repositório segue **Desenvolvimento Orientado a Especificações (SDD)**, **TDD** e o **roteiro pedagógico em etapas** descrito em `README.md` e `AGENTS.md`.

## Fluxo de trabalho

1. Leia `AGENTS.md`, `.ai/governance/constitution.md` e `.ai/governance/coding-standards.md`.
2. Para mudanças funcionais, crie ou atualize a especificação em `specs/features/` usando os templates de `.ai/templates/`.
3. Registre decisões arquiteturais relevantes em `docs/architecture/decisions/` (`adr.md`).
4. Trabalhe **uma etapa por vez** e aguarde aprovação humana antes de avançar.
5. Implemente sempre com **TDD**: escreva o teste (`pytest` no Python, `PHPUnit` no Laravel) antes do código de produção.
6. Atualize `AGENTS.md` e `docs/pedagogia/` quando houver novas implantações ou traduções conceituais.
7. Execute `python3 scripts/validate.py` e as suítes de testes aplicáveis.

## Padrão Git

- Crie uma nova branch a partir de `main` para cada etapa ou funcionalidade (ex.: `feat/etapa-1-fundacao-sdd`).
- Faça commits pequenos, descritivos e em Português do Brasil (PT-BR).
- Após validar todos os critérios de aceite, faça o merge na `main` e crie uma tag anotada semântica (ex.: `v0.1.0`, `v0.2.0`).
- Quando houver repositório remoto configurado, envie `main` e as tags.

## Segurança

Não inclua segredos, tokens, senhas ou dados pessoais reais em código, especificações, exemplos ou logs.
