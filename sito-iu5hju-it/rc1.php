<?php
// Pagina "Verso la release candidate" del progetto VoLoRa per https://www.iu5hju.it/ (accanto a index.php: stesso stile e stesse variabili).
// Salvala nella stessa cartella di index.php con il nome rc1.php. Quando esce la rc.1, aggiorna $rc_pubblicata e il testo della sezione "Stato".
// Le cifre qui sotto ($prove_totali, $prove_avviate) vengono da docs/prove-da-fare-rc1.md del repository: aggiornale quando cambiano.
// Compatibile con PHP 5.4 e successivi (niente sintassi di PHP 7 e oltre).

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, max-age=0, must-revalidate');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$nome = 'VoLoRa';
$nominativo = 'IU5HJU';
$nome_completo = 'Michele Maccaoni';
$firma = $nominativo . ' ' . $nome_completo;
$sito = 'https://www.iu5hju.it/';
$pagina = $sito . 'rc1.php';
$titolo = $nome . ' — la release candidate rc.1 è uscita';
$descrizione = $nome . ': la prima release candidate (rc.1) è uscita il 19/11/2026: cosa è nuovo dalla beta.2, cosa è provato su schede, cosa manca e come aiutare a provarla.';
$installa = 'https://iu5hju.github.io/VoLoRa/';
$reflector = 'https://volora.iu5hju.it/';
$repo = 'https://github.com/IU5HJU/VoLoRa';
$docs = $repo . '/blob/main/docs/';
$release_rc = $repo . '/releases/tag/v0.1.0-rc.1';
$ultima_release = 'v0.1.0-rc.1 (19/11/2026)';  // da aggiornare quando esce una nuova release
$rc_pubblicata = true;                            // la rc.1 e' uscita il 19/11/2026
$stato_al = '19/11/2026';                         // data dello stato descritto qui sotto
$prove_totali = 4;                               // voci di docs/prove-da-fare-rc1.md ancora aperte (alcune gia' avviate)
$prove_avviate = 2;                               // quelle con un pezzo gia' provato
$aggiornato = date('d/m/Y', (int) @filemtime(__FILE__));

function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Versione pubblicata sulla pagina di installazione (array con 'version' e 'commit'), oppure null se non si riesce a saperla.
function versione_pubblicata()
{
    $url = getenv('VOLORA_VERSION_URL') ?: 'https://iu5hju.github.io/VoLoRa/version.json';
    $cache = sys_get_temp_dir() . '/volora_version_cache.json';  // l'ultima lettura riuscita
    $guasto = sys_get_temp_dir() . '/volora_version_fail';      // quando e' fallita l'ultima lettura
    $eta = function ($f) { return is_file($f) ? time() - (int) @filemtime($f) : PHP_INT_MAX; };
    $raw = null;
    if ($eta($cache) < 3600) {
        $raw = @file_get_contents($cache);  // letta meno di un'ora fa
    } elseif ($eta($guasto) >= 600) {
        // Lettura vera, con 3 secondi al massimo. Se fallisce lo si ricorda per 10 minuti: cosi' se GitHub non risponde non si aspetta a ogni visita.
        $ctx = stream_context_create(array('http' => array('timeout' => 3, 'header' => "User-Agent: www.iu5hju.it\r\n")));
        $letto = @file_get_contents($url, false, $ctx);
        if (is_string($letto) && $letto !== '') {
            $raw = $letto;
            @file_put_contents($cache, $raw, LOCK_EX);
            @unlink($guasto);
        } else {
            @touch($guasto);
        }
    }
    if (!is_string($raw) && is_file($cache)) {
        $raw = @file_get_contents($cache);  // il sito non risponde: meglio una copia vecchia che niente
    }
    $j = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($j) || !isset($j['version']) || !is_string($j['version'])) {
        return null;
    }
    // Si mostra solo quello che ha la forma di una versione: niente testo libero in pagina
    if (!preg_match('~^[A-Za-z0-9._/ -]{1,40}$~', $j['version'])) {
        return null;
    }
    $commit = (isset($j['commit']) && is_string($j['commit']) && preg_match('~^[0-9a-f]{7,40}$~', $j['commit'])) ? substr($j['commit'], 0, 7) : '';
    return array('version' => $j['version'], 'commit' => $commit);
}

