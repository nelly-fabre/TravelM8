# TravelM8

TravelM8 is a web application for planning trips, built with Symfony.
TravelM8 est une application web de planification de voyages développée avec Symfony.

---

## English

### Overview

TravelM8 helps users prepare a trip from start to finish:

- create trips with dates, number of travellers and a budget;
- add stops by searching for a city (GeoNames autocomplete);
- manage a checklist per trip, updated with AJAX;
- check the five-day weather forecast (OpenWeatherMap);
- share a trip (Web Share API, with a clipboard fallback);
- monitor activity from an administrator dashboard.

### Stack

- PHP 8.4, Symfony, Doctrine ORM, Twig
- MySQL 8.4
- Modular SCSS, vanilla JavaScript, Chart.js, Font Awesome
- APIs: OpenWeatherMap, GeoNames, Pexafy

### Requirements

- PHP 8.4 with the usual extensions (pdo_mysql, intl, mbstring, ctype, iconv)
- Composer
- MySQL 8.x
- Symfony CLI (optional, for the local server)
- API keys: OpenWeatherMap, a GeoNames username, and Pexafy

### Installation

```bash
git clone git@github.com:nelly-fabre/TravelM8.git travelm8
cd travelm8
composer install
```

Create a `.env.local` file at the project root (it is not versioned):

```dotenv
APP_ENV=dev
APP_SECRET=[random_string]
DATABASE_URL="mysql://[user]:[password]@127.0.0.1:3306/travelm8?serverVersion=8.4&charset=utf8mb4"
OPENWEATHER_API_KEY=[your_key]
GEONAMES_USERNAME=[your_username]
PEXAFY_API_KEY=[your_key]
```

Then create the database and run the migrations:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Insert the base roles into the `role` table:

```sql
INSERT INTO role (rolename) VALUES ('ROLE_USER'), ('ROLE_ADMIN');
```

Start the local server:

```bash
symfony serve
# or
php -S 127.0.0.1:8000 -t public
```

### Styles build

SCSS files are compiled to `public/css/style.min.css`. With the Live Sass Compiler extension in VS Code, open `assets/scss/style.scss` and run the compilation, or use any Sass compiler.

### Production deployment

1. Install dependencies without development tools:
    ```bash
    composer install --no-dev --optimize-autoloader
    ```
2. Generate the compiled production configuration:
    ```bash
    composer dump-env prod
    ```
3. Upload the project to the host, with the document root set to the `public/` folder.
4. Do not upload `.git/`, `var/`, `tests/` or `.env.local`. The `.env.local.php` file replaces the `.env` files in production.

### Project structure

```
assets/        SCSS and JavaScript sources
config/        Symfony configuration (security, Doctrine, services)
migrations/    Database migrations
public/        Web entry point and compiled assets
src/           Controllers, entities, forms, services
templates/     Twig templates
```

### License

Educational project, all rights reserved to Nelly Fabre

---

## Français

### Présentation

TravelM8 permet de préparer un voyage du début à la fin :

- créer des voyages avec des dates, un nombre de voyageurs et un budget ;
- ajouter des étapes en recherchant une ville (autocomplétion GeoNames) ;
- gérer une checklist par voyage, mise à jour en AJAX ;
- consulter la météo sur cinq jours (OpenWeatherMap) ;
- partager un voyage (API Web Share, avec repli sur le presse-papiers) ;
- suivre l'activité depuis un tableau de bord administrateur.

### Technologies

- PHP 8.4, Symfony, Doctrine ORM, Twig
- MySQL 8.4
- SCSS modulaire, JavaScript natif, Chart.js, Font Awesome
- APIs : OpenWeatherMap, GeoNames, Pexafy

### Prérequis

- PHP 8.4 avec les extensions usuelles (pdo_mysql, intl, mbstring, ctype, iconv)
- Composer
- MySQL 8.x
- Symfony CLI (facultatif, pour le serveur local)
- Des clés d'API : OpenWeatherMap, GeoNames (un identifiant de compte) et Pexafy

### Installation

```bash
git clone git@github.com:nelly-fabre/TravelM8.git travelm8
cd travelm8
composer install
```

Crée un fichier `.env.local` à la racine (il n'est pas versionné) :

```dotenv
APP_ENV=dev
APP_SECRET=[une_chaine_aleatoire]
DATABASE_URL="mysql://[utilisateur]:[mot_de_passe]@127.0.0.1:3306/travelm8?serverVersion=8.4&charset=utf8mb4"
OPENWEATHER_API_KEY=[ta_cle]
GEONAMES_USERNAME=[ton_identifiant]
PEXAFY_API_KEY=[ta_cle]
```

Puis crée la base et applique les migrations :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Insère les rôles de base dans la table `role` :

```sql
INSERT INTO role (rolename) VALUES ('ROLE_USER'), ('ROLE_ADMIN');
```

Lance le serveur local :

```bash
symfony serve
# ou
php -S 127.0.0.1:8000 -t public
```

### Compilation des styles

Les feuilles SCSS sont compilées dans `public/css/style.min.css`. Avec l'extension Live Sass Compiler de VS Code, ouvre `assets/scss/style.scss` et lance la compilation, ou utilise le compilateur Sass de ton choix.

### Déploiement en production

1. Installe les dépendances sans les outils de développement :
    ```bash
    composer install --no-dev --optimize-autoloader
    ```
2. Génère la configuration compilée de production :
    ```bash
    composer dump-env prod
    ```
3. Transfère le projet sur l'hébergement, en plaçant le document root sur le dossier `public/`.
4. Ne transfère pas `.git/`, `var/`, `tests/` ni `.env.local`. Le fichier `.env.local.php` remplace les fichiers `.env` en production.

### Structure du projet

```
assets/        Sources SCSS et JavaScript
config/        Configuration Symfony (sécurité, Doctrine, services)
migrations/    Migrations de la base de données
public/        Point d'entrée web et ressources compilées
src/           Contrôleurs, entités, formulaires, services
templates/     Vues Twig
```

### Licence

Projet pédagogique, tous droits réservés à Nelly fabre
