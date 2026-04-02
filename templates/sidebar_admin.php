<!-- templates/sidebar_admin.php -->
<aside class="sidebar">
    <div class="logo-section">
        PLANKTON
    </div>

    <nav class="nav-group">
        <div class="nav-btn active" onclick="switchView('candidates', this)">
            <svg viewBox="0 0 24 24">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            Кандидаты
        </div>
        <div class="nav-btn" onclick="switchView('pipeline', this)">
            <svg viewBox="0 0 24 24">
                <path d="M13 3l3 3m0 0l-3 3m3-3H8a6 6 0 1 0 0 12h8" />
            </svg>
            Воронка
        </div>
        <div class="nav-btn" onclick="switchView('analytics', this)">
            <svg viewBox="0 0 24 24">
                <path d="M18 20V10M12 20V4M6 20v-6" />
            </svg>
            Аналитика
        </div>
        <div class="nav-btn" onclick="switchView('settings', this)">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3" />
                <path
                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
            </svg>
            Настройки
        </div>
    </nav>

    <div
        style="margin-top: 30px; border: 2px solid var(--black); padding: 15px; background: var(--white); box-shadow: 4px 4px 0px 0px var(--black);">
        <div
            style="font-family: 'Space Mono'; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">
            Intake 2026 Progress
        </div>
        <div
            style="height: 18px; border: 2px solid var(--black); background: var(--bg); position: relative; overflow: hidden;">
            <div style="width: 65%; height: 100%; background: var(--lime); border-right: 2px solid var(--black);">
            </div>
        </div>
        <div
            style="display: flex; justify-content: space-between; margin-top: 8px; font-family: 'Space Mono'; font-size: 10px; font-weight: 700;">
            <span>65% FULL</span>
            <span>14D LEFT</span>
        </div>
    </div>

    <div style="margin-top: auto; padding-top: 20px;">
        <div
            style="padding: 15px 0; border-top: 2px solid var(--black); display: flex; align-items: center; gap: 10px;">
            <div
                style="width: 32px; height: 32px; background: var(--black); color: var(--lime); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 12px;">
                AS
            </div>
            <div>
                <div style="font-size: 12px; font-weight: 900; text-transform: uppercase; line-height: 1;">Aizat
                    Seitkali</div>
                <div style="font-family: 'Space Mono'; font-size: 9px; color: var(--gray-medium); margin-top: 3px;">
                    Head of Admissions</div>
            </div>
        </div>

        <a href="logout.php" class="logout-btn">
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            ВЫЙТИ
        </a>

        <div id="processedCount"
            style="margin-top: 15px; font-size: 10px; font-weight: 800; text-transform: uppercase; color: var(--gray-medium);">
            Processed: 0/
            <?php echo count($candidates); ?>
        </div>
    </div>
</aside>