# Display OLED

![Schermate dell'OLED](images/display.png)

Il display è l'SSD1306 128×64 della T3 V1.6.1. L'immagine **non è una foto**: è un mockup generato da
`tools/render_display.py` con lo stesso font 5×7 di Adafruit_GFX, le stesse coordinate e lo stesso ritorno a capo
automatico del codice in `src/ui.cpp`. Sul display reale i colori dipendono dal pannello (di solito bianco o azzurro).

## Novità del 18/11/2026

- **Versione all'avvio:** appena accesa la scheda mostra "AVVIO" con la riga `fw <versione>` (nominativo in alto) per 1,8 s; è quella di `git describe --tags --always`: sul commit di un tag solo il tag (per esempio `v0.1.0-rc.1`), dopo il tag `<tag>-<N>-g<commit>`, senza tag raggiungibili solo il codice del commit (come nelle prove del 18/11/2026: `833fcd5`). **Provata sulla RX e sulla TX del ripetitore e su una T-Beam** (foto del 18/11/2026).
- **Messaggio in casella** (profilo Messaggio): sotto l'icona, **"MESSAGGIO via RPT"** se è passato da un ripetitore o da un nodo (flag `RELAYED`) e **"MESSAGGIO DIRETTO"** se è arrivato dal mittente; lo stesso all'ascolto ("Riproduco (via RPT)" / "Riproduco (diretto)") e nel titolo del testo ("da N0CALL via RPT"). Provato su una T3 (foto, 18/11/2026).
- **Gestione Wi-Fi** (RX del ripetitore e nodo, **25 s dopo l'avvio**): "GESTIONE WI-FI", "Da rete di casa:", l'**indirizzo IP**, `utente volora` e `pass <password>`; poi l'IP alterna con la riga della rete. Provata sulla RX del ripetitore (foto, 18/11/2026); **non ancora sul nodo**.
- **TX del ripetitore:** "RIPETITORE TX forz." se la scheda è stata forzata dalla RX; ultima riga `RX ok ascolto M<in archivio>/<ritrasmessi>` e, se il sysop l'ha spenta, **"TX SPENTA (sysop)"** (provata, foto).
- **Uscita dal modo prova** con tre clic: lo schermo torna su ASCOLTO (corretto il 18/11/2026; da riprovare).
- Sulla seriale la riga `RX identificativo: <nominativo> RSSI <dBm> SNR <dB>` ha ora il segnale del pacchetto (prima quello del precedente).

## Novità del 10/11/2026

- **Lettera del profilo:** in alto a destra, su ogni schermata, una lettera grande (bianca su nero, 10×9 punti) indica il profilo in uso: **S** Standard, **R** Range, **M** Messaggio. La riga del nominativo è stata accorciata (`IU5HJU 433.475MHz`) per farle posto.
- **Menu (11/11/2026):** i tre profili si chiamano **Modo Standard**, **Modo Range** e **Modo Messaggio** (dal 12/11/2026; prima Standard, Messaggio e Qualità: la "à" di "Qualità" era il carattere CP437 del font dell'OLED, provato sulla scheda l'11/11/2026).
- **Menu (14/11/2026, schermata 26 del mockup):** otto voci: Standard, Range, Messaggio, **Diretta** (lettera **D**: come lo Standard ma con frequenza propria e senza shift), Invia testo, MeshCom, **MeshCom ascolto** (solo ascolto per il tempo di `MCWINDOW`, senza inviare), **Potenza** e Wi-Fi. **Potenza** (04/12/2026) apre un sottomenu costruito come quello del V3: **in cima 22 dBm BOOST (solo SX1262) e 20 dBm (sulla SX1278 il 20 è la voce BOOST)**, poi **17 (massima), 14, 10, 7, 5, 2** e, sulla SX1262, **0, −3, −6, −9 (minima)**, in fondo **Indietro** (torna al menu sulla voce Potenza); si apre sulla voce in uso (i passi dei comandi Sysop al ripetitore più il minimo, 2 dBm, per fare traffico sul nodo di casa senza disturbare; la voce in uso porta `*`): vale per tutti i modi, si salva come `CFG SET POWER` e si applica **subito, senza riavvio**. Le voci 20 e 22 dBm riportano «solo brevi» e, alla conferma, il display scrive **SOLO BREVI PERIODI**: è solo un avviso, non c'è nessun limite di tempo (il raffreddamento è a cura dell'operatore). **Al riavvio la potenza torna a 17 dBm** se era più alta. Nel modo Sysop il menu ha una voce in più (Comandi Sysop).
- **MeshCom (11/11/2026):** durante l'escursione sulle reti di testo la lettera in alto a destra è **T**, compare la frequenza della rete e lo schermo a riposo dice "MESHCOM" con il conto alla rovescia dell'ascolto; il menu ha sei voci (scorre: se ne vedono cinque, la scelta resta visibile) e la voce MeshCom apre due scelte (testo, poi destinatario). [meshcom-testo.md](meshcom-testo.md).
- **Menu a bordo:** quattro voci (Standard, Range, Messaggio, Wi-Fi; dall'11/11 cinque, con "Invia testo"), una per riga; la scelta in negativo e il profilo in uso con `*`.
- **Schermata Wi-Fi** (voce "Wi-Fi" del menu): in alto il nome della rete `VoLoRa-XXXX`, poi `Password:` e la **password in carattere doppio e in grassetto** (8 cifre), in basso `http://192.168.4.1` e `VOL lungo = esci`. Con questa schermata la scheda non trasmette e non riceve.
- **Ultimo ricevuto (12/11/2026):** una voce passata da un ripetitore dice "Ultimo N0CALL via RPT"; l'identificativo periodico del ripetitore "Ultimo N0CALL ID" con RSSI e SNR e **senza bip** (non è un messaggio e non va in casella).
- **Modo Sysop (12/11/2026):** con `CFG SET SYSOPMODE ON` nel menu compare anche la voce "Comandi Sysop" (dopo "Invia testo", che **resta**: dal 25/11/2026 i testi predefiniti non si perdono nel modo Sysop; prima "Invia testo" veniva sostituita) e apre l'elenco dei comandi al ripetitore ("COMANDI SYSOP 3/10", PTT = altro, volume breve = invia). Durante l'invio la schermata dice "COMANDO" / "Trasmetto il comando"; la risposta del ripetitore compare per 4 s come avviso ("RIP: SPENTO", "RIP: ATTIVO 10dBm", "RIP: OK", "RIPETI IL COMANDO"). Vedi [studio-ripetitore.md](studio-ripetitore.md).
- **Messaggi (11/11/2026):** a ricezione conclusa compare una **grande icona** (altoparlante = voce, busta = testo), "MESSAGGIO RICEVUTO" e "Premi PTT: ascolta" (o "leggi"); il PTT breve apre il messaggio. Il testo si legge a pagine di 6 righe (volume breve = pagina successiva). Il menu ha ora **cinque voci** (Standard, Range, Messaggio, **Invia testo**, Wi-Fi), senza titolo; "Invia testo" apre la scelta dei testi ("INVIA TESTO 2/5", "PTT=altro VOL=invia"). Dettagli in [modo-messaggio.md](modo-messaggio.md).
- **Messaggio:** durante l'invio e la ricezione compare la percentuale (1-100%) con una barra di avanzamento.
- L'immagine `images/display.png` è rigenerata dallo script (14/11/2026, **49 schermate**, con `N0CALL` al posto dei nominativi di esempio e la frequenza predefinita 433.475 MHz): nominativo e lettera del profilo in alto, menu a otto voci, MeshCom, **prova di potenza** (in corso, esito con `MIN … dBm` e distanza, `NON PULITA`, `NESSUNA`, esito visto dall'altra scheda), casella dei messaggi (voce, SMS, riproduzione, testo, scelta del testo e del destinatario), profilo Messaggio (registrazione, invio con barra, ricezione), nodo Internet e Wi-Fi del nodo. Le schermate sono ridisegnate dal codice di `src/ui.cpp` e **non confrontate con foto di una scheda**, tranne l'esito della prova di potenza fotografato il 14/11/2026 (`POTENZA: finita`, `MIN 2 dBm`, `sente fino a 2 dBm`, `(frame 100% a MIN)`), che coincide con la schermata 34 senza distanza.

## Struttura di una schermata

```
IU5HJU  433.475 MHz          riga 1: nominativo e frequenza (testo piccolo)
------------------------     linea di separazione
ASCOLTO                      riga 2: stato (testo grande)
Premi PTT per parlare        riga 3: informazioni o avvisi (testo piccolo)
Vol 7/10   (Batt=4.12V)       ultima riga: volume a sinistra, batteria a destra
```

## Schermate

| # | Quando compare | Cosa mostra |
|---|---|---|
| 1 | Avvio | "AVVIO" e **la versione del firmware** (`fw v0.1.0-beta.2`, o il codice del commit per le versioni di sviluppo) per circa 2 secondi, su tutte le schede e in tutti i ruoli (stazione, ripetitore RX e TX, nodo) |
| 2 | A riposo, dopo l'avvio | "ASCOLTO", frequenza, "Premi PTT per parlare" |
| 3 | Un'altra stazione trasmette | "RX" e nominativo, **RSSI** (dBm) e **SNR** (dB) dell'ultimo pacchetto |
| 4 | Dopo una ricezione | "Ultimo" e nominativo, frame **persi** e pacchetti **recuperati** dalla parità |
| 5 | PTT premuto | "TX" e nominativo, secondi trascorsi sul massimo ("Trasmissione 12/30 s") |
| 6 | TOT scaduto | Avviso "LIMITE 30 s" |
| 7 | PTT premuto durante una ricezione | Avviso "STAI RICEVENDO" |
| 8 | PTT con canale occupato | Avviso "CANALE OCCUPATO" |
| 9 | Dopo una ricezione con perdite | Come la 4, con "persi" diversi da zero |
| 10 | Avvio con N0CALL | "SOLO RX" e "Imposta il nominativo" |
| 11 | PTT con N0CALL | Avviso "IMPOSTA NOMINATIVO" |
| 12 | Errore all'avvio | "ERRORE" e il nome del blocco: `radio`, `audio I2S`, `Codec2`, `nominativo non valido` |
| 13 | Batteria sotto 3,40 V | il testo `(Batt=x.xxV)` va in negativo (sfondo pieno) |
| 14 | Batteria assente (T-Beam senza cella) | `(Batt=--)` (sulla T3 la tensione si mostra sempre) |
| 15 | A riposo con la prova di collegamento attiva | "PROVA ON", "PTT = invia la prova" (con la prova di potenza: la lancia) |
| 16 | PTT premuto con la prova attiva (prova di potenza in corso, su chi trasmette) | "PROVA DI POTENZA", la potenza in corso ("14 dBm"), "passo N: risposta" o "nessuna risp.", "PTT = ferma" |
| 17 | Fine di un passo della prova di potenza ricevuto (solo con la prova accesa) | "PROVA 100%", "Ricevuta da" e nominativo, frame ok/persi/danneggiati, pacchetti recuperati, RSSI e SNR medi. Resta 15 s |
| 18 | Come la 17 ma con perdite | percentuale più bassa; le righe stanno nei 21 caratteri anche nel caso peggiore (RSSI -120 dBm, SNR -15 dB) |
| 19 | Risposta alla prova trasmessa da qui | come la 17 con "Risposta" e il nominativo dell'altra stazione |
| 21 | Tre clic veloci sul PTT: prova attivata | avviso "PROVA ATTIVA" (1,5 s), due bip acuti |
| 22 | Altri tre clic: prova spenta | avviso "PROVA SPENTA", un bip grave |
| 23 | Nominativo di 8 caratteri (per esempio `IU5HJU/P`) | "TX IU5HJU/P" o "RX IU5HJU/P": la riga grande passa al testo piccolo, perché a testo grande entrano solo 10 caratteri |
| 24 | "Suona i toni" della pagina | "PROVA TONI" e "fase 1: senza radio" per circa 4 secondi |
| 26 | "Registra e poi trasmetti" (registrazione) | "REGISTRA" e "Registro 3/30 s" |
| 27 | Dopo il rilascio del PTT | "ATTESA" e "Parte tra 1 secondo" |
| 28 | La scheda trasmette il messaggio | "INVIO" e "Trasmetto messaggio" |
| 25 | Fase 2 della prova audio (toni con la radio in trasmissione) | "PROVA TONI" e "fase 2: con radio TX" |
| 20 | Prova interrotta o incompleta | come la 17, ma la riga sotto la percentuale dice "Parz.7/300" e il nominativo: la percentuale è sui frame arrivati, non su 300 |

Gli avvisi 6, 7, 8 e 11 restano a schermo circa 1,5-2 secondi; l'esito della prova (17-19) 15 secondi, senza volume e batteria. Due bip acuti a prova perfetta, un bip grave se ci sono state perdite. Ogni trasmissione e ricezione termina anche con un bip.

## Schermata del nodo Internet (14/11/2026)

In modo nodo la scheda non ha menu né lettera del profilo: cinque righe fisse, ognuna al massimo 21 caratteri (le più lunghe sono tagliate, mai a capo).

| Riga | Contenuto |
|---|---|
| 1 | `NODO INTERNET` (con N0CALL: `NODO N0CALL: no TX`) |
| 2 | `WiFi 192.168.x.y` oppure `WiFi: connessione...` |
| 3 | `REF ok iu5hju.ddns.n~` / `REF NO ...`: stato del collegamento con il reflector o con l'altro nodo e il suo nome (oltre 14 caratteri tagliato, con `~`) |
| 4 | `R>N 12  N>R 9`: pacchetti dalla radio alla rete e dalla rete alla radio; con coda o pacchetti persi diversi da zero si aggiungono `C` e `P` |
| 5 | l'ultima stazione transitata: `RX IU5HJU -85 7.5dB` (fino a 5 s dopo l'ultimo pacchetto, poi `Ult`), `Radio: nessuno` se non è ancora passato niente |

