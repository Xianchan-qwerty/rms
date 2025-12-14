<?php
include 'config.php';

if (!isset($_GET['dept'])) {
    header("Location: index.php");
    exit();
}

$deptCode = $_GET['dept'];

// Get department info
$stmt = $conn->prepare("SELECT * FROM departments WHERE code = ?");
$stmt->bind_param("s", $deptCode);
$stmt->execute();
$department = $stmt->get_result()->fetch_assoc();

if (!$department) {
    die("Invalid department.");
}

$deptId = $department['id'];

// Fetch all items using correct sort_order
$submissions = $conn->query("
    SELECT * FROM submissions_master
    ORDER BY sort_order ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $department['code']; ?> Submissions</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        table.table td, 
        table.table th {
            border: 1px solid #777 !important;
        }

        .table {
            border: 1px solid #555 !important;
        }

        .category-row {
            background:#eaeaea;
            font-weight:bold;
            text-transform:uppercase;
            border-top: 2px solid #555 !important;
            border-bottom: 2px solid #555 !important;
        }

        .minutes-label-row td {
            border: none !important;
            padding-top: 12px;
            padding-bottom: 2px;
            font-weight: bold;
            background: transparent !important;
        }

        .item-name { width: 30%; }
        .status-cell { text-align:center; font-weight:bold; }
        .bold-item { font-weight:bold; }
        .date-cell { font-size: 11px; color: #444; }
    </style>
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><?= $department['code']; ?> – Recorded Submissions</h3>

        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white">
                    <thead class="table-light">
                    <tr>
                        <th class="item-name">Item</th>
                        <th style="width: 40%;">Actions</th>
                        <th style="width: 10%; text-align:center;">Status</th>
                        <th style="width: 20%;">Date Submitted</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php
                    $currentCategory = "";

                    while ($s = $submissions->fetch_assoc()):
if ($currentCategory !== $s['category']) {

    $currentCategory = $s['category'];

    // Convert category to proper label
    if ($currentCategory === 'COMPLIANCE') {
        $label = "COMPLIANCE";
    } 
    elseif ($currentCategory === 'MOM') {
        $label = "Minutes of the Meeting:";
    } 
    elseif ($currentCategory === 'MONTHLY') {
        $label = "Monthly Class Observation:";
    } 
    elseif ($currentCategory === 'ANNUAL') {
        $label = "Annual Submissions:";
    } 
    else {
        $label = $currentCategory;
    }

    echo "<tr class='category-row'>
              <td colspan='4'>{$label}</td>
          </tr>";
}

                        // Detect Minutes of the Meeting
                        $isMinutesLabel = ($s['item_name'] === "Minutes of the Meeting");

                        $displayName = $isMinutesLabel
                            ? "<span class='bold-item'>Minutes of the Meeting</span>"
                            : htmlspecialchars($s['item_name']);

                        // Fetch submission record
                        $recStmt = $conn->prepare("
                            SELECT * FROM submission_records
                            WHERE department_id = ? AND submission_id = ?
                            LIMIT 1
                        ");
                        $recStmt->bind_param("ii", $deptId, $s['id']);
                        $recStmt->execute();
                        $record = $recStmt->get_result()->fetch_assoc();

                        $status = $record['status'] ?? "PENDING";
                        $dateSubmitted = $record['date_submitted'] ?? "";
                    ?>

                        <tr class="<?= $isMinutesLabel ? 'minutes-label-row' : '' ?>">
                            <td class="item-name">
                                <?= $displayName ?>
                            </td>

                            <td>
                                <?php if (!$record && !$isMinutesLabel): ?>
                                    <form action="upload_submission.php" method="post"
                                          enctype="multipart/form-data" class="d-flex gap-2">
                                        <input type="hidden" name="department_id" value="<?= $deptId ?>">
                                        <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                                        <input type="hidden" name="dept_code" value="<?= $deptCode ?>">

                                        <input type="file" name="file" class="form-control form-control-sm" required>
                                        <button class="btn btn-sm btn-primary">Upload</button>
                                    </form>

                                <?php elseif ($record && !$isMinutesLabel): ?>

                                    <div class="d-flex align-items-center flex-wrap gap-2">

                                        <a href="<?= $record['file_path']; ?>" target="_blank"
                                           class="btn btn-sm btn-success">View</a>

                                        <form action="delete_submission.php" method="post"
                                              onsubmit="return confirm('Delete this file?')"
                                              class="d-block"> 
                                            <input type="hidden" name="department_id" value="<?= $deptId ?>">
                                            <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                                            <input type="hidden" name="dept_code" value="<?= $deptCode ?>">

                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                        
                                        <form action="upload_submission.php" method="post"
                                              enctype="multipart/form-data" class="d-flex gap-2">
                                            <input type="hidden" name="department_id" value="<?= $deptId ?>">
                                            <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                                            <input type="hidden" name="dept_code" value="<?= $deptCode ?>">

                                            <input type="file" name="file" class="form-control form-control-sm" required>
                                            <button class="btn btn-sm btn-warning">Replace</button>
                                        </form>
                                        
                                    </div> <?php endif; ?>
                            </td>

                            <td class="status-cell">
                                <?= ($status === "COMPLIED") ? "C" : ""; ?>
                            </td>

                            <td class="date-cell">
                                <?php if ($dateSubmitted): ?>
                                    <?= date("F j, Y", strtotime($dateSubmitted)); ?>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>