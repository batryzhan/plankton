/* assets/js/admin_panel.js */

let selectedId = null;

// ── INIT ────────────────────────────────────────────────────────────────
function init() {
    renderList();
    renderPipeline();
    renderAnalytics();
    updateCounters();
    initSliders();
}

function initSliders() {
    document.querySelectorAll('.range-slider').forEach(slider => {
        const update = () => {
            const v = slider.value;
            slider.style.background = `linear-gradient(to right, var(--lime) ${v}%, var(--gray-light) ${v}%)`;
        };
        slider.oninput = update;
        update();
    });
}

function updateSlider(slider, labelId) {
    const v = slider.value;
    slider.style.background = `linear-gradient(to right, var(--lime) ${v}%, var(--gray-light) ${v}%)`;
    const label = document.getElementById(labelId);
    if (label) label.innerText = v + '%';
}

// ── CANDIDATE LIST ──────────────────────────────────────────────────────
function renderList() {
    const list = document.getElementById('candidateList');
    if (!list) return;
    list.innerHTML = '';

    if (candidates.length === 0) {
        list.innerHTML = '<div class="empty-state">NO CANDIDATES FOUND</div>';
        return;
    }

    candidates.forEach(c => {
        const item = document.createElement('div');
        item.className = `candidate-item ${selectedId == c.id ? 'active' : ''}`;
        item.onclick = () => selectCandidate(c.id);
        item.innerHTML = `
            <div class="c-name">${c.name}</div>
            <div class="c-meta">${c.city} &nbsp;|&nbsp; SCORE: ${c.score}</div>
            <div class="status-badge status-${c.status}">${c.status.toUpperCase()}</div>
        `;
        list.appendChild(item);
    });
}

// ── CANDIDATE DETAIL ────────────────────────────────────────────────────
function selectCandidate(id) {
    selectedId = id;
    const c = candidates.find(x => x.id == id);
    if (!c) return;

    document.getElementById('detName').innerText = c.name;
    document.getElementById('detMeta').innerText = `${c.city} | ${c.age || '--'} лет | ${c.tag}`;
    document.getElementById('detScore').innerText = `AI Selection Score: ${c.score}`;
    document.getElementById('detTraj').innerText = c.trajectory;
    document.getElementById('detAuth').innerText = c.authenticity + '%';
    document.getElementById('detImpact').innerText = c.social_impact;
    document.getElementById('detEssay').innerText = c.essay;

    const xaiEl = document.getElementById('detXAI');
    xaiEl.innerHTML = '<div style="font-weight:700; margin-bottom:10px;">[XAI_ADMISSIONS_REPORT]</div>';

    let logs = [], report = '';
    if (Array.isArray(c.xai)) {
        logs = c.xai;
    } else if (c.xai && typeof c.xai === 'object') {
        logs = c.xai.logs || [];
        report = c.xai.report || '';
    }
    if (report) {
        xaiEl.innerHTML += `<div style="margin-bottom:15px; color:var(--white); line-height:1.4;"><strong>SUMMARY:</strong> ${report}</div>`;
    }
    logs.forEach(line => {
        xaiEl.innerHTML += `<div class="xai-line">> ${line}</div>`;
    });

    const warn = document.getElementById('gptWarn');
    if (warn) warn.style.display = (parseInt(c.authenticity) < 50) ? 'block' : 'none';

    renderList();

    const detail = document.getElementById('detailPanel');
    detail.classList.add('active');

    // ON MOBILE: Scroll to detail or hide list
    if (window.innerWidth <= 768) {
        const list = document.getElementById('candidateList');
        if (list) list.style.display = 'none';
        detail.scrollIntoView({ behavior: 'smooth' });
    }
}

function closeDetail() {
    if (window.innerWidth <= 768) {
        const list = document.getElementById('candidateList');
        if (list) list.style.display = 'block';
        const detail = document.getElementById('detailPanel');
        if (detail) detail.classList.remove('active');
    }
}

// ── UPDATE STATUS ────────────────────────────────────────────────────────
async function updateStatus(newStatus) {
    if (!selectedId) return;
    const c = candidates.find(x => x.id == selectedId);
    if (!c) return;

    try {
        const res = await fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update_status', id: c.id, status: newStatus })
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.error || 'DB error');

        c.status = newStatus;
        renderList();
        renderPipeline();
        renderAnalytics();
        updateCounters();
        showToast(`✓ ${c.name} → ${newStatus.toUpperCase()}`);
    } catch (err) {
        showToast('✕ Ошибка: ' + err.message, true);
    }
}

