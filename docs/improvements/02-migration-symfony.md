# Migration Symfony 3.1 vers Symfony 3.4 LTS

## Objectif

Mettre à niveau le projet ToDo & Co de Symfony 3.1 vers Symfony 3.4 LTS afin d'améliorer sa stabilité, sa compatibilité avec PHP 7.4 et préparer les futures évolutions du framework.

Cette migration constitue une étape intermédiaire avant les migrations vers Symfony 4, Symfony 5 puis Symfony 6.

---

## Contexte initial

Le projet utilisait initialement :

- Symfony 3.1.6 ;
- PHP 5.5 minimum ;
- des dépendances anciennes compatibles avec Symfony 3.1 ;
- une structure Symfony Standard Edition (`app/`, `web/`, `src/`).

Cette configuration posait plusieurs problèmes :

- incompatibilité avec les versions récentes de PHP ;
- dépendances obsolètes ;
- difficulté d'exécution dans un environnement moderne.

---

## Modifications réalisées

### Mise à jour de Composer

Le fichier `composer.json` a été adapté pour cibler Symfony 3.4 LTS.

Modifications principales :

Avant :

```json
"php": ">=5.5.9",
"symfony/symfony": "3.1.*"
```

Après :

```json
"php": ">=7.1",
"symfony/symfony": "3.4.*"
```

Les dépendances associées ont également été mises à jour :

- Doctrine ORM ;
- Doctrine Bundle ;
- Monolog Bundle ;
- Swiftmailer Bundle ;
- Sensio Framework Extra Bundle ;
- PHPUnit Bridge.

---

## Mise à jour des dépendances

La mise à jour a été réalisée dans le conteneur PHP Docker avec :

```bash
composer update --no-scripts
```

L'option `--no-scripts` a été utilisée car certains scripts Composer historiques de Symfony 3.1 n'étaient plus compatibles avec Composer 2.

Le fichier `composer.lock` a ensuite été régénéré.

---

## Corrections liées à Symfony 3.4

### Mise à jour des front controllers

Les fichiers suivants ont été vérifiés :

- `web/app.php`
- `web/app_dev.php`

Ils ont été adaptés pour fonctionner avec la nouvelle organisation du cache Symfony 3.4.

---

### Mise à jour du Kernel

Le fichier :

```
app/AppKernel.php
```

a été vérifié afin de garantir le chargement correct des bundles Symfony 3.4 :

- FrameworkBundle ;
- SecurityBundle ;
- TwigBundle ;
- DoctrineBundle ;
- SensioFrameworkExtraBundle ;
- WebProfilerBundle en environnement de développement.

---

### Correction Sensio Framework Extra Bundle

Une incompatibilité a été rencontrée avec une version trop récente du bundle :

```
Sensio\Bundle\FrameworkExtraBundle\EventListener\SecurityListener
```

La version utilisée a été ajustée :

```bash
composer update sensio/framework-extra-bundle --no-scripts
```

Version finale :

```
sensio/framework-extra-bundle v5.0.1
```

---

## Configuration Doctrine

Avec Docker, la connexion MySQL a été adaptée.

Avant :

```yaml
database_host: 127.0.0.1
```

Après :

```yaml
database_host: db
```

Le nom `db` correspond au service MySQL défini dans `docker-compose.yaml`.

La configuration finale :

```yaml
database_host: db
database_port: 3306
database_name: todoco
database_user: root
database_password: root
```

---

## Validation de la migration

### Version Symfony

Commande :

```bash
php bin/console --version
```

Résultat :

```
Symfony 3.4.49 (kernel: app, env: dev, debug: true)
```

---

### Validation Doctrine

Commande :

```bash
php bin/console doctrine:schema:validate
```

Résultat :

```
[OK] The mapping files are correct.
```

Le schéma de base de données a ensuite été synchronisé avec :

```bash
php bin/console doctrine:schema:update --force
```

---

### Validation des routes

Commande :

```bash
php bin/console debug:router
```

Les routes principales fonctionnent :

- authentification ;
- gestion des tâches ;
- gestion des utilisateurs.

---

## Problèmes rencontrés

### Scripts Composer incompatibles

Erreur rencontrée :

```
Process::__construct() must be of the type array, string given
```

Cause :

Les anciens scripts Symfony 3.1 n'étaient pas compatibles avec Composer 2.

Solution :

Utilisation temporaire de :

```bash
composer install --no-scripts
```

puis exécution manuelle des commandes Symfony nécessaires.

---

### Connexion MySQL refusée

Erreur :

```
SQLSTATE[HY000] [2002] Connection refused
```

Cause :

Symfony cherchait MySQL sur `127.0.0.1` depuis le conteneur PHP.

Solution :

Utilisation du nom du service Docker :

```yaml
database_host: db
```

---

## Résultat final

La migration Symfony 3.1 vers Symfony 3.4 LTS est terminée.

Le projet fonctionne désormais avec :

- PHP 7.4 ;
- Symfony 3.4.49 ;
- Doctrine compatible ;
- environnement Docker reproductible ;
- base MySQL accessible depuis Symfony.

Cette version constitue une base stable avant l'implémentation des nouvelles fonctionnalités demandées par ToDo & Co.
