# Initialisation de l'environnement Docker

## Objectif

Mettre en place un environnement de développement reproductible et indépendant de la machine hôte.

## Problèmes rencontrés

Avant Docker :

- dépendance à PHP installé localement ;
- incompatibilité entre Symfony 3.1 et PHP 8.3 ;
- installation difficile des dépendances.

## Solution

Création d'un environnement Docker comprenant :

- PHP 7.4 + Apache ;
- MySQL ;
- Composer.

## Résultat

Le projet peut être installé avec :

```bash
docker compose up -d
docker compose exec php composer install
```
