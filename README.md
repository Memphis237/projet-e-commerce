# ProjetGroupeIV - Site E-commerce

## Description

Site e-commerce développé en PHP/MySQL permettant aux utilisateurs de parcourir un catalogue de produits, gérer leur panier d'achat, passer des commandes, recevoir des factures par email et laisser des avis.

## Fonctionnalités

- Page d'accueil
- Catalogue de produits
- Panier d'achat dynamique
- Système d'inscription et connexion utilisateur
- Processus de commande (checkout)
- Envoi automatique de facture par email (PHPMailer)
- Système d'avis clients
- Page de contact
- Génération de factures

## Technologies Utilisées

- **Backend** : PHP v8.3.14 avec PDO (sécurité contre injections SQL)
- **Base de données** : MySQL v9.1.0
- **Frontend** : HTML5, CSS3, JavaScript
- **Gestion des dépendances** : Composer
- **Envoi d'emails** : PHPMailer
- **Serveur** : Apache


### Pré-requis

- [WampServer](https://www.wampserver.com/) installé sur votre machine (ou tout environnement Apache/PHP local)
- Un navigateur moderne (Chrome, Firefox, etc.)
- Composer


## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/votre-nom-utilisateur/ProjetGroupeIV.git
cd ProjetGroupeIV
```

### 2. Configuration de la base de données

Créez une base de données MySQL :

```sql
CREATE DATABASE ecom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Importez le fichier SQL fourni :

```bash
mysql -u root ecom < database/ecom.sql
```

### 4. Installation des dépendances

Installez PHPMailer via Composer :

```bash
composer install
```

### 5. Configuration de l'envoi d'emails

Modifiez le fichier `components/send_mail.php` avec vos paramètres SMTP :

```php
$mail->Host = 'smtp.example.com';
$mail->Username = 'votre_email@example.com';
$mail->Password = 'votre_mot_de_passe';
```

### 6. Lancer le projet

- Placer le dossier du projet dans le répertoire `www/` de WampServer : `C:/wamp64/www/ProjetGroupeIV/`

- Démarrer le services Apache2 via WAMP.

- Ouvrir un navigateur et accéder à : http://localhost/ProjetGroupeIV/


## Structure du Projet

```
ProjetGroupeIV/
├── components/
│   ├── db.php              # Connexion à la base de données
│   ├── header.php          # En-tête du site
│   ├── footer.php          # Pied de page
│   ├── head.php            # Balises <head> HTML
│   └── send_mail.php       # Envoi d'emails (PHPMailer)
├── database/               
├── images/                 # Images du site
├── pages/
│   ├── accueil.php         # Page d'accueil
│   ├── produits.php        # Liste des produits
│   ├── cart.php            # Panier d'achat
│   ├── login.php           # Connexion
│   ├── inscription.php     # Inscription
│   ├── transaction.php     # Processus de commande
│   ├── facture.php         # Génération de factures
│   ├── avis.php            # Avis clients
│   ├── contact.php         # Page de contact
│   ├── deconnection.php    # Déconnexion
│   └── index.php           # Page d'entrée
├── script/                 # Fichiers JavaScript
├── style/
│   └── style3.css          # Feuille de styles principale
├── vendor/                 # Dépendances Composer (PHPMailer)
├── affichage.php           # Fonctions d'affichage
├── traitement.php          # Traitement des données
├── autoload.php            # Autoloader Composer
├── composer.json           # Configuration Composer
└── README.md
```

## Sécurité

- Utilisation de **PDO avec requêtes préparées** pour éviter les injections SQL
- Hashage des mots de passe utilisateurs
- Validation des données côté serveur

## Tests

Pour tester le projet :

1. Créez un compte utilisateur via la page d'inscription
2. Parcourez le catalogue de produits
3. Ajoutez des produits au panier
4. Passez une commande test
5. Vérifiez la réception de la facture par email

## Base de données

### Tables principales

- **`utilisateurs`** : Comptes utilisateurs (authentification)
  - `id_user`, `mail_user`, `mot_de_passe_user`, `nom_user`, `role_user`

- **`clients`** : Informations détaillées des clients
  - `id_cl`, `id_user`, `nom_cl`, `prenom_cl`, `mail_cl`, `telephone_cl`, `adresse_cl`, `date_naissance_cl`, `id_fid`

- **`produits`** : Catalogue de produits
  - Images stockées directement dans la base de données

- **`commandes`** : Commandes passées par les clients

- **`appartenir`** : Association produits-commandes (détails de commande)
  - `id_app`, `id_com`, `id_prod`, `quantite`

- **`livraison`** : Informations de livraison

- **`lier`** : Liaison commandes-livraison
  - `id_lier`, `id_com`, `id_liv`

- **`fidelite`** : Système de fidélité (non utilisé actuellement)


## Remarques

- Projet réalisé dans un cadre pédagogique. Il ne s'agit pas d'une application de production mais d'un exercice de validation de compétences en intégration web et développement frontend et backend.
- La vente et la sélection des produits restent fictifs.


## Développeurs
- @hannielyao86-hue
- @ikcamara
- @max13003
- @Memphis237

---

⭐ N'oubliez pas de mettre une étoile si ce projet vous a été utile !