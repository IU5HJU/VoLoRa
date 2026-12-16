# Studio: GPS esterno Bluetooth (Nokia LD-3W) sulla T3

> **12/12/2026 - studio concluso.** La prova sul campo con il Nokia LD-3W è andata bene, riferita dall'operatore: nessuna criticità nell'uso reale. Il programma di studio **non è più sulla pagina di installazione né compilato dalla Build**: il sorgente (`src/studio_gps_bt.cpp`) e l'ambiente `t3_gpsbt` restano nel repository per chi vuole ripartire da lì (`pio run -e t3_gpsbt`). **Non è una funzione di VoLoRa**: il firmware VoLoRa non ha il Bluetooth.

**Stato (11/12/2026): programma di prova scritto, compilato solo da GitHub, mai eseguito su una scheda.** Non è VoLoRa e non trasmette in radio.

## La domanda
Il V2 della T3 può avere anche il Bluetooth acceso, per collegare un GPS esterno Bluetooth come il Nokia LD-3W? E la RAM basta?

## Cosa si sa
- Il lavoro sul Nokia nel repository V3 è **solo lato PC** (`docs/gps-bluetooth.md` e `app/volora_misure/bluetooth.py`): accoppiamento con PIN 0000, canale RFCOMM 1, socket RFCOMM. Sull'ESP32 non c'è nessun codice.
- Il Nokia parla il **Bluetooth classico** (profilo seriale SPP). Il V3 usa NimBLE, cioè solo BLE: non basta. Serve la pila Bluedroid classica con la T3 come *master* (`BluetoothSerial`, `begin(nome, true)`, `connect(indirizzo)`).
- **RAM (stime, non misurate su scheda):** all'avvio il V2 ha circa 195 KB di heap libero (log della T3). La voce chiede Codec2 + audio + VoiceNode, circa 167 KB (`sizeof(VoiceNode)` = 50 280 byte). NimBLE nel V3 costa circa 21 KB; il Bluedroid classico di più, un utente del forum Espressif parla di circa 60 KB (fonte non autorevole, dipende dalla versione). Con 60 KB: 195 − 60 = 135 KB contro 167: **mancano circa 30 KB**. Il V3 ha già avuto aborti per allocazione fallita con soli 19-25 KB di margine.
- Quindi, **così com'è, il V2 con il Bluetooth classico acceso non ci sta**; servirebbe un firmware alleggerito (RxStream da 29 KB dentro VoiceNode, buffer audio da 75 KB, le 7 copie di `Settings`, `Inbox`, pagine Wi-Fi) di almeno 40-50 KB. Anche questa cifra è un'ipotesi da misurare.

## Il programma di prova (`src/studio_gps_bt.cpp`, ambiente `t3_gpsbt`)
Installabile dalla pagina del sito come **«T3 studio per GPS esterno BT»** (solo nella versione di sviluppo). Fa:
1. stampa heap libero e blocco più grande, accende il Bluetooth classico e stampa di nuovo l'heap: **la differenza è il costo del Bluetooth**;
2. si collega all'indirizzo salvato (di partenza `00:02:76:C7:59:63`, il Nokia LD-3W, PIN `0000`): prima con la ricerca del servizio (SDP), poi sui canali 1-5; se cade riprova ogni 15 s;
3. legge le frasi NMEA (controllo del checksum), mostra sulla seriale le righe, e sull'OLED stato, fix, satelliti, posizione e heap;
4. stampa l'heap ogni 10 s, con il minimo visto.

Comandi sulla seriale (115200, riga con invio): `HELP`, `STATO`, `SCAN`, `MAC xx:xx:xx:xx:xx:xx`, `PIN 0000`, `CANALE n` (0 = ricerca del servizio), `CONNETTI`, `DISCONNETTI`, `RAW on|off`, `HEAP`. Le scelte si salvano in uno spazio nvs proprio (`gpsbt`), che non tocca le impostazioni VoLoRa.

## Cosa registrare in `docs/prove.md` dopo la prova
- La riga `[bt] COSTO del Bluetooth classico all'avvio: N byte di heap` e il blocco più grande dopo `bt.begin`.
- Se l'accoppiamento con PIN 0000 riesce e con quale canale (SDP o fisso).
- Se arrivano frasi `$GPGGA`/`$GPRMC` con checksum giusto, quanto ci mette il fix a freddo, la data (rollover dei ricevitori vecchi: `docs/gps-tempo.md` del V3).
- Il minimo di heap con il collegamento attivo per qualche minuto.

## Prossimi passi, solo dopo la prova
Con il costo misurato si può rifare il conto per il V2 (voce + Bluetooth classico) e decidere se alleggerire il V2, usare un GPS con seriale, un GPS BLE o un ponte Bluetooth-seriale esterno.
