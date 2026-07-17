# Sécurisation des tâches

## Objectif

Cette amélioration met en place une gestion des autorisations sur les tâches afin de respecter les règles métier définies par le cahier des charges.

Les objectifs sont les suivants :

- empêcher un utilisateur de modifier ou supprimer une tâche qui ne lui appartient pas ;
- permettre uniquement à l'auteur d'une tâche de la modifier ou de la supprimer ;
- autoriser uniquement un administrateur à supprimer une tâche appartenant à l'utilisateur anonyme.

---

# Problème initial

Dans la version d'origine de l'application, tous les utilisateurs authentifiés pouvaient modifier, marquer comme terminée ou supprimer n'importe quelle tâche.

Aucun contrôle d'autorisation n'était effectué au niveau du contrôleur.

Cela représentait un problème de sécurité important.

---

# Solution retenue

Symfony fournit un mécanisme appelé **Voter** permettant de centraliser les règles d'autorisation.

Un voter dédié aux tâches a été créé :

```
src/AppBundle/Security/TaskVoter.php
```

Ce composant décide si une action est autorisée ou non selon :

- l'utilisateur connecté ;
- le propriétaire de la tâche ;
- le rôle de l'utilisateur.

---

# Actions protégées

Le voter protège trois opérations :

- EDIT
- DELETE
- TOGGLE

Les contrôleurs utilisent désormais :

```php
$this->denyAccessUnlessGranted(TaskVoter::DELETE, $task);
```

ou

```php
$this->denyAccessUnlessGranted(TaskVoter::EDIT, $task);
```

avant d'exécuter l'action.

---

# Règles appliquées

## Modification

Seul le propriétaire peut modifier une tâche.

## Changement d'état

Seul le propriétaire peut marquer une tâche comme faite ou non terminée.

## Suppression

Une tâche peut être supprimée :

- par son propriétaire ;
- par un administrateur si la tâche appartient à l'utilisateur anonyme.

Toutes les autres tentatives renvoient une erreur HTTP 403 (Forbidden).

---

# Contrôleurs modifiés

Les méthodes suivantes utilisent désormais le TaskVoter :

- createAction()
- editAction()
- toggleTaskAction()
- deleteTaskAction()

---

# Résultat

Les règles métier sont désormais respectées.

Chaque utilisateur ne peut agir que sur ses propres tâches.

Les tâches anonymes restent administrables uniquement par les administrateurs.

La logique de sécurité est centralisée dans un seul composant, ce qui facilite sa maintenance et son évolution.
