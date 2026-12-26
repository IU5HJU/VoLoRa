# Video divulgativo: testi delle sovrimpressioni e delle animazioni

**Bozza 1 del 26/12/2026**, per il [brogliaccio](brogliaccio.md) (6:05) e la [lista delle riprese](lista-riprese.md). Il video **non ha sottotitoli**: le scritte qui sotto sono solo sovrimpressioni brevi che rinforzano ciò che la voce dice, mai il parlato trascritto. Le cifre vengono da [protocollo.md](../protocollo.md), [firmware.md](../firmware.md) e [prove.md](../prove.md): se cambiano, si cambiano anche qui.

## 1. Stile grafico (uguale al sito e alla pagina di installazione)

| Elemento | Scelta |
|---|---|
| Carattere | **Roboto** (libero, licenza Apache 2.0): titoli Regular, etichette Medium |
| Colore principale | blu `#0B57D0` su fondo chiaro, `#A8C7FA` su fondo scuro o su ripresa |
| Fondi | superficie chiara `#F8F9FF`; scuro `#111318`; testo `#191C20` (chiaro) e `#E2E2E9` (scuro) |
| Evidenza di cautela | giallo tenue `#FFDEA6` con testo `#261900` (per gli avvisi) |
| Conferma | verde `#146C2E` su chiaro, `#6DD58C` su scuro |
| Forme | angoli arrotondati 12-16 px, etichette a pillola, niente ombre forti |
| Movimento | dissolvenza e scorrimento brevi (0,3 s), mai lampeggi; niente animazioni fra la voce e il display filmato |

**Regole delle scritte:** al massimo **6 parole** per sovrimpressione (le etichette delle animazioni possono arrivare a 10); restano a schermo **almeno 2,5 secondi** (+ 0,5 s ogni 5 parole oltre le 6); margine di sicurezza del **5%** dai bordi; su una ripresa si usa una **striscia sfumata scura** dietro il testo bianco; **mai due scritte insieme**; i numeri si scrivono con la virgola decimale (5,02 km) e le unità sempre attaccate o con spazio sottile (433 MHz, 3200 bit/s).

## 2. Titoli e sovrimpressioni, in ordine di comparsa

I tempi sono quelli del brogliaccio; si spostano insieme al montaggio. La colonna *Sopra* dice su quale ripresa compare.

