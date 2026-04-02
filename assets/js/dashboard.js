/* assets/js/dashboard.js */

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
 * Обновление текста выбранного файла в UI
 */
function updateFileName(input, targetId) {
    const fileName = input.files[0] ? input.files[0].name : "Файл не выбран";
    const fileNameEl = document.getElementById(targetId);
    if (fileNameEl) {
        fileNameEl.innerText = "Выбран: " + fileName;
    }
}

/**
 * Переключение между вкладками 01, 02, 03
 */
function switchTab(tab) {
    document.querySelectorAll('.content-view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

    const viewTab = document.getElementById('view-' + tab);
    const btnTab  = document.getElementById('btn-' + tab);

    if (viewTab) viewTab.classList.add('active');
    if (btnTab)  btnTab.classList.add('active');
}

/**
 * Отображение результатов анализа
 * @param {Object} data - Данные кандидата (score, status, xai_data / xai)
 */
function displayResults(data) {
    console.log("Rendering results for:", data);

    const finalScoreEl  = document.getElementById('finalScore');
    const statusBadge   = document.getElementById('statusBadge');
    const consoleContent = document.getElementById('console-content');
    const noDataEl      = document.getElementById('no-data');
    const resultsDataEl = document.getElementById('results-data');

    // 1. Итоговый балл
    if (finalScoreEl) {
        finalScoreEl.innerText = data.score ?? '--';
    }

    // 2. Штамп статуса
    if (statusBadge) {
        let statusText  = 'IN PROGRESS';
        let statusClass = 'pending';

        if (data.status === 'shortlisted') {
            statusText  = 'ACCEPTED';
            statusClass = 'shortlisted';
        } else if (data.status === 'rejected') {
            statusText  = 'REJECTED';
            statusClass = 'rejected';
        }

        statusBadge.innerText  = statusText;
        statusBadge.className  = `verdict-stamp ${statusClass}`;
    }

    // 3. Отчёт + технические логи
    if (consoleContent) {
        let logs   = [];
        let report = '';

        // Данные могут прийти из БД (xai_data) или из API (xai)
        if (data.xai_data) {
            logs   = data.xai_data.logs   || [];
            report = data.xai_data.report || '';
        } else if (data.xai) {
            logs   = data.xai.logs   || (Array.isArray(data.xai) ? data.xai : []);
            report = data.reasoning  || data.xai.report || '';
        }

        let html = '';

        // Главный человекочитаемый отчёт
        if (report) {
            html += `<div class="report-text">${report}</div>`;
        }

        // Технические логи
        html += `<div class="logs-section">`;
        html += `<div class="logs-label">Technical Logs:</div>`;

        if (logs.length > 0) {
            logs.forEach(log => {
                html += `<div class="ai-log-line">${log}</div>`;
            });
        } else {
            html += `<div class="ai-log-line">No technical logs provided.</div>`;
        }

        html += `</div>`;

        consoleContent.innerHTML = html;
    }

    // 4. Показываем грид результатов, скрываем заглушку
    if (noDataEl) noDataEl.style.display = 'none';
    if (resultsDataEl) {
        resultsDataEl.style.cssText = 'display:grid; grid-template-columns:380px 1fr; gap:30px; align-items:start; margin-top:20px;';
    }
}

/**
 * Основной процесс подачи заявки: анимация + запрос к API
 */
async function startProcessing() {
    const cvFile    = document.getElementById('cvFile').files[0];
    const videoFile = document.getElementById('videoFile').files[0];
    const name      = document.getElementById('candidateName').value;
    const cityInput = document.querySelector('input[placeholder="Кызылорда"]');
    const essayTextarea = document.querySelector('textarea');

    const city  = cityInput    ? cityInput.value    : '';
    const essay = essayTextarea ? essayTextarea.value : '';

    if (!cvFile || !name || !city || !essay) {
        alert('Пожалуйста, заполните все поля формы и прикрепите файлы (CV и Видео).');
        return;
    }

    // Показываем экран загрузки
    const screen      = document.getElementById('scanScreen');
    const statusLabel = document.getElementById('scanStatus');
    if (screen) screen.style.display = 'flex';

    const steps = [
        'ИЗВЛЕЧЕНИЕ ПРИЗНАКОВ...',
        'АНАЛИЗ ВИДЕО-ПОТОКА...',
        'ДЕТЕКТИРОВАНИЕ GPT ПАТТЕРНОВ...',
        'ОЦЕНКА СОЦИАЛЬНОГО ВЛИЯНИЯ...',
        'ГЕНЕРАЦИЯ ОФИЦИАЛЬНОГО ОТЧЕТА...'
    ];

    let i = 0;
    const interval = setInterval(async () => {
        if (i < steps.length) {
            if (statusLabel) statusLabel.innerText = steps[i++];
        } else {
            clearInterval(interval);

            try {
                const formData = new FormData();
                formData.append('action', 'submit_application');
                formData.append('name',   name);
                formData.append('city',   city);
                formData.append('essay',  essay);
                formData.append('cv',     cvFile);
                formData.append('video',  videoFile);

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (!data.ok) throw new Error(data.error || 'Ошибка сервера');

                // Скрываем сканер, отображаем результаты
                if (screen) screen.style.display = 'none';
                displayResults(data);
                switchTab('status');

                // Push-уведомление
                const pushNote = document.getElementById('push-note');
                if (pushNote) {
                    pushNote.classList.add('show');
                    setTimeout(() => pushNote.classList.remove('show'), 5000);
                }

            } catch (error) {
                alert('Ошибка системы Plankton: ' + error.message);
                if (screen) screen.style.display = 'none';
            }
        }
    }, 1100);
}