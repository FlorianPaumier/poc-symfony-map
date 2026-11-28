# 07 — Import asynchrone

Cas d'usage `ImportDataset` : tester le domaine et l'application avec des fausses implémentations, l'infrastructure en intégration.

- [ ] Test du handler `ImportDatasetMessage` avec un faux `GeoLoader` (statuts, erreurs, progression).
- [ ] Interface `GeoLoader` ; implémentation GDAL/`ogr2ogr` via Symfony Process (test d'intégration avec un petit fichier).
- [ ] Table de staging, reprojection en EPSG:4326, promotion en multi.
- [ ] Correction par `ST_MakeValid` (dépend de l'étape 03) et rapport d'erreurs.
- [ ] Insertion sous une nouvelle `dataset_version`, calcul de l'emprise.
- [ ] Téléversement vers S3 (Flysystem) ; faux stockage en test.
- [ ] Messenger : files `imports`, `exports`, `default`, `failed`, retries, `ActorStamp`.
- [ ] Progression via Mercure et Turbo Streams.
- [ ] Ajouter `gdal-bin` à l'image Docker.
