<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniSalary Pro - Advanced Pay Slip Portal</title>
    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for Premium Social Icons (Latest 6.6.0 for complete modern brand icons like X-Twitter) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF6900;
            --primary-glow: rgba(255, 105, 0, 0.35);
            --bg-dark: #07080B;
            --card-bg: rgba(15, 17, 26, 0.75);
            --card-border: rgba(255, 255, 255, 0.08);
            --text-main: #F3F4F6;
            --text-muted: #9CA3AF;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 105, 0, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(99, 102, 241, 0.06) 0%, transparent 40%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            padding: 20px;
        }

        .portal-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            text-align: center;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            animation: cardEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .logo-container {
            margin-bottom: 24px;
            position: relative;
            display: inline-block;
        }

        .logo-img {
            width: 90px;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 16px rgba(255, 105, 0, 0.5));
            transition: all 0.5s ease;
        }

        .logo-img:hover {
            transform: rotate(5deg) scale(1.08);
            filter: drop-shadow(0 0 24px rgba(255, 105, 0, 0.7));
        }

        .brand-badge {
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 105, 0, 0.15);
            border: 1px solid rgba(255, 105, 0, 0.3);
            color: var(--primary);
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 50px;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFFFFF 0%, #E5E7EB 50%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
            margin-top: 10px;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 380px;
            margin-left: auto;
            margin-right: auto;
        }

        .action-group {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 40px;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 28px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, #E05300 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 20px var(--primary-glow);
            border: 1px solid rgba(255, 105, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--primary-glow);
            background: linear-gradient(135deg, #FF7B1F 0%, #FF6900 100%);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-main);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .btn-secondary:active {
            transform: translateY(0);
        }

        .btn svg {
            margin-right: 10px;
            transition: transform 0.3s ease;
        }

        .btn:hover svg {
            transform: translateX(4px);
        }

        .footer {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 25px;
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-brand {
            font-weight: 600;
            color: #E5E7EB;
            font-size: 13px;
        }

        .footer-credit {
            font-size: 11px;
            color: #9CA3AF;
            letter-spacing: 0.5px;
        }

        .social-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 10px 0;
            flex-wrap: wrap;
        }

        .social-link {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: var(--text-muted);
            font-size: 13px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-link:hover {
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(255, 105, 0, 0.35);
            border-color: var(--primary);
            background: rgba(255, 105, 0, 0.12);
        }

        .setup-link {
            color: #6B7280;
            text-decoration: none;
            transition: color 0.2s;
            margin-top: 5px;
            display: inline-block;
            font-size: 11px;
        }

        .setup-link:hover {
            color: var(--primary);
        }

        .demo-badge-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            margin-bottom: -15px;
        }

        .demo-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s;
        }

        .demo-badge:hover {
            background: rgba(255, 105, 0, 0.05);
            border-color: rgba(255, 105, 0, 0.2);
            color: #FFF;
        }

        .demo-badge svg {
            margin-right: 6px;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <div class="portal-card">
        <div class="logo-container">
            <?php if (file_exists('assets/logo.png')): ?>
                <img src="assets/logo.png" alt="OmniSalary Pro Logo" class="logo-img">
            <?php endif; ?>
            <span class="brand-badge">Enterprise Edition</span>
        </div>
        
        <h1>OmniSalary Pro</h1>
        <p class="subtitle">Secure, high-fidelity salary slip and document dissemination platform</p>
        
        <div class="action-group">
            <a href="hr/login.php" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                HR Administration Portal
            </a>
            <a href="employee/login.php" class="btn btn-secondary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Employee Secure Portal
            </a>
        </div>

        <div class="demo-badge-container">
            <a href="demo_employees.xlsx" class="demo-badge" download>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Demo Roster Excel
            </a>
            <a href="demo_salary_slips.xlsx" class="demo-badge" download>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Demo Ledger Excel
            </a>
        </div>
        
        <div class="footer" style="margin-top: 30px;">
            <p class="footer-brand">OmniSalary Pro Portal</p>
            
            <div class="social-group">
                <a href="https://github.com/itsHusnainAhmad" target="_blank" class="social-link" title="GitHub"><i class="fab fa-github"></i></a>
                <a href="https://www.linkedin.com/in/husnain-ahmad-undefined-9763992a5/" target="_blank" class="social-link" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://www.facebook.com/husnain.ahmad.246152/" target="_blank" class="social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://x.com/itshusnainahmad" target="_blank" class="social-link" title="X (Twitter)"><i class="fa-brands fa-x-twitter"></i></a>
                <a href="https://www.instagram.com/mortal_bhai_jaan/" target="_blank" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@mortalxhusnain" target="_blank" class="social-link" title="TikTok"><i class="fab fa-tiktok"></i></a>
                <a href="https://www.youtube.com/@MortalkayPets" target="_blank" class="social-link" title="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="https://wa.me/923446672065" target="_blank" class="social-link" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="https://husnainahmad.vercel.app/" target="_blank" class="social-link" title="Portfolio"><svg style="width: 13px; height: 13px; fill: currentColor;" viewBox="0 0 24 24"><path d="M24 22.525H0l12-21.05 12 21.05z"/></svg></a>
            </div>

            <p class="footer-credit"><a href="https://husnainahmad.vercel.app/" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 600; transition: color 0.3s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='var(--primary)'">Developed by Husnain Ahmad &copy; 2026</a></p>
            <p><a href="setup.php" class="setup-link">Run Database Setup Utility</a></p>
        </div>
    </div>
</body>
</html>
