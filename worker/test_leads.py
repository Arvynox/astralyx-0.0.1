from services.lead_service import add_lead, get_leads

# insertar lead
add_lead("Brayan", "999888777")

# ver leads
leads = get_leads()

for lead in leads:
    print(lead)