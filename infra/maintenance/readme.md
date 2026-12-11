# Manutenção Docker (`infra/maintenance`)

Este diretório reúne os scripts e units `systemd` para manutenção periódica e segura de containers, imagens órfãs (*dangling*) e cache de build no host Linux.

## Arquivos

- `docker-cleanup.sh`: executa `container prune`, `image prune` (somente *dangling*) e `builder prune` (`until=168h`). **Nunca** executa `volume prune`, preservando os dados do PostgreSQL (`postgres_data`).
- `docker-cleanup.service`: serviço `systemd` (`Type=oneshot`) que invoca `docker-cleanup.sh`.
- `docker-cleanup.timer`: timer `systemd` semanal (`OnCalendar=weekly`, `Persistent=true`).

## Instalação no host (opcional)

```bash
sudo install -m 0755 infra/maintenance/docker-cleanup.sh /usr/local/bin/docker-cleanup.sh
sudo cp infra/maintenance/docker-cleanup.service /etc/systemd/system/
sudo cp infra/maintenance/docker-cleanup.timer /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable --now docker-cleanup.timer
```

## Verificação

```bash
systemctl list-timers --all | grep docker-cleanup
journalctl -u docker-cleanup.service -n 50 --no-pager
```
