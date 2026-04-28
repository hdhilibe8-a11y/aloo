# Rapport de projet (10–15 pages)
## Application Web “Matériel d’Emballage” (HDHILI4)

**Auteur**: (à compléter)  
**Établissement / Encadrant**: (à compléter)  
**Date**: (à compléter)  
**Version**: 1.0  

---

## Résumé (Abstract)

Ce projet consiste en une application web de démonstration pour une boutique de **matériel d’emballage** (boîtes carton, ruban adhésif, film étirable, etc.) avec un parcours e‑commerce complet: consultation du catalogue, ajout au panier, authentification, puis **création de commande**. Le projet inclut également une zone **administration** permettant la gestion des produits et la consultation des utilisateurs et commandes.

L’application est réalisée en **PHP** (rendu serveur), avec un panier côté client en **JavaScript**, une base de données **PostgreSQL** pilotée via **PDO**, et des mesures de sécurité basiques mais structurées (sessions, rôles, protection CSRF, validation des entrées).

---

## Table des matières

1. Contexte et objectifs  
2. Périmètre fonctionnel  
3. Analyse des besoins  
4. Choix technologiques  
5. Architecture générale  
6. Modèle de données (Base de données)  
7. Sécurité (authentification, sessions, CSRF, rôles)  
8. API internes et flux principaux  
9. Interface utilisateur (UI/UX)  
10. Installation et exécution (environnement local)  
11. Plan de tests  
12. Limites connues et améliorations possibles  
13. Conclusion  

---

## 1) Contexte et objectifs

### 1.1 Contexte

Le projet “Matériel d’Emballage” est une boutique web locale destinée à illustrer un **mini‑système e‑commerce** simple, exploitable en environnement de développement (type XAMPP/MAMP/LAMP). L’objectif principal est de démontrer:

- un **catalogue produits** issu d’une base de données,
- un **panier** manipulé côté navigateur (JavaScript),
- une **authentification** utilisateur avec rôles (client / admin),
- un **checkout** qui crée une commande et ses lignes (order + order_items),
- un **dashboard d’administration** pour gérer le catalogue.

### 1.2 Objectifs

- **Objectif fonctionnel**: proposer un parcours utilisateur complet (visiteur → client → commande).
- **Objectif technique**: architecture simple, compréhensible, organisée par modules (auth, DB, repositories, API).
- **Objectif sécurité**: introduire des protections essentielles (session, CSRF, validation, rôles).
- **Objectif déploiement local**: fournir un script d’installation de la base et un fonctionnement en local.

---

## 2) Périmètre fonctionnel

### 2.1 Fonctionnalités côté “boutique” (public)

- **Accueil** avec une sélection de produits (“Featured products”).
- **Catalogue**: liste de produits, accès à une fiche produit.
- **Panier**: ajout/retrait/quantités (côté JavaScript).
- **Compte**: inscription et connexion.
- **Checkout**: création d’une commande (persistée en base) avec contrôle du stock.
- Pages “contenu”: **About** / **Contact** (présentation).

### 2.2 Fonctionnalités côté “administration”

- **Accès admin** protégé (rôle requis).
- **Gestion des produits**: création, modification, suppression.
- **Consultation** des utilisateurs et des commandes (liste).

### 2.3 Hors périmètre (non implémenté / optionnel)

- Paiement réel (Stripe/PayPal): non présent (checkout “démo”).
- Livraison (adresses, transporteurs): non présent.
- Historique détaillé client (profil, commandes): minimal.
- Gestion avancée de stock (mouvements, fournisseurs): non présent.

---

## 3) Analyse des besoins

### 3.1 Utilisateurs cibles

- **Visiteur**: consulte les produits, ajoute au panier.
- **Client (customer)**: s’inscrit/se connecte, finalise une commande.
- **Administrateur (admin)**: gère les produits et supervise commandes/utilisateurs.

### 3.2 Exigences fonctionnelles (extraits)

- **EF1 — Catalogue**: lister les produits et afficher la fiche d’un produit.
- **EF2 — Panier**: conserver une liste d’articles (id, quantité) côté navigateur.
- **EF3 — Authentification**: permettre inscription et connexion, maintenir une session.
- **EF4 — Commande**: créer une commande et ses items à partir du panier.
- **EF5 — Administration**: CRUD produits réservé aux admins.

