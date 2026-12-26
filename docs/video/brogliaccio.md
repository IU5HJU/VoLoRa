# Video divulgativo su VoLoRa: brogliaccio

**Bozza 1 del 26/12/2026.** Durata obiettivo **5-7 minuti** (previsti 6:15, con circa 810 parole di voce fuori campo: a 150 parole al minuto sono 5.4 minuti di voce, il resto è fatto di pause, musica e immagini senza parole). Tutto ciò che si dice nel video è preso dal codice e da [prove.md](../prove.md): dove una cosa non è provata su scheda, il video non la presenta come provata.

## 1. Impostazione (da confermare)

| Voce | Proposta | Da decidere |
|---|---|---|
| Pubblico | radioamatori e curiosi di radio digitali, anche senza basi di LoRa | sì/no |
| Tono | spiegato, concreto, niente slogan: si vede la scheda che lavora | sì/no |
| Voce | voce fuori campo con schermate, schede e riprese in esterno; l'autore compare solo in apertura e in chiusura | voce fuori campo sola oppure in camera |
| Formato | 16:9, 1080p, sottotitoli in italiano (chi guarda senza audio) | anche inglese? |
| Musica | solo musica libera da diritti, a volume basso sotto la voce | scegliere il brano |
| Chiusura | sito del progetto e repository GitHub, nessuna richiesta di denaro nel video | sì/no |

## 2. Scaletta con i tempi

| # | Blocco | Tempo | Durata | Parole della voce |
|---|---|---|---|---|
| 1 | Gancio | 0:00 | 0:30 | 51 |
| 2 | Cos'è VoLoRa | 0:30 | 0:45 | 124 |
| 3 | Come funziona | 1:15 | 1:00 | 127 |
| 4 | I cinque modi | 2:15 | 0:45 | 126 |
| 5 | Installarlo dal browser | 3:00 | 0:45 | 101 |
| 6 | Ripetitore, Internet e reflector | 3:45 | 1:00 | 111 |
| 7 | Prove sul campo e limiti | 4:45 | 0:45 | 110 |
| 8 | Chiusura | 5:30 | 0:45 | 60 |
| | **Totale** | | **6:15** | **810** |

## 3. Testo e immagini, blocco per blocco

### 1. Gancio (0:00-0:30)
**Immagini:** primo piano della scheda con il display acceso; premere il PTT; taglio sull'auto in movimento e sulla seconda scheda che riproduce la voce. Sovrimpressione: «5,02 km».

**Voce:** «Una scheda da pochi euro, un'antenna a 433 megahertz, e la tua voce che arriva a chilometri di distanza, compressa in pochi byte. Non è una chat: è una radio vocale digitale che si installa dal browser. Si chiama VoLoRa, è libera, ed è fatta da un radioamatore per i radioamatori.»

### 2. Cos'è VoLoRa (0:30-1:15)
**Immagini:** la T3 e la T-Beam sul tavolo; tasto PTT premuto; scritta «Codec2 + LoRa + 433 MHz»; logo/titolo.

**Voce:** «VoLoRa trasforma una scheda LILYGO, la T3 oppure la T-Beam, in un ricetrasmettitore vocale. Premi il PTT, parli, rilasci, e chi è in ascolto sulla stessa frequenza sente la voce. Dietro ci sono due ingredienti: Codec2, un codec pensato per la voce a bit rate bassissimi, e LoRa, la modulazione a lungo raggio nata per l'Internet delle cose. Messi insieme danno una radio digitale che consuma poco e si porta in tasca. Il segnale è un normale LoRa, quindi lo puoi controllare anche con una chiavetta SDR. Il nominativo viaggia in chiaro e i contenuti non sono cifrati: è radioamatorismo, si trasmette con la propria licenza. Il progetto è nato come sperimentazione, ed è cresciuto passo dopo passo, con prove vere a ogni tappa.»

### 3. Come funziona (1:15-2:15)
**Immagini:** animazione a cinque passi sulla falsariga dello schema di [protocollo.md](../protocollo.md): microfono → Codec2 → pacchetti → LoRa → altoparlante. Sovrimpressioni: «40 ms di voce», «16 byte», «1 pacchetto di parità ogni 4». Schema dei collegamenti ([collegamenti-t3.png](../images/collegamenti-t3.png)) in dissolvenza.

