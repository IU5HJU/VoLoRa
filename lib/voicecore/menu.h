// Menu a bordo per cambiare modalita' con i due tasti della scheda (bozza in docs/roadmap.md, "Cambio di modalita' a bordo").
//
//   volume, pressione lunga (~2 s), a scheda ferma  ->  apre il menu
//   nel menu:  PTT, pressione breve    voce successiva (le voci non disponibili si saltano)
//              volume, pressione breve conferma
//              volume, pressione lunga esce senza cambiare
//              10 s senza toccare niente: esce senza cambiare
//   fuori dal menu:  PTT trasmette come sempre; volume, pressione breve, alza il volume
//
// Nel menu il PTT non trasmette mai. Indipendente dalla scheda e testato sul PC (tests/test_menu.cpp).
#pragma once

#include <cstddef>
#include <cstdint>

#include "button_gesture.h"
#include "ptt_button.h"

namespace lcr {

constexpr uint32_t kMenuTimeoutMs = 10000;
// Identificatore della voce "Wi-Fi" (configurazione dalla pagina interna): non e' un profilo, i profili vanno da 0.
constexpr uint8_t kMenuWifiId = 100;
// Voce "Invia testo": apre la scelta di uno dei testi predefiniti (text_picker.h). Non e' un profilo.
constexpr uint8_t kMenuTextId = 101;
// Voce "Comandi Sysop" del modo Sysop (si aggiunge a "Invia testo", che resta): apre l'elenco dei comandi al ripetitore (sysop.h).
constexpr uint8_t kMenuSysopId = 103;
// Voce "MeshCom": invia un testo sulle reti di testo e ascolta per un po' (escursione, docs/meshcom-testo.md). Non e' un profilo.
constexpr uint8_t kMenuMeshId = 102;
// Voce "MeshCom ascolto": come MeshCom ma senza inviare nessun testo, solo ascolto per il tempo impostato (CFG SET MCWINDOW). Non e' un profilo.
constexpr uint8_t kMenuMeshListenId = 104;
// Voce "Potenza": sceglie la potenza di trasmissione (sottomenu come quello del V3: BOOST 22/20, poi 17, 14, 10, 7, 5, 2 e sulla SX1262 fino a -9; il 22 solo sulla radio SX1262), valida in tutti i modi e subito, senza riavvio. Non e' un profilo.
constexpr uint8_t kMenuPowerId = 105;
// Voce "Modo Memoria": apre i cinque canali (memory_menu.h) e porta il profilo Standard in simplex sul canale scelto. Non e' un profilo.
constexpr uint8_t kMenuMemoryId = 106;
// Sottomenu Potenza (struttura presa dal menu Potenza del V3, 10/12/2026): BOOST in cima (22 solo SX1262, poi 20), poi 17 (massima), 14, 10, 7, 5, 2 e, sulla SX1262,
// 0, -3, -6, -9 (minima); in fondo "Indietro". Il livello in uso ha il segno *. Le voci sopra 17 dBm sono BOOST: solo brevi periodi, al riavvio si torna a 17.
constexpr int kMenuPowerNormalSteps[] = {17, 14, 10, 7, 5, 2, 0, -3, -6, -9};
constexpr size_t kMenuPowerNormalCount = sizeof(kMenuPowerNormalSteps) / sizeof(kMenuPowerNormalSteps[0]);
constexpr size_t kMenuPowerMaxChoices = 12;  // 22, 20 e i dieci normali
// Scrive in out le potenze da offrire (dall'alta alla bassa) per il chip: ritorna quante sono.
size_t menuPowerChoices(bool sx1262, int* out, size_t cap);

struct MenuItem {
  const char* label;  // testo sul display (al massimo 10 caratteri a testo grande)
  uint8_t id;         // per ora l'identificatore del profilo (profile.h)
  bool enabled;       // false: si vede ma non si puo' scegliere (per esempio un profilo non ancora disponibile)
};

// Le voci del menu (10/12/2026): Diretta, Memoria, RPT (il vecchio Standard), Range, Messaggio, Invia testo, MeshCom (escursione), MeshCom ascolto, Potenza e Wi-Fi (configurazione).
// sysopMode: dopo "Invia testo" c'e' anche "Comandi Sysop" (i testi non si perdono).
const MenuItem* defaultMenuItems(size_t& count, bool sysopMode = false);

// Segnali acustici suggeriti per ogni azione (la scheda senza display si guida con quelli).
enum class MenuBeep { None, Open, Next, Confirm, Cancel };

class Menu {
 public:
  struct Outcome {
    enum class Kind { None, Selected, Closed } kind = Kind::None;  // Selected: scelta una voce diversa da quella in uso
    uint8_t id = 0;
  };

  Menu(const MenuItem* items, size_t count) : items_(items), count_(count) {}

  bool isOpen() const { return open_; }
  size_t count() const { return count_; }
  const MenuItem& item(size_t i) const { return items_[i]; }
  size_t selectedIndex() const { return selected_; }

  // Apre il menu con evidenziata la voce in uso (currentId). Non apre un menu senza voci scelte possibili.
  bool open(uint8_t currentId, uint32_t nowMs);
  // Voce successiva tra quelle disponibili (con giro dall'ultima alla prima).
  void next(uint32_t nowMs);
  // Conferma: Selected se la voce e' diversa da quella in uso, altrimenti Closed (niente da cambiare). Chiude il menu.
  Outcome confirm(uint32_t nowMs);
  // Esce senza cambiare.
  void cancel();
  // Da chiamare spesso: chiude il menu dopo kMenuTimeoutMs senza tasti. true se l'ha appena chiuso.
  bool tick(uint32_t nowMs);

 private:
  const MenuItem* items_;
  size_t count_;
  bool open_ = false;
  size_t selected_ = 0;
  uint8_t current_ = 0;
  uint32_t lastActivityMs_ = 0;
};

// Instrada gli eventi dei due tasti tra il menu e il resto del firmware.
class MenuFlow {
 public:
  struct Actions {
    bool pttToNode = false;  // l'evento del PTT va al nodo (menu chiuso)
    bool volumeUp = false;   // pressione breve del volume fuori dal menu: alza il volume
    bool redraw = false;     // il menu e' stato aperto, chiuso o cambiato: ridisegnare lo schermo
    MenuBeep beep = MenuBeep::None;
    Menu::Outcome outcome;   // scelta confermata (Selected: salvare e riavviare)
  };

  explicit MenuFlow(Menu& menu) : menu_(menu) {}

  // ptt: evento antirimbalzato del PTT; vol: gesto del volume; nodeIdle: la scheda e' a riposo (ne' ricezione ne'
  // trasmissione); currentId: voce in uso. Ritorna cosa fare.
  Actions update(PttButton::Event ptt, ButtonGesture::Event vol, bool nodeIdle, uint8_t currentId, uint32_t nowMs);

 private:
  Menu& menu_;
  bool pttSwallowed_ = false;  // il PTT premuto nel menu: il suo rilascio non deve arrivare al nodo
};

}  // namespace lcr
