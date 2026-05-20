@extends('layouts.teacher')
@section('page-title', 'Overview')
@section('content')

<div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
    <span style="font-weight: 700; color: #555; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em;">School:</span>
    <span id="schoolName" style="background: var(--primary); padding: 0.2rem 0.6rem; border-radius: 0px; font-weight: 800; border: 1.5px solid var(--dark); font-size: 0.9rem;"></span>
</div>

<div class="kpi-grid">
    <div class="kpi-card accent"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div><div class="kpi-value" id="kTotal">—</div><div class="kpi-label">Total Students</div></div>
    <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-person-check-fill"></i></div><div class="kpi-value" id="kActive">—</div><div class="kpi-label">Active</div></div>
    <div class="kpi-card accent"><div class="kpi-icon"><i class="bi bi-person-dash-fill"></i></div><div class="kpi-value" id="kDropouts">—</div><div class="kpi-label">Dropouts</div></div>
    <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-calendar-check"></i></div><div class="kpi-value" id="kAttend">—</div><div class="kpi-label">Avg Attendance</div></div>
</div>


<div class="chart-grid">
    <div class="card">
        <div class="card-header primary"><span><i class="bi bi-shield-exclamation"></i> Risk Breakdown</span></div>
        <div class="card-body">
            <div class="progress-stats" id="riskStats">
                <div class="empty-state"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <span><i class="bi bi-exclamation-triangle-fill"></i> At-Risk Students</span>
            <span id="riskCount" class="badge badge-high"></span>
        </div>
        <div class="card-body" style="padding: 0; max-height: 400px; overflow-y: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Risk</th>
                        <th>Attend %</th>
                    </tr>
                </thead>
                <tbody id="riskRows"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header primary">
        <span><i class="bi bi-bell-fill"></i> Low Attendance Alerts</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Attendance %</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="alertRows"></tbody>
        </table>
    </div>
</div>

