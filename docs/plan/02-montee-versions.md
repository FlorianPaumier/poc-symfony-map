# 02 — Montée de versions

Objectif : Symfony 7.4 LTS, DBAL 4, ORM 3.7, PHP cible. Nécessite un accès à Packagist.

- [ ] Vérifier que l'image FrankenPHP existe pour PHP 8.6 et que redis/apcu compilent ; sinon rester en PHP 8.5.
- [ ] Mettre à jour `composer.json` : `symfony/*` 7.4, `doctrine/dbal` ^4, `doctrine/orm` ^3.7, `jsor/doctrine-postgis` ^2.4.
- [ ] Lancer la suite de tests avant de toucher au code (red attendu) ; corriger jusqu'au vert.
- [ ] Traiter les dépréciations (`SYMFONY_DEPRECATIONS_HELPER`).
- [ ] Enregistrer le middleware jsor et `ORMSchemaEventListener` (voir doc jsor pour Symfony).
- [ ] Mettre à jour le `Dockerfile` et la version de PostgreSQL/PostGIS dans `compose.yaml` (19 + 3.7, repli 18 + 3.6).
- [ ] Vérifier que les migrations passent sur une base vide.

Critère de fin : suite verte sur Symfony 7.4 / DBAL 4.
