@extends('layouts.teacher')
@section('page-title', 'Attendance')
@section('content')

<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-header"><span><i class="bi bi-calendar-check-fill"></i> Bulk Attendance Entry</span></div>
    <div class="card-body">
        <div style="display:flex; gap:1rem; align-items:end; flex-wrap:wrap; margin-bottom:1.5rem;">
            <div>
                <label style="font-size:.8rem; font-weight:600; color:var(--text-2); display:block; margin-bottom:.3rem;">Select Date</label>
                <input type="date" id="attDate" style="padding:.6rem .75rem; background:var(--bg); border:1px solid var(--border); border-radius:8px; color:var(--text); font-size:.9rem; font-family:inherit; outline:none;">
            </div>
            <button class="btn-sm btn-primary-sm" onclick="loadStudents()" style="padding:.6rem 1.2rem;"><i class="bi bi-arrow-clockwise"></i> Load Students</button>
        </div>
        <div id="studentList"></div>
        <div id="submitArea" style="display:none; margin-top:1.5rem;">
            <button class="btn-sm btn-success-sm" onclick="saveAttendance()" style="padding:.65rem 1.5rem; font-size:.9rem;" id="saveBtn">
                <i class="bi bi-check-lg"></i> Submit Attendance
            </button>
            <p style="font-size:.8rem; color:var(--text-3); margin-top:.75rem;">
                <i class="bi bi-info-circle"></i> Marking <strong>Present/Late</strong> increases attendance %. Marking <strong>Absent</strong> decreases it.
            </p>
        </div>
    </div>
</div>

<style>
.att-row { display:flex; align-items:center; padding:.75rem 1rem; border-radius:10px; margin-bottom:.5rem;
    background:var(--bg); border:1px solid var(--border); transition:all .2s; }
.att-row:hover { border-color:var(--primary); }
.att-name { flex:1; font-weight:600; font-size:.9rem; color:var(--text); }
.att-class { width:80px; font-size:.8rem; color:var(--text-3); }
.att-pct { width:60px; font-size:.8rem; font-weight:600; color:var(--primary-dark); text-align:center; }
.att-options { display:flex; gap:.5rem; }
.att-radio { display:none; }
.att-label { padding:.4rem .85rem; border-radius:7px; font-size:.8rem; font-weight:600; cursor:pointer; border:1px solid var(--border);
    color:var(--text-3); transition:all .2s; }
.att-radio:checked + .att-label.present { background:rgba(34,197,94,.12); border-color:rgba(34,197,94,.3); color:var(--success); }
.att-radio:checked + .att-label.absent { background:rgba(239,68,68,.12); border-color:rgba(239,68,68,.3); color:var(--danger); }
.att-radio:checked + .att-label.late { background:rgba(245,158,11,.12); border-color:rgba(245,158,11,.3); color:var(--warning); }
</style>

<script>
let students = [];
async function loadStudents() {
    const date = document.getElementById('attDate').value;
    if (!date) { alert('Please select a date first.'); return; }

    const r = await apiFetch('/api/students?per_page=200');
    const j = await r.json();
    students = j.data;

    if (!students.length) {
        studentList.innerHTML = '<div class="empty-state"><i class="bi bi-people"></i>No students found</div>';
        return;
    }

    studentList.innerHTML = students.map(s => `<div class="att-row">
        <span class="att-name">${s.name}</span>
        <span class="att-class">Class ${s.class}-${s.section || ''}</span>
        <span class="att-pct">${s.attendance_percentage}%</span>
        <div class="att-options">
            <input type="radio" name="att_${s.id}" value="present" id="p_${s.id}" class="att-radio" checked>
            <label for="p_${s.id}" class="att-label present"><i class="bi bi-check-lg"></i> Present</label>
            <input type="radio" name="att_${s.id}" value="absent" id="a_${s.id}" class="att-radio">
            <label for="a_${s.id}" class="att-label absent"><i class="bi bi-x-lg"></i> Absent</label>
            <input type="radio" name="att_${s.id}" value="late" id="l_${s.id}" class="att-radio">
            <label for="l_${s.id}" class="att-label late"><i class="bi bi-clock"></i> Late</label>
        </div>
    </div>`).join('');

    document.getElementById('submitArea').style.display = 'block';
}

async function saveAttendance() {
    const date = document.getElementById('attDate').value;
    const btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';

    const records = students.map(s => ({
        student_id: s.id,
        status: document.querySelector(`input[name=att_${s.id}]:checked`).value
    }));

    try {
        const r = await apiFetch('/api/attendance/bulk', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ date, records })
        });
        const j = await r.json();
        alert(j.message || 'Attendance saved! Attendance percentages have been updated.');
        // Reload to show updated attendance percentages
        loadStudents();
    } catch (err) {
        alert('Error saving attendance.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Submit Attendance';
    }
}
</script>

@endsection
