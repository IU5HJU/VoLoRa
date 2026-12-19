# Studio: frequenze memorizzate (5 canali con etichetta) e cambio a caldo

**Studio del 10/12/2026; implementato l'11/12/2026 e provato su T3 V1.6.1 (riferito dall'operatore).** Le decisioni sono in [firmware.md](firmware.md) e [display.md](display.md); questo documento resta lo studio originale. Non provati: T-Beam e un nodo vero in ricezione.

*Testo originale dello studio:* **niente era stato implementato né provato su scheda.** Motivo: la rete dei nodi cresce e alcuni sysop usano frequenze diverse da quella del progetto (sovrapposizioni di copertura, disturbi locali). Chi è in mobilità deve poter passare alla frequenza del nodo di cui è in copertura, senza riavviare.

## Cosa c'è oggi
- La frequenza sta nelle impostazioni (`Settings`): `freqKhz` (Standard), `freqMsgKhz`, `freqRangeKhz`, `freqDirKhz` (0 = come lo Standard), più `shiftKhz`. Cambiarla oggi vale **dal riavvio**.
- Il cambio a caldo della radio **esiste già e funziona**: `RadioLora::setParams(profilo, kHz)` → `applyParams` (standby, `setFrequency`, banda, SF, CR, sync word, preambolo, di nuovo in ascolto). Lo usano il ripetitore (alterna voce e messaggi) e l'escursione MeshCom.
- Il campo è controllato fra **430 000 e 440 000 kHz**; sulla SX1262 il cambio di frequenza salta la calibrazione dell'immagine (valida in quella banda: `RadioLora::setFreq`).

## Dove va a finire la frequenza (cosa va aggiornato a caldo)
1. **La radio:** `rxMhz_` si aggiorna da solo, ma `RadioLora::settings_` è una **copia**: dopo un'escursione MeshCom, una prova FSK (`fskEnd` → `initLora`) o `setMeshcom(false)` la radio tornerebbe alla **frequenza vecchia**. Va aggiornata anche la copia.
2. **Il display:** `UiNotifier::settings_` è un'altra copia (intestazione «nominativo + MHz»).
3. **Le impostazioni in uso** (`settings` in `main.cpp`): servono ai testi con `%F` e a `profileFreqKhz()`.
4. La console (`SettingsConsole`: `stored_`, `active_`, `defaults_`) tiene altre tre copie, che `CFG GET` legge.
5. Non si tocca il nodo né il reflector: il nodo pubblica la propria frequenza (mappa), la mobile no.

