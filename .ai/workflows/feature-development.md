# Workflow: desenvolvimento de funcionalidade com checkpoint pedagógico

## Objetivo

Conduzir o desenvolvimento de cada etapa e funcionalidade mantendo rastreabilidade SDD, prática TDD, paridade entre Django REST Framework e Laravel e ritmo pedagógico controlado pelo usuário.

## Etapas

### 1. Entender e classificar

- Identificar o objetivo pedagógico e funcional da etapa atual.
- Conferir decisões já aprovadas em `.ai/context/project-context.md` e `specs/features/`.
- Registrar ambiguidades e não iniciar implementação se alguma dúvida puder alterar o contrato.

### 2. Especificar

- Criar ou atualizar `spec.md` em `specs/features/` usando `.ai/templates/specification.md`.
- Atribuir IDs estáveis (`FR-XXX`, `NFR-XXX`, `BR-XXX`, `AC-XXX`).
- Definir contrato único para ambas as APIs (DRF e Laravel).

### 3. Planejar

- Criar `plan.md` usando `.ai/templates/implementation-plan.md`.
- Mapear os componentes equivalentes em `apps/drf-todo` e `apps/laravel-todo` conforme `.ai/context/glossary.md`.
- Registrar decisões técnicas significativas como ADRs em `docs/architecture/decisions/`.

### 4. Decompor

- Criar `tasks.md` usando `.ai/templates/tasks.md` com tarefas pequenas, testáveis e rastreáveis aos requisitos.

### 5. Implementar com TDD e tradução paralela

- Escrever primeiro os testes que falham (`pytest` no Python e `PHPUnit` no Laravel).
- Implementar a solução idiomática em DRF e sua tradução equivalente em Laravel.
- Atualizar o estado operacional em `.ai/state/active-task.md` e documentar o paralelo didático em `docs/pedagogia/`.

### 6. Verificar

- Executar `pytest`, `PHPUnit` (via Docker) e `python3 scripts/validate.py`.
- Conferir paridade de respostas HTTP/JSON entre os dois backends.
- Registrar evidências em `verification.md`.

### 7. Revisar, versionar e aguardar aprovação (Regra de parada pedagógica)

- Aplicar `.ai/governance/definition-of-done.md`.
- Atualizar `AGENTS.md` se houver nova implantação.
- Consolidar no Git (branch → merge em `main` → tag semântica).
- **Parar obrigatoriamente**, apresentar os resultados e aprendizados ao usuário e aguardar aprovação explícita antes de iniciar a próxima etapa.
