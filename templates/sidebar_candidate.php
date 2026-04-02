<!-- templates/sidebar_candidate.php -->

<aside class="sidebar">
    <!-- Логотип -->
    <div class="logo-section" style="margin-bottom: 40px; font-weight: 900; font-size: 28px; letter-spacing: -1px;">
        PLANKTON
    </div>

    <!-- Навигация -->
    <nav class="nav-group" style="display: flex; flex-direction: column; gap: 15px;">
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

    <div class="sidebar-bottom" style="margin-top: auto;">
        <!-- Линия-разделитель -->
        <hr style="border: none; border-top: 2px solid var(--black); margin-bottom: 25px;">

        <!-- Профиль (Черный квадрат) -->
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
            <div style="width: 44px; height: 44px; background: var(--black); color: var(--lime); display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 14px;">
                <?php echo $initials; ?>
            </div>
            <div>
                <div style="font-weight: 900; font-size: 13px; text-transform: uppercase; line-height: 1.1;">
                    <?php echo $userName; ?>
                </div>
                <div style="font-size: 11px; color: var(--gray-medium); margin-top: 2px;">
                    Candidate
                </div>
            </div>
        </div>

        <!-- Кнопка ВЫЙТИ (Брутализм стиль) -->
        <a href="logout.php" class="logout-btn" style="display: flex; align-items: center; justify-content: center; gap: 10px; height: 50px; border: 2px solid var(--black); background: var(--white); font-weight: 900; text-transform: uppercase; text-decoration: none; color: var(--black); font-size: 14px; margin-bottom: 20px;">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="3">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            ВЫЙТИ
        </a>

        <!-- Блок ВАЖНО (Пунктирный бокс) -->
        <div style="padding: 15px; border: 2px dashed var(--black); font-size: 11px; font-family: 'Space Mono', monospace; line-height: 1.6; background: transparent;">
            <span style="color: var(--danger); font-weight: 700;">ВАЖНО:</span> ИИ анализирует "Slope of Growth". Будьте честны.
        </div>
    </div>
</aside>

<style>
/* Дополнительные стили для точного соответствия фото */
.nav-btn {
    padding: 18px 20px;
    background: var(--white);
    border: 2px solid var(--black);
    font-weight: 900;
    font-size: 13px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: all 0.1s;
}

.nav-btn span {
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    opacity: 0.7;
}

.nav-btn.active {
    background: var(--lime) !important;
    transform: translate(-4px, -4px);
    box-shadow: 4px 4px 0px 0px var(--black);
}

.nav-btn:hover:not(.active) {
    transform: translate(-2px, -2px);
    box-shadow: 2px 2px 0px 0px var(--black);
}

.logout-btn:hover {
    background: #f0f0f0;
}
</style>