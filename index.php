<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Plankton | inVision U — AI Selection</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/mobile_app.css">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#111111">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
</head>

<body>

    <div class="container">
        <!-- HEADER -->
        <header>
            <a href="#" class="logo">
                Plankton
            </a>
            <nav class="nav-right">
                <a href="#" class="lang-link">RU</a>
                <a href="login.php" class="btn-lime">Войти в систему</a>
            </nav>
        </header>

        <!-- HERO -->
        <section class="hero">
            <div class="hero-text">
                <h1>
                    Мы видим <br>
                    <span class="highlight">потенциал</span>,<br>
                    а не только текст.
                </h1>
                <p class="hero-description">
                    Интеллектуальный отбор лидеров нового поколения для <strong>inVision U</strong> на базе
                    <strong>Gemini API</strong>.
                    Анализируем контекст, а не ключевые слова.
                </p>
                <div class="hero-cta-group">
                    <a href="#features" class="btn-black">Как это работает?</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="child.jpeg" alt="Дети — будущие лидеры" />
                <div class="image-label">Case: Invision U DC 5.0</div>
            </div>
        </section>


        <!-- MAIN FEATURES -->
        <main class="features-grid" id="features">
            <!-- Card 1 -->
            <a href="dashboard.php" class="card">
                <div class="card-header">
                    <div class="card-info">
                        <h3>Скрининг</h3>
                        <p>AI-анализ лидерского потенциала в один клик. Скоринг на основе ценностей inVision.</p>
                    </div>
                    <div class="card-image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <div class="card-footer">Запустить проверку →</div>
            </a>

            <!-- Card 2 -->
            <a href="dashboard.php" class="card">
                <div class="card-header">
                    <div class="card-info">
                        <h3>Траектория</h3>
                        <p>Анализ социальной активности и достижений за последние 3 года в динамике.</p>
                    </div>
                    <div class="card-image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div class="card-footer">Смотреть отчет →</div>
            </a>

            <!-- Card 3 -->
            <a href="dashboard.php" class="card">
                <div class="card-header">
                    <div class="card-info">
                        <h3>Детекция AI</h3>
                        <p>Углубленный лингвистический анализ эссе на использование LLM-моделей.</p>
                    </div>
                    <div class="card-image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="card-footer">Проверить подлинность →</div>
            </a>

            <!-- Card 4 -->
            <a href="dashboard.php" class="card">
                <div class="card-header">
                    <div class="card-info">
                        <h3>База талантов</h3>
                        <p>Интеллектуальный поиск по архивам и поиск скрытых связей между кандидатами.</p>
                    </div>
                    <div class="card-image">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path
                                d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 110-8 4 4 0 010 8zm14 14v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                        </svg>
                    </div>
                </div>
                <div class="card-footer">Открыть архив →</div>
            </a>
        </main>

        <!-- WORKFLOW SECTION -->
        <section class="workflow">
            <h2 class="section-title">Метод работы</h2>
            <div class="steps-container">
                <div class="step">
                    <span class="step-num">01</span>
                    <h4>Сбор данных</h4>
                    <p>Парсинг анкет, эссе и медиа-активности кандидатов без нарушения приватности.</p>
                </div>
                <div class="step">
                    <span class="step-num">02</span>
                    <h4>Векторизация</h4>
                    <p>Превращение личных достижений в математическую модель «Лидерского кода».</p>
                </div>
                <div class="step">
                    <span class="step-num">03</span>
                    <h4>Вердикт</h4>
                    <p>Система формирует рекомендацию для приемной комиссии с указанием рисков.</p>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="final-cta">
            <h2>Готовы начать отбор?</h2>
            <p>Авторизуйтесь в системе под вашей корпоративной учетной записью.</p>
            <a href="login.php" class="btn-lime big-btn">Вход для администраторов</a>
        </section>

        <!-- FOOTER -->
        <footer>
            <div class="footer-top">
                <div class="footer-col">
                    <div class="logo">Plankton</div>
                    <p>© 2025. Внутренняя система отбора inVision U. Все права защищены.</p>
                </div>
                <div class="footer-col">
                    <strong>Документация</strong>
                    <a href="#">Методология AI</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">API Access</a>
                </div>
                <div class="footer-col">
                    <strong>Поддержка</strong>
                    <a href="#">IT-отдел</a>
                    <a href="#">Обратная связь</a>
                </div>
            </div>
            <div class="footer-bottom">
                SYSTEM_STATUS: <span class="status-online">ONLINE</span> // SERVER_LOCATION: KAZAKHSTAN_REGION // BUILD:
                2.0.4
            </div>
        </footer>
    </div>

</body>

</html>