<script>
async function sendAlertEmail(studentId, btn) {
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...';
    btn.disabled = true;
    try {
        const r = await apiFetch(`/api/students/${studentId}/send-alert`, { method: 'POST' });
        const j = await r.json();
        if (!r.ok) throw new Error(j.message || 'Failed to send alert');
        alert(j.message || 'Alert sent!');
        btn.innerHTML = '<i class="bi bi-check2"></i> Sent';
    } catch(e) {
        alert(e.message);
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}
</script>

<script>
function buildProgressBar(label, value, max) {
    const pct = max > 0 ? Math.round((value / max) * 100) : 0;
    return `<div class="progress-stat-item">
        <span class="progress-stat-label">${label}</span>
        <div class="progress-stat-bar-wrap">
            <div class="progress-stat-bar" style="width:${pct}%"></div>
        </div>
        <span class="progress-stat-value">${value}</span>
    </div>`;
}

apiFetch('/api/dashboard/teacher').then(r => r.json()).then(j => {
    const d = j.data, o = d.overview;

    schoolName.textContent = o.school_name || '';
    kTotal.textContent = o.total_students;
    kActive.textContent = o.active_students;
    kDropouts.textContent = o.total_dropouts;
    kAttend.textContent = o.average_attendance + '%';

    const rb = d.risk_breakdown;
    if (rb) {
        const maxRisk = Math.max(rb.low || 0, rb.medium || 0, rb.high || 0, 1);
        riskStats.innerHTML = [
            buildProgressBar('Low Risk', rb.low || 0, maxRisk),
            buildProgressBar('Medium Risk', rb.medium || 0, maxRisk),
            buildProgressBar('High Risk', rb.high || 0, maxRisk)
        ].join('');
    }

    if (d.at_risk_students) {
        riskCount.textContent = d.at_risk_students.length;
        if (!d.at_risk_students.length) {
            riskRows.innerHTML = '<tr><td colspan="4" class="empty-state">No at-risk students 🎉</td></tr>';
        } else {
            riskRows.innerHTML = d.at_risk_students.map(s => `<tr>
                <td style="font-weight:800;">${s.name}</td>
                <td>Class ${s.class}</td>
                <td>${riskBadge(s.risk_level)}</td>
                <td><span style="font-weight:900;">${s.attendance_percentage}%</span></td>
            </tr>`).join('');
        }
    }

    if (d.low_attendance_alerts) {
        if (!d.low_attendance_alerts.length) {
            alertRows.innerHTML = '<tr><td colspan="4" class="empty-state">No alerts 🎉</td></tr>';
        } else {
            alertRows.innerHTML = d.low_attendance_alerts.map(s => {
                const level = s.attendance_percentage < 40 ? 'high' : 'medium';
                return `<tr>
                    <td style="font-weight:800;">${s.name}</td>
                    <td>Class ${s.class}</td>
                    <td><span style="color:${level === 'high' ? 'var(--danger)' : 'var(--warning)'}; font-weight:900;">${s.attendance_percentage}%</span></td>
                    <td><button class="badge badge-active" style="cursor:pointer; border-radius:0px;" onclick="sendAlertEmail(${s.id}, this)">Send Alert</button></td>
                </tr>`;
            }).join('');
        }
    }
}).catch(err => console.error('Dashboard error:', err));
</script>

<!-- Floating AI Chat Assistant -->
<div id="aiChatWidget" style="position:fixed; bottom:20px; right:20px; z-index:1000;">
    <button id="chatToggleBtn" style="background:var(--primary-dark); color:white; border:none; border-radius:50%; width:60px; height:60px; box-shadow:0 4px 15px rgba(0,0,0,0.3); cursor:pointer; font-size:1.5rem; display:flex; align-items:center; justify-content:center; transition:transform 0.2s;" onclick="toggleChat()">
        <i class="bi bi-chat-dots-fill"></i>
    </button>
    
    <div id="chatBox" style="display:none; position:absolute; bottom:80px; right:0; width:350px; height:500px; background:var(--surface); border-radius:12px; box-shadow:0 5px 25px rgba(0,0,0,0.2); border:1px solid var(--border); display:flex; flex-direction:column; overflow:hidden;">
        <div style="background:var(--primary-dark); padding:1rem; color:white; display:flex; justify-content:space-between; align-items:center;">
            <div style="font-weight:700;"><i class="bi bi-robot" style="margin-right:8px;"></i>AI Assistant</div>
            <div>
                <button style="background:none; border:none; color:white; font-size:0.8rem; margin-right:10px; cursor:pointer;" onclick="clearChat()">Clear</button>
                <button style="background:none; border:none; color:white; cursor:pointer;" onclick="toggleChat()"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
        <div id="chatHistory" style="flex:1; padding:1rem; overflow-y:auto; background:var(--bg); display:flex; flex-direction:column; gap:1rem;">
            <div style="text-align:center; color:var(--text-3); font-size:0.85rem; margin-top:2rem;">Ask me anything about your students!</div>
        </div>
        <div style="padding:1rem; background:var(--surface); border-top:1px solid var(--border); display:flex; gap:0.5rem;">
            <input type="text" id="chatInput" placeholder="Type your question..." style="flex:1; padding:0.5rem; border:1px solid var(--border); border-radius:6px; background:var(--bg); color:var(--text); outline:none;" onkeypress="if(event.key==='Enter') sendChat()">
            <button style="background:var(--primary-dark); color:white; border:none; padding:0 1rem; border-radius:6px; cursor:pointer;" onclick="sendChat()"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>
</div>

<script>
// Chat widget initialized hidden via inline style override
document.getElementById('chatBox').style.display = 'none';

function toggleChat() {
    const box = document.getElementById('chatBox');
    box.style.display = box.style.display === 'none' ? 'flex' : 'none';
    if(box.style.display === 'flex') document.getElementById('chatInput').focus();
}

function appendMessage(msg, isUser) {
    const chat = document.getElementById('chatHistory');
    const bubble = document.createElement('div');
    bubble.style.maxWidth = '85%';
    bubble.style.padding = '0.75rem';
    bubble.style.borderRadius = '12px';
    bubble.style.fontSize = '0.9rem';
    bubble.style.lineHeight = '1.4';
    
    if(isUser) {
        bubble.style.alignSelf = 'flex-end';
        bubble.style.background = 'var(--primary)';
        bubble.style.color = 'var(--dark)';
        bubble.style.borderBottomRightRadius = '4px';
    } else {
        bubble.style.alignSelf = 'flex-start';
        bubble.style.background = 'var(--bg-3)';
        bubble.style.color = 'var(--text)';
        bubble.style.borderBottomLeftRadius = '4px';
    }
    
    // Simple markdown formatting for AI
    let formatted = escapeHtml(msg).replace(/\*\*(.*?)\*\*/g, '<b>$1</b>').replace(/\n/g, '<br>');
    bubble.innerHTML = formatted;
    
    chat.appendChild(bubble);
    chat.scrollTop = chat.scrollHeight;
}

function sendChat() {
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if(!msg) return;
    
    appendMessage(msg, true);
    input.value = '';
    
    const loadingId = 'loading-' + Date.now();
    const chat = document.getElementById('chatHistory');
    chat.insertAdjacentHTML('beforeend', `<div id="${loadingId}" style="align-self:flex-start; color:var(--text-3); font-size:0.8rem; padding:0.5rem;"><i class="bi bi-hourglass-split"></i> AI is thinking...</div>`);
    chat.scrollTop = chat.scrollHeight;
    
    apiFetch('/api/ai/chat-assistant', {
        method: 'POST',
        body: JSON.stringify({ message: msg })
    })
    .then(r => r.json())
    .then(j => {
        document.getElementById(loadingId).remove();
        if(!j.success) throw new Error(j.message);
        appendMessage(j.reply, false);
    }).catch(e => {
        document.getElementById(loadingId).remove();
        appendMessage('Error: ' + e.message, false);
    });
}

function clearChat() {
    apiFetch('/api/ai/chat-assistant', {
        method: 'POST',
        body: JSON.stringify({ clear: true })
    }).then(() => {
        document.getElementById('chatHistory').innerHTML = '<div style="text-align:center; color:var(--text-3); font-size:0.85rem; margin-top:2rem;">Chat cleared.</div>';
    });
}
</script>

@endsection
