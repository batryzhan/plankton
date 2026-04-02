/* assets/js/dashboard.js */

document.addEventListener('DOMContentLoaded', () => {
    if (typeof lastCandidate !== 'undefined' && lastCandidate) {
        displayResults(lastCandidate);
    }
});

function updateFileName(input) {
    const fileName = input.files[0] ? input.files[0].name : "Файл не выбран";
    const fileNameEl = document.getElementById('file-name');
    if (fileNameEl) fileNameEl.innerText = "Выбран: " + fileName;
}

function switchTab(tab) {
    document.querySelectorAll('.content-view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

    const viewTab = document.getElementById('view-' + tab);
    const btnTab = document.getElementById('btn-' + tab);

    if (viewTab) viewTab.classList.add('active');
    if (btnTab) btnTab.classList.add('active');
}

function displayResults(data) {
    const finalScoreEl = document.getElementById('finalScore');
    if (finalScoreEl) finalScoreEl.innerText = data.score;

    const statusBadge = document.getElementById('statusBadge');
    if (statusBadge && data.status) {
        statusBadge.innerText = data.status.toUpperCase();
        statusBadge.className = `status-badge status-${data.status}`;
    }

    const xaiConsole = document.querySelector('.xai-console');
    if (xaiConsole) {
        xaiConsole.innerHTML = `<div style="border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 15px;">[AI_ADMISSIONS_REPORT]: VERDICT</div>`;

        let logs = [];
        let report = '';

        if (Array.isArray(data.xai)) {
            logs = data.xai;
        } else if (data.xai && typeof data.xai === 'object') {
            logs = data.xai.logs || [];
            report = data.xai.report || '';
        }

        if (report || data.reasoning) {
            xaiConsole.innerHTML += `<div style="margin-bottom: 20px; color: var(--white); line-height:1.5;"><strong>REPORT:</strong> ${report || data.reasoning}</div>`;
        }

        logs.forEach(log => {
            xaiConsole.innerHTML += `<div style="margin-bottom: 8px; color: #888;">> ${log}</div>`;
        });
    }

    const noDataEl = document.getElementById('no-data');
    const resultsDataEl = document.getElementById('results-data');
    if (noDataEl) noDataEl.style.display = 'none';
    if (resultsDataEl) resultsDataEl.style.display = 'grid';
}

function startProcessing() {
    const file = document.getElementById('cvFile').files[0];
    if (!file) {
        alert("Пожалуйста, прикрепите ваше CV");
        return;
    }

    const candidateName = document.getElementById('candidateName').value;
    const city = document.querySelector('input[placeholder="Кызылорда"]').value;
    const essay = document.querySelector('textarea').value;

    if (!candidateName || !city || !essay) {
        alert("Пожалуйста, заполните все поля формы");
        return;
    }

    const screen = document.getElementById('scanScreen');
    const status = document.getElementById('scanStatus');
    screen.style.display = 'flex';

    const steps = [
        "ИЗВЛЕЧЕНИЕ ПРИЗНАКОВ ЭССЕ...",
        "ДЕТЕКТИРОВАНИЕ ПАТТЕРНОВ GPT...",
        "АНАЛИЗ СОЦИАЛЬНОГО ВЛИЯНИЯ...",
        "ГЕНЕРАЦИЯ ФИНАЛЬНОГО ОТЧЕТА...",
        "ОЖИДАЙТЕ, ВАШИ РЕЗУЛЬТАТЫ НА ПОДХОДЕ..."
    ];

    let i = 0;
    const interval = setInterval(async () => {
        if (i < steps.length) {
            status.innerText = steps[i];
            i++;
        } else {
            clearInterval(interval);

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'submit_application',
                        name: candidateName,
                        city: city,
                        essay: essay
                    })
                });

                const data = await response.json();
                if (!data.ok) throw new Error(data.error);

                screen.style.display = 'none';
                displayResults(data);
                switchTab('status');

                // PUSH NOTIFICATION
                const pushNote = document.getElementById('push-note');
                if (pushNote) {
                    pushNote.classList.add('show');
                    setTimeout(() => {
                        pushNote.classList.remove('show');
                    }, 5000);
                }
            } catch (error) {
                alert("Ошибка при сохранении: " + error.message);
                screen.style.display = 'none';
            }
        }
    }, 800);
}
