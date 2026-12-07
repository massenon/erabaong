# ERABA : actions à mener

Suivi après l'implémentation des étapes 1 à 7 (sécurité, SEO, performance, leads, dashboard, CMS/médiathèque, maintenance), de la migration vers Quill et du retrait de Filament. Le détail des fonctionnalités est dans [fonctionnalites-admin.md](fonctionnalites-admin.md).

## 1. À faire avant la mise en ligne

### 1.1 Migrer la base et convertir le contenu

```bash
php artisan migrate
php artisan content:convert-rich-text --dry-run
php artisan content:convert-rich-text
php artisan storage:link        # si public/storage n'existe pas
```

Migrations ajoutées :

| Migration | Effet |
|---|---|
| `add_indexes_to_visits_table` | Index pour accélérer le dashboard |
| `add_status_to_lead_tables` | Statut + date de traitement sur contacts, initiations, guidances, visites. Les visites `pending` deviennent `new` |
| `create_newsletter_subscribers_table` | Inscrits à la newsletter |
| `add_traffic_source_to_visits_table` | Provenance des visites (référent, source, UTM) |
| `create_media_table` | Médiathèque |
| `create_pages_table` | Pages libres du site |
| `create_activity_log_table` (+ 2) | Journal d'activité |
| `add_visitor_id_to_visits_table` | Identifiant anonyme de visiteur (visiteurs uniques fiables) |
| `create_click_events_table` | Clics WhatsApp, téléphone, e-mail, chat |
| `create_newsletter_campaigns_table` | Campagnes de newsletter |
| `create_static_pages_table` | Textes et SEO des pages d'origine |

`content:convert-rich-text` convertit les anciens textes (texte brut ou HTML Summernote) en HTML nettoyé pour Quill. `--dry-run` affiche seulement le nombre d'enregistrements concernés.

### 1.2 Planificateur de tâches (cron) : indispensable pour les sauvegardes

Sans cette tâche, aucune sauvegarde automatique n'a lieu. Sur le serveur :

```
* * * * * cd /chemin/du/site && php artisan schedule:run >> /dev/null 2>&1
```

Tâches planifiées : `newsletter:send-pending` (chaque minute), `backup:clean` (01h00), `backup:run` (01h30), `activitylog:clean` (02h00). L'écran **Administration > Système** indique si le planificateur tourne.

### 1.3 Sauvegardes : `mysqldump`

La sauvegarde de la base a besoin de `mysqldump`. S'il n'est pas dans le PATH du serveur, renseigner dans `.env` :

```
DB_DUMP_PATH=C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin
BACKUP_NOTIFICATION_EMAIL=contact@erabaong.com   # facultatif : alerte e-mail en cas d'échec
```

Lancer une première sauvegarde depuis **Administration > Sauvegardes** et vérifier qu'elle apparaît. Les archives contiennent le fichier `.env` : à conserver aussi hors du serveur.

### 1.4 Réglages à renseigner (Administration > Réglages)

- Coordonnées de l'entreprise et **horaires** (affichés dans l'en-tête et le pied de page).
- **E-mail destinataire des alertes** et, si souhaité, webhook Slack.
- Titre du site, meta description par défaut, **image de partage 1200 × 630** (l'image par défaut `sliders/1.jpg` fait 628 × 471).
- Google Analytics, Pixel Meta, code Search Console.
- **Chat en direct** : créez un compte gratuit sur tawk.to, copiez l'identifiant de propriété (24 caractères) et du widget dans Réglages > Outils de mesure. Le chat n'apparaît qu'après acceptation des cookies.
- **Newsletter** : `NEWSLETTER_BATCH_SIZE` (défaut 40 e-mails par minute) à régler selon la limite d'envoi de votre hébergeur SMTP, et configurer `MAIL_*` dans `.env` (expéditeur `MAIL_FROM_ADDRESS`).

### 1.5 Fichiers morts à supprimer à la main

Les suppressions ont été refusées pendant la session (projet hors git, donc irréversible) et n'ont pas été contournées :

- [ ] `app/Providers/RouteServiceProvider.php`
- [ ] `app/Http/Controllers/Auth/RegisteredUserController.php`
- [ ] `resources/views/auth/register.blade.php`
- [ ] `resources/views/welcome.blade.php`
- [ ] `resources/views/pages/post-single.blade.php`
- [ ] `composer.json.bak` et `composer.lock.bak` (sauvegardes faites avant la suppression de Filament)

### 1.6 Consentement cookies

Un bandeau de consentement s'affiche dès qu'un outil tiers est configuré (Google Analytics, Pixel Meta, chat Tawk.to). Tant que le visiteur n'a pas accepté, **aucun script tiers n'est exécuté**. Le choix est mémorisé 6 mois et modifiable via « Gérer les cookies » dans le pied de page. Le texte de la page *Politique de confidentialité* doit mentionner ces outils.

Le suivi des contacts directs (clics WhatsApp, téléphone, e-mail) et l'identifiant anonyme de visiteur sont des mesures d'audience propriétaires, sans transmission à un tiers.

### 1.7 Sécurité du serveur

- `composer audit` signale 49 avis de sécurité sur 15 paquets (avant ajout des derniers paquets) : à traiter avec `composer update` après une sauvegarde.
- Dans le `.env` de production : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` en `https://`. L'écran **Système** signale ces points.
- Mots de passe SMTP : le formulaire des réglages affiche encore la valeur actuelle en clair (réservé aux administrateurs). La signature du callback de paiement (`/paiement/callback`) n'a pas été auditée.

## 2. Ce qui reste volontairement limité

- **Pages d'origine** : le référencement (titre, description, image de partage) est modifiable sur les 26 pages. Le **texte** l'est sur les 16 pages éditoriales (FAQ, à propos, enseignements, mentions légales, confidentialité) : le contenu saisi dans l'éditeur remplace alors la mise en page du thème (carrousels et blocs spéciaux compris) ; la bannière de titre et l'adresse sont conservées, et « Rétablir la page d'origine » annule tout. Les pages à formulaire, la boutique, la galerie et l'accueil restent en SEO seul pour ne pas perdre leurs fonctions. La page « sanctuaire » contient surtout des blocs spéciaux : l'import n'y trouve que peu de texte (l'interface avertit).
- **Newsletter** : envoi depuis l'administration, par lots, avec lien de désinscription et en-tête `List-Unsubscribe`. Il n'y a pas de suivi des ouvertures ni des clics, et la délivrabilité dépend de votre fournisseur SMTP (configurez SPF/DKIM pour le domaine). Pour de très gros volumes (plusieurs milliers d'abonnés), un service dédié (Brevo, Mailchimp...) reste préférable.
- **Chat en direct** : fourni par Tawk.to (service tiers gratuit) ; les conversations se gèrent dans leur application. Le tableau de bord compte les conversations ouvertes.
- **Statistiques** : visiteurs uniques comptés par cookie propriétaire (repli sur l'adresse IP pour les anciennes visites) ; un visiteur qui change de navigateur ou efface ses cookies est recompté. Ce n'est pas un remplacement de Google Analytics, qui reste disponible via les réglages.
- **Mises à jour** : volontairement hors de l'interface web (voir l'écran Système pour la procédure).
- Le dossier `eraba-prototype` (maquettes HTML) n'a pas été modifié.
