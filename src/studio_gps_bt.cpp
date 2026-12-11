// T3 STUDIO PER GPS ESTERNO BT (11/12/2026) - programma di PROVA, non e' VoLoRa.
//
// Scopo: vedere se la T3 (ESP32-PICO-D4) riesce a collegarsi via Bluetooth CLASSICO (profilo seriale SPP) a un GPS esterno come il Nokia LD-3W,
// leggere le frasi NMEA e misurare quanta RAM costa il Bluetooth classico (Bluedroid), per capire se il protocollo V2 ci sta ancora.
// Il V3 usa NimBLE (solo BLE) e non puo' parlare con il Nokia; qui si usa BluetoothSerial come "master" (la T3 chiama il GPS).
//
// Cosa fa:
//  - all'avvio stampa l'heap libero (e il blocco piu' grande), accende il Bluetooth, stampa di nuovo l'heap: la differenza e' il costo del BT;
//  - si collega da solo all'indirizzo salvato (di partenza quello del Nokia LD-3W di IU5HJU), PIN 0000, prima con la ricerca del servizio (SDP),
//    poi sui canali RFCOMM 1-5; se cade, riprova ogni 15 s;
//  - legge le frasi NMEA, le mostra sulla seriale (RAW) e sull'OLED (fix, satelliti, posizione) e stampa l'heap ogni 10 s.
// Comandi sulla seriale (115200, una riga con invio): HELP, STATO, SCAN, MAC xx:xx:xx:xx:xx:xx, PIN 0000, CANALE n (0 = ricerca del servizio),
// CONNETTI, DISCONNETTI, RAW on|off, HEAP.
//
// NON provato su scheda quando e' stato scritto: compilato solo da GitHub. L'esito delle prove va in docs/prove.md.
#include <Arduino.h>
#include <BluetoothSerial.h>
#include <Preferences.h>
#include <Wire.h>
#include <esp_heap_caps.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>

#include <cctype>
#include <cstdio>
#include <cstdlib>
#include <cstring>
#include <strings.h>

#ifndef LCR_VERSION
#define LCR_VERSION "dev"
#endif

