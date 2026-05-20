@extends('layouts.admin')
@section('page-title', 'Overview')
@section('content')

<div class="kpi-grid" id="kpiGrid">
    <div class="kpi-card accent"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div><div class="kpi-value" id="kTotal">—</div><div class="kpi-label">Total Students</div></div>
    <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-person-dash-fill"></i></div><div class="kpi-value" id="kDropouts">—</div><div class="kpi-label">Total Dropouts</div></div>
    <div class="kpi-card accent"><div class="kpi-icon"><i class="bi bi-exclamation-triangle-fill"></i></div><div class="kpi-value" id="kHighRisk">—</div><div class="kpi-label">High Risk</div></div>
    <div class="kpi-card"><div class="kpi-icon"><i class="bi bi-percent"></i></div><div class="kpi-value" id="kPct">—</div><div class="kpi-label">Dropout %</div></div>
</div>

<!-- Admin AI & Project Information Section -->
<!-- <div class="card" style="background: var(--dark); color: var(--white); border-color: var(--primary);">
    <div class="card-header" style="background: var(--primary); color: var(--dark);">
        <span><i class="bi bi-info-circle-fill"></i> System Insights & Gemini AI Strategy</span>
    </div>
    <div class="card-body" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <div>
            <h4 style="color: var(--primary); margin-bottom: 1rem; font-weight: 800;">Analytics Overview</h4>
            <p style="color: #ccc; line-height: 1.6;">Our system monitors student data across all regions using **Gemini AI** to detect systemic dropout risks. By identifying patterns like 'Distance from School' and 'Socio-economic shifts', we provide government officials with high-level reporting to drive policy changes.</p>
        </div>
        <div style="border-left: 2px solid #333; padding-left: 2.5rem;">
            <h4 style="color: var(--primary); margin-bottom: 1rem; font-weight: 800;">Strategic Goals</h4>
            <p style="color: #ccc; margin-bottom: 0.5rem;"><i class="bi bi-arrow-right-short"></i> Reduce national dropout rates by 15% through early detection.</p>
            <p style="color: #ccc; margin-bottom: 0.5rem;"><i class="bi bi-arrow-right-short"></i> Standardize digital attendance across 500+ rural schools.</p>
            <p style="color: #ccc;"><i class="bi bi-arrow-right-short"></i> Deploy Gemini-powered automated reporting for state-wide audits.</p>
        </div>
    </div>
</div> -->

<div class="chart-grid">
    <div class="card">
        <div class="card-header"><span><i class="bi bi-gender-ambiguous"></i> Gender Distribution</span></div>
        <div class="card-body">
            <div class="progress-stats" id="genderStats">
                <div class="empty-state"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header primary"><span><i class="bi bi-bar-chart-fill"></i> Class-wise Students</span></div>
        <div class="card-body">
            <div class="progress-stats" id="classStats">
                <div class="empty-state"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
</div>

<div class="chart-grid">
    <div class="card">
        <div class="card-header primary"><span><i class="bi bi-diagram-3-fill"></i> Caste-wise Analysis</span></div>
        <div class="card-body">
            <div class="progress-stats" id="casteStats">
                <div class="empty-state"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span><i class="bi bi-chat-right-text-fill"></i> Dropout Reasons</span></div>
        <div class="card-body">
            <div class="progress-stats" id="reasonStats">
                <div class="empty-state"><i class="bi bi-hourglass-split"></i>Loading...</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header primary"><span><i class="bi bi-building-exclamation"></i> Top 5 High-Risk Schools</span></div>
    <div class="card-body" style="padding: 0;">
        <table>
            <thead>
                <tr>
                    <th>School</th>
                    <th>Students</th>
                    <th>High Risk</th>
                </tr>
            </thead>
            <tbody id="riskSchoolRows"></tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><span><i class="bi bi-clock-history"></i> Recent Dropouts</span></div>
    <div class="card-body" style="padding: 0;">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Class</th>
                    <th>School</th>
                    <th>Reason</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody id="recentDropRows"></tbody>
        </table>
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

apiFetch('/api/dashboard/admin').then(r => r.json()).then(j => {
    const d = j.data, o = d.overview;

    kTotal.textContent = o.total_students.toLocaleString();
    kDropouts.textContent = o.total_dropouts.toLocaleString();
    kHighRisk.textContent = o.high_risk_count.toLocaleString();
    kPct.textContent = o.dropout_percentage + '%';

    if (d.gender_wise && d.gender_wise.length) {
        const maxGender = Math.max(...d.gender_wise.map(x => x.total));
        genderStats.innerHTML = d.gender_wise.map(x =>
            buildProgressBar(x.gender.charAt(0).toUpperCase() + x.gender.slice(1), x.total, maxGender)
        ).join('');
    } else {
        genderStats.innerHTML = '<div class="empty-state">No data</div>';
    }

    if (d.class_wise && d.class_wise.length) {
        const maxClass = Math.max(...d.class_wise.map(x => x.total));
        classStats.innerHTML = d.class_wise.map(x =>
            buildProgressBar('Class ' + x.class, x.total, maxClass)
        ).join('');
    } else {
        classStats.innerHTML = '<div class="empty-state">No data</div>';
    }

    if (d.caste_wise && d.caste_wise.length) {
        const maxCaste = Math.max(...d.caste_wise.map(x => x.total));
        casteStats.innerHTML = d.caste_wise.map(x =>
            buildProgressBar(x.caste, x.total, maxCaste)
        ).join('');
    } else {
        casteStats.innerHTML = '<div class="empty-state">No data</div>';
    }

    if (d.dropout_reasons && d.dropout_reasons.length) {
        const maxReason = Math.max(...d.dropout_reasons.map(x => x.count));
        reasonStats.innerHTML = d.dropout_reasons.map(x =>
            buildProgressBar(x.reason, x.count, maxReason)
        ).join('');
    } else {
        reasonStats.innerHTML = '<div class="empty-state">No reasons recorded</div>';
    }

    if (d.top_5_high_risk_schools) {
        riskSchoolRows.innerHTML = d.top_5_high_risk_schools.map(s =>
            `<tr><td>${s.school_name || s.name}</td><td>${s.total_students}</td><td>${riskBadge('high')} ${s.high_risk_count}</td></tr>`
        ).join('');
    }

    if (d.recent_dropouts) {
        recentDropRows.innerHTML = d.recent_dropouts.map(s =>
            `<tr>
                <td>${s.name}</td>
                <td>Class ${s.class}</td>
                <td>${s.school ? s.school.name : '—'}</td>
                <td><span class="badge badge-medium" style="border-radius:0px;">${s.dropout_reason || 'No reason'}</span></td>
                <td>${new Date(s.dropout_date).toLocaleDateString()}</td>
            </tr>`
        ).join('');
    }
}).catch(err => {
    console.error('Dashboard error:', err);
});
</script>

@endsection
