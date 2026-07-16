# Association Task ↔ User

## Introduction

Cette documentation explique l'association entre les tâches (`Task`) et les utilisateurs (`User`) mise en place dans l'application ToDo & Co.

L'objectif est de garantir qu'une tâche créée dans l'application est automatiquement rattachée à l'utilisateur authentifié.

---

# 1. Modification de l'entité Task

Fichier concerné :

```
src/AppBundle/Entity/Task.php
```

Une relation Doctrine `ManyToOne` a été ajoutée entre une tâche et un utilisateur.

Une tâche peut appartenir à un utilisateur :

```php
/**
 * @ORM\ManyToOne(targetEntity="AppBundle\Entity\User")
 * @ORM\JoinColumn(nullable=true, onDelete="SET NULL")
 */
private $user;
```

Cette relation crée une colonne :

```
user_id
```

dans la table :

```
task
```

Cette colonne contient l'identifiant de l'utilisateur propriétaire de la tâche.

---

# 2. Accès à l'utilisateur connecté

Symfony fournit automatiquement l'utilisateur authentifié via :

```php
$this->getUser()
```

Cette méthode est disponible dans les contrôleurs héritant de :

```php
Symfony\Bundle\FrameworkBundle\Controller\Controller
```

Elle retourne l'objet `User` correspondant à la session actuelle.

---

# 3. Association automatique lors de la création

Fichier concerné :

```
src/AppBundle/Controller/TaskController.php
```

Lors de la création d'une tâche, l'utilisateur connecté est automatiquement associé :

```php
$task->setUser($this->getUser());
```

Cette association est réalisée avant la sauvegarde Doctrine :

```php
$em->persist($task);
$em->flush();
```

Le processus est donc :

1. L'utilisateur se connecte.
2. Il crée une nouvelle tâche.
3. Symfony récupère l'utilisateur courant.
4. La tâche reçoit cet utilisateur comme auteur.
5. Doctrine enregistre la relation en base.

---

# 4. Formulaire de tâche

Fichier concerné :

```
src/AppBundle/Form/TaskType.php
```

Le formulaire contient uniquement les champs métier :

```php
->add('title')
->add('content')
```

Le champ utilisateur n'est volontairement pas présent.

Pourquoi ?

- L'utilisateur ne doit pas pouvoir choisir un auteur.
- L'association doit être contrôlée côté serveur.
- Cela évite qu'un utilisateur puisse créer une tâche au nom d'une autre personne.

---

# 5. Migration de la base de données

Après modification de l'entité, Doctrine génère :

```sql
ALTER TABLE task ADD user_id INT DEFAULT NULL;
```

Une clé étrangère est ensuite créée :

```sql
FOREIGN KEY (user_id) REFERENCES user(id)
```

La relation utilise :

```php
onDelete="SET NULL"
```

afin d'éviter de supprimer automatiquement les tâches si un utilisateur est supprimé.

---

# 6. Vérifications réalisées

## Vérification du schéma Doctrine

Commande :

```bash
php bin/console doctrine:schema:validate
```

Résultat attendu :

```
[Mapping]  OK
[Database] OK
```

---

## Vérification des tâches existantes

Commande :

```bash
php bin/console doctrine:query:sql "SELECT id, title, user_id FROM task"
```

Exemple de résultat :

```
id | title        | user_id
1  | Tâche test   | 2
```

La présence de `user_id` confirme l'association.

---

## Vérification des tâches sans utilisateur

Commande :

```bash
php bin/console doctrine:query:sql "SELECT id, title, user_id FROM task WHERE user_id IS NULL"
```

Résultat :

```
array(0) {
}
```

Aucune tâche orpheline n'existe actuellement.

---

# Conclusion

L'association entre les tâches et les utilisateurs est fonctionnelle.

Les règles suivantes sont respectées :

- Une tâche créée est automatiquement liée à l'utilisateur connecté.
- L'utilisateur ne peut pas modifier l'auteur via le formulaire.
- Les tâches existantes sans utilisateur ont été vérifiées.
- La gestion avancée des rôles et des permissions sera traitée dans les prochaines évolutions.
