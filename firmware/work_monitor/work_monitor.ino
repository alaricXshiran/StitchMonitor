#include <WiFi.h>
#include <HTTPClient.h>
#include "DHT.h"
#define DHT11PIN 13

DHT dht(DHT11PIN, DHT11);

const char* ssid = "YOUR_WIFI_NAME";         // change to your WiFi name
const char* password = "YOUR_WIFI_PASSWORD"; // change to your WiFi password
const char* unitid = "UNIT1";
String IPString = "192.168.1.100";           // IP address of the PC running XAMPP

int IR = 15;
bool isIRGreen = false;
int cS = 1;
int pS = 1;

// the setup routine runs once when you press reset:
void setup() {
  // initialize serial communication at 9600 bits per second:
  Serial.begin(115200);
  /* Start the DHT11 Sensor */
  dht.begin();

  delay(4000);
  WiFi.begin(ssid, password);
  // make the pushbutton's pin an input:
  pinMode(IR, INPUT);

  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.println("Connecting to WiFi..");
  }

  Serial.println("Connected to the WiFi network");
}

void loop() {

  sendtemp();

  int IRState = digitalRead(IR);
  pS = cS;
  cS = IRState;
  if (pS != cS) {
    sendWebRequest(IRState);
  }
}





void sendWebRequest(int x) {
  Serial.println(x);
  String statusString = "OFF";

  if (x == 0) {
    statusString = "ON";
  }

  if ((WiFi.status() == WL_CONNECTED)) {  //Check the current connection status

    HTTPClient http;

    http.begin("http://" + IPString + "/IOT/iotindex.php?status=" + statusString + "&unitid=" + unitid);  //Specify the URL
    int httpCode = http.GET();                                                                            //Make the request

    if (httpCode > 0) {  //Check for the returning code

      String payload = http.getString();
      Serial.println(httpCode);
      Serial.println(payload);
      http.end();  //Free the resources
    }

    else {
      Serial.println("Error on HTTP request");
      http.end();  //Free the resources
    }
  }
}









void sendtemp() {
  delay(1000);
  float humi = dht.readHumidity();
  float temp = dht.readTemperature();
  if ((WiFi.status() == WL_CONNECTED)) {  //Check the current connection status

    HTTPClient http;

    http.begin("http://" + IPString + "/IOT/temper.php?status=" + temp + "&unitid=" + humi);  //Specify the URL
    int httpCode = http.GET();                                                                //Make the request

    if (httpCode > 0) {  //Check for the returning code

      String payload = http.getString();
      Serial.println(httpCode);
      Serial.println(payload);
      http.end();  //Free the resources
    }

    else {
      Serial.println("Error on HTTP request");
      http.end();  //Free the resources
    }
  }
}
