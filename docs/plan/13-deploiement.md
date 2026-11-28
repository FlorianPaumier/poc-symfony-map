# 13 — Déploiement (Laravel Cloud)

> Point à vérifier en premier : Laravel Cloud est conçu pour les applications Laravel. L'application étant Symfony, vérifier si la plateforme accepte un projet PHP non Laravel (build, commandes, workers) avant d'investir. Sinon, repli : PaaS PHP (par ex. Upsun) ou conteneur Docker ailleurs. L'image et le code restent les mêmes.

- [ ] Vérifier la compatibilité Symfony et l'extension PostGIS sur la base managée.
- [ ] Configurer l'application : build (`composer install --no-dev`, `asset-map:compile`), commande de démarrage.
- [ ] Base PostgreSQL avec PostGIS ; variables d'environnement et secrets.
- [ ] Cache/files : Valkey ou Redis géré.
- [ ] Stockage objet pour S3.
- [ ] Worker `messenger:consume imports exports default` et scheduler (processus séparés).
- [ ] Migrations avant chaque déploiement (`doctrine:migrations:migrate`).
- [ ] GDAL disponible (`gdal-bin`) ; sinon image worker dédiée.
- [ ] Environnements staging et production ; promotion manuelle du même build.
- [ ] Domaine et HTTPS.
- [ ] Sauvegardes et test de restauration.
