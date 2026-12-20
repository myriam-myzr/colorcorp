# ColorCorp

Projet universitaire de développement web : boutique fictive de papeterie et produits liés à la couleur.

## Fonctionnalités

- Catalogue et fiches produit, panier, gestion du stock et réservations.
- Inscription, connexion et historique des commandes ; réponses aux questions, commentaires et likes.
- Filtrage textuel à partir de poids calculés et intégration Stripe en mode test (configuration facultative).

## Lancement local

1. Installer PHP avec PDO MySQL, MySQL/MariaDB et, pour Stripe, Composer.
2. Créer une base `colorcorp` et importer `colorcorp.sql`.
3. Définir les variables d'environnement (exemples Bash ; adapter à l'environnement local) :

```bash
export COLORCORP_DB_HOST=localhost
export COLORCORP_DB_NAME=colorcorp
export COLORCORP_DB_USER=utilisateur_local
export COLORCORP_DB_PASSWORD='mot_de_passe_local'
php -S localhost:8000
```

Ouvrir http://localhost:8000. La base contient quatre profils fictifs, des articles et des commandes de démonstration. Connexion locale : `demo2@example.invalid` / `ColorCorp-Demo2026!`. Ce mot de passe est réservé aux données de démonstration ; ne jamais le réutiliser.

### Paiement facultatif

Sans clé Stripe, catalogue, inscription locale et historique restent accessibles, mais le paiement est désactivé. Pour le tester, installer les dépendances avec `composer install`, définir `COLORCORP_STRIPE_SECRET_KEY` avec une clé **de test issue de son propre compte**, éventuellement `COLORCORP_STRIPE_PUBLIC_KEY` et `COLORCORP_BASE_URL=http://localhost:8000`. Renseigner ses identifiants de prix Stripe de test dans `articles.ID_STRIPE` et créer de nouveaux comptes pour permettre la création des clients Stripe de test. Ne jamais déposer les clés ni des données réelles dans Git.

## Version portfolio

La navigation vers `historique.php` est distincte du panier. Les clés et identifiants Stripe d'origine ont été retirés. Les profils et messages tests ont été remplacés par des exemples fictifs, les liens de démonstration ont été conservés. Les dépendances installées, le corpus brut de filtrage et les fichiers de test internes ne sont pas inclus. Projet pédagogique, non destiné à une mise en production.

Technologies : PHP, HTML, CSS, JavaScript, SQL/MySQL, PDO, Composer, Stripe en environnement de test.
