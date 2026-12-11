"""Views de infraestrutura e saúde da API DRF TODO."""

from __future__ import annotations

from rest_framework import status
from rest_framework.decorators import api_view, permission_classes
from rest_framework.permissions import AllowAny
from rest_framework.request import Request
from rest_framework.response import Response


@api_view(["GET"])
@permission_classes([AllowAny])
def health_check(request: Request) -> Response:
    """Retorna o status de disponibilidade da API DRF.

    Args:
        request: Requisição HTTP recebida pelo endpoint de saúde.

    Returns:
        Resposta JSON com `status` e identificação do framework `drf`.
    """
    return Response({"status": "ok", "framework": "drf"}, status=status.HTTP_200_OK)
