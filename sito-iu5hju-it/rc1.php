<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b57d0">
<title>VoLoRa — la release candidate rc.1 è uscita</title>
<meta name="description" content="VoLoRa: la prima release candidate (rc.1) è uscita il 19/11/2026: cosa è nuovo dalla beta.2, cosa è provato su schede, cosa manca e come aiutare a provarla.">
<link rel="canonical" href="https://www.iu5hju.it/rc1.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="VoLoRa">
<meta property="og:title" content="VoLoRa — la release candidate rc.1 è uscita">
<meta property="og:description" content="VoLoRa: la prima release candidate (rc.1) è uscita il 19/11/2026: cosa è nuovo dalla beta.2, cosa è provato su schede, cosa manca e come aiutare a provarla.">
<meta property="og:url" content="https://www.iu5hju.it/rc1.php">
<meta property="og:locale" content="it_IT">
<meta property="og:image" content="https://www.iu5hju.it/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="VoLoRa: voce radioamatoriale su LoRa a 433 MHz">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://www.iu5hju.it/og-image.png">
<meta name="twitter:title" content="VoLoRa — la release candidate rc.1 è uscita">
<meta name="twitter:description" content="VoLoRa: la prima release candidate (rc.1) è uscita il 19/11/2026: cosa è nuovo dalla beta.2, cosa è provato su schede, cosa manca e come aiutare a provarla.">
<link rel="stylesheet" href="stile.css">
</head>
<body>

<div class="topbar"><div class="wrap">
  <a class="brand" href="index.html">VoLoRa</a>
  <nav aria-label="Principale">
    <a href="index.html">Progetto</a>
    <a href="v1.php">Novità 1.0.0</a>
    <a href="https://volora.iu5hju.it/" rel="noopener">Reflector</a>
    <a href="https://github.com/IU5HJU/VoLoRa">GitHub</a>
  </nav>
</div></div>

<header class="hero">
  <div class="wrap">
    <p class="call">IU5HJU · Michele Maccaoni</p>
    <h1>VoLoRa rc.1</h1>
    <p><span class="pill">STORICO</span> Questa pagina racconta la release candidate del 19/11/2026. La versione stabile attuale è la <a href="v1.php">1.0.0</a>.</p>
    <p class="lead">La <strong>rc.1</strong> è uscita il <strong>19/11/2026</strong> ed è la versione che si pensa sia quella buona: se non emergono difetti diventa la stabile, senza modifiche. Qui si vede cosa è cambiato dalla beta.2, cosa è provato, cosa manca e come aiutare a provarla.</p>
    <div class="actions">
      <a class="btn primary" href="https://iu5hju.github.io/VoLoRa/">Installa il firmware</a>
      <a class="btn tonal" href="v1.php">Passa alla 1.0.0</a>
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/releases/tag/v0.1.0-rc.1">Note di rilascio e file</a>
      <a class="btn" href="https://www.iu5hju.it/">Torna alla pagina del progetto</a>
    </div>
  </div>
</header>

<main class="wrap">

  <section aria-labelledby="stato">
    <h2 id="stato">A che punto siamo (19/11/2026)</h2>
    <p><span class="pill ok">PUBBLICATA</span> La <strong>rc.1</strong> è uscita il <strong>19/11/2026</strong> come <em>pre-release</em> su GitHub, con i firmware di <strong>T3 V1.6.1</strong>, <strong>T-Beam V1.2 (SX1278)</strong> e <strong>T-Beam V1.2 (SX1262)</strong>: <a href="https://github.com/IU5HJU/VoLoRa/releases/tag/v0.1.0-rc.1">note di rilascio e file</a>. La pagina di installazione la propone come <strong>versione consigliata</strong> (etichetta <em>RC</em>).</p>
    <div class="grid">
      <div class="card"><h3>Il programma è pronto</h3><p>Le funzioni previste per la rc.1 sono state scritte e i test sul PC passano a ogni modifica; le schede si provano a banco e sul campo.</p></div>
      <div class="card"><h3>4 prove su schede ancora aperte</h3><p>Riguardano la <strong>T-Beam SX1262</strong> (provata solo in ricezione) e le prove con <strong>un altro radioamatore</strong>. <strong>Nessuna blocca la rc.1</strong>: le note di rilascio dicono chiaramente che non sono provate.</p></div>
      <div class="card"><h3>Provata su due schede</h3><p>Voce, messaggi, ripetitore, nodo Internet e reflector sono stati provati su T3 e T-Beam nei giorni 14-19/11/2026, con registri e foto nel <a href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/prove.md">registro delle prove</a>.</p></div>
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
    <p>Le prove ancora aperte, per gruppo (elenco completo con cosa fare e cosa riportare nella <a href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/prove-da-fare-rc1.md">scaletta delle prove</a>):</p>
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
      <a class="btn primary" href="https://github.com/IU5HJU/VoLoRa/issues">Segnala un problema o un esito</a>
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/prove-da-fare-rc1.md">Scaletta delle prove</a>
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/prove.md">Registro delle prove</a>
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
    <p>Se nella rc.1 non emergono difetti, diventa la versione <strong>stabile</strong>, senza altre modifiche. Se ne emergono, si correggono e si pubblica una rc.2. Le misure sul campo a distanze maggiori e gli altri miglioramenti sono previsti dopo; l&rsquo;elenco è nella <a href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/roadmap.md">roadmap</a>.</p>
    <div class="actions">
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/releases">Versioni rilasciate</a>
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/releases/tag/v0.1.0-rc.1">Note di rilascio della rc.1</a>
      <a class="btn" href="https://github.com/IU5HJU/VoLoRa/blob/main/docs/roadmap.md">Roadmap</a>
    </div>
  </section>

</main>

<footer>
  <div class="wrap">
    <div class="links">
      <a href="https://www.iu5hju.it/">Pagina del progetto</a>
      <a href="https://iu5hju.github.io/VoLoRa/">Installa il firmware</a>
      <a href="https://github.com/IU5HJU/VoLoRa">GitHub</a>
      <a href="https://github.com/IU5HJU/VoLoRa/tree/main/docs">Documentazione</a>
      <a href="https://www.qrz.com/db/IU5HJU">QRZ.com</a>
    </div>
    <div>IU5HJU Michele Maccaoni · Stato al 19/11/2026 · Ultimo aggiornamento: 19/11/2026</div>
  </div>
</footer>

</body>
</html>
