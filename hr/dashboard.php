<?php
// hr/dashboard.php
require_once __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['hr_loggedin']) || $_SESSION['hr_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$upload_feedback = '';
if (isset($_SESSION['upload_feedback'])) {
    $upload_feedback = $_SESSION['upload_feedback'];
    unset($_SESSION['upload_feedback']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Administration - OmniSalary Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for Premium Social Icons (Latest 6.6.0 for complete modern brand icons like X-Twitter) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF6900;
            --primary-glow: rgba(255, 105, 0, 0.25);
            --bg-dark: #07080B;
            --card-bg: rgba(15, 17, 26, 0.7);
            --card-border: rgba(255, 255, 255, 0.08);
            --text-main: #F3F4F6;
            --text-muted: #9CA3AF;
            --success: #10B981;
            --success-glow: rgba(16, 185, 129, 0.15);
            --error: #EF4444;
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
                radial-gradient(circle at 10% 20%, rgba(255, 105, 0, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(99, 102, 241, 0.05) 0%, transparent 40%);
            color: var(--text-main);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Glassmorphic Navbar */
        .navbar {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            margin-bottom: 40px;
            animation: slideDown 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary) 0%, #E05300 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            color: #FFFFFF;
            font-size: 20px;
            box-shadow: 0 0 15px var(--primary-glow);
        }

        .brand-title {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, #FFFFFF 0%, #D1D5DB 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-size: 15px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .user-role {
            font-size: 12px;
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #EF4444;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Outfit', sans-serif;
        }

        .logout-btn:hover {
            background: #EF4444;
            color: #FFFFFF;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
            transform: translateY(-1px);
        }

        /* Feedback Message */
        .message {
            padding: 18px 24px;
            border-radius: 16px;
            margin-bottom: 35px;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: fadeIn 0.5s ease;
        }

        .message.success {
            background-color: var(--success-glow);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #34D399;
        }

        .message.error {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #F87171;
        }

        /* Dashboard Form Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 35px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            padding-bottom: 15px;
        }

        .card-header svg {
            color: var(--primary);
        }

        .card-title {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #FFFFFF;
        }

        .card-desc {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        .card-desc strong {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.05);
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 13px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #D1D5DB;
        }

        /* Styled inputs */
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            color: #FFFFFF;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 10px rgba(255, 105, 0, 0.15);
        }

        /* Customized premium file upload buttons */
        .file-upload-wrapper {
            position: relative;
            width: 100%;
            margin-bottom: 20px;
        }

        .file-upload-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .file-upload-btn:hover {
            border-color: var(--primary);
            background: rgba(255, 105, 0, 0.03);
            color: #FFFFFF;
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-name-display {
            margin-top: 8px;
            font-size: 13px;
            color: var(--primary);
            text-align: center;
            font-weight: 500;
            display: none;
        }

        button[type="submit"] {
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--primary) 0%, #E05300 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px var(--primary-glow);
            font-family: 'Outfit', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        button[type="submit"]:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px var(--primary-glow);
            background: linear-gradient(135deg, #FF7B1F 0%, #FF6900 100%);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        /* Footer styling */
        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .footer-brand {
            font-weight: 600;
            color: #9CA3AF;
        }

        .social-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 10px 0;
            flex-wrap: wrap;
        }

        .social-link {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            color: var(--text-muted);
            font-size: 12px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-link:hover {
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(255, 105, 0, 0.35);
            border-color: var(--primary);
            background: rgba(255, 105, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Glassmorphic Top Nav -->
        <nav class="navbar">
            <div class="brand-section">
                <div class="brand-logo">O</div>
                <div class="brand-title">OmniSalary Pro</div>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-name">Welcome, <?php echo htmlspecialchars($_SESSION['hr_username']); ?></div>
                    <div class="user-role">Administrator</div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </a>
            </div>
        </nav>

        <!-- Feedback Messages -->
        <?php if ($upload_feedback): ?>
            <div class="message <?php echo (strpos(strtolower($upload_feedback), 'error') !== false || strpos(strtolower($upload_feedback), 'failed') !== false) ? 'error' : 'success'; ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                <?php echo htmlspecialchars($upload_feedback); ?>
            </div>
        <?php endif; ?>

        <!-- Forms Grid -->
        <div class="dashboard-grid">
            
            <!-- Step 1: Upload Roster -->
            <div class="card">
                <div class="card-header">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    <h3 class="card-title">1. Bulk Employee Provisioning</h3>
                </div>
                <p class="card-desc">Upload Excel (.xlsx) configuration file to register employees. Roster must contain columns: <strong>A: EMP#</strong>, <strong>B: Name</strong>, and <strong>C: Password</strong>.</p>
                
                <form action="upload_employees.php" method="post" enctype="multipart/form-data">
                    <div class="file-upload-wrapper">
                        <div class="file-upload-btn" id="btn-file-employees">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            Choose Roster Excel File (.xlsx)
                        </div>
                        <input type="file" name="employee_file" id="employee_file" class="file-input" accept=".xlsx" required onchange="displayFileName(this, 'display-employees')">
                    </div>
                    <div class="file-name-display" id="display-employees"></div>
                    <button type="submit">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="22" y1="11" x2="16" y2="11"></line></svg>
                        Deploy Roster
                    </button>
                </form>
            </div>

            <!-- Step 2: Upload Slips -->
            <div class="card">
                <div class="card-header">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    <h3 class="card-title">2. Automated Salary Slip Generation</h3>
                </div>
                <p class="card-desc">Process and render high-fidelity PDF salary slips. Upload the payroll ledger spreadsheet (.xlsx). Individual documents are securely distributed to employee panels.</p>
                
                <form action="upload_slips.php" method="post" enctype="multipart/form-data">
                    <div class="file-upload-wrapper">
                        <div class="file-upload-btn" id="btn-file-slips">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            Choose Payroll Ledger File (.xlsx)
                        </div>
                        <input type="file" name="slips_file" id="slips_file" class="file-input" accept=".xlsx" required onchange="displayFileName(this, 'display-slips')">
                    </div>
                    <div class="file-name-display" id="display-slips"></div>
                    <button type="submit">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                        Generate & Distribute Slips
                    </button>
                </form>
            </div>

            <!-- Step 3: Upload Employee Document -->
            <div class="card">
                <div class="card-header">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <h3 class="card-title">3. Secure Administrative Document Upload</h3>
                </div>
                <p class="card-desc">Publish specific contracts, evaluation files, or agreements directly to a single employee's cabinet by entering their employee code.</p>
                
                <form action="upload_document.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="doc_employee_code">Target Employee Code (EMP#)</label>
                        <input type="text" id="doc_employee_code" name="doc_employee_code" placeholder="e.g. EMP-001" required>
                    </div>
                    <div class="form-group">
                        <label>Select Document File</label>
                        <div class="file-upload-wrapper">
                            <div class="file-upload-btn" id="btn-file-doc">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                Choose File (PDF, DOCX, PNG, etc.)
                            </div>
                            <input type="file" id="employee_doc" name="employee_doc" class="file-input" required onchange="displayFileName(this, 'display-doc')">
                        </div>
                        <div class="file-name-display" id="display-doc"></div>
                    </div>
                    <button type="submit">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Upload & Secure Document
                    </button>
                </form>
            </div>

        </div>

        <!-- Footer section -->
        <footer class="footer">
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
            <p style="font-size: 11px; letter-spacing: 0.5px;"><a href="https://husnainahmad.vercel.app/" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 600; transition: color 0.3s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='var(--primary)'">Developed by Husnain Ahmad &copy; 2026</a></p>
        </footer>
    </div>

    <!-- UI Helper JS -->
    <script>
        function displayFileName(input, targetId) {
            const displayEl = document.getElementById(targetId);
            if (input.files && input.files.length > 0) {
                displayEl.textContent = `Selected: ${input.files[0].name}`;
                displayEl.style.display = 'block';
            } else {
                displayEl.style.display = 'none';
            }
        }
    </script>
</body>
</html>
