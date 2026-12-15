# Especificação: Aplicação TODO com Paridade REST (DRF, Laravel & Slim 4)

- **ID:** FEAT-001
- **Status:** APPROVED
- **Responsável:** Uadson Feitosa
- **Última atualização:** 2026-12-15

## 1. Objetivo

Especificar uma aplicação completa de lista de tarefas (TODO) com autenticação por token, categorias, filtros, busca, ordenação, paginação e interface web com Alpine.js + Bootstrap 5, garantindo **paridade absoluta de contrato HTTP/JSON** entre três implementações independentes: **Django REST Framework (`apps/drf-todo`)**, **Laravel (`apps/laravel-todo`)** e **Slim 4 (`apps/slim-todo`)**.

## 2. Escopo

### Incluído

- Endpoint de verificação de saúde (`GET /api/v1/health`).
- Autenticação por token opaco (`Bearer`): registro, login por e-mail/senha, consulta do perfil autenticado e logout com revogação.
- CRUD completo de categorias (`Category`) isoladas por usuário, com cor hexadecimal e contagem de tarefas associadas.
- CRUD completo de tarefas (`Task`) isoladas por usuário, com título, descrição, status, prioridade, data limite, categoria opcional (`category_id`), e controle automático de `completed_at`.
- Filtros combinados (`status`, `priority`, `category`, `category=none`), busca textual (`search`), ordenação por whitelist (`ordering`) e paginação (`page`, `per_page`).
- Interface web interativa em Alpine.js + Bootstrap 5 servida por Django Templates (DRF), Blade (Laravel) e Twig (Slim 4), consumindo `/api/v1/*`.

### Fora do escopo

- Compartilhamento de tarefas entre múltiplos usuários ou permissões por equipe.
- Anexos de arquivos, comentários, notificações por e-mail ou webhooks.
- Recuperação de senha por e-mail e autenticação OAuth2/social.
- Sincronização de banco de dados entre `drf_todo`, `laravel_todo` e `slim_todo`.

## 3. Atores e histórias

- **Visitante não autenticado:** Como visitante, quero criar uma conta ou autenticar-me com e-mail e senha, para obter um token de acesso pessoal e gerenciar minhas tarefas.
- **Usuário autenticado:** Como usuário autenticado, quero organizar minhas tarefas em categorias coloridas, definir prioridade, status e data limite, além de filtrar, buscar e ordenar minhas pendências, para acompanhar meu trabalho com clareza em qualquer uma das duas stacks.
- **Desenvolvedor Python em aprendizado:** Como desenvolvedor Python/DRF, quero consultar e testar endpoints idênticos no Laravel e no Slim 4, para compreender na prática a tradução de conceitos entre Python e PHP (tanto full-stack quanto micro-framework).

## 4. Requisitos funcionais

