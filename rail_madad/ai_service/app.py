from flask import Flask, request, jsonify
import mysql.connector

app = Flask(__name__)

# ✅ Database connect
def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",        # XAMPP ka default password khali hota hai
        database="rail_madad"
    )

# ✅ Complaint submit route
@app.route("/submit-complaint", methods=["POST"])
def submit_complaint():
    train_no = request.form.get("train_no")
    train_name = request.form.get("train_name")
    pnr_no = request.form.get("pnr_no")
    mobile = request.form.get("mobile")
    passenger_name = request.form.get("passenger_name")
    complaint_details = request.form.get("complaint_details")
    user_id = request.form.get("user_id")
    category = request.form.get("category")
    title = request.form.get("title")
    description = request.form.get("description")

    # ===== AI Auto Team Assignment =====
    text = f"{complaint_details} {description} {title}".lower()
    auto_team = "General Team"
    if "food" in text or "canteen" in text:
        auto_team = "Canteen Team"
    elif "ticket" in text or "tc" in text:
        auto_team = "TC Team"
    elif "safety" in text or "security" in text or "rpf" in text:
        auto_team = "RPF Team"
    elif "electric" in text or "fan" in text or "light" in text:
        auto_team = "Technician Team"
    elif "" in text:
        auto_team = "General Team"

    # ===== DB Insert =====
    conn = get_db_connection()
    cursor = conn.cursor()
    sql = """
        INSERT INTO complaint1
        (train_no, train_name, pnr_no, mobile, passenger_name, complaint_details, 
        user_id, category, title, description, assigned_team, status, created_at, updated_at)
        VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,'Pending',NOW(),NOW())
    """
    values = (train_no, train_name, pnr_no, mobile, passenger_name,
              complaint_details, user_id, category, title, description, auto_team)

    cursor.execute(sql, values)
    conn.commit()
    cursor.close()
    conn.close()

    return jsonify({"message": "✅ Complaint submitted successfully!", "assigned_team": auto_team})

if __name__ == "__main_":
    app.run(debug=True)