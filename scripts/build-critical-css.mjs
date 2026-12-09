// Génère, pour chaque page publique nommée, une feuille de style « sur mesure » : les règles de app.min.css dont au moins
// un élément existe dans cette page (états :hover et :focus et pseudo-éléments compris), plus celles des classes posées par
// les scripts (menus, volets, validation) et celles dont toutes les classes figurent dans le gabarit Blade de la page
// (éléments conditionnels : promotion, badge, message...).
// Le layout (resources/views/layouts/app.blade.php) insère ce fichier en ligne dans le <head> : plus de feuille de style
// bloquante de 180 Ko, donc une première peinture plus rapide et aucun recalcul de style tardif.
// Une page sans fichier (article, produit, panier, page libre, erreurs) et toute page affichée avec un message (erreur de
// validation, confirmation) ou avec une version personnalisée gardent la feuille complète app.min.css.
//
// Prérequis : un site local qui répond (php artisan serve, ou php -S depuis public/) et le paquet « puppeteer-core »
//             (npm i --no-save puppeteer-core) avec un Chrome installé (variable CHROME_PATH, sinon chemins usuels).
// Usage     : npm run build:front          (feuille de style complète)
//             node scripts/build-critical-css.mjs http://127.0.0.1:8000
// À relancer après toute modification de app.min.css ou de la mise en page d'une page.
import puppeteer from 'puppeteer-core';
import { readFileSync, writeFileSync, mkdirSync, existsSync, readdirSync } from 'node:fs';

const base = (process.argv[2] || 'http://127.0.0.1:8000').replace(/\/$/, '');
const chromePath = process.env.CHROME_PATH || [
    'C:/Program Files/Google/Chrome/Application/chrome.exe',
    '/usr/bin/google-chrome', '/usr/bin/chromium', '/usr/bin/chromium-browser',
].find((p) => existsSync(p));

// nom de route => chemin. Les pages dynamiques (article, produit, panier, page libre) gardent la feuille complète.
const PAGES = {
    'home': '/',
    'contact': '/contact',
    'faq': '/faq',
    'actualites': '/actualites',
    'boutique': '/boutique',
    'a-propos.mission': '/a-propos/notre-mission',
    'a-propos.histoire': '/a-propos/notre-histoire',
    'a-propos.guide': '/a-propos/le-guide-edomahoussi',
    'a-propos.sanctuaire': '/a-propos/le-sanctuaire-soclogbo',
    'a-propos.temoignages': '/a-propos/temoignages',
    'a-propos.galerie': '/a-propos/galerie',
    'enseignements.principes': '/enseignements/les-principes',
    'enseignements.guidance': '/enseignements/guidance-spirituelle',
    'enseignements.consultation': '/enseignements/consultation-personnelle',
    'enseignements.bain-de-purification': '/enseignements/bain-de-purification',
    'enseignements.rituels-de-benediction': '/enseignements/rituels-de-benediction',
    'enseignements.desenvoutement': '/enseignements/desenvoutement',
    'enseignements.les-16-principes': '/enseignements/les-16-principes-de-mahou',
    'enseignements.vodoun-parole-vivante': '/enseignements/le-vodoun-parole-vivante',
    'enseignements.creer-son-paradis': '/enseignements/creer-son-paradis-sur-terre',
    'soutenir.don': '/nous-soutenir/faire-un-don',
    'soutenir.initie': '/nous-soutenir/devenir-initie',
    'soutenir.visite': '/nous-soutenir/organiser-une-visite',
    'legal.mentions': '/mentions-legales',
    'legal.confidentialite': '/politique-de-confidentialite',
    'legal.plan-site': '/plan-du-site',
};

// États posés ou retirés par les scripts (menu ouvert, volet, barre collante...) : ils n'existent pas dans la page au moment
// de la mesure. Une règle qui en contient est conservée si le reste du sélecteur concerne la page (« .show > .dropdown-menu »
// garde sa règle quand la page a un .dropdown-menu). Les messages (alertes, validation) sont rendus par le serveur : une page
// qui en affiche un utilise la feuille complète, et ceux déjà présents dans le gabarit sont repérés par leur classe.
const DYNAMIC = /\.(show|collapsing|collapsed?|opened?|inActive|actived|menu-opened|menu-lock|is-(?!invalid|valid)[a-z]+|disabled|slick-disabled)(?![\w-])/;
// La fenêtre Magnific Popup n'existe qu'après un clic : ses règles sont gardées si la page contient un déclencheur.
const POPUP = /\.mfp-/;

// Largeurs d'écran d'un téléphone et d'un ordinateur : le DOM est le même, seules les requêtes média changent.
const VIEWPORTS = [[390, 844], [1350, 940]];
const fullCss = readFileSync('public/assets/css/app.min.css', 'utf8');
// esbuild (présent avec Vite) minifie le résultat ; sans lui, le fichier reste simplement non minifié.
const minify = await import('esbuild').then((m) => m.transform).catch(() => null);

