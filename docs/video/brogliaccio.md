# Video divulgativo su VoLoRa: brogliaccio

**Bozza 1 del 26/12/2026.** Durata obiettivo **5-7 minuti** (previsti 6:05, con circa 835 parole di parlato (apertura in camera più voce fuori campo): a 150 parole al minuto sono 5,6 minuti di voce, il resto è fatto di pause, musica e immagini senza parole). Tutto ciò che si dice nel video è preso dal codice e da [prove.md](../prove.md): dove una cosa non è provata su scheda, il video non la presenta come provata.

## 1. Impostazione (da confermare)

| Voce | Proposta | Da decidere |
|---|---|---|
| Pubblico | radioamatori e curiosi di radio digitali, anche senza basi di LoRa | sì/no |
| Tono | spiegato, concreto, niente slogan: si vede la scheda che lavora | sì/no |
| Voce | **decisione del 26/12/2026:** apre l'autore **in camera** (blocco 1), poi **voce fuori campo** con schermate, schede e riprese in esterno fino alla fine | il saluto finale: in voce fuori campo (come ora) oppure con un ritorno in camera |
| Formato | 16:9, 1080p, **senza sottotitoli** (decisione del 26/12/2026): il parlato deve quindi reggere da solo e le sovrimpressioni (cifre, nomi dei modi) restano brevi | niente |
| Musica | **nessuna musica di sottofondo** (decisione del 26/12/2026): solo voce, audio originale dove serve e suoni della scheda | niente |
| Chiusura | **solo il sito** del progetto (www.iu5hju.it); **nessuna richiesta di denaro**, nessun rimando a PayPal né a GitHub nel video (decisione del 26/12/2026) | niente |

## 2. Scaletta con i tempi

| # | Blocco | Tempo | Durata | Parole |
|---|---|---|---|---|
| 1 | Gancio, in camera | 0:00 | 0:30 | 71 |
| 2 | Cos'è VoLoRa | 0:30 | 0:55 | 124 |
| 3 | Come funziona | 1:25 | 0:55 | 127 |
| 4 | I cinque modi | 2:20 | 0:55 | 126 |
| 5 | Installarlo dal browser | 3:15 | 0:45 | 101 |
| 6 | Ripetitore, Internet e reflector | 4:00 | 0:50 | 118 |
| 7 | Prove sul campo e limiti | 4:50 | 0:50 | 110 |
| 8 | Chiusura | 5:40 | 0:25 | 58 |
| | **Totale** | | **6:05** | **835** |

## 3. Testo e immagini, blocco per blocco

### 1. Gancio, in camera (0:00-0:30)
**Come si gira:** l'autore parla in camera, in piedi o alla scrivania, con la T3 in mano e l'altra scheda sul tavolo (o in auto, fuori campo). Prima frase già sul gesto: premere il PTT. Inquadratura fissa o leggero movimento, luce naturale; microfono a clip o direzionale, perché da qui in poi il suono deve restare coerente con la voce fuori campo. **Stacco** sulle riprese di apertura (auto in movimento, seconda scheda che riproduce la voce, sovrimpressione «5,02 km») mentre l'autore dice l'ultima frase, e da lì in poi parla la voce fuori campo (blocco 2).

**In camera (prima persona):** «Ciao, sono Michele, IU5HJU. Questa è una scheda economica con un'antenna a quattrocentotrentatré megahertz. Premo il tasto, parlo, e dall'altra parte la mia voce esce da un altoparlante, compressa in pochi byte. In una prova è arrivata a cinque chilometri. Non è una chat: è una radio vocale digitale che si installa dal browser. Si chiama VoLoRa, è libera, ed è fatta da un radioamatore per i radioamatori. Vediamo come funziona.»

### 2. Cos'è VoLoRa (0:30-1:25)
**Immagini:** la T3 e la T-Beam sul tavolo; tasto PTT premuto; scritta «Codec2 + LoRa + 433 MHz»; logo/titolo.

**Voce:** «VoLoRa trasforma una scheda LILYGO, la T3 oppure la T-Beam, in un ricetrasmettitore vocale. Premi il PTT, parli, rilasci, e chi è in ascolto sulla stessa frequenza sente la voce. Dietro ci sono due ingredienti: Codec2, un codec pensato per la voce a bit rate bassissimi, e LoRa, la modulazione a lungo raggio nata per l'Internet delle cose. Messi insieme danno una radio digitale che consuma poco e si porta in tasca. Il segnale è un normale LoRa, quindi lo puoi controllare anche con una chiavetta SDR. Il nominativo viaggia in chiaro e i contenuti non sono cifrati: è radioamatorismo, si trasmette con la propria licenza. Il progetto è nato come sperimentazione, ed è cresciuto passo dopo passo, con prove vere a ogni tappa.»