**Voce:** «Il microfono cattura la voce, e ogni quaranta millisecondi Codec2 la riduce a pochi byte: sei a milleduecento bit al secondo, sedici a tremiladuecento, che è la qualità dello Standard. I frame viaggiano in pacchetti e, ogni quattro pacchetti di dati, ne parte uno di parità: se ne perdi uno, si ricostruisce. All'inizio e alla fine del turno viaggia il nominativo, e c'è un controllo del canale libero prima di trasmettere. Dall'altra parte la scheda rimette insieme i pacchetti, decodifica e suona, e a fine turno senti un breve segnale. Si parla a turni, come in un QSO: premi, parli, rilasci, e dopo qualche secondo risponde l'altro. Non è una radio che trasmette in continuazione: è pensata per rispettare il canale e per resistere ai pacchetti persi.»

### 4. I cinque modi (2:15-3:00)
**Immagini:** il menu della scheda ([menu-frequenza-mockup.png](../images/menu-frequenza-mockup.png)) e riprese vere del display con le sigle RPT, MR, D, R, M; elenco dei cinque canali della Memoria; schermata Potenza con «SOLO BREVI PERIODI».

**Voce:** «Dal menu scegli il modo. RPT è lo Standard con lo shift dei ripetitori. Memoria tiene cinque canali con un nome di otto caratteri e li cambi a caldo, senza riavviare, per agganciare il nodo di cui sei in copertura. Diretta è una frequenza tutta tua, in simplex, ed è il modo della prima accensione. Range rinuncia a un po' di qualità per guadagnare portata, e Messaggio registra fino a quindici secondi e li manda con la massima portata: chi riceve li trova in una casella e li ascolta quando vuole. Dal menu regoli anche la potenza, con i modi Boost, venti e ventidue dBm, solo per brevi periodi: al riavvio si torna a diciassette. Sul display una sigla ti dice sempre in che modo sei.»

### 5. Installarlo dal browser (3:00-3:45)
**Immagini:** registrazione schermo della pagina di installazione (versione 1.0.0 proposta): scelta della scheda, «Installa il firmware», passo 2 «Collega», nominativo, frequenza, riquadro dei cinque canali; poi la scheda che riparte.

**Voce:** «Per installarlo non serve niente: apri la pagina del progetto con Chrome, Edge od Opera, colleghi la scheda con il cavo USB, scegli il modello e premi Installa. La pagina propone da sola la versione stabile, e quando aggiorni le tue impostazioni restano al loro posto. Poi, nello stesso posto, imposti il nominativo, la frequenza e i canali della Memoria. Il firmware parte con il nominativo N0CALL, che riceve soltanto: finché non metti il tuo, la scheda non trasmette. Puoi configurare tutto anche senza cavo e senza computer, dal Wi-Fi della scheda. Prima di collegare, antenna a quattrocentotrentatré megahertz sempre inserita.»

### 6. Ripetitore, Internet e reflector (3:45-4:45)
**Immagini:** i due T3 del ripetitore con i quattro fili ([collegamenti-ripetitore.png](../images/collegamenti-ripetitore.png)); mappa schematica con nodo, reflector, nodo; pagina pubblica del reflector sul telefono (chi è collegato, ultime trasmissioni, qualità del collegamento); aprs.fi con il simbolo VoLoRa.

**Voce:** «Il progetto non finisce con due schede. Due T3 diventano un ripetitore: una ascolta, una ritrasmette, collegate con quattro fili, e il responsabile può comandarlo via radio con comandi firmati. Un nodo con il Wi-Fi porta i pacchetti fino a un reflector su Internet, senza aprire porte sul router. Il reflector ha una pagina pubblica, fatta per il telefono: vedi chi è collegato, chi sta trasmettendo e la qualità di ogni collegamento, radio o rete. Nella rete viaggia soltanto lo Standard; gli altri modi restano da scheda a scheda, e i messaggi vocali li può ritrasmettere solo la scheda di trasmissione del ripetitore, in radio. Se vuoi, nodi e stazioni compaiono anche su APRS, con un simbolo dedicato.»

### 7. Prove sul campo e limiti (4:45-5:30)
**Immagini:** [prova-distanza-14-11-2026.png](../images/prova-distanza-14-11-2026.png) e il suo schema; riprese dell'auto; foto della pagina pubblica durante il QSO su LTE; schermata «Cosa non è ancora provato» delle note di rilascio.

