#!/usr/bin/env bash
set -euo pipefail

# Remove apenas containers parados, imagens órfãs (dangling) e cache de build antigo.
# Não remove volumes para preservar os bancos PostgreSQL locais.
echo "[docker-cleanup] Removendo containers parados..."
docker container prune -f

echo "[docker-cleanup] Removendo imagens dangling..."
docker image prune -f

echo "[docker-cleanup] Removendo cache de build com mais de 7 dias (168h)..."
docker builder prune -f --filter "until=168h"

echo "[docker-cleanup] Limpeza concluída com segurança."
