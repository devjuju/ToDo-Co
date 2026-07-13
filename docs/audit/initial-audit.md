# Audit initial – ToDo & Co

## Objectif

Ce document présente l'état du projet avant les améliorations réalisées dans le cadre du projet OpenClassrooms.

L'objectif est d'identifier les principaux problèmes de qualité, de sécurité, de maintenance et de performance afin de définir les travaux à effectuer.

---

# Environnement

- Symfony 3.1
- Projet développé pour PHP 5.5 à PHP 7.0
- Architecture Symfony Standard Edition
- PHPUnit présent mais peu exploité
- Docker absent

---

# Analyse de la qualité du code

L'analyse initiale du projet a été réalisée avec Codacy avant les améliorations.

La capture d'écran de l'analyse est disponible dans le dossier `docs/audit/codacy-before.png`.

## Résultat Codacy

![Analyse Codacy](codacy-before.png)

| Indicateur         | Valeur             |
| ------------------ | ------------------ |
| Grade global       | **A**              |
| Issues             | **4**              |
| Issues / kLoC      | **2.524**          |
| Complexité         | **0 %**            |
| Duplication        | **0 %**            |
| Couverture de code | **Non configurée** |

## Observations

Même si le projet obtient un grade A, plusieurs points restent à améliorer :

- 4 problèmes de qualité sont détectés ;
- les problèmes concernent la complexité du code ;
- aucune mesure de couverture de tests n'est disponible ;
- aucune analyse de couverture PHPUnit n'est remontée dans Codacy.

## Interprétation

Le projet présente une qualité de code globalement satisfaisante mais ne répond pas encore aux exigences du cahier des charges :

- absence d'indicateur de couverture de tests ;
- fonctionnalités métier incomplètes (association Task ↔ User, rôles, autorisations) ;
- documentation technique limitée.

Les améliorations porteront donc principalement sur la qualité fonctionnelle, la sécurité, les tests automatisés et la documentation.

## Conclusion

> Malgré un grade A obtenu sur Codacy, l'analyse fonctionnelle met en évidence plusieurs écarts par rapport au cahier des charges (gestion des rôles, association des tâches à un utilisateur, contrôle des autorisations, absence de tests automatisés et documentation insuffisante).

---

# Dette technique

## Dépendances

Le projet utilise une version ancienne de Symfony.

Conséquences :

- nombreuses dépréciations
- maintenance difficile
- incompatibilité avec les versions récentes de PHP

---

## Compatibilité

Le projet repose sur des dépendances devenues obsolètes.

Conséquences :

- incompatibilité avec les versions récentes de PHP ;
- difficultés d'installation sur un environnement moderne ;
- impossibilité d'exécuter l'application sans migration préalable.

---

## Authentification

L'authentification fonctionne mais :

- la documentation est inexistante
- le fonctionnement est difficile à comprendre
- peu de commentaires dans le code

---

## Gestion des utilisateurs

Lors de la création d'un utilisateur :

- aucun choix du rôle n'est proposé.

Toutes les modifications doivent être réalisées directement en base de données.

---

## Gestion des tâches

Les tâches créées ne sont pas associées automatiquement à l'utilisateur authentifié.

Conséquences :

- impossibilité de connaître le propriétaire
- problèmes d'autorisation

---

## Sécurité

Les contrôles d'accès sont insuffisants.

Exemples :

- Les contrôles d'accès aux fonctionnalités d'administration ne
  répondent pas aux exigences du cahier des charges.
- les règles de suppression des tâches ne correspondent pas au cahier des charges

---

## Tests

Constat :

- très peu de tests
- couverture de code insuffisante
- aucun test des nouvelles fonctionnalités demandées

---

# Audit initial – Performance

## Objectif

L'objectif est d'évaluer les performances du projet avant toute modification.

## Environnement de test

- Symfony 3.1
- PHP 8.3
- Serveur de développement Symfony (`symfony server:start`)

## Constat

Le projet n'a pas pu être exécuté avec PHP 8.3, version installée sur l'environnement de développement utilisé pour l'audit.

Au démarrage de l'application, plusieurs erreurs fatales sont générées :

- incompatibilité entre Symfony 3.1 et PHP 8.3 ;
- erreurs liées au composant `Process` ;
- erreurs liées au composant `ErrorHandler`.

Ces incompatibilités empêchent l'accès au profiler Symfony et donc la réalisation de mesures de performances sur la version d'origine.

## Analyse

### Erreur rencontrée lors du démarrage

![Erreur PHP 8.3](php83-process-error.png)

![Erreur Symfony](php83-errorhandler-error.png)

Cette situation met en évidence une dette technique importante :

- le framework n'est plus compatible avec les versions actuelles de PHP ;
- les dépendances utilisées sont obsolètes ;
- une migration vers Symfony 3.4 LTS est nécessaire avant toute analyse de performances fiable.

La migration vers Symfony 3.4 LTS constitue donc un prérequis pour pouvoir analyser les performances de l'application avec le profiler Symfony.

## Conclusion

Aucune mesure de temps de réponse ou de consommation mémoire n'a pu être réalisée sur la version initiale en raison de son incompatibilité avec l'environnement d'exécution moderne.

L'audit de performance sera effectué après la migration vers Symfony 3.4 LTS, lorsque l'application sera de nouveau exécutable.

---

# Documentation

La documentation est très limitée.

Absence de :

- documentation technique
- guide développeur
- procédure de contribution
- documentation de l'authentification

---

# Conclusion

Le projet est fonctionnel mais présente une dette technique importante.

Les analyses réalisées montrent que la qualité du code est globalement satisfaisante, mais que plusieurs exigences fonctionnelles, techniques et de sécurité ne sont pas respectées.

Les principaux axes d'amélioration sont :

- migration vers Symfony 3.4 LTS ;
- conteneurisation avec Docker ;
- modernisation de l'environnement de développement ;
- amélioration de la sécurité et des contrôles d'accès ;
- association automatique des tâches à leur auteur ;
- gestion des rôles utilisateurs ;
- mise en place de tests automatisés ;
- amélioration de la documentation technique.