**Voce:** «Funziona? In una prova di potenza a cinque chilometri, con una scheda in auto in movimento, la voce passava anche con la potenza minima di due dBm. Il ripetitore a due schede, il nodo e il reflector sono stati provati più volte, e un QSO su rete LTE in auto è durato oltre un'ora, con soltanto buchi di qualche secondo. Ma siamo onesti: il Modo Memoria sulla T-Beam, il Boost a ventidue dBm sulla SX1262 e le distanze lunghe non sono ancora provati. Il progetto è passato da beta a candidato al rilascio fino alla versione uno punto zero, ma resta sperimentale, e lo dice apertamente nelle note di rilascio.»

### 8. Chiusura (5:30-6:15)
**Immagini:** l'autore in camera (o foto della postazione); sito e repository a tutto schermo; avviso a piè di schermo: «Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite».

**Voce:** «Se vuoi provarlo, trovi tutto sul sito del progetto e su GitHub: pagina di installazione, guida rapida e documentazione. Il codice è libero, licenza GPL-3.0, e le prove sul campo, le segnalazioni e i miglioramenti sono benvenuti. Ricorda: antenna sempre collegata, trasmetti con il tuo nominativo e solo con le potenze consentite. Grazie per aver guardato, e buoni collegamenti. Settantatré.»

## 4. Controllo della durata

La voce fuori campo ha **810 parole** (tabella della sezione 2): a 150 parole al minuto sono circa **5.4 minuti** di parlato, e con le pause fra un blocco e l'altro, le animazioni e le riprese senza voce il video arriva a **6:15**. Si resta in 5-7 minuti se le parole restano fra 750 e 1050. Il conteggio si ricalcola dopo ogni modifica al testo; se si supera 7:00 si accorcia prima il blocco 6, poi il 4.

## 5. Installarlo dal browser (3:00-3:45)
**Immagini:** registrazione schermo della pagina di installazione (versione 1.0.0 proposta): scelta della scheda, «Installa il firmware», passo 2 «Collega», nominativo, frequenza, riquadro dei cinque canali; poi la scheda che riparte.

**Voce:** «Per installarlo non serve niente: apri la pagina del progetto con Chrome, Edge od Opera, colleghi la scheda con il cavo USB, scegli il modello e premi Installa. La pagina propone da sola la versione stabile, e quando aggiorni le tue impostazioni restano al loro posto. Poi, nello stesso posto, imposti il nominativo, la frequenza e i canali della Memoria. Il firmware parte con il nominativo N0CALL, che riceve soltanto: finché non metti il tuo, la scheda non trasmette. Puoi configurare tutto anche senza cavo e senza computer, dal Wi-Fi della scheda. Prima di collegare, antenna a quattrocentotrentatré megahertz sempre inserita.»

### 6. Ripetitore, Internet e reflector (3:45-4:45)
**Immagini:** i due T3 del ripetitore con i quattro fili ([collegamenti-ripetitore.png](../images/collegamenti-ripetitore.png)); mappa schematica con nodo, reflector, nodo; pagina pubblica del reflector sul telefono (chi è collegato, ultime trasmissioni, qualità del collegamento); aprs.fi con il simbolo VoLoRa.

**Voce:** «Il progetto non finisce con due schede. Due T3 diventano un ripetitore: una ascolta, una ritrasmette, collegate con quattro fili, e il responsabile può comandarlo via radio con comandi firmati. Un nodo con il Wi-Fi porta i pacchetti fino a un reflector su Internet, senza aprire porte sul router. Il reflector ha una pagina pubblica, fatta per il telefono: vedi chi è collegato, chi sta trasmettendo e la qualità di ogni collegamento, radio o rete. Nella rete viaggia soltanto lo Standard; gli altri modi restano da scheda a scheda, e i messaggi vocali li può ritrasmettere solo la scheda di trasmissione del ripetitore, in radio. Se vuoi, nodi e stazioni compaiono anche su APRS, con un simbolo dedicato.»

### 7. Prove sul campo e limiti (4:45-5:30)
**Immagini:** [prova-distanza-14-11-2026.png](../images/prova-distanza-14-11-2026.png) e il suo schema; riprese dell'auto; foto della pagina pubblica durante il QSO su LTE; schermata «Cosa non è ancora provato» delle note di rilascio.

