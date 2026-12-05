#include <WiFi.h>
#include <PubSubClient.h>
#include <ArduinoJson.h>
#include <SPI.h>
#include <MFRC522.h>

#define SS_PIN 21
#define RST_PIN 22

MFRC522 rfid(SS_PIN, RST_PIN);

unsigned long lastScanTime = 0;
const unsigned long SCAN_COOLDOWN = 2000;

// =====================================
// WIFI CONFIGURATION
// =====================================

const char* WIFI_SSID = "********";
const char* WIFI_PASSWORD = "********";

// =====================================
// MQTT CONFIGURATION
// =====================================

const char* MQTT_SERVER = "********";
const int MQTT_PORT = 1883;

const char* MQTT_USER = "";
const char* MQTT_PASSWORD = "";

// =====================================
// DEVICE CONFIGURATION
// =====================================

const char* DEVICE_ID = "ESP32_001";

const char* SCAN_TOPIC = "facility/card/scan";
const char* RESPONSE_TOPIC = "facility/card/response";

// =====================================
// GLOBAL OBJECTS
// =====================================

WiFiClient espClient;
PubSubClient mqtt(espClient);

// =====================================
// WIFI CONNECTION
// =====================================

void connectWiFi() {

  Serial.println();
  Serial.print("Connecting to WiFi: ");
  Serial.println(WIFI_SSID);

  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD, 0, NULL, true);

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.println("WiFi connected!");

  Serial.print("ESP32 IP address: ");
  Serial.println(WiFi.localIP());
}

// =====================================
// MQTT RESPONSE HANDLER
// =====================================

void handleMQTTMessage(
  char* topic,
  byte* payload,
  unsigned int length
) {

  Serial.println();
  Serial.println("===== MQTT MESSAGE RECEIVED =====");

  Serial.print("Topic: ");
  Serial.println(topic);

  String message;

  for (unsigned int i = 0; i < length; i++) {
    message += (char)payload[i];
  }

  Serial.println("Message:");
  Serial.println(message);

  JsonDocument doc;

  DeserializationError error = deserializeJson(doc, message);

  if (error) {
    Serial.println("Invalid JSON response!");
    return;
  }

  const char* status = doc["status"] | "unknown";
  const char* action = doc["action"] | "unknown";
  const char* text = doc["message"] | "";

  Serial.print("Status: ");
  Serial.println(status);

  Serial.print("Action: ");
  Serial.println(action);

  Serial.print("Backend message: ");
  Serial.println(text);

  if (strcmp(status, "success") == 0) {

  if (strcmp(action, "entry") == 0) {
    successEntry();
  }
  else if (strcmp(action, "exit") == 0) {
    successExit();
  }

  }
  else {
    accessDenied();
  }

  if (doc["price"].is<float>()) {
    Serial.print("Price: ");
    Serial.println(doc["price"].as<float>(), 2);
  }

  Serial.println("=================================");
}

// =====================================
// MQTT CONNECTION
// =====================================

void connectMQTT() {

  while (!mqtt.connected()) {

    Serial.println("Connecting to MQTT broker...");

    bool connected;

    if (strlen(MQTT_USER) > 0) {

      connected = mqtt.connect(
        DEVICE_ID,
        MQTT_USER,
        MQTT_PASSWORD
      );

    } else {

      connected = mqtt.connect(DEVICE_ID);

    }

    if (connected) {

      Serial.println("MQTT connected!");

      mqtt.subscribe(RESPONSE_TOPIC);

      Serial.print("Subscribed to: ");
      Serial.println(RESPONSE_TOPIC);

    } else {

      Serial.print("MQTT connection failed. State: ");
      Serial.println(mqtt.state());

      delay(3000);
    }
  }
}

// =====================================
// CARD SCAN
// =====================================

