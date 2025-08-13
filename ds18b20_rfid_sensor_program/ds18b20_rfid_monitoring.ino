#include <ESP8266WiFi.h>
#include <SPI.h>
#include <MFRC522.h>
#include <OneWire.h>
#include <DallasTemperature.h>

#define SS_PIN D2      // SDA MFRC522
#define RST_PIN D1     // RST MFRC522
#define ONE_WIRE_BUS D4     // DHT22 data pin
#define BUZZER D3


const char* ssid = "linksys"; //SSID Wi-Fi Router/Hotspot
const char* password = "";    //Wi-Fi Password
const char* server = "192.168.1.101"; // IP komputer server PHP

MFRC522 rfid(SS_PIN, RST_PIN);
OneWire oneWire(ONE_WIRE_BUS);
DallasTemperature sensors(&oneWire);
WiFiClient client;
bool pengukuranAktif = false;
unsigned long lastSend = 0;
int countdown = 60;
String currentID = "";

void setup() {
  pinMode(BUZZER, OUTPUT);
  digitalWrite(BUZZER, LOW);
  Serial.begin(115200);
  SPI.begin();
  rfid.PCD_Init();
  sensors.begin();

  WiFi.begin(ssid, password);
  Serial.print("Menghubungkan WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    digitalWrite(BUZZER, HIGH); delay(20); digitalWrite(BUZZER, LOW);
    delay(1000); Serial.print(".");
  }
  Serial.println("\nWiFi terhubung.");
}

void loop() {
  if (!pengukuranAktif) {
    if (rfid.PICC_IsNewCardPresent() && rfid.PICC_ReadCardSerial()) {
      digitalWrite(BUZZER, HIGH); delay(25); digitalWrite(BUZZER, LOW);
      currentID = getID();
      Serial.println("ID: " + currentID);
      if (verifikasiID(currentID)) {
        pengukuranAktif = true;
        Serial.println("Mulai pengukuran...");
        countdown = 60;
        lastSend = millis();
        digitalWrite(BUZZER, HIGH); delay(50); digitalWrite(BUZZER, LOW); delay(100);
        digitalWrite(BUZZER, HIGH); delay(50); digitalWrite(BUZZER, LOW); delay(100);
        digitalWrite(BUZZER, HIGH); delay(50); digitalWrite(BUZZER, LOW); delay(100);
      } else {
        Serial.println("ID tidak dikenali.");
      }
      rfid.PICC_HaltA();
    }
  } else {
    unsigned long now = millis();
    if (now - lastSend >= 1000 && countdown > 0) {
      lastSend = now;
      sensors.requestTemperatures();
      float suhu = sensors.getTempCByIndex(0);
      Serial.printf("Counter: %d - Suhu: %.1f\n", countdown, suhu);
      kirimStatus(currentID, countdown, suhu);
      countdown--;
    }

    if (countdown <= 0) {
      digitalWrite(BUZZER, HIGH); delay(500); digitalWrite(BUZZER, LOW);
      sensors.requestTemperatures();
      float suhuAkhir = sensors.getTempCByIndex(0);
      Serial.println("Kirim data akhir");
      kirimAkhir(currentID, suhuAkhir);
      pengukuranAktif = false;
      currentID = "";
    }
  }
}

String getID() {
  String id = "";
  for (byte i = 0; i < rfid.uid.size; i++) {
    id += String(rfid.uid.uidByte[i], HEX);
  }
  id.toUpperCase();
  return id;
}

bool verifikasiID(String id) {
  String url = "/validate_id.php?id=" + id;
  Serial.println(url);
  if (client.connect(server, 80)) {
    client.print(String("GET ") + url + " HTTP/1.1\r\nHost: " + server + "\r\nConnection: close\r\n\r\n");
    delay(500);
    while (client.available()) {
      String line = client.readStringUntil('\n');
      Serial.println(line);
      if (line.indexOf("true") >= 0) {
        return true;
      }
    }
    client.stop();
  }
  else
    Serial.println("gagal terhubung ke server");

  return false;
}

void kirimStatus(String id, int counter, float suhu) {
  String url = "/update_status.php?id=" + id + "&counter=" + counter + "&suhu=" + suhu;
  if (client.connect(server, 80)) {
    client.print(String("GET ") + url + " HTTP/1.1\r\nHost: " + server + "\r\nConnection: close\r\n\r\n");
    delay(10);
    client.stop();
  }
}

void kirimAkhir(String id, float suhu) {
  String data = "id=" + id + "&suhu=" + String(suhu);
  Serial.println(data);
  if (client.connect(server, 80)) {
    client.println("POST /submit_suhu.php HTTP/1.1");
    client.println("Host: " + String(server));
    client.println("Content-Type: application/x-www-form-urlencoded");
    client.print("Content-Length: ");
    client.println(data.length());
    client.println(); // end of headers
    client.print(data);

    // Tunggu respon dari server
    unsigned long timeout = millis();
    while (!client.available()) {
      if (millis() - timeout > 3000) {
        Serial.println("Timeout menunggu respon server.");
        client.stop();
        return;
      }
    }

    // Baca dan tampilkan respon server
    while (client.available()) {
      String line = client.readStringUntil('\n');
      Serial.println(line);
    }

    client.stop();
  } else {
    Serial.println("Gagal konek ke server.");
  }
}
