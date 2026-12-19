<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b57d0">
<title>VoLoRa 1.0.0: la prima versione stabile</title>
<meta name="description" content="VoLoRa 1.0.0, prima versione stabile: Modo Memoria con cinque canali, Modo RPT, menu Potenza con i modi BOOST, reflector con HTTPS e APRS. Cosa è nuovo, cosa è provato e cosa manca.">
<link rel="canonical" href="https://www.iu5hju.it/v1.php">
<link rel="stylesheet" href="stile.css">
</head>
<body>

<div class="topbar"><div class="wrap">
  <a class="brand" href="index.html">VoLoRa</a>
  <nav aria-label="Principale">
    <a href="index.html">Progetto</a>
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
      <a class="btn primary" href="https://iu5hju.github.io/VoLoRa/">Installa il firmware</a>
      <a class="btn tonal" href="https://github.com/IU5HJU/VoLoRa/releases/tag/v1.0.0">Note di rilascio e file</a>
      <a class="btn" href="index.html">Torna al progetto</a>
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
      <a href="index.html">Pagina del progetto</a>
      <a href="https://iu5hju.github.io/VoLoRa/">Installa il firmware</a>
      <a href="https://github.com/IU5HJU/VoLoRa/releases/tag/v1.0.0">Release 1.0.0</a>
      <a href="https://github.com/IU5HJU/VoLoRa/tree/main/docs">Documentazione</a>
      <a href="https://www.qrz.com/db/IU5HJU">QRZ.com</a>
    </div>
    <div>IU5HJU Michele Maccaoni · Ultimo aggiornamento: 19/12/2026</div>
  </div>
</footer>

</body>
</html>
