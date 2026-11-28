# 01 — Assainir le POC

Objectif : un POC propre, testé, sur lequel bâtir.

- [ ] Installer PHPUnit et configurer une base de test PostGIS (`compose` + `.env.test`).
- [ ] Test de caractérisation (red/green) de l'existant : lecture et création d'un `Point`.
- [ ] Corriger le conflit de port d'Adminer dans `compose.override.yaml`.
- [ ] Valider les points (contraintes sur latitude/longitude) : un test par règle, puis le code.
- [ ] Paginer les lectures : test du cas d'usage `ListPoints(page, taille)`, puis le repository.
- [ ] Sortir les secrets du `.env` versionné (`.env.local`, secrets Symfony) ; test de démarrage sans secret en dur.
- [ ] Créer la branche `update/symfony-7.4-lts` pour l'étape suivante.

Critère de fin : suite verte en local, aucun secret versionné.
