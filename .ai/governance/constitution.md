# Constituição do projeto (`drf-to-laravel-todo`)

> Regras fundamentais do projeto. Prevalecem sobre convenções locais conflitantes, salvo revisão humana formal.

## 1. Princípios de engenharia

- **Clareza pedagógica sem anti-padrões:** traduzir conceitos do Django REST Framework para o Laravel respeitando os idiomas próprios de cada framework (não escrever "Python disfarçado de PHP").
- **Paridade de contrato:** ambas as APIs (`apps/drf-todo` e `apps/laravel-todo`) devem expor exatamente os mesmos endpoints, códigos HTTP, estrutura de payload JSON, validações e regras de negócio.
- **TDD obrigatório:** todo comportamento novo (modelos, regras, endpoints e permissões) deve nascer primeiro como teste que falha (`pytest` no Python; `PHPUnit` no PHP) antes da implementação.
- **Simplicidade e fronteiras explícitas:** preferir a solução mais direta que cumpra o contrato, mantendo responsabilidades separadas (modelos, validação, serialização/recursos, controladores/viewsets e templates).

## 2. Desenvolvimento orientado a especificações e ensino

- **Uma etapa por vez:** nenhuma etapa pode ser iniciada antes da aprovação explícita do usuário sobre a etapa anterior.
- **Especificação antes do código:** funcionalidades devem ter `spec.md`, `plan.md`, `tasks.md` e `verification.md` em `specs/features/` com IDs rastreáveis.
- **Decisões documentadas:** escolhas arquiteturais significativas (como mapeamento de autenticação, paginação e validação entre DRF e Laravel) devem ser registradas como ADRs em `docs/architecture/decisions/`.
- **Idioma padrão:** Português do Brasil (PT-BR) em especificações, documentação, comentários, docstrings e comunicação.

## 3. Qualidade

- Código legível, tipado e aderente aos padrões definidos em `.ai/governance/coding-standards.md`.
- Testes devem cobrir fluxos positivos, negativos, limites de validação e isolamento entre usuários.
- Nunca ignorar falhas de testes, lint ou validação estrutural (`scripts/validate.py`).
- Atualizar `AGENTS.md` e `docs/pedagogia/` a cada nova implantação relevante.

## 4. Segurança

- Aplicar menor privilégio e isolamento estrito por usuário autenticado no servidor.
- Validar e tipar entradas externas nas fronteiras da API (Serializers no DRF; FormRequests no Laravel).
- Proteger contra *mass assignment*, *IDOR*, *XSS* e vazamento de tokens.
- Nunca versionar segredos, chaves privadas, tokens ou arquivos `.env`.
- Operações destrutivas, deploy e alterações em produção exigem autorização explícita.

## 5. Governança

- Mudanças nesta constituição exigem justificativa e aprovação humana.
- Em caso de conflito entre especificação, código ou documentação, interromper e solicitar esclarecimento antes de decidir silenciosamente.
