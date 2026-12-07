# Fonctionnalités de l'administration

Accès : `/admin` (connexion `/login`). L'inscription publique est désactivée : les comptes sont créés par un super-administrateur.

## Rôles

| Rôle | Accès |
|---|---|
| `super-admin` | Tout, y compris utilisateurs, journaux, sauvegardes, système. Le compte n° 1 est toujours super-admin |
| `admin` | Contenu, demandes (leads), newsletter, commandes, réglages |
| `editor` | Contenu uniquement : actualités, produits, pages, galerie, médiathèque, dashboard sans données personnelles |

## Contenu

| Module | Où | Détails |
|---|---|---|
| Éditeur de texte | Articles, produits, pages | Quill ; images envoyées dans la médiathèque ; HTML nettoyé côté serveur |
| Actualités | Actualités | Création, modification, suppression, **programmation** (date de publication future), SEO par article |
| Pages libres | Pages du site | Pages publiques `/page/{adresse}`, brouillon/publiée, lien dans le pied de page, SEO, présentes dans le sitemap |
| Médiathèque | Médiathèque | Images (réorientées, réduites à 2000 px, recompressées, miniature), PDF, vidéos MP4/WebM ; texte alternatif et titre ; économie d'espace affichée |
| Galerie | Albums | Existant, inchangé |
| Textes et SEO des pages d'origine | Textes et SEO des pages | SEO modifiable sur 26 pages ; texte modifiable sur 16 pages éditoriales avec import du texte actuel, adresse inchangée, retour à l'original en un clic |

## Demandes et contacts (admin)

- Contacts, initiations, guidances, visites : **statut** (Nouveau, En cours, Traité, Transformé en client), filtre par statut, date de traitement.
- **Export CSV** (Excel, séparateur « ; ») de chaque liste, filtré par statut ; protégé contre l'injection de formules.
- Page d'origine enregistrée pour les messages de contact.
- **Newsletter** : formulaire dans le pied de page, liste, recherche, export CSV, désinscription par lien.
- **Campagnes** : rédaction dans Quill, aperçu par e-mail de test, envoi par lots (planificateur), progression en direct, interruption possible, lien de désinscription personnel dans chaque e-mail.
- Alertes : e-mail et Slack (facultatif) à chaque nouveau formulaire ; destinataire réglable.
- Protection anti-spam : limitation de débit et champ piège sur tous les formulaires publics.

## Dashboard

Sélecteur de période (aujourd'hui, 7 jours, 30 jours, mois en cours, personnalisé) ; chaque indicateur est comparé à la période précédente de même durée.

**Contacts directs** : clics WhatsApp, téléphone, e-mail et conversations de chat ouvertes (avec évolution). 7 indicateurs : visiteurs uniques (identifiant anonyme, avec part de visiteurs déjà venus), pages vues, formulaires reçus, taux de conversion, taux de rebond, durée moyenne de session, demandes à traiter (avec temps moyen de réponse). Graphiques : évolution du trafic, sources de trafic (organique, réseaux sociaux, direct, payant, référents), formulaires par type, pages les plus visitées. Les marques `utm_*`, `gclid` et `fbclid` sont reconnues.

## Paramètres

Informations de l'entreprise, horaires, réseaux sociaux, SEO (titre, description, image de partage, plan du site `/sitemap.xml`), outils de mesure (Google Analytics 4, Pixel Meta, Search Console), chat en direct Tawk.to, alertes, paiements, SMTP. Toutes les valeurs sont validées ; une valeur vide ne remplace jamais un secret existant.

## Sécurité et maintenance (super-admin)

| Module | Détails |
|---|---|
| Logs de connexion | Connexions réussies et échouées (adresse IP, navigateur) |
| Journal d'activité | Qui a modifié quoi, quand, avec les valeurs avant/après. Les mots de passe, textes longs et valeurs de réglages ne sont jamais enregistrés. Conservé 12 mois |
| Sauvegardes | Automatiques chaque nuit (01h30) et à la demande ; téléchargement et suppression ; base de données + fichiers téléversés + `.env` |
| Système | Contrôles de santé (debug, HTTPS, planificateur, dernière sauvegarde, espace disque), versions des extensions, procédure de mise à jour |

## SEO et performance (site public)

- Chaque page : titre unique, meta description, canonical, Open Graph, Twitter Card, JSON-LD (organisation, site, fil d'Ariane ; article ; produit).
- `robots.txt` bloque l'administration, la connexion et le tunnel d'achat ; `/sitemap.xml` couvre pages, articles publiés, produits visibles et pages libres.
- Images : `alt` et `title` partout, chargement différé, dimensions du logo fixées.
- Bandeau de consentement : les outils tiers (Analytics, Pixel, chat) ne se chargent qu'après acceptation.
- Scripts en `defer`, compression et cache navigateur (`public/.htaccess`), index sur la table des visites, robots exclus des statistiques.

## Tests

`php artisan test` : 135 tests (sécurité, SEO, leads, dashboard, CMS, médiathèque, maintenance, pages d'origine, campagnes, contacts directs, visiteurs uniques). Les tests utilisent SQLite en mémoire et ne touchent pas la base MySQL.
