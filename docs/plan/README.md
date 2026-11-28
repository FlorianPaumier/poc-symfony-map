# Plan de la plateforme SIG — étapes

Une étape = un fichier. Chaque fichier liste les tâches à cocher pour atteindre l'objectif de l'étape.
Source : doc « Plateforme SIG — Plan global (front, back, déploiement) ».

| # | Étape | Fichier |
|---|-------|---------|
| 00 | Méthode de travail (TDD, architecture) | [00-methode.md](00-methode.md) |
| 01 | Assainir le POC | [01-assainir-poc.md](01-assainir-poc.md) |
| 02 | Montée de versions | [02-montee-versions.md](02-montee-versions.md) |
| 03 | Fonctions PostGIS manquantes (plan A) | [03-fonctions-postgis.md](03-fonctions-postgis.md) |
| 04 | Assets : AssetMapper + Tailwind | [04-assets.md](04-assets.md) |
| 05 | Modules et frontières (Deptrac) | [05-modules.md](05-modules.md) |
| 06 | Modèle de données et multi-tenant | [06-donnees-multitenant.md](06-donnees-multitenant.md) |
| 07 | Import asynchrone | [07-import.md](07-import.md) |
| 08 | Carte et tuiles vectorielles | [08-carte-tuiles.md](08-carte-tuiles.md) |
| 09 | Design system | [09-design-system.md](09-design-system.md) |
| 10 | Authentification et autorisations | [10-securite.md](10-securite.md) |
| 11 | Journal d'audit | [11-audit.md](11-audit.md) |
| 12 | CI et qualité | [12-ci.md](12-ci.md) |
| 13 | Déploiement (Laravel Cloud) | [13-deploiement.md](13-deploiement.md) |
| 14 | Observabilité | [14-observabilite.md](14-observabilite.md) |

Chaque étape ne démarre qu'une fois la précédente terminée (l'ordre 04 à 11 peut bouger selon les priorités).
