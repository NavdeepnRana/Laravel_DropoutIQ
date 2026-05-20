<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DropoutIQ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #f4f7f6;
            --surface: #ffffff;
            --surface-glass: #ffffff;
            --surface-hover: #f1f5f9;
            --surface-border: #e2e8f0;
            --sidebar-bg: #719b78;
            --primary: #719b78;
            --primary-gradient: linear-gradient(135deg, #719b78 0%, #5d8263 100%);
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --text: #1e293b;
            --text-muted: #64748b;
            --sidebar-text: #ffffff;
            --sidebar-text-muted: rgba(255,255,255,0.8);
            --sidebar-w: 280px;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; overflow-x: hidden; position: relative; }

        /* Background decors removed for cleaner UI */

        /* ── Sidebar ── */
        .sidebar { width: var(--sidebar-w); min-height: 100vh; background: var(--sidebar-bg); border-right: none;
            display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 100; transition: transform .3s ease; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header .logo { display: flex; align-items: center; gap: .75rem; font-weight: 700; font-size: 1.4rem; text-decoration: none; color: var(--sidebar-text); letter-spacing: -0.5px; }
        .sidebar-header .logo i { font-size: 1.6rem; color: var(--sidebar-text); }
        .sidebar-nav { flex: 1; padding: 2rem 0; overflow-y: auto; }
        
        .nav-section { padding: 0 1rem; margin-bottom: 1.5rem; }
        .nav-section-title { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--sidebar-text-muted); padding: .5rem 1rem; margin-bottom: 0.5rem; }
        .nav-item { display: flex; align-items: center; gap: .75rem; padding: 0.8rem 1rem; margin: 4px 0.5rem; border-radius: 12px;
            color: var(--sidebar-text-muted); font-size: 0.95rem; font-weight: 500; text-decoration: none; transition: all .3s ease; border: 1px solid transparent; }
        .nav-item:hover { background: rgba(255,255,255,0.1); color: var(--sidebar-text); }
        .nav-item.active { background: #ffffff; color: var(--primary); font-weight: 600; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .nav-item i { font-size: 1.2rem; width: 24px; text-align: center; }
        
        .sidebar-footer { padding: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.05); }
        .user-info { display: flex; align-items: center; gap: .75rem; }
        .user-avatar { width: 40px; height: 40px; border-radius: 12px; background: #ffffff;
            display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--primary); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .user-meta .uname { font-size: 0.95rem; font-weight: 600; color: var(--sidebar-text); line-height: 1.2; }
        .user-meta .urole { font-size: 0.75rem; color: var(--sidebar-text-muted); }

        /* ── Main ── */
        .main-wrap { flex: 1; margin-left: var(--sidebar-w); display: flex; flex-direction: column; }
        .topbar { height: 80px; background: var(--surface); border-bottom: 1px solid var(--surface-border);
            display: flex; align-items: center; justify-content: space-between; padding: 0 2.5rem; position: sticky; top: 0; z-index: 50; }
        .topbar-left h2 { font-size: 1.5rem; font-weight: 600; color: var(--text); letter-spacing: -0.5px; }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        
        .btn-icon { width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--surface-border); background: var(--surface);
            color: var(--text-muted); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all .3s; font-size: 1.1rem; }
        .btn-icon:hover { background: var(--primary); color: white; border-color: var(--primary); box-shadow: 0 4px 10px rgba(113, 155, 120, 0.2); }
        .btn-logout { background: transparent; color: var(--danger); font-weight: 600; text-decoration: none; border: none; cursor: pointer; font-family: inherit; font-size: 0.95rem; transition: 0.2s; padding: 0.5rem 1rem; border-radius: 8px; }
        .btn-logout:hover { background: rgba(239, 68, 68, 0.1); }

        .content { flex: 1; padding: 2.5rem; }

        /* ── Shared Component Styles ── */
        .card { background: var(--surface); border: 1px solid var(--surface-border); border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 2rem; overflow: hidden; }
        .card-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--surface-border); font-weight: 600; font-size: 1.1rem;
            display: flex; align-items: center; justify-content: space-between; background: var(--surface); }
        .card-header.primary { background: rgba(113, 155, 120, 0.1); color: var(--primary); border-bottom: none; }
        .card-body { padding: 1.5rem; }

        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; }
        .kpi-card { background: var(--surface); border: 1px solid var(--surface-border); border-radius: 16px; padding: 1.5rem;
            display: flex; flex-direction: column; gap: 1rem; transition: all .3s; position: relative; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .kpi-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 3px; background: transparent; transition: all 0.3s; }
        .kpi-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
        .kpi-card:hover::before { background: var(--primary); }
        .kpi-card.accent { background: rgba(113, 155, 120, 0.05); border-color: rgba(113, 155, 120, 0.2); }
        .kpi-card.accent::before { background: var(--primary); }
        
        .kpi-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; background: rgba(113, 155, 120, 0.1); color: var(--primary); }
        .kpi-card.accent .kpi-icon { background: var(--primary); color: white; box-shadow: 0 4px 10px rgba(113, 155, 120, 0.2); }
        .kpi-value { font-size: 2.2rem; font-weight: 700; line-height: 1; letter-spacing: -1px; color: var(--text); }
        .kpi-label { font-size: 0.9rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; }

        .chart-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem; }
        
        .badge { padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .badge-high { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .badge-medium { background: rgba(245, 158, 11, 0.1); color: #d97706; }
        .badge-low { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .badge-active { background: rgba(113, 155, 120, 0.1); color: var(--primary); }
        .badge-dropout { background: #f1f5f9; color: var(--text-muted); }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.25rem 1rem; border-bottom: 1px solid var(--surface-border); color: var(--text-muted); background: #f8fafc; }
        td { padding: 1.25rem 1rem; font-size: 0.95rem; border-bottom: 1px solid var(--surface-border); font-weight: 400; color: var(--text); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        .progress-stat-item { display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.25rem; }
        .progress-stat-label { font-size: 0.95rem; font-weight: 500; min-width: 140px; color: var(--text-muted); }
        .progress-stat-bar-wrap { flex: 1; height: 10px; background: #e2e8f0; border-radius: 5px; overflow: hidden; }
        .progress-stat-bar { height: 100%; background: var(--primary); border-radius: 5px; }
        .progress-stat-value { font-size: 1rem; font-weight: 600; min-width: 50px; text-align: right; color: var(--text); }

        .empty-state { text-align: center; padding: 4rem; color: var(--text-muted); font-weight: 500; }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.5; color: var(--text-muted); }

        @media (max-width: 1100px) {
            .chart-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
            .mobile-toggle { display: block; }
        }

        /* ── Advanced Form Controls ── */
        .filter-bar { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .filter-bar select, .filter-bar input { padding: 0.75rem 1.25rem; border: 1px solid var(--surface-border); border-radius: 8px; font-family: inherit; font-size: 0.95rem; font-weight: 500; outline: none; background: var(--surface); color: var(--text); transition: all 0.2s; }
        .filter-bar select:focus, .filter-bar input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(113, 155, 120, 0.15); }
        
        .btn-sm { padding: 0.6rem 1.25rem; border-radius: 8px; font-weight: 500; font-size: 0.9rem; border: none; cursor: pointer; transition: all 0.3s; font-family: inherit; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary-sm { background: var(--primary); color: white; box-shadow: 0 2px 6px rgba(113, 155, 120, 0.2); }
        .btn-primary-sm:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(113, 155, 120, 0.3); }
        .btn-dark-sm { background: var(--surface); color: var(--text); border: 1px solid var(--surface-border); }
        .btn-dark-sm:hover { background: #f8fafc; }
        .btn-success-sm { background: var(--success); color: white; }
        .btn-success-sm:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2); }
        .btn-icon-sm { width: 36px; height: 36px; padding: 0; justify-content: center; }
    </style>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="/" class="logo"><i class="bi bi-mortarboard-fill"></i><span>DropoutIQ</span></a>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>
            <a href="/admin/dashboard" class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="/admin/students" class="nav-item {{ request()->is('admin/students') ? 'active' : '' }}"><i class="bi bi-people-fill"></i> All Students</a>
            <a href="/admin/schools" class="nav-item {{ request()->is('admin/schools') ? 'active' : '' }}"><i class="bi bi-building-fill"></i> Schools</a>
            <a href="/admin/areas" class="nav-item {{ request()->is('admin/areas') ? 'active' : '' }}"><i class="bi bi-geo-alt-fill"></i> Areas</a>
        </div>
        <div class="nav-section">
            <div class="nav-section-title">Reports</div>
            <a href="/admin/reports" class="nav-item {{ request()->is('admin/reports') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph-fill"></i> Reports</a>
            <a href="/admin/audit-logs" class="nav-item {{ request()->is('admin/audit-logs') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Audit Logs</a>
        </div>
    </nav>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar" id="userAvatar">A</div>
            <div class="user-meta">
                <div class="uname" id="userName">Admin</div>
                <div class="urole">Government Officer</div>
            </div>
        </div>
    </div>
</aside>

<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-left">
            <!-- Removed mobile toggle image/icon per user request -->
            <h2 style="margin-left: 0.5rem;">@yield('page-title', 'Dashboard')</h2>
        </div>
        <div class="topbar-right">
            <button class="btn-icon" title="Home" onclick="location.href='/'"><i class="bi bi-house-fill"></i></button>
            <button class="btn-logout" onclick="logout()"><i class="bi bi-box-arrow-right"></i> Logout</button>
        </div>
    </header>
    <main class="content">
<script>
const token = localStorage.getItem('token');
const user = JSON.parse(localStorage.getItem('user') || '{}');
if (!token) location.href = '/login';
if (user.role && user.role !== 'admin') location.href = '/teacher/dashboard';
document.getElementById('userName').textContent = user.name || 'Admin';
document.getElementById('userAvatar').textContent = (user.name || 'A')[0].toUpperCase();

function logout() {
    fetch('/api/logout', { method: 'POST', headers: { Authorization: `Bearer ${token}` } })
        .finally(() => { localStorage.clear(); location.href = '/login'; });
}
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
function apiFetch(url, opts = {}) {
    return fetch(url, { ...opts, headers: { ...opts.headers, Authorization: `Bearer ${token}`, Accept: 'application/json' } });
}
function riskBadge(level) {
    return `<span class="badge badge-${level.toLowerCase()}">${level.toUpperCase()}</span>`;
}
function statusBadge(status) {
    return `<span class="badge badge-${status.toLowerCase()}">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
}
</script>
        @yield('content')
    </main>
</div>

</body>
</html>
