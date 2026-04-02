# Plankton | Intelligent Selection System for inVision U

![Banner](https://img.shields.io/badge/Hackathon-Decentrathon%205.0-blue?style=for-the-badge)
![Track](https://img.shields.io/badge/Track-AI%20inDrive-orange?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-Prototype-green?style=for-the-badge)

**Plankton** is a specialized AI-driven decision support system developed for the **inVision U** admissions committee. Created during the **Decentrathon 5.0** hackathon (Track: AI inDrive), it addresses the challenge of identifying "true agents of change" among thousands of applicants.

## 🌐 Live Demo

The system is deployed and available for testing at:
**[https://plankton.free.nf/](https://plankton.free.nf/)**

## 🎯 The Vision

InVision U seeks leaders, entrepreneurs, and creators. Traditional screening methods often fail to see the *person* behind the *application*. **Plankton** bridges this gap by using advanced NLP and the Gemini API to analyze potential, not just formal achievements.

## 🚀 Key Features

### 1. 🧠 Intelligent Scoring & Ranking
Instead of simple keyword matching, the system evaluates:
- **Leadership Potential:** Can this candidate drive change?
- **Trajectory of Growth:** Analysis of "yesterday vs. today" to predict future performance.
- **Social Impact:** Alignment with inDrive's mission of challenging injustice.

### 2. 🕵️ GPT / AI Detection
A critical requirement of the TZ. Plankton analyzes linguistic fingerprints to detect if an essay was authored by an LLM (e.g., ChatGPT). It looks for "too-perfect" structures and lack of personal friction.

### 3. �️ Explainable AI (XAI)
In adherence to ethical guidelines, Plankton is **not a black box**.
- Each score is accompanied by a **Clinical Report**.
- Transparent analysis logs show the system's reasoning for each metric.
- Final decisions remain strictly with the **Human Committee** (Human-in-the-loop).

### 4. 📈 Multi-modal Dashboard
A high-performance "Brutalist" interface for the admissions team, providing:
- Real-time candidate filtering and status updates.
- Visual breakdown of scores and authenticity reports.
- Mobile-first PWA experience for evaluation on the go.

## 🛠️ Technology Stack

- **Core:** PHP 8.1+ & MySQL
- **AI Core:** Google Gemini 1.5 Flash (LLM for deep analysis)
- **Frontend:** Vanilla JavaScript (ES6+), Modern CSS (Zero-framework, high speed)
- **PWA:** Service Workers for offline-ready administrative access

## 📁 Project Structure

```text
plankton/
├── admin_panel.php      # Main high-density admin dashboard
├── api.php              # Central API (Scoring & Ranking engine)
├── dashboard.php        # Candidate dashboard
├── index.php            # Landing page
├── login.php            # Login page
├── register.php         # Registration page
├── includes/
│   ├── gemini.php       # AI Control Logic (Prompt engineering & analysis)
│   ├── auth.php         # RBAC (Admin/User permissions)
│   └── db.php           # Database connection & persistence
├── templates/           # Reusable UI components (Sidebars, Headers)
├── assets/              # Minimalistic high-speed assets (CSS, JS)
├── database.sql         # Database schema
├── manifest.json        # PWA manifest
└── README.md            # This documentation
```

## ⚙️ Installation & Launch

1. **Setup Database:**
   - Import `database.sql` into local MySQL/MariaDB.
2. **Environment Config:**
   - Configure `includes/db.php` with your database credentials.
   - Insert your Google Gemini API Key in `includes/gemini.php`.
3. **Run:**
   - Deploy to any PHP-ready server (Apache/Nginx).
   - Access `index.php` for the landing page or `login.php` for admin access.

## ⚖️ Ethics & Constraints (TZ Compliance)

- **Human-in-the-Loop:** The system only *recommends* a status (shortlisted/rejected). The actual status update requires a manual action from an administrator.
- **No Bias:** The model is explicitly instructed to ignore demographic/socio-economic markers and focus on trajectory and potential.
- **Data Privacy:** Personal data is handled according to the TZ requirements, with no external scraping of social networks.

## 📊 Evaluation Metrics

Aligned with the Decentrathon 5.0 criteria:
- **Fairness & Explainability:** 100% transparency through the XAI report module.
- **UX/Demo:** Mobile-first, responsive, and performance-optimized.
- **Reliability:** Validated against sample data provided in `database.sql`.

---
*Developed for Decentrathon 5.0 | Track: AI inDrive*