## Memoria
**RAM** (misurato sul PC con g++, il valore sulla scheda può differire di poco per l'allineamento):
- `sizeof(Settings)` = **1168 byte**. Copie permanenti in RAM: `settings`, tre nella console, una nella radio, una nel display, `forcedTx` (≈ 7), più due copie temporanee sullo stack (`defaults` all'avvio, `applyProfileChoice`).
- **Strada A: i 5 canali dentro `Settings`** (5 × (frequenza 4 + etichetta 16) = 100 byte): ≈ +100 byte per copia → **≈ +700 byte** di RAM permanente e +200 byte di stack nei punti con copie locali.
- **Strada B (consigliata): un blocco a parte** `FreqBank` (5 canali, 104 byte, più il canale scelto) con **una sola copia** in `main.cpp`; nelle copie di `Settings` resta solo la frequenza attiva, che c'è già. **≈ +104 byte** di RAM. Nessuna allocazione dinamica in nessuno dei due casi; il cambio di frequenza non alloca niente.
- Per confronto: lo heap libero osservato su una scheda in funzione è ≈ 110 KB (registro del nodo del 10/12/2026): l'impatto è sotto lo 0,1% (B) o lo 0,7% (A).

**ROM (flash)** — non misurata qui (nessun PlatformIO nell'ambiente): stima **2-4 KB** di codice (comando `CFG SET FSLOTn`, lettura/scrittura NVS, voce di menu con il selettore già esistente, campi della pagina della scheda) più circa 1-2 KB di testo nella pagina della scheda (`wifi_page.h`). Partizione del programma: 1,875 MB; il 14/11/2026 il programma era 1,30 MB (T3). Impatto **sotto lo 0,3% della partizione**. Le partizioni non si toccano (`tools/check_partitions.py`): l'aggiornamento dalla pagina non cancella le impostazioni.

**NVS** (impostazioni salvate, 20 KB = 5 pagine; una resta riservata, quindi ≈ 504 voci da 32 byte): oggi ci sono ≈ 38 chiavi con testi e stringhe lunghe, stima **100-130 voci usate**. Cinque etichette (16 byte, 2 voci ciascuna) e cinque frequenze (1 voce) = **≈ 15 voci**; come un solo blob da 104 byte sono ≈ 6 voci. In più 1 voce per il canale scelto. **Margine ampio.** Usura: scrivere il canale scelto a ogni cambio è una voce nuova (l'NVS ruota le scritture); anche decine di cambi al giorno non sono un problema.

## Il cambio a caldo
Sequenza proposta: la scheda è a riposo (come per il menu: nessuna ricezione né trasmissione, nessuna escursione MeshCom, nessuna prova) → si aggiornano le copie (radio, display, impostazioni in uso) → `setParams(profilo in uso, nuova frequenza)` → `startReceive()` → si salva il canale scelto. Tempo: millisecondi (`setFrequency` + standby + ascolto; il ripetitore lo fa già a ogni trasmissione). Rischi:
- se arriva un pacchetto durante il cambio si perde (la scheda è a riposo, quindi di norma no);
- con lo **shift** (via ripetitore) la frequenza di trasmissione si ricalcola dalla nuova (`rxMhz_ + shift`): va bene;
- le frequenze di **Messaggio, Range e Diretta** possono essere diverse dallo Standard: va deciso se il canale scelto sostituisce tutte e quattro o solo quelle che oggi seguono lo Standard (vedi domande);
- prima del cambio non c'è modo di sapere se il nodo di destinazione è presente: il display deve mostrare **etichetta e frequenza** del canale in uso, per non restare su un canale vuoto senza accorgersene.

## Come si userebbe
- **Impostazione dei 5 canali:** pagina della scheda (rete di casa o AP), pagina di installazione e `CFG SET FSLOT1 <MHz> <etichetta>` … `FSLOT5`, `CFG GET FSLOT`.
- **Scelta in mobilità:** voce **Modo Memoria** del menu OLED (nome scelto dall'operatore il 10/12/2026; prima «Frequenza») (stesso selettore della voce Potenza: elenco con etichette, `*` sulla voce in uso, «Indietro»; il selettore ora ha fino a 16 voci).
- Il canale scelto resta anche dopo il riavvio (da decidere).

## Decisioni dell'operatore (10/12/2026)
1. **I canali dei nodi sono indipendenti dalla logica dei profili** e valgono **solo per la voce Standard**, l'unico modo che passa dai nodi ([standard-rete.md](standard-rete.md)). Range, Messaggio e Diretta restano sulle loro frequenze; le frequenze dei profili non si toccano né si riscrivono. Serve anche la scelta «nessun canale» (frequenza normale dello Standard).
2. **Dopo il riavvio** si riparte dall'**ultimo canale scelto** (si salva 1 byte a ogni cambio).
3. **Etichette di 8 caratteri ASCII** (blocco dei 5 canali ≈ 5 × (4 + 9) = 65 byte).
4. **Solo 430-440 MHz**, come oggi (stesso controllo, calibrazione SX1262 invariata).
5. **Memoria:** blocco a parte (strada B), scelta tecnica mia in assenza di una risposta: una sola copia, ≈ +65 byte di RAM invece di ≈ +100 sulla strada A con le etichette da 15 caratteri.

Conseguenza sul cambio a caldo: cambiano solo la copia della radio e quella del display **quando il profilo in uso è lo Standard**; passando a un altro modo la radio torna alla frequenza di quel modo (`applyParams` con la frequenza del profilo), e tornando allo Standard rientra sul canale scelto. Da fare: il passaggio fra profili a caldo oggi avviene con riavvio, quindi basta applicare il canale all'avvio dello Standard e dal menu; da provare su scheda.

**Non ancora implementato.** Mockup delle schermate: [images/menu-frequenza-mockup.png](images/menu-frequenza-mockup.png), generato da `python3 tools/render_menu_frequenza.py PERCORSO/glcdfont.c` (come `render_display.py`, disegno ricostruito dal codice, non una foto).

## Rivista del 10/12/2026: «Modo Memoria» e «Modo RPT»
Decisioni dell'operatore che **sostituiscono** quelle sopra dove sono in contrasto:
- **Ordine del menu:** Modo Diretta, **Modo Memoria**, **Modo RPT**, poi Modo Range e Modo Messaggio, poi le altre voci (Invia testo, MeshCom, MeshCom ascolto, Potenza, Wi-Fi).
- **Modo RPT** = il vecchio «Modo Standard», **rinominato ovunque** (menu, pagine, documenti, display): eredita lo **shift** per operare sulle coppie di frequenza dei ripetitori. Il nome sostituisce «Standard» per non confondersi con il ruolo ripetitore (RX/TX); gli identificativi interni (`kProfileStandard`, `CFG … std`) possono restare per compatibilità con le schede già configurate.
- **Modo Memoria:** **singola frequenza, TX e RX uguali** (niente shift), scelta fra i **5 canali con etichetta di 8 caratteri** nel suo sottomenu. Stessi parametri radio dello Standard (SF7, BW250, Codec2 3200), quindi passa dai nodi. Nel sottomenu non c'è più la riga «Normale» (per la frequenza fissa con shift c'è il Modo RPT). Ricorda l'ultimo canale scelto.
- **Frequenze di Range e Messaggio legate alla Diretta** (non più allo Standard/RPT): le tre usano la stessa frequenza semplex.
- **Frequenze di partenza: tutte 433.475 MHz** (RPT, Diretta, Range e Messaggio, i 5 canali).
- Le schede già configurate **non cambiano frequenza da sole**: i valori salvati restano com'erano; i nuovi valori di partenza valgono per le schede nuove e dopo `CFG RESET`.
- **Sigla sul display (decisione del 10/12/2026):** Modo Memoria **MR** in grassetto, Modo Diretta **D** in grassetto, Modo RPT **RPT** in carattere normale 5x7 (18 punti: in grassetto non entra accanto a nominativo e frequenza); Range **R** e Messaggio **M** restano in grassetto, MeshCom **T**. Da decidere: se «Modo RPT» e «Modo Memoria» sono due profili distinti o due varianti del profilo Standard. Mockup aggiornato in [images/menu-frequenza-mockup.png](images/menu-frequenza-mockup.png).
