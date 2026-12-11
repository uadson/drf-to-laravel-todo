"""Roteamento raiz do projeto Django DRF TODO.

Equivalente pedagógico no Laravel: `routes/web.php` e `routes/api.php`.
"""

from __future__ import annotations

from django.contrib import admin
from django.urls import path

from config.views import health_check

urlpatterns = [
    path("admin/", admin.site.urls),
    path("api/v1/health", health_check, name="api-health"),
]