$pub = versione_pubblicata();
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b57d0">
<title><?= h($titolo) ?></title>
<meta name="description" content="<?= h($descrizione) ?>">
<link rel="canonical" href="<?= h($pagina) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= h($nome) ?>">
<meta property="og:title" content="<?= h($titolo) ?>">
<meta property="og:description" content="<?= h($descrizione) ?>">
<meta property="og:url" content="<?= h($pagina) ?>">
<meta property="og:locale" content="it_IT">
<meta property="og:image" content="<?= h($sito) ?>og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="VoLoRa: voce radioamatoriale su LoRa a 433 MHz">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?= h($sito) ?>og-image.png">
<meta name="twitter:title" content="<?= h($titolo) ?>">
<meta name="twitter:description" content="<?= h($descrizione) ?>">
<style>

:root {
  color-scheme: light dark;
  /* colori (schema chiaro) */
  --md-primary: #0b57d0;
  --md-on-primary: #ffffff;
  --md-primary-container: #d3e3fd;
  --md-on-primary-container: #041e49;
  --md-secondary-container: #dde3ea;
  --md-on-secondary-container: #151c22;
  --md-tertiary-container: #c4eed0;
  --md-on-tertiary-container: #072711;
  --md-warn-container: #ffdea6;
  --md-on-warn-container: #261900;
  --md-surface: #f8f9ff;
  --md-surface-container-lowest: #ffffff;
  --md-surface-container-low: #f2f3fa;
  --md-surface-container: #eceef4;
  --md-surface-container-high: #e6e8ee;
  --md-on-surface: #191c20;
  --md-on-surface-variant: #43474e;
  --md-outline: #73777f;
  --md-outline-variant: #c3c6cf;
  --md-code: #e6e8ee;
  /* forme */
  --r-xs: 4px; --r-sm: 8px; --r-md: 12px; --r-lg: 16px; --r-xl: 28px; --r-full: 999px;
  /* spaziature (multipli di 8) */
  --s1: 8px; --s2: 16px; --s3: 24px; --s4: 32px; --s5: 40px; --s6: 48px; --s8: 64px;
  --font: Roboto, system-ui, -apple-system, "Segoe UI", "Helvetica Neue", Arial, sans-serif;
}
@media (prefers-color-scheme: dark) {
  :root {
    --md-primary: #a8c7fa;
    --md-on-primary: #062e6f;
    --md-primary-container: #0842a0;
    --md-on-primary-container: #d3e3fd;
    --md-secondary-container: #3f4850;
    --md-on-secondary-container: #dde3ea;
    --md-tertiary-container: #0a3d1a;
    --md-on-tertiary-container: #c4eed0;
    --md-warn-container: #4b3a00;
    --md-on-warn-container: #ffdea6;
    --md-surface: #111318;
    --md-surface-container-lowest: #0c0e13;
    --md-surface-container-low: #191b20;
    --md-surface-container: #1d2024;
    --md-surface-container-high: #282a2f;
    --md-on-surface: #e2e2e9;
    --md-on-surface-variant: #c3c6cf;
    --md-outline: #8d9199;
    --md-outline-variant: #43474e;
    --md-code: #282a2f;
  }
}

* { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; scroll-padding-top: 88px; }
@media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } * { transition: none !important; } }
body {
  margin: 0; background: var(--md-surface); color: var(--md-on-surface);
  font: 400 1rem/1.625 var(--font); letter-spacing: .01em;
}
.wrap { max-width: 880px; margin: 0 auto; padding: 0 var(--s2); }
@media (min-width: 720px) { .wrap { padding: 0 var(--s3); } }

