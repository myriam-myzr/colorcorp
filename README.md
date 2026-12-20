# ColorCorp — Boutique e-commerce

Projet universitaire · Licence MIASHS · Décembre 2026

## Objectif

Concevoir une boutique fictive consacrée à la papeterie et aux produits innovants liés à la couleur, en intégrant une interface web, une base relationnelle et les principales fonctionnalités d'un site marchand.

## Fonctionnalités

- Catalogue de 15 produits et fiches détaillées.
- Inscription, connexion et gestion de session.
- Panier, réservation du stock et historique des commandes par utilisateur.
- Questions, réponses, commentaires et likes.
- Filtrage textuel à partir de poids calculés sur un corpus.
- Intégration du paiement Stripe en mode test, activable avec une configuration locale.

## Architecture technique

| Couche | Technologies |
|---|---|
| Interface | HTML, CSS, JavaScript, jQuery |
| Serveur | PHP, sessions et requêtes préparées PDO |
| Données | MySQL, schéma relationnel, SQL |
| Paiement de démonstration | Stripe, Composer |

## Version portfolio

Les chemins du panier et de l'historique des commandes sont distincts. La copie de présentation conserve le catalogue, les quatre profils de test et les six commandes de démonstration, avec des coordonnées fictives et sans clés API ni identifiants Stripe d'origine. Le paiement reste désactivé tant que les clés de test ne sont pas configurées.

Les sources et le guide de lancement local sont préparés pour être ajoutés au dépôt. Le projet est un exercice pédagogique et n'a pas fait l'objet d'un audit de production.

## Compétences mobilisées

**PHP · SQL/MySQL · HTML · CSS · JavaScript · Modélisation relationnelle · Gestion de sessions · Intégration API · Débogage et documentation**
