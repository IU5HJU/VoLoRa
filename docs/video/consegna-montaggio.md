# Video divulgativo: scheda di consegna per il montaggio

**Bozza 1 del 26/12/2026.** Il materiale sarà **montato da Pier Aisa**: questa scheda è pensata per chi monta, non per l'autore. Dice cosa c'è, in che forma arriva e cosa è già deciso. Tutto il resto del montaggio (ritmo, tagli, stile delle transizioni, scelta delle inquadrature migliori) lo decide chi monta, salvo i punti della sezione 3.

I documenti da dare a chi monta, in quest'ordine:
1. questa scheda;
2. il [brogliaccio](brogliaccio.md) (scaletta, testo, durata 6:05);
3. la [descrizione per il canale](descrizione.md) (da incollare, con i capitoli);
3. la [lista delle riprese](lista-riprese.md) (cosa è stato girato e a quale blocco serve);
4. la [descrizione del video](descrizione.md) (titolo, capitoli, testo);
5. i [testi delle scritte e delle animazioni](testi-grafica.md) (da usare come **indicazione**: chi monta può realizzarle con il proprio stile, purché i testi e le cifre restino quelli).

## 1. In due righe

**Cos'è:** VoLoRa, un progetto libero (GPL-3.0) di un radioamatore, IU5HJU: una scheda LoRa economica (LILYGO T3 o T-Beam) che diventa una radio vocale digitale a 433 MHz con voce compressa Codec2, installabile dal browser. **A chi parla:** radioamatori e curiosi di radio digitali. **Come:** apertura dell'autore in camera, poi voce fuori campo con schermate, schede e riprese in esterno. **Durata:** 5-7 minuti (previsti 6:05). **Cosa non c'è:** sottotitoli, richieste di denaro, rimandi a GitHub o ad altri canali: in chiusura **solo il sito** www.iu5hju.it.

## 2. Cosa riceve chi monta

| Cartella | Contenuto | Formato |
|---|---|---|
| `01_camera/` | riprese con la telecamera (`R1.1_t1.mp4`…): apertura dell'autore, schede, display, auto, ripetitore | 1080p (o superiore), **25 o 50** fotogrammi al secondo, file originali senza elaborazione |
| `02_schermo/` | registrazioni dello schermo (`S5.1_t1.mp4`…): installazione, menu del sito, pagina del reflector, aprs.fi | 1920x1080, 30 fotogrammi al secondo |
| `03_audio/` | **voce fuori campo** (un file per blocco, `VO_1.wav`…), audio ambiente della stanza (30 s) e l'audio originale della R1.1 | WAV 48 kHz, 24 bit (o 16), mono |
| `04_immagini/` | schemi dei collegamenti, mockup del menu, grafico della prova a 5 km, logo | PNG e SVG, quelli di `docs/images/` del repository |
| `05_documenti/` | questa scheda, il brogliaccio, la lista delle riprese, i testi delle scritte | Markdown (i `.md` del repository) |
| `LEGGIMI.txt` | elenco dei file con data, luogo, scheda usata e note di ogni ripresa | testo |

**Regole di consegna:** nome del file = codice della lista delle riprese + numero di take; una ripresa non riuscita si consegna comunque, con il suffisso `_scarto`; ogni cartella ha un elenco dei file con la durata. Sincronismo: nella R1.1 si fa un battito di mani all'inizio per sincronizzare l'audio esterno.

## 3. Cosa è già deciso e non si cambia

