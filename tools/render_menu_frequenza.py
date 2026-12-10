#!/usr/bin/env python3
"""Mockup della voce di menu "Modo Memoria" (cinque canali dei nodi con etichetta di 8 caratteri, studio del 10/12/2026:
docs/studio-frequenze-memorizzate.md). NON e' ancora nel firmware: usa le stesse funzioni di disegno di tools/render_display.py.

Uso:  python3 tools/render_menu_frequenza.py PERCORSO/glcdfont.c [uscita.png]
"""
import os
import sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from PIL import Image, ImageDraw, ImageFont  # noqa: E402

import render_display as rd  # noqa: E402

CANALI = [("FI-MM", 433475), ("EMPOLI", 433620), ("IU5SEK", 433225), ("VALDARNO", 434100), None]  # None = posto vuoto
BASE = 433475  # frequenza di base (di partenza tutte a 433.475)
rd.BADGES["F"] = ["XXXXXXXXXX", "XXXXXXXXXX", "XX........", "XX........", "XXXXXXXX..", "XXXXXXXX..", "XX........", "XX........", "XX........"]
rd.BADGES["P"] = ["XXXXXXXX..", "XXXXXXXXX.", "XX.....XXX", "XX.....XXX", "XXXXXXXXX.", "XXXXXXXX..", "XX........", "XX........", "XX........"]


def riga(nome, khz):
    return f"{nome:<8} {khz // 1000}.{khz % 1000:03d}"


def con_lettera(o, lettera):
    """Sostituisce la lettera in alto a destra (draw_menu disegna sempre la S)."""
    for y in range(9):
        for x in range(10):
            o.px[y][118 + x] = False
    for y, r in enumerate(rd.BADGES[lettera]):
        for x, ch in enumerate(r):
            if ch == "X":
                o.px[y][118 + x] = True
    return o


def etichette():
    voci = [riga(*c) if c else "(vuoto)" for c in CANALI]
    voci.append("Indietro")
    return voci


def schermate(font):
    menu = ["Modo Diretta", "Modo Memoria", "Modo RPT", "Modo Range", "Modo Messaggio", "Invia testo", "MeshCom", "MeshCom ascolto", "Potenza", "Wi-Fi"]
    voci = etichette()
    return [
        ("1  Menu principale", "Nuovo ordine: Modo Diretta, Modo Memoria, Modo RPT (ex Standard), poi Range e Messaggio. In uso: Memoria (*).",
         con_lettera(rd.draw_menu(font, menu, 1, 1), "F")),
        ("2  Sottomenu Modo Memoria", "I cinque canali con etichetta di 8 caratteri, TX e RX sulla stessa frequenza. Si apre sulla voce in uso (*); qui il cursore e' sceso su EMPOLI.",
         con_lettera(rd.draw_menu(font, voci, 2, 0), "F")),
        ("3  Fine dell'elenco", "Il posto vuoto si vede ma non si sceglie (si imposta da pagina o da CFG SET MEM). In fondo Indietro, che riapre il menu su Modo Memoria.",
         con_lettera(rd.draw_menu(font, voci, 5, 0), "F")),
        ("4  Dopo la conferma", "Il canale vale subito, senza riavvio, e si ricorda anche allo spegnimento.",
         rd.show_message(font, "MEMORIA", "FI-MM  433.475 MHz")),
        ("5  A riposo in Memoria", "Lettera F in alto a destra (proposta), frequenza del canale e sua etichetta sulla riga libera. Voce Standard in simplex: niente shift.",
         rd.draw_main(font, "ASCOLTO", "Canale: FI-MM", "Premi PTT per parlare", badge="F", freq="433.475")),
        ("6  A riposo in RPT", "Modo RPT (ex Standard): ascolta sulla frequenza e trasmette spostata dello shift per le coppie dei ripetitori. Lettera P (proposta).",
         rd.draw_main(font, "ASCOLTO", "RPT shift -7.600", "Premi PTT per parlare", badge="P", freq="433.475")),
    ]


def main():
    if len(sys.argv) < 2:
        raise SystemExit(__doc__)
    font = rd.load_font(sys.argv[1])
    out = sys.argv[2] if len(sys.argv) > 2 else "docs/images/menu-frequenza-mockup.png"
    try:
        title_font, cap_font = ImageFont.load_default(size=22), ImageFont.load_default(size=16)
    except TypeError:
        title_font = cap_font = ImageFont.load_default()
    items = schermate(font)
    if rd.Oled.wraps:
        for t, sz in rd.Oled.wraps:
            print(f"ATTENZIONE: il testo {t!r} (dimensione {sz}) va a capo")
        raise SystemExit(1)
    cols = 3
    rows = (len(items) + cols - 1) // cols
    panels = [rd.render_panel(o) for _, _, o in items]
    pw, ph = panels[0].size
    margin, cap_h = 30, 110
    sheet = Image.new("RGB", (cols * pw + (cols + 1) * margin, rows * (ph + cap_h) + (rows + 1) * margin), (245, 246, 248))
    d = ImageDraw.Draw(sheet)
    for n, ((title, caption, _), panel) in enumerate(zip(items, panels)):
        r, c = divmod(n, cols)
        x, y = margin + c * (pw + margin), margin + r * (ph + cap_h + margin)
        sheet.paste(panel, (x, y))
        d.text((x, y + ph + 8), title, fill=(20, 24, 32), font=title_font)
        line, ty = "", y + ph + 38
        for wd in caption.split():
            test = (line + " " + wd).strip()
            if d.textlength(test, font=cap_font) > pw:
                d.text((x, ty), line, fill=(70, 76, 90), font=cap_font)
                ty += 20
                line = wd
            else:
                line = test
        d.text((x, ty), line, fill=(70, 76, 90), font=cap_font)
    sheet.save(out, optimize=True)
    print(f"scritto {out} ({sheet.size[0]}x{sheet.size[1]})")


if __name__ == "__main__":
    main()
