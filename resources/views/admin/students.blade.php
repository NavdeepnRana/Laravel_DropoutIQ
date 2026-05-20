@extends('layouts.admin')
@section('page-title', 'All Students')
@section('content')

<div class="filter-bar">
    <select id="fGender" onchange="loadStudents()"><option value="">All Genders</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select>
    <select id="fCaste" onchange="loadStudents()"><option value="">All Castes</option><option value="SC">SC</option><option value="ST">ST</option><option value="OBC">OBC</option><option value="General">General</option></select>
    <select id="fRisk" onchange="loadStudents()"><option value="">All Risk Levels</option><option value="high">High</option><option value="medium">Medium</option><option value="low">Low</option></select>
    <select id="fStatus" onchange="loadStudents()"><option value="">All Statuses</option><option value="active">Active</option><option value="dropout">Dropout</option><option value="transferred">Transferred</option></select>
    <input type="text" id="fSearch" placeholder="Search name..." onkeyup="debounceSearch()" style="min-width:180px;">
    <div style="flex:1;"></div>
    <button class="btn-sm btn-dark-sm" onclick="exportCSV()"><i class="bi bi-download"></i> Export CSV</button>
</div>

<div class="card">
    <div class="card-body" style="padding:0; overflow-x:auto;">
        <table>
            <thead><tr>
                <th>Name</th><th>School</th><th>Class</th><th>Gender</th><th>Caste</th><th>Marks %</th><th>Attend %</th><th>Risk</th><th>Status</th>
            </tr></thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</div>

<div style="display:flex; justify-content:space-between; align-items:center; margin-top:1rem; color:var(--text-3); font-size:.85rem;">
    <span id="paginationInfo"></span>
    <div style="display:flex; gap:.5rem;" id="paginationBtns"></div>
</div>

<script>
let searchTimer;
function debounceSearch() { clearTimeout(searchTimer); searchTimer = setTimeout(loadStudents, 350); }
let currentPage = 1;

function loadStudents(page = 1) {
    currentPage = page;
    const params = new URLSearchParams({ per_page: 10, page });
    ['fGender:gender', 'fCaste:caste', 'fRisk:risk_level', 'fStatus:status'].forEach(pair => {
        const [id, key] = pair.split(':');
        const val = document.getElementById(id).value;
        if (val) params.append(key, val);
    });
    const search = document.getElementById('fSearch').value;
    if (search) params.append('search', search);

    apiFetch('/api/students?' + params).then(r => r.json()).then(j => {
        const students = j.data;
        const pg = j.meta?.pagination || {};
        if (!students.length) {
            rows.innerHTML = '<tr><td colspan="9" class="empty-state"><i class="bi bi-inbox"></i>No students found</td></tr>';
        } else {
            rows.innerHTML = students.map(s => `<tr>
                <td style="font-weight:600;">${s.name}</td>
                <td>${s.school ? s.school.name : '—'}</td>
                <td>${s.class}-${s.section || ''}</td>
                <td>${s.gender}</td>
                <td>${s.caste}</td>
                <td>${s.marks_percentage}%</td>
                <td>${s.attendance_percentage}%</td>
                <td>${riskBadge(s.risk_level)}</td>
                <td>${statusBadge(s.status)}</td>
            </tr>`).join('');
        }
        // Pagination
        if (pg.total) {
            document.getElementById('paginationInfo').innerHTML = `Showing page <b>${pg.current_page}</b> of <b>${pg.last_page}</b> <span style="margin-left:0.5rem; opacity:0.6;">(${pg.total} total)</span>`;
            let btns = '';
            if (pg.current_page > 1) btns += `<button class="btn-sm btn-primary-sm btn-icon-sm" onclick="loadStudents(${pg.current_page-1})"><i class="bi bi-chevron-left"></i></button>`;
            
            // Page numbers
            for(let i=1; i<=pg.last_page; i++) {
                if (i === pg.current_page) {
                    btns += `<button class="btn-sm btn-dark-sm btn-icon-sm" disabled>${i}</button>`;
                } else if (i <= 3 || i > pg.last_page - 2 || (i > pg.current_page - 2 && i < pg.current_page + 2)) {
                    btns += `<button class="btn-sm btn-primary-sm btn-icon-sm" onclick="loadStudents(${i})">${i}</button>`;
                } else if (i === 4 || i === pg.last_page - 3) {
                    btns += `<span style="padding:0 0.5rem;">...</span>`;
                }
            }

            if (pg.current_page < pg.last_page) btns += `<button class="btn-sm btn-primary-sm btn-icon-sm" onclick="loadStudents(${pg.current_page+1})"><i class="bi bi-chevron-right"></i></button>`;
            document.getElementById('paginationBtns').innerHTML = btns;
        }
    });
}

function exportCSV() {
    window.open('/api/reports/export?token=' + token, '_blank');
}

loadStudents();
</script>

@endsection
