@extends('layouts.teacher')
@section('page-title', 'My Students')
@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap; gap:.75rem;">
    <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
        <input type="text" id="fSearch" placeholder="Search student..." onkeyup="debounceSearch()" style="padding:.65rem 1rem; background:var(--gray); border:2px solid var(--dark); border-radius:0px; color:var(--dark); font-size:1rem; outline:none; min-width:250px; font-family:inherit;">
        <select id="fRisk" onchange="loadStudents()" style="padding:.65rem 1rem; background:var(--gray); border:2px solid var(--dark); border-radius:0px; color:var(--dark); font-size:1rem; outline:none; font-family:inherit;">
            <option value="">All Risk</option><option value="high">High</option><option value="medium">Medium</option><option value="low">Low</option>
        </select>
    </div>
    <a href="/teacher/students/new" class="btn btn-dark" style="text-decoration:none; padding:.65rem 1.5rem; border-radius:0px; font-weight:700;"><i class="bi bi-plus-lg"></i> Add Student</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table>
            <thead><tr><th>Name</th><th>Class</th><th>Gender</th><th>Marks %</th><th>Attend %</th><th>Risk</th><th>Status</th><th>Dropout Reason</th><th>Actions</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</div>

<div style="display:flex; justify-content:space-between; align-items:center; margin-top:1rem; color:var(--text-3); font-size:.85rem;">
    <span id="paginationInfo"></span>
    <div style="display:flex; gap:.5rem;" id="paginationBtns"></div>
</div>

<div id="editModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:1200; align-items:center; justify-content:center; padding:1rem;">
    <div class="card" style="width:100%; max-width:640px; border-radius:0px; border:2px solid var(--dark);">
        <div class="card-header" style="background:var(--white); border-bottom:2px solid var(--dark); color:var(--dark); display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem;">
            <span style="font-weight:800; text-transform:uppercase; letter-spacing:0.05em;"><i class="bi bi-pencil-square"></i> Update Student Data</span>
            <button style="background:none; border:none; color:var(--dark); font-size:1.5rem; cursor:pointer;" onclick="closeEditModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="card-body">
            <div id="editErrorBox" style="background:rgba(239,68,68,.08); border:1px solid rgba(239,68,68,.25); border-radius:10px; padding:.75rem 1rem; margin-bottom:1rem; display:none;"></div>
            <input type="hidden" id="eStudentId">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:.9rem;">
                <div class="fg"><label>Name</label><input type="text" id="eName"></div>
                <div class="fg"><label>Email</label><input type="email" id="eEmail"></div>
                <div class="fg"><label>Class</label><input type="number" id="eClass"></div>
                <div class="fg"><label>Section</label><input type="text" id="eSection"></div>
                <div class="fg"><label>Marks %</label><input type="number" id="eMarks" step="0.01"></div>
                <div class="fg"><label>Attendance %</label><input type="number" id="eAttend" step="0.01"></div>
                <div class="fg">
                    <label>Status</label>
                    <select id="eStatus" onchange="toggleEditDropoutFields()">
                        <option value="active">Active</option>
                        <option value="dropout">Dropout</option>
                        <option value="transferred">Transferred</option>
                    </select>
                </div>
                <div class="fg edit-dropout-field" style="display:none;">
                    <label>Dropout Date</label>
                    <input type="date" id="eDropDate">
                </div>
                <div class="fg edit-dropout-field" style="display:none; grid-column:1/-1;">
                    <label>Dropout Reason</label>
                    <textarea id="eDropReason" rows="2" placeholder="Reason..."></textarea>
                </div>
                <div class="fg" style="grid-column:1/-1;">
                    <label>Remarks</label>
                    <textarea id="eRemarks" rows="2"></textarea>
                </div>
            </div>
            <div style="margin-top:1.5rem; display:flex; justify-content:flex-end; gap:.5rem;">
                <button class="btn" style="background:var(--dark); color:var(--white); border:2px solid var(--dark); border-radius:0px; padding:.5rem 1.5rem; font-weight:700; cursor:pointer;" id="saveEditBtn" onclick="saveStudentUpdate()"><i class="bi bi-check-lg"></i> Save</button>
            </div>
        </div>
    </div>
        </div>
    </div>
</div>

