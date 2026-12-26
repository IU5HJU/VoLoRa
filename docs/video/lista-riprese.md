# Video divulgativo: lista delle riprese

**Bozza 1 del 26/12/2026**, legata al [brogliaccio](brogliaccio.md) e ai [testi delle scritte](testi-grafica.md) (6:05, apertura in camera dell'autore e poi voce fuori campo, niente sottotitoli, chiusura solo con il sito). Ogni voce ha un codice (`R` = ripresa con la telecamera, `S` = registrazione dello schermo, `A` = animazione o grafica da realizzare, `E` = immagine già nel repository), il blocco del brogliaccio a cui serve e la durata che compare nel montaggio. **Si gira molto di più di quanto compare**: regola pratica, 3 take per ogni ripresa e 10 secondi di margine prima e dopo.

Legenda stato: ☐ da fare, ☑ fatto.

## 1. Prima di girare

| ☐ | Cosa preparare |
|---|---|
| ☐ | Schede con il **firmware 1.0.0** (T3, T-Beam, e le due T3 del ripetitore se si riprende); nominativo impostato; antenna a 433 MHz **sempre collegata** |
| ☐ | Una T3 con il **Modo Memoria** già configurato con cinque canali dai nomi leggibili (8 caratteri al massimo) e un canale con cui si sente l'altra scheda |
| ☐ | Batterie cariche per le schede e per la fotocamera; microSD **tolta** dalle schede (come dice la pagina di installazione) |
| ☐ | Una T3 su cui reinstallare il firmware dalla pagina durante la registrazione dello schermo (S5.1), con il cavo USB dati |
| ☐ | Per il blocco 7: la T3 con la prova di potenza già fatta a distanza e l'esito sul display, o una nuova uscita in auto con un passeggero che guida (vedi sicurezza) |
| ☐ | Chi trasmette dal reflector mentre si registra la pagina pubblica (S6.1), con un nodo collegato |
| ☐ | La pagina di aprs.fi del nodo già trovata e pronta da riprendere (S6.2) |
| ☐ | Registratore audio o microfono a clip per il blocco 1, e 30 secondi di **audio ambiente** della stanza (serve al montaggio per la voce fuori campo) |

## 2. Impostazioni di ripresa

- **Formato:** orizzontale 16:9, 1080p, **25 o 50 fotogrammi al secondo** (con la luce artificiale a 50 Hz si evita lo sfarfallio) e otturatore a 1/50 o 1/100.
- **Display OLED:** si filma da vicino, a mano ferma o su treppiede, con la luminosità della scheda al massimo e **senza riflessi**; se si vedono righe scure che scorrono, si cambia fotogrammi o otturatore. Un secondo take con lo schermo inquadrato di taglio aiuta contro i riflessi.
- **Audio:** per il blocco 1 microfono a clip o direzionale vicino, stanza silenziosa; per tutte le altre riprese l'audio originale si scarta (c'è la voce fuori campo), ma si registra comunque 10 secondi dei toni e del Morse della scheda solo dove serve (R4.4, R7.2).
- **Registrazioni dello schermo:** 1920x1080, 30 fotogrammi al secondo, **schermo intero** (la finestra di scelta della porta seriale è del browser e non compare nelle registrazioni di una sola scheda); cursore ben visibile e movimenti lenti.
- **Nomi dei file:** `codice_take.mp4`, per esempio `R1.1_t2.mp4`, così il montaggio sa cosa è.

## 3. Elenco delle riprese

### Blocco 1: gancio, in camera (0:00-0:30)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| R1.1 | **L'autore in camera** con la T3 in mano, l'altra scheda sul tavolo; dice il testo del blocco 1 | scrivania o in piedi; luce naturale; 4 take da 40 s, si sceglie il migliore; l'ultima frase finisce prima dello stacco | 30 s | ☐ |
| R1.2 | Primo piano del **dito sul tasto PTT** (T3), poi rilascio | macro, 3 take da 8 s | 3 s | ☐ |
| R1.3 | Il **display della T3** mentre trasmette e mentre riceve | da vicino, mano ferma | 3 s | ☐ |
| R1.4 | **Auto in movimento** con la scheda in vista dal parabrezza interno o ripresa dall'esterno | 3 passaggi da 20 s; sicurezza: chi riprende non è chi guida | 5 s | ☐ |
| R1.5 | **L'altra scheda che riproduce la voce** (altoparlante e display in ricezione) | dall'alto, con l'audio originale registrato per riferimento | 4 s | ☐ |
| A1.1 | Sovrimpressione «5,02 km» sulla R1.4 | titolo grafico | 3 s | ☐ |