- **FR-001:** O sistema deve expor `GET /api/v1/health` publicamente, retornando HTTP `200` com `{"status": "ok", "framework": "<drf|laravel|slim>"}` conforme a aplicação consultada.
- **FR-002:** O sistema deve permitir o cadastro de usuário via `POST /api/v1/auth/register` (`name`, `email`, `password`, `password_confirmation`), retornando HTTP `201` com `user` (`id`, `name`, `email`) e `token`.
- **FR-003:** O sistema deve autenticar usuários existentes via `POST /api/v1/auth/login` (`email`, `password`), retornando HTTP `200` com `user` e `token`, ou HTTP `401` quando as credenciais forem inválidas.
- **FR-004:** O sistema deve retornar os dados do usuário autenticado (`id`, `name`, `email`) em `GET /api/v1/auth/me` com HTTP `200`.
- **FR-005:** O sistema deve revogar o token utilizado na requisição em `POST /api/v1/auth/logout`, retornando HTTP `204 No Content`, invalidando chamadas subsequentes com o mesmo token.
- **FR-006:** O sistema deve prover CRUD completo de categorias em `/api/v1/categories` e `/api/v1/categories/{id}` (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`), incluindo o campo somente leitura `tasks_count`.
- **FR-007:** O sistema deve permitir criar tarefas via `POST /api/v1/tasks` para o usuário autenticado, com vínculo opcional a uma categoria própria (`category_id`).
- **FR-008:** O sistema deve listar tarefas do usuário autenticado em `GET /api/v1/tasks` de forma paginada (`items` + `meta`), trazendo `category_id` e objeto resumido `category` (`{id, name, color}` ou `null`).
- **FR-009:** O sistema deve permitir visualizar (`GET`), atualizar integralmente (`PUT`), atualizar parcialmente (`PATCH`) e excluir (`DELETE`) uma tarefa própria em `/api/v1/tasks/{id}`.
- **FR-010:** O sistema deve gerenciar `completed_at` automaticamente no servidor: preencher com timestamp UTC atual ao transicionar para `status = "done"`, preservar se já concluída, e limpar (`null`) ao transicionar de `"done"` para `"pending"` ou `"in_progress"`.
- **FR-011:** O endpoint `GET /api/v1/tasks` deve suportar filtros combináveis (AND) por `status`, `priority` e `category` (ID numérico da categoria ou `"none"` para tarefas sem categoria).
- **FR-012:** O endpoint `GET /api/v1/tasks` deve suportar busca textual case-insensitive via parâmetro `search`, buscando correspondência parcial nos campos `title` e `description`.
- **FR-013:** O endpoint `GET /api/v1/tasks` deve suportar ordenação via parâmetro `ordering` (padrão `-created_at`) e paginação via `page` (padrão `1`) e `per_page` (padrão `10`, mínimo `1`, máximo `50`).
- **FR-014:** As três aplicações devem servir a página inicial (`/`) utilizando seu template engine nativo/idiomático (`Django Templates`, `Blade` e `Twig`), entregando a mesma interface interativa com Alpine.js + Bootstrap 5 integrada a `/api/v1/*`.
- **FR-015:** As três APIs devem obedecer integralmente ao contrato definido em `specs/features/001-todo-app/api-contract.md`, sem trailing slash nas rotas `/api/v1/*`, sem wrapper `data` em objeto único e com formato unificado de paginação e erro `422`.

## 5. Requisitos não funcionais

- **NFR-001 (Segurança e isolamento):** Todas as rotas de categorias, tarefas, `/auth/me` e `/auth/logout` exigem `Authorization: Bearer <token>`; tentativas de acesso a recursos de outro usuário devem retornar `404 Not Found` (anti-IDOR).
- **NFR-002 (Segurança de credenciais):** Senhas devem ser armazenadas exclusivamente com hash criptográfico forte (`PBKDF2`/`Argon2` no Django; `Bcrypt`/`Argon2` no Laravel e no Slim via `password_hash()`) e nunca retornadas em respostas JSON.
- **NFR-003 (Desempenho de consultas):** Listagens de tarefas devem evitar o problema N+1 carregando a categoria relacionada em consulta otimizada (`select_related('category')` no DRF, `with('category')` no Laravel e `LEFT JOIN categories` no PDO do Slim), e listagens de categorias devem usar agregação em banco (`annotate(Count(...))`, `withCount('tasks')` e `LEFT JOIN` + `COUNT(tasks.id)`).
- **NFR-004 (Consistência temporal):** Todos os campos `created_at`, `updated_at` e `completed_at` devem ser serializados no padrão ISO-8601 UTC (`YYYY-MM-DDTHH:MM:SSZ`), e `due_date` no formato `YYYY-MM-DD`.
- **NFR-005 (Testabilidade / TDD):** Cada requisito funcional e regra de negócio deve possuir testes automatizados escritos antes da implementação em `pytest` (`apps/drf-todo`) e `PHPUnit` (`apps/laravel-todo` e `apps/slim-todo`).
- **NFR-006 (Reprodutibilidade):** As três aplicações devem subir em ambiente local via Docker Compose (`/infra/docker/docker-compose.yml`) conectadas a bancos isolados no PostgreSQL 16 (`drf_todo`, `laravel_todo` e `slim_todo`).

## 6. Regras de negócio

- **BR-001:** O campo `email` é único em toda a base de usuários (normalizado em minúsculas/sem espaços nas extremidades) e atua como identificador de login.
- **BR-002:** Na criação de conta, `password` deve ter no mínimo 8 caracteres e coincidir exatamente com `password_confirmation`.
- **BR-003:** O nome da categoria (`name`, máx. 80 caracteres) é obrigatório e único por usuário (comparação case-insensitive recomendada; usuários distintos podem ter categorias com o mesmo nome).
- **BR-004:** A cor da categoria (`color`) deve respeitar o padrão hexadecimal `#RRGGBB`, assumindo `#6c757d` quando omitida.
- **BR-005:** Ao associar `category_id` a uma tarefa (criação ou edição), a categoria deve existir e pertencer ao mesmo usuário autenticado; caso contrário, a API deve rejeitar com HTTP `422`.
- **BR-006:** Ao excluir uma categoria que possua tarefas vinculadas, as tarefas **não** são excluídas; seu campo `category_id` deve ser definido como `null` (`ON DELETE SET NULL`).
- **BR-007:** Valores válidos fixos:
  - `status`: `pending` (padrão), `in_progress`, `done`;
  - `priority`: `low`, `medium` (padrão), `high`;
  - `ordering` (whitelist): `created_at`, `-created_at` (padrão), `due_date`, `-due_date`, `priority`, `-priority`, `title`, `-title`.

## 7. Critérios de aceitação

- **AC-001:** Dado o serviço em execução, quando um cliente envia `GET /api/v1/health`, então recebe HTTP `200` com `{"status": "ok", "framework": "<drf|laravel|slim>"}`.
- **AC-002:** Dado um visitante com `name`, `email` único e senhas coincidentes (>= 8 chars), quando envia `POST /api/v1/auth/register`, então recebe HTTP `201` com `user` e `token` válido.
- **AC-003:** Dado um usuário cadastrado, quando envia `POST /api/v1/auth/login` com credenciais válidas, então recebe HTTP `200` com `user` e `token`; com senha inválida, recebe HTTP `401`.
- **AC-004:** Dado um token Bearer válido, quando o usuário chama `GET /api/v1/auth/me`, então recebe HTTP `200` com `{id, name, email}`; sem token, recebe HTTP `401`.
- **AC-005:** Dado um token Bearer válido, quando o usuário chama `POST /api/v1/auth/logout`, então recebe HTTP `204` e chamadas posteriores com aquele token retornam HTTP `401`.
- **AC-006:** Dado um usuário autenticado, quando cria, lista, atualiza e exclui categorias próprias, então todas as operações respeitam o contrato, impedem nome duplicado para o mesmo usuário (`422`) e atualizam `tasks_count`.
- **AC-007:** Dado um usuário autenticado, quando cria uma tarefa com título válido e `category_id` própria ou `null`, então recebe HTTP `201` com valores padrão (`status="pending"`, `priority="medium"`, `completed_at=null`) e objeto `category`.
- **AC-008:** Dado um usuário com múltiplas tarefas, quando acessa `GET /api/v1/tasks`, então recebe HTTP `200` com `items` e `meta` contendo apenas suas tarefas.
- **AC-009:** Dado um usuário A e uma tarefa ou categoria do usuário B, quando o usuário A envia `GET`, `PUT`, `PATCH` ou `DELETE` para o ID do usuário B, então recebe HTTP `404` sem vazar dados.
- **AC-010:** Dado uma tarefa em `pending`, quando é atualizada via `PATCH` para `status="done"`, então `completed_at` é preenchido automaticamente em UTC; quando volta para `in_progress` ou `pending`, `completed_at` volta a `null`.
- **AC-011:** Dado tarefas com diferentes status, prioridades e categorias, quando o cliente envia `GET /api/v1/tasks?status=pending&priority=high&category=none`, então recebe apenas as tarefas que satisfazem todos os critérios combinados.
- **AC-012:** Dado tarefas com textos distintos, quando o cliente envia `GET /api/v1/tasks?search=docker`, então recebe tarefas cujo `title` ou `description` contenham `"docker"` (ignorando maiúsculas/minúsculas).
- **AC-013:** Dado `GET /api/v1/tasks?ordering=due_date&page=2&per_page=5`, então os resultados vêm ordenados por `due_date` ascendente e `meta` reflete `current_page=2`, `per_page=5`, `total` e `last_page`; se `ordering` for inválido, retorna HTTP `422`.
- **AC-014:** Dado o navegador acessando `GET /` nas três aplicações (`:8100`, `:8101`, `:8102`), então a página Bootstrap 5 + Alpine.js carrega e permite registrar/logar, gerenciar categorias/tarefas e filtrar dados via `/api/v1/*`.
- **AC-015:** Dado a mesma sequência de requisições enviada para `:8100` (DRF), `:8101` (Laravel) e `:8102` (Slim 4), então os códigos HTTP, chaves JSON, formatos de data e mensagens de erro estruturadas (`422`) são idênticos.

## 8. Casos de erro e limites

- **Payload inválido / campos faltantes / enum inválido / `category_id` de outro usuário:** HTTP `422` com `{"message": "Os dados fornecidos são inválidos.", "errors": {"<campo>": ["<mensagem>"]}}`.
- **Token ausente, malformado, inválido ou revogado:** HTTP `401` com `{"message": "Não autenticado."}`.
- **Recurso inexistente ou pertencente a outro usuário:** HTTP `404` com `{"message": "Recurso não encontrado."}`.
- **Exclusão de categoria em uso:** não falha; aplica `SET NULL` nas tarefas vinculadas (`BR-006`).
- **Parâmetro `per_page` fora do intervalo `1..50`:** limitado/validado retornando HTTP `422` quando inválido (`< 1` ou `> 50` ou não inteiro).
- **Limites de campo:** `user.name` máx. 120 chars; `category.name` máx. 80 chars; `task.title` máx. 150 chars.

## 9. Dependências e restrições

- Contrato completo detalhado em `specs/features/001-todo-app/api-contract.md`.
- Infraestrutura Docker Compose + PostgreSQL 16 (a ser implementada na Etapa 3).
- PHP e Composer executados exclusivamente via container Docker.

## 10. Questões em aberto

- Nenhuma questão bloqueante em aberto na Etapa 2.