### 3.3 Exigences non fonctionnelles (extraits)

- **ENF1 — Sécurité**: protection CSRF sur toutes les requêtes POST sensibles; stockage sûr des mots de passe.
- **ENF2 — Robustesse**: validation serveur; messages d’erreurs; transactions DB au checkout.
- **ENF3 — Lisibilité**: code séparé en modules (repositories, API handlers, pages).

---

## 4) Choix technologiques

### 4.1 Backend

- **PHP**: pages rendues côté serveur (`public/*.php`), logique métier en `backend/*`.
- **PDO**: couche d’accès aux données, mode erreurs en exception, requêtes préparées.
- **Architecture “simple modules”**:
  - `backend/db.php`: connexion DB
  - `backend/repositories/*`: fonctions de lecture/écriture DB
  - `backend/api/*`: endpoints POST (login/register/order, actions admin)
  - `backend/auth.php` + `backend/csrf.php`: sécurité / sessions / rôle / CSRF

### 4.2 Frontend

- **HTML/CSS**: pages et composants partiels (`public/partials/*`).
- **JavaScript**: gestion du panier (`public/assets/js/cart.js`) et interactions (`public/assets/js/app.js`).

### 4.3 Base de données

- **PostgreSQL**: schéma fourni dans `sql/schema.sql`.
- Choix motivé par:
  - contraintes (CHECK), transactions robustes,
  - extensions utiles (ex: `pgcrypto` pour données de démo),
  - bonne intégration PDO (`pgsql:`).

### 4.4 Environnement de développement

- Projet placé sous `htdocs/…` (XAMPP), avec un dossier `public/` servant de racine web.
- Page `public/setup.php` pour initialiser le schéma DB (à supprimer après usage).

---

## 5) Architecture générale

### 5.1 Organisation des dossiers

- `public/`: pages accessibles via navigateur (UI) + scripts JS/CSS
  - `public/api/*`: “façades” qui incluent les handlers `backend/api/*`
  - `public/admin/*`: interface admin (dashboard)
  - `public/partials/*`: header/footer
  - `public/assets/*`: styles et scripts
- `backend/`: logique serveur (auth, csrf, validation, repositories, API)
- `sql/`: schéma PostgreSQL et données de démonstration

### 5.2 Diagramme logique (vue d’ensemble)

```mermaid
flowchart LR
  B[Navigateur] -->|GET pages| P[public/*.php]
  B -->|POST forms (CSRF)| A[public/api/*.php]
  A --> BA[backend/api/*.php]
  P --> AUTH[backend/auth.php]
  BA --> AUTH
  BA --> CSRF[backend/csrf.php]
  BA --> V[backend/validation.php]
  BA --> R[backend/repositories/*]
  P --> R
  R --> DB[(PostgreSQL)]
  AUTH --> DB
```

### 5.3 Principes de conception

- **Séparation UI / logique**: les pages `public/*.php` s’appuient sur des fonctions “repository”.
- **Séparation “actions POST”**: les formulaires POST pointent sur `public/api/*` qui incluent `backend/api/*`.
- **Réutilisation**: les vérifications `require_login()` / `require_admin()` sont centralisées.

---

## 6) Modèle de données (Base de données)

### 6.1 Schéma relationnel

Le schéma principal se compose de 4 tables:

- `users`: utilisateurs (clients et admins)
- `products`: catalogue
- `orders`: commandes
- `order_items`: lignes de commande

Clés et relations:

- `orders.user_id → users.id`
- `order_items.order_id → orders.id`
- `order_items.product_id → products.id`

### 6.2 Description des tables

#### Table `users`

- **Rôle**: stocker les comptes.
- **Champs clés**: `email` unique, `password_hash` (hash), `role` (admin/customer).
- **Contraintes**: `CHECK` sur `role` pour limiter aux valeurs permises.

#### Table `products`

- **Rôle**: catalogue.
- **Champs clés**: `name`, `description`, `price`, `stock`, `image_url`.
- **Contraintes**: prix \(\ge 0\), stock \(\ge 0\).

#### Table `orders`

