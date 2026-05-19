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
