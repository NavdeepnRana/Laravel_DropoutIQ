@extends('layouts.teacher')
@section('page-title', 'Add Student')
@section('content')

<div class="card" style="width: 100%; min-height: calc(100vh - 160px); display: flex; flex-direction: column;">
    <div class="card-header primary"><span><i class="bi bi-person-plus-fill"></i> New Student Registration</span></div>
    <div class="card-body" style="flex: 1; padding: 3rem;">
        <div id="errorBox" style="background:rgba(239,68,68,.08); border:2px solid var(--danger); border-radius:0px; padding:1rem; margin-bottom:2rem; display:none;"></div>
        <div id="successBox" style="background:rgba(34,197,94,.08); border:2px solid var(--success); border-radius:0px; padding:1rem; margin-bottom:2rem; display:none;"><p style="color:var(--success); font-size:1rem; font-weight:700;"><i class="bi bi-check-circle"></i> Student added successfully! Redirecting...</p></div>

        <form onsubmit="submitStudent(event)" id="studentForm" style="max-width: 1000px;">
            <!-- Personal Info -->
            <div style="font-size:1rem; font-weight:800; color:var(--dark); text-transform:uppercase; letter-spacing:.05em; margin-bottom:1.5rem; padding-bottom:.75rem; border-bottom:2px solid var(--dark); display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-person-bounding-box"></i> Personal Details
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:2rem; margin-bottom:2.5rem;">
                <div class="fg">
                    <label>Full Name *</label>
                    <input type="text" id="sName" placeholder="Enter full name" required>
                </div>
                <div class="fg">
                    <label>Email Address</label>
                    <input type="email" id="sEmail" placeholder="student@example.com">
                </div>
                <div class="fg">
                    <label>Age *</label>
                    <input type="number" id="sAge" min="5" max="25" placeholder="e.g. 14" required>
                </div>
                <div class="fg">
                    <label>Gender *</label>
                    <select id="sGender"><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select>
                </div>
                <div class="fg">
                    <label>Caste *</label>
                    <select id="sCaste"><option value="SC">SC</option><option value="ST">ST</option><option value="OBC">OBC</option><option value="General">General</option></select>
                </div>
            </div>

            <!-- Academic Info -->
            <div style="font-size:1rem; font-weight:800; color:var(--dark); text-transform:uppercase; letter-spacing:.05em; margin-bottom:1.5rem; padding-bottom:.75rem; border-bottom:2px solid var(--dark); display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-mortarboard"></i> Academic Record
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:2rem; margin-bottom:2.5rem;">
                <div class="fg">
                    <label>Class (1-12) *</label>
                    <input type="number" id="sClass" min="1" max="12" placeholder="Class" required>
                </div>
                <div class="fg">
                    <label>Section *</label>
                    <input type="text" id="sSection" placeholder="A, B..." maxlength="5" required>
                </div>
                <div class="fg">
                    <label>Current Marks (%) *</label>
                    <input type="number" id="sMarks" min="0" max="100" step="0.01" placeholder="Academic performance" required>
                </div>
                <div class="fg">
                    <label>Attendance Rate (%) *</label>
                    <input type="number" id="sAttend" min="0" max="100" step="0.01" placeholder="Presence percentage" required>
                </div>
            </div>

            <!-- Family Info -->
            <div style="font-size:1rem; font-weight:800; color:var(--dark); text-transform:uppercase; letter-spacing:.05em; margin-bottom:1.5rem; padding-bottom:.75rem; border-bottom:2px solid var(--dark); display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-house-door"></i> Family & Background
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:2rem; margin-bottom:2.5rem;">
                <div class="fg">
                    <label>Annual Family Income (₹)</label>
                    <input type="number" id="sFamilyIncome" placeholder="Total yearly income">
                </div>
                <div class="fg">
                    <label>Parental Education</label>
                    <select id="sParentEdu"><option value="">Select Level</option><option>Primary</option><option>Secondary</option><option>Graduate</option><option>Post Graduate</option><option>None</option></select>
                </div>
                <div class="fg">
                    <label>Parental Occupation</label>
                    <input type="text" id="sParentOcc" placeholder="e.g. Daily Wage Laborer">
                </div>
            </div>

            <!-- Status -->
            <div style="font-size:1rem; font-weight:800; color:var(--dark); text-transform:uppercase; letter-spacing:.05em; margin-bottom:1.5rem; padding-bottom:.75rem; border-bottom:2px solid var(--dark); display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-activity"></i> Enrollment Status
            </div>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:2rem; margin-bottom:3rem;">
                <div class="fg">
                    <label>Current Status *</label>
                    <select id="sStatus" onchange="toggleDropout()"><option value="active">Active</option><option value="dropout">Dropout</option><option value="transferred">Transferred</option></select>
                </div>
                <div class="fg dropout-field" style="display:none;">
                    <label>Primary Reason for Dropout *</label>
                    <input type="text" id="sDropReason" placeholder="Reason for leaving">
                </div>
                <div class="fg dropout-field" style="display:none;">
                    <label>Effective Dropout Date *</label>
                    <input type="date" id="sDropDate">
                </div>
            </div>

            <button type="submit" id="submitBtn" class="btn btn-dark" style="padding:1.2rem 3rem; font-size:1.1rem; width: 100%; max-width: 300px;">
                <i class="bi bi-save"></i> Register Student
            </button>
        </form>
    </div>
