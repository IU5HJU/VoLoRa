# File per www.iu5hju.it (rifatti il 19/12/2026 sul sito vero, non pubblicati)

Costruiti a partire dal tuo `www.iu5hju.it-3.zip` (`index.php`, `rc1.php`, `og-image.png`): restano le variabili, la funzione `h()`, la lettura di `version.json`, gli schemi dal repository e il resto del PHP. Cambiano lo stile (Material 3, scritto dentro ogni pagina come prima, nessun file in più) e i contenuti.

| File | Cosa cambia |
|---|---|
| `index.php` | stile Material 3 (barra superiore, schede, pulsanti, tabelle); testi alla **1.0.0**: cinque modi (RPT, Memoria, Diretta, Range, Messaggio), nuove schede «Cinque memorie» e «Potenza e BOOST», stato del progetto e `$ultima_release = 'v1.0.0 (12/12/2026)'` |
| `v1.php` | **nuova** pagina «VoLoRa 1.0.0»: novità, cosa è provato e cosa manca, come aggiornare |
| `rc1.php` | stesso testo di prima, stile nuovo, etichetta «STORICO» e rimando alla 1.0.0 |

`og-image.png` non cambia. Copia `index.php`, `rc1.php` e `v1.php` nella cartella del sito sopra ai vecchi (come per `index.php`, il vecchio `index.html` non deve esserci). Controllato sul PC con `php -l` e con PHP da riga di comando: nessun errore né avviso; non provato sul tuo server.
