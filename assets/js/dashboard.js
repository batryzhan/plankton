/* assets/js/dashboard.js */

document.addEventListener('DOMContentLoaded', () => {
    if (typeof lastCandidate !== 'undefined' && lastCandidate) {
        displayResults(lastCandidate);
    }
});

// Updated to handle multiple file inputs
function updateFileName(input, targetId) {
    const fileName = input.files[0] ? input.files[0].name : "Файл не выбран";
    const fileNameEl = document.getElementById(targetId);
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
        statusBadge.className = `status-badge-res status-${data.status}`;
    }

    const xaiConsole = document.querySelector('.xai-console');
    if (xaiConsole) {
        xaiConsole.innerHTML = `<div style="border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 15px;">[AI_REPORT]: VERDICT</div>`;
        
        let logs = data.xai?.logs || data.xai || [];
        let report = data.xai?.report || data.reasoning || '';

        if (report) {
            xaiConsole.innerHTML += `<div style="margin-bottom: 20px; color: #fff; line-height:1.5;"><strong>ANALYSIS:</strong> ${report}</div>`;
        }
        if (Array.isArray(logs)) {
            logs.forEach(log => {
                xaiConsole.innerHTML += `<div style="margin-bottom: 8px; color: #888;">> ${log}</div>`;
            });
        }
    }

    document.getElementById('no-data').style.display = 'none';
    document.getElementById('results-data').style.display = 'grid';
}

async function startProcessing() {
    const cvFile = document.getElementById('cvFile').files[0];
    const videoFile = document.getElementById('videoFile').files[0];
    const name = document.getElementById('candidateName').value;
    const city = document.getElementById('candidateCity').value;
    const essay = document.getElementById('candidateEssay').value;

    if (!cvFile || !videoFile || !name || !city || !essay) {
        alert("Пожалуйста, заполните все поля и прикрепите CV и Видео");
        return;
    }

    const screen = document.getElementById('scanScreen');
    const status = document.getElementById('scanStatus');
    screen.style.display = 'flex';

    const steps = [
        "ИЗВЛЕЧЕНИЕ ПРИЗНАКОВ...",
        "АНАЛИЗ ВИДЕО-ПОТОКА...",
        "ДЕТЕКТИРОВАНИЕ GPT ПАТТЕРНОВ...",
        "АНАЛИЗ СОЦИАЛЬНОГО ВЛИЯНИЯ...",
        "ФОРМИРОВАНИЕ ВЕРДИКТА..."
    ];

    let i = 0;
    const interval = setInterval(async () => {
        if (i < steps.length) {
            status.innerText = steps[i];
            i++;
        } else {
            clearInterval(interval);

            try {
                // IMPORTANT: Use FormData for files
                const formData = new FormData();
                formData.append('action', 'submit_application');
                formData.append('name', name);
                formData.append('city', city);
                formData.append('essay', essay);
                formData.append('cv', cvFile);
                formData.append('video', videoFile);

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData // No headers needed, browser sets boundary
                });

                const data = await response.json();
                if (!data.ok) throw new Error(data.error);

                screen.style.display = 'none';
                displayResults(data);
                switchTab('status');

                document.getElementById('push-note').classList.add('show');
                setTimeout(() => document.getElementById('push-note').classList.remove('show'), 5000);

            } catch (error) {
                alert("Ошибка: " + error.message);
                screen.style.display = 'none';
            }
        }
    }, 1000);
}