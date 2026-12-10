#include <cstring>

#include "menu.h"
#include "profile.h"
#include "settings.h"
#include "testing.h"

using namespace lcr;
using P = PttButton::Event;
using G = ButtonGesture::Event;
using K = Menu::Outcome::Kind;

static void testGesture() {
  ButtonGesture g(30, 2000);
  // Pressione breve: Short al rilascio.
  CHECK(g.update(true, 100) == G::None);
  CHECK(g.update(true, 140) == G::None);  // Pressed interno
  CHECK(g.down());
  CHECK(g.update(true, 600) == G::None);
  CHECK(g.update(false, 700) == G::None);
  CHECK(g.update(false, 740) == G::Short);
  CHECK(!g.down());

  // Pressione lunga: Long una sola volta, il rilascio non da' Short.
  CHECK(g.update(true, 1000) == G::None);
  CHECK(g.update(true, 1040) == G::None);
  CHECK(g.update(true, 2900) == G::None);
  CHECK(g.update(true, 3040) == G::Long);
  CHECK(g.update(true, 3500) == G::None);
  CHECK(g.update(true, 9000) == G::None);
  CHECK(g.update(false, 9100) == G::None);
  CHECK(g.update(false, 9140) == G::None);

  // Dopo una lunga, una breve torna a funzionare.
  CHECK(g.update(true, 10000) == G::None);
  CHECK(g.update(true, 10040) == G::None);
  CHECK(g.update(false, 10200) == G::None);
  CHECK(g.update(false, 10240) == G::Short);

  // Giro del contatore del tempo a 32 bit.
  ButtonGesture w(30, 2000);
  const uint32_t t0 = 0xFFFFFC00u;
  CHECK(w.update(true, t0) == G::None);
  CHECK(w.update(true, t0 + 40) == G::None);
  CHECK(w.update(true, t0 + 1900) == G::None);
  CHECK(w.update(true, t0 + 2100) == G::Long);
}