Nei primi 3 minuti dopo l'accensione la schermata è quella del Wi-Fi di configurazione (rete, password, indirizzo e conto alla rovescia); se il nodo non è pronto dice cosa manca. Vedi [banco-nodo.md](banco-nodo.md). Nel mockup sono le schermate 28-31.

## Batteria (in basso a destra)

Formato `(Batt=4.12V)`, come nel firmware LoRa APRS iGate di Guzman. Larghezza fissa di 12 caratteri (72 pixel): non tocca "Vol" a sinistra, nemmeno con "Vol 10/10".

| Scheda | Come si misura |
|---|---|
| **T-Beam V1.2** | dal chip AXP2101 (tensione della batteria, come fa Guzman). Se la batteria non c'è mostra `(Batt=--)`. Letta ogni 2 secondi. |
| **LoRa32 T3 V1.6.1** | ADC su GPIO35 con partitore 100k/100k (tensione letta × 2), con la calibrazione del chip, mediata su 16 letture raccolte senza fermare il programma (Guzman ne fa 20 con una pausa di 3 ms l'una). |

- Sotto **3,40 V** il testo va in negativo per segnalare batteria scarica.
- Il valore a schermo cambia solo se la misura si sposta di almeno 0,03 V (oppure ogni 10 secondi), per non ridisegnare di continuo il display.
- **Sulla T3 la tensione è sempre mostrata**, mai lineette. Senza batteria e con USB la misura è quella della linea del caricatore (misurati 4,14-4,42 V, oscilla), non della batteria né dei 5 V dell'USB: per non far ballare le cifre la lettura è mediata con una costante di tempo di circa 2,5 s e il valore mostrato resta in una banda di pochi centesimi di volt. Il testo va in negativo sotto 3,40 V, come sulla T-Beam.
- Anche la seriale stampa la tensione ogni 10 secondi (`[pmu] ...` sulla T-Beam, `[batteria] x.xx V` sulla T3).

## Note

- Con la posizione (`CFG SET POS ON` sull'altra scheda e una posizione propria) l'ultima riga dell'esito della prova di potenza mostra anche la **distanza in km** (`100% a MIN  5.0km`, `frame persi 5.0km`); vedi [prova-collegamento.md](prova-collegamento.md).
- Fine della prova di potenza (su entrambe le schede, 30 s): "MIN 9 dBm" (potenza minima con tutti i frame intatti), "sente fino a 7 dBm"; su chi ha ricevuto in alto "POTENZA da" e il nominativo; "NON PULITA" (con "risponde a N dBm / ma con frame persi") o "NESSUNA" (con "nessuna risposta / l'altra e' in prova?") se non c'è un minimo pulito. Ogni riga sta nei 21 caratteri dello schermo, una sola per posto.
- Il "30" di "Trasmissione 12/30 s" e di "LIMITE 30 s" oggi è fisso. Quando il TOT diventerà un'impostazione
  (vedi [roadmap](roadmap.md)) seguirà il valore scelto.
- A testo grande (12 pixel per carattere) entrano **10 caratteri** sui 128 pixel: le righe grandi più lunghe passano al testo piccolo. `tools/render_display.py` segnala e rifiuta ogni testo che andrebbe a capo.
- Se l'OLED non risponde il sistema funziona comunque, con bip e riga seriale.
- Per rigenerare l'immagine dopo una modifica a `src/ui.cpp`: aggiorna le funzioni di `tools/render_display.py` e lancia
  `python3 tools/render_display.py PERCORSO/glcdfont.c docs/images/display.png`. Il file `glcdfont.c` è nel
  repository `adafruit/Adafruit-GFX-Library`. Serve Pillow.

- **Menu e sigle (10/12/2026; provati su T3 V1.6.1 l'11/12/2026, riferito dall'operatore con foto e log; non provati sulla T-Beam):** l'ordine delle voci è **Modo Diretta, Modo Memoria, Modo RPT, Modo Range, Modo Messaggio**, poi Invia testo, (Comandi Sysop), MeshCom, MeshCom ascolto, Potenza, Wi-Fi. **Modo RPT** è il vecchio «Modo Standard» rinominato (stesso profilo, codice `std`, con lo shift dei ripetitori). **Modo Memoria** è l'altra variante dello Standard: una sola frequenza per ricevere e trasmettere (nessuno shift), scelta fra **5 canali** con etichetta di 8 caratteri e frequenza 430-440 MHz (partenza 433.475); la voce apre l'elenco dei canali a righe, come il menu (cinque righe, la scelta in negativo, la finestra scorre; PTT = avanti, volume breve = conferma, in fondo «Indietro»; il canale in uso ha `*`). Lo stesso elenco a righe vale per **Potenza**; i testi e i destinatari MeshCom restano una voce per volta; se si è già in Memoria il canale cambia **a caldo** (la radio si riporta sulla nuova frequenza, senza riavvio), altrimenti la scheda salva e **si riavvia** e riparte dall'ultimo canale scelto. Sigle in alto a destra: **MR** (grassetto) Memoria, **D** Diretta, **RPT** in carattere normale 5x7 (RPT), **R** Range, **M** Messaggio, **T** MeshCom. A riposo in Memoria la riga libera dice «Canale: ETICHETTA». Le frequenze di Range e Messaggio, se non cambiate a mano, seguono quella della Diretta.
