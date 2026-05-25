<?php
// hr/upload_employees.php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_SESSION['hr_loggedin']) || $_SESSION['hr_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$processed = 0;
$errors = 0;

if (isset($_FILES['employee_file']) && $_FILES['employee_file']['error'] == 0) {
    try {
        $spreadsheet = IOFactory::load($_FILES['employee_file']['tmp_name']);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
        
        $first_row = true;
        foreach ($sheetData as $row) {
            if ($first_row) { $first_row = false; continue; }
            
            $employee_code = isset($row[0]) ? trim($row[0]) : '';
            if (empty($employee_code)) { continue; }
            
            $name = isset($row[1]) ? trim($row[1]) : '';
            $password = isset($row[2]) ? trim($row[2]) : '';
            
            if (!empty($name) && !empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Check if exists
                $stmt = $conn->prepare("SELECT id FROM employees WHERE employee_code = ?");
                $stmt->bind_param("s", $employee_code);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    // Update
                    $update = $conn->prepare("UPDATE employees SET name = ?, password_hash = ? WHERE employee_code = ?");
                    $update->bind_param("sss", $name, $password_hash, $employee_code);
                    $update->execute();
                    $update->close();
                } else {
                    // Insert
                    $insert = $conn->prepare("INSERT INTO employees (employee_code, name, password_hash) VALUES (?, ?, ?)");
                    $insert->bind_param("sss", $employee_code, $name, $password_hash);
                    $insert->execute();
                    $insert->close();
                }
                $stmt->close();
                $processed++;
            } else {
                $errors++;
            }
        }
        $_SESSION['upload_feedback'] = "Employee list processed. Added/Updated: $processed. Skipped: $errors.";
    } catch (Exception $e) {
        $_SESSION['upload_feedback'] = "Error processing file: " . $e->getMessage();
    }
} else {
    $_SESSION['upload_feedback'] = "Employee file upload failed.";
}

header("Location: dashboard.php");
exit;
?>
