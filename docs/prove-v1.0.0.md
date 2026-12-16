# Prove per rilasciare la stabile v1.0.0

Aperta il **01/12/2026**, su richiesta dell'operatore («iniziamo a eseguire i test necessari per rilasciare la V1»; reflector e dispositivi sul campo «sembrano stabili»). Si riferisce alla checklist **«Prima della stabile»** di [versioni.md](versioni.md). **12/12/2026:** su richiesta dell'operatore («prepara tutto il necessario per il rilascio della versione V 1.0.0», dopo prove sul campo senza criticità) la versione da pubblicare è la **`v1.0.0`**: la `v0.1.0` non uscirà, il documento è stato rinominato. Il tag lo crea chi pubblica, a mano: questo documento non lo crea. La soglia della `v1.0.0` ([versioni.md](versioni.md)) è «protocollo e funzioni stabili e provati sul campo»: la decisione è dell'operatore.

**Commit in prova:** quello di `main` al momento del tag; l'ultimo controllato qui è `1e6bc7b`. Dopo ogni modifica a `main` le prove su scheda vanno ripetute su quel commit.

Legenda: **PC** = fatto sul PC (le prove automatiche); **scheda** = serve una scheda vera; **server** = sul reflector vero; **doc** = documenti.

## 1. Prove automatiche (PC)

| # | Prova | Esito |
|---|---|---|
| 1.1 | `make test` in locale (test di logica con i controlli di memoria) | **passato il 01/12/2026** sul commit `1e6bc7b`: 53 programmi di prova, tutti con 0 falliti, nessun errore dei controlli di memoria |
| 1.2 | `node tests/page/run.js`, `run_wifi.js`, `run_reflector.js` (pagine con scheda e reflector finti) | `run.js` (415 controlli) passato il 26/11/2026 sul commit `1e6bc7b`; `run_wifi.js` (94 controlli) e `run_reflector.js` (29 controlli) passati il 01/12/2026 sul commit `1e6bc7b` |
| 1.3 | `make reflector-smoke` (reflector e nodi finti su socket veri, compresi ascolto dal web, distanza, `nodi.cache`) | passato il 25/11/2026 sul commit `eed4f2c`; da rieseguire sul commit finale |
| 1.4 | **Build di GitHub Actions verde sul commit da taggare** (test, pagine, reflector, compilazione di **tutte** le schede) | **da controllare**: dalla sessione non si raggiunge la CI (il repository è stato rinominato `VoLoRa` e l'accesso non è abilitato). L'ultima Build vista verde è la #558 (`791adc2`); le successive vanno guardate su GitHub |

## 2. Firmware sulle schede (scheda)

Per **ogni scheda** (T3, T-Beam SX1278, T-Beam SX1262 se c'è), con i **binari del commit da taggare** (artefatto della Build o, dopo il tag, dalla pagina), aggiornando **dalla pagina web** lasciando vuota la casella «Erase device»:

| # | Prova | Cosa deve succedere |
|---|---|---|
| 2.1 | Aggiornamento senza perdere le impostazioni | nominativo, frequenze, nodo e chiavi restano (`CFG GET` prima e dopo) |
| 2.2 | Avvio e versione | `CFG VERSION` dà `fw=…` del commit atteso; sul display `fw …` |
| 2.3 | Voce a turni fra due schede (Standard) | si sente chiaro, `persi 0` o pochi |
| 2.4 | Prova di potenza | l'esito arriva fino in fondo |
| 2.5 | Collegamento al reflector (nodo) e riquadro «Stato del nodo» dalla rete di casa | collegato, ultima stazione e qualità visibili |
| 2.6 | Wi-Fi che cade e torna (hotspot del telefono spento e riacceso) | la scheda si riaggancia da sola |
| 2.7 | **T-Beam con GPS** (anche NEO-M8N): `CFG SET GPS ON` all'aperto | `[gps] FIX` (ricerca della velocità se serve) |
| 2.8 | Pagina di installazione: modo nodo | SSID, testo e posizione per APRS salvati; niente passo 3 (hardware audio) |
| 2.9 | Pagina della scheda (AP e rete di casa): Salva/Riavvia | Salva grigio senza modifiche e azzurro con modifiche; il Riavvia si evidenzia quando serve |
| 2.10 | Modo Sysop acceso in modalità normale | il menu ha sia «Invia testo» sia «Comandi Sysop» |

## 3. Reflector sul server (server)

| # | Prova | Cosa deve succedere |
|---|---|---|
| 3.1 | `tools/aggiorna-reflector.sh` alla stessa versione del tag | riavvio pulito, nodi ricollegati |
| 3.2 | `build/vlreflector --tls-check` | `TLS: si` |
| 3.3 | Pagina pubblica in HTTPS da fuori casa (dati mobili) | si apre senza avvisi; cronologia unica voce e testo, stazioni collegate che si restringono, tasto scuro, schermo che non si spegne |
| 3.4 | Pagina del sysop | tabella cronologia con il contenuto dei testi; il testo non compare sulla pagina pubblica |
| 3.5 | APRS acceso: nodo e almeno una stazione su aprs.fi | compaiono con simbolo e commento |
| 3.6 | Ascolto dal web (se acceso) | email, link, audio; iPhone/Safari ancora non provato |
| 3.7 | Registri e spazio | rotazione dei log, `journald` con il limite (`SystemMaxUse=100M`) applicato sul server |
| 3.8 | Copia di sicurezza settimanale | punto di montaggio e timer impostati; `--prova` riuscita (servono disco e conferma dell'operatore) |

## 4. Documenti e note (doc)

| # | Prova | Stato |
|---|---|---|
| 4.1 | README, roadmap, indice, `reflector.md`, `firmware.md`, `protocollo.md` allineati al commit del tag | da rileggere a fine prove |
| 4.2 | Note [v1.0.0.md](note-rilascio/v1.0.0.md): tolto l'avviso di **BOZZA**, confermate o tolte le righe **[DA CONFERMARE]** | da fare |
| 4.3 | «Cosa NON è ancora stato provato» aggiornata con quello che resta (più nodi, giudizi di qualità degradati, rinnovo del certificato, SX1262, MeshCom di terzi, Morse) | da fare |
| 4.4 | Nessuna frase «in preparazione» o «pronta, non pubblicata» nei documenti | da controllare |

## Dopo il tag

Controllare la Build del tag, che la release **non** sia pre-release (tag senza trattino), che dopo il tag parta una nuova Build da `main` con un commit diverso (la pagina del tag ha lo stesso identificativo di quella di `main` e non la sostituisce, vedi [versioni.md](versioni.md)), che la pagina proponga la versione nuova e che `CFG VERSION` dia `fw=v1.0.0`; annotare tutto in [prove.md](prove.md).

## Registro di questa sessione di prove

- **01/12/2026:** documento aperto; `make test` in locale passato (1.1); prove delle pagine passate (1.2). Restano 1.3 sul commit finale e 1.4 (Build su GitHub, da controllare: l'accesso dalla sessione non è abilitato).
