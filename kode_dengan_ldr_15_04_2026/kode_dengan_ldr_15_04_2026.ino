#include <WiFi.h>
#include <HTTPClient.h>
#include <DHT.h>

const char* ssid = "vivo";
const char* password = "12345678";

String serverName = "http://10.159.9.160/durian/kirim.php";

#define SOIL_PIN 34
#define LDR_PIN 35
#define RELAY 23
#define DHTPIN 4

DHT dht(DHTPIN, DHT22);

void setup() {
  Serial.begin(115200);

  pinMode(RELAY, OUTPUT);
  digitalWrite(RELAY, HIGH);

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
  }

  dht.begin();
}

void loop() {
  int soil = map(analogRead(SOIL_PIN), 4095, 0, 0, 100);
  int ldr  = map(analogRead(LDR_PIN), 0, 4095, 0, 100);

  float suhu = dht.readTemperature();
  float hum  = dht.readHumidity();

  // --- MODE SIANG / MALAM ---
  bool siang = ldr < 50;

  if (soil < 50) {
    digitalWrite(RELAY, HIGH); // ON
  } else {
    digitalWrite(RELAY, LOW); // OFF
  }

  Serial.print("Soil: "); Serial.print(soil);
  Serial.print("% | LDR: "); Serial.print(ldr);
  Serial.print("% ("); Serial.print(siang ? "Siang" : "Malam"); Serial.print(")");
  Serial.print(" | Suhu: "); Serial.print(suhu);
  Serial.print(" | Hum: "); Serial.println(hum);

  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    String url = serverName + "?soil=" + String(soil) +
                 "&suhu=" + String(suhu) +
                 "&hum=" + String(hum) +
                 "&ldr=" + String(ldr);

    http.begin(url);
    http.GET();
    http.end();
  }

  delay(5000);
}