# Modelo de ameaças (`drf-to-laravel-todo`)

## Ativos

- Credenciais de usuários (e-mail, senha com hash `PBKDF2/Argon2` ou `Bcrypt`).
- Tokens de autenticação da API (`authtoken_token` no DRF; `personal_access_tokens` no Laravel Sanctum).
- Dados privados de negócio: categorias (`Category`) e tarefas (`Task`) pertencentes a cada usuário.

## Fronteiras de confiança

1. **Navegador (Alpine.js) → API REST (`/api/v1/*`):** dados de entrada não confiáveis enviados via JSON e cabeçalho `Authorization`.
2. **Backend (Django/Laravel) → PostgreSQL:** consultas parametrizadas via ORM (Django ORM / Eloquent).
3. **Backend → Templates HTML (Django Templates / Blade):** renderização segura evitando XSS.

## Ameaças relevantes

| Ameaça | Impacto | Vetor provável |
|---|---|---|
| **IDOR (Broken Object Level Authorization)** | Usuário A lê, altera ou apaga tarefa/categoria do Usuário B | Envio de ID pertencente a outro usuário em `/api/v1/tasks/{id}` ou vínculo de tarefa a categoria de outro usuário |
| **Mass Assignment** | Escalação ou alteração indevida de campos internos (`user_id`, `id`) | Envio de campos extras no JSON (`POST`/`PATCH`/`PUT`) |
| **Vazamento ou reutilização de token** | Acesso não autorizado contínuo | Token sem revogação no logout, ou registro de token em logs/repositório |
| **XSS no frontend Alpine.js** | Execução de script malicioso no navegador | Uso de `x-html` ou interpolação insegura com título/descrição da tarefa |
| **SQL Injection** | Leitura/alteração indevida no banco | Concatenação manual de filtros/busca em SQL bruto |

## Mitigações

- **Isolamento por usuário (Ownership):** filtrar `queryset` por `request.user` no DRF e validar via `Policy` + relacionamento `$request->user()->...` no Laravel; validar também que `category_id` pertence ao mesmo usuário.
- **Proteção contra Mass Assignment:** declarar `fields` explícitos nos `ModelSerializer`s e `$fillable` + `$request->validated()` nos Models/`FormRequest`s.
- **Gestão de Tokens:** revogar o token no endpoint de logout e nunca logar cabeçalhos `Authorization`.
- **Prevenção de XSS:** usar `x-text` no Alpine.js e autoescape padrão (`{{ }}`) em Django Templates e Blade.
- **Prevenção de SQLi:** usar exclusivamente APIs parametrizadas de ORM (`filter`/`icontains` no Django; `where`/`ILIKE` com bindings no Laravel), validando campos permitidos de ordenação via whitelist.

## Riscos aceitos e responsáveis

- Por ser um ambiente pedagógico local, HTTPS/TLS e rate-limiting distribuído não serão ativados por padrão no compose de desenvolvimento (documentado como limitação conhecida para eventual uso em produção).
- **Responsável:** mantenedor do projeto (Uadson Feitosa).
