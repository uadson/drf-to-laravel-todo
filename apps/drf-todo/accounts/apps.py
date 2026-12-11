"""Configuração do aplicativo `accounts`."""

from __future__ import annotations

from django.apps import AppConfig


class AccountsConfig(AppConfig):
    """Metadados do aplicativo de contas."""

    default_auto_field = "django.db.models.BigAutoField"
    name = "accounts"
    verbose_name = "Contas de Usuário"
