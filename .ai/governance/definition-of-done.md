# Definition of Done (`drf-to-laravel-todo`)

Uma etapa ou tarefa só pode ser considerada concluída quando todos os itens aplicáveis forem verificados com evidência:

- [ ] Requisitos e critérios de aceitação da etapa foram atendidos.
- [ ] A implementação respeita a arquitetura, a constituição e os padrões de código (`.ai/governance/`).
- [ ] O fluxo TDD foi seguido: testes (`pytest` e/ou `PHPUnit`) foram escritos antes do código de produção e passam após a implementação.
- [ ] A paridade de contrato REST e comportamento entre `apps/drf-todo` e `apps/laravel-todo` foi verificada (quando aplicável à etapa).
- [ ] Requisitos de segurança e isolamento por usuário foram validados.
- [ ] `python3 scripts/validate.py` foi executado e retornou `VALIDAÇÃO: OK`.
- [ ] Documentação afetada (`AGENTS.md`, `docs/pedagogia/`, `.ai/context/glossary.md`, `.ai/state/`) foi atualizada.
- [ ] Mudanças foram commitadas em branch dedicada, mescladas em `main` e marcadas com tag semântica (e enviadas ao remoto quando houver repositório remoto configurado).
- [ ] A aprovação explícita do usuário foi solicitada antes de avançar para a próxima etapa.

Se algum item não puder ser executado (por exemplo, `git push` sem remoto configurado), registrar explicitamente o motivo e a pendência.