| Cod. | Tempo | Sopra | Testo (esatto) | Durata |
|---|---|---|---|---|
| T0 | 0:03 | R1.1 | **Michele · IU5HJU** (striscia in basso a sinistra; sotto, in piccolo: *radioamatore*) | 3,5 s |
| T1 | 0:18 | R1.4 | **5,02 km** (grande, al centro; è l'animazione A1.1) | 3 s |
| T2 | 0:29 | titolo | **VoLoRa** · sotto: *voce radioamatoriale su LoRa a 433 MHz* | 3 s |
| T3 | 0:38 | R2.1 | **Scheda LILYGO T3 · T-Beam** (due etichette puntate ciascuna sulla sua scheda: *T3*, *T-Beam*) | 3 s |
| T4 | 0:47 | A2.1 | **Codec2 + LoRa + 433 MHz** | 3 s |
| T5 | 1:07 | S2.1 | *(solo se c'è la ripresa dell'SDR)* **Segnale LoRa normale: si controlla con una chiavetta SDR** | 4 s |
| T6 | 1:25 | A3.1 | titolo dell'animazione: **Dalla voce al pacchetto** (vedi sezione 3) | 2,5 s |
| T7 | 2:20 | R4.1 | **Cinque modi** (poi le etichette T8) | 2,5 s |
| T8 | 2:24 | R4.3 | cinque etichette, una per ripresa: **RPT** · **MR Memoria** · **D Diretta** · **R Range** · **M Messaggio** | 3 s ciascuna |
| T9 | 2:42 | R4.2 | **5 canali · nome di 8 caratteri** poi **cambio a caldo, senza riavvio** | 3 s ciascuna |
| T10 | 2:55 | R4.4 | **Boost: 20 dBm (22 dBm sulla SX1262)** poi **solo per brevi periodi** (striscia gialla) poi **al riavvio: 17 dBm** | 3 s ciascuna |
| T11 | 3:20 | S5.1 | **1. Scegli la scheda · 2. Installa** (due pillole in successione) | 3 s ciascuna |
| T12 | 3:33 | S5.2 | **3. Imposta nominativo e frequenza** | 3 s |
| T13 | 3:46 | E5.1 | **N0CALL non trasmette** (striscia gialla); sotto, più piccolo: *finché non imposti il tuo nominativo* | 4 s |
| T14 | 4:00 | R6.1 | **Ripetitore: due T3, quattro fili** | 3 s |
| T15 | 4:10 | A6.1 | titolo dell'animazione: **Dal tuo nodo al reflector** (vedi sezione 3) | 2,5 s |
| T16 | 4:32 | S6.1 | **Chi è collegato · chi trasmette · qualità del collegamento** (tre etichette puntate sulle tre zone della pagina) | 8 s |
| T17 | 4:42 | S6.2 | **Anche su APRS** | 2,5 s |
| T18 | 4:50 | E7.1 | **Prova del 14/11/2026 · 5,02 km, in movimento** | 4 s |
| T19 | 5:00 | R7.2 | **Potenza minima: 2 dBm** | 3 s |
| T20 | 5:10 | S7.1 | *(se c'è il materiale)* **QSO su rete LTE: oltre un'ora** | 3 s |
| T21 | 5:22 | S7.2 | **Cosa non è ancora provato** (titolo); poi, una voce per volta in colonna: **Memoria sulla T-Beam · Boost a 22 dBm (SX1262) · distanze lunghe** | 8 s totali |
| T22 | 5:40 e 5:52 | S8.1 | **www.iu5hju.it** (grande, al centro): compare due volte, 5:40-5:46 e 5:52-6:00, perché in mezzo c'è l'avviso T23 | 6 s + 8 s |
| T23 | 5:46 | E8.1 | avviso giallo, in basso: **Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite** | 6 s |
| T24 | 6:00 | nero | **73 de IU5HJU** (dissolvenza in nero) | 4 s |

## 3. Animazioni

### A1.1 Sovrimpressione «5,02 km» (3 s)
Il numero **5,02** conta da 0 a 5,02 in 1,5 s con la barra di una linea che si allunga sotto; compare «km» a conteggio finito. Resta 1,5 s, poi dissolve. Nessun'altra scritta.

### A2.1 Titolo «Codec2 + LoRa + 433 MHz» (3 s)
Tre pillole in fila: **Codec2** (blu) · **LoRa** (verde) · **433 MHz** (giallo tenue), che entrano da sinistra con 0,2 s di ritardo l'una dall'altra, poi si uniscono con i segni «+». Sotto, in piccolo e senza animazione: *voce compressa · lungo raggio · banda dei 70 cm*.

### A3.1 «Dalla voce al pacchetto» (45 s, agganciata alla voce del blocco 3)

Scena a fondo chiaro, cinque stazioni in fila che si collegano a mano a mano; ogni stazione ha **icona, titolo (1-2 parole) e una riga di cifra**. La **freccia** che porta alla stazione successiva si accende quando la voce passa a quel passo.

| Passo | Aggancio alla voce | Titolo | Cifra / etichetta | Movimento | Durata |
|---|---|---|---|---|---|
| 1 | «Il microfono cattura la voce…» | **Microfono** | *320 campioni ogni 40 ms* | onda sonora che esce dal microfono, a pezzi da 40 ms | 8 s |
| 2 | «…ogni quaranta millisecondi Codec2 la riduce a pochi byte…» | **Codec2** | due righe affiancate: *1200 bit/s → 6 byte* e *3200 bit/s → 16 byte* (la seconda con l'etichetta «Standard») | ogni pezzo d'onda si restringe in un blocchetto | 9 s |
| 3 | «I frame viaggiano in pacchetti…» | **Pacchetti** | *12 frame = 480 ms* | dodici blocchetti si raccolgono in una scatola numerata | 7 s |
| 4 | «…ogni quattro pacchetti di dati, ne parte uno di parità: se ne perdi uno, si ricostruisce» | **Parità** | sequenza **D D D D P** | quattro scatole blu e una verde (P); una scatola blu si dissolve e viene ricostruita dall'unione delle altre (2 s) | 10 s |
| 5 | «Dall'altra parte la scheda rimette insieme i pacchetti, decodifica e suona» | **LoRa e altoparlante** | *SF7 · 250 kHz* sopra la freccia; poi i pacchetti rientrano in ordine e tornano onda | scatole che attraversano la freccia radio e tornano onda in un altoparlante | 11 s |

Fuori dai cinque passi, nell'ultimo secondo, compare in basso **Nominativo all'inizio, alla fine e ogni 5 s** (pillola con l'icona del nominativo). Il fondo e i colori sono quelli della sezione 1.

### A6.1 «Dal tuo nodo al reflector» (12 s)

Mappa schematica in piano, da sinistra a destra, sei punti collegati da linee; ogni punto con una sola parola.

| Tempo | Punto che si accende | Etichetta | Linea / aggiunta |
|---|---|---|---|
| 0-2 s | stazione | **Stazione** | onde radio che escono dall'antenna |
| 2-4 s | nodo | **Nodo** | linea tratteggiata blu «radio 433 MHz» |
| 4-6 s | nodo → Internet | **Wi-Fi** | linea piena «Wi-Fi»; sotto, in piccolo: *il nodo scrive per primo* |
| 6-8 s | reflector | **Reflector** | icona di un server; accanto in piccolo: *non servono porte aperte sul router* |
| 8-10 s | secondo nodo | **Nodo** | stessa linea al contrario |
| 10-12 s | seconda stazione | **Stazione** | onde radio che arrivano |

Sull'intera mappa, nel riquadro in alto a destra, una pillola: **In rete viaggia solo lo Standard** (SF7, 250 kHz, Codec2 3200). Gli altri modi non si disegnano mai su questa mappa.

### E5.1 Avviso «N0CALL non trasmette» (4 s)
Striscia gialla (`#FFDEA6`) lunga 80% della larghezza, scritta nera in due righe: **N0CALL non trasmette** (Medium, grande) e *finché non imposti il tuo nominativo* (Regular, più piccolo). Entra dal basso in 0,3 s, resta, esce verso il basso.

### E8.1 Avviso finale (6 s)
Striscia gialla come E5.1, una sola riga **Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite**, scritta alta 30 px, con margine di 5% dal fondo. Nessuna musica più alta del livello di base mentre compare.

## 4. Titoli di testa e di coda

| Titolo | Quando | Testo |
|---|---|---|
| Titolo | dopo l'apertura (T2) | **VoLoRa**, sotto: *voce radioamatoriale su LoRa a 433 MHz* |
| Fine | ultimi 4 secondi (T24) | **73 de IU5HJU**, sotto, più piccolo: *www.iu5hju.it* |

Le scritte non si sovrappongono mai (T22 e T23 si alternano). Nessun titolo di coda lungo, nessun elenco di ringraziamenti, nessun rimando a canali o donazioni (decisione del 26/12/2026: nel video si cita solo il sito).

## 5. Controlli prima della consegna

- Ogni cifra è sulla tabella delle fonti qui sotto; se non lo è, la cifra non va nel video.
- Nessuna scritta presenta come provate Memoria sulla T-Beam, il Boost a 22 dBm sulla SX1262 o distanze oltre i 5,02 km.
- Nessuna scritta dice che Range, Messaggio, Diretta o Memoria viaggiano in rete ([standard-rete.md](../standard-rete.md)).
- Niente sottotitoli, nemmeno parziali; niente nominativi di terzi; nessuna chiave, password o indirizzo nelle schermate.
- Il numero di telefono, l'indirizzo di casa e i dati personali non compaiono mai.

| Cifra o frase | Fonte |
|---|---|
| 320 campioni ogni 40 ms (8 kHz), 6 byte a 1200 bit/s | [protocollo.md](../protocollo.md), tabella del modo 1 |
| 16 byte a 3200 bit/s | [protocollo.md](../protocollo.md), modo 4 |
| 12 frame = 480 ms | [protocollo.md](../protocollo.md) |
| Un pacchetto di parità ogni 4 pacchetti di dati | [protocollo.md](../protocollo.md), sezione sulla parità |
| Nominativo all'inizio, alla fine e ogni ~5 s | [protocollo.md](../protocollo.md) |
| SF7, 250 kHz (Standard) | [standard-rete.md](../standard-rete.md) |
| 5,02 km, 14/11/2026, potenza minima 2 dBm | [prove.md](../prove.md) |
| Cinque canali, nome di 8 caratteri, cambio a caldo | [firmware.md](../firmware.md), Modo Memoria |
| Boost 20 dBm (22 dBm SX1262), «SOLO BREVI PERIODI», 17 dBm al riavvio | [firmware.md](../firmware.md), menu Potenza |
| QSO su LTE oltre un'ora | [prove.md](../prove.md), 24/11/2026 (riferito dall'operatore) |
