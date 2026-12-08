
from flask import Flask, request, jsonify
import mysql.connector
import os

app = Flask(__name__)


# ===== DATABASE CONNECTION =====
def get_db_connection():
    return mysql.connector.connect(
        host=os.getenv("DB_HOST", "localhost"),
        user=os.getenv("DB_USER", "root"),
        password=os.getenv("DB_PASS", ""),
        database=os.getenv("DB_NAME", "rail_madad")
    )


# ===== COMMON AI TEAM ASSIGNMENT =====
def analyze_complaint(text):
    text = str(text or "").lower()

    auto_team = "General Team"
    priority = "Low"
    sentiment = "Neutral"

    if "food" in text or "canteen" in text:
        auto_team = "Canteen Team"

    elif "ticket" in text or "tc" in text:
        auto_team = "TC Team"

    elif "safety" in text or "security" in text or "rpf" in text:
        auto_team = "RPF Team"

    elif any(word in text for word in ["electric", "fan", "light"]):
        auto_team = "Technician Team"

    if any(word in text for word in [
        "urgent", "emergency", "danger", "accident"
    ]):
        priority = "High"

    if any(word in text for word in ["bad", "poor", "angry", "worst"]):
        sentiment = "Negative"

    elif any(word in text for word in ["good", "thank", "excellent"]):
        sentiment = "Positive"

    return {
        "assigned_team": auto_team,
        "priority": priority,
        "sentiment": sentiment
    }


# ===== HEALTH CHECK =====
@app.route("/health", methods=["GET"])
def health():
    return jsonify({"status": "ok", "service": "Rail Madad AI"})


# ===== NODE BACKEND AI API =====
@app.route("/analyze", methods=["POST"])
def analyze():
    data = request.get_json(silent=True) or {}

    text = data.get("text", "")

    result = analyze_complaint(text)

    return jsonify(result)


# ===== EXISTING COMPLAINT SUBMISSION ROUTE =====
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

    # AI Team Assignment
    text = f"{complaint_details or ''} {description or ''} {title or ''}"

    result = analyze_complaint(text)
    auto_team = result["assigned_team"]

    conn = None
    cursor = None

    try:
        conn = get_db_connection()
        cursor = conn.cursor()

        sql = """
            INSERT INTO complaint1
            (
                train_no, train_name, pnr_no, mobile,
                passenger_name, complaint_details, user_id,
                category, title, description, assigned_team,
                status, created_at, updated_at
            )
            VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,
                    'Pending',NOW(),NOW())
        """

        values = (
            train_no, train_name, pnr_no, mobile,
            passenger_name, complaint_details, user_id,
            category, title, description, auto_team
        )

        cursor.execute(sql, values)
        conn.commit()

        return jsonify({
            "message": "Complaint submitted successfully!",
            "assigned_team": auto_team,
            "priority": result["priority"],
            "sentiment": result["sentiment"]
        }), 200

    except mysql.connector.Error as error:
        if conn:
            conn.rollback()

        return jsonify({
            "error": "Database error",
            "details": str(error)
        }), 500

    finally:
        if cursor:
            cursor.close()

        if conn and conn.is_connected():
            conn.close()


# ===== START FLASK SERVER =====
if __name__ == "__main__":
    app.run(
        host="0.0.0.0",
        port=int(os.environ.get("PORT", 5000)),
        debug=False
    )