- **Rôle**: entête de commande (utilisateur, total, date).
- **Champs clés**: `total_price` calculé au checkout.

#### Table `order_items`

- **Rôle**: détail des produits commandés.
- **Champs clés**: `quantity` \(> 0\), `unit_price` au moment de l’achat (historisation).

### 6.3 Indexation

Le schéma propose des index utiles:

- `idx_orders_user_id` sur `orders(user_id)`
- `idx_order_items_order_id` sur `order_items(order_id)`
- `idx_products_name` sur `products(name)`

Ces index améliorent:

- la consultation des commandes d’un client,
- la récupération des items d’une commande,
- la recherche/filtrage basique par nom de produit.

### 6.4 Données de démonstration

`sql/schema.sql` insère:

- plusieurs produits exemples,
- un compte admin de démo:
  - email: `admin@demo.local`
  - mot de passe: `Admin@12345`

> Remarque: le script SQL utilise `pgcrypto` pour générer un hash bcrypt **dans PostgreSQL** pour le compte admin de démo.

---

## 7) Sécurité (authentification, sessions, CSRF, rôles)

### 7.1 Gestion de session

Les sessions sont démarrées de façon centralisée via `ensure_session_started()`:

- cookie `HttpOnly`, `SameSite=Lax`,
- `secure` activé si HTTPS,
- paramètre `path` cohérent avec la base URL (`app_cookie_path()`).

Le projet normalise le host loopback:

- redirection de `127.0.0.1` ou `[::1]` vers `localhost` sur GET/HEAD,
- but: éviter la séparation de cookies (sessions différentes selon le host).

### 7.2 Authentification

- Inscription: `users_create()` utilise `password_hash()` (hash fort, algorithmie gérée par PHP).
- Connexion: `password_verify()` compare le mot de passe au hash stocké.
- Session: l’utilisateur courant est stocké en `$_SESSION['user']` avec champs `id, name, email, role`.

### 7.3 Autorisation (RBAC simple)

Deux contrôles:

- `require_login()`: redirige vers login si non connecté (avec paramètre `next` sécurisé).
- `require_admin()`: vérifie `role === 'admin'`, sinon renvoie 403 avec page dédiée.

### 7.4 Protection CSRF

Le projet implémente un token CSRF:

- stockage côté session (`$_SESSION['_csrf']`),
- duplication en cookie miroir `ME_CSRF` (HttpOnly, SameSite=Lax),
- vérification à chaque POST via `csrf_verify_post()`,
- usage dans les formulaires via `csrf_input()`.

Ce mécanisme protège les actions sensibles:

- login, register, checkout,
- opérations admin (save/delete produit).

### 7.5 Validation des entrées

Les endpoints `backend/api/*` utilisent `backend/validation.php` (trim, email, money, int…) afin de:

- réduire les erreurs côté base,
- améliorer les messages utilisateurs,
- limiter les entrées malformées.

---

## 8) API internes et flux principaux

### 8.1 Structure

Les endpoints POST sont dans `backend/api/*` et sont exposés via `public/api/*` (simple `require_once`).

Avantages:

- les URLs publiques restent sous `public/`,
- le code métier reste dans `backend/`,
- les pages UI peuvent rester “GET only” et déléguer les actions à `/api/...`.

### 8.2 Flux “Inscription”

1. L’utilisateur soumet `register.php` (POST vers `public/api/register.php`)
2. Vérification CSRF
3. Validation: nom, email, mot de passe \(>= 8\)
4. Unicité email
5. Création utilisateur, login automatique, redirection vers accueil

### 8.3 Flux “Connexion”

1. POST vers `public/api/login.php`
2. Vérification CSRF
3. Validation: email + password non vide
4. Vérification du hash en base
5. Démarrage session utilisateur
6. Redirection:
   - si `next` valide → vers la page demandée,
   - sinon si admin → `admin/index.php`,
   - sinon → `index.php`

### 8.4 Flux “Checkout / création de commande”

1. L’utilisateur valide le panier (POST vers `public/api/order_create.php`)
2. Vérification CSRF + `require_login()`
3. Décodage de `cart_json` (liste `{id, qty}`)
4. Transaction en base:
   - verrouillage des lignes produit (`SELECT ... FOR UPDATE`)
   - contrôle du stock
   - décrément du stock
   - insertion `orders`
   - insertion `order_items`
