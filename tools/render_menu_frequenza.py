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

CANALI = [("FI-MM", 433475), ("EMPOLI", 433620), ("IU5SEK", 433225), ("VALDARNO", 434100), ("MEM5", 433475)]  # cinque canali, etichetta sempre presente (di base MEM1..MEM5)
BASE = 433475  # frequenza di base (di partenza tutte a 433.475)


def riga(nome, khz):
    return f"{nome:<8} {khz // 1000}.{khz % 1000:03d}"


def con_lettera(o, sigla):
    """Sigla del modo in alto a destra al posto della lettera di draw_main/draw_menu: D, R, M in grassetto (glifi 10x9 di render_display),
    MR (Memoria) in grassetto con due glifi, RPT con il carattere normale 5x7 (3 caratteri = 18 punti, cosi' entra)."""
    for y in range(10):
        for x in range(106, 128):
            o.px[y][x] = False
    if sigla == "RPT":
        o.set_size(1)
        o.set_cursor(128 - 18, 0)
        o.write("RPT")
        return o
    if sigla == "MR":  # stessi glifi 7x9 del firmware (src/ui.cpp, drawProfileBadge), x 113 e 121
        gM = ["XX...XX", "XXX.XXX", "XXXXXXX", "XX.X.XX", "XX...XX", "XX...XX", "XX...XX", "XX...XX", "XX...XX"]
        gR = ["XXXXXX.", "XXXXXXX", "XX...XX", "XX...XX", "XXXXXX.", "XXXXX..", "XX.XX..", "XX..XX.", "XX...XX"]
        for y in range(9):
            for x in range(7):
                if gM[y][x] == "X":
                    o.px[y][113 + x] = True
                if gR[y][x] == "X":
                    o.px[y][121 + x] = True
        return o
    x0 = 128 - 10 * len(sigla) - (len(sigla) - 1)
    for i, ch in enumerate(sigla):
        for y, r in enumerate(rd.BADGES[ch]):
            for x, c in enumerate(r):
                if c == "X":
                    o.px[y][x0 + i * 11 + x] = True
    return o


def etichette():
    voci = [riga(*c) for c in CANALI]
    voci.append("Indietro")
    return voci


def schermate(font):
    menu = ["Modo Diretta", "Modo Memoria", "Modo RPT", "Modo Range", "Modo Messaggio", "Invia testo", "MeshCom", "MeshCom ascolto", "Potenza", "Wi-Fi"]
    voci = etichette()
    riposo = lambda sigla, riga38, freq="433.475": con_lettera(rd.draw_main(font, "ASCOLTO", riga38, "Premi PTT per parlare", freq=freq), sigla)
    return [
        ("1  Menu principale", "Nuovo ordine: Modo Diretta, Modo Memoria, Modo RPT (ex Standard), poi Range e Messaggio. In uso: Memoria (*), sigla MR.",
         con_lettera(rd.draw_menu(font, menu, 1, 1), "MR")),
        ("2  Sottomenu Modo Memoria", "I cinque canali con etichetta di 8 caratteri, TX e RX sulla stessa frequenza. Si apre sulla voce in uso (*); qui il cursore e' sceso su EMPOLI.",
         con_lettera(rd.draw_menu(font, voci, 2, 0), "MR")),
        ("3  Fine dell'elenco", "Le etichette si cambiano da pagina o da CFG SET MEML. In fondo Indietro, che riapre il menu su Modo Memoria.",
         con_lettera(rd.draw_menu(font, voci, 5, 0), "MR")),
        ("4  Dopo la conferma", "Il canale vale subito, senza riavvio, e si ricorda anche allo spegnimento.",
         rd.show_message(font, "MEMORIA", "FI-MM  433.475 MHz")),
        ("5  A riposo in Memoria", "Sigla MR in grassetto, frequenza del canale e sua etichetta sulla riga libera. Voce Standard in simplex: niente shift.",
         riposo("MR", "Canale: FI-MM")),
        ("6  A riposo in RPT", "Modo RPT (ex Standard): sigla RPT in carattere normale (18 punti, in grassetto non entrerebbe). Trasmette spostata dello shift per le coppie dei ripetitori.",
         riposo("RPT", "RPT shift -7.600")),
        ("7  A riposo in Diretta", "Modo Diretta: sigla D in grassetto. Simplex, frequenza propria (di partenza 433.475).",
         riposo("D", "Simplex")),
        ("8  A riposo in Range", "Modo Range: sigla R in grassetto. Frequenza legata alla Diretta.",
         riposo("R", "Codec 2 1200")),
        ("9  A riposo in Messaggio", "Modo Messaggio: sigla M in grassetto. Frequenza legata alla Diretta.",
         riposo("M", "Codec 2 1200")),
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
