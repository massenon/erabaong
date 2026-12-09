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
- **`jq.min.js`** (environ 156 Ko, 55 Ko compressé) est chargé à la demande par `core.js` : quand une liste déroulante, un carrousel
  ou une fenêtre d'images/vidéos approche de l'écran (marge de 300 px), ou à la première interaction de l'utilisateur (toucher,
  clic, clavier). Une page qui n'en montre aucun au chargement ne l'exécute pas.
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

## CSS critique

Chaque page publique nommée (accueil, contact, boutique, etc.) a un fichier `public/assets/css/critical/<nom-de-route>.css` : les
règles de `app.min.css` utilisées par ce qui est visible au chargement, pour six largeurs d'écran. `layouts/app.blade.php` l'insère
en ligne dans le `<head>`, puis charge `app.min.css` sans bloquer l'affichage (`media="print"` puis `all`, avec repli `<noscript>`).
Une page sans fichier critique (article, produit, page libre, erreurs) garde la feuille de style bloquante.

Régénération, après `npm run build:front`, avec le site local qui répond :

```
npm i --no-save puppeteer-core
node scripts/build-critical-css.mjs http://127.0.0.1:8000
```

## Découverte par les agents

`public/.well-known/ard.json` (manifeste ARD, annoncé par `<link rel="ard">`), `public/llms.txt` et `public/robots.txt` décrivent le site aux agents.
Le manifeste doit rester sans avertissement : types de média reconnus, 2 à 5 `representativeQueries` par entrée.

## Mesurer

Mesurer avec Lighthouse sur un serveur qui compresse (gzip) les fichiers texte, comme le fait `public/.htaccess` en
production : le serveur de développement `php -S` ne compresse pas et fausse les résultats de plusieurs centaines de
millisecondes. Répéter la mesure et prendre la médiane : le score varie beaucoup d'une mesure à l'autre.
