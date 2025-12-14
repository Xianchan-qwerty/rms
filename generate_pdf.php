<?php
require_once __DIR__ . '/tcpdf/tcpdf.php';
require_once 'config.php';

// Get departments
$deptRes = $conn->query("SELECT * FROM departments ORDER BY code");
$departments = [];
while ($d = $deptRes->fetch_assoc()) {
    $departments[] = $d;
}

// Get submission items
$itemsRes = $conn->query("
    SELECT * FROM submissions_master
    ORDER BY sort_order ASC
");
$items = [];
while ($i = $itemsRes->fetch_assoc()) {
    $items[] = $i;
}

// Create PDF
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetMargins(10, 10, 10);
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
    border: 1px solid #000;
    text-align: center;
    font-weight: bold;
}
td {
    border: 1px solid #000;
    text-align: center;
}
.left { text-align: left; }
.section {
    font-weight: bold;
    background-color: #f0f0f0;
}
</style>

<table>
<tr>
    <th width="25%">Item</th>';

foreach ($departments as $d) {
    $html .= '<th>' . htmlspecialchars($d['code']) . '</th>';
}

$html .= '</tr>';

$currentCategory = null;

foreach ($items as $item) {

    if ($item['category'] === 'MOM' && $item['item_name'] === 'Minutes of the Meeting') {
        continue;
    }

    if ($currentCategory !== $item['category']) {
        $currentCategory = $item['category'];
        $html .= '
        <tr>
            <td class="left section" colspan="' . (count($departments) + 1) . '">
                ' . strtoupper($currentCategory) . '
            </td>
        </tr>';
    }

    $html .= '<tr><td class="left">' . htmlspecialchars($item['item_name']) . '</td>';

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

// Render
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Compliance_Matrix_' . date('Ymd_His') . '.pdf', 'D');
