<?php
// hr/upload_document.php
require_once __DIR__ . '/../db_connect.php';

if (!isset($_SESSION['hr_loggedin']) || $_SESSION['hr_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

if (isset($_FILES['employee_doc']) && $_FILES['employee_doc']['error'] == 0 && !empty($_POST['doc_employee_code'])) {
    $employee_code = trim($_POST['doc_employee_code']);
    $original_filename = $_FILES['employee_doc']['name'];
    
    $docs_dir = __DIR__ . '/../uploads/employee-documents';
    if (!file_exists($docs_dir)) { mkdir($docs_dir, 0777, true); }
    
    $file_extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
    $allowed_extensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'jpg', 'jpeg', 'png'];
    if (!in_array($file_extension, $allowed_extensions, true)) {
        $_SESSION['upload_feedback'] = "File type not allowed.";
        header("Location: dashboard.php");
        exit;
    }
    $safe_code = preg_replace('/[^A-Za-z0-9_-]/', '', $employee_code);
    $new_filename = 'doc_' . $safe_code . '_' . uniqid() . '.' . $file_extension;
    $new_filepath = $docs_dir . '/' . $new_filename;
    
    if (move_uploaded_file($_FILES['employee_doc']['tmp_name'], $new_filepath)) {
        $db_filepath = 'uploads/employee-documents/' . $new_filename;
        
        $stmt = $conn->prepare("INSERT INTO documents (employee_code, file_name, file_path) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $employee_code, $original_filename, $db_filepath);
        
        if ($stmt->execute()) {
            $_SESSION['upload_feedback'] = "Document successfully uploaded for employee " . htmlspecialchars($employee_code);
        } else {
            $_SESSION['upload_feedback'] = "Database error: " . $conn->error;
        }
        $stmt->close();
    } else {
        $_SESSION['upload_feedback'] = "Failed to move uploaded file.";
    }
} else {
    $_SESSION['upload_feedback'] = "File or Employee Code was missing.";
}

header("Location: dashboard.php");
exit;
?>
