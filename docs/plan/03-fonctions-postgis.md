# 03 — Fonctions PostGIS manquantes (plan A)

Objectif : fonctions DQL absentes de jsor, dans l'application. Le plan B (PR upstream) se fait en parallèle, hors de ce dépôt.

Pour chaque fonction : test d'intégration (red) → classe (green) → refactor.

- [ ] Test red/green de `AbstractPostGISFunction` (parsing, bornes min/max d'arguments, SQL généré).
- [ ] Priorité 1 : `ST_MakeValid`, `ST_CollectionExtract`, `ST_Simplify`.
- [ ] Priorité 2 : `ST_SimplifyPreserveTopology`, `ST_ReducePrecision`, `ST_TileEnvelope`.
- [ ] Priorité 3 : `ST_Subdivide` (valider d'abord son comportement en DQL ; sinon SQL natif).
- [ ] Déclarer chaque fonction dans `doctrine.yaml`, bloc séparé commenté « à retirer après PR upstream ».
- [ ] Test garde-fou : échoue si `Jsor\Doctrine\PostGIS\Functions\ST_MakeValid` existe.
- [ ] Place du code : `src/Shared/Infrastructure/Doctrine/PostGIS/Functions/`.
- [ ] Garder l'en-tête MIT si du code jsor est recopié.
- [ ] Plan B (suivi) : issue + 4 PR sur jsor, en réutilisant les cas de test.
