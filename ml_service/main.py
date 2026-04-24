from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
import psycopg2
import psycopg2.extras
from datetime import datetime

app = FastAPI(title="NexaCRM ML Service")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)

# ===== Config DB =====
DB_CONFIG = {
    "host": "db",
    "database": "nexacrm",      # ← بدّل باسم DB متاعك
    "user": "nexacrm_user",          # ← بدّل بـ user متاعك
    "password": "dbpass2024",  # ← بدّل بـ password متاعك
    "port": 5432
}

def get_db():
    return psycopg2.connect(**DB_CONFIG)

# ===== Health Check =====
@app.get("/")
def root():
    return {"status": "NexaCRM ML Service running ✅"}

# ===== Lead Scoring =====
@app.get("/score-leads")
def score_leads():
    try:
        conn = get_db()
        cur = conn.cursor(cursor_factory=psycopg2.extras.RealDictCursor)
        
        cur.execute("""
            SELECT 
                l.lead_id,
                l.lead_firstname,
                l.lead_lastname,
                l.lead_value,
                l.lead_source,
                l.lead_converted,
                EXTRACT(DAY FROM NOW() - l.lead_last_contacted) as days_no_contact,
                EXTRACT(DAY FROM NOW() - l.lead_created) as lead_age,
                COUNT(DISTINCT n.note_id) as notes_count,
                COUNT(DISTINCT e.event_id) as activity_count
            FROM leads l
            LEFT JOIN notes n 
                ON n.noteresource_type = 'lead' 
                AND n.noteresource_id = l.lead_id
            LEFT JOIN events e 
                ON e.eventresource_type = 'lead' 
                AND e.eventresource_id = l.lead_id
            WHERE l.lead_active_state = 'active'
              AND l.lead_converted = 'no'
            GROUP BY l.lead_id
            ORDER BY l.lead_value DESC NULLS LAST
            LIMIT 100
        """)
        
        leads = cur.fetchall()
        cur.close()
        conn.close()

        scored = []
        for lead in leads:
            score = 50
            reasons = []

            # Lead value
            value = float(lead['lead_value'] or 0)
            if value > 10000:
                score += 20
                reasons.append("Très haute valeur")
            elif value > 5000:
                score += 12
                reasons.append("Haute valeur")
            elif value > 1000:
                score += 5

            # Jours sans contact
            days = int(lead['days_no_contact'] or 999)
            if days > 30:
                score -= 25
                reasons.append(f"Inactif depuis {days} jours ⚠️")
            elif days > 14:
                score -= 10
                reasons.append(f"Pas de contact depuis {days} jours")
            elif days <= 3:
                score += 15
                reasons.append("Contact récent ✅")

            # Activité
            notes = int(lead['notes_count'] or 0)
            activity = int(lead['activity_count'] or 0)
            score += min(notes * 3, 15)
            score += min(activity * 2, 10)
            if notes > 0 or activity > 0:
                reasons.append(f"{notes} notes · {activity} activités")

            # Source
            source = (lead['lead_source'] or '').lower()
            if 'referral' in source or 'référence' in source:
                score += 15
                reasons.append("Source: référence 🔥")
            elif 'website' in source or 'web' in source:
                score += 5

            score = max(0, min(100, score))

            if score >= 70:
                label = "hot"
                emoji = "🔥"
            elif score >= 40:
                label = "warm"
                emoji = "🌡️"
            else:
                label = "cold"
                emoji = "🧊"

            scored.append({
                "lead_id": lead['lead_id'],
                "name": f"{lead['lead_firstname']} {lead['lead_lastname']}",
                "score": score,
                "label": label,
                "emoji": emoji,
                "reasons": reasons
            })

        # ترتيب من الأعلى للأدنى
        scored.sort(key=lambda x: x['score'], reverse=True)

        return {
            "success": True,
            "total": len(scored),
            "leads": scored
        }

    except Exception as e:
        return {"success": False, "error": str(e)}


# ===== Alertes Intelligentes =====
@app.get("/alerts")
def get_alerts():
    try:
        conn = get_db()
        cur = conn.cursor(cursor_factory=psycopg2.extras.RealDictCursor)
        alerts = []

        # 1. Factures overdue
        cur.execute("""
            SELECT 
                b.bill_invoiceid,
                b.bill_final_amount,
                b.bill_due_date,
                c.client_company_name,
                EXTRACT(DAY FROM NOW() - b.bill_due_date::timestamp) as days_overdue
            FROM invoices b
            JOIN clients c ON b.bill_clientid = c.client_id
            WHERE b.bill_status = 'overdue'
            ORDER BY days_overdue DESC
            LIMIT 10
        """)
        for inv in cur.fetchall():
            alerts.append({
                "type": "danger",
                "icon": "💸",
                "title": f"Facture en retard — {inv['client_company_name']}",
                "message": f"{int(inv['days_overdue'])} jours · {inv['bill_final_amount']} TND",
                "link": f"/admin/invoices/{inv['bill_invoiceid']}",
                "priority": 1
            })

        # 2. Leads sans contact depuis 14j
        cur.execute("""
            SELECT 
                lead_id, lead_firstname, lead_lastname, lead_value,
                EXTRACT(DAY FROM NOW() - lead_last_contacted) as days_silent
            FROM leads
            WHERE lead_active_state = 'active'
              AND lead_converted = 'no'
              AND lead_last_contacted IS NOT NULL
              AND EXTRACT(DAY FROM NOW() - lead_last_contacted) > 14
            ORDER BY lead_value DESC NULLS LAST
            LIMIT 5
        """)
        for lead in cur.fetchall():
            alerts.append({
                "type": "warning",
                "icon": "🧊",
                "title": f"Lead froid — {lead['lead_firstname']} {lead['lead_lastname']}",
                "message": f"{int(lead['days_silent'])} jours sans contact · {lead['lead_value'] or 0} TND",
                "link": f"/admin/leads/{lead['lead_id']}",
                "priority": 2
            })

        # 3. Clients inactifs +90j
        cur.execute("""
            SELECT 
                c.client_id,
                c.client_company_name,
                MAX(b.bill_date) as last_invoice,
                EXTRACT(DAY FROM NOW() - MAX(b.bill_date::timestamp)) as days_inactive,
                SUM(b.bill_final_amount) as total_revenue
            FROM clients c
            JOIN invoices b ON b.bill_clientid = c.client_id
            WHERE c.client_status = 'active'
              AND b.bill_status = 'paid'
            GROUP BY c.client_id, c.client_company_name
            HAVING EXTRACT(DAY FROM NOW() - MAX(b.bill_date::timestamp)) > 90
            ORDER BY total_revenue DESC
            LIMIT 5
        """)
        for client in cur.fetchall():
            alerts.append({
                "type": "info",
                "icon": "😴",
                "title": f"Client inactif — {client['client_company_name']}",
                "message": f"{int(client['days_inactive'])} jours sans facture · CA: {client['total_revenue']} TND",
                "link": f"/admin/clients/{client['client_id']}",
                "priority": 3
            })

        cur.close()
        conn.close()

        alerts.sort(key=lambda x: x['priority'])
        return {"success": True, "total": len(alerts), "alerts": alerts}

    except Exception as e:
        return {"success": False, "error": str(e)}
