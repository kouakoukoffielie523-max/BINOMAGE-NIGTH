<?php




?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Inscription — Binômage Night</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Sora:wght@600;700;800&display=swap">
<style>
/* Layout : deux colonnes sur grand écran (présentation à gauche, carte d'inscription à droite), une colonne sur mobile.
   Binômage Night — thème bordeaux & beige : bordeaux profond dominant, bordeaux vif pour les actions,
   beige pour les accents, ivoire pour les cartes. */
:root {
  --night: #3B0D1A;          /* bordeaux très profond (fonds, titres) */
  --royal: #8E2340;          /* bordeaux vif : éléments interactifs sur carte claire */
  --electric: #8E2340;
  --electric-bright: #A83552;
  --violet: #5A1426;         /* bordeaux intermédiaire */
  --gold: #E6D3B3;           /* beige : accents, icônes, bouton principal */
  --white: #FBF6EE;          /* ivoire : cartes et textes clairs */
  --soft: #F3E9DA;           /* beige clair : fonds secondaires */
  --ink: #3B0D1A;
  --muted: #6B5550;
  --line: #E4D6C2;
  --border-control: #8C7565;
  --danger: #B3261E;
  --danger-bg: #FDECEA;
  --grad-wine: linear-gradient(120deg, #A83552 0%, #5A1426 100%);
  --font-display: "Sora", "Segoe UI", system-ui, sans-serif;
  --font-body: "DM Sans", "Segoe UI", system-ui, sans-serif;
  color-scheme: dark;
}
* { box-sizing: border-box; }
body { margin: 0; }
img { max-width: 100%; }
[hidden] { display: none !important; }
html {
  scroll-behavior: smooth;
  scroll-padding-top: 24px;
}
body {
  background-color: var(--night);
  background-image:
    radial-gradient(70vmax 55vmax at 105% -10%, rgba(168,53,82,.5), transparent 60%),
    radial-gradient(60vmax 50vmax at -10% 110%, rgba(142,35,64,.45), transparent 60%),
    linear-gradient(160deg, #2A0912 0%, #4A1122 55%, #651A31 100%);
  background-attachment: fixed;
  color: var(--white);
  font-family: var(--font-body);
  font-size: 16px;
  line-height: 1.55;
  padding-block: 28px 40px;
  padding-left: max(16px, env(safe-area-inset-left, 0px));
  padding-right: max(16px, env(safe-area-inset-right, 0px));
  overflow-x: clip;
  min-height: 100vh;
}

/* Décor animé : halos, particules, lignes dynamiques */
.deco { position: fixed; inset: 0; overflow: hidden; pointer-events: none; z-index: 0; }
.deco::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    radial-gradient(circle, rgba(230,211,179,.95) 0 2px, transparent 3px),
    radial-gradient(circle, rgba(251,246,238,.8) 0 1.5px, transparent 2.5px),
    radial-gradient(circle, rgba(214,120,140,.85) 0 2px, transparent 3px),
    radial-gradient(circle, rgba(251,246,238,.5) 0 1px, transparent 2px);
  background-size: 340px 340px, 260px 260px, 420px 420px, 180px 180px;
  background-position: 30px 60px, 150px 190px, 260px 20px, 90px 120px;
  animation: twinkle 6s ease-in-out infinite alternate;
}
.deco::after {
  content: "";
  position: absolute;
  inset: -20% -10%;
  background: repeating-linear-gradient(115deg, transparent 0 46px, rgba(230,211,179,.05) 46px 48px);
  -webkit-mask-image: linear-gradient(to bottom, transparent, #000 35%, transparent 90%);
          mask-image: linear-gradient(to bottom, transparent, #000 35%, transparent 90%);
}
.deco .blob { position: absolute; border-radius: 50%; }
.deco .b1 { width: 52vmax; height: 52vmax; left: -18vmax; top: -22vmax; background: radial-gradient(circle at 35% 35%, rgba(168,53,82,.55), rgba(168,53,82,0) 65%); animation: drift 18s ease-in-out infinite alternate; }
.deco .b2 { width: 44vmax; height: 44vmax; right: -16vmax; bottom: -20vmax; background: radial-gradient(circle at 60% 40%, rgba(142,35,64,.75), rgba(142,35,64,0) 65%); animation: drift 22s ease-in-out infinite alternate-reverse; }
.deco .ring { position: absolute; width: 260px; height: 260px; border-radius: 50%; border: 2px solid rgba(230,211,179,.18); left: 42%; top: 6%; animation: spin 40s linear infinite; }
.deco .ring::after { content: ""; position: absolute; width: 16px; height: 16px; border-radius: 50%; background: var(--gold); box-shadow: 0 0 14px rgba(230,211,179,.8); top: -8px; left: 50%; }
.deco .dots { position: absolute; width: 220px; height: 220px; left: 3%; bottom: 6%; background-image: radial-gradient(rgba(230,211,179,.3) 1.6px, transparent 1.8px); background-size: 22px 22px; }
.deco .tri { position: absolute; width: 0; height: 0; border-left: 22px solid transparent; border-right: 22px solid transparent; border-bottom: 38px solid var(--gold); opacity: .85; right: 8%; top: 14%; animation: floaty 7s ease-in-out infinite; }
.deco .wave { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 38vh; opacity: .9; }
.deco .wave path:first-child { fill: rgba(142,35,64,.4); }
.deco .wave path:last-child  { fill: rgba(230,211,179,.12); }
@keyframes drift { from { transform: translate(0,0) scale(1); } to { transform: translate(40px,30px) scale(1.08); } }
@keyframes spin { to { transform: rotate(360deg); } }
@keyframes floaty { 0%,100% { transform: translateY(0) rotate(0); } 50% { transform: translateY(-16px) rotate(12deg); } }
@keyframes twinkle { from { opacity: .45; } to { opacity: 1; } }

/* Illustrations SVG : remappage des anciennes teintes */
svg [fill="#1455C0"]   { fill: #5A1426; }
svg [fill="#267BFF"]   { fill: #8E2340; }
svg [fill="#FFC629"]   { fill: #E6D3B3; }
svg [stroke="#FFC629"] { stroke: #E6D3B3; }
svg [stroke="#1455C0"] { stroke: #8E2340; }
svg [fill="#071B49"]   { fill: #3B0D1A; }
svg [stroke="#071B49"] { stroke: #3B0D1A; }
svg [fill="#0A2A6B"]   { fill: #2A0912; }

/* Structure */
.page { position: relative; z-index: 1; max-width: 1240px; margin: 0 auto; display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr); gap: clamp(24px, 4vw, 56px); align-items: start; }
.intro, .card { min-width: 0; }

/* Colonne gauche */
.brand { display: flex; align-items: center; gap: 12px; }
.brand-mark { width: 46px; height: 46px; border-radius: 14px; background: var(--white); display: grid; place-items: center; box-shadow: 0 8px 24px rgba(0,0,0,.25); }
.brand-name { font-family: var(--font-display); font-weight: 700; font-size: .95rem; letter-spacing: .16em; text-transform: uppercase; }
.brand-name small { display: block; font-family: var(--font-body); font-weight: 500; font-size: .76rem; letter-spacing: .04em; text-transform: none; color: rgba(251,246,238,.8); }

.eyebrow { margin: clamp(28px, 5vw, 52px) 0 6px; color: var(--gold); font-weight: 700; letter-spacing: .28em; text-transform: uppercase; font-size: .85rem; }
h1 { margin: 0; font-family: var(--font-display); font-weight: 800; line-height: .95; letter-spacing: -.025em; font-size: clamp(2.9rem, 9.2vw, 6.2rem); text-wrap: balance; animation: rise .8s cubic-bezier(.2,.8,.2,1) both; }
h1 .o { color: var(--gold); }
.swash { display: block; width: min(320px, 70%); height: 16px; margin-top: 10px; }
@keyframes rise { from { transform: translateY(22px); } to { transform: none; } }
.pillars-line { margin: 20px 0 0; font-family: var(--font-display); font-weight: 600; font-size: clamp(1rem, 2.4vw, 1.25rem); letter-spacing: .02em; }
.pillars-line span { color: var(--gold); padding: 0 .35em; }
.slogan { margin: 18px 0 0; max-width: 34ch; font-family: var(--font-display); font-weight: 600; font-size: clamp(1.15rem, 2.8vw, 1.55rem); line-height: 1.3; text-wrap: balance; }
.hook { margin: 14px 0 0; font-size: 1.1rem; color: rgba(251,246,238,.92); }
.hook strong { color: var(--gold); font-weight: 700; }

.pillars { margin: 28px 0 0; padding: 0; list-style: none; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
.pillars li { background: rgba(251,246,238,.07); border: 1px solid rgba(230,211,179,.25); border-radius: 20px; padding: 16px 14px; display: grid; gap: 10px; justify-items: start; backdrop-filter: blur(6px); }
.pillars .ic { width: 40px; height: 40px; border-radius: 12px; background: var(--gold); color: var(--night); display: grid; place-items: center; }
.pillars b { font-family: var(--font-display); font-size: 1rem; }
.pillars span { font-size: .85rem; color: rgba(251,246,238,.82); line-height: 1.4; }

.scene { margin: 28px 0 0; position: relative; }
.scene svg { display: block; width: 100%; max-width: 600px; height: auto; animation: floaty 9s ease-in-out infinite; }
.motivation { margin: 10px 0 0; max-width: 46ch; padding: 16px 18px; border-radius: 18px; background: rgba(42,9,18,.6); border: 1px dashed rgba(230,211,179,.7); font-weight: 500; }
.motivation b { color: var(--gold); }
.to-form { display: none; margin-top: 20px; text-decoration: none; }

/* Carte d'inscription : ivoire, liseré bordeaux/beige */
.card {
  background:
    linear-gradient(90deg, #A83552, #5A1426 60%, #E6D3B3) top / 100% 6px no-repeat,
    linear-gradient(var(--white), var(--white));
  color: var(--night);
  color-scheme: light;
  border-radius: 30px;
  padding: clamp(22px, 4vw, 40px);
  box-shadow: 0 40px 90px rgba(20,4,10,.6), 0 0 0 1px rgba(230,211,179,.15);
  position: sticky;
  top: 24px;
  scroll-margin-top: 20px;
}
.card-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
.pill { display: inline-flex; align-items: center; gap: 8px; background: var(--soft); color: var(--royal); font-weight: 700; font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; padding: 6px 12px; border-radius: 999px; }
.pill i { width: 8px; height: 8px; border-radius: 50%; background: #1FB36B; box-shadow: 0 0 0 0 rgba(31,179,107,.6); animation: pulse 2s infinite; }
@keyframes pulse { 70% { box-shadow: 0 0 0 8px rgba(31,179,107,0); } 100% { box-shadow: 0 0 0 0 rgba(31,179,107,0); } }
.card h2 { margin: 14px 0 4px; font-family: var(--font-display); font-weight: 800; font-size: clamp(1.5rem, 3.4vw, 2rem); line-height: 1.15; color: var(--night); letter-spacing: -.01em; text-wrap: balance; }
.card .sub { margin: 0; color: var(--muted); }
.req-note { margin: 8px 0 0; font-size: .82rem; color: var(--muted); }
.req { color: var(--danger); font-weight: 700; }

.progress { display: none; margin: 20px 0 6px; }
#form.is-wizard .progress { display: block; }
.track { height: 8px; background: var(--soft); border-radius: 999px; overflow: hidden; }
.fill { height: 100%; width: 25%; background: var(--grad-wine); border-radius: 999px; transition: width .45s cubic-bezier(.3,.8,.3,1); }
.labels { display: grid; grid-template-columns: repeat(4, 1fr); margin-top: 10px; gap: 4px; }
.labels span { font-size: .78rem; color: var(--muted); font-weight: 500; text-align: center; transition: color .2s; }
.labels span.on { color: var(--royal); font-weight: 700; }
.labels span.done { color: var(--night); }

fieldset { border: 0; margin: 0; padding: 0; min-width: 0; }
.step { margin-top: 22px; }
#form.is-wizard .step { display: none; }
#form.is-wizard .step.active { display: block; animation: slide .35s ease both; }
@keyframes slide { from { transform: translateX(16px); } to { transform: none; } }
.step legend {
  display: block;
  width: 100%;
  padding: 0;
  margin: 0 0 14px;
  font-family: var(--font-display);
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--night);
}
.step legend:focus { outline: none; }
.grid2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.field { display: grid; gap: 6px; margin-bottom: 14px; min-width: 0; }
label, .lbl { font-weight: 700; font-size: .88rem; color: var(--night); }
.opt { font-weight: 500; color: var(--muted); }
.hint { font-size: .82rem; color: var(--muted); line-height: 1.4; }
input[type=text], input[type=tel], input[type=email], select, textarea {
  width: 100%;
  font: inherit;
  font-size: max(1rem, 1em);
  color: var(--night);
  background: #fff;
  border: 1.5px solid var(--border-control);
  border-radius: 14px;
  padding: 12px 14px;
  min-height: 48px;
  transition: border-color .15s, box-shadow .15s;
}
textarea { min-height: 96px; resize: vertical; }
input:focus-visible, select:focus-visible, textarea:focus-visible {
  outline: 3px solid var(--royal);
  outline-offset: 2px;
  border-color: var(--royal);
}
.field.bad input, .field.bad select, .field.bad textarea { border-color: var(--danger); background: var(--danger-bg); }
.err { color: var(--danger); font-size: .82rem; font-weight: 500; min-height: 0; }
.err:empty { display: none; }

.roles { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 4px; }
.role { position: relative; display: block; cursor: pointer; }
.role input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; cursor: pointer; margin: 0; }
.rc { display: grid; gap: 4px; height: 100%; padding: 16px; border-radius: 18px; border: 1.5px solid var(--border-control); background: #fff; transition: border-color .18s, background-color .18s, box-shadow .18s; }
.rc b { font-family: var(--font-display); font-size: 1rem; color: var(--night); }
.rc span { font-size: .85rem; color: var(--muted); font-weight: 400; }
.rc .ico { width: 36px; height: 36px; border-radius: 11px; background: var(--soft); color: var(--royal); display: grid; place-items: center; margin-bottom: 6px; }
.role input:checked + .rc { border-color: var(--royal); background: var(--soft); box-shadow: 0 8px 22px rgba(142,35,64,.2); }
.role input:checked + .rc .ico { background: var(--grad-wine); color: var(--white); }
.role input:focus-visible + .rc { outline: 3px solid var(--royal); outline-offset: 2px; }
.field.bad .rc { border-color: var(--danger); }

.chips { display: flex; flex-wrap: wrap; gap: 8px; }
.chip-item { position: relative; display: inline-flex; cursor: pointer; }
.chip-pill {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font: inherit;
  font-weight: 500;
  font-size: .9rem;
  border: 1.5px solid var(--border-control);
  background: #fff;
  color: var(--ink);
  padding: 8px 14px;
  border-radius: 999px;
  min-height: 40px;
  transition: border-color .15s, background-color .15s, color .15s;
}
.chip-item:hover .chip-pill { border-color: var(--royal); }
.chip-input:checked + .chip-pill { background: var(--royal); border-color: var(--royal); color: var(--white); font-weight: 700; }
.chip-input:focus-visible + .chip-pill { outline: 3px solid var(--royal); outline-offset: 2px; }

.check { display: flex; gap: 10px; align-items: flex-start; font-weight: 500; font-size: .9rem; color: var(--ink); cursor: pointer; }
.check input { margin-top: 3px; width: 20px; height: 20px; accent-color: var(--royal); flex: none; cursor: pointer; }
.check input:focus-visible { outline: 3px solid var(--royal); outline-offset: 2px; }

.actions { display: flex; gap: 12px; margin-top: 22px; justify-content: space-between; }
.btn {
  font: inherit;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: .98rem;
  border: 0;
  border-radius: 16px;
  padding: 14px 22px;
  min-height: 52px;
  cursor: pointer;
  transition: transform .15s, background-color .15s, box-shadow .15s, opacity .15s;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}
.btn:focus-visible { outline: 3px solid var(--royal); outline-offset: 3px; }
.btn-primary { flex: 1; color: #fff; background: var(--royal); box-shadow: 0 12px 26px rgba(90,20,38,.4); }
.btn-primary:hover { background: #731B33; transform: translateY(-2px); }
.btn-gold { flex: 1; color: var(--night); background: var(--gold); box-shadow: 0 12px 26px rgba(230,211,179,.35); }
.btn-gold:hover { background: #DAC29B; transform: translateY(-2px); }
.btn-ghost { background: var(--soft); color: var(--royal); }
.btn-ghost:hover { background: #EADCC7; }
.privacy { margin: 14px 0 0; font-size: .8rem; color: var(--muted); text-align: center; }

/* Écran final */
.done { display: none; text-align: center; padding: 8px 0 0; }
.done.show { display: block; animation: slide .4s ease both; }
.badge { width: 84px; height: 84px; border-radius: 50%; margin: 6px auto 14px; background: var(--gold); display: grid; place-items: center; animation: pop .6s cubic-bezier(.2,1.4,.4,1) both; }
@keyframes pop { from { transform: scale(.3); } to { transform: none; } }
.done h3 { font-family: var(--font-display); font-size: 1.5rem; margin: 0 0 6px; color: var(--night); }
.done p { margin: 0 auto 14px; color: var(--muted); max-width: 44ch; }
.recap { text-align: left; background: var(--soft); border-radius: 18px; padding: 14px 16px; margin: 16px 0; display: grid; gap: 8px; }
.recap div { display: grid; grid-template-columns: 124px minmax(0,1fr); gap: 10px; font-size: .9rem; }
.recap dt { color: var(--muted); font-weight: 500; }
.recap dd { margin: 0; font-weight: 700; color: var(--night); overflow-wrap: anywhere; }
.refcode { display: inline-block; font-family: var(--font-display); font-weight: 700; letter-spacing: .12em; background: var(--night); color: var(--gold); padding: 8px 16px; border-radius: 12px; margin-bottom: 6px; }
.done .row { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
.done .btn { flex: 0 1 auto; }

.sr {
  position: absolute !important;
  clip-path: inset(50%) !important;
  overflow: hidden !important;
  width: 1px !important;
  height: 1px !important;
  margin: -1px !important;
  padding: 0 !important;
  border: 0 !important;
  white-space: nowrap !important;
}

@media (pointer: coarse) {
  input[type=text], input[type=tel], input[type=email], select, textarea { min-height: 52px; }
  .chip-pill { min-height: 44px; }
}
@media (max-width: 1000px) {
  .page { grid-template-columns: minmax(0, 1fr); }
  .card { position: static; }
  .to-form { display: inline-flex; }
}
@media (max-width: 560px) {
  .pillars { grid-template-columns: minmax(0, 1fr); }
  .pillars li { grid-template-columns: auto minmax(0, 1fr); align-items: center; column-gap: 14px; }
  .pillars .ic { grid-row: span 2; }
  .grid2, .roles { grid-template-columns: minmax(0, 1fr); }
  .labels span { font-size: .7rem; }
  .recap div { grid-template-columns: 1fr; gap: 0; }
  .actions { flex-direction: column-reverse; }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
}
</style>
</head>
<body>
<div class="deco" aria-hidden="true">
  <div class="blob b1"></div><div class="blob b2"></div>
  <div class="ring"></div><div class="dots"></div><div class="tri"></div>
  <svg class="wave" viewBox="0 0 1440 320" preserveAspectRatio="none"><path d="M0,224 C240,120 420,330 720,236 C1020,142 1180,300 1440,196 L1440,320 L0,320 Z" fill="rgba(20,85,192,.35)"/><path d="M0,268 C300,190 520,330 820,266 C1080,210 1260,300 1440,250 L1440,320 L0,320 Z" fill="rgba(38,123,255,.22)"/></svg>
</div>

<main class="page">
  <!-- ===== Présentation ===== -->
  <section class="intro" aria-labelledby="titre">
    <div class="brand">
      <div class="brand-mark" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 32 32"><circle cx="12" cy="16" r="9" fill="#1455C0"/><circle cx="20" cy="16" r="9" fill="#FFC629" fill-opacity=".92"/><circle cx="12" cy="12.5" r="2.6" fill="#fff"/><circle cx="20" cy="12.5" r="2.6" fill="#071B49"/></svg>
      </div>
      <div class="brand-name">Binômage Night<small>Cérémonie de binômage étudiant</small></div>
    </div>

    <p class="eyebrow">Soirée de</p>
    <h1 id="titre">BIN<span class="o">Ô</span>MAGE</h1>
    <svg class="swash" viewBox="0 0 320 16" aria-hidden="true"><path d="M2 10 C40 0 70 16 110 8 S190 0 220 9 S290 14 318 4" fill="none" stroke="#FFC629" stroke-width="5" stroke-linecap="round"/></svg>

    <p class="pillars-line">Partager<span>•</span>Découvrir<span>•</span>Construire ensemble</p>
    <p class="slogan">Deux générations, une seule famille, des souvenirs à construire !</p>
    <p class="hook"><strong>Fais connaissance avec ton futur binôme !</strong> Chaque filleule rencontre son parrain pour s'intégrer, s'entraider et partager.</p>

    <ul class="pillars" role="list">
      <li>
        <span class="ic" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="8" cy="8" r="3.2"/><circle cx="16.5" cy="9" r="2.8"/><path d="M2.5 20c.6-4 3-5.5 5.5-5.5s4.9 1.5 5.5 5.5M14.5 14.8c3-.4 6 .8 7 5"/></svg></span>
        <b>Rencontre</b><span>Découvre ton binôme et les étudiants de l'établissement.</span>
      </li>
      <li>
        <span class="ic" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.5C10 4.8 7 4.5 3.5 5v13c3.5-.5 6.5-.2 8.5 1.5 2-1.700 5-2 8.500-1.500V5c-3.500-.5-6.500-.2-8.500 1.500Z"/><path d="M12 6.500v13"/></svg></span>
        <b>Partage</b><span>Échange conseils, astuces et expériences d'une génération à l'autre.</span>
      </li>
      <li>
        <span class="ic" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><circle cx="9" cy="10" r=".6" fill="currentColor"/><circle cx="15" cy="10" r=".6" fill="currentColor"/><path d="M8 14.500c1.200 1.800 6.800 1.800 8 0"/></svg></span>
        <b>Convivialité</b><span>Une ambiance chaleureuse pour créer des souvenirs durables.</span>
      </li>
    </ul>

    <figure class="scene" style="margin-inline:0;margin-bottom:0">
      <svg viewBox="0 0 560 330" role="img" aria-label="Quatre étudiants africains souriants devant un bâtiment universitaire, reliés par un cœur">
        <circle cx="280" cy="160" r="150" fill="#267BFF" fill-opacity=".28"/>
        <circle cx="280" cy="160" r="112" fill="#FFFFFF" fill-opacity=".07"/>
        <g fill="#fff">
          <polygon points="90,170 280,104 470,170" fill-opacity=".16"/>
          <rect x="100" y="170" width="360" height="124" fill-opacity=".10"/>
          <rect x="130" y="182" width="16" height="112" fill-opacity=".14"/><rect x="190" y="182" width="16" height="112" fill-opacity=".14"/>
          <rect x="354" y="182" width="16" height="112" fill-opacity=".14"/><rect x="414" y="182" width="16" height="112" fill-opacity=".14"/>
        </g>
        <rect x="40" y="290" width="480" height="12" rx="6" fill="#071B49" fill-opacity=".55"/>

        <g>
          <rect x="108" y="252" width="11" height="40" rx="5" fill="#6B4430"/><rect x="124" y="252" width="11" height="40" rx="5" fill="#6B4430"/>
          <path d="M90 182 Q121 172 152 182 L164 256 L78 256 Z" fill="#FFC629"/>
          <path d="M96 188 Q78 218 102 236 M146 188 Q166 214 134 230" stroke="#6B4430" stroke-width="9" stroke-linecap="round" fill="none"/>
          <rect x="108" y="216" width="30" height="22" rx="3" fill="#fff"/><path d="M123 216v22" stroke="#1455C0" stroke-width="2"/>
          <rect x="116" y="162" width="10" height="16" rx="4" fill="#6B4430"/>
          <circle cx="121" cy="146" r="27" fill="#1B1013"/>
          <circle cx="121" cy="152" r="19" fill="#6B4430"/>
          <circle cx="114" cy="150" r="1.8" fill="#1B1013"/><circle cx="128" cy="150" r="1.8" fill="#1B1013"/>
          <path d="M114 158 Q121 164 128 158" stroke="#1B1013" stroke-width="2" fill="none" stroke-linecap="round"/>
        </g>
        <g>
          <rect x="206" y="246" width="12" height="46" rx="5" fill="#0A2A6B"/><rect x="222" y="246" width="12" height="46" rx="5" fill="#0A2A6B"/>
          <rect x="194" y="178" width="48" height="74" rx="16" fill="#267BFF"/>
          <path d="M197 190 Q180 222 198 240" stroke="#3E2518" stroke-width="9" stroke-linecap="round" fill="none"/>
          <path d="M239 190 Q258 172 260 150" stroke="#3E2518" stroke-width="9" stroke-linecap="round" fill="none"/>
          <circle cx="260" cy="146" r="6" fill="#3E2518"/>
          <rect x="213" y="164" width="10" height="16" rx="4" fill="#3E2518"/>
          <circle cx="218" cy="152" r="19" fill="#3E2518"/>
          <path d="M199 148 Q218 120 237 148 Q218 138 199 148 Z" fill="#120A08"/>
          <circle cx="211" cy="153" r="1.8" fill="#fff"/><circle cx="225" cy="153" r="1.8" fill="#fff"/>
          <path d="M211 160 Q218 166 225 160" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
        </g>
        <g>
          <rect x="304" y="254" width="11" height="38" rx="5" fill="#8D5A3C"/><rect x="320" y="254" width="11" height="38" rx="5" fill="#8D5A3C"/>
          <path d="M296 214 L342 214 L352 262 L286 262 Z" fill="#1455C0"/>
          <rect x="296" y="178" width="46" height="46" rx="15" fill="#fff"/>
          <path d="M299 190 Q282 214 300 232 M339 190 Q356 170 354 150" stroke="#8D5A3C" stroke-width="9" stroke-linecap="round" fill="none"/>
          <rect x="313" y="164" width="10" height="16" rx="4" fill="#8D5A3C"/>
          <circle cx="299" cy="130" r="12" fill="#1B1013"/><circle cx="339" cy="130" r="12" fill="#1B1013"/>
          <circle cx="319" cy="146" r="24" fill="#1B1013"/>
          <circle cx="319" cy="152" r="19" fill="#8D5A3C"/>
          <circle cx="312" cy="150" r="1.8" fill="#1B1013"/><circle cx="326" cy="150" r="1.8" fill="#1B1013"/>
          <path d="M312 158 Q319 164 326 158" stroke="#1B1013" stroke-width="2" fill="none" stroke-linecap="round"/>
        </g>
        <g>
          <rect x="406" y="246" width="12" height="46" rx="5" fill="#0A2A6B"/><rect x="422" y="246" width="12" height="46" rx="5" fill="#0A2A6B"/>
          <rect x="394" y="178" width="48" height="74" rx="16" fill="#FFC629"/>
          <path d="M397 190 Q382 214 404 228 M439 190 Q452 214 428 228" stroke="#7A4B32" stroke-width="9" stroke-linecap="round" fill="none"/>
          <rect x="400" y="212" width="36" height="24" rx="3" fill="#071B49"/><rect x="404" y="216" width="28" height="16" rx="2" fill="#267BFF"/>
          <rect x="413" y="164" width="10" height="16" rx="4" fill="#7A4B32"/>
          <circle cx="418" cy="152" r="19" fill="#7A4B32"/>
          <path d="M399 148 Q418 124 437 148 Q418 140 399 148 Z" fill="#120A08"/>
          <polygon points="390,128 418,116 446,128 418,140" fill="#071B49"/><path d="M440 130v14" stroke="#FFC629" stroke-width="3" stroke-linecap="round"/><circle cx="440" cy="146" r="3" fill="#FFC629"/>
          <circle cx="411" cy="154" r="1.8" fill="#fff"/><circle cx="425" cy="154" r="1.8" fill="#fff"/>
          <path d="M411 161 Q418 167 425 161" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
        </g>
        <path d="M121 118 Q220 52 418 98" stroke="#FFC629" stroke-width="3" stroke-dasharray="2 8" stroke-linecap="round" fill="none"/>
        <path d="M270 74 c-6-8-18-1-12 8 l12 11 12-11 c6-9-6-16-12-8z" fill="#FFC629"/>
        <g fill="#FFC629"><circle cx="64" cy="96" r="4"/><circle cx="500" cy="70" r="5"/><circle cx="520" cy="190" r="3"/><circle cx="40" cy="200" r="3"/></g>
      </svg>
    </figure>

    <p class="motivation"><b>Ne reste pas à l'écart.</b> Ton binôme t'attend déjà : inscris-toi maintenant et reçois ton code QR d'accès dès la validation de ton paiement.</p>
    <a class="btn btn-gold to-form" href="#inscription">Je m'inscris</a>
  </section>

  <!-- ===== Formulaire ===== -->
  <section class="card" id="inscription" aria-labelledby="form-titre">
    <div class="card-head"><span class="pill"><i></i>Inscriptions ouvertes</span></div>
    <h2 id="form-titre">Inscris-toi à Binômage Night</h2>
    <p class="sub">Quatre étapes rapides, moins de deux minutes.</p>
    <p class="req-note">Les champs marqués <span class="req" aria-hidden="true">*</span> sont obligatoires.</p>

    <form id="form" action="#" method="POST" aria-labelledby="form-titre">
      <div class="progress">
        <div class="track" role="progressbar" aria-valuemin="1" aria-valuemax="4" ariavaluenow="1" aria-label="Progression du formulaire" id="bar"><div class="fill" id="fill"></div></div>
        <div class="labels" id="labels"><span class="on" aria-current="step">Profil</span><span>Parcours</span><span>Contact</span><span>Affinités</span></div>
      </div>

      <!-- Étape 1 -->
      <fieldset class="step active" data-step="0">
        <legend tabindex="-1">Qui es-tu ?</legend>
        <div class="field" id="f-role">
          <span class="lbl" id="role-lbl">Je participe en tant que <span class="req" aria-hidden="true">*</span></span>
          <div class="roles" role="radiogroup" aria-labelledby="role-lbl">
            <label class="role">
              <input type="radio" name="role" value="Filleule" required aria-invalid="false">
              <span class="rc">
                <span class="ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/></svg></span>
                <b>Filleule</b>
                <span>Je cherche mon parrain</span>
              </span>
            </label>
            <label class="role">
              <input type="radio" name="role" value="Parrain" required aria-invalid="false">
              <span class="rc">
                <span class="ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 3 8l9 5 9-5-9-5Z"/><path d="M7 11v5c0 1.500 2.200 3 5 3s5-1.500 5-3v-5"/></svg></span>
                <b>Parrain</b>
                <span>J'accompagne une filleule</span>
              </span>
            </label>
          </div>
          <span class="err" id="err-role"></span>
        </div>
        <div class="grid2">
          <div class="field" id="f-nom">
            <label for="nom">Nom <span class="req" aria-hidden="true">*</span></label>
            <input type="text" id="nom" name="nom" autocomplete="family-name" enterkeyhint="next" placeholder="Ex : Koné" required minlength="2" aria-invalid="false">
            <span class="err" id="err-nom"></span>
          </div>
          <div class="field" id="f-prenoms">
            <label for="prenoms">Prénoms <span class="req" aria-hidden="true">*</span></label>
            <input type="text" id="prenoms" name="prenoms" autocomplete="given-name" enterkeyhint="next" placeholder="Ex : Aïcha Marie" required minlength="2" aria-invalid="false">
            <span class="err" id="err-prenoms"></span>
          </div>
        </div>
      </fieldset>

      <!-- Étape 2 -->
      <fieldset class="step" data-step="1">
        <legend tabindex="-1">Ton parcours à l'école</legend>
        <div class="field" id="f-etab">
          <label for="etab">Établissement <span class="req" aria-hidden="true">*</span></label>
          <input type="text" id="etab" name="etab" autocomplete="organization" enterkeyhint="next" placeholder="Nom de ton école ou université" required aria-invalid="false">
          <span class="err" id="err-etab"></span>
        </div>
        <div class="field" id="f-filiere">
          <label for="filiere">Filière <span class="req" aria-hidden="true">*</span></label>
          <input type="text" id="filiere" name="filiere" list="filieres" enterkeyhint="next" placeholder="Ex : Génie logiciel" required aria-invalid="false">
          <datalist id="filieres">
            <option value="Génie logiciel"></option>
            <option value="Anglais"></option>
            <option value="Génie civil"></option>
            <option value="Sciences économiques et gestion"></option>
            <option value="comptabilité"></option>
            <option value="Communication"></option>
            <option value="Réseaux et télécommunications"></option>
            <option value="Informatique de gestion"></option>
            <option value="Gestion et comptabilité"></option>
            <option value="Droit"></option>
            <option value="Marketing et communication"></option>
            <option value="Médecine et santé"></option>
            <option value="Lettres et sciences humaines"></option>
          </datalist>
          <span class="err" id="err-filiere"></span>
        </div>
        <div class="field" id="f-niveau">
          <label for="niveau">Niveau <span class="req" aria-hidden="true">*</span></label>
          <select id="niveau" name="niveau" required aria-invalid="false">
            <option value="">Choisis ton niveau</option>
            <option value="Licence 1">Licence 1</option>
            <option value="Licence 2">Licence 2</option>
          </select>
          <span class="err" id="err-niveau"></span>
        </div>
      </fieldset>

      <!-- Étape 3 -->
      <fieldset class="step" data-step="2">
        <legend tabindex="-1">Comment te joindre ?</legend>
        <div class="field" id="f-tel">
          <label for="tel">Téléphone (WhatsApp de préférence) <span class="req" aria-hidden="true">*</span></label>
          <input type="tel" id="tel" name="tel" autocomplete="tel" inputmode="tel" enterkeyhint="next" autocorrect="off" autocapitalize="none" spellcheck="false" placeholder="Ex : 07 00 00 00 00" required aria-invalid="false">
          <span class="err" id="err-tel"></span>
        </div>
        <div class="field" id="f-email">
          <label for="email">Adresse e-mail <span class="req" aria-hidden="true">*</span></label>
          <span class="hint" id="email-hint">Ton code QR unique te sera envoyé à cette adresse dès que ton paiement sera validé.</span>
          <input type="email" id="email" name="email" autocomplete="email" enterkeyhint="next" autocorrect="off" autocapitalize="none" spellcheck="false" placeholder="ton.nom@exemple.com" required aria-invalid="false" aria-describedby="email-hint">
          <span class="err" id="err-email"></span>
        </div>
      </fieldset>

      <!-- Étape 4 -->
      <fieldset class="step" data-step="3">
        <legend tabindex="-1">Ce qui te ressemble</legend>
        <div class="field" id="f-chips">
          <span class="lbl" id="chips-lbl">Tes centres d'intérêt (1 à 5) <span class="req" aria-hidden="true">*</span></span>
          <div class="chips" role="group" aria-labelledby="chips-lbl" id="chips">
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Musique"><span class="chip-pill">Musique</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Sport"><span class="chip-pill">Sport</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Lecture"><span class="chip-pill">Lecture</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Cinéma"><span class="chip-pill">Cinéma</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Technologie"><span class="chip-pill">Technologie</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Cuisine"><span class="chip-pill">Cuisine</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Danse"><span class="chip-pill">Danse</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Art et mode"><span class="chip-pill">Art et mode</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Entrepreneuriat"><span class="chip-pill">Entrepreneuriat</span></label>
            <label class="chip-item"><input type="checkbox" class="sr chip-input" name="interets[]" value="Voyages"><span class="chip-pill">Voyages</span></label>
          </div>
          <span class="err" id="err-chips"></span>
        </div>
        <div class="field" id="f-attente">
          <label for="attente" id="attente-lbl">Ce que tu attends de ton parrain <span class="opt">(facultatif)</span></label>
          <textarea id="attente" name="attente" maxlength="500" enterkeyhint="done" placeholder="Un conseil, une amitié, un coup de main pour les cours…" aria-invalid="false"></textarea>
          <span class="err" id="err-attente"></span>
        </div>
        <div class="field" id="f-consent">
          <label class="check">
            <input type="checkbox" id="consent" name="consent" value="1" required aria-invalid="false">
            <span>J'accepte d'être mis(e) en relation avec mon binôme et de partager mon contact avec lui. <span class="req" aria-hidden="true">*</span></span>
          </label>
          <span class="err" id="err-consent"></span>
        </div>
      </fieldset>

      <div class="actions" id="actions">
        <button type="button" class="btn btn-ghost" id="back" enterkeyhint="previous" hidden>Retour</button>
        <button type="button" class="btn btn-primary" id="next" enterkeyhint="next" hidden>Continuer</button>
        <button type="submit" class="btn btn-gold" id="submit">Valider mon inscription</button>
      </div>
      <p class="privacy">Tes informations servent uniquement à te trouver un binôme et à t'envoyer ton code QR d'accès.</p>
    </form>

    <div class="done" id="done" tabindex="-1" aria-live="polite">
      <div class="badge" aria-hidden="true"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#071B49" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.500l4.500 4.500L19 7.500"/></svg></div>
      <h3 id="done-title">Bienvenue dans la famille !</h3>
      <p id="done-text">Ta fiche est complète.</p>
      <span class="refcode" id="ref">BIN-0000</span>
      <dl class="recap" id="recap"></dl>
      <div class="row">
        <button type="button" class="btn btn-primary" id="copy">Copier ma fiche</button>
        <button type="button" class="btn btn-ghost" id="again">Nouvelle inscription</button>
      </div>
    </div>
  </section>
</main>

<script>
(function () {
  var form = document.getElementById('form');
  var steps = Array.prototype.slice.call(document.querySelectorAll('.step'));
  var labels = Array.prototype.slice.call(document.querySelectorAll('#labels span'));
  var fill = document.getElementById('fill');
  var bar = document.getElementById('bar');
  var back = document.getElementById('back');
  var next = document.getElementById('next');
  var submit = document.getElementById('submit');
  var doneBox = document.getElementById('done');
  var MAX_CHIPS = 5;
  var cur = 0;
  var edited = new WeakSet();
  var recapText = '';

  form.classList.add('is-wizard');
  form.setAttribute('novalidate', '');

  var announcer = document.createElement('div');
  announcer.setAttribute('aria-live', 'polite');
  announcer.className = 'sr';
  document.body.appendChild(announcer);
  var announceTimer = null;

  function $(id) { return document.getElementById(id); }
  function val(id) { return $(id).value.trim(); }
  function role() {
    var r = form.querySelector('input[name="role"]:checked');
    return r ? r.value : '';
  }
  function chosenInputs() {
    return Array.prototype.slice.call(document.querySelectorAll('.chip-input:checked'));
  }
  function chosenValues() {
    return chosenInputs().map(function (c) { return c.value; });
  }

  function syncDescribedBy(control, errId, showErr) {
    if (!control || !errId) return;
    var raw = control.getAttribute('aria-describedby') || '';
    var ids = raw.split(/\s+/).filter(function (item) { return item && item !== errId; });
    if (showErr) ids.push(errId);
    if (ids.length) control.setAttribute('aria-describedby', ids.join(' '));
    else control.removeAttribute('aria-describedby');
  }

  function announceMessage(text) {
    clearTimeout(announceTimer);
    announcer.textContent = '';
    if (!text) return;
    announceTimer = setTimeout(function () { announcer.textContent = text; }, 350);
  }

  function setErr(wrap, msg, announce) {
    if (!wrap) return;
    var errEl = wrap.querySelector('.err');
    if (!errEl) return;
    var hasErr = Boolean(msg);
    errEl.textContent = msg || '';
    wrap.classList.toggle('bad', hasErr);

    var controls = Array.prototype.slice.call(wrap.querySelectorAll('input, select, textarea'));
    controls.forEach(function (ctrl) {
      ctrl.setAttribute('aria-invalid', hasErr ? 'true' : 'false');
      syncDescribedBy(ctrl, errEl.id, hasErr);
    });

    if (announce && hasErr) announceMessage(msg);
  }

  var validators = {
    role: function () {
      return role() ? '' : 'Choisis ton rôle pour continuer.';
    },
    nom: function () {
      return val('nom').length >= 2 ? '' : 'Indique ton nom (2 caractères minimum).';
    },
    prenoms: function () {
      return val('prenoms').length >= 2 ? '' : 'Indique tes prénoms (2 caractères minimum).';
    },
    etab: function () {
      return val('etab') ? '' : 'Indique ton établissement.';
    },
    filiere: function () {
      return val('filiere') ? '' : 'Indique ta filière.';
    },
    niveau: function () {
      return val('niveau') ? '' : 'Choisis ton niveau.';
    },
    tel: function () {
      var digits = val('tel').replace(/\D/g, '');
      return (digits.length >= 8 && digits.length <= 15) ? '' : 'Entre un numéro valide (8 à 15 chiffres).';
    },
    email: function () {
      var em = val('email');
      if (!em) return 'Indique ton adresse e-mail pour recevoir ton code QR.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em)) return 'Cette adresse e-mail semble incorrecte.';
      return '';
    },
    interets: function () {
      var count = chosenInputs().length;
      if (count === 0) return 'Choisis au moins un centre d’intérêt.';
      if (count > MAX_CHIPS) return 'Cinq centres d’intérêt au maximum.';
      return '';
    },
    attente: function () {
      return val('attente').length <= 500 ? '' : 'Merci de limiter ton message à 500 caractères.';
    },
    consent: function () {
      return $('consent').checked ? '' : 'Ton accord est nécessaire pour être mis(e) en relation.';
    }
  };

  var fieldMeta = {
    role: { wrap: 'f-role', focus: function () { return form.querySelector('input[name="role"]'); } },
    nom: { wrap: 'f-nom', focus: function () { return $('nom'); } },
    prenoms: { wrap: 'f-prenoms', focus: function () { return $('prenoms'); } },
    etab: { wrap: 'f-etab', focus: function () { return $('etab'); } },
    filiere: { wrap: 'f-filiere', focus: function () { return $('filiere'); } },
    niveau: { wrap: 'f-niveau', focus: function () { return $('niveau'); } },
    tel: { wrap: 'f-tel', focus: function () { return $('tel'); } },
    email: { wrap: 'f-email', focus: function () { return $('email'); } },
    interets: { wrap: 'f-chips', focus: function () { return form.querySelector('.chip-input'); } },
    attente: { wrap: 'f-attente', focus: function () { return $('attente'); } },
    consent: { wrap: 'f-consent', focus: function () { return $('consent'); } }
  };

  var stepFields = [
    ['role', 'nom', 'prenoms'],
    ['etab', 'filiere', 'niveau'],
    ['tel', 'email'],
    ['interets', 'attente', 'consent']
  ];

  function validateField(key, announce) {
    var msg = validators[key]();
    setErr($(fieldMeta[key].wrap), msg, announce);
    return !msg;
  }

  function validateStep(stepIndex, focusFirst) {
    var firstBad = null;
    var ok = true;
    stepFields[stepIndex].forEach(function (key) {
      if (!validateField(key, false)) {
        ok = false;
        if (!firstBad) firstBad = key;
      }
    });
    if (!ok && focusFirst && firstBad) {
      var target = fieldMeta[firstBad].focus();
      if (target) target.focus();
    }
    return ok;
  }

  function keyForControl(el) {
    if (!el || !el.name) return null;
    if (el.name === 'interets[]') return 'interets';
    return validators[el.name] ? el.name : null;
  }

  function show(n, moveFocus) {
    cur = Math.max(0, Math.min(n, steps.length - 1));
    steps.forEach(function (s, i) {
      var active = i === cur;
      s.classList.toggle('active', active);
      s.hidden = !active;
    });
    labels.forEach(function (l, i) {
      l.className = i === cur ? 'on' : (i < cur ? 'done' : '');
      if (i === cur) l.setAttribute('aria-current', 'step');
      else l.removeAttribute('aria-current');
    });
    fill.style.width = ((cur + 1) * 25) + '%';
    bar.setAttribute('aria-valuenow', String(cur + 1));
    back.hidden = cur === 0;
    next.hidden = cur === steps.length - 1;
    submit.hidden = cur !== steps.length - 1;

    if (moveFocus) {
      var legend = steps[cur].querySelector('legend');
      if (legend) {
        try { legend.focus({ preventScroll: true }); } catch (e) {}
      }
    }
    $('attente-lbl').firstChild.nodeValue = 'Ce que tu attends de ton ' + (role() === 'Parrain' ? 'binôme' : 'parrain') + ' ';
  }

  next.addEventListener('click', function () {
    if (validateStep(cur, true)) show(cur + 1, true);
  });

  back.addEventListener('click', function () {
    if (cur > 0) show(cur - 1, true);
  });

  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.isComposing && e.target.tagName !== 'TEXTAREA' && e.target.tagName !== 'BUTTON') {
      e.preventDefault();
      if (cur < steps.length - 1) {
        if (validateStep(cur, true)) show(cur + 1, true);
      } else {
        form.requestSubmit();
      }
    }
  });

  form.addEventListener('input', function (e) {
    edited.add(e.target);
    var key = keyForControl(e.target);
    if (!key) return;
    var wrap = $(fieldMeta[key].wrap);
    if (wrap && wrap.classList.contains('bad') && !validators[key]()) {
      setErr(wrap, '', false);
    }
  });

  form.addEventListener('change', function (e) {
    edited.add(e.target);
    if (e.target.classList.contains('chip-input') && e.target.checked && chosenInputs().length > MAX_CHIPS) {
      e.target.checked = false;
      setErr($('f-chips'), 'Cinq centres d’intérêt au maximum.', true);
      return;
    }
    var key = keyForControl(e.target);
    if (key) {
      validateField(key, e.target.type === 'checkbox' || e.target.type === 'radio' || e.target.tagName === 'SELECT');
    }
  });

  form.addEventListener('blur', function (e) {
    var key = keyForControl(e.target);
    if (!key) return;
    var wrap = $(fieldMeta[key].wrap);
    if (edited.has(e.target) || (wrap && wrap.classList.contains('bad'))) {
      validateField(key, true);
    }
  }, true);

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    for (var i = 0; i < stepFields.length; i++) {
      if (!validateStep(i, false)) {
        show(i, false);
        validateStep(i, true);
        return;
      }
    }

    var emailVal = val('email');
    var rows = [
      ['Statut paiement', 'Impayé (en attente de validation)'],
      ['Rôle', role()],
      ['Nom complet', val('nom') + ' ' + val('prenoms')],
      ['Établissement', val('etab')],
      ['Filière', val('filiere') + ' · ' + val('niveau')],
      ['Téléphone', val('tel')],
      ['Email', emailVal],
      ['Intérêts', chosenValues().join(', ')]
    ];
    if (val('attente')) rows.push(['Attentes', val('attente')]);

    var code = 'BIN-' + String(Math.floor(1000 + Math.random() * 9000));
    $('ref').textContent = code;

    var dl = $('recap');
    dl.innerHTML = '';
    rows.forEach(function (r) {
      var d = document.createElement('div');
      var dt = document.createElement('dt');
      var dd = document.createElement('dd');
      dt.textContent = r[0];
      dd.textContent = r[1];
      d.appendChild(dt);
      d.appendChild(dd);
      dl.appendChild(d);
    });

    var first = val('prenoms').split(/\s+/)[0];
    $('done-title').textContent = 'Bienvenue dans la famille, ' + first + ' !';

    var doneTextEl = $('done-text');
    doneTextEl.textContent = '';
    doneTextEl.appendChild(document.createTextNode('Ta fiche est complète. Dès validation de ton paiement par les organisateurs, ton code QR unique sera envoyé à '));
    var mailStrong = document.createElement('strong');
    mailStrong.textContent = emailVal;
    doneTextEl.appendChild(mailStrong);
    doneTextEl.appendChild(document.createTextNode('.'));

    recapText = 'Binômage Night · ' + code + '\n' + rows.map(function (r) { return r[0] + ' : ' + r[1]; }).join('\n');
    form.hidden = true;
    doneBox.classList.add('show');
    doneBox.focus();
    $('inscription').scrollIntoView({ block: 'start' });
  });

  $('copy').addEventListener('click', function () {
    var btn = this;
    function ok() {
      btn.textContent = 'Fiche copiée';
      setTimeout(function () { btn.textContent = 'Copier ma fiche'; }, 2200);
    }
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = recapText;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      var copied = false;
      try { copied = document.execCommand('copy'); } catch (e) {}
      document.body.removeChild(ta);
      if (copied) ok();
      else btn.textContent = 'Sélectionne la fiche ci-dessus';
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(recapText).then(ok, fallback);
    } else {
      fallback();
    }
  });

  $('again').addEventListener('click', function () {
    form.reset();
    Array.prototype.forEach.call(document.querySelectorAll('.field'), function (f) { setErr(f, '', false); });
    doneBox.classList.remove('show');
    form.hidden = false;
    edited = new WeakSet();
    show(0, true);
  });

  show(0, false);
})();
</script>
</body>
</html>