**Voce:** «Funziona? In una prova di potenza a cinque chilometri, con una scheda in auto in movimento, la voce passava anche con la potenza minima di due dBm. Il ripetitore a due schede, il nodo e il reflector sono stati provati più volte, e un QSO su rete LTE in auto è durato oltre un'ora, con soltanto buchi di qualche secondo. Ma siamo onesti: il Modo Memoria sulla T-Beam, il Boost a ventidue dBm sulla SX1262 e le distanze lunghe non sono ancora provati. Il progetto è passato da beta a candidato al rilascio fino alla versione uno punto zero, ma resta sperimentale, e lo dice apertamente nelle note di rilascio.»

### 8. Chiusura (5:30-6:15)
**Immagini:** l'autore in camera (o foto della postazione); sito e repository a tutto schermo; avviso a piè di schermo: «Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite».

**Voce:** «Se vuoi provarlo, trovi tutto sul sito del progetto e su GitHub: pagina di installazione, guida rapida e documentazione. Il codice è libero, licenza GPL-3.0, e le prove sul campo, le segnalazioni e i miglioramenti sono benvenuti. Ricorda: antenna sempre collegata, trasmetti con il tuo nominativo e solo con le potenze consentite. Grazie per aver guardato, e buoni collegamenti. Settantatré.»

## 4. Controllo della durata

Parole di voce fuori campo: si contano con `python3 tools/conta_parole_video.py` (vedi sotto) e restano fra 800 e 1050 per stare in 5-7 minuti. Con le pause per le immagini e i cambi di scena il totale previsto è 6:15; se si supera 7:00 si accorcia prima il blocco 6, poi il 4.

## 5. Cosa serve girare e preparare

| Cosa | Dove serve | Stato |
|---|---|---|
| Primo piano della scheda con display e PTT | 1, 2 | da girare |
| Riprese in esterno e in auto (una scheda in mano, una in auto) | 1, 7 | da girare |
| Registrazione schermo dell'installazione dal browser (1.0.0) | 5 | da girare |
| Registrazione del menu: cambio canale in Memoria e Potenza con l'avviso | 4 | da girare |
| Animazione «come funziona» (5 passi, cifre di [protocollo.md](../protocollo.md)) | 3 | da realizzare |
| Pagina pubblica del reflector dal telefono, con un QSO | 6, 7 | da girare |
| Schermata aprs.fi con il simbolo VoLoRa | 6 | da fare |
| Schemi, display, grafico della prova a 5 km | 3, 4, 6, 7 | già in `docs/images/` |
| Musica libera da diritti, sottotitoli, titoli in sovrimpressione | tutti | da scegliere |

## 6. Cose da non dire (regole del progetto)

- **Standard e rete:** nel video la rete (nodi, ripetitori, reflector, Internet) è solo lo Standard (SF7, 250 kHz, Codec2 3200). Range, Messaggio, Diretta e Memoria non sono mai presentati come modi di rete ([standard-rete.md](../standard-rete.md)).
- **Non provato su scheda:** Memoria sulla T-Beam, ricezione in Memoria da un nodo vero, BOOST a 22 dBm sulla SX1262, distanze oltre i 5,02 km: non si mostrano come provati.
- **Niente funzioni inventate:** niente cifratura, niente garanzie di portata («fino a X km»): si dice solo la prova fatta (5,02 km, in movimento, 14/11/2026).
- **Persone:** nel video compare il solo nominativo dell'autore; altri radioamatori e le loro schede si citano solo con il loro consenso.
- **Pubblicazione:** il caricamento del video su un canale e la modifica del sito li fa chi pubblica; qui si prepara soltanto il materiale.

## 7. Prossimi passi

1. Rivedere la scaletta e il testo; rispondere alle voci «da decidere» della tabella 1.
2. Aggiustare il testo fino a 800-1050 parole e leggerlo ad alta voce con il cronometro (obiettivo 6:00-6:30).
3. Girare le riprese della tabella 5 e registrare lo schermo con la versione 1.0.0 già installata.
4. Montare una prima versione muta con i titoli; poi voce fuori campo e musica; sottotitoli per ultimi.
5. Controllare di nuovo le affermazioni della sezione 6 sulla versione finale.
