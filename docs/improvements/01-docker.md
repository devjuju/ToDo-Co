# Initialisation de l'environnement Docker

## Objectif

Mettre en place un environnement de développement reproductible, isolé de la machine hôte et compatible avec les contraintes techniques du projet ToDo & Co.

L'objectif principal était de pouvoir exécuter l'application Symfony 3.1 avec une version de PHP compatible, sans dépendre des versions installées localement.

---

## Problèmes rencontrés

Avant la mise en place de Docker :

- le projet dépendait de la version de PHP installée sur la machine développeur ;
- Symfony 3.1 n'était pas compatible avec PHP 8.3 ;
- l'installation des dépendances Composer était difficile à reproduire ;
- la configuration de la base de données dépendait de l'environnement local.

---

## Solution mise en place

Création d'un environnement Docker composé de plusieurs services :

### Service PHP

- PHP 7.4 ;
- Apache ;
- extensions nécessaires au fonctionnement de Symfony et Doctrine ;
- Composer installé pour la gestion des dépendances.

### Service MySQL

- MySQL 8.0 ;
- base de données créée automatiquement au démarrage ;
- persistance des données grâce à un volume Docker nommé `mysql_data`.

### Service phpMyAdmin

- Interface graphique permettant d'administrer la base MySQL ;
- accessible depuis le navigateur sur le port configuré dans `docker-compose.yaml`.

---

## Configuration réseau

Les services communiquent via un réseau Docker dédié.

Symfony utilise le nom du service Docker MySQL comme hôte de connexion :

```yaml
database_host: db
database_port: 3306
```

L'utilisation de `db` est nécessaire car `localhost` ou `127.0.0.1` pointeraient vers le conteneur PHP lui-même et non vers le conteneur MySQL.

---

## Installation du projet

L'environnement peut être initialisé avec :

```bash
docker compose up -d
```

Puis les dépendances PHP peuvent être installées avec :

```bash
docker compose exec php composer install
```

---

## Vérification de l'environnement

La version PHP utilisée dans le conteneur :

```bash
php -v
```

La version Symfony :

```bash
php bin/console --version
```

La connexion Doctrine :

```bash
php bin/console doctrine:schema:validate
```

---

## Résultat

L'application peut maintenant être exécutée dans un environnement identique pour tous les développeurs.

L'utilisation de Docker permet :

- d'isoler les dépendances du projet ;
- d'utiliser PHP 7.4 avec Symfony 3.4 ;
- de simplifier l'installation d'un nouvel environnement de développement ;
- de préparer les futures migrations vers des versions plus récentes de Symfony.