/* ---- Découpage du CSS source (texte d'origine, sans passer par le CSSOM qui altère les raccourcis contenant var()) ---- */
function skipString(css, i) { const q = css[i]; i++; while (i < css.length && css[i] !== q) { if (css[i] === '\\') i++; i++; } return i; }
function parseRules(css) {
    const items = [];
    let i = 0;
    while (i < css.length) {
        while (i < css.length && /\s/.test(css[i])) i++;
        if (i >= css.length) break;
        if (css.startsWith('/*', i)) { i = css.indexOf('*/', i) + 2; continue; }
        const start = i;
        let paren = 0;
        while (i < css.length && !((css[i] === '{' || css[i] === ';') && paren === 0)) {
            if (css[i] === '"' || css[i] === "'") i = skipString(css, i);
            else if (css[i] === '(') paren++;
            else if (css[i] === ')') paren--;
            i++;
        }
        const prelude = css.slice(start, i).trim();
        if (css[i] === ';') { items.push({ kind: 'aux', text: prelude + ';' }); i++; continue; }
        let depth = 1; const bodyStart = ++i;
        while (i < css.length && depth > 0) {
            if (css[i] === '"' || css[i] === "'") i = skipString(css, i);
            else if (css[i] === '{') depth++;
            else if (css[i] === '}') depth--;
            i++;
        }
        const body = css.slice(bodyStart, i - 1);
        if (/^@(media|supports|layer|container)\b/.test(prelude)) items.push({ kind: 'group', prelude, inner: parseRules(body) });
        else if (prelude.startsWith('@')) items.push({ kind: 'aux', text: `${prelude}{${body}}` });
        else items.push({ kind: 'rule', prelude, text: `${prelude}{${body}}` });
    }
    return items;
}
function splitSelectors(s) {
    const out = []; let depth = 0; let cur = '';
    for (const ch of s) {
        if (ch === '(' || ch === '[') depth++;
        if (ch === ')' || ch === ']') depth--;
        if (ch === ',' && depth === 0) { out.push(cur.trim()); cur = ''; } else cur += ch;
    }
    out.push(cur.trim());
    return out;
}
const tree = parseRules(fullCss);
const allSelectors = new Set();
(function collectSel(items) { for (const it of items) { if (it.kind === 'rule') splitSelectors(it.prelude).forEach((s) => allSelectors.add(s)); else if (it.kind === 'group') collectSel(it.inner); } })(tree);
const selectorList = [...allSelectors];

