import os
from pathlib import Path

# =========================
# ASTRALYX CONFIG
# =========================


def _read_env_file(path):
    values = {}

    env_path = Path(path)
    if not env_path.exists():
        return values

    for line in env_path.read_text(encoding="utf-8").splitlines():
        line = line.strip()

        if not line or line.startswith("#") or "=" not in line:
            continue

        key, value = line.split("=", 1)
        values[key.strip()] = value.strip().strip("'\"")

    return values


EVOLUTION_ENV = _read_env_file(
    os.getenv("EVOLUTION_ENV_PATH", r"C:\xampp\htdocs\evolution\.env")
)

# EVOLUTION API
API_URL = os.getenv(
    "EVOLUTION_API_URL",
    f"http://localhost:{EVOLUTION_ENV.get('SERVER_PORT', '8080')}"
)
INSTANCE = os.getenv("EVOLUTION_INSTANCE", "astralyx")
API_KEY = os.getenv(
    "EVOLUTION_API_KEY",
    EVOLUTION_ENV.get("AUTHENTICATION_API_KEY", "astralyxkey")
)

# MYSQL DATABASE
DB_CONFIG = {
    "host": os.getenv("DB_HOST", "localhost"),
    "user": os.getenv("DB_USER", "root"),
    "password": os.getenv("DB_PASSWORD", ""),
    "database": os.getenv("DB_NAME", "astralyx")
}

# SYSTEM SETTINGS
SLEEP_TIME = 5