namespace {

constexpr int kOledSda = 21;  // LILYGO LoRa32 T3 V1.6.1
constexpr int kOledScl = 22;
constexpr const char* kDefaultMac = "00:02:76:C7:59:63";  // Nokia LD-3W (da docs/gps-bluetooth.md del V3)
constexpr const char* kDefaultPin = "0000";
constexpr uint32_t kRetryMs = 15000;
constexpr uint32_t kHeapPrintMs = 10000;

BluetoothSerial bt;
Adafruit_SSD1306 display(128, 64, &Wire, -1);
Preferences prefs;
bool oled = false;

char mac[18];
char pin[9];
int channel = 0;  // 0 = ricerca del servizio (SDP), 1-30 = canale RFCOMM fisso
bool rawOn = true;
bool wantConnect = true;
bool btOn = false;

// Misure di memoria
uint32_t heapBoot = 0, heapAfterBt = 0, heapConnected = 0;
uint32_t minFreeSeen = 0xFFFFFFFFu;

// Ultima posizione letta
struct Fix {
  bool valid = false;  // GGA con qualita' > 0
  int sats = 0;
  double lat = 0, lon = 0;
  float hdop = 0;
  float alt = 0;
  char time[12] = "";  // hhmmss
  char date[8] = "";   // ggmmaa (da RMC)
  uint32_t lines = 0, bad = 0;
  uint32_t lastLineMs = 0;
} fix;

char lineBuf[120];
size_t lineLen = 0;
char cmdBuf[80];
size_t cmdLen = 0;

uint32_t freeHeap() { return heap_caps_get_free_size(MALLOC_CAP_8BIT); }
uint32_t largestBlock() { return heap_caps_get_largest_free_block(MALLOC_CAP_8BIT); }
void noteHeap() {
  const uint32_t f = freeHeap();
  if (f < minFreeSeen) minFreeSeen = f;
}
void printHeap(const char* where) {
  noteHeap();
  Serial.printf("[heap] %s: liberi %u byte, blocco piu' grande %u, minimo visto %u\n", where, static_cast<unsigned>(freeHeap()),
                static_cast<unsigned>(largestBlock()), static_cast<unsigned>(minFreeSeen));
}

// ---- NMEA ----

bool nmeaChecksumOk(const char* s) {  // s = "$....*HH"
  const char* star = strrchr(s, '*');
  if (s[0] != '$' || !star || strlen(star) < 3) return false;
  uint8_t x = 0;
  for (const char* p = s + 1; p < star; p++) x ^= static_cast<uint8_t>(*p);
  return x == static_cast<uint8_t>(strtoul(star + 1, nullptr, 16));
}

double nmeaDeg(const char* v, char hemi) {  // ddmm.mmmm o dddmm.mmmm -> gradi
  if (!v || !v[0]) return 0;
  const double raw = atof(v);
  const int deg = static_cast<int>(raw / 100);
  double d = deg + (raw - deg * 100) / 60.0;
  if (hemi == 'S' || hemi == 'W') d = -d;
  return d;
}

// Divide la frase in campi (modifica la copia); ritorna il numero di campi
int splitFields(char* s, char** f, int maxf) {
  int n = 0;
  char* star = strrchr(s, '*');
  if (star) *star = 0;
  char* p = s;
  while (n < maxf) {
    f[n++] = p;
    char* c = strchr(p, ',');
    if (!c) break;
    *c = 0;
    p = c + 1;
  }
  return n;
}

void handleNmea(const char* line) {
  fix.lines++;
  fix.lastLineMs = millis();
  if (!nmeaChecksumOk(line)) {
    fix.bad++;
    return;
  }
  char copy[120];
  strncpy(copy, line, sizeof(copy) - 1);
  copy[sizeof(copy) - 1] = 0;
  char* f[20];
  const int n = splitFields(copy, f, 20);
  if (n < 7) return;
  const char* type = f[0] + 3;  // salta "$GP"/"$GN"
  if (strncmp(type, "GGA", 3) == 0 && n >= 10) {
    strncpy(fix.time, f[1], sizeof(fix.time) - 1);
    fix.valid = atoi(f[6]) > 0;
    fix.sats = atoi(f[7]);
    fix.hdop = static_cast<float>(atof(f[8]));
    fix.alt = static_cast<float>(atof(f[9]));
    if (fix.valid) {
      fix.lat = nmeaDeg(f[2], f[3][0]);
      fix.lon = nmeaDeg(f[4], f[5][0]);
    }
  } else if (strncmp(type, "RMC", 3) == 0 && n >= 10) {
    strncpy(fix.date, f[9], sizeof(fix.date) - 1);  // la data dei ricevitori vecchi puo' avere il rollover (vedi docs/gps-tempo.md del V3)
  }
}

void feedByte(uint8_t c) {
  if (c == '\n' || c == '\r') {
    if (lineLen > 0) {
      lineBuf[lineLen] = 0;
      if (rawOn) Serial.println(lineBuf);
      if (lineBuf[0] == '$') handleNmea(lineBuf);
      lineLen = 0;
    }
  } else if (lineLen < sizeof(lineBuf) - 1) {
    lineBuf[lineLen++] = static_cast<char>(c);
  } else {
    lineLen = 0;  // riga troppo lunga: si scarta
  }
}

// ---- Bluetooth ----

void startBt() {
  if (btOn) return;
  printHeap("prima del Bluetooth");
  heapBoot = freeHeap();
  if (!bt.begin("T3-studio-GPS", true)) {  // true = master: e' la T3 che chiama il GPS
    Serial.println("[bt] ERRORE: bt.begin non riuscito");
    return;
  }
  bt.setPin(pin);
  btOn = true;
  heapAfterBt = freeHeap();
  printHeap("dopo bt.begin");
  Serial.printf("[bt] COSTO del Bluetooth classico all'avvio: %d byte di heap\n", static_cast<int>(heapBoot) - static_cast<int>(heapAfterBt));
}

bool tryConnect() {
  if (!btOn) return false;
  bt.setPin(pin);
  unsigned b[6];
  if (sscanf(mac, "%2x:%2x:%2x:%2x:%2x:%2x", &b[0], &b[1], &b[2], &b[3], &b[4], &b[5]) != 6) {
    Serial.println("[bt] indirizzo non valido");
    return false;
  }
  esp_bd_addr_t raw;
  for (int i = 0; i < 6; i++) raw[i] = static_cast<uint8_t>(b[i]);
  BTAddress addr(raw);
  if (channel > 0) {
    Serial.printf("[bt] collego %s canale %d ...\n", mac, channel);
    if (bt.connect(addr, static_cast<uint8_t>(channel))) return true;
    return false;
  }
  Serial.printf("[bt] collego %s con la ricerca del servizio (SDP) ...\n", mac);
  if (bt.connect(addr)) return true;
  for (int ch = 1; ch <= 5; ch++) {  // come fa l'app del V3 sul PC: se la ricerca non da' nulla si provano i canali 1-5
    Serial.printf("[bt] riprovo sul canale %d ...\n", ch);
    if (bt.connect(addr, static_cast<uint8_t>(ch))) return true;
  }
  return false;
}

void connectNow() {
  const uint32_t t = millis();
  const bool ok = tryConnect();
  Serial.printf("[bt] %s dopo %lu ms\n", ok ? "COLLEGATO" : "non collegato", static_cast<unsigned long>(millis() - t));
  if (ok) {
    heapConnected = freeHeap();
    printHeap("collegato");
  } else {
    printHeap("dopo il tentativo fallito");
  }
}

void scanNow() {
  if (!btOn) return;
  Serial.println("[bt] ricerca dei dispositivi (10 s) ...");
  BTScanResults* res = bt.discover(10000);
  if (!res) {
    Serial.println("[bt] ricerca non riuscita");
    return;
  }
  Serial.printf("[bt] trovati %d dispositivi\n", res->getCount());
  for (int i = 0; i < res->getCount(); i++) {
    BTAdvertisedDevice* d = res->getDevice(i);
    Serial.printf("  %s  %s\n", d->getAddress().toString().c_str(), d->getName().c_str());
  }
  printHeap("dopo la ricerca");
}

// ---- Display ----

void drawScreen() {
  if (!oled) return;
  display.clearDisplay();
  display.setTextSize(1);
  display.setCursor(0, 0);
  display.print("GPS BT studio T3");
  display.setCursor(0, 10);
  const bool conn = btOn && bt.connected(0);
  display.printf("BT %s", !btOn ? "spento" : (conn ? "COLLEGATO" : "cerco..."));
  display.setCursor(0, 20);
  display.printf("%.17s", mac);
  display.setCursor(0, 30);
  if (conn && fix.lines > 0) display.printf("Fix %s Sat %d HDOP %.1f", fix.valid ? "SI" : "no", fix.sats, static_cast<double>(fix.hdop));
  else display.print("Nessun dato NMEA");
  display.setCursor(0, 40);
  if (fix.valid) display.printf("%.5f %.5f", fix.lat, fix.lon);
  display.setCursor(0, 50);
  display.printf("Heap %uk BT-%dk", static_cast<unsigned>(freeHeap() / 1024),
                 static_cast<int>((static_cast<int>(heapBoot) - static_cast<int>(heapAfterBt)) / 1024));
  display.display();
}

// ---- Comandi ----

void printState() {
  Serial.printf("[stato] bt=%s collegato=%s mac=%s pin=%s canale=%d raw=%s righe=%lu errori_checksum=%lu\n", btOn ? "acceso" : "spento",
                (btOn && bt.connected(0)) ? "si" : "no", mac, pin, channel, rawOn ? "on" : "off", static_cast<unsigned long>(fix.lines),
                static_cast<unsigned long>(fix.bad));
  if (fix.lines > 0)
    Serial.printf("[stato] fix=%s sat=%d hdop=%.1f lat=%.6f lon=%.6f alt=%.1f ora=%s data(ggmmaa)=%s\n", fix.valid ? "si" : "no", fix.sats,
                  static_cast<double>(fix.hdop), fix.lat, fix.lon, static_cast<double>(fix.alt), fix.time, fix.date);
  Serial.printf("[stato] heap: avvio %u, dopo BT %u, collegato %u (0 = non ancora), minimo visto %u\n", static_cast<unsigned>(heapBoot),
                static_cast<unsigned>(heapAfterBt), static_cast<unsigned>(heapConnected), static_cast<unsigned>(minFreeSeen));
}

bool validMac(const char* s) {
  if (strlen(s) != 17) return false;
  for (int i = 0; i < 17; i++) {
    if (i % 3 == 2) {
      if (s[i] != ':') return false;
    } else if (!isxdigit(static_cast<unsigned char>(s[i]))) {
      return false;
    }
  }
  return true;
}

void save() {
  prefs.putString("mac", mac);
  prefs.putString("pin", pin);
  prefs.putInt("ch", channel);
}

void handleCommand(char* c) {
  while (*c == ' ') c++;
  char* arg = strchr(c, ' ');
  if (arg) {
    *arg++ = 0;
    while (*arg == ' ') arg++;
  }
  for (char* p = c; *p; p++) *p = static_cast<char>(toupper(static_cast<unsigned char>(*p)));
  if (!strcmp(c, "HELP") || !strcmp(c, "?")) {
    Serial.println("Comandi: HELP, STATO, SCAN, MAC xx:xx:xx:xx:xx:xx, PIN 0000, CANALE n (0=ricerca servizio), CONNETTI, DISCONNETTI, RAW on|off, HEAP");
  } else if (!strcmp(c, "STATO")) {
    printState();
  } else if (!strcmp(c, "HEAP")) {
    printHeap("ora");
  } else if (!strcmp(c, "SCAN")) {
    scanNow();
  } else if (!strcmp(c, "MAC") && arg && validMac(arg)) {
    strncpy(mac, arg, sizeof(mac) - 1);
    mac[sizeof(mac) - 1] = 0;
    for (char* p = mac; *p; p++) *p = static_cast<char>(toupper(static_cast<unsigned char>(*p)));
    save();
    Serial.printf("OK mac=%s\n", mac);
  } else if (!strcmp(c, "PIN") && arg && strlen(arg) >= 1 && strlen(arg) <= 8) {
    strncpy(pin, arg, sizeof(pin) - 1);
    pin[sizeof(pin) - 1] = 0;
    save();
    Serial.printf("OK pin=%s\n", pin);
  } else if (!strcmp(c, "CANALE") && arg) {
    const int n = atoi(arg);
    if (n >= 0 && n <= 30) {
      channel = n;
      save();
      Serial.printf("OK canale=%d\n", channel);
    } else {
      Serial.println("ERR canale da 0 a 30");
    }
  } else if (!strcmp(c, "CONNETTI")) {
    wantConnect = true;
    if (btOn && bt.connected(0)) bt.disconnect();
    connectNow();
  } else if (!strcmp(c, "DISCONNETTI")) {
    wantConnect = false;
    if (btOn) bt.disconnect();
    Serial.println("OK scollegato (non riprovo finche' non dai CONNETTI)");
  } else if (!strcmp(c, "RAW") && arg) {
    rawOn = !strcasecmp(arg, "on");
    Serial.printf("OK raw=%s\n", rawOn ? "on" : "off");
  } else if (c[0]) {
    Serial.println("ERR comando sconosciuto (HELP)");
  }
}

}  // namespace

