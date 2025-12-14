<?php
include 'config.php';

if (
    !isset($_POST['department_id'], $_POST['submission_id'], $_POST['dept_code']) ||
    !isset($_FILES['file'])
) {
    die("Invalid request.");
}

$departmentId = intval($_POST['department_id']);
$submissionId = intval($_POST['submission_id']);
$deptCode     = $_POST['dept_code'];

// 1. Ensure uploads/DEPTCODE exists
$targetDir = "uploads/" . $deptCode . "/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// 2. Create unique filename
$originalName = basename($_FILES["file"]["name"]);
$targetFilePath = $targetDir . time() . "_" . preg_replace('/\s+/', '_', $originalName);

// 3. Move file
if (!move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
    die("File upload failed.");
}

// 4. Insert or update record (status = COMPLIED)
$stmt = $conn->prepare("
    INSERT INTO submission_records (department_id, submission_id, file_path, status, date_submitted)
    VALUES (?, ?, ?, 'COMPLIED', NOW())
    ON DUPLICATE KEY UPDATE
        file_path = VALUES(file_path),
        status = 'COMPLIED',
        date_submitted = NOW()
");
$stmt->bind_param("iis", $departmentId, $submissionId, $targetFilePath);
$stmt->execute();

// 5. Go back to department page
header("Location: department.php?dept=" . urlencode($deptCode));
exit();
