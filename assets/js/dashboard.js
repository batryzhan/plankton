/* assets/js/dashboard.js - Клиентская логика Plankton Core */

/**
 * Инициализация при загрузке страницы
 */
document.addEventListener('DOMContentLoaded', () => {
    // Если PHP передал данные о последней заявке, отображаем их сразу
    if (typeof lastCandidate !== 'undefined' && lastCandidate) {
        displayResults(lastCandidate);
    }
});

/**
 * Обновление текста выбранного файла в UI (для косметики)
 */
function updateFileName(input, targetId) {
    const fileName = input.files[0] ? input.files[0].name : "Файл не выбран";
    const fileNameEl = document.getElementById(targetId);
    if (fileNameEl) {
        fileNameEl.innerText = "Выбран: " + fileName;
    }
}

/**
 * Переключение между вкладками
 */
function switchTab(tab) {
    document.querySelectorAll('.content-view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

    const viewTab = document.getElementById('view-' + tab);
    const btnTab = document.getElementById('btn-' + tab);

    if (viewTab) viewTab.classList.add('active');
    if (btnTab) btnTab.classList.add('active');
}

/**
 * Отображение результатов анализа
 */
function displayResults(data) {
    const finalScoreEl = document.getElementById('finalScore'); // Нужно добавить ID="finalScore" в HTML там где цифра 
    const scoreInBody = document.querySelector('.big-score');
    const statusBadge = document.querySelector('.verdict-stamp');
    const consoleContent = document.getElementById('console-content');
    const resultsDataEl = document.getElementById('results-data');

    // 1. Отображаем балл
    if (scoreInBody) scoreInBody.innerText = data.score ?? '--';

    // 2. Отображаем штамп статуса (Принудительно для PENDING)
    if (statusBadge) {
        let statusText = 'IN PROGRESS';
        let statusClass = 'pending';

        if (data.status === 'shortlisted') {
            statusText = 'ACCEPTED';
            statusClass = 'shortlisted';
        } else if (data.status === 'rejected') {
            statusText = 'REJECTED';
            statusClass = 'rejected';
        }

        statusBadge.innerText = statusText;
        statusBadge.className = `verdict-stamp ${statusClass}`;
    }

    // 3. Отчёт + логи
    if (consoleContent) {
        let logs = [];
        let report = '';

        if (data.xai_data) {
            logs = data.xai_data.logs || [];
            report = data.xai_data.report || '';
        } else if (data.xai) {
            // Если xai пришел в виде объекта из JSON-ответа
            const x = data.xai;
            logs = x.logs || [];
            report = x.report || '';
        }

        let html = `<div class="report-text">${report}</div>`;
        html += `<div class="logs-section">`;
        html += `<div class="logs-label">Technical Logs:</div>`;
        
        if (logs.length > 0) {
            logs.forEach(log => {
                html += `<div class="ai-log-line"><span>●</span> ${log}</div>`;
            });
        } else {
            html += `<div class="ai-log-line">No logs available.</div>`;
        }
        html += `</div>`;
        
        consoleContent.innerHTML = html;
    }

    // 4. Показываем блок результатов
    if (resultsDataEl) {
        resultsDataEl.style.display = 'grid';
        resultsDataEl.classList.add('visible');
    }
}

/**
 * Основной процесс подачи заявки
 */
async function startProcessing() {
    const name = document.getElementById('candidateName').value;
    const cityInput = document.querySelector('input[placeholder="Кызылорда"]');
    const essayTextarea = document.querySelector('textarea');

    const city = cityInput ? cityInput.value : '';
    const essay = essayTextarea ? essayTextarea.value : '';

    // Валидация только текста, чтобы не слать 72МБ видео
    if (!name || !city || !essay) {
        alert('Пожалуйста, заполните Имя, Город и Эссе.');
        return;
    }

    // Показываем экран загрузки (сканер)
    const screen = document.getElementById('scanScreen');
    const statusLabel = document.getElementById('scanStatus');
    if (screen) screen.style.display = 'flex';

    const steps = [
        'ИЗВЛЕЧЕНИЕ ПРИЗНАКОВ ЭССЕ...',
        'ПРОВЕРКА НА GPT-ПЛАГИАТ...',
        'ОПРЕДЕЛЕНИЕ ТРАЕКТОРИИ РОСТА...',
        'ФИНАЛИЗАЦИЯ ОТЧЕТА ПЛАНКТОН...'
    ];

    let i = 0;
    const stepInterval = setInterval(() => {
        if (i < steps.length && statusLabel) {
            statusLabel.innerText = steps[i++];
        }
    }, 900);

    try {
        // КЛЮЧЕВОЕ ИСПРАВЛЕНИЕ: шлем JSON (пару КБ), а не файлы (МБ)
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'submit_application',
                name: name,
                city: city,
                essay: essay
            })
        });

        if (!response.ok) throw new Error('Сервер ответил ошибкой: ' + response.status);

        const result = await response.json();
        clearInterval(stepInterval);

        if (!result.ok) throw new Error(result.error || 'Ошибка анализа');

        // Скрываем сканер, выводим результат
        if (screen) screen.style.display = 'none';
        
        displayResults(result); // Отображаем данные (там будет PENDING)
        switchTab('status'); // Переходим на вкладку результатов

        // Показ нотификации
        const pushNote = document.getElementById('push-note');
        if (pushNote) {
            pushNote.classList.add('show');
            setTimeout(() => pushNote.classList.remove('show'), 5000);
        }

    } catch (error) {
        clearInterval(stepInterval);
        alert('Система Plankton заблокирована или произошла ошибка: ' + error.message);
        if (screen) screen.style.display = 'none';
    }
}