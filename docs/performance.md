# Performance du site public : JavaScript et chargement

Ce document explique comment le JavaScript du site public est organisé pour rester léger, et comment le régénérer.

## Organisation des scripts

| Fichier source (`public/assets/js/`) | Rôle | Sortie |
|---|---|---|
| `hero-slider.js` | Diaporama d'ouverture de l'accueil, en JavaScript natif | `app.min.js` |
| `core.js` | Menu mobile, sous-menus, accordéons, panier, barre collante, retour en haut, chargement du module jQuery à la demande | `app.min.js` |
| `jquery-3.7.1.min.js`, `vendor-nice-select.js`, `vendor-slick.js`, `vendor-magnific.js`, `jq-features.js` | jQuery et ses extensions (listes déroulantes stylées, carrousels, fenêtres d'images et de vidéos) | `jq.min.js` |
| `tracking.js` | Clics WhatsApp, téléphone, e-mail et consentement aux cookies | servi tel quel |

- **`app.min.js`** (environ 11 Ko) est chargé par toutes les pages, avec `defer`. Il n'utilise ni jQuery ni Bootstrap JS.
- **`jq.min.js`** (environ 156 Ko, 55 Ko compressé) n'est chargé que par les pages qui en ont besoin :
  - par une balise `<script defer>` posée par `layouts/partials/jq-assets.blade.php` quand la liste déroulante, le carrousel
    ou la fenêtre d'images est visible dès l'ouverture (contact, boutique, guidance, initiation, visite, témoignages,
    principes, galerie, histoire) ;
  - sinon à la demande par `core.js`, par exemple à l'approche d'un carrousel plus bas dans la page (accueil, mission).
- Les attributs `data-bs-toggle="dropdown"` et `data-bs-toggle="collapse"` des vues sont conservés : `core.js` les interprète
  (ouverture et fermeture des sous-menus et des volets, `aria-expanded`, un seul volet ouvert par groupe, Échap).

## Diaporama d'accueil

Le diaporama n'utilise plus Slick. La première diapositive est affichée par le HTML et le CSS seuls (classe `is-active`),
donc l'image principale (LCP) ne dépend d'aucun script. `hero-slider.js` ajoute seulement les flèches, les points, la pause
(WCAG 2.2.2), le défilement automatique, la pause au survol et au focus, le balayage tactile, et il respecte
`prefers-reduced-motion` (pas de défilement automatique). Les images des diapositives suivantes se chargent à la demande.

## Images de fond

Les `<div class="bg-img"><img …></div>` sont en CSS pur (`public/assets/css/a11y.css`) : l'image garde son `alt` et son
`title` et couvre son parent. Plus aucun script ne les convertit en arrière-plan.

## Police d'icônes

`fonts/icomoon-subset.woff2` (environ 3 Ko) ne contient que les 18 icônes utilisées par le site. Pour en ajouter une,
régénérer le sous-ensemble depuis la police complète `fonts/icomoon.woff2` (fonttools : `pyftsubset`, avec les points de
code de l'icône ajoutée, au format `woff2`), puis relancer la construction.

## Régénérer les fichiers

Après toute modification d'un fichier source CSS ou JS du site public : `npm run build:front` (voir
`scripts/build-front-assets.mjs`). Il produit `public/assets/css/app.min.css`, `public/assets/js/app.min.js` et
`public/assets/js/jq.min.js`, qui sont versionnés : aucune étape npm n'est nécessaire en production.

## Mesurer

Mesurer avec Lighthouse sur un serveur qui compresse (gzip) les fichiers texte, comme le fait `public/.htaccess` en
production : le serveur de développement `php -S` ne compresse pas et fausse les résultats de plusieurs centaines de
millisecondes. Répéter la mesure et prendre la médiane : le score varie beaucoup d'une mesure à l'autre.
