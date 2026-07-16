# 🔐 Authentication - ToDo & Co (Symfony 3.4)

## 📌 Objectif

Ce document explique comment fonctionne l’authentification dans l’application ToDo & Co après migration vers Symfony 3.4.

Il est destiné aux développeurs rejoignant le projet afin de comprendre rapidement :

- comment les utilisateurs s’authentifient
- où la configuration est définie
- comment les utilisateurs sont gérés

---

## ⚙️ Architecture de l’authentification

L’authentification repose sur le composant **Security de Symfony**.

Les éléments principaux impliqués sont :

- `app/config/security.yml` → configuration de sécurité
- `AppBundle/Entity/User.php` → entité utilisateur
- `AppBundle/Repository/UserRepository.php` → récupération des utilisateurs
- `AppBundle/Controller/SecurityController.php` → gestion login/logout
- `app/config/routing.yml` → routes login/logout

---

## 🔐 Comment fonctionne l’authentification

### 1. Connexion utilisateur

Lorsqu’un utilisateur se connecte :

1. Le formulaire `/login` est affiché
2. Symfony intercepte la requête via le firewall
3. Les identifiants sont vérifiés via le **UserProvider**
4. Si valides :
   - création d’une session
   - stockage de l’utilisateur en session
5. Redirection vers la page demandée

---

### 2. Déconnexion

La déconnexion est gérée automatiquement par Symfony :

- Route `/logout`
- Symfony détruit la session utilisateur
- Redirection vers la page de login ou accueil

---

## 👤 Gestion des utilisateurs

### Entité User

Les utilisateurs sont stockés dans la base de données via l’entité :