</div>

<style>
.fg { display: flex; flex-direction: column; }
.fg label { font-size: .9rem; font-weight: 700; color: var(--dark); margin-bottom: .5rem; }
.fg input, .fg select { padding: .85rem 1rem; background: var(--gray); border: 2px solid var(--dark); border-radius: 0px;
    color: var(--dark); font-size: 1rem; font-family: inherit; outline: none; transition: all .2s; }
.fg input:focus, .fg select:focus { background: var(--white); box-shadow: 4px 4px 0 var(--primary); }
.fg select option { background: var(--white); }
</style>

<script>
function toggleDropout() {
    const show = document.getElementById('sStatus').value === 'dropout';
    document.querySelectorAll('.dropout-field').forEach(el => el.style.display = show ? 'flex' : 'none');
}

async function submitStudent(e) {
    e.preventDefault();
    const errorBox = document.getElementById('errorBox');
    const successBox = document.getElementById('successBox');
    const btn = document.getElementById('submitBtn');
    errorBox.style.display = 'none';
    successBox.style.display = 'none';
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split spin"></i> Processing...';

    const payload = {
        name: document.getElementById('sName').value,
        email: document.getElementById('sEmail').value || null,
        age: parseInt(document.getElementById('sAge').value),
        gender: document.getElementById('sGender').value,
        caste: document.getElementById('sCaste').value,
        class: parseInt(document.getElementById('sClass').value),
        section: document.getElementById('sSection').value,
        enrollment_date: new Date().toISOString().substring(0, 10),
        marks_percentage: parseFloat(document.getElementById('sMarks').value),
        attendance_percentage: parseFloat(document.getElementById('sAttend').value),
        status: document.getElementById('sStatus').value,
        family_income: document.getElementById('sFamilyIncome').value ? parseFloat(document.getElementById('sFamilyIncome').value) : null,
        parent_education: document.getElementById('sParentEdu').value || null,
        parent_occupation: document.getElementById('sParentOcc').value || null,
        dropout_reason: document.getElementById('sDropReason').value || null,
        dropout_date: document.getElementById('sDropDate').value || null,
    };

    try {
        const r = await apiFetch('/api/students', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const j = await r.json();

        if (!r.ok) {
            let msgs = [];
            if (j.errors) {
                Object.values(j.errors).forEach(arr => arr.forEach(m => msgs.push(m)));
            } else if (j.message) {
                msgs.push(j.message);
            }
            errorBox.innerHTML = msgs.map(m => `<p style="font-weight:700; margin:.2rem 0;"><i class="bi bi-exclamation-square"></i> ${m}</p>`).join('');
            errorBox.style.display = 'block';
            window.scrollTo({top: 0, behavior: 'smooth'});
            return;
        }

        successBox.style.display = 'block';
        document.getElementById('studentForm').reset();
        toggleDropout();
        window.scrollTo({top: 0, behavior: 'smooth'});
        setTimeout(() => { location.href = '/teacher/students'; }, 1500);
    } catch (err) {
        errorBox.innerHTML = '<p style="font-weight:700;"><i class="bi bi-exclamation-square"></i> Communication error with the server.</p>';
        errorBox.style.display = 'block';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save"></i> Register Student';
    }
}
</script>

<style>
.spin { animation: spin 1s linear infinite; display: inline-block; }
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>

@endsection
