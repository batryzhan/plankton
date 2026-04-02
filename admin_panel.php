<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
checkAdmin();

try {
    $stmt = $pdo->query("SELECT * FROM candidates ORDER BY score DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $candidates = [];
    foreach ($rows as $row) {
        $row['xai'] = json_decode($row['xai'] ?? '[]', true);
        $candidates[] = $row;
    }
} catch (PDOException $e) {
    die("<h1>Database Error</h1><p>Please run <a href='fix_database.php'>fix_database.php</a> first.</p><p>Error: " . $e->getMessage() . "</p>");
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plankton Core | inVision U Selection</title>
    <link rel="stylesheet" href="assets/css/admin_panel.css">
    <link rel="stylesheet" href="assets/css/mobile_app.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#111111">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <script>
        // Pass PHP data to JS before the script loads
        const candidates = <?php echo json_encode($candidates); ?>;
        const currentUserName = "<?php echo $_SESSION['user_name'] ?? 'Admin'; ?>";
    </script>
</head>

<body>

    <div id="toast"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="logo-section">
            PLANKTON
        </div>

        <nav class="nav-group">
            <button class="nav-btn active" onclick="switchView('candidates', this)">
                <svg viewBox="0 0 24 24">
                    <path
                        d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                </svg>
                Кандидаты
            </button>
            <button class="nav-btn" onclick="switchView('pipeline', this)">
                <svg viewBox="0 0 24 24">
                    <polyline points="23 4 23 10 17 10" />
                    <path d="M20.49 15a9 9 0 11-2.12-9.36L23 10" />
                </svg>
                Воронка
            </button>
            <button class="nav-btn" onclick="switchView('analytics', this)">
                <svg viewBox="0 0 24 24">
                    <line x1="18" y1="20" x2="18" y2="10" />
                    <line x1="12" y1="20" x2="12" y2="4" />
                    <line x1="6" y1="20" x2="6" y2="14" />
                </svg>
                Аналитика
            </button>
            <button class="nav-btn" onclick="switchView('settings', this)">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3" />
                    <path
                        d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
                </svg>
                Настройки
            </button>
        </nav>

        <div class="intake-widget">
            <div class="intake-label">Intake 2026 Progress</div>
            <div class="intake-bar-track">
                <div class="intake-bar-fill"></div>
            </div>
            <div class="intake-meta">
                <span>65% Full</span>
                <span>14D Left</span>
            </div>
        </div>
        
        <div class="sidebar-user">
            <div class="sidebar-av">
                <?php
                $words = explode(" ", $_SESSION['user_name'] ?? "Admin User");
                $initials = (isset($words[0][0]) ? $words[0][0] : "") . (isset($words[1][0]) ? $words[1][0] : "");
                echo strtoupper($initials);
                ?>
            </div>
            <div>
                <div class="sidebar-name">
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>
                </div>
                <div class="sidebar-role">Head of Admissions</div>
            </div>
        </div>

        <a href="logout.php" class="sidebar-logout">
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
            </svg>
            Выйти
        </a>

        <div class="processed-count" id="processedCount">Processed: 0/0</div>
    </aside>

    <!-- ===== MAIN ===== -->
    <main>
        <header>
            <div class="search-box">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input type="text" placeholder="Search by name, city or score..." id="searchInput"
                    oninput="filterList()">
            </div>
            <div class="header-brand">inVision U | 2026 INTAKE</div>
        </header>

        <!-- ===== CANDIDATES VIEW ===== -->
        <div id="candidatesView" class="view-content active active-grid" style="display:grid;">
            <div class="list-panel" id="candidateList"></div>
            <div class="detail-panel" id="detailPanel">
                <div id="detailContent">
                    <div class="detail-header">
                        <h1 id="detName">Выберите кандидата</h1>
                        <p id="detMeta"
                            style="margin-top:8px; font-weight:600; color:var(--gray-medium); font-size:14px;">---</p>
                    </div>
                    <div class="score-banner" id="detScore">Score: --</div>
                    <div class="stats-grid-c">
                        <div class="stat-card-c">
                            <span class="stat-lbl-c">Growth Trajectory</span>
                            <div class="stat-val-c" id="detTraj">--</div>
                        </div>
                        <div class="stat-card-c">
                            <span class="stat-lbl-c">Authenticity</span>
                            <div class="stat-val-c" id="detAuth">--</div>
                        </div>
                        <div class="stat-card-c">
                            <span class="stat-lbl-c">Social Impact</span>
                            <div class="stat-val-c" id="detImpact">--</div>
                        </div>
                    </div>
                    <div class="essay-box">
                        <span class="stat-lbl-c">Candidate Essay (Analysis)</span>
                        <div class="gpt-warning" id="gptWarn">⚠️ HIGH GPT PROBABILITY DETECTED</div>
                        <p class="essay-text" id="detEssay">---</p>
                    </div>
                    <div class="xai-box" id="detXAI">// AI Transparency Logs...</div>
                    <div class="actions">
                        <button class="btn-act btn-white mobile-only" onclick="closeDetail()"
                            style="margin-bottom:10px;">← Back to List</button>
                        <button class="btn-act btn-green" onclick="updateStatus('shortlisted')">✓ Approve for
                            Interview</button>
                        <button class="btn-act btn-white" onclick="updateStatus('rejected')">✕ Move to Archive</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== PIPELINE VIEW ===== -->
        <div id="pipelineView" class="view-content" style="display:none;">
            <div class="page-pad">
                <h1 class="super-title">Воронка Отбора</h1>
                <div class="sub-title">LIVE PIPELINE — STATUS REFLECTS REAL-TIME DATABASE</div>
                <div class="pipeline-wrapper" id="pipelineBoard"></div>
            </div>
        </div>

        <!-- ===== ANALYTICS VIEW ===== -->
        <div id="analyticsView" class="view-content" style="display:none;">
            <div class="page-pad">
                <h1 class="super-title">Аналитика Отбора</h1>
                <div class="sub-title">REAL-TIME DATA PROCESSING V2.5</div>

                <!-- KPI BOXES -->
                <div class="an-kpi">
                    <div class="an-card lime">
                        <div class="an-card-head">Total Candidates</div>
                        <div class="an-kpi-val" id="anTotal">--</div>
                        <div class="an-kpi-sub">↑ 12% vs last batch</div>
                    </div>
                    <div class="an-card">
                        <div class="an-card-head">Shortlisted</div>
                        <div class="an-kpi-val" id="anShort">--</div>
                        <div class="an-kpi-sub">Target: 40 candidates</div>
                    </div>
                    <div class="an-card">
                        <div class="an-card-head">Avg AI Score</div>
                        <div class="an-kpi-val" id="anAvg">--</div>
                        <div class="an-kpi-sub">Threshold: 7.0</div>
                    </div>
                    <div class="an-card">
                        <div class="an-card-head">GPT Flags</div>
                        <div class="an-kpi-val" id="anGPT">--</div>
                        <div class="an-kpi-sub" style="color:var(--danger)">Potential generic content</div>
                    </div>
                </div>

                <!-- GRID BODY -->
                <div class="an-body">
                    <div class="an-col">
                        <!-- SCORE DYNAMICS -->
                        <div class="an-card">
                            <div class="an-line-head">
                                <div class="an-card-head" style="margin-bottom:0">Score Dynamics</div>
                                <div class="an-avg-val">7.84 <small class="t-green" style="font-size:14px">+0.2</small>
                                </div>
                            </div>
                            <div class="an-line-svg-wrap">
                                <svg viewBox="0 0 400 100" preserveAspectRatio="none">
                                    <polyline points="0,80 80,60 160,95 240,70 320,80 400,50" fill="none"
                                        stroke="var(--lime)" stroke-width="4" />
                                </svg>
                            </div>
                            <div class="an-line-labels">
                                <span>01 MAR</span>
                                <span>15 MAR</span>
                                <span>28 MAR</span>
                            </div>
                        </div>

                        <!-- AGE DISTRIBUTION -->
                        <div class="an-card">
                            <div class="an-card-head">Age Distribution</div>
                            <div class="an-bars" id="ageBars"></div>
                            <div class="an-bar-labels">
                                <span>18-20</span>
                                <span>21-23</span>
                                <span>24-26</span>
                                <span>27+</span>
                            </div>
                        </div>
                    </div>

                    <div class="an-col">
                        <!-- STATUS BREAKDOWN -->
                        <div class="an-card">
                            <div class="an-card-head">Status Breakdown</div>
                            <div class="an-pie-wrap">
                                <div class="an-pie" id="statusPie">
                                    <div class="an-pie-inner">--%</div>
                                </div>
                                <div class="an-pie-legend">
                                    <div><span class="an-dot" style="background:var(--lime)"></span> SHORTLIST</div>
                                    <div><span class="an-dot" style="background:var(--danger)"></span> REJECTED</div>
                                    <div><span class="an-dot" style="background:var(--gray-light)"></span> PENDING</div>
                                </div>
                            </div>
                        </div>

                        <!-- TOP REGIONS -->
                        <div class="an-card">
                            <div class="an-card-head">Top Regions</div>
                            <div id="geoList"></div>
                        </div>
                    </div>

                    <div class="an-col">
                        <!-- DETAILED SCORECARD -->
                        <div class="an-card" style="flex:1">
                            <div class="an-card-head">Candidate High-Fidelity Scorecard</div>
                            <div class="an-table-wrap">
                                <table class="an-table">
                                    <thead>
                                        <tr>
                                            <th>Candidate</th>
                                            <th>Score</th>
                                            <th>Trajectory</th>
                                            <th>GPT</th>
                                            <th>Impact</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="scorecardBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== SETTINGS VIEW ===== -->
        <div id="settingsView" class="view-content" style="display:none;">
            <div class="page-pad">
                <h1 class="super-title">Системные Настройки</h1>
                <div class="sub-title">CORE CONFIGURATION & TEAM ACCESS · SECURITY V2.0</div>

                <div class="s-grid">
                    <!-- LEFT COLUMN -->
                    <div>
                        <!-- TEAM MEMBERS -->
                        <div class="s-section">
                            <div class="s-section-header">▸ Team Members</div>
                            <div class="s-section-body">
                                <div class="team-row">
                                    <div class="team-info">
                                        <div class="team-av">
                                            <?php echo strtoupper($initials); ?>
                                        </div>
                                        <div>
                                            <div class="team-name">
                                                <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?> (Вы)
                                            </div>
                                            <div class="team-role">Head of Admissions</div>
                                        </div>
                                    </div>
                                    <div class="role-badge">ADMIN</div>
                                </div>
                                <!-- Team Members loaded from DB -->
                                <button class="add-btn">+ ADD NEW MEMBER</button>
                            </div>
                        </div>

                        <!-- SECURITY STATUS -->
                        <div class="s-section" style="margin-top:24px;">
                            <div class="s-section-header">▸ Security Status</div>
                            <div class="s-section-body">
                                <div class="security-card">
                                    <div class="security-icon">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        </svg>
                                    </div>
                                    <div class="security-info">
                                        <div class="security-title">Session Security</div>
                                        <div class="security-desc">2-Factor Auth Active</div>
                                    </div>
                                    <div class="security-status security-ok">● ACTIVE</div>
                                </div>
                                <div class="security-card">
                                    <div class="security-icon">
                                        <svg viewBox="0 0 24 24">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                            <path d="M7 11V7a5 5 0 0110 0v4" />
                                        </svg>
                                    </div>
                                    <div class="security-info">
                                        <div class="security-title">Data Encryption</div>
                                        <div class="security-desc">AES-256 End-to-End</div>
                                    </div>
                                    <div class="security-status security-ok">● ACTIVE</div>
                                </div>
                                <div class="security-card">
                                    <div class="security-icon">
                                        <svg viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                    </div>
                                    <div class="security-info">
                                        <div class="security-title">Audit Log</div>
                                        <div class="security-desc">Last export: 14 days ago</div>
                                    </div>
                                    <div class="security-status security-warn">● OVERDUE</div>
                                </div>
                                <a href="logout.php" class="logout-btn-settings">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                                    </svg>
                                    Sign Out of System
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div>
                        <!-- AI ENGINE THRESHOLDS -->
                        <div class="s-section">
                            <div class="s-section-header">▸ AI Engine Thresholds</div>
                            <div class="s-section-body">
                                <div class="ai-threshold-item">
                                    <div class="slider-head">
                                        <span>Target Admission Score</span>
                                        <span class="t-val" id="tval1">75%</span>
                                    </div>
                                    <input type="range" class="range-slider" value="75"
                                        oninput="updateSlider(this, 'tval1')">
                                </div>
                                <div class="ai-threshold-item">
                                    <div class="slider-head">
                                        <span>Min Authenticity Req.</span>
                                        <span class="t-val" id="tval2">50%</span>
                                    </div>
                                    <input type="range" class="range-slider" value="50"
                                        oninput="updateSlider(this, 'tval2')">
                                </div>
                            </div>
                        </div>

                        <!-- AUTOMATION RULES -->
                        <div class="s-section" style="margin-top:24px;">
                            <div class="s-section-header">▸ Automation Rules</div>
                            <div class="s-section-body">
                                <div class="toggle-item">
                                    <span class="toggle-label">Auto-Archive Low Scores</span>
                                    <div class="toggle-switch on" onclick="this.classList.toggle('on')">
                                        <div class="toggle-knob"></div>
                                    </div>
                                </div>
                                <div class="toggle-item">
                                    <span class="toggle-label">Deep-XAI Trace Logging</span>
                                    <div class="toggle-switch on" onclick="this.classList.toggle('on')">
                                        <div class="toggle-knob"></div>
                                    </div>
                                </div>
                                <div class="toggle-item">
                                    <span class="toggle-label">Strict Plagiarism Guard</span>
                                    <div class="toggle-switch" onclick="this.classList.toggle('on')">
                                        <div class="toggle-knob"></div>
                                    </div>
                                </div>
                                <div class="toggle-item">
                                    <span class="toggle-label">Email Notifications</span>
                                    <div class="toggle-switch on" onclick="this.classList.toggle('on')">
                                        <div class="toggle-knob"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SYSTEM INFO -->
                        <div class="s-section" style="margin-top:24px;">
                            <div class="s-section-header">▸ System Info</div>
                            <div class="s-section-body">
                                <div class="sysinfo-grid">
                                    <div class="sysinfo-item">
                                        <div class="sysinfo-label">Version</div>
                                        <div class="sysinfo-val">v2.5.1</div>
                                    </div>
                                    <div class="sysinfo-item">
                                        <div class="sysinfo-label">DB Status</div>
                                        <div class="sysinfo-val" style="color:var(--success)">ONLINE</div>
                                    </div>
                                    <div class="sysinfo-item">
                                        <div class="sysinfo-label">AI Model</div>
                                        <div class="sysinfo-val">GPT-4o</div>
                                    </div>
                                    <div class="sysinfo-item">
                                        <div class="sysinfo-label">Last Sync</div>
                                        <div class="sysinfo-val">2m ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- ADMIN MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-nav admin-mobile-nav">
        <a href="#" class="mobile-nav-item active" onclick="switchView('candidates', this)">
            <svg viewBox="0 0 24 24">
                <path
                    d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
            </svg>
            <span>CANDIDATES</span>
        </a>
        <a href="#" class="mobile-nav-item" onclick="switchView('pipeline', this)">
            <svg viewBox="0 0 24 24">
                <polyline points="23 4 23 10 17 10" />
                <path d="M20.49 15a9 9 0 11-2.12-9.36L23 10" />
            </svg>
            <span>FUNNEL</span>
        </a>
        <a href="#" class="mobile-nav-item" onclick="switchView('analytics', this)">
            <svg viewBox="0 0 24 24">
                <line x1="18" y1="20" x2="18" y2="10" />
                <line x1="12" y1="20" x2="12" y2="4" />
                <line x1="6" y1="20" x2="6" y2="14" />
            </svg>
            <span>DATA</span>
        </a>
        <a href="#" class="mobile-nav-item" onclick="switchView('settings', this)">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3" />
                <path
                    d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
            </svg>
            <span>CONFIG</span>
        </a>
    </nav>
    <script src="assets/js/admin_panel.js"></script>
</body>

</html>