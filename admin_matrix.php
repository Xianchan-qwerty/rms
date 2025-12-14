<?php
include 'config.php';

// Get departments in fixed order
$deptRes = $conn->query("SELECT * FROM departments ORDER BY code");
$departments = [];
while ($d = $deptRes->fetch_assoc()) {
    $departments[] = $d;
}

// Get all submission items in sorted order
$itemsRes = $conn->query("
    SELECT * FROM submissions_master
    ORDER BY sort_order ASC
");
$items = [];
while ($i = $itemsRes->fetch_assoc()) {
    $items[] = $i;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RMS - Compliance Matrix</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        th, td {
            font-size: 12px;
        }

        /* Make borders more visible */
        table.table td,
        table.table th {
            border: 1px solid #777 !important;
        }

        .table {
            border: 1px solid #555 !important;
        }

        .category-row {
            background-color: #eaeaea;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 2px solid #555 !important;
            border-bottom: 2px solid #555 !important;
        }
    </style>
</head>
<body class="bg-light">
<div class="container-fluid py-4">

   <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Recorded Submissions – Compliance Matrix</h3>

    <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-secondary btn-sm">
            Back
        </a>

        <a href="generate_pdf.php" class="btn btn-primary btn-sm">
            Download PDF
        </a>
    </div>
</div>


    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-primary text-center">
            <tr>
                <th style="min-width:220px;">Item</th>
                <?php foreach ($departments as $d): ?>
                    <th><?php echo htmlspecialchars($d['code']); ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>

            <tbody>
            <?php
            $currentCategory = null;

            foreach ($items as $item):

                // If there is still a stray "Minutes of the Meeting" row in DB, skip it.
                if ($item['category'] === 'MOM' && $item['item_name'] === 'Minutes of the Meeting') {
                    continue;
                }

                // When category changes, print a section header row
                if ($currentCategory !== $item['category']) {
                    $currentCategory = $item['category'];

                    // Map category codes to the exact labels you want
                    if ($currentCategory === 'COMPLIANCE') {
                        $label = 'COMPLIANCE';
                    } elseif ($currentCategory === 'MOM') {
                        $label = 'Minutes of the Meeting:';
                    } elseif ($currentCategory === 'MONTHLY') {
                        $label = 'Monthly Class Observation:';
                    } elseif ($currentCategory === 'ANNUAL') {
                        $label = 'Annual Submissions:';
                    } else {
                        // fallback – should not normally happen
                        $label = strtoupper($currentCategory);
                    }
                    

                    echo '<tr class="category-row"><td colspan="' . (count($departments) + 1) . '">' .
                         $label .
                         '</td></tr>';
                }
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>

                    <?php foreach ($departments as $d): ?>
                        <?php
                        $srStmt = $conn->prepare("
                            SELECT status FROM submission_records
                            WHERE department_id = ? AND submission_id = ?
                            LIMIT 1
                        ");
                        $srStmt->bind_param("ii", $d['id'], $item['id']);
                        $srStmt->execute();
                        $srRes = $srStmt->get_result();
                        $sr = $srRes->fetch_assoc();
                        $status = $sr ? $sr['status'] : 'PENDING';
                        ?>
                        <td class="text-center">
                            <?php echo ($status === 'COMPLIED') ? 'C' : ''; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
