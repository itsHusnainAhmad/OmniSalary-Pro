<?php
// employee/dashboard.php
require_once __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['employee_loggedin']) || $_SESSION['employee_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$employee_code = $_SESSION['employee_code'];

// Fetch Slips
$slips = [];
$stmt = $conn->prepare("SELECT id, salary_month, salary_year FROM salary_slips WHERE employee_code = ? ORDER BY salary_year DESC, salary_month DESC");
$stmt->bind_param("s", $employee_code);
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()) { $slips[] = $row; }
$stmt->close();

// Fetch Documents
$documents = [];
$stmt_docs = $conn->prepare("SELECT id, file_name, upload_date FROM documents WHERE employee_code = ? ORDER BY upload_date DESC");
$stmt_docs->bind_param("s", $employee_code);
$stmt_docs->execute();
$result_docs = $stmt_docs->get_result();
while($row = $result_docs->fetch_assoc()) { $documents[] = $row; }
$stmt_docs->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal - OmniSalary Pro</title>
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
            --accent-green: #10B981;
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

        .user-code {
            font-size: 12px;
            color: var(--text-muted);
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

        /* Dashboard Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 30px;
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

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 16px 20px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.08);
            background: rgba(255,255,255,0.01);
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: #E5E7EB;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            transition: background 0.2s;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Action Buttons */
        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 8px;
            background: rgba(255, 105, 0, 0.08);
            border: 1px solid rgba(255, 105, 0, 0.15);
            transition: all 0.3s;
            font-family: 'Outfit', sans-serif;
        }

        .action-link:hover {
            background: var(--primary);
            color: #FFFFFF;
            box-shadow: 0 0 12px var(--primary-glow);
            transform: translateY(-1px);
        }

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 15px;
        }

        /* Footer styling */
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .footer p {
            letter-spacing: 0.5px;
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
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['employee_name']); ?></div>
                    <div class="user-code">ID: <?php echo htmlspecialchars($employee_code); ?></div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </a>
            </div>
        </nav>

        <!-- Main Dashboard Content -->
        <div class="dashboard-grid">
            
            <!-- Salary Slips Section -->
            <div class="card">
                <div class="card-header">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    <h3 class="card-title">My Salary Slips</h3>
                </div>
                
                <div class="table-responsive">
                    <?php if (count($slips) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Year</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($slips as $slip): ?>
                                <tr>
                                    <td style="font-weight: 500; color: #FFFFFF;"><?php echo htmlspecialchars($slip['salary_month']); ?></td>
                                    <td><?php echo htmlspecialchars($slip['salary_year']); ?></td>
                                    <td style="text-align: right;">
                                        <a href="download.php?type=slip&id=<?php echo $slip['id']; ?>" class="action-link" target="_blank">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                            Download PDF
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            <p>No generated salary slips were found for your account.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Documents Section -->
            <div class="card">
                <div class="card-header">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    <h3 class="card-title">My Documents</h3>
                </div>
                
                <div class="table-responsive">
                    <?php if (count($documents) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Document Name</th>
                                    <th>Uploaded On</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $doc): ?>
                                <tr>
                                    <td style="font-weight: 500; color: #FFFFFF;"><?php echo htmlspecialchars($doc['file_name']); ?></td>
                                    <td><?php echo date('F j, Y', strtotime($doc['upload_date'])); ?></td>
                                    <td style="text-align: right;">
                                        <a href="download.php?type=doc&id=<?php echo $doc['id']; ?>" class="action-link" target="_blank">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                            Download
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="no-data">
                            <p>No administrative documents have been shared with you yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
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
</body>
</html>