<!-- AI Modals -->
<div id="aiModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:1200; align-items:center; justify-content:center; padding:1rem;">
    <div class="card" style="width:100%; max-width:800px; max-height:90vh; display:flex; flex-direction:column; border-radius:0px; border:2px solid var(--dark);">
        <div class="card-header" style="background:var(--white); border-bottom:2px solid var(--dark); color:var(--dark); display:flex; justify-content:space-between; align-items:center; padding:1rem 1.5rem;">
            <span id="aiModalTitle" style="font-weight:800; text-transform:uppercase; letter-spacing:0.05em;"><i class="bi bi-robot"></i> AI Analysis</span>
            <button style="background:none; border:none; color:var(--dark); font-size:1.5rem; cursor:pointer;" onclick="document.getElementById('aiModal').style.display='none'"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="card-body" id="aiModalBody" style="overflow-y:auto; padding:2rem; flex:1;"></div>
    </div>
</div>

<style>
.reason-pill { display:inline-block; max-width:260px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; padding:.2rem .55rem; border-radius:999px; background:rgba(132,204,22,.12); color:var(--primary-dark); font-size:.75rem; }
.reason-empty { color:#9ca3af; font-size:.8rem; }
.fg { display:flex; flex-direction:column; }
.fg label { font-size:.8rem; font-weight:700; color:var(--dark); margin-bottom:.3rem; text-transform:uppercase; letter-spacing:0.05em; }
.fg input, .fg select, .fg textarea { padding:.65rem .75rem; background:var(--gray); border:2px solid var(--dark); border-radius:0px; color:var(--dark); font-size:.9rem; font-family:inherit; outline:none; transition: all 0.2s; }
.fg input:focus, .fg select:focus, .fg textarea:focus { background:var(--white); box-shadow: 3px 3px 0 var(--primary); }
</style>

<script>
let searchTimer;
let currentStudents = [];
function debounceSearch() { clearTimeout(searchTimer); searchTimer = setTimeout(loadStudents, 350); }

function loadStudents(page = 1) {
    const params = new URLSearchParams({ per_page: 20, page });
    const risk = document.getElementById('fRisk').value;
    if (risk) params.append('risk_level', risk);
    const search = document.getElementById('fSearch').value;
    if (search) params.append('search', search);

    apiFetch('/api/students?' + params).then(r => r.json()).then(j => {
        const students = j.data;
        currentStudents = students;
        const pg = j.meta?.pagination || {};
        if (!students.length) {
            rows.innerHTML = '<tr><td colspan="9" class="empty-state"><i class="bi bi-inbox"></i>No students found</td></tr>';
        } else {
            rows.innerHTML = students.map(s => `<tr>
                <td style="font-weight:600;">${s.name}</td>
                <td>${s.class}-${s.section || ''}</td>
                <td>${s.gender}</td>
                <td>${s.marks_percentage}%</td>
                <td>${s.attendance_percentage}%</td>
                <td>${riskBadge(s.risk_level)}</td>
                <td>${statusBadge(s.status)}</td>
                <td>${s.dropout_reason ? `<span class="reason-pill" title="${escapeHtml(s.dropout_reason)}">${escapeHtml(s.dropout_reason)}</span>` : '<span class="reason-empty">—</span>'}</td>
                <td>
                    <div style="display:flex; gap:0.25rem;">
                        <button class="btn btn-sm" style="background:var(--primary); color:var(--dark); font-weight:600; border:2px solid var(--dark); border-radius:0px; padding:4px 8px;" onclick="viewScorecard(${s.id})" title="View Risk Scorecard"><i class="bi bi-person-lines-fill"></i></button>
                        <button class="btn btn-sm" style="background:var(--dark); color:white; border:2px solid var(--dark); border-radius:0px; padding:4px 8px;" onclick="explainRisk(${s.id})" title="AI Analysis"><i class="bi bi-robot"></i></button>
                        <button class="btn btn-sm" style="background:var(--white); color:var(--dark); border:2px solid var(--dark); border-radius:0px; padding:4px 8px;" onclick="generateLetter(${s.id})" title="Generate Parent Letter"><i class="bi bi-envelope-paper"></i></button>
                        <button class="btn btn-sm" style="background:var(--warning); color:var(--dark); border:2px solid var(--dark); border-radius:0px; padding:4px 8px;" onclick="sendAlertEmail(${s.id}, this)" title="Email Alert"><i class="bi bi-send-fill"></i></button>
                        <button class="btn btn-sm" style="background:var(--success); color:var(--dark); border:2px solid var(--dark); border-radius:0px; padding:4px 8px;" onclick="openEditModal(${s.id})" title="Update"><i class="bi bi-pencil-square"></i></button>
                    </div>
                </td>
            </tr>`).join('');
        }
        if (pg.total) {
            document.getElementById('paginationInfo').textContent = `Showing page ${pg.current_page} of ${pg.last_page} (${pg.total} total)`;
            let btns = '';
            if (pg.current_page > 1) btns += `<button class="btn-sm btn-primary-sm" onclick="loadStudents(${pg.current_page-1})"><i class="bi bi-chevron-left"></i></button>`;
            if (pg.current_page < pg.last_page) btns += `<button class="btn-sm btn-primary-sm" onclick="loadStudents(${pg.current_page+1})"><i class="bi bi-chevron-right"></i></button>`;
            document.getElementById('paginationBtns').innerHTML = btns;
        }
    });
}

function escapeHtml(str) {
    return String(str)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function toggleEditDropoutFields() {
    const show = document.getElementById('eStatus').value === 'dropout';
    document.querySelectorAll('.edit-dropout-field').forEach(el => { el.style.display = show ? 'flex' : 'none'; });
    if (!show) {
        document.getElementById('eDropDate').value = '';
        document.getElementById('eDropReason').value = '';
    }
}

function openEditModal(studentId) {
    const s = currentStudents.find(x => x.id === studentId);
    if (!s) return;
    document.getElementById('eStudentId').value = s.id;
    document.getElementById('eName').value = s.name || '';
    document.getElementById('eEmail').value = s.email || '';
    document.getElementById('eClass').value = s.class || '';
    document.getElementById('eSection').value = s.section || '';
    document.getElementById('eMarks').value = s.marks_percentage || 0;
    document.getElementById('eAttend').value = s.attendance_percentage || 0;
    document.getElementById('eStatus').value = s.status || 'active';
    document.getElementById('eDropDate').value = s.dropout_date || '';
    document.getElementById('eDropReason').value = s.dropout_reason || '';
    document.getElementById('eRemarks').value = s.remarks || '';
    document.getElementById('editErrorBox').style.display = 'none';
    toggleEditDropoutFields();
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

async function saveStudentUpdate() {
    const id = document.getElementById('eStudentId').value;
    const status = document.getElementById('eStatus').value;
    const payload = {
        name: document.getElementById('eName').value,
        email: document.getElementById('eEmail').value || null,
        class: parseInt(document.getElementById('eClass').value),
        section: document.getElementById('eSection').value,
        marks_percentage: parseFloat(document.getElementById('eMarks').value),
        attendance_percentage: parseFloat(document.getElementById('eAttend').value),
        status,
        dropout_date: status === 'dropout' ? (document.getElementById('eDropDate').value || null) : null,
        dropout_reason: status === 'dropout' ? (document.getElementById('eDropReason').value || null) : null,
        remarks: document.getElementById('eRemarks').value || null,
    };

    const btn = document.getElementById('saveEditBtn');
    const errorBox = document.getElementById('editErrorBox');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
    errorBox.style.display = 'none';

    try {
        const r = await apiFetch('/api/students/' + id, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const j = await r.json();
        if (!r.ok) {
            const msgs = [];
            if (j.errors && typeof j.errors === 'object') {
                Object.values(j.errors).forEach(arr => arr.forEach(m => msgs.push(m)));
            } else {
                msgs.push(j.message || 'Update failed.');
            }
            errorBox.innerHTML = msgs.map(m => `<p style="color:var(--danger); font-size:.85rem; margin:.15rem 0;"><i class="bi bi-exclamation-circle"></i> ${m}</p>`).join('');
            errorBox.style.display = 'block';
            return;
        }
        closeEditModal();
        loadStudents();
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Save';
    }
}

async function deleteStudent(id) {
    if (!confirm('Are you sure you want to delete this student?')) return;
    const r = await apiFetch('/api/students/' + id, { method: 'DELETE' });
    const j = await r.json();
    alert(j.message);
    loadStudents();
}

loadStudents();

async function sendAlertEmail(studentId, btn) {
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
    btn.disabled = true;
    try {
        const r = await apiFetch(`/api/students/${studentId}/send-alert`, { method: 'POST' });
        const j = await r.json();
        if (!r.ok) throw new Error(j.message || 'Failed to send alert');
        alert(j.message || 'Alert sent!');
        btn.innerHTML = '<i class="bi bi-check2"></i>';
    } catch(e) {
        alert(e.message);
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

function showLoadingModal(title) {
    document.getElementById('aiModalTitle').innerHTML = `<i class="bi bi-robot"></i> ${title}`;
    document.getElementById('aiModalBody').innerHTML = `<div style="text-align:center; padding:4rem 0;"><div class="spinner" style="width:40px; height:40px; border:4px solid var(--primary); border-top-color:transparent; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 1rem;"></div><div style="color:var(--text-2);">Generating AI response...</div></div>`;
    document.getElementById('aiModal').style.display = 'flex';
}
function styleSpinner() { if(!document.getElementById('spinStyle')) document.head.insertAdjacentHTML('beforeend', '<style id="spinStyle">@keyframes spin { 100% { transform:rotate(360deg); } }</style>'); }
styleSpinner();

function explainRisk(studentId) {
    const s = currentStudents.find(x => x.id === studentId);
    showLoadingModal(`Risk Explainer: ${s.name}`);
    apiFetch('/api/ai/explain-student-risk', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ student_id: studentId }) })
    .then(r => r.json()).then(j => {
        if(!j.success) throw new Error(j.message);
        const data = j.data;
        document.getElementById('aiModalBody').innerHTML = `
            <div style="background:var(--bg-3); padding:1.5rem; border-radius:8px; margin-bottom:1rem; border-left:4px solid var(--primary);">
                <h5 style="margin-bottom:0.5rem; font-weight:700;">Why is ${s.name} at risk?</h5>
                <p style="color:var(--text-2); margin:0;">${data.why_at_risk}</p>
            </div>
            
            <h6 style="font-weight:700; color:var(--danger);"><i class="bi bi-exclamation-triangle"></i> Top 3 Warning Signs</h6>
            <ul style="color:var(--text-2); margin-bottom:1.5rem;">${data.warning_signs.map(x=>`<li>${x}</li>`).join('')}</ul>
            
            <h6 style="font-weight:700; color:var(--success);"><i class="bi bi-check-circle"></i> Actions (Next 30 Days)</h6>
            <ul style="color:var(--text-2); margin-bottom:1.5rem;">${data.actions.map(x=>`<li>${x}</li>`).join('')}</ul>
            
            <div style="background:var(--warning)20; border:1px solid var(--warning); padding:1rem; border-radius:8px;">
                <h6 style="font-weight:700; color:var(--warning);"><i class="bi bi-telephone"></i> Parent Contact Recommendation</h6>
                <p style="color:var(--text-2); margin:0; font-size:0.9rem;">${data.parent_contact}</p>
            </div>
        `;
    }).catch(e => { document.getElementById('aiModalBody').innerHTML = `<div class="alert alert-danger">${e.message}</div>`; });
}

function generateLetter(studentId) {
    const s = currentStudents.find(x => x.id === studentId);
    showLoadingModal(`Letter Generator: ${s.name}`);
    apiFetch('/api/ai/generate-parent-letter', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ student_id: studentId }) })
    .then(r => r.json()).then(j => {
        if(!j.success) throw new Error(j.message);
        const data = j.data;
        document.getElementById('aiModalBody').innerHTML = `
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                        <h6 style="font-weight:700; margin:0;">English Version</h6>
                        <div>
                            <button class="btn btn-sm" style="background:var(--white); color:var(--dark); border:2px solid var(--dark); border-radius:0px; font-weight:700; cursor:pointer;" onclick="navigator.clipboard.writeText(document.getElementById('enLetter').innerText); alert('Copied!')"><i class="bi bi-copy"></i></button>
                        </div>
                    </div>
                    <div id="enLetter" style="background:var(--bg); border:1px solid var(--border); padding:1.5rem; border-radius:8px; white-space:pre-wrap; font-family:serif; font-size:0.95rem; line-height:1.6; height:400px; overflow-y:auto;">${data.letter_english}</div>
                </div>
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                        <h6 style="font-weight:700; margin:0;">Hindi Version</h6>
                        <div>
                            <button class="btn btn-sm" style="background:var(--white); color:var(--dark); border:2px solid var(--dark); border-radius:0px; font-weight:700; cursor:pointer;" onclick="navigator.clipboard.writeText(document.getElementById('hiLetter').innerText); alert('Copied!')"><i class="bi bi-copy"></i></button>
                        </div>
                    </div>
                    <div id="hiLetter" style="background:var(--bg); border:1px solid var(--border); padding:1.5rem; border-radius:8px; white-space:pre-wrap; font-family:serif; font-size:0.95rem; line-height:1.6; height:400px; overflow-y:auto;">${data.letter_hindi}</div>
                </div>
            </div>
            <div style="text-align:center; margin-top:1.5rem;">
                <button class="btn" style="background:var(--dark); color:var(--white); border:2px solid var(--dark); border-radius:0px; padding:.75rem 2rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; cursor:pointer;" onclick="window.print()"><i class="bi bi-printer"></i> Print Letters</button>
            </div>
            <style>@media print { body * { visibility: hidden; } #aiModalBody, #aiModalBody * { visibility: visible; } #aiModalBody { position: absolute; left: 0; top: 0; width: 100%; } button { display:none; } }</style>
        `;
    }).catch(e => { document.getElementById('aiModalBody').innerHTML = `<div class="alert alert-danger">${e.message}</div>`; });
}

