@extends('layouts.admin')
@section('page-title', 'Schools')
@section('content')

<div id="schoolsGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(340px, 1fr)); gap:1.25rem;"></div>

<!-- AI Side Panel -->
<div id="aiPanel" style="position:fixed; top:0; right:-400px; width:400px; height:100vh; background:var(--surface); box-shadow:-4px 0 15px rgba(0,0,0,0.5); padding:2rem; transition:right 0.3s ease; z-index:1050; overflow-y:auto; border-left:1px solid var(--border);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h4 style="margin:0; font-weight:700;"><i class="bi bi-robot" style="color:var(--primary); margin-right:8px;"></i>AI Risk Predictor</h4>
        <button class="btn btn-sm" onclick="document.getElementById('aiPanel').style.right='-400px'" style="background:transparent; border:none; color:var(--text);"><i class="bi bi-x-lg"></i></button>
    </div>
    <div id="aiContent">
        <div style="text-align:center; padding:3rem 0; color:var(--text-3);">
            <div class="spinner" style="width:30px; height:30px; border:3px solid var(--primary); border-top-color:transparent; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 1rem;"></div>
            Analyzing school data...
        </div>
    </div>
</div>
<style>@keyframes spin { 100% { transform:rotate(360deg); } }</style>

<script>
apiFetch('/api/schools').then(r => r.json()).then(j => {
    const schools = j.data;
    if (!schools.length) {
        schoolsGrid.innerHTML = '<div class="empty-state"><i class="bi bi-building"></i>No schools found</div>';
        return;
    }
    schoolsGrid.innerHTML = schools.map(s => {
        const dropoutRate = s.students_count ? Math.round((s.dropout_count || 0) * 100 / s.students_count) : 0;
        const barColor = dropoutRate > 30 ? 'var(--danger)' : dropoutRate > 15 ? 'var(--warning)' : 'var(--primary)';
        return `<div class="card" style="overflow:hidden;">
            <div class="card-header">
                <span style="display:flex; align-items:center; gap:.5rem;"><i class="bi bi-building" style="color:var(--primary-dark)"></i> ${s.name}</span>
                <span class="badge badge-${dropoutRate > 30 ? 'high' : dropoutRate > 15 ? 'medium' : 'low'}">${dropoutRate}% dropout</span>
            </div>
            <div class="card-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem; margin-bottom:1rem;">
                    <div><div style="font-size:.75rem; color:var(--text-3); margin-bottom:.15rem;">Total Students</div><div style="font-weight:700; font-size:1.2rem; color:var(--text);">${s.students_count}</div></div>
                    <div><div style="font-size:.75rem; color:var(--text-3); margin-bottom:.15rem;">Dropouts</div><div style="font-weight:700; font-size:1.2rem; color:var(--danger);">${s.dropout_count || 0}</div></div>
                </div>
                <div style="margin-bottom:.75rem;">
                    <div style="display:flex; justify-content:space-between; font-size:.75rem; color:var(--text-3); margin-bottom:.3rem;">
                        <span>Dropout Rate</span><span>${dropoutRate}%</span>
                    </div>
                    <div style="height:6px; background:var(--bg-3); border-radius:3px; overflow:hidden;">
                        <div style="height:100%; width:${dropoutRate}%; background:${barColor}; border-radius:3px; transition:width .6s ease;"></div>
                    </div>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-top:1rem; padding-top:1rem; border-top:1px solid var(--border);">
                    <div style="display:flex; gap:.5rem; flex-wrap:wrap; font-size:.8rem; color:var(--text-2);">
                        <span><i class="bi bi-geo-alt"></i> ${s.area ? s.area.name : '—'}</span>
                    </div>
                    <button class="btn btn-sm" style="background:var(--primary-dark); color:white; border:none; padding:4px 10px; border-radius:4px; font-size:0.8rem;" onclick="predictRisk(${s.id}, '${s.name}')">
                        <i class="bi bi-magic"></i> Predict Risk
                    </button>
                </div>
            </div>
        </div>`;
    }).join('');
});

function predictRisk(schoolId, schoolName) {
    document.getElementById('aiPanel').style.right = '0';
    document.getElementById('aiContent').innerHTML = `
        <div style="text-align:center; padding:3rem 0; color:var(--text-3);">
            <div class="spinner" style="width:30px; height:30px; border:3px solid var(--primary); border-top-color:transparent; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 1rem;"></div>
            Analyzing ${schoolName}...
        </div>
    `;
    
    apiFetch('/api/ai/predict-school-risk', {
        method: 'POST',
        body: JSON.stringify({ school_id: schoolId })
    })
    .then(r => r.json())
    .then(j => {
        if (!j.success) throw new Error(j.message || 'Error');
        const data = j.data;
        const likelihoodColor = data.likelihood === 'High' ? 'var(--danger)' : data.likelihood === 'Medium' ? 'var(--warning)' : 'var(--success)';
        
        document.getElementById('aiContent').innerHTML = `
            <div style="background:${likelihoodColor}20; border:1px solid ${likelihoodColor}; border-radius:8px; padding:1.5rem; text-align:center; margin-bottom:1.5rem;">
                <div style="font-size:0.85rem; color:var(--text-2); text-transform:uppercase; letter-spacing:1px; margin-bottom:0.5rem;">Predicted Risk Level</div>
                <div style="font-size:2rem; font-weight:800; color:${likelihoodColor};">${data.likelihood}</div>
            </div>
            
            <h6 style="font-weight:700; margin-bottom:1rem; border-bottom:1px solid var(--border); padding-bottom:0.5rem;">At-Risk Groups</h6>
            <ul style="margin-bottom:1.5rem; padding-left:1.2rem; color:var(--text-2);">
                ${data.at_risk_groups.map(g => `<li style="margin-bottom:0.4rem;">${g}</li>`).join('')}
            </ul>
            
            <h6 style="font-weight:700; margin-bottom:1rem; border-bottom:1px solid var(--border); padding-bottom:0.5rem;">Recommended Interventions</h6>
            <ul style="padding-left:1.2rem; color:var(--text-2);">
                ${data.interventions.map(i => `<li style="margin-bottom:0.6rem;">${i}</li>`).join('')}
            </ul>
        `;
    })
    .catch(e => {
        document.getElementById('aiContent').innerHTML = `<div class="alert alert-danger">${e.message}</div>`;
    });
}
</script>

@endsection
