import json
import sys
from pathlib import Path

import requests

sys.path.append(str(Path(__file__).resolve().parents[1]))

from config import API_KEY, API_URL, INSTANCE


QR_FILE = Path(__file__).resolve().parents[1] / "whatsapp_qr.html"


def evolution_headers():
    return {
        "apikey": API_KEY,
        "Content-Type": "application/json",
    }


def evolution_request(method, path, **kwargs):
    url = f"{API_URL}{path}"

    try:
        response = requests.request(
            method,
            url,
            headers=evolution_headers(),
            timeout=30,
            **kwargs
        )
    except requests.exceptions.ConnectionError:
        print(f"EVOLUTION API NOT REACHABLE: {API_URL}")
        return 0, {"error": True, "message": "Evolution API is not reachable"}
    except requests.exceptions.Timeout:
        print(f"EVOLUTION API TIMEOUT: {API_URL}")
        return 0, {"error": True, "message": "Evolution API timeout"}

    print(f"EVOLUTION {method} {path}: {response.status_code}")

    try:
        data = response.json()
    except ValueError:
        data = {"raw": response.text}

    if response.status_code not in [200, 201]:
        print("EVOLUTION ERROR:", json.dumps(data, indent=2, ensure_ascii=False))

    return response.status_code, data


def get_instance():
    status_code, data = evolution_request(
        "GET",
        f"/instance/fetchInstances?instanceName={INSTANCE}"
    )

    if status_code not in [200, 201]:
        return None

    if isinstance(data, list):
        return data[0] if data else None

    return data


def create_instance():
    payload = {
        "instanceName": INSTANCE,
        "integration": "WHATSAPP-BAILEYS",
        "qrcode": True,
    }

    return evolution_request("POST", "/instance/create", json=payload)


def connect_instance():
    return evolution_request("GET", f"/instance/connect/{INSTANCE}")


def connection_state():
    status_code, data = evolution_request(
        "GET",
        f"/instance/connectionState/{INSTANCE}"
    )

    if status_code == 0:
        return "unreachable"

    if status_code not in [200, 201]:
        return None

    return data.get("instance", {}).get("state")


def extract_qr(data):
    if not isinstance(data, dict):
        return None

    qr = data.get("qrcode") or data
    if not isinstance(qr, dict):
        return None

    return qr.get("base64") or qr.get("code") or qr.get("pairingCode")


def save_qr(data):
    qr = extract_qr(data)

    if not qr:
        return None

    if qr.startswith("data:image"):
        content = f"""
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Astralyx WhatsApp QR</title>
</head>
<body>
    <h1>Escanea este QR con WhatsApp</h1>
    <img src="{qr}" alt="WhatsApp QR">
</body>
</html>
"""
    else:
        content = f"""
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Astralyx WhatsApp QR</title>
</head>
<body>
    <h1>Código de conexión</h1>
    <pre>{qr}</pre>
</body>
</html>
"""

    QR_FILE.write_text(content, encoding="utf-8")
    return QR_FILE


def ensure_instance_ready():
    print(f"\nCHECKING EVOLUTION INSTANCE: {INSTANCE}")

    state = connection_state()
    if state == "unreachable":
        print("Start Evolution API first, then run this command again.")
        return False

    if state == "open":
        print("WHATSAPP INSTANCE CONNECTED")
        return True

    instance = get_instance()

    if not instance:
        print("INSTANCE NOT FOUND, CREATING...")
        _, data = create_instance()
    else:
        print(f"INSTANCE FOUND, STATE: {state or 'unknown'}")
        _, data = connect_instance()

    qr_file = save_qr(data)

    if qr_file:
        print(f"SCAN QR FILE: {qr_file}")
    else:
        print("QR NOT FOUND IN EVOLUTION RESPONSE")

    print("WhatsApp is not connected yet. Scan the QR and run the worker again.")
    return False


if __name__ == "__main__":
    ensure_instance_ready()
