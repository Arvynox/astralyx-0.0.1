import requests
from config import API_URL, INSTANCE
from automation.evolution import evolution_headers


def format_phone(phone):
    """
    Limpia el número para Evolution API
    """
    return ''.join(filter(str.isdigit, phone))


def send_message(phone, name, message=None):

    clean_phone = format_phone(phone)

    print(f"\nSENDING TO EVOLUTION → {name} | {clean_phone}")

    url = f"{API_URL}/message/sendText/{INSTANCE}"

    headers = evolution_headers()

    text_message = (
        message
        if message
        else f"Hola {name}, te contactamos desde Astralyx."
    )

    payload = {
        "number": clean_phone,
        "text": text_message
    }

    try:

        response = requests.post(
            url,
            json=payload,
            headers=headers,
            timeout=15
        )

        print("STATUS CODE:", response.status_code)
        print("RAW RESPONSE:", response.text)

        if response.status_code not in [200, 201]:
            print("EVOLUTION HTTP ERROR")
            return False

        data = response.json()

        if "key" in data or "status" in data:
            print("MESSAGE SENT SUCCESS")
            return True

        print("UNKNOWN EVOLUTION RESPONSE")
        return False

    except requests.exceptions.Timeout:
        print("EVOLUTION TIMEOUT")
        return False

    except requests.exceptions.ConnectionError:
        print("EVOLUTION CONNECTION ERROR")
        return False

    except Exception as e:
        print("WHATSAPP EXCEPTION:", str(e))
        return False
