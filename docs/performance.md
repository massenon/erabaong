# Performance du site public : JavaScript et chargement

Ce document explique comment le JavaScript du site public est organisé pour rester léger, et comment le régénérer.

## Organisation des scripts

| Fichier source (`public/assets/js/`) | Rôle | Sortie |
|---|---|---|
| `hero-slider.js` | Diaporama d'ouverture de l'accueil, en JavaScript natif | `app.min.js` |
| `core.js` | Menu mobile, sous-menus, accordéons, panier, barre collante, retour en haut, chargement du module jQuery à la demande | `app.min.js` |
| `carousel.js` | Carrousels natifs (mêmes classes `.slick-*` que Slick : feuilles de style inchangées), défilement automatique avec bouton pause | `carousel.min.js` |
| `jquery-3.7.1.min.js`, `vendor-magnific.js`, `jq-features.js` | jQuery et Magnific Popup (fenêtres d'images et de vidéos) | `jq.min.js` |
| `tracking.js` | Clics WhatsApp, téléphone, e-mail et consentement aux cookies | servi tel quel |

- **`carousel.min.js`** (environ 5 Ko) est chargé (`defer`) par les seules pages qui ont un bloc `.slick-carousel` (accueil, mission,
  témoignages, visite) via `@include('layouts.partials.carousel-script')`. Slick et jQuery ne servent plus aux carrousels.
- Les listes déroulantes sont des `<select class="form-control">` natifs (chevron en CSS, `a11y.css`) : plus de Nice Select.
- **`app.min.js`** (environ 11 Ko) est chargé par toutes les pages, avec `defer`. Il n'utilise ni jQuery ni Bootstrap JS.
- **`jq.min.js`** (environ 108 Ko) est chargé à la demande par `core.js` : quand une fenêtre d'images/vidéos (galerie, histoire)
  approche de l'écran (marge de 300 px), ou à la première interaction de l'utilisateur (toucher, clic, clavier). Seules ces deux
  pages le demandent ; une page qui n'en montre aucune au chargement ne l'exécute pas.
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

## CSS sur mesure par page

Chaque page publique nommée (accueil, contact, boutique, etc.) a un fichier `public/assets/css/pages/<nom-de-route>.css` : les règles
de `app.min.css` dont un élément existe dans la page (états `:hover`/`:focus` et pseudo-éléments compris), mesurées à 390 et 1350 px
après un défilement complet. `layouts/app.blade.php` l'insère en ligne dans le `<head>` : aucune feuille de style bloquante.
Sont écartés : les règles sans élément correspondant, les `@font-face`, `@keyframes` et `@property` inutilisés, les propriétés
personnalisées (`--bs-*`...) que rien ne lit. Sont gardés d'office : les états posés par les scripts (`.show`, `.menu-opened`,
`.is-sticky`...) quand le reste du sélecteur concerne la page, et, pour les pages qui ont un bloc `.slick-carousel`, toutes les règles
`.slick-*` et `carousel-*` (la piste déborde sans elles). Une page sans fichier (article, produit, panier, page libre, erreurs) et
toute page affichée avec un message (erreur de validation, confirmation) ou une version personnalisée gardent `app.min.css`.

Régénération, après `npm run build:front`, avec le site local qui répond :

```
npm i --no-save puppeteer-core esbuild
node scripts/build-critical-css.mjs http://127.0.0.1:8000
```

## Polices : préchargement

`layouts/app.blade.php` précharge les quatre polices de texte **et** les deux polices d'icônes (`icomoon-subset.woff2`,
`fa-solid-900.woff2`). Sans les polices d'icônes, la première mise en page se fait avec des glyphes sans police, puis est refaite
à leur arrivée : sur l'accueil (Lighthouse mobile, 14 passes entrelacées) le TBT médian passe de 140 à 89 ms, l'Indice de vitesse de
1436 à 1328 ms, et le pire score de 86 à 97. Essayé sans gain net, donc non gardé : image du bandeau des pages internes en
`fetchpriority="high"` sans `loading="lazy"` (LCP -200 ms, score inchangé) ; préchargement de `fa-brands` ; retrait des polices web (pire).

## Découverte par les agents

`public/.well-known/ard.json` (manifeste ARD, annoncé par `<link rel="ard">`), `public/llms.txt` et `public/robots.txt` décrivent le site aux agents.
Le manifeste doit rester sans avertissement : types de média reconnus, 2 à 5 `representativeQueries` par entrée.

## Mesurer

Mesurer avec Lighthouse sur un serveur qui compresse (gzip) les fichiers texte, comme le fait `public/.htaccess` en
production : le serveur de développement `php -S` ne compresse pas et fausse les résultats de plusieurs centaines de
millisecondes. Répéter la mesure et prendre la médiane : le score varie beaucoup d'une mesure à l'autre.
