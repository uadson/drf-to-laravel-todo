"""Testes de contrato para o endpoint de saúde da API DRF (FR-001 / AC-001)."""

from __future__ import annotations

from rest_framework import status
from rest_framework.test import APIClient


def test_health_check_retorna_status_ok_e_framework_drf(api_client: APIClient) -> None:
    """Garante que GET /api/v1/health retorna 200 com identificação do DRF."""
    response = api_client.get("/api/v1/health")

    assert response.status_code == status.HTTP_200_OK
    assert response.json() == {"status": "ok", "framework": "drf"}
