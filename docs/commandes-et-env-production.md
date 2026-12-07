# ERABA : commandes de lancement et `.env` de production

Version courte. Le guide détaillé (prérequis, contrôles après déploiement, mise à jour) est dans [deploiement.md](deploiement.md).

## En local (PowerShell, MySQL démarré)

```powershell
cd C:\Projects\eraba\eraba-laravel

composer install
npm install

copy .env.example .env
php artisan key:generate

mysql -u root -e "CREATE DATABASE IF NOT EXISTS eraba CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan storage:link
php artisan content:convert-rich-text

# premier compte administrateur (changez l'e-mail et le mot de passe)
php artisan tinker --execute="App\Models\User::create(['name'=>'Administrateur','email'=>'admin@erabaong.com','password'=>'MOT_DE_PASSE_FORT','role'=>'super-admin']);"

npm run build
php artisan serve
```

- Site : <http://127.0.0.1:8000>
- Administration : <http://127.0.0.1:8000/login>
- Tout en une commande (serveur, file, journaux, Vite) : `composer dev`
- Newsletter et sauvegardes en local : dans un second terminal, `php artisan schedule:work`
- Tests : `php artisan test` (sans toucher à MySQL)

En local, les e-mails ne partent pas : ils sont écrits dans `storage/logs/laravel.log`.

## En production

Il faut que le dossier racine web pointe sur `public/`, que le SSL soit actif et que la base MySQL soit créée. Puis, sur le serveur :

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build            # ou compilez en local et envoyez public/build

cp .env.production.example .env    # puis remplacez toutes les valeurs « CHANGER »
php artisan key:generate --force

php artisan migrate --force
php artisan storage:link
php artisan content:convert-rich-text
chmod -R 775 storage bootstrap/cache

php artisan optimize:clear
php artisan optimize
```

Tâche cron (obligatoire pour les sauvegardes et la newsletter) :

```
* * * * * cd /chemin/vers/eraba-laravel && php artisan schedule:run >> /dev/null 2>&1
```

Créez le compte administrateur avec la même commande `tinker` qu'en local. Après toute modification du `.env`, relancez `php artisan optimize:clear && php artisan optimize`.

## Fichier `.env` de production

Modèle : `.env.production.example`, à la racine du projet.

```ini
APP_NAME=ERABA
APP_ENV=production
APP_KEY=                      # généré par key:generate
APP_DEBUG=false
APP_URL=https://erabaong.com
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_FAKER_LOCALE=fr_FR

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_DAILY_DAYS=14
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=CHANGER_nom_de_la_base
DB_USERNAME=CHANGER_utilisateur
DB_PASSWORD=CHANGER_mot_de_passe_fort

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.erabaong.com
MAIL_PORT=587
MAIL_USERNAME=contact@erabaong.com
MAIL_PASSWORD=CHANGER_mot_de_passe_smtp
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="contact@erabaong.com"
MAIL_FROM_NAME="${APP_NAME}"

PAYMENT_LIVE=false            # true seulement quand les clés de production sont saisies
DB_DUMP_PATH=                 # dossier de mysqldump si absent du PATH
BACKUP_NOTIFICATION_EMAIL=contact@erabaong.com
NEWSLETTER_BATCH_SIZE=40      # à régler selon la limite d'envoi SMTP
```

## Paiements en mode test

Le paiement était codé en dur en mode test (FedaPay « sandbox », KKiaPay « sandbox »). En production, aucun vrai paiement n'aurait abouti. Il se pilote maintenant avec la variable `PAYMENT_LIVE` (voir `CheckoutController.php` et `config/services.php`).

Gardez `PAYMENT_LIVE=false` jusqu'à ce que vous ayez saisi les clés de production dans **Administration > Réglages**, puis passez-la à `true`. Les clés FedaPay et KKiaPay se saisissent dans l'administration, pas dans le `.env`.

## À savoir

- **Après le déploiement** : ouvrez Administration > Système, tous les contrôles doivent être au vert. Lancez ensuite une sauvegarde manuelle.
- **Proxy ou CDN** : si le site est derrière un proxy ou un CDN qui gère le HTTPS (Cloudflare, par exemple) et que les liens sortent en `http://`, il faut déclarer le proxy comme fiable dans le code (`trustProxies`).
- **Domaine** : l'adresse `contact@erabaong.com` et le serveur SMTP `smtp.erabaong.com` doivent exister chez l'hébergeur. Les valeurs déjà enregistrées en base dans Administration > Réglages ne sont pas modifiées par le changement de domaine : corrigez-les à la main.
- **Tests** : 135 tests passent (`php artisan test`).
