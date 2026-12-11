"""Gerenciador customizado para criação de usuários autenticados por e-mail."""

from __future__ import annotations

from typing import TYPE_CHECKING, Any

from django.contrib.auth.base_user import BaseUserManager

if TYPE_CHECKING:
    from accounts.models import CustomUser


class CustomUserManager(BaseUserManager["CustomUser"]):
    """Manager responsável por normalizar e-mails e criar usuários e superusuários."""

    def create_user(
        self,
        email: str,
        name: str,
        password: str | None = None,
        **extra_fields: Any,
    ) -> CustomUser:
        """Cria e persiste um usuário padrão autenticado por e-mail.

        Args:
            email: Endereço de e-mail único do usuário.
            name: Nome de exibição do usuário.
            password: Senha em texto plano a ser convertida em hash seguro.
            **extra_fields: Atributos adicionais opcionais do modelo.

        Returns:
            Instância persistida de `CustomUser`.

        Raises:
            ValueError: Quando `email` ou `name` forem vazios.
        """
        normalized_email = self.normalize_email(email).strip().lower()
        clean_name = name.strip()
        if not normalized_email:
            raise ValueError("O campo e-mail é obrigatório.")
        if not clean_name:
            raise ValueError("O campo nome é obrigatório.")

        user = self.model(email=normalized_email, name=clean_name, **extra_fields)
        user.set_password(password)
        user.save(using=self._db)
        return user

    def create_superuser(
        self,
        email: str,
        name: str,
        password: str | None = None,
        **extra_fields: Any,
    ) -> CustomUser:
        """Cria e persiste um superusuário administrativo.

        Args:
            email: Endereço de e-mail do superusuário.
            name: Nome do superusuário.
            password: Senha do superusuário.
            **extra_fields: Atributos extras opcionais.

        Returns:
            Instância persistida de `CustomUser` com privilégios de superusuário.
        """
        extra_fields.setdefault("is_staff", True)
        extra_fields.setdefault("is_superuser", True)
        extra_fields.setdefault("is_active", True)

        if extra_fields.get("is_staff") is not True:
            raise ValueError("Superusuário precisa ter is_staff=True.")
        if extra_fields.get("is_superuser") is not True:
            raise ValueError("Superusuário precisa ter is_superuser=True.")

        return self.create_user(email=email, name=name, password=password, **extra_fields)