void checkRFID() {

    // Check whether a new card is detected
    if (!rfid.PICC_IsNewCardPresent()) {
        return;
    }

    // Read the card UID
    if (!rfid.PICC_ReadCardSerial()) {
        return;
    }

    // Prevent scans too close together
    if (millis() - lastScanTime < SCAN_COOLDOWN) {
        rfid.PICC_HaltA();
        rfid.PCD_StopCrypto1();
        return;
    }

    String cardUID = "";

    for (byte i = 0; i < rfid.uid.size; i++) {

        if (rfid.uid.uidByte[i] < 0x10) {
            cardUID += "0";
        }

        cardUID += String(rfid.uid.uidByte[i], HEX);
    }

    cardUID.toUpperCase();

    Serial.println("RFID card detected!");
    Serial.println("UID: " + cardUID);

    // Send UID through your existing MQTT function
    publishCardScan(cardUID);

    lastScanTime = millis();

    // Stop communication with this card
    rfid.PICC_HaltA();
    rfid.PCD_StopCrypto1();
}

// =====================================
// PUBLISH CARD SCAN
// =====================================

void publishCardScan(String cardUID) {

  if (!mqtt.connected()) {
    Serial.println("MQTT disconnected. Scan not sent.");
    return;
  }

  JsonDocument doc;

  doc["device_id"] = DEVICE_ID;
  doc["card_uid"] = cardUID;
  doc["event"] = "scan";

  String payload;

  serializeJson(doc, payload);

  Serial.println();
  Serial.println("Publishing card scan...");

  Serial.println(payload);

  if (mqtt.publish(SCAN_TOPIC, payload.c_str())) {

    Serial.println("Message published successfully!");

  } else {

    Serial.println("Failed to publish message!");
  }
}

// =====================================
// SETUP
// =====================================

const int GREEN_LED_PIN = 25;
const int RED_LED_PIN = 26;
const int BUZZER_PIN = 27;

// =====================================
// LED AND BUZZER FEEDBACK
// =====================================

void successEntry() {
  Serial.println("ACCESS GRANTED - ENTRY");

  digitalWrite(GREEN_LED_PIN, HIGH);
  tone(BUZZER_PIN, 2000);
  delay(150);
  noTone(BUZZER_PIN);
  delay(100);
  tone(BUZZER_PIN, 2500);
  delay(150);
  noTone(BUZZER_PIN);
  digitalWrite(GREEN_LED_PIN, LOW);
}

void successExit() {
  Serial.println("ACCESS GRANTED - EXIT");

  digitalWrite(GREEN_LED_PIN, HIGH);
  tone(BUZZER_PIN, 2500);
  delay(300);
  noTone(BUZZER_PIN);
  digitalWrite(GREEN_LED_PIN, LOW);
}

void accessDenied() {
  Serial.println("ACCESS DENIED");

  digitalWrite(RED_LED_PIN, HIGH);
  tone(BUZZER_PIN, 500);
  delay(500);
  noTone(BUZZER_PIN);
  digitalWrite(RED_LED_PIN, LOW);
}

void setup() {

  Serial.begin(115200);

  delay(1000);

  Serial.println();
  Serial.println("=================================");
  Serial.println("    ESP32 RFID SYSTEM START");
  Serial.println("=================================");

  connectWiFi();

  mqtt.setServer(MQTT_SERVER, MQTT_PORT);
  mqtt.setCallback(handleMQTTMessage);

  mqtt.setBufferSize(512);

  connectMQTT();

  SPI.begin();
  rfid.PCD_Init();

  Serial.println("RC522 RFID reader initialized!");

  Serial.println();
  Serial.println("System ready!");
  Serial.println("Place an RFID card or key fob near the reader.");
}

// =====================================
// MAIN LOOP
// =====================================

void loop() {

  if (WiFi.status() != WL_CONNECTED) {
    connectWiFi();
  }

  if (!mqtt.connected()) {
    connectMQTT();
  }

  mqtt.loop();

  checkRFID();
}