// ── PIPELINE ────────────────────────────────────────────────────────────
function renderPipeline() {
    const board = document.getElementById('pipelineBoard');
    if (!board) return;

    const stages = [
        { key: 'pending', label: 'Подано' },
        { key: 'shortlisted', label: 'Интервью' },
        { key: 'rejected', label: 'Архив' },
    ];

    board.innerHTML = '';
    stages.forEach(stage => {
        const inStage = candidates.filter(c => c.status === stage.key);
        const col = document.createElement('div');
        col.className = 'pipe-col';
        col.innerHTML = `
            <div class="pipe-head">
                <span>${stage.label}</span>
                <span class="pipe-badge">${inStage.length}</span>
            </div>
            <div class="pipe-body">
                ${inStage.length === 0
                ? `<div class="empty-state">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                            EMPTY
                       </div>`
                : inStage.map(c => `
                        <div class="pipe-card" onclick="selectCandidate(${c.id}); switchViewById('candidates');">
                            <div class="pc-name">${c.name}</div>
                            <div class="pc-meta">${c.city.toUpperCase()} · ${c.age || '--'}</div>
                            <div class="pc-tags">
                                <span class="pc-tag ${parseFloat(c.score) >= 7 ? 'tag-lime' : 'tag-red'}">
                                    ${c.score} ${c.tag}
                                </span>
                            </div>
                        </div>
                    `).join('')
            }
            </div>
        `;
        board.appendChild(col);
    });
}

// ── ANALYTICS ────────────────────────────────────────────────────────────
function renderAnalytics() {
    const total = candidates.length;

    const setEl = (id, val) => { const el = document.getElementById(id); if (el) el.innerText = val; };

    if (total === 0) {
        setEl('anTotal', '--');
        setEl('anShort', '--');
        setEl('anAvg', '--');
        setEl('anGPT', '--');

        const line = document.querySelector('.an-line-svg-wrap svg polyline');
        if (line) line.setAttribute('points', ''); // Clear mock line

        const ageBars = document.getElementById('ageBars');
        if (ageBars) ageBars.innerHTML = '';

        const pie = document.getElementById('statusPie');
        if (pie) {
            pie.style.background = 'var(--gray-light)';
            const inner = pie.querySelector('.an-pie-inner');
            if (inner) inner.innerText = '0%';
        }

        const geoList = document.getElementById('geoList');
        if (geoList) geoList.innerHTML = '<div style="opacity:0.3; font-family:\'Space Mono\'; font-size:11px;">NO_DATA_LOCATED</div>';

        const body = document.getElementById('scorecardBody');
        if (body) body.innerHTML = '<tr><td colspan="6" style="text-align:center; opacity:0.3; padding:40px;">// SYSTEM_IDLE_STATE</td></tr>';
        return;
    }

    const shortlisted = candidates.filter(c => c.status === 'shortlisted').length;
    const rejected = candidates.filter(c => c.status === 'rejected').length;
    const avgScore = (candidates.reduce((acc, c) => acc + parseFloat(c.score || 0), 0) / total).toFixed(2);
    const gptFlags = candidates.filter(c => parseInt(c.authenticity || 100) < 50).length;

    setEl('anTotal', total);
    setEl('anShort', shortlisted);
    setEl('anAvg', avgScore);
    setEl('anGPT', gptFlags);

    // Age Bars
    const ageBars = document.getElementById('ageBars');
    if (ageBars) {
        const groups = { '18-20': 0, '21-23': 0, '24-26': 0, '27+': 0 };
        candidates.forEach(c => {
            const age = parseInt(c.age);
            if (age >= 18 && age <= 20) groups['18-20']++;
            else if (age >= 21 && age <= 23) groups['21-23']++;
            else if (age >= 24 && age <= 26) groups['24-26']++;
            else if (age >= 27) groups['27+']++;
        });
        ageBars.innerHTML = Object.values(groups).map(count => {
            const h = Math.max(5, (count / total) * 100);
            return `<div class="an-bar" style="height:${h}%" title="${count}"></div>`;
        }).join('');
    }

    // Status Pie
    const pie = document.getElementById('statusPie');
    if (pie) {
        const pShort = (shortlisted / total) * 100;
        const pRej = (rejected / total) * 100;
        pie.style.background = `conic-gradient(var(--lime) 0% ${pShort}%, var(--danger) ${pShort}% ${pShort + pRej}%, var(--gray-light) ${pShort + pRej}% 100%)`;
        const inner = pie.querySelector('.an-pie-inner');
        if (inner) inner.innerText = Math.round(pShort) + '%';
    }

    // Geo
    const geoList = document.getElementById('geoList');
    if (geoList) {
        const cities = {};
        candidates.forEach(c => cities[c.city] = (cities[c.city] || 0) + 1);
        const sorted = Object.entries(cities).sort((a, b) => b[1] - a[1]).slice(0, 4);
        geoList.innerHTML = sorted.map(([name, count]) => {
            const pct = Math.round((count / total) * 100);
            return `
                <div class="an-geo-row">
                    <div class="an-geo-name">${name}</div>
                    <div class="an-geo-track"><div class="an-geo-fill" style="width:${pct}%"></div></div>
                    <div class="an-geo-pct">${pct}%</div>
                </div>`;
        }).join('');
    }

    // Scorecard Table
    const body = document.getElementById('scorecardBody');
    if (body) {
        body.innerHTML = candidates.slice(0, 7).map(c => `
            <tr>
                <td>${c.name}</td>
                <td><span style="font-family:'Space Mono'; font-weight:900; font-size:15px; color:${parseFloat(c.score) >= 7 ? 'var(--success)' : 'var(--danger)'}">${c.score}</span></td>
                <td style="font-size:10px; color:var(--gray-medium);">${(c.trajectory || '').substring(0, 20)}...</td>
                <td>${parseInt(c.authenticity) < 50 ? '🚩' : '🛡️'}</td>
                <td style="font-family:'Space Mono'; font-size:10px; font-weight:700;">${c.social_impact && c.social_impact !== '0' ? '<span class="t-green">YES</span>' : '<span class="t-red">NO</span>'}</td>
                <td><button onclick="selectCandidate(${c.id}); switchView('candidates', document.querySelector('.nav-btn'));" style="background:var(--black); color:var(--lime); padding:5px 9px; border:none; cursor:pointer; font-weight:900; font-size:9px; text-transform:uppercase; font-family:'Space Mono'">VIEW</button></td>
            </tr>
        `).join('');
    }
}

