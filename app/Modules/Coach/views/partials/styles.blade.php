{{-- Styles des pages Coach (inclus dans la balise <style> du layout). --}}
:root {
  /* Palette « coucher de soleil sur la côte » : nuit violette, rose néon, vert menthe, orange soleil. */
  --bg: #120a1f;
  --card: #1c1230;
  --surface: #271a3f;
  --fg: #fbf0f7;
  --muted: #a99bc0;
  --line: #3a2a56;
  --brand: #ff3e9a;
  --brand-fg: #1d0a1c;
  --brand-soft: #3a1638;
  --brand-gradient: linear-gradient(135deg, #ff3e9a 0%, #ff6f7d 55%, #ff9a4d 100%);
  --accent: #1fe5b0;
  --accent-fg: #062018;
  --accent-soft: #10302f;
  --sun: #ffad5c;
  --sky: #7fb2ff;
  --lilac: #b98cff;
  --good: #8cf07a;
  --danger: #ff5d73;
  --cycle: #ff9fd0;
  --chart: #ff5fae;
  --grid: #2c2044;
  --shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 8px 24px -12px rgba(255, 62, 154, .18);
  --font: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  /* Titres façon affiche (capitales condensées) et logo en écriture néon. */
  --display: "Anton", Impact, "Arial Narrow", sans-serif;
  --script: "Yellowtail", "Brush Script MT", cursive;
  --poster-shadow: 3px 3px 0 rgba(255, 62, 154, .55);
  --radius: 14px;
  --bar-height: 64px;
  color-scheme: dark;
}

* { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; }
body { margin: 0; min-height: 100vh; background: radial-gradient(1100px 520px at 85% -8%, rgba(255, 62, 154, .22), transparent 62%),
  radial-gradient(900px 480px at -5% 0%, rgba(31, 229, 176, .12), transparent 60%),
  radial-gradient(700px 380px at 50% -20%, rgba(255, 154, 77, .14), transparent 65%),
  linear-gradient(180deg, #1b0f30 0%, var(--bg) 480px) fixed; background-color: var(--bg); color: var(--fg); font-family: var(--font); font-size: 16px; line-height: 1.5; }
a { color: var(--brand); }
button, input, select, textarea { font: inherit; color: inherit; }
[hidden] { display: none !important; }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
:focus-visible { outline: 3px solid var(--accent); outline-offset: 2px; }
.page { max-width: 1080px; margin: 0 auto; padding: 0 16px 64px; }
.page.narrow { max-width: 720px; }

/* En-tête du module */
.appbar { position: sticky; top: 0; z-index: 20; display: grid; grid-template-columns: 88px 1fr 88px; align-items: center; height: 56px;
  margin: 0 -16px 12px; padding: 0 8px; background: rgba(18, 10, 31, .82); backdrop-filter: blur(10px); }
.appbar::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 2px; background: linear-gradient(90deg, #1fe5b0, #7fb2ff 30%, #ff3e9a 65%, #ff9a4d); opacity: .85; }
.appbar h1 { margin: 0; display: flex; justify-content: center; align-items: baseline; gap: 6px; line-height: 1; white-space: nowrap; }
.logo-script { font-family: var(--script); font-weight: 400; font-size: 30px; color: #ff6fb8; transform: rotate(-6deg) translateY(2px); display: inline-block;
  text-shadow: 0 0 6px rgba(255, 62, 154, .9), 0 0 18px rgba(255, 62, 154, .55); }
.logo-block { font-family: var(--display); font-weight: 400; font-size: 21px; letter-spacing: .06em; text-transform: uppercase; color: var(--accent);
  text-shadow: 2px 2px 0 rgba(255, 62, 154, .6), 0 0 14px rgba(31, 229, 176, .35); }
.appbar-actions { display: flex; justify-content: flex-end; align-items: center; }
.icon-btn { display: inline-grid; place-items: center; width: 40px; height: 40px; border: 0; border-radius: 50%; background: transparent; color: var(--fg); cursor: pointer; text-decoration: none; }
.icon-btn:hover { background: var(--surface); }
.icon-btn svg { width: 22px; height: 22px; }
/* Les onglets se partagent toute la largeur : jamais de défilement horizontal. */
.tabs { display: flex; gap: 4px; margin: -4px 0 16px; }
.tabs a { position: relative; flex: 1 1 0; min-width: 0; display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 6px; border-radius: 999px; color: var(--muted); font-weight: 800; font-size: 12.5px; letter-spacing: .06em; text-transform: uppercase; text-decoration: none; white-space: nowrap; }
.tabs a span:not(.badge) { overflow: hidden; text-overflow: ellipsis; }
.tabs a svg { width: 18px; height: 18px; }
.tabs a:hover { background: var(--card); color: var(--fg); }
.tabs a.on { background: var(--brand-soft); color: var(--fg); box-shadow: inset 0 -2px 0 var(--brand); }
.tabs a.on svg { color: var(--brand); }
.badge { display: inline-grid; place-items: center; min-width: 18px; height: 18px; padding: 0 5px; border-radius: 9px; background: var(--accent); color: var(--accent-fg); font-size: 11px; font-weight: 800; }
/* Ordinateur et tablette : les onglets restent affichés sous l'en-tête pendant le défilement. */
@media (min-width: 721px) {
  .appbar { margin-bottom: 0; }
  .tabs { position: sticky; top: 56px; z-index: 19; margin: 0 -16px 16px; padding: 8px 16px; background: rgba(18, 10, 31, .82); backdrop-filter: blur(10px); }
}
/* Tablette : icône au-dessus du libellé pour gagner de la largeur. */
@media (min-width: 721px) and (max-width: 960px) {
  .tabs a { flex-direction: column; gap: 2px; padding: 6px 4px; border-radius: 12px; font-size: 11px; letter-spacing: .04em; }
  .tabs .badge { position: absolute; top: 2px; right: calc(50% - 22px); }
}
@media (max-width: 720px) {
  body { padding-bottom: calc(var(--bar-height) + env(safe-area-inset-bottom)); }
  .tabs { position: fixed; left: 0; right: 0; bottom: 0; z-index: 30; margin: 0; gap: 0; justify-content: space-around; overflow: visible;
    height: calc(var(--bar-height) + env(safe-area-inset-bottom)); padding: 6px 2px env(safe-area-inset-bottom);
    background: rgba(18, 10, 31, .96); backdrop-filter: blur(10px); border-top: 1px solid var(--line); }
  /* Barre du bas : libellés en casse normale, sinon « CALENDRIER » ou « HISTORIQUE » débordent sur un petit écran. */
  .tabs a { flex-direction: column; gap: 2px; padding: 4px 0; border-radius: 10px; font-size: 10.5px; font-weight: 700; letter-spacing: 0; text-transform: none; }
  .tabs a svg { width: 22px; height: 22px; }
  .tabs a.on { background: transparent; box-shadow: none; color: var(--brand); }
  .tabs .badge { position: absolute; top: 0; right: calc(50% - 20px); min-width: 16px; height: 16px; font-size: 10px; }
  .toast { bottom: calc(var(--bar-height) + 16px); }
  .composer { bottom: calc(var(--bar-height) + env(safe-area-inset-bottom)); }
}

h1 { font-family: var(--display); font-weight: 400; font-size: 36px; line-height: 1.05; letter-spacing: .02em; text-transform: uppercase; margin: 12px 0 18px; text-shadow: var(--poster-shadow); }
h2 { font-family: var(--display); font-weight: 400; font-size: 20px; line-height: 1.15; letter-spacing: .04em; text-transform: uppercase; margin: 0 0 12px; }
h2 .pill, h2 small { font-family: var(--font); letter-spacing: 0; text-transform: none; vertical-align: middle; }
.muted { color: var(--muted); }
.small { font-size: 14px; }

/* Cartes et grilles */
.grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
.card { background: var(--card); border: 1px solid rgba(255, 255, 255, .04); border-radius: var(--radius); box-shadow: var(--shadow); padding: 18px; min-width: 0; }
.card.wide { grid-column: 1 / -1; }
.card-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; flex-wrap: wrap; margin-bottom: 8px; }
.card-head h2 { margin: 0; }
.hero { position: relative; overflow: hidden; background: linear-gradient(160deg, #6b2266 0%, #4a1d5c 30%, #2a1645 62%, #1c1230 100%); border: 1px solid #6a2f6e; color: var(--fg); }
.hero::before { content: ''; position: absolute; right: -60px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; pointer-events: none;
  background: radial-gradient(circle, rgba(255, 154, 77, .55), rgba(255, 62, 154, .25) 45%, transparent 70%); }
.hero::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 3px; background: linear-gradient(90deg, #1fe5b0, #ff3e9a, #ff9a4d); }
.hero > * { position: relative; }
.hero .big { font-family: var(--display); font-weight: 400; font-size: 34px; line-height: 1.08; letter-spacing: .02em; text-transform: uppercase; text-shadow: var(--poster-shadow); }
.hero .muted { color: var(--muted); }
.hero a { color: var(--fg); }

.alert { border-left: 4px solid var(--accent); }
.list { list-style: none; margin: 0; padding: 0; display: grid; gap: 8px; }
.list li { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 10px 12px; background: var(--surface); border-radius: 12px; }
.list .when { font-weight: 700; min-width: 72px; }
.list .what { flex: 1; min-width: 0; text-decoration: none; }

/* Boutons et formulaires */
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: 0; border-radius: 999px; padding: 10px 18px; font-weight: 800; font-size: 14px; letter-spacing: .06em; text-transform: uppercase; cursor: pointer; text-decoration: none; background: var(--brand-gradient); color: var(--brand-fg); box-shadow: 0 6px 18px -8px rgba(255, 62, 154, .7); }
.btn:hover { filter: brightness(1.08); }
.btn.ghost { background: transparent; color: var(--fg); box-shadow: inset 0 0 0 1.5px var(--line); }
.btn.ghost:hover { box-shadow: inset 0 0 0 1.5px var(--accent); color: var(--accent); filter: none; }
.btn.accent { background: var(--accent); color: var(--accent-fg); box-shadow: 0 6px 18px -8px rgba(31, 229, 176, .7); }
.btn.danger { background: transparent; color: var(--danger); box-shadow: inset 0 0 0 1.5px var(--line); }
.btn.small { padding: 6px 12px; font-size: 13px; }
.btn.strava { background: #fc5200; color: #fff; box-shadow: none; }
.subnav { display: flex; gap: 4px; margin-bottom: 12px; border-bottom: 1.5px solid var(--line); }
.subnav a { padding: 8px 12px; color: var(--muted); font-weight: 800; font-size: 12.5px; letter-spacing: .08em; text-transform: uppercase; text-decoration: none; border-bottom: 2.5px solid transparent; margin-bottom: -1.5px; }
.subnav a.on { color: var(--fg); border-bottom-color: var(--brand); }
.runs li { align-items: flex-start; }
.runs .what { color: inherit; text-decoration: none; }
.runs .what:hover strong { color: var(--brand); }
.runs .when { display: block; font-size: 13px; color: var(--muted); font-weight: 700; }
.runs .tags { display: flex; flex-wrap: wrap; gap: 4px; justify-content: flex-end; }
.pager { display: flex; justify-content: space-between; margin-top: 12px; }
.stats { display: flex; flex-wrap: wrap; gap: 8px 24px; align-items: baseline; }
.glossary summary { list-style: none; display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 12px; }
.glossary summary::-webkit-details-marker { display: none; }
.glossary summary h2 { margin: 0; }
.glossary .info-btn { display: inline-flex; width: 20px; height: 20px; color: var(--muted); }
.glossary .info-btn svg { width: 20px; height: 20px; }
.glossary[open] .info-btn, .glossary summary:hover .info-btn { color: var(--brand); }
.glossary dl { margin: 0 0 14px; padding: 12px 14px; border-radius: 10px; background: var(--bg); font-size: 13px; display: grid; gap: 4px; }
.glossary dt { font-weight: 700; margin-top: 6px; }
.glossary dt:first-child { margin-top: 0; }
.glossary dd { margin: 0; color: var(--muted); }
.subhead { font-size: 12.5px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: var(--accent); margin: 16px 0 6px; }
.on-target { color: var(--good); font-weight: 700; }
.off-target { color: var(--danger); }
.verdict { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 700; background: var(--surface); }
.verdict-reached { color: var(--good); }
.verdict-partial { color: var(--sun); }
.verdict-missed { color: var(--danger); }
.review .btn { margin-top: 10px; }
.steps { list-style: none; margin: 14px 0 0; padding: 0; display: grid; gap: 14px; }
.step { display: grid; grid-template-columns: 28px 1fr; gap: 12px; align-items: start; }
.step p { margin: 2px 0 0; }
.step .actions { margin-top: 8px; }
.step a { color: var(--fg); }
.step-mark { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; background: var(--surface); color: var(--muted); font-weight: 800; font-size: 14px; }
.step.done .step-mark { background: var(--good); color: var(--bg); }
.step.pending .step-mark { box-shadow: inset 0 0 0 2px var(--brand); color: var(--brand); }
.cycle-mark { display: block; font-size: 11px; color: var(--cycle); }
.cycle-mark::before { content: '● '; }
.findings { margin: 0; padding-left: 18px; display: grid; gap: 6px; }
.stack { display: grid; gap: 14px; }
.tiles { display: grid; gap: 12px; }
.tile { display: block; background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); padding: 14px 16px; color: inherit; text-decoration: none; }
a.tile:hover { border-color: rgba(255, 62, 154, .5); }
.tile-head { display: flex; gap: 10px; align-items: center; }
.tile-head > span:last-child { display: grid; }
.tile-icon { display: inline-grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--brand-soft); color: var(--brand); }
.tile-icon svg { width: 20px; height: 20px; }
.tile-type { font-weight: 800; font-size: 12.5px; letter-spacing: .08em; text-transform: uppercase; }
.tile h3 { margin: 10px 0 8px; font-family: var(--display); font-weight: 400; font-size: 22px; line-height: 1.15; letter-spacing: .03em; text-transform: uppercase; }
.record-badge { margin: -2px 0 8px; padding: 6px 10px; border-radius: 10px; background: var(--brand-soft); color: var(--fg); font-size: 14px; font-weight: 600; }
.tile-stats { display: flex; gap: 24px; flex-wrap: wrap; }
.tile-stats div { display: grid; }
.tile-stats strong { font-family: var(--display); font-weight: 400; font-size: 22px; letter-spacing: .02em; }
.tile-map { height: 180px; margin-top: 12px; border-radius: 10px; overflow: hidden; background: var(--surface); }
.tile-map.map { height: 180px; pointer-events: none; } /* un clic sur la carte ouvre la course (lien de la tuile) */
.tile-map .leaflet-container { background: #1c1230; }
.tile-route { display: block; width: 100%; height: 100%; background: var(--surface); }
.tile-route path { fill: none; stroke: var(--brand); stroke-width: 3; stroke-linejoin: round; stroke-linecap: round; }
.exploit-group { margin-bottom: 20px; }
.exploit-group h2 { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; margin-bottom: 8px; }
.exploit-group h2 strong { color: var(--accent); }
.versus-score { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 12px; margin: 4px 0 14px; font-weight: 600; }
.versus-score span:last-child { text-align: right; }
.versus-score strong { font-family: var(--display); font-weight: 400; font-size: 34px; color: var(--brand); text-shadow: 0 0 14px rgba(255, 62, 154, .45); }
.versus-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }
.versus-list li { display: grid; grid-template-columns: 1fr 88px 88px; align-items: center; gap: 10px; padding: 10px 12px; background: var(--surface); border-radius: 12px; }
.versus-list .versus-head { background: none; padding-block: 0; font-size: 13px; }
.versus-label small { display: block; }
.versus-value { text-align: right; color: var(--muted); }
.versus-value.win { color: var(--accent); font-weight: 700; }
.records { list-style: none; margin: 0; padding: 0; display: grid; gap: 6px; }
.records a { display: grid; grid-template-columns: 1fr auto; gap: 2px 12px; padding: 10px 12px; background: var(--surface); border-radius: 12px; color: inherit; text-decoration: none; }
.records a:hover { background: #33224f; }
.records strong { font-family: var(--display); font-weight: 400; font-size: 19px; letter-spacing: .02em; color: var(--brand); text-align: right; }
.map-card { padding: 0; overflow: hidden; }
/* isolation : les calques de Leaflet (z-index 400 et plus) restent sous la barre du haut et les onglets. */
.map { isolation: isolate; height: 320px; width: 100%; background: #1c1230; }
/* Carte claire OpenStreetMap passée en sombre : couleurs inversées puis teintes remises en place. */
.map .leaflet-tile-pane { filter: invert(1) hue-rotate(200deg) brightness(.85) contrast(.9) saturate(.7) sepia(.15); }
.map .leaflet-control-attribution { background: rgba(28, 18, 48, .85); color: var(--muted); }
.map .leaflet-control-attribution a { color: var(--fg); }
@media (max-width: 720px) { .map { height: 240px; } }
.recovery { display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 10px; }
.recovery div { background: var(--surface); border-radius: 12px; padding: 10px; }
.recovery .stat { font-size: 28px; }
.btn:disabled { opacity: .5; cursor: default; }
.actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-top: 12px; }
form.inline { display: inline; }
.form { display: grid; gap: 14px; }
.row { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); }
.field { display: grid; gap: 4px; min-width: 0; }
.field > span { font-size: 13px; font-weight: 700; color: var(--muted); }
.field input, .field select, .field textarea { width: 100%; border: 1.5px solid var(--line); border-radius: 10px; background: var(--surface); padding: 9px 11px; font-size: 16px; }
.field textarea { min-height: 80px; resize: vertical; }
.field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--brand); }
.errors { background: #3d1428; color: #ffb3c6; border-radius: 12px; padding: 10px 14px; font-size: 14px; }
.section { margin-bottom: 16px; }
.section h2:not(:first-child) { margin-top: 8px; }
.check { display: inline-flex; align-items: center; gap: 8px; font-size: 15px; cursor: pointer; }
.check input { width: 18px; height: 18px; accent-color: var(--brand); }
.checks { display: flex; flex-wrap: wrap; gap: 8px 18px; }
fieldset { border: 1.5px solid var(--line); border-radius: 12px; padding: 10px 14px; display: grid; gap: 8px; margin: 0; }
legend { font-weight: 700; padding: 0 6px; }
.avail { display: grid; gap: 6px; }
.avail-row { display: grid; grid-template-columns: minmax(110px, 1fr) minmax(90px, 1fr) minmax(110px, 1fr); gap: 8px; align-items: center; }
details.add { margin-top: 12px; }
details.add summary { cursor: pointer; font-weight: 700; color: var(--brand); margin-bottom: 10px; }
.add-row { margin-top: 12px; align-items: end; }
.table { border-collapse: collapse; width: 100%; font-size: 14px; margin: 8px 0; }
.table th, .table td { text-align: left; padding: 6px 8px; border-bottom: 1px solid var(--line); }
.scale { display: flex; gap: 4px; flex-wrap: wrap; }
.scale label { position: relative; cursor: pointer; }
/* Bouton radio caché sous sa pastille : sans taille fixe, il prenait la largeur de .field input et élargissait la page sur mobile. */
.scale input { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; padding: 0; opacity: 0; pointer-events: none; }
.scale span { display: inline-grid; place-items: center; min-width: 34px; height: 34px; padding: 0 6px; border-radius: 10px; background: var(--surface); border: 1.5px solid var(--line); font-weight: 700; font-size: 14px; }
.scale input:checked + span { background: var(--brand); color: var(--brand-fg); border-color: var(--brand); }
.scale input:focus-visible + span { outline: 3px solid var(--accent); outline-offset: 2px; }
.quick { display: grid; gap: 10px; }
.quick .field > span { margin-bottom: 2px; }
.cal .day.unavailable { background: repeating-linear-gradient(135deg, var(--card), var(--card) 6px, var(--surface) 6px, var(--surface) 12px); }
.cal .unavail { font-size: 11px; color: var(--muted); font-style: italic; }
/* Fitness */
.fitness-link { display: flex; align-items: center; gap: 12px; padding: 14px 18px; color: inherit; text-decoration: none; }
.fitness-link:hover { box-shadow: inset 0 0 0 1px rgba(31, 229, 176, .5); }
.fitness-link > span:nth-child(2) { flex: 1; min-width: 0; }
.fitness-arrow { font-size: 24px; color: var(--muted); line-height: 1; }
.muscles { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.muscle { padding: 3px 10px; border-radius: 999px; background: var(--accent-soft); color: var(--accent); font-size: 13px; font-weight: 600; }
.entries { display: grid; gap: 10px; }
.entry { grid-template-columns: minmax(160px, 2fr) repeat(3, minmax(70px, 1fr)); align-items: end; }
@media (max-width: 560px) { .entry { grid-template-columns: repeat(2, minmax(0, 1fr)); } .entry-exercise { grid-column: 1 / -1; } }
.exercise-item { display: block; }
.exercise-item summary { cursor: pointer; }
.exercise-item form { margin-top: 12px; }
.proposed-exercises { list-style: none; padding: 0; max-height: none; }
.proposed-exercises li { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding: 8px 0; border-top: 1px solid var(--line); }
.proposed-exercises li > span:first-child { display: grid; min-width: 0; }
.proposed-exercises .actions { margin: 0; }
.weight-form { display: flex; gap: 8px; align-items: end; flex-wrap: wrap; margin-top: 12px; }
.weight-form .field { flex: 1 1 120px; }

/* Graphiques */
.chart { width: 100%; height: auto; display: block; overflow: visible; }
.chart .grid-line { stroke: var(--grid); stroke-width: 1; }
.chart .axis-label { fill: var(--muted); font-size: 11px; }
.chart .line { fill: none; stroke: var(--chart); stroke-width: 2; stroke-linejoin: round; stroke-linecap: round; }
.chart .dot { fill: var(--chart); stroke: var(--card); stroke-width: 2; }
.chart .hit { fill: transparent; cursor: pointer; }
.chart .hit:hover + .dot, .chart .bar:hover { opacity: .8; }
.chart .bar { fill: var(--chart); }
.chart .bar.current { fill: var(--accent); }
.chart-tip { position: absolute; pointer-events: none; background: var(--fg); color: var(--bg); font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 6px; white-space: nowrap; transform: translate(-50%, -130%); }
.chart-box { position: relative; }
.chart-data summary { cursor: pointer; font-size: 13px; color: var(--muted); margin-top: 6px; }
.chart-data table { border-collapse: collapse; font-size: 13px; margin-top: 6px; }
.chart-data td, .chart-data th { padding: 2px 10px 2px 0; text-align: left; }
.stat { font-family: var(--display); font-weight: 400; font-size: 36px; line-height: 1.1; letter-spacing: .02em; background: var(--brand-gradient); -webkit-background-clip: text; background-clip: text; color: transparent; }

/* Calendrier */
.cal-nav { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
.cal-nav h1 { margin: 0; font-size: 28px; }
.cal-title { text-align: center; }
.cal { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }
.cal .dow { font-size: 12px; font-weight: 700; color: var(--muted); text-align: center; text-transform: capitalize; }
.cal .day { background: var(--card); border-radius: 12px; min-height: 110px; padding: 6px; display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.cal .day.past { opacity: .6; }
.cal .day.today { box-shadow: inset 0 0 0 2px var(--accent); }
.cal .num { font-size: 12px; font-weight: 700; color: var(--muted); }
.sess { border: 0; text-align: left; width: 100%; border-radius: 8px; padding: 5px 6px; font-size: 12px; line-height: 1.3; background: var(--brand-soft); color: var(--fg); cursor: pointer; border-left: 3px solid var(--brand); }
.sess strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.sess.done { border-left-color: var(--good); }
.sess.cancelled { opacity: .55; text-decoration: line-through; border-left-color: var(--muted); }
.sess.free { display: block; background: var(--surface); border-left-color: var(--good); text-decoration: none; }
.sess.t-intervals, .sess.t-tempo { border-left-color: var(--accent); }
.sess.t-test, .sess.t-race { border-left-color: var(--lilac); }
.sess.t-fitness { border-left-color: var(--sky); background: var(--surface); }
.sess.t-fitness.done { border-left-color: var(--good); }
.planned-items { list-style: none; padding: 0; margin: 8px 0; display: flex; flex-direction: column; gap: 10px; }
.planned-items li { background: var(--surface); border-radius: 10px; padding: 8px 10px; }
.planned-items .tips { margin: 4px 0 0; padding-left: 18px; font-size: 13px; }
@media (max-width: 720px) {
  .cal { grid-template-columns: 1fr; }
  .cal .dow, .cal .day.empty-day { display: none; }
  .cal .day { min-height: 0; flex-direction: row; flex-wrap: wrap; align-items: center; }
  .cal .num { min-width: 64px; }
  .sess { width: auto; flex: 1; }
}
dialog { border: 0; border-radius: var(--radius); padding: 20px; max-width: min(520px, calc(100vw - 32px)); width: 100%; background: var(--card); color: var(--fg); box-shadow: var(--shadow); }
dialog::backdrop { background: rgba(18, 10, 31, .65); backdrop-filter: blur(2px); }
dialog h2 { margin-top: 0; }
.motivation video { display: block; width: 100%; max-height: 70vh; border-radius: 12px; background: #000; margin-bottom: 12px; }
.desc { white-space: pre-line; }

/* Chat */
.chat { display: flex; flex-direction: column; gap: 12px; padding-bottom: 8px; }
.bubble { max-width: 85%; padding: 10px 14px; border-radius: 16px; background: var(--card); box-shadow: var(--shadow); overflow-wrap: anywhere; }
.bubble.user { align-self: flex-end; background: var(--brand-gradient); color: var(--brand-fg); border-bottom-right-radius: 4px; white-space: pre-line; }
.bubble.assistant { align-self: flex-start; border-bottom-left-radius: 4px; }
.bubble.assistant p { margin: 0 0 8px; }
.bubble.assistant p:last-child { margin-bottom: 0; }
.bubble.assistant ul, .bubble.assistant ol { margin: 4px 0 8px; padding-left: 20px; }
.proposal { align-self: stretch; border: 2px solid var(--brand); }
.proposal.accepted { border-color: var(--good); }
.proposal.refused { border-color: var(--line); opacity: .7; }
.proposal ul { margin: 8px 0; padding-left: 18px; font-size: 14px; max-height: 260px; overflow: auto; }
.composer { position: sticky; bottom: 0; display: flex; gap: 8px; padding: 12px 0; background: var(--bg); }
.composer textarea { flex: 1; border: 1.5px solid var(--line); border-radius: 14px; background: var(--card); padding: 10px 12px; min-height: 48px; max-height: 200px; resize: vertical; font-size: 16px; }
.typing { align-self: flex-start; color: var(--muted); font-size: 14px; font-style: italic; }
.conv-list a { color: inherit; text-decoration: none; }
.pill { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; background: var(--surface); color: var(--muted); }
.pill.pending { background: var(--accent); color: var(--accent-fg); }

.toast { position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%); background: var(--fg); color: var(--bg); padding: 10px 18px; border-radius: 999px; font-weight: 600; font-size: 14px; box-shadow: var(--shadow); z-index: 10; max-width: calc(100vw - 32px); text-align: center; animation: toast 5s forwards; }
.toast.sync { animation: none; }
.toast.sync.fade { animation: toast 10s forwards; }
.toast a { color: inherit; text-decoration: underline; }
.spinning svg { animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.suggest { margin-top: 12px; padding: 12px 14px; border-radius: 10px; background: var(--accent-soft); border-left: 3px solid var(--accent); }
.suggest p { margin: 0 0 8px; }
.token { display: inline-block; padding: 6px 10px; border-radius: 8px; background: var(--bg); font-size: 14px; word-break: break-all; user-select: all; }
.suggest .actions { display: flex; gap: 8px; margin: 0; }
.after-steps { display: flex; gap: 6px; flex-wrap: wrap; margin: 10px 0 12px; padding: 0; list-style: none; font-size: 13px; }
.after-steps li { padding: 3px 10px; border-radius: 999px; background: var(--surface); color: var(--muted); }
.after-steps li.done { color: var(--good); }
.after-steps li.current { color: var(--fg); box-shadow: inset 0 0 0 1.5px var(--brand); }
@keyframes toast { 0%, 85% { opacity: 1; } 100% { opacity: 0; visibility: hidden; } }