### 3. Come funziona (1:25-2:20)
**Immagini:** animazione a cinque passi sulla falsariga dello schema di [protocollo.md](../protocollo.md): microfono → Codec2 → pacchetti → LoRa → altoparlante. Sovrimpressioni: «40 ms di voce», «16 byte», «1 pacchetto di parità ogni 4». Schema dei collegamenti ([collegamenti-t3.png](../images/collegamenti-t3.png)) in dissolvenza.

**Voce:** «Il microfono cattura la voce, e ogni quaranta millisecondi Codec2 la riduce a pochi byte: sei a milleduecento bit al secondo, sedici a tremiladuecento, che è la qualità dello Standard. I frame viaggiano in pacchetti e, ogni quattro pacchetti di dati, ne parte uno di parità: se ne perdi uno, si ricostruisce. All'inizio e alla fine del turno viaggia il nominativo, e c'è un controllo del canale libero prima di trasmettere. Dall'altra parte la scheda rimette insieme i pacchetti, decodifica e suona, e a fine turno senti un breve segnale. Si parla a turni, come in un QSO: premi, parli, rilasci, e dopo qualche secondo risponde l'altro. Non è una radio che trasmette in continuazione: è pensata per rispettare il canale e per resistere ai pacchetti persi.»

### 4. I cinque modi (2:20-3:15)
**Immagini:** il menu della scheda ([menu-frequenza-mockup.png](../images/menu-frequenza-mockup.png)) e riprese vere del display con le sigle RPT, MR, D, R, M; elenco dei cinque canali della Memoria; schermata Potenza con «SOLO BREVI PERIODI».

**Voce:** «Dal menu scegli il modo. RPT è lo Standard con lo shift dei ripetitori. Memoria tiene cinque canali con un nome di otto caratteri e li cambi a caldo, senza riavviare, per agganciare il nodo di cui sei in copertura. Diretta è una frequenza tutta tua, in simplex, ed è il modo della prima accensione. Range rinuncia a un po' di qualità per guadagnare portata, e Messaggio registra fino a quindici secondi e li manda con la massima portata: chi riceve li trova in una casella e li ascolta quando vuole. Dal menu regoli anche la potenza, con i modi Boost, venti e ventidue dBm, solo per brevi periodi: al riavvio si torna a diciassette. Sul display una sigla ti dice sempre in che modo sei.»

### 5. Installarlo dal browser (3:15-4:00)
**Immagini:** registrazione schermo della pagina di installazione (versione 1.0.0 proposta): scelta della scheda, «Installa il firmware», passo 2 «Collega», nominativo, frequenza, riquadro dei cinque canali; poi la scheda che riparte.

**Voce:** «Per installarlo non serve niente: apri la pagina del progetto con Chrome, Edge od Opera, colleghi la scheda con il cavo USB, scegli il modello e premi Installa. La pagina propone da sola la versione stabile, e quando aggiorni le tue impostazioni restano al loro posto. Poi, nello stesso posto, imposti il nominativo, la frequenza e i canali della Memoria. Il firmware parte con il nominativo N0CALL, che riceve soltanto: finché non metti il tuo, la scheda non trasmette. Puoi configurare tutto anche senza cavo e senza computer, dal Wi-Fi della scheda. Prima di collegare, antenna a quattrocentotrentatré megahertz sempre inserita.»

### 6. Ripetitore, Internet e reflector (4:00-4:50)
**Immagini:** i due T3 del ripetitore con i quattro fili ([collegamenti-ripetitore.png](../images/collegamenti-ripetitore.png)); mappa schematica con nodo, reflector, nodo; pagina pubblica del reflector sul telefono (chi è collegato, ultime trasmissioni, qualità del collegamento); aprs.fi con il simbolo VoLoRa.

**Voce:** «Il progetto non finisce con due schede. Due T3 diventano un ripetitore: una ascolta, una ritrasmette, collegate con quattro fili, e il responsabile può comandarlo via radio con comandi firmati. Un nodo con il Wi-Fi porta i pacchetti fino a un reflector su Internet, senza aprire porte sul router. Il reflector ha una pagina pubblica, fatta per il telefono: vedi chi è collegato, chi sta trasmettendo e la qualità di ogni collegamento, radio o rete. Nella rete viaggia soltanto lo Standard; gli altri modi restano da scheda a scheda, e i messaggi vocali li può ritrasmettere solo la scheda di trasmissione del ripetitore, in radio. Se vuoi, nodi e stazioni compaiono anche su APRS, con un simbolo dedicato.»

### 7. Prove sul campo e limiti (4:50-5:40)
**Immagini:** [prova-distanza-14-11-2026.png](../images/prova-distanza-14-11-2026.png) e il suo schema; riprese dell'auto; foto della pagina pubblica durante il QSO su LTE; schermata «Cosa non è ancora provato» delle note di rilascio.

