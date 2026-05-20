@extends('layouts.admin')
@section('page-title', 'Reports')
@section('content')

<div class="kpi-grid" id="reportKpis">
    <div class="kpi-card"><div class="kpi-icon indigo"><i class="bi bi-people-fill"></i></div><div class="kpi-data"><div class="kpi-value" id="rTotal">—</div><div class="kpi-label">Total Students</div></div></div>
    <div class="kpi-card"><div class="kpi-icon green"><i class="bi bi-person-check-fill"></i></div><div class="kpi-data"><div class="kpi-value" id="rActive">—</div><div class="kpi-label">Active Students</div></div></div>
    <div class="kpi-card"><div class="kpi-icon red"><i class="bi bi-person-dash-fill"></i></div><div class="kpi-data"><div class="kpi-value" id="rDropouts">—</div><div class="kpi-label">Dropouts</div></div></div>
</div>

<div class="chart-grid">
    <div class="card card-dark">
        <div class="card-header">
            <span><i class="bi bi-shield-exclamation"></i> Risk Breakdown</span>
            <button class="btn-sm btn-success-sm" onclick="exportCSV()"><i class="bi bi-download"></i> Export CSV</button>
        </div>
        <div class="card-body">
            <div class="progress-stats" id="riskStats">
                <div class="empty-state" style="color:#666;"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span><i class="bi bi-exclamation-diamond-fill"></i> At-Risk Students</span></div>
        <div class="card-body" style="max-height:400px; overflow-y:auto;">
            <table><thead><tr><th>Name</th><th>School</th><th>Risk</th><th>Marks</th><th>Attend</th></tr></thead><tbody id="riskRows"></tbody></table>
        </div>
    </div>
</div>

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

apiFetch('/api/reports/summary').then(r => r.json()).then(j => {
    const d = j.data;
    rTotal.textContent = (d.total_students || 0).toLocaleString();
    rActive.textContent = (d.active || 0).toLocaleString();
    rDropouts.textContent = (d.dropouts || 0).toLocaleString();

    if (d.by_risk && d.by_risk.length) {
        const order = { low: 0, medium: 1, high: 2 };
        const sorted = d.by_risk.sort((a, b) => (order[a.risk_level] || 0) - (order[b.risk_level] || 0));
        const maxRisk = Math.max(...sorted.map(x => x.total), 1);
        riskStats.innerHTML = sorted.map(x =>
            buildProgressBar(x.risk_level.charAt(0).toUpperCase() + x.risk_level.slice(1), x.total, maxRisk)
        ).join('');
    }
});

apiFetch('/api/reports/at-risk?per_page=50').then(r => r.json()).then(j => {
    const students = j.data;
    if (!students.length) {
        riskRows.innerHTML = '<tr><td colspan="5" class="empty-state">No at-risk students</td></tr>';
        return;
    }
    riskRows.innerHTML = students.map(s => `<tr>
        <td style="font-weight:600;">${s.name}</td>
        <td>${s.school ? s.school.name : '—'}</td>
        <td>${riskBadge(s.risk_level)}</td>
        <td>${s.marks_percentage}%</td>
        <td>${s.attendance_percentage}%</td>
    </tr>`).join('');
});

function exportCSV() {
    window.open('/api/reports/export?token=' + token, '_blank');
}
</script>

@endsection