void setup() {
  Serial.begin(115200);
  delay(300);
  Serial.printf("\n[avvio] T3 STUDIO PER GPS ESTERNO BT, firmware %s\n", LCR_VERSION);
  Serial.printf("[avvio] chip %s rev %d, %d MHz\n", ESP.getChipModel(), ESP.getChipRevision(), ESP.getCpuFreqMHz());

  prefs.begin("gpsbt", false);  // spazio dei nomi proprio: non tocca le impostazioni di VoLoRa
  strncpy(mac, prefs.getString("mac", kDefaultMac).c_str(), sizeof(mac) - 1);
  mac[sizeof(mac) - 1] = 0;
  strncpy(pin, prefs.getString("pin", kDefaultPin).c_str(), sizeof(pin) - 1);
  pin[sizeof(pin) - 1] = 0;
  channel = prefs.getInt("ch", 0);

  Wire.begin(kOledSda, kOledScl);
  for (uint8_t a : {static_cast<uint8_t>(0x3C), static_cast<uint8_t>(0x3D)}) {
    oled = display.begin(SSD1306_SWITCHCAPVCC, a);
    if (oled) break;
  }
  if (oled) {
    display.setTextColor(SSD1306_WHITE);
    display.clearDisplay();
    display.setCursor(0, 0);
    display.print("GPS BT studio T3");
    display.setCursor(0, 20);
    display.print("accendo il Bluetooth");
    display.display();
  }
  Serial.printf("[avvio] OLED %s\n", oled ? "trovato" : "non trovato");

  startBt();
  Serial.printf("[avvio] GPS %s PIN %s canale %d. Scrivi HELP per i comandi.\n", mac, pin, channel);
}

void loop() {
  static uint32_t lastTry = 0, lastHeap = 0, lastDraw = 0;
  const uint32_t now = millis();

  // Dati dal GPS
  if (btOn) {
    while (bt.available()) feedByte(static_cast<uint8_t>(bt.read()));
  }

  // Comandi dalla seriale USB
  while (Serial.available()) {
    const char ch = static_cast<char>(Serial.read());
    if (ch == '\n' || ch == '\r') {
      if (cmdLen > 0) {
        cmdBuf[cmdLen] = 0;
        cmdLen = 0;
        handleCommand(cmdBuf);
      }
    } else if (cmdLen < sizeof(cmdBuf) - 1) {
      cmdBuf[cmdLen++] = ch;
    }
  }

  // Ricollegamento automatico
  if (btOn && wantConnect && !bt.connected(0) && (lastTry == 0 || now - lastTry >= kRetryMs)) {
    connectNow();
    lastTry = millis();
  }

  if (now - lastHeap >= kHeapPrintMs) {
    lastHeap = now;
    printHeap("periodico");
  }
  if (now - lastDraw >= 500) {
    lastDraw = now;
    noteHeap();
    drawScreen();
  }
  delay(2);
}
