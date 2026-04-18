import subprocess
import random
import time
import math

ZABBIX_SERVER = "192.168.1.143"

VEHICLES = [
    {
        "host": "vehiculo-01",
        "base_lat": -22.5435,
        "base_lng": -44.0647,
        "fuel": round(random.uniform(40, 90), 1),
        "step": 0,
        "radius": 0.005,
        "speed": 0,
        "rpm": 800,
        "temp": 20
    },
    {
        "host": "vehiculo-02",
        "base_lat": -22.5500,
        "base_lng": -44.0700,
        "fuel": round(random.uniform(40, 90), 1),
        "step": 10,
        "radius": 0.008,
        "speed": 0,
        "rpm": 800,
        "temp": 20
    }
]

def send_value(host, key, value):
    cmd = [
        "zabbix_sender",
        "-z", ZABBIX_SERVER,
        "-s", host,
        "-k", key,
        "-o", str(value)
    ]
    result = subprocess.run(cmd, capture_output=True, text=True)
    print(f"  [{host}] {key}: {value} → {'OK' if 'processed: 1' in result.stdout else 'ERROR'}")

def simulate_gps(vehicle):
    lat = vehicle["base_lat"] + vehicle["radius"] * math.sin(vehicle["step"] * 0.1)
    lng = vehicle["base_lng"] + vehicle["radius"] * math.cos(vehicle["step"] * 0.1)
    return round(lat, 6), round(lng, 6)

def simulate_engine(vehicle):
    # Simula motor arrancando y calentando
    if vehicle["temp"] < 90:
        vehicle["temp"] = min(90, vehicle["temp"] + random.uniform(2, 5))
    else:
        vehicle["temp"] = round(random.uniform(87, 93), 1)

    # Simula velocidad variable
    vehicle["speed"] = round(random.uniform(0, 120), 1)

    # RPM correlacionado con velocidad
    if vehicle["speed"] < 10:
        vehicle["rpm"] = round(random.uniform(700, 1200), 0)
    elif vehicle["speed"] < 60:
        vehicle["rpm"] = round(random.uniform(1500, 2500), 0)
    else:
        vehicle["rpm"] = round(random.uniform(2500, 4000), 0)

    return vehicle["speed"], vehicle["rpm"], round(vehicle["temp"], 1)

print("Iniciando envío de datos a Zabbix...")
print(f"Servidor: {ZABBIX_SERVER} | Vehículos: {len(VEHICLES)}")
print("-" * 50)

while True:
    print(f"\n[{time.strftime('%H:%M:%S')}] Enviando datos:")
    for v in VEHICLES:
        # Calcular valores
        v["fuel"]   = max(5, v["fuel"] - round(random.uniform(0, 0.3), 1))
        range_km    = round(v["fuel"] * 4.2, 1)
        battery     = round(random.uniform(60, 95), 1)
        km_today    = round(v["step"] * 0.3, 1)
        lat, lng    = simulate_gps(v)
        speed, rpm, temp = simulate_engine(v)

        # Enviar todos los items
        send_value(v["host"], "vehicle.fuel",     v["fuel"])
        send_value(v["host"], "vehicle.range",    range_km)
        send_value(v["host"], "vehicle.battery",  battery)
        send_value(v["host"], "vehicle.km_today", km_today)
        send_value(v["host"], "vehicle.lat",      lat)
        send_value(v["host"], "vehicle.lng",      lng)
        send_value(v["host"], "vehicle.speed",    speed)
        send_value(v["host"], "vehicle.rpm",      rpm)
        send_value(v["host"], "vehicle.temp",     temp)

        v["step"] += 1

    print(f"Próximo envío en 10 segundos...")
    time.sleep(10)