/* barra superiore */
.topbar { position: sticky; top: 0; z-index: 10; background: var(--md-surface-container); border-bottom: 1px solid var(--md-outline-variant); }
.topbar .wrap { display: flex; align-items: center; gap: var(--s2); min-height: 64px; }
.topbar .brand { font-weight: 500; font-size: 1.375rem; line-height: 1.2; color: var(--md-on-surface); text-decoration: none; margin-right: auto; }
.topbar nav { display: flex; gap: var(--s1); overflow-x: auto; }
.topbar nav a {
  flex: 0 0 auto; padding: 8px 16px; border-radius: var(--r-full); font-size: .875rem; font-weight: 500;
  color: var(--md-on-surface-variant); text-decoration: none; transition: background-color .15s;
}
.topbar nav a:hover { background: color-mix(in srgb, var(--md-on-surface) 8%, transparent); }
.topbar nav a[aria-current="page"] { background: var(--md-secondary-container); color: var(--md-on-secondary-container); }

/* intestazione della pagina */
header.hero { padding: var(--s6) 0 var(--s5); background: var(--md-surface); }
.call {
  display: inline-block; margin: 0 0 var(--s2); padding: 4px 12px; border-radius: var(--r-sm);
  background: var(--md-primary-container); color: var(--md-on-primary-container);
  font-size: .75rem; font-weight: 500; letter-spacing: .08em; text-transform: uppercase;
}
h1 { font: 400 clamp(2.25rem, 6vw, 3.5rem)/1.12 var(--font); letter-spacing: -.01em; margin: 0 0 var(--s2); }
.lead { color: var(--md-on-surface-variant); font-size: 1.125rem; line-height: 1.6; margin: 0 0 var(--s4); max-width: 62ch; }

/* pulsanti: pieno, tonale, con bordo */
.actions { display: flex; flex-wrap: wrap; gap: var(--s1) var(--s2); }
.btn {
  position: relative; display: inline-flex; align-items: center; justify-content: center; min-height: 40px;
  padding: 10px 24px; border-radius: var(--r-full); font: 500 .875rem/1.25 var(--font); letter-spacing: .02em;
  text-decoration: none; border: 1px solid var(--md-outline); color: var(--md-primary); background: transparent;
  transition: background-color .15s, box-shadow .15s;
}
.btn:hover { background: color-mix(in srgb, var(--md-primary) 8%, transparent); }
.btn.primary { background: var(--md-primary); color: var(--md-on-primary); border-color: transparent; }
.btn.primary:hover { background: color-mix(in srgb, var(--md-on-primary) 8%, var(--md-primary)); box-shadow: 0 1px 3px rgba(0,0,0,.3); }
.btn.tonal { background: var(--md-secondary-container); color: var(--md-on-secondary-container); border-color: transparent; }
a { color: var(--md-primary); text-underline-offset: 3px; }
a:focus-visible, .btn:focus-visible, .topbar nav a:focus-visible { outline: 3px solid var(--md-primary); outline-offset: 2px; }

/* sezioni */
main section { padding: var(--s5) 0 var(--s1); }
main section + section { border-top: 1px solid var(--md-outline-variant); margin-top: var(--s3); }
h2 { font: 400 1.75rem/1.25 var(--font); margin: 0 0 var(--s2); }
h3 { font: 500 1.0625rem/1.4 var(--font); margin: 0 0 var(--s1); }
p { margin: 0 0 var(--s2); }
section > p, .lead { max-width: 72ch; }

/* schede */
.grid { display: grid; gap: var(--s2); grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); margin: var(--s3) 0; }
.card {
  background: var(--md-surface-container-low); border: 1px solid var(--md-outline-variant); border-radius: var(--r-lg);
  padding: var(--s3); transition: background-color .15s;
}
.card:hover { background: var(--md-surface-container); }
.card h3 { margin-bottom: var(--s1); }
.card p { margin: 0; color: var(--md-on-surface-variant); font-size: .9375rem; line-height: 1.55; }

