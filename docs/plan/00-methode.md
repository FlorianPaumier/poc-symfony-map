# 00 — Méthode de travail

## TDD : red, green, refactor
- [ ] Red : écrire un test qui échoue pour la plus petite règle métier suivante ; le voir échouer pour la bonne raison.
- [ ] Green : écrire le code le plus simple qui le fait passer, rien de plus.
- [ ] Refactor : nettoyer sous la protection des tests, puis relancer toute la suite.
- [ ] Un commit par cycle (ou par groupe de cycles) : `test:` / `feat:` / `refactor:`.
- [ ] Pyramide : beaucoup de tests unitaires (domaine), des tests d'intégration contre `postgis/postgis` pour les repositories et les fonctions DQL, peu de tests de bout en bout.

## Clean architecture, version légère
Trois couches par module, dépendances toujours vers l'intérieur :

```
src/<Module>/
  Domain/          entités, objets-valeur, interfaces de repository (aucune dépendance Symfony/Doctrine)
  Application/     cas d'usage (un handler par action), DTO
  Infrastructure/  Doctrine, Messenger, Flysystem, GDAL, contrôleurs HTTP
```

- [ ] Le domaine ne connaît ni Symfony ni Doctrine : testable sans base.
- [ ] Les cas d'usage dépendent d'interfaces ; l'infrastructure les implémente.
- [ ] Pas de sur-ingénierie : pas de couche pour un CRUD trivial, pas d'interface sans deuxième usage ou besoin de test.
- [ ] Les attributs Doctrine restent sur les entités tant que ça ne gêne pas ; ne séparer modèle de domaine et modèle de persistance que si le besoin apparaît.
- [ ] Règle Deptrac : Domain ne dépend de rien, Application dépend de Domain, Infrastructure dépend des deux.

## Définition de « terminé » d'une tâche
- [ ] Tests écrits d'abord, verts.
- [ ] PHPStan et PHP-CS-Fixer propres.
- [ ] Deptrac sans violation.