5. Commit / rollback
6. Message flash + redirection

### 8.5 Flux “Admin: création/modification/suppression produit”

Les endpoints admin (`products_admin_save`, `products_admin_delete`) appliquent:

- `require_admin()` obligatoire,
- `csrf_verify_post()` obligatoire,
- validation des champs (nom, prix, stock…),
- opérations DB via `products_repo.php`,
- messages flash (succès/erreur) + redirection.

---

## 9) Interface utilisateur (UI/UX)

### 9.1 Pages principales

- `public/index.php`: section hero + produits en vedette
- `public/products.php`: catalogue
- `public/product.php`: fiche produit
- `public/cart.php`: panier (JS)
- `public/checkout.php`: passage commande (envoi `cart_json`)
- `public/login.php` / `public/register.php`
- `public/about.php` / `public/contact.php`

### 9.2 Composants partagés

- `public/partials/header.php` / `public/partials/footer.php`
- `public/admin/partials/admin_header.php` / `public/admin/partials/admin_footer.php`

### 9.3 Styles et scripts

- CSS principal: `public/assets/css/styles.css`
- JS:
  - `public/assets/js/cart.js` (panier)
  - `public/assets/js/app.js` (bindings UI)

### 9.4 Expérience utilisateur (principes)

- Navigation simple (catalogue → produit → add → panier → checkout)
- Messages “flash” en session pour feedback (erreurs, succès)
- Stock affiché sur les cartes produits (transparence)

---

## 10) Installation et exécution (environnement local)

### 10.1 Pré‑requis

- Serveur web local (XAMPP/Apache ou `php -S`), PHP 8.x recommandé.
- PostgreSQL démarré.
- Accès à la base et droits de création de tables.

### 10.2 Configuration base de données

Configurer le fichier:

- `backend/config.php`

Exemple (déjà présent):

- host: `127.0.0.1`
- port: `5432`
- dbname: `materiel_emballage`
- user/pass: `postgres` / `postgres`

### 10.3 Initialisation du schéma

Le projet fournit un installeur:

- `public/setup.php`

Procédure:

1. Ouvrir `http://localhost/hdhili4/public/setup.php` (adapter selon votre hôte)
2. Vérifier le message “OK. Executed … statements.”
3. Aller sur `public/` (accueil)
4. **Supprimer `public/setup.php`** après installation (recommandation sécurité).

### 10.4 Lancement de l’application

Deux configurations typiques:

- **Docroot = `public/`**: idéal (URLs propres)
- **Docroot = projet racine** (ex: XAMPP `htdocs/hdhili4`) et navigation via `/public/...`

Le projet tente d’inférer `base_path` automatiquement si `app.base_path` est vide.

### 10.5 Compte admin de démonstration

Après installation via `schema.sql`:

- Email: `admin@demo.local`
- Mot de passe: `Admin@12345`

---

## 11) Plan de tests

### 11.1 Stratégie

Le projet se prête bien à des tests “manuels guidés” (checklist) + quelques tests unitaires possibles (validation/repositories). Ci‑dessous une proposition de plan réaliste pour un projet PHP simple.

### 11.2 Cas de tests fonctionnels (boutique)

- **T1 — Accueil**: les produits en vedette s’affichent (au moins 1 carte).
- **T2 — Catalogue**: la liste se charge, prix et stock visibles.
- **T3 — Fiche produit**: affichage correct; ajout au panier possible.
- **T4 — Panier**:
  - ajout d’un produit, incrément quantité,
  - retrait, suppression,
  - persistance (selon implémentation JS: localStorage ou mémoire).
- **T5 — Inscription**:
  - champs invalides → message erreur,
  - email existant → erreur,
  - succès → connecté.
- **T6 — Connexion**:
  - mauvais mot de passe → erreur,
  - succès → redirection correcte.
- **T7 — Checkout**:
  - sans login → redirection login,
  - panier vide → erreur,
  - stock insuffisant → erreur “Checkout failed … Not enough stock …”,
  - succès → création d’une commande, message “Order #…”.

### 11.3 Cas de tests fonctionnels (admin)

- **A1 — Accès**:
  - non connecté → redirection login,
  - connecté non admin → 403.
