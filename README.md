<!-- README for StitchMonitor: shown on the repo's GitHub page -->
# StitchMonitor – IoT Work Monitoring for Sewing Machines

An IoT system that measures how long a sewing machine is actually running, so garment factories can track production efficiency without timing operators by hand.

An ESP32 fitted to the machine detects when the pedal is pressed and reports each start and stop to a PHP backend over WiFi. The events are stored in MySQL, and a web dashboard shows the full event log and total working time for any selected day. A DHT11 sensor also reports live temperature and humidity from the work area.

> Built in 2023 as a university group project (six members). I led the group and did most of the development work, including the ESP32 firmware integration and the database.

## How it works

```
[IR sensor on pedal] ──┐
                       ├─► ESP32 ──WiFi / HTTP GET──► PHP (XAMPP) ──► MySQL ──► Web dashboard
[DHT11 temp/humidity] ─┘
```

1. The IR proximity sensor watches the pedal. When its state changes, the ESP32 sends `ON` or `OFF` with the unit ID to `iotindex.php`, which saves it with a timestamp.
2. About once a second, the ESP32 sends the temperature and humidity to `temper.php`, which keeps the latest reading.
3. `main.php` is the dashboard. Pick a date to see the total working time for that day (`loaddata.php`) and every ON/OFF event (`loaddatafull.php`). The temperature and humidity refresh every second (`showtemp.php`).

## Hardware

| Part                    | Purpose                              | ESP32 pin |
| ----------------------- | ------------------------------------ | --------- |
| ESP32 Dev Module        | Reads the sensors, sends data over WiFi | –      |
| IR proximity sensor     | Detects when the pedal is pressed    | GPIO 15   |
| DHT11                   | Temperature and humidity             | GPIO 13   |

Both sensors are powered from the ESP32's 3.3V and GND pins.

## Tech stack

- **Firmware:** ESP32, Arduino (C++), `WiFi`, `HTTPClient`, DHT sensor library
- **Backend:** PHP with mysqli
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, Bootstrap 4, JavaScript (XMLHttpRequest)
- **Local server:** XAMPP (Apache + MariaDB + phpMyAdmin)

## Project structure

```
StitchMonitor/
├── firmware/work_monitor/   ESP32 sketch (work_monitor.ino)
├── web/                     PHP endpoints and the dashboard (main.php)
├── database/                worktime.sql: tables and sample data
└── docs/screenshots/        phpMyAdmin screenshots
```

## Setup

**1. Database and web app**
1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. In phpMyAdmin (http://localhost/phpmyadmin), create a database called `worktime` and import `database/worktime.sql`.
3. Copy the `web` folder into `C:\xampp\htdocs\` and rename it to **`IOT`**. The firmware and dashboard expect this path.
4. Open http://localhost/IOT/main.php.

**2. ESP32**
1. Open `firmware/work_monitor/work_monitor.ino` in the Arduino IDE, with ESP32 board support and the DHT sensor library installed.
2. Set `ssid` and `password` to your WiFi details, and `IPString` to the IP address of the PC running XAMPP (run `ipconfig` to find it).
3. Upload to the ESP32 and open the Serial Monitor at 115200 baud. Each request prints `200` and `DONE` when it reaches the server.

The ESP32 and the PC must be on the same network.

## Screenshots

| Work log in the database | Temperature table |
| --- | --- |
| ![Work log](docs/screenshots/phpmyadmin-work-logs.png) | ![Temperature](docs/screenshots/phpmyadmin-temp-table.png) |

## Known limitations

This is a prototype, and these are the improvements I'd make next:

- **Working time is overstated.** The daily total currently counts all the time between the first and last event, including periods when the machine was off. It should add up only the ON→OFF intervals.
- **SQL injection.** The PHP endpoints put request values straight into SQL. They should use prepared statements and validate input.
- **No authentication.** Anyone on the network can send data or view the dashboard.
- **Single unit.** The dashboard assumes one machine (`UNIT1`). Supporting a whole factory floor needs a filter or summary per unit.
- **Temperature is stored as text,** in one row that gets overwritten, so there's no history.

## License

Released under the [MIT License](LICENSE).

## Author

**Alaric Shiran**: [Portfolio](https://alaricxshiran.github.io/) · [GitHub](https://github.com/alaricXshiran)
