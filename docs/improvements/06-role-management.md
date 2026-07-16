# Issue #08 – Gestion des rôles des utilisateurs

## Objectif

L'application ToDo & Co ne permettait pas de définir un rôle lors de la création ou de la modification d'un utilisateur. Tous les utilisateurs obtenaient implicitement le rôle `ROLE_USER`.

L'objectif de cette évolution est de permettre de choisir le rôle d'un utilisateur parmi :

- `ROLE_USER`
- `ROLE_ADMIN`

Cette évolution prépare également l'implémentation de la sécurisation des accès (issue suivante).

---

# Modifications réalisées

## 1. Ajout du champ `roles`

L'entité `User` a été modifiée afin de stocker les rôles dans la base de données.

```php
/**
 * @ORM\Column(type="json", nullable=true)
 */
private $roles = [];
```

Une mise à jour du schéma Doctrine a ensuite été réalisée.

---

## 2. Modification du getter `getRoles()`

Le getter a été adapté afin de garantir qu'un utilisateur possède toujours au minimum le rôle `ROLE_USER`.

```php
public function getRoles()
{
    $roles = $this->roles ?: [];

    if (!in_array('ROLE_USER', $roles, true)) {
        $roles[] = 'ROLE_USER';
    }

    return array_unique($roles);
}
```

Cette implémentation est recommandée car Symfony considère qu'un utilisateur authentifié doit toujours posséder au moins le rôle `ROLE_USER`.

---

## 3. Ajout du setter

```php
public function setRoles(array $roles)
{
    $this->roles = $roles;

    return $this;
}
```

---

## 4. Modification du formulaire

Le formulaire `UserType` permet désormais de choisir le rôle de l'utilisateur grâce à un champ `ChoiceType`.

Les rôles proposés sont :

- Utilisateur (`ROLE_USER`)
- Administrateur (`ROLE_ADMIN`)

---

## 5. Mise à jour de la base de données

Les utilisateurs existants ont été mis à jour afin d'attribuer un rôle.

Exemple :

```sql
UPDATE user
SET roles='["ROLE_USER"]';
```

---

# Difficultés rencontrées

Après l'ajout de la gestion des rôles, un accès à la page `/users/create` retournait systématiquement une erreur **403 Forbidden**.

Plusieurs vérifications ont été effectuées :

- configuration de `security.yml`
- règles `access_control`
- cache Symfony
- environnement de production
- sessions utilisateur
- données enregistrées en base

Le problème provenait finalement de la méthode `getRoles()` qui ne garantissait pas correctement la présence du rôle `ROLE_USER` dans tous les cas.

La correction du getter a permis de résoudre définitivement le problème.

---

# Résultat

L'application permet désormais :

- de créer un utilisateur avec un rôle ;
- de modifier le rôle d'un utilisateur ;
- de stocker les rôles dans la base de données au format JSON ;
- d'utiliser les rôles pour les futures règles d'autorisation.
