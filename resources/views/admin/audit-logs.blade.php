@extends('layouts.admin')
@section('page-title', 'Audit Logs')
@section('content')

<div class="card">
    <div class="card-header">
        <span><i class="bi bi-journal-text"></i> Activity Log</span>
        <span id="logCount" style="font-size:.8rem; color:var(--text-3);"></span>
    </div>
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table>
            <thead><tr><th>User</th><th>Action</th><th>Model</th><th>Record ID</th><th>IP</th><th>Date</th><th></th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</div>

<style>
.action-badge { padding: .25rem .65rem; border-radius: 6px; font-size: .75rem; font-weight: 600; }
.action-created { background: rgba(34,197,94,.1); color: var(--success); }
.action-updated { background: rgba(132,204,22,.1); color: var(--primary-dark); }
.action-deleted { background: rgba(239,68,68,.1); color: var(--danger); }
.detail-row { background: #161616; }
.detail-row td { padding: .5rem 1rem; font-size: .8rem; color: #d1d5db; }
.toggle-btn { background: none; border: 1px solid var(--border); color: var(--text-2); border-radius: 6px; padding: .2rem .5rem;
    cursor: pointer; font-size: .75rem; transition: all .2s; }
.toggle-btn:hover { border-color: var(--primary); color: #fff; background: rgba(132,204,22,.16); }
.reason-chip { display:inline-block; padding:.15rem .45rem; border-radius:999px; font-size:.72rem; background:rgba(132,204,22,.16); color:var(--primary); }
.json-panel { background:#fff; border:1px solid #e5e7eb; border-radius:10px; padding:.6rem .75rem; }
.json-title { color:#111827; font-weight:700; }
.json-pre { margin:.25rem 0 0; white-space:pre-wrap; word-break:break-all; font-size:.75rem; color:#111827; }
</style>

<script>
apiFetch('/api/audit-logs').then(r => r.json()).then(j => {
    const logs = j.data;
    logCount.textContent = `${logs.length} entries`;
    if (!logs.length) {
        rows.innerHTML = '<tr><td colspan="7" class="empty-state"><i class="bi bi-journal"></i>No audit logs found</td></tr>';
        return;
    }
    rows.innerHTML = logs.map((a, i) => {
        const actionClass = a.action === 'created' ? 'action-created' : a.action === 'updated' ? 'action-updated' : 'action-deleted';
        const modelName = (a.model_type || '').split('\\').pop() || a.model_type;
        const dateStr = new Date(a.created_at).toLocaleString();
        const reasonBefore = getDropoutReason(a.old_values);
        const reasonAfter = getDropoutReason(a.new_values);
        const reasonLabel = reasonAfter || reasonBefore;
        return `<tr>
            <td style="font-weight:600;">${a.user?.name || '—'}</td>
            <td><span class="action-badge ${actionClass}">${a.action}</span></td>
            <td>${modelName}${reasonLabel ? ` <span class="reason-chip" title="${reasonLabel}">Reason</span>` : ''}</td>
            <td>#${a.model_id}</td>
            <td style="font-family:monospace; font-size:.8rem;">${a.ip_address || '—'}</td>
            <td style="font-size:.8rem; color:var(--text-2);">${dateStr}</td>
            <td><button class="toggle-btn" onclick="toggleDetail(${i})"><i class="bi bi-chevron-down"></i></button></td>
        </tr>
        <tr class="detail-row" id="detail-${i}" style="display:none;">
            <td colspan="7">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="json-panel"><strong class="json-title">Old Values:</strong><pre class="json-pre">${JSON.stringify(a.old_values, null, 2) || 'null'}</pre></div>
                    <div class="json-panel"><strong class="json-title">New Values:</strong><pre class="json-pre">${JSON.stringify(a.new_values, null, 2) || 'null'}</pre></div>
                </div>
            </td>
        </tr>`;
    }).join('');
});

function toggleDetail(i) {
    const row = document.getElementById('detail-' + i);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}

function getDropoutReason(values) {
    if (!values || typeof values !== 'object') return null;
    return values.dropout_reason || null;
}
</script>

@endsection
