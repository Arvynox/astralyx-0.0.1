from database import get_connection

def add_lead(name, phone):
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute(
        "INSERT INTO leads (name, phone, status) VALUES (%s, %s, %s)",
        (name, phone, "pending")
    )

    conn.commit()
    conn.close()
    return True


def get_leads():
    conn = get_connection()
    cursor = conn.cursor()

    cursor.execute("SELECT * FROM leads ORDER BY id DESC")
    data = cursor.fetchall()

    conn.close()
    return data