### Blocco 2: cos'è VoLoRa (0:30-1:25)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| R2.1 | **T3 e T-Beam sul tavolo** con le antenne montate | carrellata lenta o inquadratura fissa | 6 s | ☐ |
| R2.2 | Pressione e **rilascio del PTT** con il display in primo piano (sigla del modo, nominativo) | 3 take da 10 s | 5 s | ☐ |
| A2.1 | Titolo «Codec2 + LoRa + 433 MHz» e logo/nome «VoLoRa» | grafica semplice, tinta unita | 4 s | ☐ |
| S2.1 | *(facoltativa)* **Chiavetta SDR** che mostra il segnale LoRa a 433 MHz (cascata) mentre la scheda trasmette | schermo del programma SDR ([sdr.md](../sdr.md)) | 5 s | ☐ |
| R2.3 | B-roll: antenna, USB, mani sulla scheda | 3 take da 10 s | 6 s | ☐ |

### Blocco 3: come funziona (1:25-2:20)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| A3.1 | **Animazione a cinque passi**: microfono → Codec2 → pacchetti → LoRa → altoparlante, con «40 ms di voce», «16 byte» (3200) e «6 byte» (1200), «1 pacchetto di parità ogni 4» | grafica vettoriale, colori coerenti con il sito, un passo ogni 8-10 s | 45 s | ☐ |
| E3.1 | Schema dei collegamenti della T3 ([collegamenti-t3.png](../images/collegamenti-t3.png)) in dissolvenza | già pronto | 5 s | ☐ |
| R3.1 | **Microfono e amplificatore** sul montaggio (primo piano) | macro | 4 s | ☐ |
| R3.2 | Display durante il turno: nominativo e segnale di fine turno | 2 take da 10 s | 4 s | ☐ |

### Blocco 4: i cinque modi (2:20-3:15)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| R4.1 | **Menu della scheda**: volume lungo, scorrere Diretta, Memoria, RPT, Range, Messaggio | da vicino, un'unica ripresa ferma di 30 s | 12 s | ☐ |
| R4.2 | **Modo Memoria**: elenco dei cinque canali e **cambio di canale a caldo** (frequenza in alto che cambia, nessun riavvio) | 3 take, in ognuno si cambia canale; si vede la prima riga del display | 10 s | ☐ |
| R4.3 | Le **sigle** sul display a riposo: MR con «Canale: NOME», RPT, D, R, M | cinque inquadrature da 5 s (una per modo) | 8 s | ☐ |
| R4.4 | **Menu Potenza**: elenco, 20 dBm con l'avviso «SOLO BREVI PERIODI» (con antenna collegata e **senza trasmettere**), poi di nuovo 17 | 2 take da 20 s | 8 s | ☐ |
| E4.1 | Mockup del menu ([menu-frequenza-mockup.png](../images/menu-frequenza-mockup.png)) per spiegare le voci | già pronto | 4 s | ☐ |
| R4.5 | *(facoltativa)* Casella dei messaggi: arrivo di un messaggio e ascolto con la percentuale sul display | richiede due schede in Messaggio | 6 s | ☐ |

### Blocco 5: installarlo dal browser (3:15-4:00)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| S5.1 | Pagina di installazione: scelta della **scheda**, versione **1.0.0** proposta, «Installa il firmware», avanzamento | registrazione a schermo intero; scheda collegata; ripetere fino a un take pulito | 15 s | ☐ |
| S5.2 | Passo 2: «Collega», **nominativo**, frequenza e **riquadro dei cinque canali** con nomi e frequenze | registrazione a schermo intero; **non mostrare** chiavi del nodo, password del Wi-Fi né altri campi segreti | 12 s | ☐ |
| R5.1 | La scheda che **riparte** dopo l'installazione (display con la versione e il nominativo) | primo piano 10 s | 4 s | ☐ |
| R5.2 | *(facoltativa)* **Configurazione senza cavo**: voce «Wi-Fi» del menu e pagina su 192.168.4.1 dal telefono | telefono e scheda in una sola inquadratura | 6 s | ☐ |
| E5.1 | Avviso «N0CALL non trasmette» in sovrimpressione | titolo grafico | 4 s | ☐ |