**Voce:** «Funziona? In una prova di potenza a cinque chilometri, con una scheda in auto in movimento, la voce passava anche con la potenza minima di due dBm. Il ripetitore a due schede, il nodo e il reflector sono stati provati più volte, e un QSO su rete LTE in auto è durato oltre un'ora, con soltanto buchi di qualche secondo. Ma siamo onesti: il Modo Memoria sulla T-Beam, il Boost a ventidue dBm sulla SX1262 e le distanze lunghe non sono ancora provati. Il progetto è passato da beta a candidato al rilascio fino alla versione uno punto zero, ma resta sperimentale, e lo dice apertamente nelle note di rilascio.»

### 8. Chiusura (5:40-6:05)
**Immagini:** l'autore in camera (o foto della postazione); la home di www.iu5hju.it a tutto schermo, con il pulsante della pagina di installazione in evidenza; avviso a piè di schermo: «Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite».

**Voce:** «Se vuoi provarlo, trovi tutto sul mio sito, i-u-cinque-acca-jei-u punto it: la pagina di installazione, la guida rapida e la documentazione. Il progetto è libero, e le prove sul campo e le segnalazioni sono benvenute. Ricorda: antenna sempre collegata, trasmetti con il tuo nominativo e solo con le potenze consentite. Grazie per aver guardato, e buoni collegamenti. Settantatré.»

## 4. Controllo della durata

Il parlato (apertura in camera e voce fuori campo) ha **835 parole** (tabella della sezione 2): a 150 parole al minuto sono circa **5,6 minuti**; le durate dei blocchi aggiungono il 5% per respiro e pause, e il video arriva a **6:05**. Si resta in 5-7 minuti se le parole restano fra 750 e 1050. Il conteggio si ricalcola dopo ogni modifica al testo; se si supera 7:00 si accorcia prima il blocco 6, poi il 4.

## 5. Cosa serve girare e preparare

La descrizione per il canale è in [descrizione.md](descrizione.md). I testi delle sovrimpressioni e delle animazioni sono in [testi-grafica.md](testi-grafica.md). La lista completa, voce per voce, con codici, durate utili e ordine di lavoro è in [lista-riprese.md](lista-riprese.md). Qui sotto il riepilogo.

| Cosa | Dove serve | Stato |
|---|---|---|
| **Apertura in camera dell'autore** (blocco 1), con la T3 in mano, audio pulito | 1 | da girare |
| Primo piano della scheda con display e PTT | 1, 2 | da girare |
| Riprese in esterno e in auto (una scheda in mano, una in auto), anche come stacco dopo l'apertura in camera | 1, 7 | da girare |
| Registrazione schermo dell'installazione dal browser (1.0.0) | 5 | da girare |
| Registrazione del menu: cambio canale in Memoria e Potenza con l'avviso | 4 | da girare |
| Animazione «come funziona» (5 passi, cifre di [protocollo.md](../protocollo.md)) | 3 | da realizzare |
| Pagina pubblica del reflector dal telefono, con un QSO | 6, 7 | da girare |
| Schermata aprs.fi con il simbolo VoLoRa | 6 | da fare |
| Schemi, display, grafico della prova a 5 km | 3, 4, 6, 7 | già in `docs/images/` |
| Titoli in sovrimpressione (niente sottotitoli, niente musica) | tutti | da realizzare |

## 6. Cose da non dire (regole del progetto)

- **Standard e rete:** nel video la rete (nodi, ripetitori, reflector, Internet) è solo lo Standard (SF7, 250 kHz, Codec2 3200). Range, Messaggio, Diretta e Memoria non sono mai presentati come modi di rete ([standard-rete.md](../standard-rete.md)).
- **Non provato su scheda:** Memoria sulla T-Beam, ricezione in Memoria da un nodo vero, BOOST a 22 dBm sulla SX1262, distanze oltre i 5,02 km: non si mostrano come provati.
- **Niente funzioni inventate:** niente cifratura, niente garanzie di portata («fino a X km»): si dice solo la prova fatta (5,02 km, in movimento, 14/11/2026).
- **Persone:** nel video compare il solo nominativo dell'autore; altri radioamatori e le loro schede si citano solo con il loro consenso.
- **Chiusura:** si cita solo il sito; niente donazioni, PayPal o rimandi a GitHub.
- **Pubblicazione:** il video esce **solo sul canale di Pier Aisa** (decisione del 26/12/2026); il caricamento del video su un canale e la modifica del sito li fa chi pubblica; qui si prepara soltanto il materiale.

## 7. Prossimi passi

1. Rivedere la scaletta e il testo; rispondere alle voci «da decidere» della tabella 1.
2. Aggiustare il testo fino a 800-1050 parole e leggerlo ad alta voce con il cronometro (obiettivo 6:00-6:30).
3. Girare le riprese della tabella 5 e registrare lo schermo con la versione 1.0.0 già installata.
4. Girare per primo il blocco 1 in camera (più riprese, si sceglie la migliore); registrare la voce fuori campo con lo stesso microfono e nella stessa stanza se possibile, per non sentire lo stacco; poi montare con i titoli e per ultimi i titoli in sovrimpressione.
5. Controllare di nuovo le affermazioni della sezione 6 sulla versione finale.
