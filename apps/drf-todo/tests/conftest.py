"""Fixtures compartilhadas para os testes em pytest."""

from __future__ import annotations

import pytest
from rest_framework.test import APIClient


@pytest.fixture
def api_client() -> APIClient:
    """Fornece um cliente HTTP do DRF isolado por teste."""
    return APIClient()
