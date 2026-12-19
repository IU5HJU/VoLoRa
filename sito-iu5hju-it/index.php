<?php
// Pagina del progetto VoLoRa per https://www.iu5hju.it/ (sostituisce il vecchio index.html: stesso stile, contenuti e indirizzi aggiornati).
//
// IMPORTANTE: sul server cancella o rinomina il vecchio index.html (o index.htm) nella stessa cartella. Molti server, a parita' di nome, mostrano
// prima l'index.html e non guardano nemmeno l'index.php: e' il motivo piu' comune per cui si continua a vedere il vecchio nome.
//
// Per cambiare nome, testi o indirizzi basta modificare le variabili qui sotto: l'HTML le usa tutte. Se vuoi l'anteprima con l'immagine quando
// condividi il link (Telegram, WhatsApp...), carica nella stessa cartella anche og-image.png (1200x630): se c'e', la pagina la usa da sola.
// La riga "Versione pubblicata" legge https://iu5hju.github.io/VoLoRa/version.json (3 secondi al massimo, con una copia di 1 ora nella cartella
// temporanea del server); se non si riesce a leggerlo la riga non compare e il resto della pagina non cambia.
// Compatibile con PHP 5.4 e successivi (niente sintassi di PHP 7 e oltre): funziona anche sugli hosting con una versione vecchia.

// La pagina non va tenuta in cache da browser e proxy: cosi' un cambio di nome o di testo si vede subito.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, max-age=0, must-revalidate');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$nome = 'VoLoRa';
$nominativo = 'IU5HJU';
$nome_completo = 'Michele Maccaoni';  // accanto al nominativo, in alto e a piede pagina
$firma = $nominativo . ' ' . $nome_completo;
$sito = 'https://www.iu5hju.it/';  // l'indirizzo con cui il sito risponde davvero (con www): serve all'indirizzo canonico e all'immagine dell'anteprima
$titolo = $nome . ' — voce radioamatoriale su LoRa a 433 MHz';
$descrizione = $nome . ': voce digitale (Codec2) su LoRa a 433 MHz tra schede LILYGO T3 e T-Beam, per radioamatori. Versione stabile 1.0.0: voce a turni in cinque modi '
    . '(Memoria con cinque canali, RPT, Diretta, Range, Messaggio), testi, ripetitore, collegamento a Internet con il reflector. Open source, GPL-3.0.';
$installa = 'https://iu5hju.github.io/VoLoRa/';
$repo = 'https://github.com/IU5HJU/VoLoRa';
$docs = $repo . '/blob/main/docs/';
$reflector = 'https://volora.iu5hju.it/';  // la pagina pubblica del reflector (HTTPS), di sola lettura
$paypal = 'https://www.paypal.me/maccalampo';
$img_github = 'https://raw.githubusercontent.com/IU5HJU/VoLoRa/main/docs/images/';  // gli schemi sono nel repository, in docs/images
// Gli schemi dei collegamenti: se carichi le tre PNG nella cartella "immagini" accanto a questo file la pagina usa quelle (piu' veloci e indipendenti da GitHub),
// altrimenti le prende dal repository.
function schema_url($file)
{
    global $sito, $img_github;
    return is_file(__DIR__ . '/immagini/' . $file) ? $sito . 'immagini/' . $file : $img_github . $file;
}
$schemi = array(
    array('collegamenti-t3.png', 'LILYGO LoRa32 T3 V1.6.1',
          'Collegamenti della T3 V1.6.1: microfono INMP441 e amplificatore MAX98357A sull&rsquo;I2S, altoparlante, pulsante PTT sull&rsquo;IO0 e pulsante del volume sull&rsquo;IO15, alimentazione. Il display OLED &egrave; gi&agrave; sulla scheda.'),
    array('collegamenti-tbeam.png', 'LILYGO T-Beam V1.2',
          'Collegamenti della T-Beam V1.2 (SX1278 e SX1262): microfono, amplificatore e altoparlante, pulsanti, display OLED sull&rsquo;I2C (IO21 e IO22), con il PMU AXP2101 e il GPS di bordo.'),
    array('collegamenti-ripetitore.png', 'Ripetitore con due T3',
          'Il ripetitore: due T3, una RX e una TX, collegate con quattro fili (5&nbsp;V, massa e la seriale incrociata: l&rsquo;IO2 di una con l&rsquo;IO36 dell&rsquo;altra). Le schede sono quelle normali, con microfono e altoparlante come al solito: il pulsante del volume e l&rsquo;altoparlante di monitor si collegano alla RX.'),
);
$ultima_release = 'v1.0.0 (12/12/2026)';  // da aggiornare quando esce una nuova release
$aggiornato = date('d/m/Y', (int) @filemtime(__FILE__));  // data dell'ultima modifica di questo file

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
$immagine = is_file(__DIR__ . '/og-image.png') ? $sito . 'og-image.png' : '';
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b57d0">
<title><?= h($titolo) ?></title>
<meta name="description" content="<?= h($descrizione) ?>">
<link rel="canonical" href="<?= h($sito) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= h($nome) ?>">
<meta property="og:title" content="<?= h($titolo) ?>">
<meta property="og:description" content="<?= h($descrizione) ?>">
<meta property="og:url" content="<?= h($sito) ?>">
<meta property="og:locale" content="it_IT">
<?php if ($immagine !== ''): ?>
<meta property="og:image" content="<?= h($immagine) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<?php else: ?>
<meta name="twitter:card" content="summary">
<?php endif; ?>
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
    <a href="/" aria-current="page">Progetto</a>
    <a href="v1.php">Novità 1.0.0</a>
    <a href="<?= h($reflector) ?>" rel="noopener">Reflector</a>
    <a href="<?= h($repo) ?>">GitHub</a>
  </nav>
