# 11 — Journal d'audit

Phase 1
- [ ] Tests : une écriture produit une entrée `audit_log` avec avant/après, dans la même transaction.
- [ ] Table `audit_log` (ajout seul) et migration.
- [ ] Listener Doctrine `onFlush` pour les entités `#[Auditable]`.
- [ ] Service `AuditLogger` (import, restauration, export).
- [ ] Onglet Historique sur les jeux de données.

Phase 2
- [ ] Trigger PostgreSQL pour les écritures hors Doctrine (`app.current_user`).
- [ ] Partitionnement mensuel et archivage Parquet vers S3.
- [ ] Page d'administration filtrable, export CSV.
- [ ] Option : chaînage par hash.
