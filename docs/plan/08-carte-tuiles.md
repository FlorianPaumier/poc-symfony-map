# 08 — Carte et tuiles vectorielles

- [ ] Test d'intégration : `/tiles/{couche}/{z}/{x}/{y}.mvt` renvoie une tuile valide, filtrée par organisation.
- [ ] Cas d'usage `GetTile` derrière une interface `TileRepository` ; requête SQL native (`ST_AsMVT`, `ST_AsMVTGeom`, `ST_TileEnvelope`).
- [ ] En-têtes `Cache-Control` et `ETag` liés à la version du jeu de données (test sur les en-têtes).
- [ ] Contrôleur Stimulus `map` (MapLibre) alimenté par des attributs `data-*`.
- [ ] Panneau d'entité en Turbo Frame (`/features/{id}/panel`).
- [ ] Limites : emprise maximale, nombre d'entités, `statement_timeout`.
- [ ] Plus tard, si besoin : PMTiles, Martin.