// ── NAVIGATION ────────────────────────────────────────────────────────────
function switchView(view, btn) {
    document.querySelectorAll('.view-content').forEach(v => {
        v.style.display = 'none';
        v.classList.remove('active', 'active-grid');
    });
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));

    const el = document.getElementById(view + 'View');
    if (!el) return;

    if (view === 'candidates') {
        el.style.display = 'grid';
        el.classList.add('active-grid');
    } else {
        el.style.display = 'block';
    }

    el.classList.add('active');
    if (btn) {
        document.querySelectorAll('.nav-btn, .mobile-nav-item').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        // Find corresponding mobile/desktop button and sync
        const viewName = view;
        const mobileTarget = document.querySelector(`.mobile-nav-item[onclick*="${viewName}"]`);
        const desktopTarget = document.querySelector(`.nav-btn[onclick*="${viewName}"]`);
        if (mobileTarget) mobileTarget.classList.add('active');
        if (desktopTarget) desktopTarget.classList.add('active');
    }

    // Reset Mobile Detail view if switching to candidates
    if (view === 'candidates') {
        closeDetail();
    }
}

function switchViewById(view) {
    const btn = [...document.querySelectorAll('.nav-btn')].find(b =>
        b.getAttribute('onclick') && b.getAttribute('onclick').includes(`'${view}'`)
    );
    switchView(view, btn);
}

// ── HELPERS ────────────────────────────────────────────────────────────────
function filterList() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.candidate-item').forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(q) ? 'block' : 'none';
    });
}

function updateCounters() {
    const el = document.getElementById('processedCount');
    if (!el) return;
    const processed = candidates.filter(c => c.status !== 'pending').length;
    el.innerText = `Processed: ${processed}/${candidates.length}`;
}

function exportJSON() {
    const blob = new Blob([JSON.stringify(candidates, null, 2)], { type: 'application/json' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = `plankton_export_${new Date().toISOString().split('T')[0]}.json`;
    a.click();
}

function showToast(msg, isError = false) {
    const t = document.getElementById('toast');
    if (!t) return;
    t.innerText = msg;
    t.style.borderColor = isError ? 'var(--danger)' : 'var(--lime)';
    t.style.color = isError ? 'var(--danger)' : 'var(--lime)';
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

window.onload = init;