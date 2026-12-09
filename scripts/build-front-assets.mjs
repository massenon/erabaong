// Construit les bundles du site public (CSS + JS minifiés).
// Sources conservées : public/assets/css/{fonts,libraries,style,icons,fontawesome,a11y,rich-content}.css
//                      public/assets/js/{hero-slider,core}.js                 -> app.min.js (toutes les pages, JavaScript natif)
//                      public/assets/js/carousel.js                           -> carousel.min.js (pages avec carrousel, defer)
//                      public/assets/js/{jquery-3.7.1.min,vendor-magnific,jq-features}.js
//                                                                             -> jq.min.js (pages avec fenêtre Magnific Popup)
// Sorties : public/assets/css/app.min.css, public/assets/js/app.min.js (layouts/app.blade.php) et jq.min.js
//           (chargé à la demande par core.js : à l'approche d'une fenêtre d'images ou de vidéos, ou à la première interaction).
// Usage : npm run build:front   (à relancer après toute modification d'un fichier source).
import { transform } from 'esbuild';
import { readFileSync, writeFileSync } from 'node:fs';
import { PurgeCSS } from 'purgecss';

let css = ['fonts', 'libraries', 'style', 'icons', 'fontawesome', 'a11y', 'rich-content']
    .map((n) => readFileSync(`public/assets/css/${n}.css`, 'utf8'))
    .join('\n');

// Purge prudente : on ne garde que les sélecteurs retrouvés dans les vues, les classes PHP et les scripts du front.
// La liste blanche couvre les classes posées dynamiquement (Slick, Magnific Popup, Bootstrap JS, éditeur Quill,
// icônes saisies en administration).
const [purged] = await new PurgeCSS().purge({
    content: ['resources/views/**/*.php', 'app/**/*.php', 'public/assets/js/core.js', 'public/assets/js/carousel.js', 'public/assets/js/hero-slider.js', 'public/assets/js/jq-features.js', 'public/assets/js/vendor-magnific.js'],
    css: [{ raw: css }],
    keyframes: false,
    fontFace: false,
    variables: false,
    safelist: {
        // Classes posées par les scripts ou par Bootstrap CSS selon l'état (menu, volets, carrousels, fenêtres d'images).
        // Plus de Bootstrap JS : ses composants modal, offcanvas, toast, tooltip, popover et carousel ne sont donc plus conservés.
        standard: ['html', 'body', /^(slick|mfp|show|fade|collapse|collapsing|active|inActive|open|opened|actived|scrolled|sticky|is-|has-|was-|ql-|fa-|dropdown|disabled|fixed|menu|sub-menu|rotate|animate|visually|skip|rich|wide|progress|work-process|alert|spinner|invalid|valid)/],
        deep: [/slick/, /mfp/],
        greedy: [/^ql-/, /^mfp-/, /^slick-/],
    },
});
css = purged.css;
const outCss = await transform(css, { loader: 'css', minify: true, legalComments: 'none' });
writeFileSync('public/assets/css/app.min.css', outCss.code);

const minify = async (src) => (await transform(src, { minify: true, legalComments: 'none', target: 'es2017' })).code;
const read = (n) => readFileSync(`public/assets/js/${n}.js`, 'utf8');

// Bundle principal : diaporama d'accueil, carrousels et scripts de base, en JavaScript natif (sans jQuery ni Bootstrap JS).
const main = [await minify(read('hero-slider')), await minify(read('core'))];
writeFileSync('public/assets/js/app.min.js', main.join(';\n'));
// Carrousels natifs : chargés (defer) par les pages qui ont un bloc .slick-carousel.
writeFileSync('public/assets/js/carousel.min.js', await minify(read('carousel')));

// Module « jq » : jQuery et ses extensions, chargé seulement quand une page en a besoin.
const jq = [read('jquery-3.7.1.min')];
for (const n of ['vendor-magnific', 'jq-features']) { jq.push(await minify(read(n))); }
writeFileSync('public/assets/js/jq.min.js', jq.join(';\n'));

console.log('OK', outCss.code.length, 'octets CSS /', main.join('').length, 'octets JS principal /', jq.join('').length, 'octets du module jq');
