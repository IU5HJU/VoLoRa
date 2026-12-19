<?php
// Pagina "VoLoRa 1.0.0" per https://www.iu5hju.it/ (accanto a index.php e rc1.php: stesso stile e stesse variabili).
// Salvala nella stessa cartella di index.php con il nome v1.php. Compatibile con PHP 5.4 e successivi.

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, max-age=0, must-revalidate');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$nome = 'VoLoRa';
$nominativo = 'IU5HJU';
$nome_completo = 'Michele Maccaoni';
$firma = $nominativo . ' ' . $nome_completo;
$sito = 'https://www.iu5hju.it/';
$installa = 'https://iu5hju.github.io/VoLoRa/';
$repo = 'https://github.com/IU5HJU/VoLoRa';
$reflector = 'https://volora.iu5hju.it/';
$release = $repo . '/releases/tag/v1.0.0';
$aggiornato = date('d/m/Y', (int) @filemtime(__FILE__));

function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b57d0">
<title>VoLoRa 1.0.0: la prima versione stabile</title>
<meta name="description" content="VoLoRa 1.0.0, prima versione stabile: Modo Memoria con cinque canali, Modo RPT, menu Potenza con i modi BOOST, reflector con HTTPS e APRS. Cosa è nuovo, cosa è provato e cosa manca.">
<link rel="canonical" href="<?= h($sito) ?>v1.php">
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
    <a href="v1.php" aria-current="page">Novità 1.0.0</a>
    <a href="https://volora.iu5hju.it/" rel="noopener">Reflector</a>
    <a href="https://github.com/IU5HJU/VoLoRa">GitHub</a>
  </nav>
</div></div>

<header class="hero">
  <div class="wrap">
    <p class="call">IU5HJU · Michele Maccaoni</p>
    <h1>VoLoRa 1.0.0</h1>
    <p class="lead">La <strong>prima versione stabile</strong>, uscita il <strong>12/12/2026</strong>. Il protocollo (versione 2) e le funzioni sono quelli che si intende mantenere. Qui si vede cosa è nuovo, cosa è provato su scheda, cosa manca e come aggiornare.</p>
    <div class="actions">
      <a class="btn primary" href="<?= h($installa) ?>">Installa il firmware</a>
      <a class="btn tonal" href="<?= h($release) ?>">Note di rilascio e file</a>
      <a class="btn" href="/">Torna al progetto</a>
    </div>
  </div>
</header>

