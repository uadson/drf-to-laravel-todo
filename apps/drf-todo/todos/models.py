"""Modelos e QuerySets do aplicativo `todos`.

Equivalente pedagógico: Eloquent Models + Scopes (Laravel) e Repositórios PDO + Phinx (Slim 4).
"""

from __future__ import annotations

from django.conf import settings
from django.db import models
from django.db.models import Case, Count, IntegerField, Q, Value, When
from django.db.models.functions import Lower
from django.utils import timezone


class TaskStatus(models.TextChoices):
    """Estados permitidos para uma tarefa."""

    PENDING = "pending", "Pendente"
    IN_PROGRESS = "in_progress", "Em andamento"
    DONE = "done", "Concluída"


class TaskPriority(models.TextChoices):
    """Níveis de prioridade permitidos para uma tarefa."""

    LOW = "low", "Baixa"
    MEDIUM = "medium", "Média"
    HIGH = "high", "Alta"


class CategoryQuerySet(models.QuerySet["Category"]):
    """Consultas reutilizáveis para categorias."""

    def for_user(self, user: object) -> CategoryQuerySet:
        """Restringe categorias ao usuário proprietário."""
        return self.filter(user=user)

    def with_tasks_count(self) -> CategoryQuerySet:
        """Anota a contagem agregada de tarefas vinculadas sem consultas N+1."""
        return self.annotate(tasks_count=Count("tasks"))


class Category(models.Model):
    """Categoria de organização de tarefas pertencente a um usuário."""

    user = models.ForeignKey(
        settings.AUTH_USER_MODEL,
        on_delete=models.CASCADE,
        related_name="categories",
        verbose_name="usuário",
    )
    name = models.CharField("nome", max_length=80)
    color = models.CharField("cor", max_length=7, default="#6c757d")
    created_at = models.DateTimeField("criado em", auto_now_add=True)
    updated_at = models.DateTimeField("atualizado em", auto_now=True)

    objects = CategoryQuerySet.as_manager()

    class Meta:
        db_table = "categories"
        verbose_name = "categoria"
        verbose_name_plural = "categorias"
        ordering = ["name", "id"]
        constraints = [
            models.UniqueConstraint(
                Lower("name"),
                "user",
                name="uq_categories_user_lower_name",
            ),
        ]

    def __str__(self) -> str:
        """Retorna o nome da categoria."""
        return self.name


class TaskQuerySet(models.QuerySet["Task"]):
    """Consultas reutilizáveis para filtros, busca e ordenação de tarefas."""

    ALLOWED_ORDERINGS: tuple[str, ...] = (
        "created_at",
        "-created_at",
        "due_date",
        "-due_date",
        "priority",
        "-priority",
        "title",
        "-title",
    )

    def for_user(self, user: object) -> TaskQuerySet:
        """Restringe tarefas ao usuário proprietário carregando a categoria."""
        return self.filter(user=user).select_related("category")

    def with_status(self, status_value: str | None) -> TaskQuerySet:
        """Filtra tarefas pelo status informado, quando presente."""
        if not status_value:
            return self
        return self.filter(status=status_value)

    def with_priority(self, priority_value: str | None) -> TaskQuerySet:
        """Filtra tarefas pela prioridade informada, quando presente."""
        if not priority_value:
            return self
        return self.filter(priority=priority_value)

    def with_category(self, category_value: int | str | None) -> TaskQuerySet:
        """Filtra por ID de categoria ou pelo marcador `'none'` (sem categoria)."""
        if category_value is None or category_value == "":
            return self
        if str(category_value) == "none":
            return self.filter(category__isnull=True)
        return self.filter(category_id=int(category_value))

    def search(self, term: str | None) -> TaskQuerySet:
        """Busca case-insensitive nos campos `title` e `description`."""
        clean_term = (term or "").strip()
        if not clean_term:
            return self
        return self.filter(Q(title__icontains=clean_term) | Q(description__icontains=clean_term))

    def order_by_contract(self, ordering: str | None = None) -> TaskQuerySet:
        """Aplica ordenação controlada conforme whitelist do contrato REST."""
        selected = ordering or "-created_at"
        if selected not in self.ALLOWED_ORDERINGS:
            raise ValueError(f"Ordenação inválida: {selected}")

        if selected in {"priority", "-priority"}:
            qs = self.annotate(
                priority_rank=Case(
                    When(priority=TaskPriority.LOW, then=Value(1)),
                    When(priority=TaskPriority.MEDIUM, then=Value(2)),
                    When(priority=TaskPriority.HIGH, then=Value(3)),
                    default=Value(2),
                    output_field=IntegerField(),
                )
            )
            order_field = "-priority_rank" if selected.startswith("-") else "priority_rank"
            return qs.order_by(order_field, "-id")

        return self.order_by(selected, "-id")


class Task(models.Model):
    """Tarefa TODO pertencente a um usuário e opcionalmente associada a uma categoria."""

    user = models.ForeignKey(
        settings.AUTH_USER_MODEL,
        on_delete=models.CASCADE,
        related_name="tasks",
        verbose_name="usuário",
    )
    category = models.ForeignKey(
        Category,
        on_delete=models.SET_NULL,
        null=True,
        blank=True,
        related_name="tasks",
        verbose_name="categoria",
    )
    title = models.CharField("título", max_length=150)
    description = models.TextField("descrição", blank=True, default="")
    status = models.CharField(
        "status",
        max_length=20,
        choices=TaskStatus.choices,
        default=TaskStatus.PENDING,
    )
    priority = models.CharField(
        "prioridade",
        max_length=10,
        choices=TaskPriority.choices,
        default=TaskPriority.MEDIUM,
    )
    due_date = models.DateField("data limite", null=True, blank=True)
    completed_at = models.DateTimeField("concluída em", null=True, blank=True)
    created_at = models.DateTimeField("criado em", auto_now_add=True)
    updated_at = models.DateTimeField("atualizado em", auto_now=True)

    objects = TaskQuerySet.as_manager()

    class Meta:
        db_table = "tasks"
        verbose_name = "tarefa"
        verbose_name_plural = "tarefas"
        ordering = ["-created_at", "-id"]
        indexes = [
            models.Index(fields=["user", "status"], name="idx_tasks_user_status"),
            models.Index(fields=["user", "priority"], name="idx_tasks_user_priority"),
            models.Index(fields=["user", "due_date"], name="idx_tasks_user_due_date"),
            models.Index(fields=["user", "created_at"], name="idx_tasks_user_created_at"),
        ]

    def save(self, *args: object, **kwargs: object) -> None:
        """Persiste a tarefa mantendo `completed_at` sincronizado com `status` (FR-010)."""
        if self.status == TaskStatus.DONE:
            if self.completed_at is None:
                self.completed_at = timezone.now()
        else:
            self.completed_at = None
        super().save(*args, **kwargs)

    def __str__(self) -> str:
        """Retorna o título da tarefa."""
        return self.title