</div></div>

<header class="hero">
  <div class="wrap">
    <p class="call"><?= h($nominativo) ?> · <?= h($nome_completo) ?></p>
    <h1><?= h($nome) ?></h1>
    <p class="lead">Messaggistica <strong>vocale</strong> tra radioamatori su <strong>LoRa a 433 MHz</strong>, con voce compressa Codec2 (1200 o 3200 bit al secondo) e <strong>cinque modi</strong>: Memoria, RPT, Diretta, Range e Messaggio. È ora disponibile la <strong>versione stabile 1.0.0</strong>. Si usano schede LILYGO economiche, si installa dal browser.</p>
    <div class="actions">
      <a class="btn primary" href="<?= h($installa) ?>">Pagina del progetto: installa il firmware</a>
      <a class="btn tonal" href="v1.php">Novità della 1.0.0</a>
      <a class="btn" href="<?= h($reflector) ?>" rel="noopener">Reflector in diretta</a>
      <a class="btn" href="<?= h($repo) ?>">Codice su GitHub</a>
    </div>
  </div>
</header>

<main class="wrap">

  <section aria-labelledby="cose">
    <h2 id="cose">Di cosa si tratta</h2>
    <p><?= h($nome) ?> fa funzionare una scheda LoRa come un piccolo <strong>ricetrasmettitore vocale</strong>: si preme il PTT, si parla, si rilascia, e chi è in ascolto sente la voce. Non è un collegamento in banda larga né una chat testuale: è la voce, compressa con Codec2 e spedita in pacchetti LoRa. Dal menu della scheda si sceglie il <strong>modo</strong> più adatto alla distanza e alla qualità voluta.</p>
    <p>Il segnale è un <strong>normale LoRa</strong> e i pacchetti non sono cifrati, quindi si può controllare indipendentemente con una chiavetta SDR. Il nominativo viaggia in chiaro nelle trasmissioni.</p>
  </section>

  <section aria-labelledby="come">
    <h2 id="come">Come funziona</h2>
    <ol class="steps">
      <li><strong>Voce</strong><span>Un microfono digitale I2S (INMP441) cattura la voce, con controllo automatico del livello.</span></li>
      <li><strong>Codec2 a 1200 o 3200 bit/s</strong><span>Ogni 40 ms di voce diventano 6 byte (1200 bit/s) o 16 byte (3200 bit/s, profilo Standard, voce più naturale).</span></li>
      <li><strong>Pacchetti con parità</strong><span>I frame viaggiano in pacchetti, con un pacchetto di parità XOR ogni 4 di dati: se ne manca uno, si ricostruisce. Nel primo pacchetto possono viaggiare il nominativo e, se lo attivi, la posizione.</span></li>
      <li><strong>LoRa a 433 MHz</strong><span>Coding rate 4/5, frequenza predefinita 433,475 MHz (un segnaposto, modificabile; ogni profilo ha la sua). SF e banda dipendono dal profilo (tabella sotto).</span></li>
      <li><strong>Ricezione e riproduzione</strong><span>Riassemblaggio dei pacchetti, decodifica Codec2 e altoparlante, con un bip a fine trasmissione. In Messaggio la riproduzione parte a messaggio completo, con la percentuale sul display.</span></li>
    </ol>
  </section>

  <section aria-labelledby="profili">
    <h2 id="profili">I modi</h2>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Profilo</th><th>Radio</th><th>Codec2</th><th>Uso</th></tr></thead>
        <tbody>
          <tr><td><strong>RPT</strong></td><td>SF7, 250 kHz</td><td>3200 bit/s</td><td>il vecchio &laquo;Standard&raquo; con lo shift dei ripetitori: voce in tempo reale più naturale; è il modo del ripetitore e del nodo Internet</td></tr>
          <tr><td><strong>Memoria</strong> (MR)</td><td>SF7, 250 kHz</td><td>3200 bit/s</td><td>come l&rsquo;RPT ma su <strong>una sola frequenza</strong> (niente shift), scelta fra <strong>cinque canali con nome</strong> modificabili: per cambiare nodo o canale in movimento, a caldo</td></tr>
          <tr><td><strong>Diretta</strong> (D)</td><td>SF7, 250 kHz</td><td>3200 bit/s</td><td>come lo Standard ma con <strong>una frequenza tutta sua</strong>, senza shift: simplex con un corrispondente vicino. È il modo della <strong>prima accensione</strong></td></tr>
          <tr><td><strong>Range</strong> (R)</td><td>SF8, 250 kHz</td><td>1200 bit/s</td><td>un po&rsquo; più di portata (circa 2,5 dB teorici; sul campo, a circa -115 dBm, in Standard si sentiva solo un debole borbottio e in Range ci si sentiva), per i collegamenti difficili</td></tr>
          <tr><td><strong>Messaggio</strong> (M)</td><td>SF12, 125 kHz</td><td>1200 bit/s</td><td>lungo raggio: si registra fino a 15 s e chi riceve ascolta a messaggio completo, con la percentuale sul display</td></tr>
        </tbody>
      </table>
    </div>
    <p>Il modo si sceglie dal <strong>menu della scheda</strong> (volume premuto a lungo, PTT per scorrere, volume breve per confermare) e una lettera in alto a destra sul display dice quale è in uso. <strong>Le schede che devono sentirsi vogliono lo stesso profilo e la stessa frequenza.</strong> La configurazione si può fare anche senza cavo: la voce "Wi-Fi" del menu crea una rete della scheda con la sua pagina di impostazioni.</p>
  </section>

  <section aria-labelledby="oltre">
    <h2 id="oltre">Oltre la voce a turni</h2>
    <div class="grid">
      <div class="card"><h3>Testi e MeshCom</h3><p>Messaggi di testo brevi, casella dei messaggi e un'escursione a tempo sulle reti di testo radioamatoriali a 433,175 MHz.</p></div>
      <div class="card"><h3>Ripetitore</h3><p>Con due schede T3: la RX configura da sola la TX, che si riconosce dai fili della seriale; pagina di gestione dal Wi-Fi di casa, <strong>comandi del sysop via radio</strong> e identificativo anche in <strong>Morse a tono in FM</strong>, per chi non ha le schede LoRa. Shift libero da 0 a 10 MHz.</p></div>
      <div class="card"><h3>Internet e reflector</h3><p>Nodi su Wi-Fi e un <strong>reflector</strong> a cui collegarsi <strong>senza aprire porte sul router</strong>, con pagina di amministrazione e pagina pubblica di sola lettura.</p></div>
      <div class="card"><h3>Cinque memorie</h3><p>Il <strong>Modo Memoria</strong> tiene cinque canali con un nome di 8 caratteri (lettere e cifre) e la frequenza: dal menu della scheda si passa da un canale all&rsquo;altro <strong>a caldo</strong>, senza riavviare, per agganciare il nodo di cui si è in copertura.</p></div>
      <div class="card"><h3>Potenza e BOOST</h3><p>La voce <strong>Potenza</strong> del menu cambia subito la potenza (da 2 a 17 dBm, fino a &minus;9 sulla SX1262). In cima i modi <strong>BOOST</strong>: 20 dBm su tutte le schede, 22 dBm sulla SX1262, <strong>solo per brevi periodi</strong>; al riavvio si torna a 17 dBm.</p></div>
      <div class="card"><h3>Prova di potenza</h3><p>Due schede cercano da sole la potenza minima con cui si sentono, e l'esito compare sul display di entrambe, con la distanza in km se la posizione è attiva.</p></div>
    </div>
  </section>

  <section aria-labelledby="live">
    <h2 id="live">Il reflector in diretta</h2>
    <p>Il reflector VoLoRa di prova è acceso e ha una <strong>pagina pubblica</strong>, in HTTPS e di sola lettura: si vede <strong>chi è collegato</strong>, <strong>chi sta trasmettendo adesso</strong> e le <strong>ultime trasmissioni</strong>, ciascuna con la qualità del collegamento (segnale radio debole o al limite, oppure problemi di rete). È fatta per il telefono, con caratteri grandi, e non mostra indirizzi né dati riservati.</p>
    <div class="actions">
      <a class="btn primary" href="<?= h($reflector) ?>" rel="noopener">Apri il reflector VoLoRa</a>
    </div>
    <p style="margin-top:20px">Per collegare un nodo al reflector serve registrarlo: il nominativo e la chiave del nodo li inserisce il sysop. Scrivimi dal <a href="https://www.qrz.com/db/<?= h($nominativo) ?>">profilo QRZ</a> e ti spiego come fare; le istruzioni sono nella <a href="<?= h($docs) ?>reflector.md">documentazione del reflector</a>.</p>
  </section>

  <section aria-labelledby="hw">
    <h2 id="hw">Schede e componenti</h2>
    <div class="grid">
      <div class="card"><h3>LILYGO LoRa32 T3 V1.6.1</h3><p>ESP32 con radio SX127x a 433 MHz e display OLED. La scheda su cui il progetto è stato provato di più; usata anche per il ripetitore.</p></div>
      <div class="card"><h3>LILYGO T-Beam V1.2 (SX1278)</h3><p>ESP32 con alimentazione AXP2101 e GPS. Supportata, con GPS, posizione e <strong>audio</strong> (microfono, amplificatore e altoparlante, anche attraverso il ripetitore) provati; con display OLED collegato su IO21/IO22.</p></div>
      <div class="card"><h3>LILYGO T-Beam V1.2 (SX1262)</h3><p>La stessa scheda con un altro modulo radio: firmware dedicato, <strong>provato in aria con una T3</strong>: riceve il messaggio vocale (14/11/2026) e le impostazioni restano dopo l&rsquo;aggiornamento del firmware. Standard, Range e la trasmissione verso una SX1278 sono ancora da provare. Controlla la sigla sul modulo: il firmware sbagliato non fa partire la radio.</p></div>
      <div class="card"><h3>Audio</h3><p>Microfono INMP441, amplificatore MAX98357A e un altoparlante da 8 ohm.</p></div>
    </div>
    <p>Gli schemi di collegamento sono qui sotto; toccando un&rsquo;immagine si apre a dimensione piena. Altri dettagli nella documentazione del progetto.</p>
  </section>

  <section aria-labelledby="schemi">
    <h2 id="schemi">Schemi dei collegamenti</h2>