<main class="wrap">

  <section aria-labelledby="stato">
    <h2 id="stato">A che punto siamo</h2>
    <p><span class="pill ok">PUBBLICATA</span> La <strong>1.0.0</strong> non è una pre-release: la pagina di installazione la propone come versione consigliata, per <strong>T3 V1.6.1</strong>, <strong>T-Beam V1.2 (SX1278)</strong> e <strong>T-Beam V1.2 (SX1262)</strong>. Dalla rc.1 si passa direttamente alla 1.0.0 (la 0.1.0 prevista non è mai uscita).</p>
    <div class="grid">
      <div class="card"><h3>Provata sul campo</h3><p>Voce, testi, ripetitore a due T3, nodo Internet e reflector sono provati su schede vere, con registri e foto nel <a href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/prove.md">registro delle prove</a>. I binari finali e l&rsquo;aggiornamento del reflector sono stati provati dagli utilizzatori e dal progettista (riferito).</p></div>
      <div class="card"><h3>Protocollo 2, voce invariata</h3><p>I pacchetti della voce non sono cambiati dalla beta.2: le schede già in uso si capiscono con le nuove. Le impostazioni <strong>restano</strong> se aggiorni dalla pagina web con la casella &laquo;Erase device&raquo; vuota.</p></div>
      <div class="card"><h3>Cosa non è ancora provato</h3><p>Il Modo Memoria sulla T-Beam, la ricezione in Memoria da un nodo vero e il BOOST a 22&nbsp;dBm sulla SX1262. Le note di rilascio lo dicono apertamente.</p></div>
    </div>
  </section>

  <section aria-labelledby="dicembre">
    <h2 id="dicembre">Novità di dicembre</h2>
    <div class="grid">
      <div class="card"><h3>Modo Memoria: cinque canali con nome</h3><p>Cinque canali con un nome di <strong>8 caratteri</strong> (lettere, cifre, <code>- _ . /</code>) e una frequenza fra 430 e 440 MHz; di base <code>MEM1</code>&hellip;<code>MEM5</code> su 433,475. Una sola frequenza per ricevere e trasmettere, senza shift. Dal menu un <strong>elenco a righe</strong> e il cambio di canale è <strong>a caldo</strong>, senza riavvio. Sigla <strong>MR</strong> sul display, a riposo &laquo;Canale: NOME&raquo;. Nomi e frequenze si cambiano dalla pagina di installazione e dalla pagina della scheda.</p></div>
      <div class="card"><h3>Modo RPT</h3><p>È il vecchio &laquo;Standard&raquo; con il nome nuovo: stesso profilo, con lo shift dei ripetitori. In rete viaggia ancora <strong>solo</strong> questo profilo.</p></div>
      <div class="card"><h3>Prima accensione in Diretta</h3><p>Con la memoria vuota la scheda parte in <strong>Modo Diretta</strong>, non più in Standard. Chi aggiorna mantiene le sue impostazioni.</p></div>
      <div class="card"><h3>Menu nel nuovo ordine</h3><p>Diretta, Memoria, RPT, Range, Messaggio, Invia testo, [Comandi Sysop], MeshCom, MeshCom ascolto, Potenza, Wi-Fi. <strong>Range e Messaggio seguono la frequenza della Diretta</strong>; la prima riga del display mostra la frequenza reale e la sigla del modo.</p></div>
      <div class="card"><h3>Potenza dal menu</h3><p>Un elenco a righe: fino a 2&nbsp;dBm (e a &minus;9 sulla SX1262), con la potenza in uso segnata. Si applica <strong>subito</strong>, senza riavvio.</p></div>
      <div class="card"><h3>Modi BOOST</h3><p><strong>20 dBm</strong> su tutte le schede e <strong>22 dBm</strong> sulla SX1262, <strong>solo per brevi periodi</strong>: il display scrive &laquo;SOLO BREVI PERIODI&raquo; e al <strong>riavvio la potenza torna a 17&nbsp;dBm</strong>. Il raffreddamento è a cura dell&rsquo;operatore.</p></div>
      <div class="card"><h3>GPS della T-Beam</h3><p>Diagnosi della seriale e ricerca automatica della velocità quando arrivano dati ma nessuna frase NMEA.</p></div>
    </div>
  </section>

  <section aria-labelledby="novembre">
    <h2 id="novembre">Novità dalla rc.1 (novembre)</h2>
    <div class="grid">
      <div class="card"><h3>Reflector in HTTPS</h3><p>Pagina pubblica servita dal reflector stesso con certificato Let&rsquo;s Encrypt e rinnovo automatico. A blocchi, pensata per il telefono.</p></div>
      <div class="card"><h3>Qualità del collegamento</h3><p>Per ogni trasmissione: Buono, Segnale radio debole o al limite, Problemi di rete, con SNR, margine, RSSI, pacchetti persi in radio e in rete e la <strong>distanza in km</strong> dal nodo.</p></div>
      <div class="card"><h3>APRS</h3><p>Stazioni e nodi compaiono su aprs.fi con il simbolo VoLoRa. La posizione è un dato personale: il nodo si pubblica solo se imposti <code>NODESSID</code> e la posizione fissa.</p></div>
      <div class="card"><h3>Ascolto dal web</h3><p>Chi non ha una radio VoLoRa ascolta il traffico da una pagina, dopo la verifica con QRZ.com. Spento di base, lo accende il sysop.</p></div>
      <div class="card"><h3>Wi-Fi che cade e torna</h3><p>Il nodo richiama da solo il collegamento e si ricollega al reflector, per esempio con l&rsquo;hotspot di un telefono.</p></div>
      <div class="card"><h3>Pagine più chiare</h3><p>Salva e Riavvia che si accendono solo quando serve, riquadro &laquo;Stato del nodo&raquo;, cronologia unica di voce e testi sulla pagina pubblica e modo scuro.</p></div>
    </div>
  </section>

  <section aria-labelledby="provato">
    <h2 id="provato">Cosa è già stato provato</h2>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Cosa</th><th>Stato</th></tr></thead>
        <tbody>
          <tr><td>Voce a turni nei profili e prova di potenza</td><td><span class="pill ok">provata</span> sulle schede e in aria a 5,02 km in movimento (14/11/2026)</td></tr>
          <tr><td>Ripetitore a due T3, comandi del sysop, messaggi</td><td><span class="pill ok">provati</span> a banco (16-18/11/2026)</td></tr>
          <tr><td>Nodo Internet e reflector con HTTPS e APRS</td><td><span class="pill ok">provati</span> con certificato vero, QSO su rete LTE e tre nodi collegati insieme (21-24/11/2026)</td></tr>
          <tr><td>Wi-Fi che cade e torna</td><td><span class="pill ok">provato</span> su T-Beam con l&rsquo;hotspot del telefono (24/11/2026)</td></tr>
          <tr><td>Modo Memoria, Modo RPT, menu a elenco, Potenza</td><td><span class="pill ok">provati su T3</span> (11/12/2026, riferito con foto e log)</td></tr>
          <tr><td>Pagina di installazione con i cinque canali</td><td><span class="pill ok">provata</span> con frequenze e nomi inseriti (11/12/2026)</td></tr>
          <tr><td>Binari finali delle tre schede e aggiornamento del reflector</td><td><span class="pill ok">riferiti</span> funzionanti da utilizzatori e progettista (12/12/2026), senza registri</td></tr>
        </tbody>
      </table>
    </div>
    <h3>Cosa non è ancora provato</h3>
    <div class="tablewrap">
      <table>
        <tbody>
          <tr><td>Modo Memoria sulla T-Beam e ricezione in Memoria da un nodo vero</td><td><span class="pill">da provare</span></td></tr>
          <tr><td>BOOST a 22 dBm sulla SX1262</td><td><span class="pill">da provare</span></td></tr>
          <tr><td>T-Beam SX1262: Standard, Range, trasmissione verso una SX1278</td><td><span class="pill">da provare</span></td></tr>
          <tr><td>MeshCom ascolto con dispositivi di terzi; deviazione del Morse</td><td><span class="pill">da provare</span></td></tr>
          <tr><td>Reflector con più nodi che trasmettono quasi insieme; primo rinnovo del certificato (verso il 19/01/2027)</td><td><span class="pill">da provare</span></td></tr>
          <tr><td>Distanze lunghe e mezzi in movimento oltre i 5 km</td><td><span class="pill">da provare</span></td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <section aria-labelledby="aggiornare">
    <h2 id="aggiornare">Come aggiornare</h2>
    <ol class="steps">
      <li><strong>Apri la pagina di installazione</strong><span>Con Chrome, Edge od Opera, e ricarica con Ctrl+Shift+R se la versione non compare.</span></li>
      <li><strong>Scegli la scheda e la versione 1.0.0</strong><span>Sulla T-Beam guarda la sigla del modulo radio, SX1278 o SX1262: il firmware sbagliato non fa partire la radio.</span></li>
      <li><strong>Lascia vuota la casella &laquo;Erase device&raquo;</strong><span>Così nominativo, frequenze, chiavi e canali restano al loro posto.</span></li>
      <li><strong>Controlla la versione</strong><span>Sulla seriale <code>CFG VERSION</code> deve dire <code>fw=v1.0.0</code>.</span></li>
    </ol>
    <div class="notice">
      <p><strong>Nominativo e antenna.</strong> Il firmware parte con <code>N0CALL</code>, che non trasmette. Collega l&rsquo;antenna a 433 MHz prima di alimentare la scheda.</p>
      <p><strong>Potenza.</strong> I modi BOOST sono solo per brevi periodi. Rispetta i limiti di potenza e le frequenze della tua licenza.</p>
    </div>
  </section>

</main>

<footer>
  <div class="wrap">
    <div class="links">
      <a href="/">Pagina del progetto</a>
      <a href="<?= h($installa) ?>">Installa il firmware</a>
      <a href="<?= h($release) ?>">Release 1.0.0</a>
      <a href="https://github.com/IU5HJU/VoLoRa/tree/main/docs">Documentazione</a>
      <a href="https://www.qrz.com/db/IU5HJU">QRZ.com</a>
    </div>
    <div>IU5HJU Michele Maccaoni · Ultimo aggiornamento: <?= h($aggiornato) ?></div>
  </div>
</footer>

</body>
</html>
