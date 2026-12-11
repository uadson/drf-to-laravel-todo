"""Configuração do aplicativo `todos`."""

from __future__ import annotations

from django.apps import AppConfig


class TodosConfig(AppConfig):
    """Metadados do aplicativo de tarefas."""

    default_auto_field = "django.db.models.BigAutoField"
    name = "todos"
    verbose_name = "Tarefas e Categorias"
