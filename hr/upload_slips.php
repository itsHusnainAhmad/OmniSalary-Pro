<?php
// hr/upload_slips.php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../fpdf/fpdf.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_SESSION['hr_loggedin']) || $_SESSION['hr_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Helper function
function ssp_clean_number($value) {
    if (is_null($value) || $value === '' || $value === '-') { return 0; }
    return (float) preg_replace('/[^\d.-]/', '', trim($value));
}

if (isset($_FILES['slips_file']) && $_FILES['slips_file']['error'] == 0) {
    try {
        $spreadsheet = IOFactory::load($_FILES['slips_file']['tmp_name']);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();
        
        $slips_dir = __DIR__ . '/../uploads/salary-slips';
        if (!file_exists($slips_dir)) { mkdir($slips_dir, 0777, true); }
        
        $generated = 0;
        $errors = 0;
        $first_row = true;
        
        foreach ($sheetData as $row) {
            if ($first_row) { $first_row = false; continue; }
            
            $employee_code = isset($row[0]) ? trim($row[0]) : '';
            if (empty($employee_code)) { continue; }
            
            // --- DATA MAPPING ---
            $data = [];
            $data['emp_no'] = isset($row[0]) ? trim($row[0]) : '';
            $data['name'] = isset($row[1]) ? trim($row[1]) : '';
            $data['designation'] = isset($row[2]) ? trim($row[2]) : '';
            $data['cnic'] = isset($row[3]) ? trim($row[3]) : '';
            $data['month'] = isset($row[4]) ? trim($row[4]) : '';
            $data['year'] = isset($row[5]) ? trim($row[5]) : '';
            $data['client'] = isset($row[6]) ? trim($row[6]) : '';
            $data['Date of Joining'] = isset($row[7]) ? trim($row[7]) : '';
            $data['salary'] = ssp_clean_number(isset($row[8]) ? $row[8] : 0);
            $data['arrear'] = ssp_clean_number(isset($row[9]) ? $row[9] : 0);
            $data['lfa'] = ssp_clean_number(isset($row[10]) ? $row[10] : 0);
            $data['overtime'] = ssp_clean_number(isset($row[11]) ? $row[11] : 0);
            $data['conveyance_exp'] = ssp_clean_number(isset($row[12]) ? $row[12] : 0);
            $data['meal_exp'] = ssp_clean_number(isset($row[13]) ? $row[13] : 0);
            $data['travel_exp'] = ssp_clean_number(isset($row[14]) ? $row[14] : 0);
            $data['mobile_exp'] = ssp_clean_number(isset($row[15]) ? $row[15] : 0);
            $data['medical_exp'] = ssp_clean_number(isset($row[16]) ? $row[16] : 0);
            $data['maternity'] = ssp_clean_number(isset($row[17]) ? $row[17] : 0);
            $data['stationary'] = ssp_clean_number(isset($row[18]) ? $row[18] : 0);
            $data['relieving'] = ssp_clean_number(isset($row[19]) ? $row[19] : 0);
            $data['house_rent'] = ssp_clean_number(isset($row[20]) ? $row[20] : 0);
            $data['loan_earning'] = ssp_clean_number(isset($row[21]) ? $row[21] : 0);
            $data['other_earning'] = ssp_clean_number(isset($row[22]) ? $row[22] : 0);
            $data['eobi'] = ssp_clean_number(isset($row[23]) ? $row[23] : 0);
            $data['loan_deduction'] = ssp_clean_number(isset($row[24]) ? $row[24] : 0);
            $data['income_tax'] = ssp_clean_number(isset($row[25]) ? $row[25] : 0);
            $data['net_payable'] = ssp_clean_number(isset($row[26]) ? $row[26] : 0);
            $data['cheque'] = isset($row[27]) ? trim($row[27]) : 'Online';
            $data['bank_name'] = isset($row[28]) ? trim($row[28]) : '';
            $data['date'] = isset($row[29]) ? trim($row[29]) : '';
            $data['amount_in_words'] = strtolower(isset($row[30]) ? trim($row[30]) : '');

            // Calculation
            $data['total_earnings'] = $data['salary'] + $data['arrear'] + $data['lfa'] + $data['overtime'] + $data['conveyance_exp'] + $data['meal_exp'] + $data['travel_exp'] + $data['mobile_exp'] + $data['medical_exp'] + $data['maternity'] + $data['stationary'] + $data['relieving'] + $data['house_rent'] + $data['loan_earning'] + $data['other_earning'];
            $data['total_deductions'] = $data['eobi'] + $data['loan_deduction'] + $data['income_tax'];
            $calculated_net_payment = $data['total_earnings'] - $data['total_deductions'];
            $data['net_payment'] = $calculated_net_payment;

            if ($data['net_payable'] > 0 && $data['net_payable'] != $calculated_net_payment) {
                $data['net_payment'] = $data['net_payable'];
            }

            // --- PDF DRAWING ---
            $pdf = new FPDF('P', 'mm', 'A4');
            $pdf->AddPage();
            $pdf->SetMargins(10, 10, 10);

            // Logo (Perfect sizing & positioning to prevent overlapping)
            $logo_path = __DIR__ . '/../assets/logo.png';
            if (file_exists($logo_path)) {
                $pdf->Image($logo_path, 10, 8, 20);
            }

            // Header
            $pdf->SetFont('Arial', 'B', 14);
            $pdf->SetXY(10, 10);
            $pdf->Cell(190, 10, 'OmniSalary Pro - Automated Payroll', 0, 1, 'C');
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(190, 8, 'Salary Slip', 0, 1, 'C');

            // Private & Confidential
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetXY(160, 10);
            $pdf->SetFillColor(200, 200, 200);
            $pdf->Cell(40, 6, 'Private & Confidential', 1, 1, 'C', true);

            // Employee Information Table (Adjusted Y position to y=42 to leave high-end breathing spacing)
            $pdf->SetFont('Arial', '', 10);
            $pdf->SetXY(10, 42);
            $box_width = 47.5;
            $box_height = 7;

            $pdf->Cell($box_width, $box_height, 'Employee No', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['emp_no'], 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, 'Month', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['month'], 1, 1, 'L');

            $pdf->Cell($box_width, $box_height, 'Employee Name', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['name'], 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, 'Year', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['year'], 1, 1, 'L');

            $pdf->Cell($box_width, $box_height, 'Designation', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['designation'], 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, 'Client', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['client'], 1, 1, 'L');

            $pdf->Cell($box_width, $box_height, 'CNIC#', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['cnic'], 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, 'Date of Joining', 1, 0, 'L');
            $pdf->Cell($box_width, $box_height, $data['Date of Joining'], 1, 1, 'L');

            // Earnings and Deductions
            $pdf->SetXY(10, 70);
            $pdf->SetFont('Arial', 'B', 10);
            $label_width = 60;
            $amount_width = 35;

            $pdf->Cell($label_width, 8, 'Earnings', 1, 0, 'C');
            $pdf->Cell($amount_width, 8, 'Amount (PKR)', 1, 0, 'C');
            $pdf->Cell($label_width, 8, 'Deduction', 1, 0, 'C');
            $pdf->Cell($amount_width, 8, 'Amount (PKR)', 1, 1, 'C');

            $pdf->SetFont('Arial', '', 10);
            $earnings = [
                ['label' => 'Salary', 'amount' => $data['salary']],
                ['label' => 'Arrear', 'amount' => $data['arrear']],
                ['label' => 'LFA', 'amount' => $data['lfa']],
                ['label' => 'Overtime', 'amount' => $data['overtime']],
                ['label' => 'Conveyance Exp', 'amount' => $data['conveyance_exp']],
                ['label' => 'Meal Exp', 'amount' => $data['meal_exp']],
                ['label' => 'Travel Exp', 'amount' => $data['travel_exp']],
                ['label' => 'Mobile Exp', 'amount' => $data['mobile_exp']],
                ['label' => 'Medical Exp', 'amount' => $data['medical_exp']],
                ['label' => 'Maternity', 'amount' => $data['maternity']],
                ['label' => 'Stationary', 'amount' => $data['stationary']],
                ['label' => 'Relieving/Relocation Duty', 'amount' => $data['relieving']],
                ['label' => 'House Rent', 'amount' => $data['house_rent']],
                ['label' => 'Loan', 'amount' => $data['loan_earning']],
                ['label' => 'Other', 'amount' => $data['other_earning']],
            ];

            $deductions = [
                ['label' => 'EOBI', 'amount' => $data['eobi']],
                ['label' => 'Loan', 'amount' => $data['loan_deduction']],
                ['label' => 'Income tax', 'amount' => $data['income_tax']],
            ];

            $y = 78;
            for ($i = 0; $i < 15; $i++) {
                $pdf->SetXY(10, $y);
                $earning_label = $earnings[$i]['label'];
                $earning_amount = $earnings[$i]['amount'] == 0 ? '-' : number_format($earnings[$i]['amount'], 0);
                $pdf->Cell($label_width, 7, $earning_label, 1, 0, 'L');
                $pdf->Cell($amount_width, 7, $earning_amount, 1, 0, 'R');
                if ($i < count($deductions)) {
                    $deduction_label = $deductions[$i]['label'];
                    $deduction_amount = $deductions[$i]['amount'] == 0 ? '-' : number_format($deductions[$i]['amount'], 0);
                    $pdf->Cell($label_width, 7, $deduction_label, 1, 0, 'L');
                    $pdf->Cell($amount_width, 7, $deduction_amount, 1, 1, 'R');
                } else {
                    $pdf->Cell($label_width, 7, '', 1, 0, 'L');
                    $pdf->Cell($amount_width, 7, '-', 1, 1, 'R');
                }
                $y += 7;
            }

            // Totals
            $pdf->SetXY(10, 183);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell($label_width, 7, 'Total Earnings', 1, 0, 'L');
            $pdf->Cell($amount_width, 7, number_format($data['total_earnings'], 0), 1, 0, 'R');
            $pdf->Cell($label_width, 7, 'Total Deduction', 1, 0, 'L');
            $pdf->Cell($amount_width, 7, number_format($data['total_deductions'], 0), 1, 1, 'R');

            // Net Payment
            $pdf->SetXY(10, 195);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(47.5, 7, 'Net Payment', 1, 0, 'L');
            $pdf->Cell(47.5, 7, number_format($data['net_payment'], 0), 1, 0, 'R');
            $pdf->Cell(47.5, 7, 'Cheque #', 1, 0, 'L');
            $pdf->Cell(47.5, 7, $data['cheque'], 1, 1, 'R');

            $pdf->Cell(95, 7, 'Amount in word', 1, 0, 'L');
            $pdf->Cell(47.5, 7, 'Bank Name', 1, 0, 'L');
            $pdf->Cell(47.5, 7, $data['bank_name'], 1, 1, 'R');

            $pdf->Cell(95, 7, $data['amount_in_words'], 1, 0, 'L');
            $pdf->Cell(47.5, 7, 'Date:', 1, 0, 'L');
            $pdf->Cell(47.5, 7, $data['date'], 1, 1, 'R');

            // Signatures
            $pdf->Ln(10);
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->Cell(0, 6, 'Signature:', 0, 1);
            $pdf->SetFont('Arial', '', 10);
            $pdf->Cell(95, 6, 'Employer:', 0, 0);
            $pdf->Cell(95, 6, 'Employee:', 0, 1);
            $pdf->Cell(95, 6, '__________________________', 0, 0);
            $pdf->Cell(95, 6, '__________________________', 0, 1);

            // Elegant thin footer separator line
            $pdf->SetDrawColor(229, 231, 235); // Very soft gray
            $pdf->Line(10, 262, 200, 262);

            // Footer Text & Active Developer Links
            $pdf->SetFont('Arial', '', 8);
            $pdf->SetXY(10, 264);
            $pdf->SetTextColor(107, 114, 128); // Muted slate gray
            $pdf->Cell(95, 6, 'OmniSalary Pro - Secure Payroll Dissemination Portal', 0, 0, 'L');
            
            // Clickable WhatsApp developer link
            $pdf->SetTextColor(255, 105, 0); // Signature Orange color
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(95, 6, 'Developed by Husnain Ahmad (Click to Visit Portfolio)', 0, 1, 'R', false, 'https://husnainahmad.vercel.app/');

            // Save PDF
            $safe_month = preg_replace('/[^a-zA-Z0-9-]/', '', $data['month']);
            $safe_year = preg_replace('/[^a-zA-Z0-9-]/', '', $data['year']);
            $filename = 'slip_' . $employee_code . '_' . $safe_year . '_' . $safe_month . '_' . uniqid() . '.pdf';
            $filepath = $slips_dir . '/' . $filename;
            $pdf->Output('F', $filepath);
            
            // Database Insert
            $db_filepath = 'uploads/salary-slips/' . $filename;
            $stmt = $conn->prepare("INSERT INTO salary_slips (employee_code, salary_month, salary_year, file_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $employee_code, $data['month'], $data['year'], $db_filepath);
            $stmt->execute();
            $generated++;
        }
        $_SESSION['upload_feedback'] = "Slip generation complete. Generated: $generated. Skipped: $errors.";
    } catch (Exception $e) {
        $_SESSION['upload_feedback'] = "Error: " . $e->getMessage();
    }
} else {
    $_SESSION['upload_feedback'] = "Salary slip file upload failed.";
}

header("Location: dashboard.php");
exit;
?>