static void testMenu() {
  size_t n = 0;
  const MenuItem* items = defaultMenuItems(n);
  CHECK(n == 10);
  // Ordine del 10/12/2026: Diretta (id 3), Memoria (non e' un profilo), RPT (id 2, il vecchio Standard), Range (id 0), Messaggio (id 1)
  CHECK(strcmp(items[0].label, "Modo Diretta") == 0 && items[0].id == 3);
  CHECK(strcmp(items[1].label, "Modo Memoria") == 0 && items[1].id == kMenuMemoryId);
  CHECK(strcmp(items[2].label, "Modo RPT") == 0 && items[2].id == 2);
  CHECK(strcmp(items[3].label, "Modo Range") == 0 && items[3].id == 0);
  CHECK(strcmp(items[4].label, "Modo Messaggio") == 0 && items[4].id == 1);
  for (size_t i = 0; i < n; i++) CHECK(strlen(items[i].label) <= 16);  // entrano nelle righe del menu (21 caratteri con "* ")
  // Modo Sysop (25/11/2026): "Comandi Sysop" si AGGIUNGE a "Invia testo", che non si perde piu'
  {
    size_t ns = 0;
    const MenuItem* sy = defaultMenuItems(ns, true);
    CHECK(ns == n + 1);
    bool text = false, sysop = false, mesh = false, wifi = false, power = false;
    for (size_t i = 0; i < ns; i++) {
      CHECK(strlen(sy[i].label) <= 16 && sy[i].enabled);
      if (sy[i].id == kMenuTextId) text = true;
      if (sy[i].id == kMenuSysopId) sysop = true;
      if (sy[i].id == kMenuMeshId) mesh = true;
      if (sy[i].id == kMenuWifiId) wifi = true;
      if (sy[i].id == kMenuPowerId) power = true;
    }
    CHECK(power);
    CHECK(text && sysop && mesh && wifi);
    CHECK(sy[5].id == kMenuTextId && sy[6].id == kMenuSysopId);                         // "Invia testo" e subito dopo "Comandi Sysop"
    for (size_t i = 0; i < 5; i++) CHECK(sy[i].id == items[i].id);                      // le cinque voci dei modi sono le stesse
    bool normalSysop = false;
    for (size_t i = 0; i < n; i++)
      if (items[i].id == kMenuSysopId) normalSysop = true;
    CHECK(!normalSysop);
  }
  Menu m(items, n);
  CHECK(!m.isOpen());

  // Si apre sulla voce in uso (Range, id 0, quarta voce).
  CHECK(m.open(0, 0));
  CHECK(m.isOpen() && m.selectedIndex() == 3);
  // Range -> Messaggio -> Invia testo -> MeshCom -> MeshCom ascolto -> Potenza -> Wi-Fi -> Diretta -> Memoria
  m.next(100);
  CHECK(m.selectedIndex() == 4 && m.item(4).id == 1);
  m.next(110);
  CHECK(m.selectedIndex() == 5 && m.item(5).id == kMenuTextId);
  m.next(120);
  CHECK(m.selectedIndex() == 6 && m.item(6).id == kMenuMeshId);
  m.next(125);
  CHECK(m.selectedIndex() == 7 && m.item(7).id == kMenuMeshListenId);
  m.next(128);
  CHECK(m.selectedIndex() == 8 && m.item(8).id == kMenuPowerId);
  m.next(129);
  CHECK(m.selectedIndex() == 9 && m.item(9).id == kMenuWifiId);
  m.next(130);
  CHECK(m.selectedIndex() == 0 && m.item(0).id == 3);  // Diretta
  m.next(150);
  CHECK(m.selectedIndex() == 1);
  // Conferma di Modo Memoria: id 106, non e' un profilo
  Menu::Outcome o = m.confirm(300);
  CHECK(o.kind == K::Selected && o.id == kMenuMemoryId && !m.isOpen());
  // Se la Memoria e' in uso, aprendo il menu si evidenzia la Memoria e confermare chiude senza cambiare
  CHECK(m.open(kMenuMemoryId, 310) && m.selectedIndex() == 1);
  o = m.confirm(320);
  CHECK(o.kind == K::Closed);

  // Conferma di una voce diversa (da Range a Messaggio).
  CHECK(m.open(0, 1000));
  m.next(1100);
  o = m.confirm(1200);
  CHECK(o.kind == K::Selected && o.id == 1);

  // Si parte da Messaggio (id 1, indice 4): Diretta e' sei passi avanti, Invia testo uno, MeshCom due, ascolto tre, Potenza quattro, Wi-Fi cinque
  CHECK(m.open(1, 490));
  for (int i = 0; i < 6; i++) m.next(491 + i);
  o = m.confirm(498);
  CHECK(o.kind == K::Selected && o.id == 3);  // Diretta: id 3, e' un profilo
  const struct { int steps; uint8_t id; } want[] = {{1, kMenuTextId}, {2, kMenuMeshId}, {3, kMenuMeshListenId}, {4, kMenuPowerId}, {5, kMenuWifiId}};
  for (const auto& w : want) {
    CHECK(m.open(1, 500));
    for (int i = 0; i < w.steps; i++) m.next(505 + i);
    o = m.confirm(520);
    CHECK(o.kind == K::Selected && o.id == w.id);
  }
  {
    int c[kMenuPowerMaxChoices];
    size_t k = menuPowerChoices(false, c, kMenuPowerMaxChoices);  // SX1278: 20, 17, 14, 10, 7, 5, 2
    CHECK(k == 7 && c[0] == 20 && c[1] == 17 && c[2] == 14 && c[3] == 10 && c[4] == 7 && c[5] == 5 && c[6] == 2);
    k = menuPowerChoices(true, c, kMenuPowerMaxChoices);          // SX1262: 22, 20, 17 ... 2, 0, -3, -6, -9
    CHECK(k == 12 && c[0] == 22 && c[1] == 20 && c[2] == 17 && c[5] == 7 && c[7] == 2 && c[8] == 0 && c[11] == -9);
    CHECK(menuPowerChoices(true, c, 3) == 3);                      // non supera la capienza
  }
  // Da RPT (id 2, terza voce) si va al Range con un tocco
  CHECK(m.open(2, 800));
  CHECK(m.selectedIndex() == 2);
  m.next(810);
  o = m.confirm(820);
  CHECK(o.kind == K::Selected && o.id == 0);

  // Tempo massimo: 10 s dall'ultimo tasto.
  CHECK(m.open(0, 5000));
  m.next(8000);
  CHECK(!m.tick(17999) && m.isOpen());
  CHECK(m.tick(18000) && !m.isOpen());
  CHECK(!m.tick(30000));

  // Profilo in uso non disponibile: si evidenzia la prima voce scegliibile.
  static const MenuItem part[] = {{"A", 0, true}, {"B", 1, true}, {"C", 2, false}};
  Menu pm(part, 3);
  CHECK(pm.open(2, 0));
  CHECK(pm.selectedIndex() == 0);
  pm.cancel();
  CHECK(!pm.isOpen());
  CHECK(m.open(3, 0) && m.selectedIndex() == 0);  // la Diretta e' la prima voce
  m.cancel();

  // Nessuna voce disponibile: non si apre.
  static const MenuItem none[] = {{"A", 0, false}};
  Menu e(none, 1);
  CHECK(!e.open(0, 0));
}

