<!-- templates/sidebar_candidate.php -->
<aside class="sidebar">
    <div class="logo-section">PLANKTON</div>

    <nav class="nav-group">
        <div id="btn-app" class="nav-btn active" onclick="switchTab('app')">
            <span>01</span> ФОРМА ПОДАЧИ
        </div>
        <div id="btn-guide" class="nav-btn" onclick="switchTab('guide')">
            <span>02</span> ГИД ПО УСПЕХУ
        </div>
        <div id="btn-status" class="nav-btn" onclick="switchTab('status')">
            <span>03</span> МОЙ РЕЗУЛЬТАТ
        </div>
    </nav>

    <div class="sidebar-bottom">
        <!-- Динамический профиль -->
        <div
            style="border-top: 2px solid var(--black); padding-top: 25px; margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
            <div
                style="min-width: 44px; height: 44px; background: var(--black); color: var(--lime); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 14px;">
                <?php echo $initials; ?>
            </div>
            <div>
                <div
                    style="font-weight: 900; font-size: 14px; text-transform: uppercase; line-height: 1; letter-spacing: -0.5px;">
                    <?php echo $userName; ?>
                </div>
                <div style="font-family: 'Space Mono'; font-size: 11px; color: var(--gray-medium); margin-top: 4px;">
                    Candidate
                </div>
            </div>
        </div>

        <!-- Кнопка ВЫЙТИ -->
        <a href="logout.php" class="logout-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right: 8px;">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            ВЫЙТИ
        </a>

        <!-- Блок ВАЖНО -->
        <div
            style="padding: 20px; border: 3px dashed var(--black); font-size: 11.5px; font-family: 'Space Mono'; background: var(--white); line-height: 1.6;">
            <strong style="color: var(--danger); font-weight: 700;">ВАЖНО:</strong> ИИ анализирует "Slope of Growth".
            Будьте честны.
        </div>
    </div>
</aside>