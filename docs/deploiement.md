# Lancer ERABA : en local et en production

Prérequis : PHP 8.2+ (extensions `gd`, `mbstring`, `fileinfo`, `zip`, `pdo_mysql`), Composer, Node.js 18+, MySQL 8 / MariaDB 10.6+.

## 1. En local (Windows, Laragon ou PHP + MySQL)

### Première installation

Dans **PowerShell**, depuis le dossier du projet :

```powershell
cd C:\Projects\eraba\eraba-laravel

# 1. Dépendances
composer install
npm install

# 2. Fichier d'environnement
copy .env.example .env
php artisan key:generate

# 3. Base de données : créer la base (Laragon : démarrer MySQL, puis)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS eraba CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Tables, lien des fichiers téléversés, conversion des anciens textes
php artisan migrate
php artisan storage:link
php artisan content:convert-rich-text

# 5. Premier compte administrateur (changez l'e-mail et le mot de passe)
php artisan tinker --execute="App\Models\User::create(['name'=>'Administrateur','email'=>'admin@erabaong.com','password'=>'MOT_DE_PASSE_FORT','role'=>'super-admin']);"

# 6. Fichiers CSS/JS du site
npm run build
```

### Lancer le site

```powershell
php artisan serve
```

- Site public : <http://127.0.0.1:8000>
- Administration : <http://127.0.0.1:8000/login> puis <http://127.0.0.1:8000/admin>

### Lancer avec tout le nécessaire (serveur + file + journaux + Vite) en une commande

```powershell
composer dev
```

### Tâches planifiées en local (newsletter, sauvegardes)

Dans un second terminal, pour tester l'envoi des campagnes et les sauvegardes :

```powershell
php artisan schedule:work
```

### Commandes utiles

```powershell
php artisan test                               # 135 tests (base SQLite en mémoire, sans toucher à MySQL)
php artisan migrate:status                     # état des migrations
php artisan content:convert-rich-text --dry-run
php artisan backup:run                         # sauvegarde manuelle (mysqldump requis : DB_DUMP_PATH)
php artisan newsletter:send-pending            # envoie le prochain lot des campagnes en cours
php artisan optimize:clear                     # vide tous les caches (après modification du .env)
php artisan route:list                         # liste des routes
```

> En local, `MAIL_MAILER=log` : aucun e-mail n'est envoyé, ils sont écrits dans `storage/logs/laravel.log`.
> Les clés FedaPay / KKiaPay se saisissent dans **Administration > Réglages** ; `PAYMENT_LIVE=false` garde le mode test.

## 2. En production

### Préparation du serveur

1. Le **dossier racine web (document root) doit pointer sur `public/`**, jamais sur la racine du projet.
2. Créer la base MySQL et un utilisateur dédié, puis les noter dans le `.env`.
3. Certificat SSL actif (le site doit répondre en `https://`).

### Déploiement (première fois, puis à chaque mise à jour)

Sur le serveur, dans le dossier du projet :

```bash
# Mise à jour du code (git pull, ou envoi des fichiers par FTP/SFTP)
git pull

# Dépendances sans les outils de développement
composer install --no-dev --optimize-autoloader

# CSS/JS : compilez sur le serveur...
npm ci && npm run build
# ... ou compilez en local et envoyez le dossier public/build

# Première fois uniquement : fichier d'environnement
cp .env.production.example .env
nano .env                       # remplacer toutes les valeurs « CHANGER »
php artisan key:generate --force

# Base de données et fichiers
php artisan migrate --force
php artisan storage:link        # première fois uniquement

# Première fois uniquement : conversion des anciens textes pour l'éditeur Quill
php artisan content:convert-rich-text

# Première fois uniquement : compte administrateur
php artisan tinker --execute="App\Models\User::create(['name'=>'Administrateur','email'=>'admin@erabaong.com','password'=>'MOT_DE_PASSE_FORT','role'=>'super-admin']);"

# Droits d'écriture
chmod -R 775 storage bootstrap/cache

# Caches de performance (à relancer après chaque modification du .env ou du code)
php artisan optimize:clear
php artisan optimize
```

### Tâche cron (obligatoire)

Sans elle : pas de sauvegarde automatique, pas d'envoi de newsletter. À ajouter avec `crontab -e` (ou le gestionnaire de tâches cron de l'hébergeur) :

```
* * * * * cd /chemin/vers/eraba-laravel && php artisan schedule:run >> /dev/null 2>&1
```

Aucun worker de file n'est nécessaire.

### Contrôles après déploiement

1. Ouvrir `https://erabaong.com` : le site s'affiche sans erreur.
2. Se connecter sur `/login`, aller dans **Administration > Système** : tous les contrôles doivent être au vert (debug désactivé, HTTPS, planificateur actif).
3. **Administration > Sauvegardes** : lancer une sauvegarde manuelle et vérifier qu'elle apparaît.
4. Envoyer un message depuis le formulaire de contact et vérifier la réception de l'alerte.
5. **Administration > Réglages** : saisir les clés de paiement de production, **puis seulement** passer `PAYMENT_LIVE=true` dans le `.env` et relancer `php artisan optimize`.
6. Vérifier `https://erabaong.com/sitemap.xml` et `https://erabaong.com/robots.txt`, puis soumettre le sitemap dans Google Search Console.

### Fichier `.env` de production

Le modèle complet est dans **`.env.production.example`** (à la racine du projet). Points d'attention :

| Variable | Valeur en production | Pourquoi |
|---|---|---|
| `APP_ENV` | `production` | Active les protections de production |
| `APP_DEBUG` | `false` | Sinon les erreurs exposent des informations sensibles |
| `APP_URL` | `https://erabaong.com` | Liens des e-mails, sitemap, partage social |
| `APP_LOCALE` | `fr` | Langue du site (`lang="fr"`) |
| `SESSION_SECURE_COOKIE` | `true` | Cookies réservés à HTTPS |
| `DB_*` | identifiants MySQL de production | |
| `MAIL_*` | SMTP de l'hébergeur | Formulaires, alertes, newsletter |
| `PAYMENT_LIVE` | `false` puis `true` | `false` = paiements de test ; passer à `true` seulement quand les clés de production sont saisies |
| `DB_DUMP_PATH` | dossier de `mysqldump` si besoin | Sauvegardes de la base |
| `NEWSLETTER_BATCH_SIZE` | selon la limite SMTP | E-mails par minute |

> Après toute modification du `.env` en production : `php artisan optimize:clear && php artisan optimize`.
> Si le site est derrière un proxy ou un CDN qui gère le HTTPS (Cloudflare, répartiteur de charge) et que les liens sortent en `http://`, il faut déclarer le proxy comme fiable (`trustProxies`) : demandez-le-moi.

### Mise à jour ultérieure (rappel)

```bash
php artisan down                                  # facultatif : page de maintenance
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear && php artisan optimize
php artisan up
```

Faites une sauvegarde complète avant (Administration > Sauvegardes).
