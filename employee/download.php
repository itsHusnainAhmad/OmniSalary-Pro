<?php
// employee/download.php
require_once __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['employee_loggedin'])) {
    die('Access Denied.');
}

$employee_code = $_SESSION['employee_code'];
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($type == 'slip') {
    $stmt = $conn->prepare("SELECT file_path FROM salary_slips WHERE id = ? AND employee_code = ?");
    $stmt->bind_param("is", $id, $employee_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $filepath = __DIR__ . '/../' . $row['file_path'];
        
        if (file_exists($filepath)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        } else {
            die('Error: Physical file not found.');
        }
    } else {
        die('Error: Slip not found or access denied.');
    }
} elseif ($type == 'doc') {
    $stmt = $conn->prepare("SELECT file_name, file_path FROM documents WHERE id = ? AND employee_code = ?");
    $stmt->bind_param("is", $id, $employee_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $filepath = __DIR__ . '/../' . $row['file_path'];
        
        if (file_exists($filepath)) {
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $row['file_name'] . '"');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        } else {
            die('Error: Physical file not found.');
        }
    } else {
        die('Error: Document not found or access denied.');
    }
} else {
    die('Invalid request.');
}
?>
