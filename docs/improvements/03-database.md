# Configuration de la base de données

## Objectif

Configurer la connexion entre l'application Symfony et la base de données MySQL afin de permettre l'utilisation de Doctrine ORM.

Cette étape permet de préparer l'environnement avant l'implémentation des fonctionnalités métier et de l'authentification.

---

## Contexte initial

Le projet ToDo & Co utilisait initialement une configuration de base de données prévue pour un environnement local classique.

Avec la mise en place de Docker, la configuration devait être adaptée afin que le conteneur PHP puisse communiquer avec le conteneur MySQL.

---

## Configuration Docker

La base de données est fournie par le service MySQL défini dans :

```text
docker-compose.yaml
```

Configuration utilisée :

```yaml
db:
  image: mysql:8.0

  environment:
    MYSQL_ROOT_PASSWORD: root
    MYSQL_DATABASE: todoco
    MYSQL_USER: todoco
    MYSQL_PASSWORD: secret
```

La base `todoco` est créée automatiquement au premier démarrage du conteneur MySQL.

Les données sont conservées grâce à un volume Docker :

```yaml
volumes:
  - mysql_data:/var/lib/mysql
```

---

## Configuration Symfony Doctrine

La connexion Doctrine est configurée dans :

```text
app/config/parameters.yml
```

Configuration finale :

```yaml
parameters:
  database_host: db
  database_port: 3306
  database_name: todoco
  database_user: root
  database_password: root
```

### Point important

La valeur :

```yaml
database_host: db
```

correspond au nom du service MySQL défini dans `docker-compose.yaml`.

Dans un environnement Docker, il ne faut pas utiliser :

```yaml
database_host: 127.0.0.1
```

car cela ferait chercher MySQL dans le conteneur PHP lui-même.

---

## Création et synchronisation du schéma

La base étant déjà créée par Docker, Doctrine est utilisé pour générer les tables correspondant aux entités.

Commande utilisée :

```bash
php bin/console doctrine:schema:update --force
```

Résultat :

```text
[OK] Database schema updated successfully!
```

---

## Entités Doctrine utilisées

La commande :

```bash
php bin/console doctrine:mapping:info
```

permet de vérifier les entités détectées.

Résultat :

```text
[OK] AppBundle\Entity\User
[OK] AppBundle\Entity\Task
```

Les deux entités principales de l'application sont correctement configurées.

---

## Validation de la configuration

La commande suivante permet de vérifier la cohérence entre les entités et la base de données :

```bash
php bin/console doctrine:schema:validate
```

Résultat obtenu :

```text
Mapping
-------
[OK] The mapping files are correct.

Database
--------
[OK] The database schema is in sync with the mapping files.
```

---

## Vérification via phpMyAdmin

L'administration de la base est accessible via :

```text
http://localhost:8968
```

Elle permet de vérifier :

- l'existence de la base `todoco` ;
- la présence des tables générées par Doctrine ;
- la structure des tables `user` et `task`.

---

## Résultat final

La configuration de la base de données est opérationnelle.

L'application dispose maintenant :

- d'une base MySQL fonctionnelle ;
- d'une connexion Doctrine configurée pour Docker ;
- d'un schéma synchronisé avec les entités Symfony ;
- d'un environnement prêt pour la mise en place de l'authentification et des fonctionnalités métier.