- **A2 — Produits (CRUD)**:
  - création valide → visible dans la liste,
  - édition → champs modifiés,
  - suppression → produit absent.
- **A3 — CSRF**:
  - soumission POST sans token → 419.

### 11.4 Tests sécurité (basique)

- **S1 — CSRF**: tenter POST sans `_csrf` → rejet.
- **S2 — Next redirect**: tenter `next=https://evil.tld` → doit être ignoré.
- **S3 — Injection SQL**: vérifier que les requêtes reposent sur des statements préparés (PDO).
- **S4 — Sessions**: vérifier que les cookies ont `HttpOnly` et `SameSite=Lax`.

---

## 12) Limites connues et améliorations possibles

### 12.1 Limites

- **Pas de paiement réel**: le checkout crée une commande sans transaction de paiement.
- **Pas de gestion d’adresse**: pas de table `addresses` ni de choix de livraison.
- **Pas de pagination/recherche avancée**: catalogue simple.
- **Panier côté client**: selon l’implémentation JS, le panier peut être perdu (si non persisté) ou modifiable par l’utilisateur (ce qui est normal); côté serveur, la commande est recalculée à partir des prix DB, mais les quantités restent celles envoyées.

### 12.2 Améliorations recommandées

- **Persistances panier**: sauvegarde serveur (table `carts`) ou localStorage + synchronisation.
- **Historique client**: page “Mes commandes” (listing `orders` filtré par user).
- **Paiement**: intégration Stripe (PaymentIntents) + état de commande.
- **Gestion média**: upload image produit sécurisé (au lieu de `image_url` libre).
- **Hardening sécurité**:
  - rotation de session après login (`session_regenerate_id(true)`),
  - rate limiting sur login,
  - politiques mot de passe (complexité),
  - logs d’audit admin.
- **Qualité**:
  - tests automatisés,
  - CI (lint + tests),
  - refactor vers classes/Services si le projet grandit.

---

## 13) Conclusion

Le projet “Matériel d’Emballage” propose une base solide et pédagogique pour illustrer une application e‑commerce minimaliste: **catalogue**, **panier**, **auth**, **commande** et **admin**. L’architecture, volontairement simple, permet de comprendre rapidement les responsabilités des fichiers et de distinguer la partie UI (pages publiques) de la logique métier (repositories et API).

Les choix techniques (PHP + PDO + PostgreSQL) favorisent la robustesse et la clarté. Les mécanismes de sécurité présents (CSRF, sessions, rôles) constituent un socle adapté à un projet de démonstration, tout en laissant de nombreuses possibilités d’amélioration pour un contexte de production (paiement, livraison, durcissement sécurité, tests).

---

## Annexes

### Annexe A — Fichiers clés du projet (référence)

- Backend:
  - `backend/config.php` (config DB + app)
  - `backend/db.php` (connexion PDO)
  - `backend/auth.php` (sessions + rôles + helpers URL)
  - `backend/csrf.php` (CSRF)
  - `backend/repositories/products_repo.php`
  - `backend/repositories/orders_repo.php`
  - `backend/repositories/users_repo.php`
  - `backend/api/login.php`, `backend/api/register.php`, `backend/api/order_create.php`
  - `backend/api/products_admin_save.php`, `backend/api/products_admin_delete.php`
- Public:
  - `public/index.php`, `public/products.php`, `public/product.php`, `public/cart.php`, `public/checkout.php`
  - `public/login.php`, `public/register.php`, `public/logout.php`
  - `public/admin/index.php`, `public/admin/products.php`, `public/admin/product_edit.php`, `public/admin/users.php`, `public/admin/orders.php`
  - `public/assets/css/styles.css`, `public/assets/js/cart.js`, `public/assets/js/app.js`
  - `public/setup.php` (à supprimer après installation)
- DB:
  - `sql/schema.sql`

### Annexe B — Comment exporter en PDF (suggestion)

1. Ouvrir `RAPPORT_PROJET.md` dans un éditeur Markdown (Cursor/VSCode)  
2. Utiliser une extension “Markdown PDF” ou imprimer depuis un rendu Markdown  
3. Ajuster les sauts de pages via titres et sections si nécessaire  