### Blocco 6: ripetitore, Internet e reflector (4:00-4:50)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| R6.1 | **Ripetitore a due T3**, RX e TX, con i quattro fili in vista | banco, 15 s fermo e un movimento lento | 8 s | ☐ |
| E6.1 | Schema del ripetitore ([collegamenti-ripetitore.png](../images/collegamenti-ripetitore.png)) | già pronto | 5 s | ☐ |
| A6.1 | **Mappa schematica**: stazione → nodo (Wi-Fi) → reflector su Internet → nodo → stazione; «senza aprire porte sul router» | grafica | 12 s | ☐ |
| S6.1 | **Pagina pubblica del reflector sul telefono**: chi è collegato, trasmissione in corso, ultime trasmissioni con la qualità del collegamento | registrazione dello schermo del telefono mentre qualcuno trasmette; la pagina pubblica non mostra chiavi né indirizzi | 12 s | ☐ |
| S6.2 | **aprs.fi** con il nodo VoLoRa (simbolo e commento) | registrazione dello schermo, zoom sul simbolo | 6 s | ☐ |

### Blocco 7: prove sul campo e limiti (4:50-5:40)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| E7.1 | **Grafico della prova a 5 km** ([prova-distanza-14-11-2026.png](../images/prova-distanza-14-11-2026.png)) | già pronto | 8 s | ☐ |
| R7.1 | **Auto in movimento** con la scheda a bordo, panorama della zona | 3 passaggi da 20 s (chi riprende non guida) | 8 s | ☐ |
| R7.2 | Il **display con l'esito della prova di potenza** (potenza minima e distanza in km) | primo piano 10 s | 5 s | ☐ |
| S7.1 | Pagina pubblica del reflector durante il **QSO su rete LTE** (se ci sono foto o registrazioni della prova) | materiale già in possesso dell'autore | 6 s | ☐ |
| S7.2 | Sezione **«Cosa non è ancora provato»** della pagina v1.php del sito, con scorrimento lento | registrazione a schermo intero | 8 s | ☐ |

### Blocco 8: chiusura (5:40-6:05)

| Cod. | Cosa | Come | Utile | ☐ |
|---|---|---|---|---|
| S8.1 | **Home di www.iu5hju.it** con scorrimento lento e il pulsante della pagina di installazione in evidenza | registrazione a schermo intero | 15 s | ☐ |
| E8.1 | Avviso in sovrimpressione: «Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite» | titolo grafico | 6 s | ☐ |
| R8.1 | *(facoltativa)* Saluto finale in camera, se si decide di tornare in camera | una sola frase, stessa luce e stesso microfono di R1.1 | 5 s | ☐ |

## 4. Ordine consigliato di lavoro

1. **Alla scrivania (un'unica sessione, luce costante):** R1.1, R1.2, R1.3, R2.x, R3.x, R4.x, R5.1 e le registrazioni dello schermo S5.1, S5.2, S8.1, S7.2.
2. **In esterno e in auto (con un passeggero):** R1.4, R1.5, R7.1, R7.2.
3. **Con il reflector acceso e qualcuno che trasmette:** S6.1, S6.2 e, se c'è materiale, S7.1.
4. **A casa, a freddo:** A1.1, A2.1, A3.1, A6.1, E5.1, E8.1.
5. **Per ultimo:** la voce fuori campo, con lo stesso microfono e nella stessa stanza di R1.1.

## 5. Sicurezza, regole e privacy

- **In auto non si riprende mentre si guida**: serve un passeggero. Le schede non si manovrano da chi guida.
- **Antenna sempre collegata** prima di alimentare o trasmettere. Per la ripresa della potenza (R4.4) basta il menu e l'avviso: **non serve trasmettere a 20 o 22 dBm**, e dopo la ripresa si rimette 17 dBm.
- **Si trasmette solo con il proprio nominativo**, sulle frequenze e con le potenze consentite; sul video non compaiono nominativi di altri senza il loro consenso.
- **Riservatezza nelle schermate:** niente chiavi del nodo o del sysop, password del Wi-Fi o di amministrazione, indirizzi della rete di casa. In caso di dubbio si sfoca in montaggio.
- **Volti e targhe di terzi** nelle riprese in esterno si evitano o si sfocano.
- **Cosa non si mostra come funzionante:** Modo Memoria sulla T-Beam e BOOST a 22 dBm sulla SX1262 non sono provati su scheda, quindi non si riprendono come prove riuscite ([brogliaccio, sezione 6](brogliaccio.md)).

## 6. Riepilogo

| Tipo | Voci | Di cui facoltative |
|---|---|---|
| Riprese con la telecamera (`R`) | 21 | 3 (R4.5, R5.2, R8.1) |
| Registrazioni dello schermo (`S`) | 8 | 2 (S2.1, S7.1) |
| Grafica e titoli da realizzare (`A1.1`, `A2.1`, `A3.1`, `A6.1`, `E5.1`, `E8.1`) | 6 | 0 |
| Immagini già pronte nel repository (`E3.1`, `E4.1`, `E6.1`, `E7.1`) | 4 | 0 |
