<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DropoutIQ - Student Dropout Analysis for School Education</title>
    <meta name="description" content="Advanced diagnostic platform designed to identify, analyze, and prevent student dropouts using predictive modeling and socio-economic data analysis.">
    <!-- Using Poppins to match the clean sans-serif look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-brand: #719b78; /* Muted Green */
            --bg-white: #ffffff;
            --bg-light: #f4f7f6;
            
            --surface: #ffffff;
            --surface-border: rgba(0, 0, 0, 0.05);
            
            --primary: #719b78;
            --primary-dark: #5d8263;
            
            --text-white: #ffffff;
            --text-white-muted: rgba(255, 255, 255, 0.8);
            
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-brand); color: var(--text-white); overflow-x: hidden; position: relative; }
        
        a { text-decoration: none; color: inherit; transition: all 0.3s ease; }

        /* ── Layout ── */
        .container { max-width: 1280px; margin: 0 auto; padding: 0 2rem; }

        /* ── Navbar ── */
        .navbar { padding: 1.5rem 0; position: fixed; top: 0; width: 100%; z-index: 1000; transition: all 0.3s; background: var(--bg-brand); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; }
        .logo { display: flex; align-items: center; gap: 0.75rem; font-weight: 700; font-size: 1.5rem; letter-spacing: -0.5px; color: var(--text-white); }
        .logo i { font-size: 1.5rem; color: var(--text-white); }
        .nav-links { display: flex; align-items: center; gap: 2.5rem; list-style: none; }
        .nav-links a { font-weight: 500; color: var(--text-white-muted); font-size: 0.95rem; }
        .nav-links a:hover { color: var(--text-white); }
        .nav-actions { display: flex; align-items: center; gap: 1rem; }
        
        .btn { padding: 0.75rem 1.75rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.95rem; border: none; }
        .btn-outline { background: transparent; color: var(--text-white); border: 1px solid rgba(255,255,255,0.4); }
        .btn-outline:hover { background: rgba(255, 255, 255, 0.1); border-color: var(--text-white); }
        .btn-primary { background: var(--bg-white); color: var(--primary); box-shadow: 0 4px 14px 0 rgba(0, 0, 0, 0.1); }
        .btn-primary:hover { box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15); transform: translateY(-2px); background: #f8fafc; }
        .btn-dark { background: var(--primary-dark); color: var(--text-white); border: 1px solid rgba(255,255,255,0.2); }
        .btn-dark:hover { background: #4a6b50; transform: translateY(-2px); }

        /* ── Hero ── */
        .hero { padding: 12rem 0 8rem; position: relative; background: var(--bg-brand); }
        .hero-grid { text-align: center; max-width: 900px; margin: 0 auto; }
        .hero-content h1 { font-size: 4.5rem; font-weight: 700; line-height: 1.1; margin-bottom: 2rem; letter-spacing: -1px; color: var(--text-white); }
        .hero-content h1 span { color: #e2e8f0; }
        .hero-content p { font-size: 1.25rem; line-height: 1.6; margin-bottom: 3rem; color: var(--text-white-muted); font-weight: 400; }

        /* ── Features Section ── */
        .features-section { padding: 8rem 0; background: var(--bg-light); color: var(--text-dark); border-top-left-radius: 40px; border-top-right-radius: 40px; margin-top: -40px; position: relative; z-index: 10;}
        .features-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .features-content h2 { font-size: 2.75rem; font-weight: 700; margin-bottom: 1.5rem; line-height: 1.2; letter-spacing: -0.5px; }
        .features-content p { font-size: 1.1rem; line-height: 1.7; color: var(--text-muted); margin-bottom: 2.5rem; font-weight: 400; }
        
        .feature-card { background: var(--surface); border: 1px solid var(--surface-border); padding: 2rem; margin-bottom: 1.5rem; border-radius: 16px; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); border-color: rgba(113, 155, 120, 0.3); }
        .feature-card h3 { font-size: 1.25rem; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.75rem; color: var(--text-dark); }
        .feature-card h3 i { color: var(--primary); font-size: 1.5rem; }
        .feature-card p { margin: 0; font-size: 1rem; color: var(--text-muted); }

        .glass-panel { background: var(--surface); border: 1px solid var(--surface-border); padding: 3rem; border-radius: 24px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .glass-panel::before { content:''; position:absolute; top:0; left:0; width:100%; height:6px; background: var(--primary); }

        /* ── Solution Section ── */
        .solution-section { padding: 8rem 0; background: var(--bg-white); color: var(--text-dark); }
        .section-header { margin-bottom: 4rem; text-align: center; }
        .section-title { font-weight: 700; font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-dark); display: inline-block; }
        .section-desc { font-size: 1.2rem; color: var(--text-muted); max-width: 600px; margin: 0 auto; font-weight: 400; }

        .solution-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
        .solution-card { background: var(--surface); border: 1px solid var(--surface-border); border-radius: 20px; padding: 3rem 2rem; transition: all 0.3s ease; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .solution-card:hover { transform: translateY(-10px); border-color: var(--primary); box-shadow: 0 15px 30px rgba(113, 155, 120, 0.1); }
        .solution-card h3 { font-size: 1.4rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-dark); }
        .solution-card p { color: var(--text-muted); line-height: 1.6; margin-bottom: 1.5rem; font-size: 0.95rem; }
        .solution-card i { font-size: 3rem; color: var(--primary); margin-bottom: 1.5rem; display: inline-block; }

        /* ── Footer ── */
        .footer { background: var(--bg-light); border-top: 1px solid var(--surface-border); padding: 5rem 0 2rem; color: var(--text-dark); }
        .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-logo .logo { color: var(--text-dark); margin-bottom: 1.25rem; font-size: 1.75rem; font-weight: 700; }
        .footer-logo p { color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; font-weight: 400; }
        .footer-col h4 { font-size: 1rem; font-weight: 600; margin-bottom: 1.5rem; letter-spacing: 0.5px; color: var(--text-dark); }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 0.75rem; }
        .footer-col ul li a { color: var(--text-muted); font-size: 0.95rem; font-weight: 400; transition: 0.2s; }
        .footer-col ul li a:hover { color: var(--primary); }
        
        .footer-divider { border: 0; border-top: 1px solid var(--surface-border); margin: 2rem 0; }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .social-links { display: flex; gap: 0.75rem; }
        .social-links a { width: 40px; height: 40px; border: 1px solid var(--surface-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: var(--text-muted); transition: all 0.3s; background: var(--surface); }
        .social-links a:hover { background: var(--primary); color: white; border-color: var(--primary); transform: translateY(-3px); box-shadow: 0 4px 10px rgba(113,155,120,0.3); }
        .copyright { color: var(--text-muted); font-size: 0.9rem; font-weight: 400; }

        @media (max-width: 1100px) {
            .footer-top { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 900px) {
            .hero-content h1 { font-size: 3rem; }
            .features-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .footer-top { grid-template-columns: 1fr; }
            .footer-bottom { justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container">
        <div class="nav-inner">
            <a href="/" class="logo">
                <i class="bi bi-mortarboard-fill"></i>
                <span>DropoutIQ</span>
            </a>
            <ul class="nav-links">
                <li><a href="#features">Analysis</a></li>
                <li><a href="#solutions">Solutions</a></li>
                <li><a href="#ai">AI Insights</a></li>
                <li><a href="#">Resources</a></li>
            </ul>
            <div class="nav-actions" id="navActions">
                <a href="/login" class="btn btn-outline">Sign In</a>
                <a href="/register" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <h1>Empowering Schools to <span>Prevent Student Dropouts</span></h1>
                <p>A comprehensive data-driven platform for identifying at-risk students, analyzing absenteeism patterns, and implementing timely interventions to ensure every child stays in the classroom.</p>
                <div id="heroActions">
                    <a href="/register" class="btn btn-primary" style="padding: 1.5rem 3rem; font-size: 1.1rem; color: #719b78;">Launch Analysis System</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section" id="features">
    <div class="container">
        <div class="features-grid">
            <div class="features-content">
                <h2>Predictive Analysis for <br><span style="color:var(--primary);">Education Retention</span></h2>
                <p>DropoutIQ leverages multi-dimensional data to provide schools with a holistic view of student engagement. By identifying warning signs early, we help educators bridge the gap before a student decides to leave.</p>
                <div class="feature-card">
                    <h3><i class="bi bi-calendar-check"></i> Chronic Absenteeism Tracking</h3>
                    <p>Automated monitoring of attendance patterns to flag students showing inconsistent school presence.</p>
                </div>
                <div class="feature-card">
                    <h3><i class="bi bi-people"></i> Socio-Economic Profiling</h3>
                    <p>Analyzing household and regional factors to understand the root causes of dropout risks.</p>
                </div>
            </div>
            <div class="features-content">
                <div class="glass-panel">
                    <h3 style="color:var(--text-dark); font-size:1.75rem; margin-bottom:2rem; font-weight:700;">Project Objectives</h3>
                    <ul style="list-style:none; padding:0;">
                        <li style="margin-bottom:2rem; display:flex; gap:1.5rem;">
                            <span style="background:var(--primary); color:white; width:40px; height:40px; display:flex; align-items:center; justify-content:center; font-weight:600; flex-shrink:0; border-radius: 8px; font-size: 0.9rem;">01</span>
                            <span style="color:var(--text-muted); line-height:1.5;">Standardize dropout data collection across urban and rural schools.</span>
                        </li>
                        <li style="margin-bottom:2rem; display:flex; gap:1.5rem;">
                            <span style="background:var(--primary); color:white; width:40px; height:40px; display:flex; align-items:center; justify-content:center; font-weight:600; flex-shrink:0; border-radius: 8px; font-size: 0.9rem;">02</span>
                            <span style="color:var(--text-muted); line-height:1.5;">Provide actionable risk scores based on academic performance trends.</span>
                        </li>
                        <li style="margin-bottom:0; display:flex; gap:1.5rem;">
                            <span style="background:var(--primary); color:white; width:40px; height:40px; display:flex; align-items:center; justify-content:center; font-weight:600; flex-shrink:0; border-radius: 8px; font-size: 0.9rem;">03</span>
                            <span style="color:var(--text-muted); line-height:1.5;">Enable direct communication channels between schools and parents for intervention.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Solutions -->
<section class="solution-section" id="solutions">
    <div class="container">
        <div class="section-header">
            <div class="section-title">Core Solutions</div>
            <p class="section-desc">Tools built to enhance institutional resilience and support student success.</p>
        </div>
        
        <div class="solution-grid">
            <div class="solution-card">
                <i class="bi bi-speedometer2"></i>
                <h3>Real-time Monitoring</h3>
                <p>Interactive dashboards for principals and teachers to track daily metrics.</p>
            </div>
            <div class="solution-card primary" style="border-color: var(--primary); box-shadow: 0 10px 20px rgba(113,155,120,0.1);">
                <i class="bi bi-shield-exclamation"></i>
                <h3>Risk Evaluation Engine</h3>
                <p>Advanced algorithms classifying students into High, Medium, and Low risk categories.</p>
            </div>
            <div class="solution-card">
                <i class="bi bi-graph-up"></i>
                <h3>Impact Reporting</h3>
                <p>Generate detailed reports on intervention effectiveness and school-wide trends.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-logo">
                <div class="logo">
                    <i class="bi bi-mortarboard-fill" style="color:var(--primary); margin-right: 8px;"></i>
                    DropoutIQ
                </div>
                <p>Advanced predictive technology for student retention. Dedicated to keeping every child in school.</p>
            </div>
            <div class="footer-col">
                <h4>Solutions</h4>
                <ul>
                    <li><a href="#">Risk Analysis</a></li>
                    <li><a href="#">Attendance</a></li>
                    <li><a href="#">Reporting</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Help Center</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Resources</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Connect</h4>
                <div class="social-links" style="margin-top: 1rem;">
                    <a href="https://www.linkedin.com/in/navdeeprana123/" target="_blank"><i class="bi bi-linkedin"></i></a>
                    <a href="https://github.com/NavdeepnRana" target="_blank"><i class="bi bi-github"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
        
        <hr class="footer-divider">
        
        <div class="footer-bottom">
            <p class="copyright">&copy; {{ date('Y') }} DropoutIQ. All rights reserved.</p>
            <div class="social-links">
                <a href="#"><i class="bi bi-facebook"></i></a>
                <a href="#"><i class="bi bi-twitter-x"></i></a>
                <a href="#"><i class="bi bi-google"></i></a>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('token');
    const user = JSON.parse(localStorage.getItem('user') || '{}');
    
    if (token && user.role) {
        const dashboardUrl = user.role === 'admin' ? '/admin/dashboard' : '/teacher/dashboard';
        const navActions = document.getElementById('navActions');
        navActions.innerHTML = `
            <a href="${dashboardUrl}" class="btn btn-primary">Go to Dashboard</a>
            <a href="javascript:void(0)" onclick="logout()" class="btn btn-outline" style="color: #ff4444; border-color: #ff4444;">Logout</a>
        `;
        const heroActions = document.getElementById('heroActions');
        heroActions.innerHTML = `
            <a href="${dashboardUrl}" class="btn btn-primary" style="padding: 1.5rem 3rem; font-size: 1.1rem; color: #719b78;">Back to Dashboard</a>
        `;
    }
});

function logout() {
    const token = localStorage.getItem('token');
    fetch('/api/logout', { 
        method: 'POST', 
        headers: { 
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        } 
    }).finally(() => { 
        localStorage.clear(); 
        window.location.href = '/login';
    });
}
</script>

</body>
</html>
