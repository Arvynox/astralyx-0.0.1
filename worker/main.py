<<<<<<< HEAD
from services.lead_service import get_leads
from automation.evolution import ensure_instance_ready
from automation.whatsapp import send_message
from database import get_connection


def mark_as_sent(lead_id):

    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute(
        """
        UPDATE leads
        SET status = 'sent'
        WHERE id = %s
        """,
        (lead_id,)
    )

    connection.commit()

    cursor.close()
    connection.close()


def mark_as_failed(lead_id):

    connection = get_connection()
    cursor = connection.cursor()

    cursor.execute(
        """
        UPDATE leads
        SET status = 'failed'
        WHERE id = %s
        """,
        (lead_id,)
    )

    connection.commit()

    cursor.close()
    connection.close()


def process_leads():

    if not ensure_instance_ready():
        return

    leads = get_leads()

    pending_leads = [
        lead for lead in leads
        if lead["status"] == "pending"
    ]

    print(f"\nPENDING LEADS: {len(pending_leads)}")

    for lead in pending_leads:

        success = send_message(
            lead["phone"],
            lead["name"]
        )

        if success:

            mark_as_sent(lead["id"])

            print(
                f"LEAD {lead['id']} MARKED AS SENT"
            )

        else:

            mark_as_failed(lead["id"])

            print(
                f"LEAD {lead['id']} MARKED AS FAILED"
            )


if __name__ == "__main__":
    process_leads()
=======
import pymysql
import schedule
import time

db = pymysql.connect(
    host="localhost",
    user="root",
    password="",
    database="astralyx"
)

def process_leads():

    cursor = db.cursor()

    sql = """
        SELECT id, name, phone
        FROM leads
        WHERE status = 'pending'
    """

    cursor.execute(sql)

    leads = cursor.fetchall()

    for lead in leads:

        lead_id = lead[0]
        name = lead[1]
        phone = lead[2]

        print(
            f"Processing: {name} - {phone}"
        )

        update_sql = """
            UPDATE leads
            SET status = 'sent'
            WHERE id = %s
        """

        cursor.execute(
            update_sql,
            (lead_id,)
        )

        db.commit()

schedule.every(5).seconds.do(
    process_leads
)

print("Worker running...")

while True:

    schedule.run_pending()

    time.sleep(1)
>>>>>>> 4700651a57685574aaae467e49d1485da9863917
