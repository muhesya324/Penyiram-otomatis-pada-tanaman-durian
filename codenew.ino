#include <WiFi.h>
#include <HTTPClient.h>
#include <DHT.h>

// ================= KONFIGURASI =================
const char* ssid = "SMART FARMING";                    // WiFi Anda
const char* password = "B3NGK3L1T";            // Password WiFi

// Ganti dengan IP VPS publik Anda
const char* apiUrl = "http://43.156.232.194/api/iot/data";
const char* apiToken = "RAHASIA_123";         // Harus sama dengan Laravel

// Pin Sensor
#define SOIL_PIN 33
#define LDR_PIN 35
#define RELAY 23
#define DHTPIN 32
#define DHTTYPE DHT11

DHT dht(DHTPIN, DHTTYPE);
// ===============================================

void setup() {
  Serial.begin(115200);

  pinMode(RELAY, OUTPUT);
  digitalWrite(RELAY, HIGH); // Relay OFF (aktif LOW)

  // Connect WiFi
  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\n✅ WiFi Connected! IP: " + WiFi.localIP().toString());
  
  dht.begin();
  delay(2000);
}

void loop() {
  // Baca sensor
  float suhu = dht.readTemperature();
  float hum  = dht.readHumidity();
  int soil = map(analogRead(SOIL_PIN), 4095, 0, 0, 100);
  int ldr  = map(analogRead(LDR_PIN), 0, 4095, 0, 100);

  // Cek error DHT
  if (isnan(suhu) || isnan(hum)) {
    Serial.println("❌ Gagal baca DHT11!");
    delay(2000);
    return;
  }

  // Kontrol pompa: nyala jika tanah kering (<50%) DAN siang hari (ldr < 50)
  bool siang = ldr < 50;
  digitalWrite(RELAY, (soil < 50 && siang) ? HIGH : LOW);

  // Serial monitor
  Serial.printf("Soil: %d%% | LDR: %d%% (%s) | Suhu: %.1f°C | Hum: %.1f%%\n", 
                soil, ldr, siang ? "Siang" : "Malam", suhu, hum);

  // Kirim ke Laravel API
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(apiUrl);
    http.addHeader("Content-Type", "application/json");
    http.addHeader("X-IOT-TOKEN", apiToken);

    // Format JSON sesuai Laravel expects
    String jsonPayload = String("{\"device_id\":\"esp32-durian-01\",") +
                         "\"temperature\":" + String(suhu, 1) + "," +
                         "\"humidity\":" + String(hum, 1) + "," +
                         "\"soil_moisture\":" + String(soil) + "," +
                         "\"light_intensity\":" + String(ldr) + "}";

    Serial.println("📤 Sending: " + jsonPayload);

    int httpResponseCode = http.POST(jsonPayload);
    
    if (httpResponseCode > 0) {
      String response = http.getString();
      Serial.printf("✅ HTTP %d | Response: %s\n", httpResponseCode, response.c_str());
    } else {
      Serial.printf("❌ HTTP Error: %d | %s\n", httpResponseCode, http.errorToString(httpResponseCode).c_str());
    }
    http.end();
  }

  delay(15000); // Kirim tiap 15 detik
}