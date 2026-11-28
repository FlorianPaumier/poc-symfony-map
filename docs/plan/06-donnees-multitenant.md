# 06 — Modèle de données et multi-tenant

- [ ] Tests du domaine : `Organization`, `Dataset`, `DatasetVersion`, `Feature` (règles : nom unique par organisation, statut valide).
- [ ] Migrations : `organization`, `user`, `membership`, `dataset`, `dataset_version`, `feature`, `layer_style`, `import_job`.
- [ ] Index GiST sur `geom`, GIN sur `properties`.
- [ ] Filtre Doctrine `organization_id` : test red (un tenant voit l'autre), puis green.
- [ ] Row-Level Security : politiques + `SET app.current_org` par requête ; test d'intégration d'isolation.
- [ ] Test en CI : un tenant ne voit jamais les données d'un autre.
- [ ] Remplacer l'entité `Point` du POC.
