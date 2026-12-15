"""Registro de modelos do app `todos` no Django Admin."""

from __future__ import annotations

from django.contrib import admin

from todos.models import Category, Task


@admin.register(Category)
class CategoryAdmin(admin.ModelAdmin):
    """Configuração administrativa para `Category`."""

    list_display = ("id", "name", "color", "user", "created_at")
    search_fields = ("name", "user__email")
    list_filter = ("created_at",)


@admin.register(Task)
class TaskAdmin(admin.ModelAdmin):
    """Configuração administrativa para `Task`."""

    list_display = ("id", "title", "status", "priority", "category", "user", "due_date")
    search_fields = ("title", "description", "user__email")
    list_filter = ("status", "priority", "due_date")
