"""Testes de unidade e persistência para os modelos `Category` e `Task` (TDD)."""

from __future__ import annotations

from datetime import date, timedelta

import pytest
from django.contrib.auth import get_user_model
from django.db import IntegrityError
from django.utils import timezone

from todos.models import Category, Task, TaskPriority, TaskStatus

User = get_user_model()


@pytest.mark.django_db
def test_category_usa_cor_padrao_e_exige_unicidade_case_insensitive_por_usuario() -> None:
    """Garante default `#6c757d`, unicidade case-insensitive por usuário e isolamento."""
    user_a = User.objects.create_user(
        email="alice@exemplo.com",
        name="Alice",
        password="Password123!",
    )
    user_b = User.objects.create_user(
        email="bob@exemplo.com",
        name="Bob",
        password="Password123!",
    )

    cat_a = Category.objects.create(user=user_a, name="Trabalho")
    assert cat_a.color == "#6c757d"

    # Outro usuário pode ter categoria com o mesmo nome.
    cat_b = Category.objects.create(user=user_b, name="trabalho", color="#0d6efd")
    assert cat_b.id != cat_a.id

    # Mesmo usuário não pode duplicar nome ignorando maiúsculas/minúsculas.
    with pytest.raises(IntegrityError):
        Category.objects.create(user=user_a, name="trabalho")


@pytest.mark.django_db
def test_category_with_tasks_count_retorna_contagem_agregada() -> None:
    """Garante que `with_tasks_count()` contabiliza tarefas sem contar categorias alheias."""
    user = User.objects.create_user(
        email="carol@exemplo.com",
        name="Carol",
        password="Password123!",
    )
    cat_1 = Category.objects.create(user=user, name="Estudos")
    cat_2 = Category.objects.create(user=user, name="Casa")

    Task.objects.create(user=user, category=cat_1, title="Ler docs DRF")
    Task.objects.create(user=user, category=cat_1, title="Ler docs Laravel")

    contagens = {
        cat.name: cat.tasks_count
        for cat in Category.objects.for_user(user).with_tasks_count()
    }
    assert contagens == {"Casa": 0, "Estudos": 2}
    assert cat_2.id is not None


@pytest.mark.django_db
def test_task_defaults_e_on_delete_set_null_ao_excluir_categoria() -> None:
    """Garante defaults da tarefa e que excluir categoria mantém a tarefa com category=None."""
    user = User.objects.create_user(
        email="dan@exemplo.com",
        name="Dan",
        password="Password123!",
    )
    category = Category.objects.create(user=user, name="Temporária")
    task = Task.objects.create(user=user, category=category, title="Tarefa vinculada")

    assert task.description == ""
    assert task.status == TaskStatus.PENDING
    assert task.priority == TaskPriority.MEDIUM
    assert task.due_date is None
    assert task.completed_at is None

    category.delete()
    task.refresh_from_db()

    assert task.category is None
    assert Task.objects.filter(id=task.id).exists()


@pytest.mark.django_db
def test_task_gerencia_completed_at_automaticamente_nas_transicoes() -> None:
    """Garante preenchimento, preservação e limpeza de `completed_at` conforme FR-010."""
    user = User.objects.create_user(
        email="eva@exemplo.com",
        name="Eva",
        password="Password123!",
    )

    # 1. Criada já concluída -> preenche completed_at automaticamente.
    done_on_create = Task.objects.create(
        user=user,
        title="Já concluída",
        status=TaskStatus.DONE,
    )
    assert done_on_create.completed_at is not None

    # 2. Criada pendente -> transiciona para done -> preenche completed_at.
    task = Task.objects.create(user=user, title="Fluxo completo")
    assert task.completed_at is None

    task.status = TaskStatus.DONE
    task.save()
    task.refresh_from_db()
    assert task.completed_at is not None

    # 3. Edita título mantendo status done -> preserva timestamp original.
    original_completed_at = task.completed_at - timedelta(hours=2)
    Task.objects.filter(id=task.id).update(completed_at=original_completed_at)
    task.refresh_from_db()
    task.title = "Fluxo completo atualizado"
    task.save()
    task.refresh_from_db()
    assert task.completed_at == original_completed_at
    assert timezone.is_aware(task.completed_at)

    # 4. Volta de done para pending -> limpa completed_at.
    task.status = TaskStatus.PENDING
    task.save()
    task.refresh_from_db()
    assert task.completed_at is None


@pytest.mark.django_db
def test_task_queryset_filtros_busca_e_ordenacao_semantica_de_prioridade() -> None:
    """Garante filtros combinados, busca case-insensitive e ordenação low < medium < high."""
    user = User.objects.create_user(
        email="frank@exemplo.com",
        name="Frank",
        password="Password123!",
    )
    other = User.objects.create_user(
        email="grace@exemplo.com",
        name="Grace",
        password="Password123!",
    )
    cat_backend = Category.objects.create(user=user, name="Backend")

    t_low = Task.objects.create(
        user=user,
        category=cat_backend,
        title="Configurar Docker",
        description="Ambiente local",
        status=TaskStatus.PENDING,
        priority=TaskPriority.LOW,
        due_date=date(2026, 12, 30),
    )
    t_high = Task.objects.create(
        user=user,
        category=None,
        title="Estudar Eloquent",
        description="Comparar com docker compose",
        status=TaskStatus.PENDING,
        priority=TaskPriority.HIGH,
        due_date=date(2026, 12, 20),
    )
    t_med = Task.objects.create(
        user=user,
        category=cat_backend,
        title="Criar migrations",
        description="Phinx e Django",
        status=TaskStatus.IN_PROGRESS,
        priority=TaskPriority.MEDIUM,
        due_date=date(2026, 12, 25),
    )
    Task.objects.create(user=other, title="Docker de outro usuário")

    # Filtro por usuário + status + category=none
    sem_categoria = list(
        Task.objects.for_user(user).with_status(TaskStatus.PENDING).with_category("none")
    )
    assert sem_categoria == [t_high]

    # Filtro por categoria numérica + prioridade
    por_cat = list(
        Task.objects.for_user(user).with_category(cat_backend.id).with_priority(TaskPriority.LOW)
    )
    assert por_cat == [t_low]

    # Busca case-insensitive em title e description
    busca = list(Task.objects.for_user(user).search("DOCKER").order_by("id"))
    assert busca == [t_low, t_high]

    # Ordenação semântica de prioridade (não alfabética!)
    asc = list(Task.objects.for_user(user).order_by_contract("priority"))
    assert [t.priority for t in asc] == [
        TaskPriority.LOW,
        TaskPriority.MEDIUM,
        TaskPriority.HIGH,
    ]
    assert asc == [t_low, t_med, t_high]

    desc = list(Task.objects.for_user(user).order_by_contract("-priority"))
    assert desc == [t_high, t_med, t_low]