| Punto | Scelta |
|---|---|
| Sottotitoli | **nessuno** |
| Musica | **nessuna musica di sottofondo**: solo voce, audio originale delle riprese e suoni delle schede |
| Dove esce | **solo sul canale di Pier Aisa**; l'autore non lo ripubblica altrove |
| Pubblicità, sponsor e crediti | **concordati con Pier, che è libero di gestirli come vuole** sul suo canale. Nel video fornito dall'autore **non ci sono richieste di denaro**; cosa aggiunge Pier sul proprio canale non riguarda questi documenti |
| Chiusura | **solo il sito**; nessuna richiesta di denaro, né PayPal né donazioni, e nessun rimando a GitHub o ad altri canali |
| Contenuto | il testo della voce e le cifre del [brogliaccio](brogliaccio.md) e dei [testi](testi-grafica.md): se si cambia una frase, si ricontrolla che non si dica nulla di non provato |
| Regola della rete | nel video la rete (nodi, ripetitore, reflector, Internet) è **solo lo Standard**; Range, Messaggio, Diretta e Memoria non si presentano mai come modi di rete ([standard-rete.md](../standard-rete.md)) |
| Cose non provate | **Modo Memoria sulla T-Beam** e **Boost a 22 dBm sulla SX1262** non si mostrano come funzionanti; nessuna promessa di portata (si dice solo la prova: 5,02 km in movimento, 14/11/2026) |
| Avviso finale | «Trasmetti solo con il tuo nominativo, sulle frequenze e con le potenze consentite» deve restare |
| Riservatezza | niente chiavi, password, indirizzi della rete di casa; niente nominativi di terzi senza consenso; volti e targhe di terzi sfocati |

## 4. Punti ancora aperti (da decidere con l'autore)

| ☐ | Punto | Nota |
|---|---|---|
| ☐ | **Diritti e licenza del video** (chi ne è titolare, se può essere riutilizzato, con quali condizioni) | il progetto è GPL-3.0, il video è un'altra opera |
| ☐ | **Grafica:** si usano le animazioni descritte in [testi-grafica.md](testi-grafica.md) (stile del sito) oppure lo stile di chi monta, con gli stessi testi | per ogni scelta, cosa va consegnato (SVG o solo i testi) |
| ☐ | **Voce fuori campo:** registrata dall'autore e consegnata a pezzi per blocco; se chi monta preferisce un'altra registrazione, va concordata | serve lo stesso microfono e la stessa stanza della R1.1 |
| ☐ | **Titolo, miniatura e descrizione** del video | testo della descrizione da scrivere insieme; la descrizione cita solo il sito |
| ☐ | **Revisione:** quante versioni di prova, in che formato (link privato), e chi dà il via finale | proposta: una prima versione muta, poi una con la voce, poi la finale |
| ☐ | **Scadenze** | da fissare |

## 5. Percorso di lavoro proposto

1. L'autore gira e consegna i file della sezione 2.
2. Chi monta legge il [brogliaccio](brogliaccio.md), guarda il materiale e risponde con **domande, tagli proposti e riprese mancanti** (elenco unico).
3. **Versione A (muta con titoli):** struttura, durata, tempi dei blocchi. L'autore controlla che i testi e le cifre siano giusti.
4. **Versione B (con voce fuori campo):** si ascolta il parlato, si bilancia il livello della voce con l'audio originale delle riprese e i suoni delle schede (nessuna musica).
5. **Versione finale:** l'autore ricontrolla l'elenco delle cose da non dire ([brogliaccio, sezione 6](brogliaccio.md)) e la riservatezza delle schermate; poi il via libera per la pubblicazione.

La pubblicazione la fa chi pubblica, nel canale concordato: questi documenti non la fanno.

## 6. Pacchetto pronto

[VoLoRa-pacchetto-video.zip](VoLoRa-pacchetto-video.zip) (1,1 MB): cartelle `01_camera`, `02_schermo`, `03_audio` (vuote, le riempie l'autore), `04_immagini` (schemi, display, mockup del menu, grafico della prova), `05_documenti` (questi documenti e, in `fonti/`, quelli del progetto da cui vengono le cifre (senza lo storico delle prove)) e `LEGGIMI.txt`. Preparato il 26/12/2026; se i documenti cambiano, il pacchetto va rifatto.
