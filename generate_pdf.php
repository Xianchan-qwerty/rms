<?php
// Tiyakin na tama ang path papunta sa TCPDF library
require_once __DIR__ . '/tcpdf/tcpdf.php';
require_once 'config.php';

// Get departments in fixed order
$deptRes = $conn->query("SELECT * FROM departments ORDER BY code");
$departments = [];
while ($d = $deptRes->fetch_assoc()) {
    $departments[] = $d;
}

// Get submission items in sorted order
$itemsRes = $conn->query("
    SELECT * FROM submissions_master
    ORDER BY sort_order ASC
");
$items = [];
while ($i = $itemsRes->fetch_assoc()) {
    $items[] = $i;
}

// Create PDF document
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->AddPage();

// Title
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Recorded Submissions – Compliance Matrix', 0, 1, 'C');
$pdf->Ln(4);

// Table font
$pdf->SetFont('helvetica', '', 9);

// Build table HTML
$html = '
<style>
table { border-collapse: collapse; width: 100%; }
th {
    background-color: #dbe9ff;
    /* Using 0.2pt for a very thin border */
    border: 0.2pt solid #000; 
    text-align: center;
    font-weight: bold;
}
td {
    /* Using 0.2pt for a very thin border */
    border: 0.2pt solid #000;
    text-align: center;
    padding: 2px;
}
.left { text-align: left; }
.section {
    font-weight: bold;
    background-color: #f0f0f0;
    text-transform: uppercase;
    padding: 4px;
    
    /* Ensure the top border is visible for separation */
    border-top: 0.5pt solid #000 !important;
    
    /* Aggressively remove the bottom border */
    border-bottom: none !important; 
    border-bottom-width: 0px !important;
    
    /* Keep side borders thin */
    border-left: 0.2pt solid #000 !important;
    border-right: 0.2pt solid #000 !important;
}
</style>

<table>
<tr>
    <th width="25%">Item</th>';

// Generate Department Headers
$num_departments = count($departments);
$dept_col_width = $num_departments > 0 ? floor(75 / $num_departments) : 75; // Calculate dynamic width

foreach ($departments as $d) {
    $html .= '<th width="' . $dept_col_width . '%">' . htmlspecialchars($d['code']) . '</th>';
}

$html .= '</tr>';

$currentCategory = null;
$total_cols = count($departments) + 1;

// Generate Table Rows
foreach ($items as $item) {

    // Skip the stray "Minutes of the Meeting" row
    if ($item['category'] === 'MOM' && $item['item_name'] === 'Minutes of the Meeting') {
        continue;
    }

    // Check for category change and print header row
    if ($currentCategory !== $item['category']) {
        $currentCategory = $item['category'];
        
        // Dynamic label mapping for better formatting
        $label = strtoupper($currentCategory);
        if ($currentCategory === 'MOM') $label = 'Minutes of the Meeting';
        if ($currentCategory === 'MONTHLY') $label = 'Monthly Class Observation';
        if ($currentCategory === 'ANNUAL') $label = 'Annual Submissions';

        $html .= '
        <tr>
            <td class="left section" colspan="' . $total_cols . '">
                ' . $label . '
            </td>
        </tr>';
    }

    $html .= '<tr><td class="left">' . htmlspecialchars($item['item_name']) . '</td>';

    // Query status for each cell
    foreach ($departments as $d) {
        $stmt = $conn->prepare("
            SELECT status FROM submission_records
            WHERE department_id = ? AND submission_id = ?
            LIMIT 1
        ");
        $stmt->bind_param("ii", $d['id'], $item['id']);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        $html .= '<td>' . (($res && $res['status'] === 'COMPLIED') ? 'C' : '') . '</td>';
    }

    $html .= '</tr>';
}

$html .= '</table>';

// Render the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Output the PDF for download
$pdf->Output('Compliance_Matrix_' . date('Ymd_His') . '.pdf', 'D');

?>