function viewScorecard(studentId, forceRefresh = false) {
    const s = currentStudents.find(x => x.id === studentId);
    showLoadingModal(`Risk Scorecard: ${s.name}`);
    
    let url = '/api/ai/student-scorecard';
    apiFetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ student_id: studentId, refresh: forceRefresh }) })
    .then(r => r.json()).then(j => {
        if(!j.success) throw new Error(j.message);
        const data = j.data;
        const colorClass = data.overall_score <= 40 ? 'var(--success)' : data.overall_score <= 70 ? 'var(--warning)' : 'var(--danger)';
        
        const bar = (score, label) => `
            <div style="margin-bottom:1rem;">
                <div style="display:flex; justify-content:space-between; font-size:0.85rem; font-weight:600; margin-bottom:0.25rem;">
                    <span>${label}</span>
                    <span style="color:${score <= 40 ? 'var(--success)' : score <= 70 ? 'var(--warning)' : 'var(--danger)'}">${score}%</span>
                </div>
                <div style="height:8px; background:var(--bg-3); border-radius:4px; overflow:hidden;">
                    <div style="height:100%; width:${score}%; background:${score <= 40 ? 'var(--success)' : score <= 70 ? 'var(--warning)' : 'var(--danger)'};"></div>
                </div>
            </div>
        `;
        
        document.getElementById('aiModalBody').innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                <div style="font-size:0.8rem; color:var(--dark); font-weight:700;"><i class="bi bi-clock-history"></i> Last analyzed: ${j.date}</div>
                <button class="btn btn-sm" style="background:var(--white); color:var(--dark); font-weight:700; border:2px solid var(--dark); border-radius:0px; padding:4px 12px; cursor:pointer; text-transform:uppercase; font-size:0.75rem;" onclick="viewScorecard(${studentId}, true)"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
            </div>
            
            <div style="text-align:center; padding:1.5rem; border-radius:12px; background:${colorClass}15; border:1px solid ${colorClass}; margin-bottom:2rem;">
                <div style="font-size:0.9rem; font-weight:700; color:var(--text-2); text-transform:uppercase;">Overall Risk Score</div>
                <div style="font-size:3rem; font-weight:900; color:${colorClass};">${data.overall_score}<span style="font-size:1rem; color:var(--text-3);">/100</span></div>
            </div>
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
                <div>
                    <h6 style="font-weight:700; border-bottom:1px solid var(--border); padding-bottom:0.5rem; margin-bottom:1rem;">Risk Breakdown</h6>
                    ${bar(data.attendance_risk.score, 'Attendance Risk')}
                    ${bar(data.academic_risk.score, 'Academic Risk')}
                    ${bar(data.socioeconomic_risk.score, 'Socioeconomic Risk')}
                    ${bar(data.engagement_risk.score, 'Engagement Risk')}
                </div>
                <div>
                    <h6 style="font-weight:700; border-bottom:1px solid var(--border); padding-bottom:0.5rem; margin-bottom:1rem;">Insights</h6>
                    <ul style="font-size:0.85rem; color:var(--text-2); padding-left:1.2rem;">
                        <li style="margin-bottom:0.5rem;">${data.attendance_risk.reason}</li>
                        <li style="margin-bottom:0.5rem;">${data.academic_risk.reason}</li>
                        <li style="margin-bottom:0.5rem;">${data.socioeconomic_risk.reason}</li>
                        <li style="margin-bottom:0.5rem;">${data.engagement_risk.reason}</li>
                    </ul>
                    <div style="margin-top:1.5rem; padding:1rem; background:var(--bg); border:1px solid var(--border); border-left:4px solid var(--primary); border-radius:6px;">
                        <span style="font-weight:700;">Final Verdict:</span> ${data.final_verdict} <br>
                        <span style="font-size:0.8rem; color:var(--text-3);">Confidence: ${data.confidence_level}</span>
                    </div>
                </div>
            </div>
        `;
    }).catch(e => { document.getElementById('aiModalBody').innerHTML = `<div class="alert alert-danger">${e.message}</div>`; });
}
</script>

@endsection
