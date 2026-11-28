# 05 — Modules et frontières

Modules : Organization, Catalog, Import, Map, Editing, Analysis, Api, Shared (voir `00-methode.md` pour la structure par couche).

- [ ] Installer Deptrac ; écrire d'abord la règle (red : violation volontaire), puis la config (green).
- [ ] Règles de couches : Domain → rien ; Application → Domain ; Infrastructure → Application, Domain.
- [ ] Règles entre modules : seuls les modules listés peuvent dépendre de `Shared`.
- [ ] Déplacer `Point` et son repository dans le module Map, sous TDD (les tests existants restent verts).
- [ ] Séparer les templates par module (`templates/<module>/`).
- [ ] Deptrac bloquant en CI (voir étape 12).
