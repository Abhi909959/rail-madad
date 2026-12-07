// server.js
// npm i express multer axios mysql2 path
const express = require('express');
const multer = require('multer');
const path = require('path');
const axios = require('axios');
const mysql = require('mysql2/promise');

const app = express();
const PORT = process.env.PORT || 3000;

// --- Middleware
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Static uploads (optional)
app.use('/uploads', express.static(path.join(__dirname, 'uploads')));

// Multer storage (stores file under ./uploads/)
const storage = multer.diskStorage({
    destination: (_req, _file, cb) => cb(null, path.join(__dirname, 'uploads')),
    filename: (_req, file, cb) => {
        // simple unique-ish name
        const safe = file.originalname.replace(/\s+/g, '_');
        cb(null, `${Date.now()}_${safe}`);
    }
});
const upload = multer({ storage });

// --- DB config (adjust for your env)
const dbConfig = {
    host: process.env.DB_HOST || '127.0.0.1',
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASS || '',
    database: process.env.DB_NAME || 'your_db_name',
    // Optional: increase timeouts if needed
    // waitForConnections: true, connectionLimit: 10, queueLimit: 0,
};

// Example complaint creation route
app.post('/complaints', upload.single('image'), async(req, res) => {
    try {
        // Expecting these fields in req.body (adjust names to your frontend)
        const {
            train_no = null,
                train_name = null,
                pnr_no = null,
                mobile = null,
                passenger_name = null,
                complaint_details = '',
                user_id = null,
                category = null,
                title = '',
                description = ''
        } = req.body;

        // Optional image path (for DB)
        const imageFilename = req.file ? path.basename(req.file.path) : null;
        const imageDbPath = imageFilename ? `uploads/${imageFilename}` : null;

        // Build text payload for AI
        const combinedText = [title, description, complaint_details]
            .filter(Boolean)
            .join('\n');

        // Call AI (Flask)
        let aiResult = null;
        try {
            const aiResp = await axios.post(
                'http://127.0.0.1:5000/analyze', {
                    text: combinedText
                }, { timeout: 20000 }
            );
            aiResult = (aiResp && aiResp.data) ? aiResp.data : null;

        } catch (e) {
            console.warn(
                'AI service error or not running:',
                (e && e.message) ? e.message : e
            );
        }



        // Defaults
        let assigned_team = 'General Service Team';
        let priority = 'Low';
        let sentiment = 'Neutral';

        // Prefer AI outputs when available
        if (aiResult && (aiResult.assigned_team || aiResult.team)) {
            assigned_team = aiResult.assigned_team || aiResult.team || assigned_team;
            priority = aiResult.priority || priority;
            sentiment = aiResult.sentiment || sentiment;
        } else {
            // Fallback keyword rules
            const text = combinedText.toLowerCase();
            if (text.includes('food') || text.includes('canteen')) {
                assigned_team = 'Canteen Team';
            } else if (text.includes('ticket') || text.includes('pnr') || text.includes('tc')) {
                assigned_team = 'TC Team';
            } else if (text.includes('safety') || text.includes('security') || text.includes('rpf')) {
                assigned_team = 'RPF Team';
            } else if (
                text.includes('electric') ||
                text.includes('fan') ||
                text.includes('light') ||
                text.includes('ac') ||
                text.includes('broken')
            ) {
                assigned_team = 'Technician Team';
            }
        }

        // Insert into DB
        const conn = await mysql.createConnection(dbConfig);
        try {
            const insertSQL = `
        INSERT INTO complaint1
          (train_no, train_name, pnr_no, mobile, passenger_name,
           complaint_details, user_id, category, title, description,
           image_path, assigned_team, status, created_at, updated_at)
        VALUES
          (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW(), NOW())
      `;

            const params = [
                train_no,
                train_name,
                pnr_no,
                mobile,
                passenger_name,
                complaint_details,
                user_id || null,
                category,
                title,
                description,
                imageDbPath,
                assigned_team
            ];

            await conn.execute(insertSQL, params);
        } finally {
            await conn.end();
        }

        // Response
        return res.json({ success: true, assigned_team, priority, sentiment });
    } catch (err) {
        console.error('Server error:', err);
        return res.status(500).json({ success: false, message: err.message });
    }
});

// Health check
app.get('/health', (_req, res) => res.json({ status: 'ok' }));

app.listen(PORT, () => {
    console.log(`Node backend running at http://127.0.0.1:${PORT}`);
});