<?php foreach ($schemi as $sc): $u = schema_url($sc[0]); ?>
    <figure class="schema">
      <h3><?= h($sc[1]) ?></h3>
      <a href="<?= h($u) ?>"><img src="<?= h($u) ?>" width="1700" height="1150" loading="lazy" alt="Schema elettrico dei collegamenti: <?= h($sc[1]) ?>"></a>
      <figcaption><?= $sc[2] ?></figcaption>
    </figure>
<?php endforeach; ?>
    <p>Anche in formato vettoriale (SVG) nella <a href="<?= h($repo) ?>/tree/main/docs/images">cartella delle immagini</a> del progetto.</p>
  </section>

  <section aria-labelledby="stato">
    <h2 id="stato">Stato del progetto</h2>
    <p><span class="pill ok">STABILE</span> Ultima versione rilasciata: <code><?= h($ultima_release) ?></code>, la <strong>prima versione stabile</strong>: protocollo (versione 2) e funzioni sono quelli che si intende mantenere. Rispetto alla rc.1 porta il <strong>Modo Memoria</strong> con cinque canali, il Modo RPT, il menu <strong>Potenza</strong> con i modi <strong>BOOST</strong> e la prima accensione in Diretta, oltre alle novità di novembre (reflector con HTTPS e APRS, qualità del collegamento, ascolto dal web). Voce, testi, ripetitore a due T3, nodo Internet e reflector sono provati sul campo; non sono ancora provati su scheda il Modo Memoria sulla T-Beam, la ricezione in Memoria da un nodo vero e il BOOST a 22 dBm sulla SX1262. <a href="v1.php">Cosa è nuovo, cosa è provato e cosa manca</a>.</p>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Funzione</th><th>Stato</th></tr></thead>
        <tbody>
          <tr><td>Modo Memoria (cinque canali con nome) e Modo RPT</td><td><span class="pill ok">provati su T3</span> menu, elenco dei canali, cambio a caldo e riavvio (riferito, 11/12/2026); <span class="pill">da provare</span> sulla T-Beam e con un nodo vero in ricezione</td></tr>
          <tr><td>Potenza dal menu e modi BOOST</td><td><span class="pill ok">provati su T3</span> elenco e voci con l&rsquo;avviso &laquo;SOLO BREVI PERIODI&raquo;; <span class="pill">da provare</span> il 22 dBm sulla SX1262 e il BOOST sulla T-Beam</td></tr>
          <tr><td>Voce in Standard (Codec2 3200) e in Range (1200)</td><td><span class="pill ok">provata</span> sulle schede; lo Standard suona meglio, codifica circa 10 ms e decodifica circa 13 ms per frame da 40 ms</td></tr>
          <tr><td>Profilo Messaggio (registra e invia, SF12)</td><td><span class="pill ok">provato</span> percentuale sul display e suono &laquo;MSG&raquo; in Morse all'arrivo</td></tr>
          <tr><td>Menu a bordo, lettera del profilo e configurazione dal Wi-Fi della scheda</td><td><span class="pill ok">provati</span></td></tr>
          <tr><td>Posizione, distanza dalla stazione e GPS (T-Beam)</td><td><span class="pill ok">provati</span> spenti di default</td></tr>
          <tr><td>Installazione e configurazione dal browser</td><td><span class="pill ok">provata</span> con Web Serial e menu delle versioni; l'aggiornamento <strong>conserva le impostazioni</strong> se nella finestra di installazione la casella &laquo;Erase device&raquo; resta vuota (provato su T3 e T-Beam)</td></tr>
          <tr><td>MeshCom (testi su reti a pacchetto)</td><td><span class="pill ok">provato in aria</span> invio al gruppo, risposte e rientro alla voce; due schede VoLoRa si sono ascoltate fra loro. La voce <strong>MeshCom ascolto</strong> (solo ascolto, senza inviare) è <span class="pill ok">provata</span> fra due schede (18-19/11/2026): conto alla rovescia, testo mostrato, rientro automatico alla voce; non c&rsquo;è un dispositivo MeshCom esterno</td></tr>
          <tr><td>Casella dei messaggi</td><td><span class="pill ok">provata</span> con i messaggi vocali (14/11/2026: arrivo, icona e ascolto); i <strong>testi</strong> arrivati con MeshCom ascolto sono mostrati sul display (18-19/11/2026, T3)</td></tr>
          <tr><td>Nodo Internet (due schede su Wi-Fi)</td><td><span class="pill ok">provato</span> sulle schede: radio, rete, riavvio, router spento, conversazione lunga. Il Wi-Fi di configurazione all'avvio, la pagina di gestione dalla rete di casa (utente e password) e l'ultima stazione transitata sul display e sulla seriale sono provati su una T-Beam (14/11/2026). I <strong>comandi del sysop via radio</strong> sul nodo sono <span class="pill ok">provati</span> (18/11/2026)</td></tr>
          <tr><td>Reflector (server, pagina di amministrazione e pagina pubblica)</td><td><span class="pill ok">provato</span> su un server di casa e da rete cellulare, con una scheda collegata; la <strong>voce attraverso il reflector</strong> è <span class="pill ok">provata nei due sensi</span> (18/11/2026, ascoltata con una chiavetta SDR: perfettamente intelligibile). La <strong>pagina pubblica in HTTPS</strong>, con la qualità del collegamento di ogni trasmissione (segnale radio o rete), è <span class="pill ok">provata</span> dal telefono su rete cellulare, con certificato di Let&rsquo;s Encrypt (21/11/2026)</td></tr>
          <tr><td>Stazioni e nodi sulla mappa APRS (tramite il reflector)</td><td><span class="pill ok">provato</span> (20-21/11/2026): le stazioni che trasmettono con la posizione accesa compaiono su aprs.fi con il simbolo del rombo con la V e, nel commento, frequenza e protocollo VoLoRa; il <strong>nodo</strong> si presenta al reflector, che lo pubblica con frequenza, modo, un testo del sysop e l&rsquo;indirizzo della pagina pubblica: si vede su aprs.fi con la stella verde con la V. La posizione resta spenta di base e la manda solo chi la accende</td></tr>
          <tr><td>Ripetitore con due T3</td><td><span class="pill ok">provato</span> a banco (16-18/11/2026): una stazione che lo usa con lo shift riceve il segnale ritrasmesso (RSSI -35 dBm, SNR circa 10 dB, nessun frame perso); la seriale fra RX e TX non ha errori (5.811 frame validi su 5.811); la <strong>RX configura la TX</strong> (cambio della frequenza di uscita provato) e la TX si <strong>forza da sola</strong> dal filo seriale; la <strong>pagina di gestione dalla rete di casa</strong> della RX funziona. Provate anche la voce che arriva dal reflector e la <strong>ripetizione dei messaggi</strong> (profilo Messaggio): vedi sopra e le note di rilascio</td></tr>
          <tr><td>Comandi del sysop via radio (ripetitore)</td><td><span class="pill ok">provati</span> STATO, RIAVVIA, POTENZA, SPEGNI, RIACCENDI e IDENTIFICA: la risposta firmata della TX torna alla stazione del sysop (16-18/11/2026). anche SPEGNI a tempo funziona (la TX mostra «TX SPENTA (sysop)»)</td></tr>
          <tr><td>Identificativo in Morse a tono in FM (nodo e ripetitore)</td><td><span class="pill ok">provato</span> ascoltato con un ricevitore FM e misurato con una chiavetta SDR sul nodo e sul ripetitore: nominativo decodificato, tono 700&nbsp;Hz, 15 parole al minuto</td></tr>
          <tr><td>Prova di potenza fra due schede</td><td><span class="pill ok">provata in aria</span> a 5 km in movimento (14/11/2026): potenza minima 2 dBm con tutti i frame. La <strong>distanza in km</strong> sul display è <span class="pill ok">provata</span> (18-19/11/2026): 959 km con una posizione di prova, uguale ai 959,2 km calcolati; nessun km se manca una posizione</td></tr>
          <tr><td>T-Beam con radio SX1262</td><td><span class="pill ok">riceve</span> un messaggio da una T3 (profilo Messaggio, 14/11/2026, RSSI -125 dBm, nessun frame perso, decodifica 13 ms per frame); le impostazioni restano dopo l&rsquo;aggiornamento del firmware; secondo l&rsquo;operatore le due schede si sono ascoltate anche in MeshCom (riferito, senza registri). La correzione della prova dei toni nel profilo Messaggio (riavvio per il watchdog) non è ancora riprovata; Standard, Range e la trasmissione verso una SX1278 sono <span class="pill">da provare</span></td></tr>
          <tr><td>Ricezione e ascolto in tempo reale con chiavetta SDR</td><td><span class="pill ok">provati</span> NESDR e GNU Radio</td></tr>
          <tr><td>Prove a distanza e in movimento</td><td>una prova a 5 km in movimento (14/11/2026); <span class="pill">da fare</span> a distanze maggiori</td></tr>
        </tbody>
      </table>
    </div>
    <p>La documentazione e il registro delle prove, con data e luogo di ogni prova, sono nel repository.</p>
  </section>

  <section aria-labelledby="usa">
    <h2 id="usa">Come provarlo</h2>
    <ol class="steps">
      <li><strong>Apri la pagina del progetto con Chrome, Edge od Opera</strong><span>Servono per la porta seriale del browser. Firefox e Safari non funzionano.</span></li>
      <li><strong>Collega la scheda con un cavo USB e installa il firmware</strong><span>Scegli la tua scheda (sulla T-Beam guarda la sigla del modulo radio, SX1278 o SX1262) e premi il pulsante: si carica dal browser, senza installare nulla.</span></li>
      <li><strong>Imposta il tuo nominativo</strong><span>Nella stessa pagina, poi "Salva e riavvia". Collega l'antenna prima di trasmettere.</span></li>
      <li><strong>Scegli il modo</strong><span>Dal menu della scheda (Diretta, Memoria, RPT, Range o Messaggio). Tutte le stazioni che si devono sentire usano lo stesso profilo e la stessa frequenza.</span></li>
    </ol>
    <div class="actions">
      <a class="btn primary" href="<?= h($installa) ?>">Apri la pagina del progetto</a>
      <a class="btn" href="<?= h($docs) ?>guida-rapida.md">Guida rapida</a>
    </div>
  </section>

  <section aria-labelledby="avvisi">
    <h2 id="avvisi">Da sapere prima di trasmettere</h2>
    <div class="notice">
      <p><strong>Nominativo.</strong> Il firmware parte con <code>N0CALL</code>, che <strong>non trasmette</strong>: si riceve soltanto. Per trasmettere imposta il tuo nominativo.</p>
      <p><strong>Antenna.</strong> Non alimentare né far trasmettere una scheda senza antenna a 433 MHz collegata.</p>
      <p><strong>Normativa.</strong> Trasmetti soltanto con il tuo nominativo, sulle frequenze e con le potenze consentite alla tua licenza. I contenuti non sono cifrati e il nominativo (e la posizione, se la attivi) viaggiano in chiaro.</p>
      <p><strong>Frequenza.</strong> Il valore predefinito è un segnaposto: scegli il canale con il piano di banda.</p>
    </div>
  </section>

  <section aria-labelledby="licenza">
    <h2 id="licenza">Licenza e contributi</h2>
    <p><?= h($nome) ?> è software libero, con licenza <strong>GPL-3.0</strong>. Segnalazioni, prove sul campo e miglioramenti sono benvenuti su GitHub.</p>
    <div class="actions">
      <a class="btn" href="<?= h($repo) ?>">Repository su GitHub</a>
      <a class="btn" href="<?= h($repo) ?>/releases">Versioni rilasciate</a>
      <a class="btn" href="<?= h($repo) ?>/issues">Segnala un problema</a>
    </div>
  </section>

  <section aria-labelledby="sostegno">
    <h2 id="sostegno">Sostieni il progetto</h2>
    <p><?= h($nome) ?> è software libero (GPL-3.0) e lo resterà: il sostegno è del tutto volontario e non dà diritto a nulla in cambio, né funzioni né assistenza. Se ti fa piacere aiutarlo a crescere (schede e componenti per le prove, tempo per lo sviluppo), puoi offrire un caffè con PayPal. Grazie, e buoni collegamenti. 73 de <?= h($firma) ?></p>
    <div class="actions">
      <a class="btn" href="<?= h($paypal) ?>" rel="noopener">Offri un caffè con PayPal</a>
    </div>
  </section>

</main>

<footer>
  <div class="wrap">
    <div class="links">
      <a href="<?= h($installa) ?>">Pagina del progetto</a>
      <a href="<?= h($repo) ?>">GitHub</a>
      <a href="<?= h($repo) ?>/tree/main/docs">Documentazione</a>
      <a href="https://www.qrz.com/db/<?= h($nominativo) ?>">QRZ.com</a>
    </div>
    <div><?= h($firma) ?> · Ultimo aggiornamento: <?= h($aggiornato) ?></div>
  </div>
</footer>

</body>
</html>
