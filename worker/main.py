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