/* passi numerati */
.steps { list-style: none; counter-reset: s; margin: var(--s3) 0; padding: 0; display: grid; gap: var(--s2); }
.steps li {
  counter-increment: s; position: relative; background: var(--md-surface-container-low);
  border: 1px solid var(--md-outline-variant); border-radius: var(--r-lg); padding: var(--s2) var(--s3) var(--s2) 72px; min-height: 72px;
}
.steps li::before {
  content: counter(s); position: absolute; left: var(--s2); top: var(--s2); width: 40px; height: 40px; border-radius: 50%;
  background: var(--md-primary-container); color: var(--md-on-primary-container);
  font-weight: 500; display: grid; place-items: center;
}
.steps strong { display: block; font-weight: 500; font-size: 1.0625rem; margin-bottom: 2px; }
.steps span { color: var(--md-on-surface-variant); font-size: .9375rem; }

/* tabelle */
.tablewrap { overflow-x: auto; margin: var(--s3) 0; border: 1px solid var(--md-outline-variant); border-radius: var(--r-lg); background: var(--md-surface-container-lowest); }
table { width: 100%; border-collapse: collapse; font-size: .9375rem; line-height: 1.5; }
th, td { text-align: left; padding: 14px var(--s2); border-bottom: 1px solid var(--md-outline-variant); vertical-align: top; }
th { background: var(--md-surface-container); font-weight: 500; font-size: .8125rem; letter-spacing: .04em; color: var(--md-on-surface-variant); white-space: nowrap; }
tbody tr:hover { background: color-mix(in srgb, var(--md-primary) 5%, transparent); }
tr:last-child td { border-bottom: 0; }
td:first-child { min-width: 11em; }

/* etichette e codice */
.pill {
  display: inline-block; padding: 2px 12px; margin-right: 4px; border-radius: var(--r-sm); font-size: .75rem; font-weight: 500;
  letter-spacing: .04em; line-height: 1.5; background: var(--md-secondary-container); color: var(--md-on-secondary-container);
}
.pill.ok { background: var(--md-tertiary-container); color: var(--md-on-tertiary-container); }
code { background: var(--md-code); padding: 2px 8px; border-radius: var(--r-xs); font: .875em ui-monospace, "SF Mono", Menlo, Consolas, monospace; }

/* avviso */
.notice {
  background: var(--md-warn-container); color: var(--md-on-warn-container); border-radius: var(--r-lg);
  padding: var(--s3); margin: var(--s3) 0;
}
.notice p { margin-bottom: var(--s1); }
.notice p:last-child { margin-bottom: 0; }
.notice a { color: inherit; }