static void testFlow() {
  size_t n = 0;
  const MenuItem* items = defaultMenuItems(n);
  Menu m(items, n);
  MenuFlow f(m);
  uint32_t t = 1000;

  // Fuori dal menu il PTT va al nodo, il volume breve alza il volume.
  MenuFlow::Actions a = f.update(P::Pressed, G::None, true, 0, t);
  CHECK(a.pttToNode && !a.volumeUp);
  a = f.update(P::Released, G::None, true, 0, t += 500);
  CHECK(a.pttToNode);
  a = f.update(P::None, G::Short, true, 0, t += 100);
  CHECK(a.volumeUp && !a.pttToNode && !m.isOpen());

  // Volume lungo con la scheda occupata: non apre.
  a = f.update(P::None, G::Long, false, 0, t += 100);
  CHECK(!m.isOpen() && a.beep == MenuBeep::None);

  // Volume lungo a riposo: apre.
  a = f.update(P::None, G::Long, true, 0, t += 100);
  CHECK(m.isOpen() && a.redraw && a.beep == MenuBeep::Open && !a.volumeUp);

  // PTT nel menu: voce successiva, non trasmette, il rilascio non arriva al nodo.
  a = f.update(P::Pressed, G::None, true, 0, t += 500);
  CHECK(!a.pttToNode && a.redraw && a.beep == MenuBeep::Next && m.selectedIndex() == 4);
  a = f.update(P::Released, G::None, true, 0, t += 200);
  CHECK(!a.pttToNode);

  // Conferma con il volume breve: scelto Messaggio (1), salvataggio a carico del chiamante.
  a = f.update(P::None, G::Short, true, 0, t += 200);
  CHECK(a.outcome.kind == K::Selected && a.outcome.id == 1 && a.beep == MenuBeep::Confirm && !m.isOpen());
  CHECK(!a.volumeUp);

  // Uscita con il volume lungo: nessun cambio.
  f.update(P::None, G::Long, true, 1, t += 100);
  CHECK(m.isOpen());
  a = f.update(P::None, G::Long, true, 1, t += 100);
  CHECK(!m.isOpen() && a.outcome.kind == K::None && a.beep == MenuBeep::Cancel);

  // Voce uguale a quella in uso: chiude senza cambiare.
  f.update(P::None, G::Long, true, 0, t += 100);
  a = f.update(P::None, G::Short, true, 0, t += 100);
  CHECK(a.outcome.kind == K::Closed);

  // Dieci secondi senza tasti: chiude da solo, senza cambiare.
  f.update(P::None, G::Long, true, 0, t += 100);
  CHECK(m.isOpen());
  a = f.update(P::None, G::None, true, 0, t += 9000);
  CHECK(m.isOpen() && !a.redraw);
  a = f.update(P::None, G::None, true, 0, t += 1000);
  CHECK(!m.isOpen() && a.redraw && a.beep == MenuBeep::Cancel && a.outcome.kind == K::None);

  // Arriva una ricezione con il menu aperto: si chiude.
  f.update(P::None, G::Long, true, 0, t += 100);
  CHECK(m.isOpen());
  a = f.update(P::None, G::None, false, 0, t += 100);
  CHECK(!m.isOpen() && a.redraw);

  // PTT premuto nel menu e rilasciato dopo la chiusura (volume lungo): il nodo non lo vede.
  f.update(P::None, G::Long, true, 0, t += 100);
  f.update(P::Pressed, G::None, true, 0, t += 100);
  a = f.update(P::None, G::Long, true, 0, t += 100);
  CHECK(!m.isOpen());
  a = f.update(P::Released, G::None, true, 0, t += 100);
  CHECK(!a.pttToNode);
  // E poi il PTT torna normale.
  a = f.update(P::Pressed, G::None, true, 0, t += 100);
  CHECK(a.pttToNode);
}

int main() {
  testGesture();
  testMenu();
  testFlow();
  TEST_MAIN_END();
}
