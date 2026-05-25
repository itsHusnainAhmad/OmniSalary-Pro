<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniSalary Pro - Database Setup</title>
    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6900;
            --primary-glow: rgba(255, 105, 0, 0.35);
            --bg-dark: #07080B;
            --card-bg: rgba(15, 17, 26, 0.75);
            --card-border: rgba(255, 255, 255, 0.08);
            --text-main: #F3F4F6;
            --text-muted: #9CA3AF;
            --success: #10B981;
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
            padding: 20px;
        }

        .setup-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 580px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-section {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            padding-bottom: 15px;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            background: rgba(255, 105, 0, 0.12);
            border: 1px solid rgba(255, 105, 0, 0.25);
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 50px;
            margin-bottom: 12px;
            font-family: 'Outfit', sans-serif;
        }

        h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: -0.5px;
        }

        .console-box {
            background: #020204;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 13px;
            line-height: 1.6;
            color: #A7F3D0;
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 25px;
        }

        .success-accent {
            color: var(--success);
            font-weight: bold;
        }

        .error-accent {
            color: #EF4444;
            font-weight: bold;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s;
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, #E05300 100%);
            color: #FFFFFF;
            box-shadow: 0 4px 15px var(--primary-glow);
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
            background: linear-gradient(135deg, #FF7B1F 0%, #FF6900 100%);
        }

        .btn svg {
            margin-right: 8px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 11px;
            color: var(--text-muted);
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="setup-card">
        <div class="header-section">
            <span class="badge">Configuration Utility</span>
            <h2>OmniSalary Pro Setup</h2>
        </div>
        
        <div class="console-box">
            <?php
            // setup.php
            $servername = "localhost";
            $username = "root";
            $password = "";

            // 1. Create Connection (Safe wrapped for Modern PHP 8.1+ exceptions)
            try {
                $conn = new mysqli($servername, $username, $password);
            } catch (mysqli_sql_exception $e) {
                echo "<span class='error-accent'>[CONNECTION REFUSED]</span> Could not connect to MySQL server.<br><br>";
                echo "<strong style='color: #EF4444; font-size: 16px;'>⚠️ Action Required: Start MySQL in XAMPP</strong><br><br>";
                echo "<span style='color: var(--text-muted); line-height: 1.6;'>";
                echo "1. Open your <strong>XAMPP Control Panel</strong> on your desktop.<br>";
                echo "2. Locate the <strong>MySQL</strong> row in the module list.<br>";
                echo "3. Click the <strong>'Start'</strong> button next to MySQL (and ensure Apache is also started).<br>";
                echo "4. Once the MySQL port turns green in XAMPP, <strong>refresh this webpage</strong> to complete installation.<br>";
                echo "</span>";
                echo "</div></div></body></html>";
                exit;
            }
            echo "[INFO] MySQL connection established.<br>";

            // 2. Create Database
            $sql = "CREATE DATABASE IF NOT EXISTS salary_portal";
            if ($conn->query($sql) === TRUE) {
                echo "[SUCCESS] Database <span class='success-accent'>salary_portal</span> initialized.<br>";
            } else {
                echo "<span class='error-accent'>[ERROR]</span> Database creation failed: " . $conn->error . "<br>";
                exit;
            }

            // 3. Select Database
            $conn->select_db("salary_portal");

            // 4. Create Tables
            // HR Users Table
            $sql_hr = "CREATE TABLE IF NOT EXISTS hr_users (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                username varchar(50) NOT NULL,
                password_hash varchar(255) NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY username (username)
            )";
            if ($conn->query($sql_hr) === TRUE) {
                echo "[SUCCESS] Table <span class='success-accent'>hr_users</span> provisioned.<br>";
            } else {
                echo "<span class='error-accent'>[ERROR]</span> Table hr_users failed: " . $conn->error . "<br>";
            }

            // Employees Table
            $sql_emp = "CREATE TABLE IF NOT EXISTS employees (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                employee_code varchar(20) NOT NULL,
                name varchar(100) NOT NULL,
                password_hash varchar(255) NOT NULL,
                email varchar(100) DEFAULT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY employee_code (employee_code)
            )";
            if ($conn->query($sql_emp) === TRUE) {
                echo "[SUCCESS] Table <span class='success-accent'>employees</span> provisioned.<br>";
            } else {
                echo "<span class='error-accent'>[ERROR]</span> Table employees failed: " . $conn->error . "<br>";
            }

            // Salary Slips Table
            $sql_slips = "CREATE TABLE IF NOT EXISTS salary_slips (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                employee_code varchar(20) NOT NULL,
                salary_month varchar(50) NOT NULL,
                salary_year int(4) NOT NULL,
                file_path varchar(255) NOT NULL,
                upload_date timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (id),
                KEY employee_code (employee_code)
            )";
            if ($conn->query($sql_slips) === TRUE) {
                echo "[SUCCESS] Table <span class='success-accent'>salary_slips</span> provisioned.<br>";
            } else {
                echo "<span class='error-accent'>[ERROR]</span> Table salary_slips failed: " . $conn->error . "<br>";
            }

            // Documents Table
            $sql_docs = "CREATE TABLE IF NOT EXISTS documents (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                employee_code varchar(20) NOT NULL,
                file_name varchar(255) NOT NULL,
                file_path varchar(255) NOT NULL,
                upload_date timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (id),
                KEY employee_code (employee_code)
            )";
            if ($conn->query($sql_docs) === TRUE) {
                echo "[SUCCESS] Table <span class='success-accent'>documents</span> provisioned.<br>";
            } else {
                echo "<span class='error-accent'>[ERROR]</span> Table documents failed: " . $conn->error . "<br>";
            }

            // 5. Create Default HR User
            $hr_username = 'admin';
            $hr_password = 'admin';
            $hr_hash = password_hash($hr_password, PASSWORD_DEFAULT);

            $check_user = $conn->query("SELECT id FROM hr_users WHERE username = '$hr_username'");
            if ($check_user->num_rows == 0) {
                $stmt = $conn->prepare("INSERT INTO hr_users (username, password_hash) VALUES (?, ?)");
                $stmt->bind_param("ss", $hr_username, $hr_hash);
                if ($stmt->execute()) {
                    echo "[SETUP] Default HR user created successfully.<br>";
                    echo " -> <strong style='color:#FFF;'>Username:</strong> $hr_username<br>";
                    echo " -> <strong style='color:#FFF;'>Password:</strong> $hr_password<br>";
                } else {
                    echo "<span class='error-accent'>[ERROR]</span> Default user insertion failed: " . $stmt->error . "<br>";
                }
            } else {
                echo "[INFO] Default HR user already exists in database.<br>";
            }

            $conn->close();
            echo "<br><span class='success-accent'>*** SETUP PROCESS COMPLETE ***</span>";
            ?>
        </div>
        
        <a href="index.php" class="btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            Proceed to Portal Home
        </a>
        
        <div class="footer">
            <p><a href="https://wa.me/923446672065" target="_blank" style="color: #FF6900; text-decoration: none; font-weight: 600; transition: color 0.3s;" onmouseover="this.style.color='#FFFFFF'" onmouseout="this.style.color='#FF6900'">Developed by Husnain Ahmad &copy; 2026</a></p>
        </div>
    </div>
</body>
</html>