/* schemi */
figure.schema { margin: var(--s3) 0; background: var(--md-surface-container-low); border: 1px solid var(--md-outline-variant); border-radius: var(--r-lg); padding: var(--s2); }
figure.schema h3 { margin: 0 0 var(--s1); }
figure.schema a { display: block; }
figure.schema img { display: block; width: 100%; height: auto; border-radius: var(--r-md); background: #fff; }
figure.schema figcaption { color: var(--md-on-surface-variant); font-size: .875rem; margin-top: var(--s1); }

/* piede */
footer { margin-top: var(--s8); padding: var(--s4) 0 var(--s5); background: var(--md-surface-container); color: var(--md-on-surface-variant); font-size: .875rem; }
footer .links { display: flex; flex-wrap: wrap; gap: var(--s1) var(--s3); margin-bottom: var(--s2); }
footer a { color: var(--md-primary); font-weight: 500; text-decoration: none; }
footer a:hover { text-decoration: underline; }

@media (max-width: 560px) {
  .topbar .wrap { flex-wrap: wrap; padding-top: var(--s1); padding-bottom: var(--s1); }
  .topbar .brand { font-size: 1.25rem; }
  .topbar nav { width: 100%; }
  .topbar nav a { padding: 8px 10px; }
  header.hero { padding: var(--s4) 0 var(--s3); }
  .btn { width: 100%; }
  .steps li { padding-left: 64px; }
  .card { padding: var(--s2); }
}
</style>
</head>
<body>

<div class="topbar"><div class="wrap">
  <a class="brand" href="/"><?= h($nome) ?></a>
  <nav aria-label="Principale">
    <a href="/">Progetto</a>
    <a href="v1.php">Novità 1.0.0</a>
    <a href="<?= h($reflector) ?>" rel="noopener">Reflector</a>
    <a href="<?= h($repo) ?>">GitHub</a>
  </nav>
</div></div>

<header class="hero">
  <div class="wrap">
    <p class="call"><?= h($nominativo) ?> · <?= h($nome_completo) ?></p>
    <h1><?= h($nome) ?> rc.1</h1>
    <p><span class="pill">STORICO</span> Questa pagina racconta la release candidate del 19/11/2026. La versione stabile attuale è la <a href="v1.php">1.0.0</a>.</p>
    <p class="lead">La <strong>rc.1</strong> è uscita il <strong>19/11/2026</strong> ed è la versione che si pensa sia quella buona: se non emergono difetti diventa la stabile, senza modifiche. Qui si vede cosa è cambiato dalla beta.2, cosa è provato, cosa manca e come aiutare a provarla.</p>
    <div class="actions">
      <a class="btn primary" href="<?= h($installa) ?>">Installa il firmware</a>
      <a class="btn tonal" href="v1.php">Passa alla 1.0.0</a>
      <a class="btn" href="<?= h($release_rc) ?>">Note di rilascio e file</a>
      <a class="btn" href="<?= h($sito) ?>">Torna alla pagina del progetto</a>
    </div>
  </div>
</header>

<main class="wrap">

  <section aria-labelledby="stato">
    <h2 id="stato">A che punto siamo (<?= h($stato_al) ?>)</h2>
<?php if ($rc_pubblicata): ?>
    <p><span class="pill ok">PUBBLICATA</span> La <strong>rc.1</strong> è uscita il <strong>19/11/2026</strong> come <em>pre-release</em> su GitHub, con i firmware di <strong>T3 V1.6.1</strong>, <strong>T-Beam V1.2 (SX1278)</strong> e <strong>T-Beam V1.2 (SX1262)</strong>: <a href="<?= h($release_rc) ?>">note di rilascio e file</a>. La pagina di installazione la propone come <strong>versione consigliata</strong> (etichetta <em>RC</em>).</p>
<?php else: ?>
    <p><span class="pill">IN PREPARAZIONE</span> La rc.1 <strong>non è ancora stata pubblicata</strong>. L&rsquo;ultima versione rilasciata è <code><?= h($ultima_release) ?></code>; tutto ciò che è descritto sotto è nelle versioni di sviluppo, che si installano dalla stessa pagina scegliendo &laquo;Sviluppo&raquo; nel menu delle versioni.</p>
<?php endif; ?>
    <div class="grid">
      <div class="card"><h3>Il programma è pronto</h3><p>Le funzioni previste per la rc.1 sono state scritte e i test sul PC passano a ogni modifica; le schede si provano a banco e sul campo.</p></div>
      <div class="card"><h3><?= (int) $prove_totali ?> prove su schede ancora aperte</h3><p>Riguardano la <strong>T-Beam SX1262</strong> (provata solo in ricezione) e le prove con <strong>un altro radioamatore</strong>. <strong>Nessuna blocca la rc.1</strong>: le note di rilascio dicono chiaramente che non sono provate.</p></div>
      <div class="card"><h3>Provata su due schede</h3><p>Voce, messaggi, ripetitore, nodo Internet e reflector sono stati provati su T3 e T-Beam nei giorni 14-19/11/2026, con registri e foto nel <a href="<?= h($docs) ?>prove.md">registro delle prove</a>.</p></div>
    </div>
  </section>

  <section aria-labelledby="novita">
    <h2 id="novita">Cosa è nuovo dalla beta.2</h2>
    <div class="grid">
      <div class="card"><h3>Ripetitore con due T3</h3><p>Una scheda RX e una TX collegate con quattro fili. La RX <strong>configura da sola la TX</strong> sul filo seriale, e la TX <strong>si riconosce da sola</strong> quando sente i battiti della RX. Pagina di gestione della RX dalla rete di casa.</p></div>
      <div class="card"><h3>Comandi del sysop via radio</h3><p>STATO, POTENZA, SPEGNI (anche a tempo), RIACCENDI, IDENTIFICA e RIAVVIA, <strong>firmati</strong> con una chiave e con un contatore che impedisce di ripeterli. Funzionano sul ripetitore e sul nodo Internet.</p></div>
      <div class="card"><h3>Messaggi vocali via ripetitore</h3><p>Il ripetitore ascolta i messaggi, li tiene e li <strong>ritrasmette</strong>. Chi riceve legge sul display se è arrivato <strong>&laquo;via RPT&raquo;</strong> oppure <strong>&laquo;DIRETTO&raquo;</strong>.</p></div>
      <div class="card"><h3>Nodo Internet e reflector</h3><p>Nodi su Wi-Fi e un reflector a cui collegarsi <strong>senza aprire porte sul router</strong>. Configurazione dal telefono all&rsquo;avvio e <strong>pagina di gestione dalla rete di casa</strong>, con indirizzo e password sul display.</p></div>
      <div class="card"><h3>Testi, MeshCom, posizione</h3><p>Testi brevi (150 caratteri) e casella dei messaggi; escursione a tempo sulle reti MeshCom; posizione e GPS; distanza in km nella prova di potenza.</p></div>
      <div class="card"><h3>Più pulito sul display</h3><p>La <strong>versione del firmware all&rsquo;avvio</strong>, l&rsquo;uscita dal modo prova con tre clic, il segnale giusto negli identificativi e un registro più chiaro sulla seriale.</p></div>
      <div class="card"><h3>T-Beam con radio SX1262</h3><p>Firmware dedicato, provato in ricezione di un messaggio da una T3. Controlla la sigla sul modulo: il firmware sbagliato non fa partire la radio.</p></div>
      <div class="card"><h3>Audio sulla T-Beam SX1278</h3><p>Microfono, amplificatore e altoparlante provati anche <strong>attraverso il ripetitore</strong>, con la &laquo;coda&raquo; rumorosa dopo il PTT risolta.</p></div>
    </div>
    <p>Il <strong>protocollo resta alla versione 2</strong> e i pacchetti della voce non sono cambiati: le novità funzionano però solo fra schede con questa versione.</p>
  </section>

  <section aria-labelledby="provato">
    <h2 id="provato">Cosa è già stato provato</h2>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Cosa</th><th>Stato</th></tr></thead>
        <tbody>
          <tr><td>Voce a turni nei tre profili</td><td><span class="pill ok">provata</span> sulle schede e in aria a 5,02 km in movimento (14/11/2026)</td></tr>
          <tr><td>Ripetitore con due T3</td><td><span class="pill ok">provato a banco</span> (16-18/11/2026): la voce passa, la RX configura la TX, la TX si forza da sola</td></tr>
          <tr><td>Comandi del sysop sul ripetitore</td><td><span class="pill ok">provati</span> tutti, compreso SPEGNI a tempo</td></tr>
          <tr><td>Comandi del sysop sul nodo</td><td><span class="pill ok">provati</span> tutti (18/11/2026): il nodo spento non manda niente in rete, resta in ascolto e si riaccende da solo al comando; la potenza resta dopo il riavvio</td></tr>
          <tr><td>Messaggi vocali via ripetitore</td><td><span class="pill ok">provati</span> (18/11/2026): il ripetitore ascolta, tiene e ritrasmette i messaggi senza perdite; la ricevente mostra &laquo;via RPT&raquo; e &laquo;DIRETTO&raquo; e le due copie, ascoltate con una chiavetta SDR, sono <strong>perfettamente intelligibili</strong></td></tr>
          <tr><td>Nodo Internet e pagina di gestione</td><td><span class="pill ok">provati</span> sulle schede (12-14/11/2026) e la pagina della RX del ripetitore (18/11/2026)</td></tr>
          <tr><td>Nodo da una scheda azzerata</td><td><span class="pill ok">provato</span> (19/11/2026): <em>manca NODEID</em> sul display, rete Wi-Fi di configurazione e pagina dal telefono, finestra di 3 minuti che si chiude da sola (si prolunga di 60&nbsp;s dall&rsquo;ultima richiesta, non per il solo telefono collegato), cambio di <code>NODEID</code> dal telefono <strong>applicato da solo alla chiusura della finestra</strong>, collegamento al Wi-Fi di casa e al reflector, anche da una rete cellulare</td></tr>
          <tr><td>Gestione dalla rete di casa dal computer</td><td><span class="pill ok">provata</span> (19/11/2026): <code>volora-XXXX.local</code> e indirizzo numerico chiedono utente e password, la password sbagliata non apre la pagina, una modifica salvata dalla pagina arriva alla scheda</td></tr>
          <tr><td>Profilo Diretta, MeshCom ascolto, registrazioni di fila</td><td><span class="pill ok">provati</span> (18-19/11/2026): Diretta nei due versi con voce intelligibile; MeshCom ascolto fra due schede con rientro automatico alla voce nei due versi; 10 registrazioni di fila sulla T3 e 8 sulla T-Beam senza frame persi</td></tr>
          <tr><td>Prova di potenza con i chilometri</td><td><span class="pill ok">provata</span> (18/11/2026): distanza mostrata uguale a quella calcolata (959&nbsp;km con una posizione di prova)</td></tr>
          <tr><td>Reflector (server e pagine) e voce attraverso il reflector</td><td><span class="pill ok">provati</span> (18/11/2026): la voce da un nodo su rete cellulare passa dal reflector al ripetitore e dal reflector al nodo, nei due sensi, ascoltata con una chiavetta SDR: <strong>perfettamente intelligibile</strong>, nessun frame perso</td></tr>
          <tr><td>Versione del firmware all&rsquo;avvio</td><td><span class="pill ok">provata</span> sul ripetitore, sulla T-Beam e sul nodo, con IP e password sul display</td></tr>
          <tr><td>T-Beam con radio SX1262</td><td><span class="pill ok">riceve</span> un messaggio da una T3; Standard, Range e trasmissione <span class="pill">da provare</span></td></tr>
          <tr><td>Identificativo in Morse a tono in FM</td><td><span class="pill ok">provato e misurato</span> con una chiavetta SDR sul nodo e sul ripetitore: nominativo decodificato, tono 700&nbsp;Hz, 15 parole al minuto, 60&nbsp;dB sul fondo</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <section aria-labelledby="manca">
    <h2 id="manca">Cosa manca</h2>
    <p>Le prove ancora aperte, per gruppo (elenco completo con cosa fare e cosa riportare nella <a href="<?= h($docs) ?>prove-da-fare-rc1.md">scaletta delle prove</a>):</p>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Gruppo</th><th>Cosa resta</th></tr></thead>
        <tbody>
          <tr><td>T-Beam SX1262 (con un altro radioamatore)</td><td>Standard e Range nei due versi, trasmissione verso una SX1278, prova dei toni dopo la correzione, MeshCom ascolto sulla sua scheda</td></tr>
          <tr><td>MeshCom con un dispositivo di terzi</td><td>provato fra due schede del progetto, non con un MeshCom esterno</td></tr>
          <tr><td>Decodifica sulla T3 in Diretta</td><td>tempo per frame di 33-37&nbsp;ms in media (il limite è 40&nbsp;ms): voce intelligibile, margine sottile, in indagine</td></tr>
          <tr><td>Sul campo</td><td>distanze lunghe e mezzi in movimento: una sola prova (5,02 km), le misure oltre restano per la stabile</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <section aria-labelledby="aiuto">
    <h2 id="aiuto">Come puoi aiutare</h2>
    <p>Se hai due schede (T3 o T-Beam) e sei radioamatore, puoi provare la rc.1 e raccontare cosa succede. Le prove più utili:</p>
    <ol class="steps">
      <li><strong>Aggiorna tutte le schede</strong><span>Dalla pagina di installazione, lasciando la versione proposta (<code>v0.1.0-rc.1</code>, etichetta RC) e la casella &laquo;Erase device&raquo; vuota: le tue impostazioni restano.</span></li>
      <li><strong>Provala a modo tuo</strong><span>La voce nei tre profili, i messaggi, il profilo Diretta, MeshCom ascolto, il ripetitore o il nodo se li hai montati, la T-Beam con SX1262 (Standard, Range, trasmissione).</span></li>
      <li><strong>Racconta cosa vedi</strong><span>Apri una segnalazione su GitHub con la scheda, la riga <code>CFG VERSION</code>, cosa hai fatto, cosa ti aspettavi e un estratto del registro seriale (il pulsante &laquo;Salva su file&raquo; della pagina). Togli password e chiavi dal registro prima di pubblicarlo.</span></li>
    </ol>
    <div class="actions">
      <a class="btn primary" href="<?= h($repo) ?>/issues">Segnala un problema o un esito</a>
      <a class="btn" href="<?= h($docs) ?>prove-da-fare-rc1.md">Scaletta delle prove</a>
      <a class="btn" href="<?= h($docs) ?>prove.md">Registro delle prove</a>
    </div>
  </section>

  <section aria-labelledby="avvisi">
    <h2 id="avvisi">Se aggiorni da una versione più vecchia</h2>
    <div class="notice">
      <p><strong>Aggiorna tutte le schede.</strong> Un pacchetto ritrasmesso da un ripetitore ha un flag in più, che la beta.2 scarta.</p>
      <p><strong>I profili hanno cambiato nome.</strong> Lo <em>Standard</em> è ora il Codec2 3200 (SF7, 250&nbsp;kHz); il <em>Range</em> è il Codec2 1200 (SF8, 250&nbsp;kHz). I parametri radio sono quelli di prima.</p>
      <p><strong>Frequenza predefinita 433,475&nbsp;MHz</strong> per le schede vuote; una scheda già configurata tiene la sua. Due schede che si devono sentire hanno la stessa frequenza.</p>
      <p><strong>Aggiorna dalla pagina web</strong> (non scrivere solo un file sulla scheda): la tabella delle partizioni è cambiata, e la pagina conserva le impostazioni se lasci vuota la casella &laquo;Erase device&raquo;.</p>
      <p><strong>Nominativo, antenna, normativa.</strong> Il firmware parte con <code>N0CALL</code>, che non trasmette. Trasmetti solo con il tuo nominativo, con l&rsquo;antenna a 433&nbsp;MHz collegata e nei limiti della tua licenza. I contenuti non sono cifrati.</p>
    </div>
  </section>

  <section aria-labelledby="dopo">
    <h2 id="dopo">E dopo la rc.1?</h2>
    <p>Se nella rc.1 non emergono difetti, diventa la versione <strong>stabile</strong>, senza altre modifiche. Se ne emergono, si correggono e si pubblica una rc.2. Le misure sul campo a distanze maggiori e gli altri miglioramenti sono previsti dopo; l&rsquo;elenco è nella <a href="<?= h($docs) ?>roadmap.md">roadmap</a>.</p>
    <div class="actions">
      <a class="btn" href="<?= h($repo) ?>/releases">Versioni rilasciate</a>
      <a class="btn" href="<?= h($release_rc) ?>">Note di rilascio della rc.1</a>
      <a class="btn" href="<?= h($docs) ?>roadmap.md">Roadmap</a>
    </div>
  </section>

</main>

<footer>
  <div class="wrap">
    <div class="links">
      <a href="<?= h($sito) ?>">Pagina del progetto</a>
      <a href="<?= h($installa) ?>">Installa il firmware</a>
      <a href="<?= h($repo) ?>">GitHub</a>
      <a href="<?= h($repo) ?>/tree/main/docs">Documentazione</a>
      <a href="https://www.qrz.com/db/<?= h($nominativo) ?>">QRZ.com</a>
    </div>
    <div><?= h($firma) ?> · Stato al <?= h($stato_al) ?> · Ultimo aggiornamento: <?= h($aggiornato) ?></div>
  </div>
</footer>

</body>
</html>
