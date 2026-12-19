# File per www.iu5hju.it (preparati il 19/12/2026, non pubblicati)

Cartella da copiare **così com'è** nella radice del sito, sopra i file esistenti:

| File | Cosa è |
|---|---|
| `stile.css` | stile comune (Material 3: barra superiore, schede, pulsanti pieni/tonali/con bordo, tabelle, schema chiaro e scuro, griglia da 8 px) |
| `index.html` | pagina del progetto: aggiornata alla **1.0.0** (cinque modi, Memoria, Potenza e BOOST, stato) |
| `v1.php` | **nuova** pagina «VoLoRa 1.0.0» (novità, cosa è provato e cosa manca, come aggiornare) |
| `rc1.php` | la vecchia pagina della rc.1, con lo stesso testo ma con lo stile nuovo e un rimando alla 1.0.0 |

Restano al loro posto `og-image.png` e il resto del sito. Le pagine non usano PHP (l'estensione `.php` è solo quella già in uso) né font o script esterni: usano solo `stile.css`.

Prima di copiare, ricontrolla a mano che l'`og-image.png` e le descrizioni (`<meta>`) vadano bene. Le informazioni vengono da `docs/note-rilascio/v1.0.0.md` e da `docs/prove.md`; se cambia il firmware, vanno aggiornate anche qui.
