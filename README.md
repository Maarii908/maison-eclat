# Maison Éclat – Projet e-commerce

## Présentation du projet

**Maison Éclat** est un projet réalisé dans le cadre de notre formation. L'objectif est de développer une boutique en ligne dédiée aux produits de beauté et de soins, en utilisant plusieurs technologies.

## Gestion du catalogue avec Strapi

Nous avons utilisé **Strapi** pour créer et gérer le catalogue de produits de la boutique, notamment les produits et leurs catégories.

Le CMS permet de centraliser les données et de les rendre accessibles à travers une API REST.

Dépôt GitHub du projet Strapi :
[https://github.com/Maarii908/cms-headless](https://github.com/Maarii908/cms-headless)

## Manipulation des données avec l'API et Postman

Nous avons utilisé **Postman** pour tester et manipuler les données exposées par l'API Strapi.

Cela nous a permis de :

- Consulter la liste des produits.
- Récupérer les informations détaillées d'un produit.
- Ajouter de nouveaux produits.
- Modifier les informations des produits.
- Supprimer des produits.
- Tester les endpoints de l'API et vérifier les réponses du serveur.

Cette étape nous a permis de comprendre le fonctionnement d'une API REST et les échanges de données avec Strapi.

## Développement de la boutique Maison Éclat

Nous avons développé l'application e-commerce avec **Symfony et PHP**. La boutique exploite les données du catalogue géré dans Strapi pour afficher les produits et permettre aux utilisateurs de gérer leur panier.

## Technologies utilisées

- Symfony et PHP
- Strapi
- Postman
- Docker et Docker Compose
- Twig
- HTML, CSS et JavaScript

## Dépôt GitHub de la boutique

[https://github.com/Maarii908/maison-eclat](https://github.com/Maarii908/maison-eclat)

## Objectif pédagogique

Ce projet nous a permis de mettre en pratique le développement d'une application web, la gestion de contenu avec un CMS Strapi, la manipulation d'une API REST avec Postman et la mise en place d'un environnement de développement avec Docker.

## Espace client et commandes

La boutique propose maintenant un parcours d'achat complet :

- **Tous nos produits** (`/produits`) : les 12 produits du catalogue Strapi, filtres par univers (soins du visage, maquillage, soins du corps) et tri (nouveautés, prix, nom).
- **Fiche produit** (`/produits/{id}`) : grande photo, description, ajout au panier et suggestions « Vous aimerez aussi ».
- **Connexion / inscription** (`/connexion`, `/inscription`) : deux onglets sur une même page, mot de passe chiffré, option « Se souvenir de moi » et limitation des tentatives de connexion.
- **Panier** (`/panier`) : modification des quantités, barre de progression vers la livraison offerte (dès 50 €).
- **Commande** (`/commande`) : réservée aux clients connectés. Coordonnées pré-remplies depuis le compte, choix de la livraison (standard, express ou retrait en boutique) et du paiement. Les prix sont relus dans Strapi au moment de la commande. Le paiement est simulé (projet de formation).
- **Mon compte** (`/compte`) : tableau de bord, historique des commandes avec suivi (en préparation, expédiée, livrée), détail de chaque commande, modification des informations, de l'adresse et du mot de passe.

Les commandes sont enregistrées dans PostgreSQL (entités `Client`, `Commande`, `LigneCommande`). Après un `git clone`, créer les tables avec :

```bash
docker compose up -d
docker compose exec web php bin/console doctrine:migrations:migrate --no-interaction
```

Le site est ensuite accessible sur http://localhost:8001 (Strapi doit tourner sur le port 1337).

## Captures d'écran

### Accueil

![Page d'accueil](docs/captures/01-accueil.jpg)

### Les produits

| Tous les produits | Filtre « Maquillage », prix croissant |
| --- | --- |
| ![Tous les produits](docs/captures/02-tous-les-produits.jpg) | ![Produits filtrés](docs/captures/03-produits-filtre-maquillage.jpg) |

**Fiche produit**

![Fiche produit](docs/captures/04-fiche-produit.jpg)

### Passer une commande

1. On ajoute un produit : le panier s'ouvre sur le côté.

   ![Panier](docs/captures/05-panier-popup.jpg)

2. La page panier récapitule la sélection et indique ce qu'il manque pour la livraison offerte.

   ![Page panier](docs/captures/06-panier.jpg)

3. En cliquant sur « Passer commande », la cliente doit se connecter…

   ![Connexion](docs/captures/07-connexion.jpg)

4. …ou créer son compte dans le second onglet.

   ![Création de compte](docs/captures/08-inscription.jpg)

5. Elle revient directement sur la commande : coordonnées, mode de livraison et paiement. Le total se met à jour selon la livraison choisie.

   ![Livraison et paiement](docs/captures/09-commande-livraison-paiement.jpg)

6. La commande est confirmée.

   ![Commande confirmée](docs/captures/10-commande-confirmee.jpg)

### Mon compte

| Tableau de bord | Mes commandes |
| --- | --- |
| ![Mon compte](docs/captures/11-mon-compte.jpg) | ![Mes commandes](docs/captures/12-mes-commandes.jpg) |

| Détail et suivi d'une commande | Mes informations |
| --- | --- |
| ![Détail d'une commande](docs/captures/13-detail-commande.jpg) | ![Mes informations](docs/captures/14-mes-informations.jpg) |

### Responsive (mobile)

Le site s'adapte aux petits écrans : grilles sur une colonne, filtres et menu du compte qui défilent horizontalement, panier en plein écran.

| Accueil | Produits | Fiche produit | Panier |
| --- | --- | --- | --- |
| ![Accueil mobile](docs/captures/mobile-01-accueil.jpg) | ![Produits mobile](docs/captures/mobile-02-produits.jpg) | ![Fiche produit mobile](docs/captures/mobile-03-fiche-produit.jpg) | ![Panier mobile](docs/captures/mobile-04-panier.jpg) |

| Connexion | Mon compte | Commande | Mes commandes |
| --- | --- | --- | --- |
| ![Connexion mobile](docs/captures/mobile-05-connexion.jpg) | ![Mon compte mobile](docs/captures/mobile-06-mon-compte.jpg) | ![Commande mobile](docs/captures/mobile-07-commande.jpg) | ![Mes commandes mobile](docs/captures/mobile-08-mes-commandes.jpg) |
