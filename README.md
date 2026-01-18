# Backoffice Sportif - Symfony 7.4

Système de gestion d'administration pour une plateforme de produits sportifs avec authentification, gestion d'utilisateurs multi-rôles, gestion multi-étapes des produits et gestion des clients.

```
## 🎥 Démonstration vidéo

La démonstration complète du projet est disponible dans la section Releases :

👉 ▶️ https://github.com/Said2404/Symfony_BACKOFFICE_SPORTIF/releases/tag/v1.0.0

```

## � Installation du projet

### 1. Cloner et installer les dépendances

```bash
git clone https://github.com/Said2404/Symfony_BACKOFFICE_SPORTIF
cd Symfony_backoffice_sportif
composer install
```

### 2. Configuration de la base de données

Créer un fichier `.env.local` à la racine du projet :

```env
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

### 3. Créer la base de données et charger les données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

**Résultat après fixtures :**
- 3 utilisateurs créés (admin, manager, user)
- 8 clients de test importés
- Base prête à l'emploi

### 4. Importer les produits 

```bash
php bin/console app:import-products-csv public/products_import.csv
```

**Note :** Le fichier CSV (`products_import.csv`) est situé dans le répertoire `public/` du projet.

Cela importe 12 produits de test (7 physiques + 5 numériques).

### 5. Lancer le serveur

#### Option 1 : Avec Symfony CLI (recommandé)

```bash
symfony serve -d
```

#### Option 2 : Avec PHP built-in server

```bash
php -S 127.0.0.1:8000 -t public
```

Accéder à **http://localhost:8000**

### 6. Arrêter le serveur

#### Si vous avez utilisé Symfony CLI

```bash
symfony server:stop
```

#### Si vous avez utilisé PHP built-in server

Fermer simplement le terminal ou appuyer sur `Ctrl+C`

### Identifiants de connexion (fixtures)

| Email | Mot de passe | Rôle |
|-------|-------------|------|
| admin@example.com | password123 | ROLE_ADMIN |
| manager@example.com | password123 | ROLE_MANAGER |
| user@example.com | password123 | ROLE_USER |

## 🎯 Fonctionnalités implémentées

### Gestion des Utilisateurs
- ✅ Liste des utilisateurs (ROLE_ADMIN)
- ✅ Créer/Modifier/Supprimer utilisateurs
- ✅ Contrôle d'accès avec Voter
- ✅ Authentification sécurisée (Argon2)

### Gestion des Produits  
- ✅ Formulaire multi-étapes (FormFlow - 6 étapes)
- ✅ Logique conditionnelle :
  - Étape 3 (Logistique) si type = PHYSICAL
  - Étape 4 (Licence) si type = DIGITAL
  - Étape 5 (Confirmation prix) si prix > 100€
- ✅ Liste des produits (tri par prix décroissant)
- ✅ Export CSV (format français avec `;`)
- ✅ Import CSV depuis fichier
- ✅ Voir les détails et supprimer

### Gestion des Clients
- ✅ Liste des clients (ROLE_ADMIN, ROLE_MANAGER)
- ✅ Créer/Modifier/Supprimer clients
- ✅ Validations strictes (email unique, regex prénom/nom/téléphone)
- ✅ Commande CLI pour créer clients

### Frontend
- ✅ Bootstrap 5.3 (CDN)
- ✅ Design responsive et moderne

### Sécurité
- ✅ 3 rôles (ADMIN, MANAGER, USER)
- ✅ Voters pour contrôle d'accès granulaire
- ✅ Protection CSRF sur formulaires

## 🧪 Comment exécuter les tests

```bash
./vendor/bin/phpunit
```

**Résultats :**
- 45 tests unitaires ✅
- 148 assertions
- 100% de réussite (0 erreurs)

Tests couvrant :
- Services (ProductCsvExporter)
- Entités (User, Product, Client)
- Validations (Client)
- Contrôleurs (UserController, ClientController)

## 🖥️ Commandes CLI disponibles

### Importer des produits depuis CSV

```bash
php bin/console app:import-products-csv public/products_import.csv
```

**Format CSV requis :** `name;description;price;type;weight;dimensions;stock;licenseKey;maxDownloads`

Exemple :
```csv
name;description;price;type;weight;dimensions;stock;licenseKey;maxDownloads
Ballon de Foot;Ballon officiel FIFA;150;physical;0.4;22x22x22;50;;
Licence PRO;Licence annuelle;200;digital;;;;;;PRO-2024-001;5
```

### Créer un client (interactif)

```bash
php bin/console app:create-client
```

Demande :
- Prénom
- Nom  
- Email (vérification unicité)
- Téléphone
- Adresse

### Autres commandes Symfony

```bash
# Lister les routes
php bin/console debug:router

# Vider le cache
php bin/console cache:clear

# Créer une migration
php bin/console make:migration
```
