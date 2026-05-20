@extends('layouts.admin')
@section('page-title', 'Areas')
@section('content')

<div style="display:flex; gap:1rem; align-items:center; margin-bottom:1.5rem; background:var(--surface); padding:1rem; border-radius:8px; border:1px solid var(--border);">
    <select id="area1Select" class="form-control" style="max-width:250px; background:var(--bg); color:var(--text); border:1px solid var(--border);"></select>
    <span style="color:var(--text-3); font-weight:700;">VS</span>
    <select id="area2Select" class="form-control" style="max-width:250px; background:var(--bg); color:var(--text); border:1px solid var(--border);"></select>
    <button class="btn" style="background:var(--primary-dark); color:white; border:none; padding:8px 16px; border-radius:6px; font-weight:600;" onclick="compareAreas()">
        <i class="bi bi-magic"></i> Compare with AI
    </button>
</div>

<div id="comparisonResult" style="display:none; margin-bottom:2rem; background:var(--surface); padding:1.5rem; border-radius:8px; border:1px solid var(--border);">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:2rem;">
        <div>
            <canvas id="comparisonChart" height="250"></canvas>
        </div>
        <div id="aiExplanation"></div>
    </div>
</div>

<div id="areasGrid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:1.25rem;"></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
apiFetch('/api/areas').then(r => r.json()).then(j => {
    const areas = j.data;
    if (!areas.length) {
        areasGrid.innerHTML = '<div class="empty-state"><i class="bi bi-geo-alt"></i>No areas found</div>';
        return;
    }
    areasGrid.innerHTML = areas.map(a => `<div class="card">
        <div class="card-header">
            <span style="display:flex; align-items:center; gap:.5rem;"><i class="bi bi-geo-alt-fill" style="color:var(--primary-dark)"></i> ${a.name}</span>
        </div>
        <div class="card-body">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; text-align:center;">
                <div>
                    <div style="font-size:1.4rem; font-weight:800; color:var(--primary-dark);">${a.schools_count}</div>
                    <div style="font-size:.75rem; color:var(--text-3);">Schools</div>
                </div>
                <div>
                    <div style="font-size:1.4rem; font-weight:800; color:var(--text);">${a.district || '—'}</div>
                    <div style="font-size:.75rem; color:var(--text-3);">District</div>
                </div>
                <div>
                    <div style="font-size:1.4rem; font-weight:800; color:var(--text-2);">${a.state || '—'}</div>
                    <div style="font-size:.75rem; color:var(--text-3);">State</div>
                </div>
            </div>
        </div>
    </div>`).join('');
    
    // Populate dropdowns
    const options = '<option value="">Select Area...</option>' + areas.map(a => `<option value="${a.id}">${a.name}</option>`).join('');
    document.getElementById('area1Select').innerHTML = options;
    document.getElementById('area2Select').innerHTML = options;
});

let compChart = null;

function compareAreas() {
    const a1 = document.getElementById('area1Select').value;
    const a2 = document.getElementById('area2Select').value;
    if(!a1 || !a2 || a1 === a2) return alert('Select two different areas');
    
    document.getElementById('comparisonResult').style.display = 'block';
    document.getElementById('aiExplanation').innerHTML = '<div style="padding:2rem; text-align:center;"><div class="spinner" style="width:30px; height:30px; border:3px solid var(--primary); border-top-color:transparent; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 1rem;"></div>Analyzing areas...</div>';
    
    apiFetch('/api/ai/compare-areas', {
        method: 'POST',
        body: JSON.stringify({ area1_id: a1, area2_id: a2 })
    })
    .then(r => r.json())
    .then(j => {
        if(!j.success) throw new Error(j.message);
        const data = j.ai_analysis;
        const s1 = j.stats.area1;
        const s2 = j.stats.area2;
        
        // Draw Chart
        const ctx = document.getElementById('comparisonChart').getContext('2d');
        if(compChart) compChart.destroy();
        compChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total Schools', 'Dropout Rate (%)', 'Avg Income (₹)'],
                datasets: [
                    { label: s1.name, data: [s1.total_schools, s1.dropout_rate, s1.avg_income/1000], backgroundColor: '#8a2be2' },
                    { label: s2.name, data: [s2.total_schools, s2.dropout_rate, s2.avg_income/1000], backgroundColor: '#ff6b6b' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } }, plugins: { legend: { labels: { color: '#ccc' } } } }
        });
        
        // Fill Explanation
        document.getElementById('aiExplanation').innerHTML = `
            <h4 style="font-weight:700; margin-bottom:1rem;"><i class="bi bi-robot" style="color:var(--primary); margin-right:8px;"></i>AI Area Analysis</h4>
            <div style="background:var(--bg-3); padding:1rem; border-radius:6px; margin-bottom:1rem;">
                <h6 style="color:var(--text); font-weight:700; margin-bottom:0.5rem;">Why the difference?</h6>
                <p style="color:var(--text-2); font-size:0.9rem; line-height:1.5; margin:0;">${data.explanation}</p>
            </div>
            <div style="background:var(--bg-3); padding:1rem; border-radius:6px; margin-bottom:1rem;">
                <h6 style="color:var(--text); font-weight:700; margin-bottom:0.5rem;">Socioeconomic Factors</h6>
                <p style="color:var(--text-2); font-size:0.9rem; line-height:1.5; margin:0;">${data.socioeconomic_factors}</p>
            </div>
            <div style="background:var(--bg-3); padding:1rem; border-radius:6px;">
                <h6 style="color:var(--text); font-weight:700; margin-bottom:0.5rem;">Recommended Actions</h6>
                <ul style="color:var(--text-2); font-size:0.9rem; margin:0; padding-left:1.2rem;">
                    ${data.recommended_actions.map(a => `<li>${a}</li>`).join('')}
                </ul>
            </div>
        `;
    }).catch(e => {
        document.getElementById('aiExplanation').innerHTML = `<div class="alert alert-danger">${e.message}</div>`;
    });
}
</script>

@endsection
