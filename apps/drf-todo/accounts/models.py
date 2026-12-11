"""Modelos do aplicativo `accounts`."""

from __future__ import annotations

from django.contrib.auth.models import AbstractBaseUser, PermissionsMixin
from django.db import models

from accounts.managers import CustomUserManager


class CustomUser(AbstractBaseUser, PermissionsMixin):
    """Usuário do sistema autenticado por e-mail para paridade com o Laravel.

    Equivalente pedagógico no Laravel: `App\\Models\\User` (tabela `users`).
    """

    name = models.CharField("nome", max_length=120)
    email = models.EmailField("e-mail", max_length=255, unique=True)
    is_active = models.BooleanField("ativo", default=True)
    is_staff = models.BooleanField("equipe", default=False)
    created_at = models.DateTimeField("criado em", auto_now_add=True)
    updated_at = models.DateTimeField("atualizado em", auto_now=True)

    objects = CustomUserManager()

    USERNAME_FIELD = "email"
    REQUIRED_FIELDS = ["name"]

    class Meta:
        db_table = "users"
        verbose_name = "usuário"
        verbose_name_plural = "usuários"
        ordering = ["id"]

    def __str__(self) -> str:
        """Retorna representação legível do usuário."""
        return f"{self.name} <{self.email}>"
