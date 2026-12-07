<p align="center"><img src="docs/social-preview.png" alt="ERABA : site et espace d'administration de l'ONG Royaume d'Amour, de Bonheur et d'Abondance" width="100%"></p>

# ERABA

**Site web, boutique et espace d'administration d'une organisation spirituelle béninoise.** Vitrine publique
(enseignements, sanctuaire, actualités, témoignages, galerie), boutique en ligne avec paiement mobile, dons, demandes
de guidance, d'initiation et de visite, et une console d'administration complète pour piloter le contenu, les contacts
et l'audience. Construit avec Laravel 12, **entièrement en français**.

Domaine : **erabaong.com** · Doudoua, Zone Nago, Bénin · ERABA : Royaume d'Amour, de Bonheur et d'Abondance.

---

## Le projet

ERABA transmet les enseignements de Mahou-Adimoula autour du Vodoun et des 16 principes, accueille les visiteurs au
sanctuaire de Doudoua et accompagne ceux qui demandent une guidance. Ce projet réunit en un seul outil la vitrine qui
présente ces enseignements, la boutique et les dons qui financent l'action, et le suivi de chaque demande reçue.

- **Une quarantaine de pages publiques**, adresses lisibles et titres uniques, avec référencement soigné.
- **Boutique et dons** avec paiement par FedaPay et KKiaPay, en mode test ou réel selon la configuration.
- **Tests automatisés** sur la sécurité, le référencement, les demandes, le tableau de bord, le contenu et la maintenance.

## Fonctionnalités

### Site public
| | |
|---|---|
| **Enseignements** | Notre mission, notre histoire, les 16 principes, le guide, le sanctuaire, les rituels, la parole vivante du Vodoun |
| **Accompagnement** | Demandes de guidance spirituelle, de consultation, d'initiation et de visite du sanctuaire |
| **Boutique** | Catalogue de produits, panier, commande et paiement mobile, confirmation de commande |
| **Dons** | Page de soutien et formulaire de don avec paiement en ligne |
| **Actualités et pages libres** | Articles programmables, pages créées depuis l'administration, galerie d'albums, témoignages, FAQ |
| **Newsletter** | Inscription dans le pied de page, désinscription par lien personnel |
| **Protection contre le spam** | Limitation de débit et champ piège invisible sur chaque formulaire |
| **SEO** | Titre, description, canonical, Open Graph, Twitter Card, JSON-LD, fil d'Ariane, plan du site, `robots.txt` |
| **Respect de la vie privée** | Bandeau de consentement : Analytics, Pixel et chat en direct ne se chargent qu'après accord |

### Administration
| | |
|---|---|
| **Tableau de bord** | Période au choix comparée à la précédente : visiteurs uniques, pages vues, formulaires, conversion, rebond, durée de session, demandes à traiter, sources de trafic, contacts directs (WhatsApp, téléphone, e-mail, chat) |
| **Contenu** | Éditeur de texte riche, actualités, produits, pages libres, albums, médiathèque (images optimisées, PDF, vidéos), textes et SEO de toutes les pages d'origine |
| **Demandes** | Contacts, initiations, guidances et visites avec statut, filtres, date de traitement et export CSV sécurisé |
| **Newsletter** | Abonnés, campagnes rédigées et testées, envoi par lots avec progression et interruption |
| **Boutique** | Commandes, produits, catégories |
| **Paramètres** | Informations de l'organisation, horaires, réseaux sociaux, SEO, outils de mesure, alertes, paiements, e-mail |
| **Sécurité et maintenance** | Journaux de connexion, journal d'activité avant/après, sauvegardes nocturnes et à la demande, contrôles de santé |

### Rôles
- **Super-administrateur :** tout, y compris les utilisateurs, les journaux et les sauvegardes.
- **Administrateur :** contenu, demandes, newsletter, commandes et réglages.
- **Éditeur :** contenu uniquement, sans données personnelles.

### Sécurité
- Inscription publique désactivée : les comptes sont créés par un super-administrateur.
- HTML nettoyé avant affichage, valeurs de réglages validées, un secret existant n'est jamais écrasé par une valeur vide.
- Alertes par e-mail et Slack (facultatif) à chaque nouveau formulaire, mots de passe jamais journalisés.
- Aucun secret dans le dépôt : les identifiants se placent dans un fichier d'environnement non versionné.

## Technologies

| Couche | Choix |
|---|---|
| Back-end | **Laravel 12**, PHP 8.2+, MySQL |
| Site public | Blade, thème responsive, JavaScript sans framework applicatif |
| Authentification | Laravel Breeze |
| Paiements | FedaPay, KKiaPay |
| Boutique | darryldecode/cart |
| Images | Intervention Image (réorientation, réduction, miniatures) |
| Contenu | Quill, stevebauman/purify |
| Journaux et sauvegardes | spatie/laravel-activitylog, spatie/laravel-backup |
| Référencement | spatie/laravel-sitemap |
| Qualité | PHPUnit sur SQLite en mémoire |

## Documentation

- [Fonctionnalités de l'administration](docs/fonctionnalites-admin.md) · [Mise en production](docs/deploiement.md)
- [Configuration et commandes de production](docs/commandes-et-env-production.md) · [Actions à mener](docs/actions-a-mener.md)
- Un modèle de configuration de production est fourni dans `.env.production.example`.

---

<sub>Projet ERABA · Doudoua, Bénin · Fondé sur Laravel 12</sub>