/* ---- Gabarits Blade : classes citées dans la vue de la page, les mises en page et les partiels inclus ---- */
const VIEWS = 'resources/views/';
const viewFile = (dotted) => { const f = VIEWS + dotted.replace(/\./g, '/') + '.blade.php'; return existsSync(f) ? f : null; };
function classesOf(routeName) {
    const seen = new Set();
    const classes = new Set();
    const visit = (file) => {
        if (!file || seen.has(file)) return;
        seen.add(file);
        const src = readFileSync(file, 'utf8');
        for (const m of src.matchAll(/class\s*=\s*(?:"([^"]*)"|'([^']*)')/g)) {
            for (const t of (m[1] ?? m[2]).split(/[^\w-]+/)) { if (t) classes.add(t); }
        }
        for (const m of src.matchAll(/@(?:include|extends|includeIf|includeWhen|each)\(\s*(?:[^'"]*,\s*)?['"]([\w.-]+)['"]/g)) visit(viewFile(m[1]));
    };
    visit(viewFile('layouts.app'));
    visit(viewFile('pages.' + routeName)); // « a-propos.mission » => pages/a-propos/mission.blade.php
    return [...classes];
}

// Exécuté dans la page : renvoie les sélecteurs (de la liste reçue) qui concernent au moins un élément de la page.
function matchSelectors(selectors, templateClasses, dynamicSource, popupSource) {
    const hasPopup = document.querySelector('.popup-video, .popup-gallery-item') !== null;
    const token = new RegExp(dynamicSource, 'g');
    const inTemplate = new Set(templateClasses);
    const templateHas = (sel) => { const c = sel.match(/\.-?[_a-zA-Z][\w-]*/g); return Boolean(c) && c.every((x) => inTemplate.has(x.slice(1))); };
    const used = [];
    for (const sel of selectors) {
        const clean = sel
            .replace(/::?(before|after|first-line|first-letter|placeholder|selection|marker|backdrop|file-selector-button|-webkit-[\w-]+|-moz-[\w-]+|-ms-[\w-]+)/gi, '')
            .replace(/:(hover|focus|focus-visible|focus-within|active|visited|target|link|any-link)\b/gi, '')
            .trim();
        const rest = clean.replace(token, '').trim();
        const hasState = rest !== clean;
        let ok;
        try {
            if (hasPopup && new RegExp(popupSource).test(sel)) { ok = true; }
            else if (hasState) { ok = !rest || templateHas(rest) || document.querySelector(rest) !== null; }
            else { ok = templateHas(clean) || !clean || document.querySelector(clean) !== null; }
        } catch (e) { ok = true; }
        if (ok) used.push(sel);
    }
    return used;
}

// Propriétés personnalisées (--bs-*, --color-*...) déclarées mais jamais lues par la page : retirées. Une variable lue
// dans une vue ou un script (style en ligne, getPropertyValue) est conservée.
const outsideRefs = new Set();
{
    const walk = (dir) => { for (const f of readdirSync(dir, { withFileTypes: true })) { const p = dir + '/' + f.name; if (f.isDirectory()) walk(p); else if (/\.(php|js)$/.test(f.name)) { for (const m of readFileSync(p, 'utf8').matchAll(/--([\w-]+)/g)) outsideRefs.add(m[1]); } } };
    walk('resources/views'); walk('public/assets/js');
}
function pruneVariables(css) {
    for (let i = 0; i < 6; i++) {
        const used = new Set([...css.matchAll(/var\(\s*--([\w-]+)/g)].map((m) => m[1]));
        const before = css.length;
        css = css.replace(/([{;])--([\w-]+):[^;}]*(;|(?=\}))/g, (m, pre, name) => (used.has(name) || outsideRefs.has(name) ? m : pre));
        if (css.length === before) break;
    }
    return css;
}

const launch = () => puppeteer.launch({ executablePath: chromePath, headless: true, args: ['--no-sandbox'] });
let browser = await launch();
mkdirSync('public/assets/css/pages', { recursive: true });
let total = 0;

for (const [name, path] of Object.entries(PAGES)) {
    const templateClasses = classesOf(name);
    const matched = new Set();
    let ok = true;
    for (const [w, h] of VIEWPORTS) {
        let page; let resp;
        for (let essai = 0; ; essai++) { // une nouvelle tentative (et un nouveau navigateur) si Chrome a été interrompu
            try {
                page = await browser.newPage();
                await page.setViewport({ width: w, height: h });
                resp = await page.goto(base + path, { waitUntil: 'load', timeout: 60000 });
                break;
            } catch (e) {
                if (essai >= 2) { throw e; }
                try { await browser.close(); } catch (_) { /* déjà fermé */ }
                browser = await launch();
            }
        }
        if (!resp || resp.status() !== 200) { console.warn('IGNOREE', name, path, resp && resp.status()); ok = false; await page.close(); break; }
        await page.evaluate(() => document.fonts.ready);
        // Parcourt la page : les carrousels et les listes se préparent à l'approche (module jq chargé à la demande).
        await page.evaluate(async () => {
            for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise((r) => setTimeout(r, 80)); }
            window.scrollTo(0, 0);
        });
        await new Promise((r) => setTimeout(r, 2000));
        for (const sel of await page.evaluate(matchSelectors, selectorList, templateClasses, DYNAMIC.source, POPUP.source)) matched.add(sel);
        await page.close();
    }
    if (!ok) continue;

    // Les règles du carrousel (.slick-*, carousel-*) sont toujours gardées dans les pages qui ont un bloc .slick-carousel :
    // il s'initialise après le chargement (carousel.js), sans elles la piste déborde et la page défile horizontalement.
    const hasCarousel = templateClasses.includes('slick-carousel');
    const ruleUsed = (it) => (hasCarousel && /\.slick-|carousel-/.test(it.prelude)) || splitSelectors(it.prelude).some((s) => matched.has(s));
    const kept = [];
    for (const it of tree) {
        if (it.kind === 'rule') { if (ruleUsed(it)) kept.push(it.text); }
        else if (it.kind === 'group') {
            const inner = it.inner.filter((r) => (r.kind === 'rule' ? ruleUsed(r) : true)).map((r) => r.text ?? '').join('');
            if (inner) kept.push(`${it.prelude}{${inner}}`);
        } else kept.push(it);
    }
    const rulesText = kept.filter((k) => typeof k === 'string').join('');
    // Les @font-face, @keyframes et @property ne sont gardés que s'ils servent aux règles retenues.
    const auxUsed = (t) => {
        if (t.startsWith('@font-face')) {
            const m = t.match(/font-family:\s*["']?([^;"'}]+)/i);
            return Boolean(m) && rulesText.includes(m[1].trim());
        }
        if (t.startsWith('@keyframes') || t.startsWith('@-webkit-keyframes')) return rulesText.includes(t.split(/[\s{]+/)[1]);
        const prop = (t.match(/@property\s+(--[\w-]+)/) || [])[1];
        return Boolean(prop) && rulesText.includes(prop);
    };
    // Adresses des polices : absolues depuis la racine du site (le CSS est en ligne dans la page, plus de chemin relatif).
    let css = kept.map((k) => (typeof k === 'string' ? k : (auxUsed(k.text) ? k.text : ''))).join('')
        .replace(/url\((["']?)\.\.\//g, 'url($1/assets/');
    if (minify) {
        css = (await minify(css, { loader: 'css', minify: true, legalComments: 'none' })).code;
        css = pruneVariables(css);
        css = (await minify(css, { loader: 'css', minify: true, legalComments: 'none' })).code;
    }
    writeFileSync(`public/assets/css/pages/${name}.css`, css);
    total += css.length;
    console.log(name.padEnd(40), css.length, 'octets');
}
await browser.close();
console.log('Total', total, 'octets');
