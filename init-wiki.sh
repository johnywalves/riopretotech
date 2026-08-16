#!/bin/bash
# Aguarda MediaWiki estar pronto e cria usuário admin

echo "Aguardando MediaWiki..."
until docker compose exec mediawiki php maintenance/version.php > /dev/null 2>&1; do
  sleep 3
done

echo "Criando usuário admin..."
docker compose exec mediawiki php maintenance/createAndPromote.php \
  --username "${MW_ADMIN_USER}" \
  --password "${MW_ADMIN_PASSWORD}" \
  --email "${MW_ADMIN_EMAIL}" \
  --sysop

echo "Pronto!"
